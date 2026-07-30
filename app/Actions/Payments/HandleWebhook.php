<?php

namespace App\Actions\Payments;

use App\Contracts\PaymentGatewayContract;
use App\Events\OrderPaid;
use App\Models\Order;
use App\Models\PaymentAttempt;
use Illuminate\Support\Facades\DB;
use Exception;

class HandleWebhook
{
    public function __construct(
        private PaymentGatewayContract $gateway
    ) {}

    public function execute(string $transactionId, array $payload): void
    {
        DB::transaction(function () use ($transactionId, $payload) {
            $attempt = PaymentAttempt::where('transaction_id', $transactionId)->lockForUpdate()->first();

            if (!$attempt) {
                throw new Exception("Payment attempt not found for transaction: {$transactionId}");
            }

            if ($attempt->status !== PaymentAttempt::STATUS_PENDING) {
                // Already processed (Idempotency)
                return;
            }

            // Verify with gateway (optional depending on gateway, some rely purely on signature)
            $verification = $this->gateway->verifyTransaction($transactionId);

            if ($verification['status'] === 'success') {
                $attempt->update([
                    'status' => PaymentAttempt::STATUS_SUCCESS,
                    'payload' => $payload,
                ]);

                $order = $attempt->order()->lockForUpdate()->first();
                if ($order->status === Order::STATUS_PENDING) {
                    $order->update(['status' => Order::STATUS_PAID]);
                    
                    // Finalize inventory
                    foreach ($order->items as $item) {
                        $item->ticketType->decrement('reserved_quantity', $item->quantity);
                        $item->ticketType->increment('sold_quantity', $item->quantity);
                    }

                    // Dispatch domain event: triggers ticket issuance after commit
                        OrderPaid::dispatch($order);
                }
            } elseif ($verification['status'] === 'failed') {
                $attempt->update([
                    'status' => PaymentAttempt::STATUS_FAILED,
                    'payload' => $payload,
                ]);
            }
        });
    }
}
