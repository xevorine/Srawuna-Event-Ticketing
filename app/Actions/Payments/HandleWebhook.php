<?php

namespace App\Actions\Payments;

use App\Actions\Refunds\ProcessFullRefund;
use App\Contracts\PaymentGatewayContract;
use App\Enums\RefundSource;
use App\Enums\RefundStatus;
use App\Events\OrderPaid;
use App\Models\Order;
use App\Models\PaymentAttempt;
use App\Models\Refund;
use Exception;
use Illuminate\Support\Facades\DB;

class HandleWebhook
{
    public function __construct(
        private PaymentGatewayContract $gateway
    ) {}

    public function execute(string $transactionId, array $payload): void
    {
        DB::transaction(function () use ($transactionId, $payload) {
            $attempt = PaymentAttempt::where('transaction_id', $transactionId)->lockForUpdate()->first();

            if (! $attempt) {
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
                } elseif ($order->status === Order::STATUS_EXPIRED) {
                    // Late payment after expiry -> system refund
                    $order->update(['paid_at' => now()]); // record without moving counters

                    $refund = Refund::create([
                        'payment_attempt_id' => $attempt->id,
                        'order_id' => $order->id,
                        'source' => RefundSource::System,
                        'status' => RefundStatus::Approved,
                        'reason' => 'late_payment_after_expiry',
                        'idempotency_key' => 'refund-'.$attempt->id,
                        'amount' => $order->total_amount,
                        'ticket_amount' => $order->total_amount,
                        'participant_fee_amount' => 0,
                        'commission_reversal_amount' => 0,
                    ]);

                    app(ProcessFullRefund::class)->execute($refund);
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
