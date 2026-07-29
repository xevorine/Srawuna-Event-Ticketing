<?php

namespace Tests\Feature;

use App\Actions\Events\CreateEvent;
use App\Actions\Events\ReviewEvent;
use App\Actions\Events\SubmitEventForReview;
use App\Actions\Events\UpdateEvent;
use App\Enums\EventFormat;
use App\Enums\EventReviewDecision;
use App\Enums\EventStatus;
use App\Enums\OrganizationMemberStatus;
use App\Enums\OrganizationRole;
use App\Enums\OrganizationStatus;
use App\Models\Category;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventLifecycleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_event_lifecycle()
    {
        $user = User::factory()->create();
        $organization = Organization::factory()->create(['status' => OrganizationStatus::Approved]);
        $organization->members()->create([
            'user_id' => $user->id,
            'member_role' => OrganizationRole::Owner,
            'status' => OrganizationMemberStatus::Active,
        ]);
        $category = Category::factory()->create();

        // 1. Create Event
        $createAction = new CreateEvent;
        $event = $createAction->execute($organization, [
            'category_id' => $category->id,
            'title' => 'Test Event',
            'timezone' => 'Asia/Jakarta',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(4),
        ], $user->id);

        $this->assertEquals(EventStatus::Draft->value, $event->status);
        $this->assertEquals($user->id, $event->created_by);

        // 2. Update Event with required fields for publish
        $updateAction = new UpdateEvent;
        $event = $updateAction->execute($event, [
            'summary' => 'This is a summary',
            'description' => 'This is a description',
            'format' => EventFormat::Offline->value,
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
        $submitAction = new SubmitEventForReview;
        $event = $submitAction->execute($event, $user->id);

        $this->assertEquals(EventStatus::PendingReview->value, $event->status);

        // 4. Review Event (Admin)
        $admin = User::factory()->create();
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $admin->roles()->attach($adminRole);

        $reviewAction = new ReviewEvent;
        $event = $reviewAction->execute($event, EventReviewDecision::Approved, 'Looks good', $admin->id);

        $this->assertEquals(EventStatus::Published->value, $event->status);
        $this->assertDatabaseHas('event_reviews', [
            'event_id' => $event->id,
            'decision' => EventReviewDecision::Approved->value,
        ]);
    }
}
