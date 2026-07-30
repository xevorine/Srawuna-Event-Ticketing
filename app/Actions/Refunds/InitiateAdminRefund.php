<?php

namespace App\Actions\Refunds;

use App\Enums\RefundSource;
use App\Enums\RefundStatus;
use App\Models\Order;
use App\Models\PaymentAttempt;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;

class InitiateAdminRefund
{
    public function __construct(
        private ProcessFullRefund $processFullRefund
    ) {}

    public function execute(Order $order, User $admin, string $reason): Refund
    {
        Gate::forUser($admin)->authorize('initiateAdminRefund', [Refund::class, $order]);

        if ($order->status !== Order::STATUS_PAID) {
            throw new InvalidArgumentException('Only paid orders can be refunded.');
        }

        return DB::transaction(function () use ($order, $admin, $reason) {
            // Lock order
            $order = Order::lockForUpdate()->findOrFail($order->id);
            $paymentAttempt = $order->paymentAttempts()->where('status', PaymentAttempt::STATUS_SUCCESS)->firstOrFail();

            // Check if refund already exists
            if (Refund::where('payment_attempt_id', $paymentAttempt->id)->exists()) {
                throw new InvalidArgumentException('Refund request already exists for this payment.');
            }

            // Mocks
            $ticketAmount = $order->total_amount;
            $participantFee = 0;
            $commissionReversal = 0;

            $refund = Refund::create([
                'payment_attempt_id' => $paymentAttempt->id,
                'order_id' => $order->id,
                'source' => RefundSource::PlatformAdmin,
                'approved_by' => $admin->id,
                'idempotency_key' => 'refund-'.$paymentAttempt->id,
                'amount' => $order->total_amount,
                'ticket_amount' => $ticketAmount,
                'participant_fee_amount' => $participantFee,
                'commission_reversal_amount' => $commissionReversal,
                'status' => RefundStatus::Approved,
                'reason' => $reason,
            ]);

            // Directly process it
            $this->processFullRefund->execute($refund);

            return $refund->fresh();
        });
    }
}
