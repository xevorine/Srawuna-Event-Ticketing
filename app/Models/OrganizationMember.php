<?php

namespace App\Models;

use App\Enums\OrganizationMemberStatus;
use App\Enums\OrganizationRole;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class OrganizationMember extends Pivot
{
    protected $table = 'organization_members';

    /**
     * @property int $organization_id
     * @property int $user_id
     * @property OrganizationRole $member_role
     * @property array $permissions
     * @property OrganizationMemberStatus $status
     * @property Carbon|null $joined_at
     */
    protected $fillable = [
        'organization_id',
        'user_id',
        'member_role',
        'permissions',
        'status',
        'joined_at',
    ];

    protected function casts(): array
    {
        return [
            'member_role' => OrganizationRole::class,
            'permissions' => 'array',
            'status' => OrganizationMemberStatus::class,
            'joined_at' => 'datetime',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if member has a specific capability.
     */
    public function hasCapability(string $capability): bool
    {
        /** @var OrganizationRole $role */
        $role = $this->getAttribute('member_role');

        if ($role === OrganizationRole::Owner) {
            return true;
        }

        $overrides = $this->permissions ?? [];

        if (array_key_exists($capability, $overrides)) {
            return (bool) $overrides[$capability];
        }

        return $this->getBaselineCapability($capability);
    }

    protected function getBaselineCapability(string $capability): bool
    {
        $roleBaselines = [
            OrganizationRole::Admin->value => [
                'event.create' => true,
                'event.update' => true,
                'event.delete' => true,
                'member.manage' => true,
                'refund.request' => true,
                'ticket.manage' => true,
                'report.export' => true,
                'checkin.manage' => true,
            ],
            OrganizationRole::EventManager->value => [
                'event.create' => true,
                'event.update' => true,
                'event.delete' => false,
                'member.manage' => false,
                'refund.request' => false,
                'ticket.manage' => true,
                'report.export' => true,
                'checkin.manage' => true,
            ],
            OrganizationRole::Finance->value => [
                'event.create' => false,
                'event.update' => false,
                'event.delete' => false,
                'member.manage' => false,
                'refund.request' => true,
                'ticket.manage' => false,
                'report.export' => true,
                'checkin.manage' => false,
            ],
            OrganizationRole::CheckinManager->value => [
                'event.create' => false,
                'event.update' => false,
                'event.delete' => false,
                'member.manage' => false,
                'refund.request' => false,
                'ticket.manage' => false,
                'report.export' => false,
                'checkin.manage' => true,
            ],
            OrganizationRole::Viewer->value => [
                'event.create' => false,
                'event.update' => false,
                'event.delete' => false,
                'member.manage' => false,
                'refund.request' => false,
                'ticket.manage' => false,
                'report.export' => true,
                'checkin.manage' => false,
            ],
        ];

        /** @var OrganizationRole $role */
        $role = $this->getAttribute('member_role');

        return $roleBaselines[$role->value][$capability] ?? false;
    }
}
