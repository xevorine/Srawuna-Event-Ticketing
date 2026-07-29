<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EventPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Event $event): bool
    {
        if ($event->status === \App\Enums\EventStatus::Published->value) {
            return true;
        }

        if ($user === null) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $member = \App\Models\OrganizationMember::where('organization_id', $event->organization_id)
            ->where('user_id', $user->id)
            ->where('status', \App\Enums\OrganizationMemberStatus::Active)
            ->first();

        return $member !== null;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, \App\Models\Organization $organization): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $member = \App\Models\OrganizationMember::where('organization_id', $organization->id)
            ->where('user_id', $user->id)
            ->where('status', \App\Enums\OrganizationMemberStatus::Active)
            ->first();

        return $member !== null && $member->hasCapability('event.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Event $event): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $member = \App\Models\OrganizationMember::where('organization_id', $event->organization_id)
            ->where('user_id', $user->id)
            ->where('status', \App\Enums\OrganizationMemberStatus::Active)
            ->first();

        return $member !== null && $member->hasCapability('event.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Event $event): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $member = \App\Models\OrganizationMember::where('organization_id', $event->organization_id)
            ->where('user_id', $user->id)
            ->where('status', \App\Enums\OrganizationMemberStatus::Active)
            ->first();

        return $member !== null && $member->hasCapability('event.delete');
    }

    /**
     * Determine whether the user can publish the model.
     */
    public function publish(User $user, Event $event): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $member = \App\Models\OrganizationMember::where('organization_id', $event->organization_id)
            ->where('user_id', $user->id)
            ->where('status', \App\Enums\OrganizationMemberStatus::Active)
            ->first();

        if ($member === null) {
            return false;
        }

        return in_array($member->member_role, [\App\Enums\OrganizationRole::Owner, \App\Enums\OrganizationRole::Admin], true);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Event $event): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Event $event): bool
    {
        return false;
    }
}
