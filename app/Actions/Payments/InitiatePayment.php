<?php

namespace App\Actions\Payments;

use App\Contracts\PaymentGatewayContract;
use App\Events\OrderPaid;
use App\Models\Order;
use App\Models\PaymentAttempt;
use Exception;
use Illuminate\Support\Facades\DB;

class InitiatePayment
{
    public function __construct(
        private PaymentGatewayContract $gateway
    ) {}

    public function execute(Order $order): array
    {
        if ($order->status !== Order::STATUS_PENDING) {
            throw new Exception('Order is not in pending status.');
        }

        if ($order->total_amount === 0) {
            return $this->handleFreeOrder($order);
        }

        return DB::transaction(function () use ($order) {
            $response = $this->gateway->createTransaction($order);

            PaymentAttempt::create([
                'order_id' => $order->id,
                'gateway' => get_class($this->gateway), // e.g. MockGatewayAdapter
                'provider_order_id' => $response['transaction_id'],
                'transaction_id' => $response['transaction_id'],
                'amount' => $order->total_amount,
                'status' => PaymentAttempt::STATUS_PENDING,
                'payload' => $response,
            ]);

            return [
                'payment_url' => $response['payment_url'],
            ];
        });
    }

    private function handleFreeOrder(Order $order): array
    {
        $result = DB::transaction(function () use ($order) {
            PaymentAttempt::create([
                'order_id' => $order->id,
                'gateway' => 'free',
                'amount' => 0,
                'status' => PaymentAttempt::STATUS_SUCCESS,
                'payment_method' => 'free',
            ]);

            $order->update(['status' => Order::STATUS_PAID]);

            // Finalize inventory
            foreach ($order->items as $item) {
                $item->ticketType->decrement('reserved_quantity', $item->quantity);
                $item->ticketType->increment('sold_quantity', $item->quantity);
            }

            return [
                'payment_url' => null,
                'message' => 'Order is free and has been automatically paid.',
            ];
        });

        // Dispatch outside the transaction so it fires after commit
        OrderPaid::dispatch($order);

        return $result;
    }
}
