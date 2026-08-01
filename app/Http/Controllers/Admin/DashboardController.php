<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

use App\Models\AuditLog;
use App\Models\Refund;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $pendingOrgs = Organization::where('status', 'pending')->latest()->take(5)->get();
        $pendingEvents = Event::where('status', 'pending_review')->with('organization')->latest()->take(5)->get();
        $pendingRefunds = Refund::where('status', 'requested')->with('order.event')->latest()->take(5)->get();
        
        $latestAuditLogs = AuditLog::with('user')->latest()->take(5)->get()->map(function ($log) {
            return [
                'action' => $log->action,
                'subject' => class_basename($log->subject_type) . ' #' . $log->subject_id,
                'actor' => $log->user ? $log->user->email : 'System',
                'time' => $log->created_at->format('d M Y H:i'),
            ];
        });

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'total_users' => User::count(),
                'total_events' => Event::count(),
                'total_orders' => Order::count(),
                'total_organizers' => Organization::count(),
            ],
            'pending_orgs' => $pendingOrgs,
            'pending_events' => $pendingEvents,
            'pending_refunds' => $pendingRefunds,
            'audit_logs' => $latestAuditLogs,
        ]);
    }
}
