<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'total_users' => \App\Models\User::count(),
                'total_events' => \App\Models\Event::count(),
                'total_orders' => \App\Models\Order::count(),
                'total_organizers' => \App\Models\Organization::count(),
            ]
        ]);
    }
}
