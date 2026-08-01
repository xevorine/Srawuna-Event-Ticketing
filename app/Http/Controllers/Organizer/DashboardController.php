<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $organization = $request->user()->organizations()->first();

        if (! $organization) {
            abort(403, 'Anda belum memiliki organisasi.');
        }

        $filters = $request->only(['event_id', 'time_range']);
        $selectedEventId = $filters['event_id'] ?? 'all';
        $timeRange = $filters['time_range'] ?? '30days';

        $eventIds = Event::where('organization_id', $organization->id)->pluck('id');
        $allEvents = Event::where('organization_id', $organization->id)->select('id', 'title')->get();

        $filteredEventIds = $selectedEventId !== 'all' ? [$selectedEventId] : $eventIds;

        $startDate = match ($timeRange) {
            'today' => Carbon::now()->startOfDay(),
            '7days' => Carbon::now()->subDays(6)->startOfDay(),
            '90days' => Carbon::now()->subDays(89)->startOfDay(),
            default => Carbon::now()->subDays(29)->startOfDay(),
        };

        if ($eventIds->isEmpty()) {
            return Inertia::render('Organizer/Dashboard', [
                'metrics' => [
                    'grossSales' => 0,
                    'refunds' => 0,
                    'organizerNet' => 0,
                    'platformCommission' => 0,
                    'ticketsSold' => 0,
                    'ticketsAvailable' => 0,
                    'ticketsAttended' => 0,
                ],
                'upcomingEvents' => [],
                'recentOrders' => [],
                'salesChart' => [],
                'filters' => ['event_id' => $selectedEventId, 'time_range' => $timeRange],
                'eventsList' => [],
            ]);
        }

        // --- KPI Metrics ---
        $orderStats = Order::whereIn('event_id', $filteredEventIds)
            ->whereIn('status', ['paid', 'refunded'])
            ->where('updated_at', '>=', $startDate)
            ->selectRaw('
                SUM(total_amount) as gross_sales,
                SUM(ticket_refund_total) as ticket_refund,
                SUM(participant_fee_refund_total) as fee_refund,
                SUM(commission_reversal_total) as commission_reversal,
                SUM((SELECT SUM(quantity) FROM order_items WHERE order_items.order_id = orders.id)) as tickets_sold
            ')
            ->first();

        $grossSales = (int) ($orderStats->gross_sales ?? 0);
        $ticketRefunds = (int) ($orderStats->ticket_refund ?? 0);
        $feeRefunds = (int) ($orderStats->fee_refund ?? 0);
        $commissionReversal = (int) ($orderStats->commission_reversal ?? 0);
        $ticketsSold = (int) ($orderStats->tickets_sold ?? 0);

        $commissionRate = $organization->effective_commission_rate_bps;
        $platformCommission = (int) (($grossSales * $commissionRate) / 10000);

        $customerRefunds = $ticketRefunds + $feeRefunds;
        $organizerNet = $grossSales - $platformCommission - $customerRefunds + $commissionReversal;
        $platformCommissionNet = $platformCommission - $commissionReversal;

        // --- Ticket Metrics ---
        // Capacity is always total
        $ticketTypes = TicketType::whereIn('event_id', $filteredEventIds)
            ->selectRaw('SUM(capacity) as total_capacity, SUM(capacity - sold_quantity - reserved_quantity) as available')
            ->first();

        $ticketsAvailable = (int) ($ticketTypes->available ?? 0);

        $ticketsAttended = Ticket::whereHas('ticketType', function ($query) use ($filteredEventIds) {
            $query->whereIn('event_id', $filteredEventIds);
        })->where('status', 'checked_in')
          ->where('updated_at', '>=', $startDate)
          ->count();

        // --- Upcoming Events (Next 14 Days) ---
        $upcomingEvents = Event::where('organization_id', $organization->id)
            ->where('starts_at', '>=', Carbon::now())
            ->orderBy('starts_at', 'asc')
            ->take(3)
            ->get();

        // --- Recent Orders ---
        $recentOrders = Order::whereIn('event_id', $filteredEventIds)
            ->whereIn('status', ['paid', 'refunded'])
            ->where('updated_at', '>=', $startDate)
            ->with(['event:id,public_id,title'])
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        // --- Sales Chart ---
        // We adjust chart depending on time range
        $days = match ($timeRange) {
            'today' => 1,
            '7days' => 7,
            '90days' => 90,
            default => 30,
        };

        $salesByDay = Order::whereIn('event_id', $filteredEventIds)
            ->whereIn('status', ['paid', 'refunded'])
            ->where('updated_at', '>=', $startDate)
            ->selectRaw('DATE(updated_at) as date, SUM(total_amount) as total')
            ->groupBy(DB::raw('DATE(updated_at)'))
            ->orderBy('date', 'asc')
            ->get();

        $salesChart = [];
        for ($i = 0; $i < $days; $i++) {
            $date = Carbon::now()->subDays($days - 1 - $i)->format('Y-m-d');
            $salesChart[$date] = 0;
        }

        foreach ($salesByDay as $stat) {
            $salesChart[$stat->date] = (int) $stat->total;
        }

        return Inertia::render('Organizer/Dashboard', [
            'metrics' => [
                'grossSales' => $grossSales,
                'refunds' => $customerRefunds,
                'organizerNet' => $organizerNet,
                'platformCommission' => $platformCommissionNet,
                'ticketsSold' => $ticketsSold,
                'ticketsAvailable' => $ticketsAvailable,
                'ticketsAttended' => $ticketsAttended,
            ],
            'upcomingEvents' => $upcomingEvents,
            'recentOrders' => $recentOrders,
            'salesChart' => collect($salesChart)->map(function ($total, $date) {
                return ['date' => $date, 'total' => $total];
            })->values(),
            'filters' => ['event_id' => $selectedEventId, 'time_range' => $timeRange],
            'eventsList' => $allEvents,
        ]);
    }
}
