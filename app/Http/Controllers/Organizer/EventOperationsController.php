<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EventOperationsController extends Controller
{
    public function show(Request $request, Event $event): Response
    {
        $this->authorize('view', $event);
        
        $tab = $request->query('tab', 'summary');

        // Note: Using Inertia::defer() allows us to load data only when needed or requested.
        return Inertia::render('Organizer/Operations/Show', [
            'event' => $event->load('organization'),
            'currentTab' => $tab,
            
            // Deferred prop for summary stats
            'summary' => Inertia::defer(fn () => [
                'total_revenue' => $event->orders()->where('status', 'Paid')->sum('total_amount'),
                'tickets_sold' => $event->orders()->where('status', 'Paid')->count(),
                'checkins_count' => $event->attendees()->where('status', 'CheckedIn')->count(),
            ]),
            
            // Deferred prop for orders (paginated)
            'orders' => Inertia::defer(fn () => $event->orders()
                ->with('user')
                ->latest()
                ->paginate(15)
                ->withQueryString()
            ),
            
            // Deferred prop for attendees
            'attendees' => Inertia::defer(fn () => $event->attendees()
                ->with(['ticketType', 'order.user'])
                ->latest()
                ->paginate(15)
                ->withQueryString()
            ),
            
            // Deferred prop for tickets
            'ticketTypes' => Inertia::defer(fn () => $event->ticketTypes()
                ->withCount('tickets')
                ->get()
            ),
            
            // Deferred prop for checkin monitor
            'recentCheckins' => Inertia::defer(fn () => $event->checkinAttempts()
                ->with(['attendee.ticketType'])
                ->latest()
                ->take(20)
                ->get()
            ),
        ]);
    }
}
