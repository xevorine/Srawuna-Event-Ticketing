<?php

namespace Tests\Feature;

use App\Enums\OrganizationMemberStatus;
use App\Enums\OrganizationRole;
use App\Models\Organization;
use App\Models\OrganizationMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationCapabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_has_all_capabilities()
    {
        $user = User::factory()->create();
        $org = Organization::create([
            'name' => 'Test Org',
            'slug' => 'test-org',
            'email' => 'test@test.com',
            'status' => 'approved',
        ]);
        
        $member = new OrganizationMember([
            'organization_id' => $org->id,
            'user_id' => $user->id,
            'member_role' => OrganizationRole::Owner,
            'status' => OrganizationMemberStatus::Active,
        ]);

        $this->assertTrue($member->hasCapability('event.create'));
        $this->assertTrue($member->hasCapability('refund.request'));
        $this->assertTrue($member->hasCapability('some.random.capability'));
    }

    public function test_baseline_capabilities_are_applied()
    {
        $member = new OrganizationMember([
            'member_role' => OrganizationRole::EventManager,
        ]);

        $this->assertTrue($member->hasCapability('event.create'));
        $this->assertFalse($member->hasCapability('refund.request'));
    }

    public function test_permissions_override_baseline()
    {
        $member = new OrganizationMember([
            'member_role' => OrganizationRole::EventManager,
            'permissions' => [
                'event.create' => false,
                'refund.request' => true,
            ]
        ]);

        $this->assertFalse($member->hasCapability('event.create'));
        $this->assertTrue($member->hasCapability('refund.request'));
    }
}

