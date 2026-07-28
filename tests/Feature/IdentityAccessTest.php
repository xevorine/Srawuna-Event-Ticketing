<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class IdentityAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that user model automatically generates public_id on creation.
     */
    public function test_user_generates_public_id_on_creation(): void
    {
        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        $this->assertNotNull($user->public_id);
        $this->assertIsString($user->public_id);
        $this->assertEquals(36, strlen($user->public_id)); // UUID length is 36 chars
    }

    /**
     * Test user role helper methods and relationships.
     */
    public function test_user_roles_relationship_and_helpers(): void
    {
        $adminRole = Role::create(['name' => 'admin']);
        $organizerRole = Role::create(['name' => 'organizer']);

        $user = User::factory()->create();

        // Initially no roles
        $this->assertFalse($user->isAdmin());
        $this->assertFalse($user->isOrganizer());

        // Attach admin role
        $user->roles()->attach($adminRole);

        // Check helper methods
        $this->assertTrue($user->isAdmin());
        $this->assertFalse($user->isOrganizer());
        $this->assertTrue($user->hasRole('admin'));

        // Attach organizer role
        $user->roles()->attach($organizerRole);
        $this->assertTrue($user->isOrganizer());
        $this->assertTrue($user->hasRole(['admin', 'organizer']));
    }

    /**
     * Test authorization Gates for roles.
     */
    public function test_role_authorization_gates(): void
    {
        $adminRole = Role::create(['name' => 'admin']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        $this->assertTrue(Gate::forUser($user)->allows('admin'));
        $this->assertFalse(Gate::forUser($user)->allows('organizer'));
    }

    /**
     * Test that registration controller assigns participant role by default.
     */
    public function test_user_registration_assigns_participant_role_by_default(): void
    {
        // Seed the participant role first
        $participantRole = Role::create(['name' => 'participant']);

        $response = $this->post('/register', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('/dashboard');

        $user = User::where('email', 'newuser@example.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->isParticipant());
    }
}
