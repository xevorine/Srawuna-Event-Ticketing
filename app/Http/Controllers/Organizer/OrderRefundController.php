<?php

namespace App\Http\Controllers\Organizer;

use App\Actions\Refunds\RequestRefund;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use Illuminate\Http\Request;
use InvalidArgumentException;

class OrderRefundController extends Controller
{
    public function store(Request $request, Event $event, Order $order, RequestRefund $requestRefund)
    {
        \Illuminate\Support\Facades\Gate::authorize('view', $event);

        if ($order->event_id !== $event->id) {
            abort(404);
        }

        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        try {
            $requestRefund->execute($order, $request->user(), $validated['reason']);

            return back()->with('success', 'Permintaan refund berhasil diajukan dan sedang diproses.');
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
