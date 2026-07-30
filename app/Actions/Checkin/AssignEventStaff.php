<?php

namespace App\Actions\Checkin;

use App\Models\Event;
use App\Models\EventStaff;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AssignEventStaff
{
    public function execute(Event $event, User $targetUser, User $assignedBy): EventStaff
    {
        Gate::forUser($assignedBy)->authorize('manage', [EventStaff::class, $event]);

        return EventStaff::firstOrCreate([
            'event_id' => $event->id,
            'user_id' => $targetUser->id,
        ], [
            'assigned_by' => $assignedBy->id,
            'role' => 'scanner',
        ]);
    }
}
