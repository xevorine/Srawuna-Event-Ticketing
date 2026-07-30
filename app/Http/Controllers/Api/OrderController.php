<?php

namespace App\Http\Controllers\Api;

use App\Actions\Orders\CancelOrder;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()
            ->with(['event', 'items.ticketType'])
            ->latest()
            ->paginate();

        return response()->json($orders);
    }

    public function show(Request $request, Order $order)
    {
        // Simple authorization for MVP (can be moved to Policy)
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        $order->load(['event', 'items.ticketType', 'attendees']);

        return response()->json($order);
    }

    public function cancel(Request $request, Order $order, CancelOrder $cancelOrder)
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($cancelOrder->execute($order)) {
            return response()->json([
                'message' => 'Order cancelled successfully.',
                'order' => $order->fresh(),
            ]);
        }

        return response()->json([
            'message' => 'Order could not be cancelled. It may not be in pending status.',
        ], 400);
    }
}
