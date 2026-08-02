<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    /**
     * Display a listing of the user's orders.
     */
    public function index(Request $request): Response
    {
        $orders = $request->user()->orders()
            ->with(['event']) // minimal data for list
            ->orderByDesc('created_at')
            ->get();

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
        ]);
    }

    /**
     * Display the specified order.
     */
    public function show(Request $request, Order $order): Response
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        $order->load(['event', 'items.ticketType', 'attendees']);

        $latestAttempt = $order->paymentAttempts()
            ->where('status', 'pending')
            ->latest()
            ->first();

        $snapToken = $latestAttempt?->payload['snap_token'] ?? session('snap_token');

        return Inertia::render('Orders/Show', [
            'order' => $order,
            'snapToken' => $snapToken,
        ]);
    }
}
