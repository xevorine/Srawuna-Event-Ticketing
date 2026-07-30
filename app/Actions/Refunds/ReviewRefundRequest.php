<?php

namespace App\Actions\Refunds;

use App\Enums\RefundSource;
use App\Enums\RefundStatus;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Illuminate\Support\Facades\Gate;

class ReviewRefundRequest
{
    public function __construct(
        private ProcessFullRefund $processFullRefund
    ) {}

    public function execute(Refund $refund, User $admin, string $decision, ?string $rejectReason = null): Refund
    {
        Gate::forUser($admin)->authorize('review', $refund);

        if ($refund->source !== RefundSource::Organizer || $refund->status !== RefundStatus::Requested) {
            throw new InvalidArgumentException("Can only review organizer refund requests that are in requested status.");
        }

        return DB::transaction(function () use ($refund, $admin, $decision, $rejectReason) {
            $refund = Refund::lockForUpdate()->findOrFail($refund->id);

            if ($decision === 'approve') {
                $refund->update([
                    'status' => RefundStatus::Approved,
                    'approved_by' => $admin->id,
                ]);

                // Proceed to processing
                $this->processFullRefund->execute($refund);
            } elseif ($decision === 'reject') {
                if (empty($rejectReason)) {
                    throw new InvalidArgumentException("Reject reason is required when rejecting a refund.");
                }
                
                $refund->update([
                    'status' => RefundStatus::Rejected,
                    'reject_reason' => $rejectReason,
                ]);
            } else {
                throw new InvalidArgumentException("Invalid decision. Must be approve or reject.");
            }

            return $refund->fresh();
        });
    }
}
