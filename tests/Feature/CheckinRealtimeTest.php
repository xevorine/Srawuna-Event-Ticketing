<?php

namespace Tests\Feature;

use App\Enums\CheckinResult;
use App\Enums\OrganizationRole;
use App\Enums\TicketStatus;
use App\Events\TicketScanned;
use App\Models\CheckinAttempt;
use App\Models\Event;
use App\Models\EventStaff;
use App\Models\Order;
use App\Models\Organization;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event as EventFacade;
use Tests\TestCase;

class CheckinRealtimeTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;
    private User $staff;
    private Event $event;
    private Ticket $ticket;
    private Order $order;
    private string $secret = 'plaintext-secret-for-testing';

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->create();
        $this->staff = User::factory()->create();
        
        $this->organization = Organization::factory()->create();
        $this->organization->members()->create(['user_id' => $this->organizer->id, 'member_role' => \App\Enums\OrganizationRole::Owner, 'status' => 'active']);

        $this->event = Event::factory()->create([
            'organization_id' => $this->organization->id,
            'checkin_opens_at' => now()->subHour(),
            'checkin_closes_at' => now()->addHour(),
        ]);

        $ticketType = TicketType::factory()->create(['event_id' => $this->event->id]);
        
        $this->order = Order::factory()->create(['event_id' => $this->event->id, 'status' => 'paid']);
        $orderItem = $this->order->items()->create(['ticket_type_id' => $ticketType->id, 'quantity' => 1, 'unit_price' => 100, 'subtotal' => 100]);

        $attendee = \App\Models\Attendee::factory()->create([
            'order_id' => $this->order->id, 
            'order_item_id' => $orderItem->id,
            'ticket_type_id' => $ticketType->id,
            'name' => 'Test Attendee',
            'email' => 'test@example.com'
        ]);
        $this->ticket = Ticket::factory()->create([
            'order_item_id' => $orderItem->id,
            'ticket_type_id' => $ticketType->id,
            'order_item_attendee_id' => $attendee->id,
            'status' => TicketStatus::Active,
            'ticket_code' => 'TESTCODE12345678',
            'qr_secret_hash' => hash('sha256', $this->secret),
        ]);

        EventStaff::create([
            'event_id' => $this->event->id,
            'user_id' => $this->staff->id,
            'assigned_by' => $this->organizer->id,
            'role' => 'scanner',
        ]);
        
        EventFacade::fake([
            TicketScanned::class,
        ]);
    }

    public function test_scanner_can_checkin_valid_ticket()
    {
        $response = $this->actingAs($this->staff)->postJson("/api/events/{$this->event->id}/checkin/scan", [
            'ticket_code' => 'TESTCODE12345678',
            'secret' => $this->secret,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('result', CheckinResult::Success->value);

        $this->assertEquals(TicketStatus::CheckedIn, $this->ticket->fresh()->status);
        $this->assertDatabaseHas('checkin_attempts', [
            'ticket_id' => $this->ticket->id,
            'result' => CheckinResult::Success->value,
        ]);
    }

    public function test_duplicate_scan_is_rejected()
    {
        $this->ticket->update(['status' => TicketStatus::CheckedIn]);

        $response = $this->actingAs($this->staff)->postJson("/api/events/{$this->event->id}/checkin/scan", [
            'ticket_code' => 'TESTCODE12345678',
            'secret' => $this->secret,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('result', CheckinResult::Duplicate->value);
    }

    public function test_invalid_secret_is_rejected()
    {
        $response = $this->actingAs($this->staff)->postJson("/api/events/{$this->event->id}/checkin/scan", [
            'ticket_code' => 'TESTCODE12345678',
            'secret' => 'wrong-secret',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('result', CheckinResult::InvalidTicket->value);

        $this->assertEquals(TicketStatus::Active, $this->ticket->fresh()->status);
    }

    public function test_wrong_event_scan_is_rejected()
    {
        $otherEvent = Event::factory()->create([
            'organization_id' => $this->event->organization_id,
            'checkin_opens_at' => now()->subHour(),
            'checkin_closes_at' => now()->addHour(),
        ]);
        
        EventStaff::create([
            'event_id' => $otherEvent->id,
            'user_id' => $this->staff->id,
            'assigned_by' => $this->organizer->id,
            'role' => 'scanner',
        ]);

        $response = $this->actingAs($this->staff)->postJson("/api/events/{$otherEvent->id}/checkin/scan", [
            'ticket_code' => 'TESTCODE12345678',
            'secret' => $this->secret,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('result', CheckinResult::WrongEvent->value);
    }

    public function test_void_ticket_is_rejected()
    {
        $this->ticket->update(['status' => TicketStatus::Void]);

        $response = $this->actingAs($this->staff)->postJson("/api/events/{$this->event->id}/checkin/scan", [
            'ticket_code' => 'TESTCODE12345678',
            'secret' => $this->secret,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('result', CheckinResult::TicketVoid->value);
    }

    public function test_window_closed_is_rejected()
    {
        $this->event->update([
            'checkin_closes_at' => now()->subMinute(),
        ]);

        $response = $this->actingAs($this->staff)->postJson("/api/events/{$this->event->id}/checkin/scan", [
            'ticket_code' => 'TESTCODE12345678',
            'secret' => $this->secret,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('result', CheckinResult::WindowClosed->value);
    }

    public function test_scan_broadcasts_event()
    {
        $this->actingAs($this->staff)->postJson("/api/events/{$this->event->id}/checkin/scan", [
            'ticket_code' => 'TESTCODE12345678',
            'secret' => $this->secret,
        ]);

        EventFacade::assertDispatched(TicketScanned::class, function ($event) {
            return $event->attempt->ticket_code === 'TESTCODE12345678'
                && $event->attempt->result === CheckinResult::Success;
        });
    }

    public function test_duplicate_scan_also_broadcasts()
    {
        $this->ticket->update(['status' => TicketStatus::CheckedIn]);

        $this->actingAs($this->staff)->postJson("/api/events/{$this->event->id}/checkin/scan", [
            'ticket_code' => 'TESTCODE12345678',
            'secret' => $this->secret,
        ]);

        EventFacade::assertDispatched(TicketScanned::class, function ($event) {
            return $event->attempt->result === CheckinResult::Duplicate;
        });
    }

    public function test_non_staff_cannot_scan()
    {
        $randomUser = User::factory()->create();

        $response = $this->actingAs($randomUser)->postJson("/api/events/{$this->event->id}/checkin/scan", [
            'ticket_code' => 'TESTCODE12345678',
            'secret' => $this->secret,
        ]);

        $response->assertStatus(403);
    }

    public function test_organizer_can_assign_staff()
    {
        $newStaff = User::factory()->create();

        $response = $this->actingAs($this->organizer)->postJson("/api/events/{$this->event->id}/staff", [
            'user_id' => $newStaff->id,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('event_staff', [
            'event_id' => $this->event->id,
            'user_id' => $newStaff->id,
        ]);
    }

    public function test_cannot_assign_same_user_twice()
    {
        $response = $this->actingAs($this->organizer)->postJson("/api/events/{$this->event->id}/staff", [
            'user_id' => $this->staff->id,
        ]);

        $response->assertStatus(201);
        $this->assertEquals(1, EventStaff::where('event_id', $this->event->id)->where('user_id', $this->staff->id)->count());
    }

    public function test_organizer_can_remove_staff()
    {
        $response = $this->actingAs($this->organizer)->deleteJson("/api/events/{$this->event->id}/staff/{$this->staff->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('event_staff', [
            'event_id' => $this->event->id,
            'user_id' => $this->staff->id,
        ]);
    }

    public function test_non_organizer_cannot_assign_staff()
    {
        $response = $this->actingAs($this->staff)->postJson("/api/events/{$this->event->id}/staff", [
            'user_id' => User::factory()->create()->id,
        ]);

        $response->assertStatus(403);
    }

    public function test_attempt_log_visible_to_organizer()
    {
        CheckinAttempt::create([
            'event_id' => $this->event->id,
            'scanned_by' => $this->staff->id,
            'ticket_code' => 'TESTCODE12345678',
            'result' => CheckinResult::Success,
        ]);

        $response = $this->actingAs($this->organizer)->getJson("/api/events/{$this->event->id}/checkin/attempts");

        $response->assertStatus(200)
            ->assertJsonPath('data.0.ticket_code', 'TESTCODE12345678');
    }

    public function test_checkin_stats_returns_correct_counts()
    {
        $response = $this->actingAs($this->organizer)->getJson("/api/events/{$this->event->id}/checkin/stats");

        $response->assertStatus(200)
            ->assertJsonPath('total_tickets', 1)
            ->assertJsonPath('checked_in', 0);

        $this->ticket->update(['status' => TicketStatus::CheckedIn]);

        $response = $this->actingAs($this->organizer)->getJson("/api/events/{$this->event->id}/checkin/stats");

        $response->assertStatus(200)
            ->assertJsonPath('checked_in', 1);
    }
}
