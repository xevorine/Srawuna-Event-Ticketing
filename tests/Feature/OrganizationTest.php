<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\PlatformSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_effective_commission_rate_uses_default_if_no_override()
    {
        PlatformSetting::create([
            'id' => 1,
            'default_commission_rate_bps' => 500, // 5%
        ]);

        $org = Organization::create([
            'name' => 'Test Org',
            'slug' => 'test-org',
            'email' => 'test@test.com',
            'status' => 'approved',
        ]);

        $this->assertEquals(500, $org->effective_commission_rate_bps);
    }

    public function test_effective_commission_rate_uses_override_if_set()
    {
        PlatformSetting::create([
            'id' => 1,
            'default_commission_rate_bps' => 500,
        ]);

        $org = Organization::create([
            'name' => 'Test Org',
            'slug' => 'test-org',
            'email' => 'test@test.com',
            'status' => 'approved',
            'commission_rate_bps' => 300, // 3% override
        ]);

        $this->assertEquals(300, $org->effective_commission_rate_bps);
    }

    public function test_public_id_is_generated_on_creation()
    {
        $org = Organization::create([
            'name' => 'Test Org',
            'slug' => 'test-org',
            'email' => 'test@test.com',
            'status' => 'approved',
        ]);

        $this->assertNotNull($org->public_id);
    }

    public function test_admin_can_verify_organization()
    {
        $admin = \App\Models\User::factory()->create();
        $role = \App\Models\Role::firstOrCreate(['name' => 'admin']);
        $admin->roles()->attach($role->id);
        
        $org = Organization::create([
            'name' => 'Test Org',
            'slug' => 'test-org',
            'email' => 'test@test.com',
            'status' => 'pending',
        ]);

        $policy = new \App\Policies\OrganizationPolicy();
        $this->assertTrue($policy->verify($admin, $org));
    }

    public function test_non_admin_cannot_verify_organization()
    {
        $user = \App\Models\User::factory()->create();
        $org = Organization::create([
            'name' => 'Test Org',
            'slug' => 'test-org',
            'email' => 'test@test.com',
            'status' => 'pending',
        ]);

        $policy = new \App\Policies\OrganizationPolicy();
        $this->assertFalse($policy->verify($user, $org));
    }
}



