<?php

namespace App\Http\Controllers;

use App\Events\OrderPaid;
use App\Models\Order;
use App\Models\PaymentAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class MockPaymentController extends Controller
{
    /**
     * Show the mock payment confirmation page.
     */
    public function show(Request $request, string $transactionId)
    {
        $attempt = PaymentAttempt::where('transaction_id', $transactionId)
            ->with('order.items.ticketType', 'order.user')
            ->firstOrFail();

        return Inertia::render('MockPayment/Show', [
            'transactionId' => $transactionId,
            'order' => $attempt->order,
            'amount' => $attempt->amount,
        ]);
    }

    /**
     * Simulate a successful payment.
     */
    public function confirm(Request $request, string $transactionId)
    {
        $attempt = PaymentAttempt::where('transaction_id', $transactionId)
            ->where('status', PaymentAttempt::STATUS_PENDING)
            ->with('order.items.ticketType')
            ->firstOrFail();

        DB::transaction(function () use ($attempt) {
            $attempt->update(['status' => PaymentAttempt::STATUS_SUCCESS]);
            $order = $attempt->order;
            $order->update(['status' => Order::STATUS_PAID]);

            foreach ($order->items as $item) {
                $item->ticketType->decrement('reserved_quantity', $item->quantity);
                $item->ticketType->increment('sold_quantity', $item->quantity);
            }

            OrderPaid::dispatch($order);
        });

        return redirect()->route('orders.show', $attempt->order->public_id)
            ->with('success', 'Pembayaran berhasil! Tiket Anda sudah dikirim.');
    }
}
