<?php

namespace App\Policies;

use App\Enums\EventStatus;
use App\Enums\OrganizationMemberStatus;
use App\Enums\OrganizationRole;
use App\Models\Event;
use App\Models\Organization;
use App\Models\OrganizationMember;
use App\Models\User;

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
        if ($event->status === EventStatus::Published->value) {
            return true;
        }

        if ($user === null) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $member = OrganizationMember::where('organization_id', $event->organization_id)
            ->where('user_id', $user->id)
            ->where('status', OrganizationMemberStatus::Active)
            ->first();

        return $member !== null;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Organization $organization): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $member = OrganizationMember::where('organization_id', $organization->id)
            ->where('user_id', $user->id)
            ->where('status', OrganizationMemberStatus::Active)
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

        $member = OrganizationMember::where('organization_id', $event->organization_id)
            ->where('user_id', $user->id)
            ->where('status', OrganizationMemberStatus::Active)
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

        $member = OrganizationMember::where('organization_id', $event->organization_id)
            ->where('user_id', $user->id)
            ->where('status', OrganizationMemberStatus::Active)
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

        $member = OrganizationMember::where('organization_id', $event->organization_id)
            ->where('user_id', $user->id)
            ->where('status', OrganizationMemberStatus::Active)
            ->first();

        if ($member === null) {
            return false;
        }

        return in_array($member->member_role, [OrganizationRole::Owner, OrganizationRole::Admin], true);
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
