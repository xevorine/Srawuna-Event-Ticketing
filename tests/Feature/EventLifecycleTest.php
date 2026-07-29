<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EventLifecycleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_event_lifecycle()
    {
        $user = \App\Models\User::factory()->create();
        $organization = \App\Models\Organization::factory()->create(['status' => \App\Enums\OrganizationStatus::Approved]);
        $organization->members()->create([
            'user_id' => $user->id,
            'member_role' => \App\Enums\OrganizationRole::Owner,
            'status' => \App\Enums\OrganizationMemberStatus::Active,
        ]);
        $category = \App\Models\Category::factory()->create();

        // 1. Create Event
        $createAction = new \App\Actions\Events\CreateEvent();
        $event = $createAction->execute($organization, [
            'category_id' => $category->id,
            'title' => 'Test Event',
            'timezone' => 'Asia/Jakarta',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(4),
        ], $user->id);

        $this->assertEquals(\App\Enums\EventStatus::Draft->value, $event->status);
        $this->assertEquals($user->id, $event->created_by);

        // 2. Update Event with required fields for publish
        $updateAction = new \App\Actions\Events\UpdateEvent();
        $event = $updateAction->execute($event, [
            'summary' => 'This is a summary',
            'description' => 'This is a description',
            'format' => \App\Enums\EventFormat::Offline->value,
            'timezone' => 'Asia/Jakarta',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(4),
            'venue_name' => 'Gedung Sate',
            'venue_address' => 'Jl. Diponegoro',
            'city' => 'Bandung',
            'terms' => 'Terms and conditions',
            'refund_policy' => 'No refund',
        ], $user->id);

        // 3. Submit for Review
        $submitAction = new \App\Actions\Events\SubmitEventForReview();
        $event = $submitAction->execute($event, $user->id);

        $this->assertEquals(\App\Enums\EventStatus::PendingReview->value, $event->status);

        // 4. Review Event (Admin)
        $admin = \App\Models\User::factory()->create();
        $adminRole = \App\Models\Role::firstOrCreate(['name' => 'admin']);
        $admin->roles()->attach($adminRole);

        $reviewAction = new \App\Actions\Events\ReviewEvent();
        $event = $reviewAction->execute($event, \App\Enums\EventReviewDecision::Approved, 'Looks good', $admin->id);

        $this->assertEquals(\App\Enums\EventStatus::Published->value, $event->status);
        $this->assertDatabaseHas('event_reviews', [
            'event_id' => $event->id,
            'decision' => \App\Enums\EventReviewDecision::Approved->value,
        ]);
    }
}
