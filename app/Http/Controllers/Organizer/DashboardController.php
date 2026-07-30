<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketType;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $organization = $request->user()->organizations()->first();
        
        if (!$organization) {
            abort(403, 'Anda belum memiliki organisasi.');
        }

        // Get organization's event IDs
        $eventIds = Event::where('organization_id', $organization->id)->pluck('id');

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
                'salesChart' => []
            ]);
        }

        // --- KPI Metrics ---
        // Gross sales is sum(total_amount) where status is paid or refunded
        $orderStats = Order::whereIn('event_id', $eventIds)
            ->whereIn('status', ['paid', 'refunded'])
            ->selectRaw('
                SUM(total_amount) as gross_sales,
                SUM(ticket_refund_total) as ticket_refund,
                SUM(participant_fee_refund_total) as fee_refund,
                SUM(commission_reversal_total) as commission_reversal
            ')
            ->first();

        $grossSales = (int) ($orderStats->gross_sales ?? 0);
        $ticketRefunds = (int) ($orderStats->ticket_refund ?? 0);
        $feeRefunds = (int) ($orderStats->fee_refund ?? 0);
        $commissionReversal = (int) ($orderStats->commission_reversal ?? 0);
        
        $commissionRate = $organization->effective_commission_rate_bps;
        $platformCommission = (int) (($grossSales * $commissionRate) / 10000);

        $customerRefunds = $ticketRefunds + $feeRefunds;
        
        // Organizer Net = Gross - Platform Commission - Customer Refunds + Commission Reversals
        $organizerNet = $grossSales - $platformCommission - $customerRefunds + $commissionReversal;
        
        // Actual platform commission taken from the organizer
        $platformCommissionNet = $platformCommission - $commissionReversal;

        // --- Ticket Metrics ---
        $ticketTypes = TicketType::whereIn('event_id', $eventIds)
            ->selectRaw('
                SUM(sold_quantity) as sold,
                SUM(capacity - sold_quantity - reserved_quantity) as available
            ')
            ->first();
            
        $ticketsSold = (int) ($ticketTypes->sold ?? 0);
        $ticketsAvailable = (int) ($ticketTypes->available ?? 0);

        $ticketsAttended = Ticket::whereHas('ticketType', function ($query) use ($eventIds) {
            $query->whereIn('event_id', $eventIds);
        })->where('status', 'checked_in')->count();

        // --- Upcoming Events (Next 14 Days) ---
        $upcomingEvents = Event::where('organization_id', $organization->id)
            ->where('starts_at', '>=', Carbon::now())
            ->orderBy('starts_at', 'asc')
            ->take(3)
            ->get();

        // --- Recent Orders ---
        $recentOrders = Order::whereIn('event_id', $eventIds)
            ->whereIn('status', ['paid', 'refunded'])
            ->with(['event:id,public_id,title'])
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        // --- Sales Chart (Last 30 days) ---
        $thirtyDaysAgo = Carbon::now()->subDays(29)->startOfDay();
        
        $salesByDay = Order::whereIn('event_id', $eventIds)
            ->whereIn('status', ['paid', 'refunded'])
            ->where('updated_at', '>=', $thirtyDaysAgo)
            ->selectRaw('DATE(updated_at) as date, SUM(total_amount) as total')
            ->groupBy(DB::raw('DATE(updated_at)'))
            ->orderBy('date', 'asc')
            ->get();

        // Fill missing days
        $salesChart = [];
        for ($i = 0; $i < 30; $i++) {
            $date = Carbon::now()->subDays(29 - $i)->format('Y-m-d');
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
            })->values()
        ]);
    }
}
