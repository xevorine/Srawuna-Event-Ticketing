<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\EventStaff;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EventStaffPolicy
{
    /**
     * Determine whether the user can manage event staff.
     */
    public function manage(User $user, Event $event): bool
    {
        $member = $user->organizations()
            ->where('organizations.id', $event->organization_id)
            ->first()
            ?->pivot;

        if (!$member) {
            return false;
        }

        // Allow if they can manage checkin or manage members.
        return $member->hasCapability('checkin.manage') || $member->hasCapability('member.manage');
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, EventStaff $eventStaff): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, EventStaff $eventStaff): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, EventStaff $eventStaff): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, EventStaff $eventStaff): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, EventStaff $eventStaff): bool
    {
        return false;
    }
}
