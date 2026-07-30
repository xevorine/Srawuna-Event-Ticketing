<?php

namespace App\Actions\Refunds;

use App\Contracts\PaymentGatewayContract;
use App\Enums\RefundStatus;
use App\Enums\TicketStatus;
use App\Models\Order;
use App\Models\PaymentAttempt;
use App\Models\Refund;
use Exception;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ProcessFullRefund
{
    public function __construct(
        private PaymentGatewayContract $gateway
    ) {}

    public function execute(Refund $refund): void
    {
        DB::transaction(function () use ($refund) {
            $refund = Refund::lockForUpdate()->findOrFail($refund->id);
            $payment = $refund->paymentAttempt()->lockForUpdate()->firstOrFail();
            $order = $refund->order()->lockForUpdate()->firstOrFail();
            $tickets = $order->items()->with('tickets')->get()->flatMap->tickets;

            // Lock tickets
            foreach ($tickets as $ticket) {
                // Lock row
                $ticket->lockForUpdate()->first();
            }

            if ($refund->status === RefundStatus::Succeeded) {
                return; // Idempotent
            }

            if (! in_array($refund->status, [RefundStatus::Approved, RefundStatus::Processing])) {
                throw new InvalidArgumentException('Refund is not in a valid state to be processed.');
            }

            // Validasi full amount (invariant)
            if ($refund->amount !== $order->total_amount) {
                throw new Exception('Refund amount mismatch. Expected full amount.');
            }

            // Panggil provider refund
            $refund->update(['status' => RefundStatus::Processing]);

            try {
                $gatewayResponse = $this->gateway->refund(
                    $payment->transaction_id ?? $payment->public_id,
                    $refund->amount,
                    $refund->idempotency_key
                );

                if ($gatewayResponse['status'] === 'success') {
                    $refund->update([
                        'status' => RefundStatus::Succeeded,
                        'provider_reference' => $gatewayResponse['provider_reference'],
                        'processed_at' => now(),
                    ]);

                    // Set order financial columns
                    $order->update([
                        'ticket_refund_total' => $refund->ticket_amount,
                        'participant_fee_refund_total' => $refund->participant_fee_amount,
                        'commission_reversal_total' => $refund->commission_reversal_amount,
                    ]);

                    // Update related entities based on reason
                    if ($refund->reason === 'duplicate_payment') {
                        $payment->update(['status' => PaymentAttempt::STATUS_REFUNDED]);
                        // Order dan tiket tidak berubah
                    } else {
                        // Void/refund all tickets
                        foreach ($tickets as $ticket) {
                            $ticket->update([
                                'status' => TicketStatus::Refunded,
                                'voided_at' => now(),
                                'void_reason' => 'full_refund',
                            ]);
                        }

                        // Update payment and order status
                        $payment->update(['status' => PaymentAttempt::STATUS_REFUNDED]);
                        $order->update(['status' => Order::STATUS_REFUNDED]);
                    }
                } else {
                    $refund->update(['status' => RefundStatus::Failed]);
                }
            } catch (Exception $e) {
                $refund->update(['status' => RefundStatus::Failed]);
                throw $e;
            }
        });
    }
}
