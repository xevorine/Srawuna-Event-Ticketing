<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Roles
        $adminRole = Role::create(['name' => 'admin']);
        $organizerRole = Role::create(['name' => 'organizer']);
        $participantRole = Role::create(['name' => 'participant']);

        // 2. Seed Users and attach Roles
        $adminUser = User::factory()->create([
            'name' => 'Platform Admin',
            'email' => 'admin@srawuna.test',
        ]);
        $adminUser->roles()->attach($adminRole);

        $organizerUser = User::factory()->create([
            'name' => 'Event Organizer',
            'email' => 'organizer@srawuna.test',
        ]);
        $organizerUser->roles()->attach($organizerRole);

        $organization = \App\Models\Organization::create([
            'name' => 'Srawuna Official',
            'slug' => 'srawuna-official',
            'email' => 'organizer@srawuna.test',
            'status' => 'approved',
        ]);
        $organization->members()->create([
            'user_id' => $organizerUser->id,
            'member_role' => 'owner',
            'status' => 'active',
            'joined_at' => now()
        ]);

        $participantUser = User::factory()->create([
            'name' => 'Ticket Buyer',
            'email' => 'participant@srawuna.test',
        ]);
        $participantUser->roles()->attach($participantRole);

        // 3. Seed Basic Categories
        $categories = ['Musik', 'Workshop', 'Seni & Budaya', 'Konferensi', 'Olahraga'];
        foreach ($categories as $cat) {
            \App\Models\Category::firstOrCreate(
                ['name' => $cat],
                [
                    'slug' => \Illuminate\Support\Str::slug($cat),
                    'is_active' => true,
                ]
            );
        }

        // 4. Mock Data for Figma UI Testing (Removed to allow manual input)
        // $this->call([
        //     MockDataSeeder::class,
        // ]);
    }
}
