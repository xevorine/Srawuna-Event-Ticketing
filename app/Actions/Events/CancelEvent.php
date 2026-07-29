<?php

namespace App\Actions\Events;

use App\Enums\EventStatus;
use App\Models\Event;
use Illuminate\Validation\ValidationException;

class CancelEvent
{
    public function execute(Event $event, string $reason, int $cancellerId): Event
    {
        if ($event->status === EventStatus::Completed->value || $event->status === EventStatus::Cancelled->value) {
            throw ValidationException::withMessages([
                'status' => 'Cannot cancel an event that is already completed or cancelled.',
            ]);
        }

        if (empty($reason)) {
            throw ValidationException::withMessages([
                'reason' => 'Cancellation reason is required.',
            ]);
        }

        $event->update([
            'status' => EventStatus::Cancelled->value,
            'cancellation_reason' => $reason,
            'cancelled_at' => now(),
            'updated_by' => $cancellerId,
        ]);

        return $event;
    }
}
