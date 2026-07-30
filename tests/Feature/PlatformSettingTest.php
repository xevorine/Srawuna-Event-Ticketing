<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformSettingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'organizer']);
        Role::firstOrCreate(['name' => 'participant']);
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('name', 'admin')->first());

        return $admin;
    }

    private function createOrganizer(): User
    {
        $organizer = User::factory()->create();
        $organizer->roles()->attach(Role::where('name', 'organizer')->first());

        return $organizer;
    }

    public function test_admin_can_read_settings(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->getJson('/api/admin/settings');

        $response->assertStatus(200)
            ->assertJsonStructure(['data' => ['default_commission_rate_bps', 'participant_fee_enabled', 'participant_fee_rate_bps']]);
    }

    public function test_admin_can_update_settings(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->putJson('/api/admin/settings', [
            'default_commission_rate_bps' => 600,
            'participant_fee_enabled' => true,
            'participant_fee_rate_bps' => 1500,
            'reason' => 'Updating for new year promotion',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.default_commission_rate_bps', 600)
            ->assertJsonPath('data.participant_fee_enabled', true)
            ->assertJsonPath('data.participant_fee_rate_bps', 1500);

        $this->assertDatabaseHas('platform_settings', [
            'id' => 1,
            'default_commission_rate_bps' => 600,
            'participant_fee_enabled' => true,
            'participant_fee_rate_bps' => 1500,
            'updated_by' => $admin->id,
        ]);
    }

    public function test_non_admin_cannot_access_settings(): void
    {
        $organizer = $this->createOrganizer();

        $this->actingAs($organizer)->getJson('/api/admin/settings')
            ->assertStatus(403);

        $this->actingAs($organizer)->putJson('/api/admin/settings', [
            'default_commission_rate_bps' => 600,
            'participant_fee_enabled' => true,
            'participant_fee_rate_bps' => 1500,
            'reason' => 'Updating for new year promotion',
        ])->assertStatus(403);
    }

    public function test_unauthenticated_user_cannot_access_settings(): void
    {
        $this->getJson('/api/admin/settings')->assertStatus(401);

        $this->putJson('/api/admin/settings', [
            'default_commission_rate_bps' => 600,
            'participant_fee_enabled' => true,
            'participant_fee_rate_bps' => 1500,
            'reason' => 'Test reason',
        ])->assertStatus(401);
    }

    public function test_commission_rate_validation(): void
    {
        $admin = $this->createAdmin();

        // Must be positive
        $this->actingAs($admin)->putJson('/api/admin/settings', [
            'default_commission_rate_bps' => -100,
            'participant_fee_enabled' => false,
            'reason' => 'Test reason',
        ])->assertStatus(422)->assertJsonValidationErrors(['default_commission_rate_bps']);

        // Must be max 10000 (100%)
        $this->actingAs($admin)->putJson('/api/admin/settings', [
            'default_commission_rate_bps' => 10001,
            'participant_fee_enabled' => false,
            'reason' => 'Test reason',
        ])->assertStatus(422)->assertJsonValidationErrors(['default_commission_rate_bps']);
    }

    public function test_reason_is_required_for_updates(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->putJson('/api/admin/settings', [
            'default_commission_rate_bps' => 600,
            'participant_fee_enabled' => false,
        ])->assertStatus(422)->assertJsonValidationErrors(['reason']);
    }
}
