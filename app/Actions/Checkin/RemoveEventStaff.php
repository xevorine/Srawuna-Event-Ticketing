<?php

namespace App\Actions\Checkin;

use App\Models\Event;
use App\Models\EventStaff;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class RemoveEventStaff
{
    public function execute(Event $event, User $targetUser, User $removedBy): void
    {
        Gate::forUser($removedBy)->authorize('manage', [EventStaff::class, $event]);

        EventStaff::where('event_id', $event->id)
            ->where('user_id', $targetUser->id)
            ->delete();
    }
}
