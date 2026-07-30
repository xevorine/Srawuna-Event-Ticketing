<?php

namespace App\Actions\Events;

use App\Enums\EventReviewDecision;
use App\Enums\EventStatus;
use App\Models\Event;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReviewEvent
{
    public function execute(Event $event, EventReviewDecision $decision, ?string $notes, int $reviewerId): Event
    {
        if ($event->status !== EventStatus::PendingReview->value) {
            throw ValidationException::withMessages([
                'status' => 'Only pending_review events can be reviewed.',
            ]);
        }

        return DB::transaction(function () use ($event, $decision, $notes, $reviewerId) {
            $event->reviews()->create([
                'reviewer_id' => $reviewerId,
                'decision' => $decision->value,
                'notes' => $notes,
                'snapshot' => $event->toArray(),
            ]);

            $status = $decision === EventReviewDecision::Approved
                ? EventStatus::Published->value
                : EventStatus::Draft->value;

            $updates = [
                'status' => $status,
                'updated_by' => $reviewerId,
            ];

            if ($decision === EventReviewDecision::Approved) {
                $updates['published_at'] = now();
            }

            $event->update($updates);

            AuditLogger::log(
                $decision === EventReviewDecision::Approved ? 'event.published' : 'event.rejected',
                $event,
                $notes
            );

            return $event;
        });
    }
}
