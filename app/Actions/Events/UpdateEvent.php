<?php

namespace App\Actions\Events;

use App\Enums\EventStatus;
use App\Models\Event;
use Illuminate\Validation\ValidationException;

class UpdateEvent
{
    public function execute(Event $event, array $data, int $updaterId): Event
    {
        if ($event->status !== EventStatus::Draft->value) {
            // Note: Depending on rules, some fields might be updatable after draft. 
            // For MVP, we'll allow updates to basic info but not core constraints.
            // But if it's draft, everything can be updated.
            if (in_array($event->status, [EventStatus::Cancelled->value, EventStatus::Completed->value])) {
                throw ValidationException::withMessages([
                    'status' => 'Cannot update a completed or cancelled event.',
                ]);
            }
        }

        if (isset($data['title']) && $data['title'] !== $event->title) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['title']) . '-' . strtolower(\Illuminate\Support\Str::random(6));
        }

        $data['updated_by'] = $updaterId;
        
        $event->update($data);

        return $event;
    }
}
