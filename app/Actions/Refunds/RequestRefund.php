<?php

namespace App\Actions\Refunds;

use App\Enums\RefundSource;
use App\Enums\RefundStatus;
use App\Models\Order;
use App\Models\PaymentAttempt;
use App\Models\Refund;
use App\Models\User;
use App\Notifications\RefundRequestedNotification;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;

class RequestRefund
{
    public function execute(Order $order, User $requester, string $reason): Refund
    {
        Gate::forUser($requester)->authorize('requestRefund', [Refund::class, $order]);

        if ($order->status !== Order::STATUS_PAID) {
            throw new InvalidArgumentException('Only paid orders can be refunded.');
        }

        return DB::transaction(function () use ($order, $requester, $reason) {
            // Lock order
            $order = Order::lockForUpdate()->findOrFail($order->id);
            $paymentAttempt = $order->paymentAttempts()->where('status', PaymentAttempt::STATUS_SUCCESS)->firstOrFail();

            // Check if refund already exists
            if (Refund::where('payment_attempt_id', $paymentAttempt->id)->exists()) {
                throw new InvalidArgumentException('Refund request already exists for this payment.');
            }

            // In MVP, we only do full refund.
            // But since the current schema is simplified, we mock the ticket/fee splits.
            $ticketAmount = $order->total_amount;
            $participantFee = 0;
            $commissionReversal = 0; // Simplified for now since we don't have these columns filled

            $refund = Refund::create([
                'payment_attempt_id' => $paymentAttempt->id,
                'order_id' => $order->id,
                'source' => RefundSource::Organizer,
                'requested_by' => $requester->id,
                'idempotency_key' => 'refund-'.$paymentAttempt->id,
                'amount' => $order->total_amount,
                'ticket_amount' => $ticketAmount,
                'participant_fee_amount' => $participantFee,
                'commission_reversal_amount' => $commissionReversal,
                'status' => RefundStatus::Requested,
                'reason' => $reason,
                'requested_at' => now(),
            ]);

            $requester->notify(new RefundRequestedNotification($refund, 'organizer'));
            $order->user->notify(new RefundRequestedNotification($refund, 'buyer'));

            AuditLogger::log('refund.requested', $refund, $reason);

            return $refund;
        });
    }
}
