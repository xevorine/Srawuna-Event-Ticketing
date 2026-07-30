<?php

namespace App\Policies;

use App\Enums\OrganizationMemberStatus;
use App\Models\Organization;
use App\Models\OrganizationMember;
use App\Models\ReportExport;
use App\Models\User;

class ReportExportPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user, Organization $organization): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $member = OrganizationMember::where('organization_id', $organization->id)
            ->where('user_id', $user->id)
            ->where('status', OrganizationMemberStatus::Active)
            ->first();

        return $member !== null;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ReportExport $reportExport): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $member = OrganizationMember::where('organization_id', $reportExport->organization_id)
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

        return $member !== null;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ReportExport $reportExport): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ReportExport $reportExport): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ReportExport $reportExport): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ReportExport $reportExport): bool
    {
        return false;
    }
}
