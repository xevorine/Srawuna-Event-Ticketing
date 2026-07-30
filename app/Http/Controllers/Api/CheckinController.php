<?php

namespace App\Http\Controllers\Api;

use App\Actions\Checkin\AssignEventStaff;
use App\Actions\Checkin\RemoveEventStaff;
use App\Actions\Checkin\ScanTicket;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignStaffRequest;
use App\Http\Requests\ScanTicketRequest;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CheckinController extends Controller
{
    public function scan(ScanTicketRequest $request, Event $event, ScanTicket $action)
    {
        $isStaff = \App\Models\EventStaff::where('event_id', $event->id)
            ->where('user_id', $request->user()->id)
            ->exists();
            
        if (!$isStaff) {
            $member = $request->user()->organizations()
                ->where('organizations.id', $event->organization_id)
                ->first()?->membership;
                
            if (!$member || (!$member->hasCapability('checkin.manage') && !$member->hasCapability('ticket.manage'))) {
                abort(403, 'Unauthorized to scan tickets for this event.');
            }
        }

        $attempt = $action->execute(
            $request->input('ticket_code'),
            $request->input('secret'),
            $event,
            $request->user(),
            $request->ip(),
            $request->userAgent()
        );

        return response()->json($attempt, 201);
    }

    public function attempts(Request $request, Event $event)
    {
        Gate::authorize('manage', [\App\Models\EventStaff::class, $event]);

        $attempts = $event->checkinAttempts()->with(['ticket', 'scanner'])->latest('scanned_at')->paginate();
        return response()->json($attempts);
    }

    public function stats(Request $request, Event $event)
    {
        Gate::authorize('manage', [\App\Models\EventStaff::class, $event]);

        $totalTickets = $event->orders()->where('orders.status', 'paid')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('tickets', 'order_items.id', '=', 'tickets.order_item_id')
            ->count();
            
        $checkedIn = $event->orders()->where('orders.status', 'paid')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('tickets', 'order_items.id', '=', 'tickets.order_item_id')
            ->where('tickets.status', 'checked_in')
            ->count();

        return response()->json([
            'total_tickets' => $totalTickets,
            'checked_in' => $checkedIn,
        ]);
    }

    public function staff(Request $request, Event $event)
    {
        Gate::authorize('manage', [\App\Models\EventStaff::class, $event]);

        $staff = $event->staff()->with('user')->get();
        return response()->json($staff);
    }

    public function assignStaff(AssignStaffRequest $request, Event $event, AssignEventStaff $action)
    {
        Gate::authorize('manage', [\App\Models\EventStaff::class, $event]);
        
        $targetUser = User::findOrFail($request->input('user_id'));
        $staff = $action->execute($event, $targetUser, $request->user());

        return response()->json($staff, 201);
    }

    public function removeStaff(Request $request, Event $event, User $user, RemoveEventStaff $action)
    {
        Gate::authorize('manage', [\App\Models\EventStaff::class, $event]);
        
        $action->execute($event, $user, $request->user());
        return response()->json(['message' => 'Staff removed']);
    }
}
