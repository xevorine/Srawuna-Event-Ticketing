<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->withoutVite();
        
        $this->organizerRole = Role::firstOrCreate(['name' => 'organizer']);
        
        $this->user = User::factory()->create();
        $this->user->roles()->attach($this->organizerRole);

        $this->organization = Organization::factory()->create(['status' => 'approved']);
        $this->organization->members()->create([
            'user_id' => $this->user->id,
            'member_role' => 'owner',
            'status' => 'active',
            'joined_at' => now(),
        ]);
    }

    public function test_team_index_requires_authentication()
    {
        $response = $this->get(route('organizer.team.index'));
        $response->assertRedirect('/login');
    }

    public function test_team_index_renders_members()
    {
        // Add another member
        $member2 = User::factory()->create();
        $this->organization->members()->create([
            'user_id' => $member2->id,
            'member_role' => 'admin',
            'status' => 'active',
            'joined_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('organizer.team.index'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Organizer/Team/Index')
            ->has('members', 2)
        );
    }
}
