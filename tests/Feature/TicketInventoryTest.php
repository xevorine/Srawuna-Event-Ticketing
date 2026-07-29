<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketInventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_ticket_type()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();

        $response = $this->actingAs($user)->postJson("/api/events/{$event->id}/ticket-types", [
            'name' => 'Regular',
            'description' => 'Regular ticket',
            'price' => 100000,
            'currency' => 'IDR',
            'capacity' => 100,
            'min_per_order' => 1,
            'max_per_order' => 4,
            'sales_start_at' => now()->addDay()->toIso8601String(),
            'sales_end_at' => now()->addDays(5)->toIso8601String(),
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Regular')
            ->assertJsonPath('data.capacity', 100);

        $this->assertDatabaseHas('ticket_types', [
            'name' => 'Regular',
            'capacity' => 100,
            'reserved_quantity' => 0,
            'sold_quantity' => 0,
            'event_id' => $event->id,
        ]);
    }

    public function test_can_update_ticket_type()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        $ticketType = TicketType::factory()->create(['event_id' => $event->id, 'capacity' => 50]);

        $response = $this->actingAs($user)->putJson("/api/events/{$event->id}/ticket-types/{$ticketType->id}", [
            'capacity' => 150,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.capacity', 150);

        $this->assertDatabaseHas('ticket_types', [
            'id' => $ticketType->id,
            'capacity' => 150,
        ]);
    }

    public function test_cannot_reduce_capacity_below_sold_and_reserved()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        $ticketType = TicketType::factory()->create([
            'event_id' => $event->id,
            'capacity' => 100,
            'sold_quantity' => 20,
            'reserved_quantity' => 10,
        ]);

        $response = $this->actingAs($user)->putJson("/api/events/{$event->id}/ticket-types/{$ticketType->id}", [
            'capacity' => 25, // Less than 30 (sold + reserved)
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['capacity']);
    }

    public function test_cannot_set_sales_end_date_after_event_start()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create(['starts_at' => now()->addDays(5)]);

        $response = $this->actingAs($user)->postJson("/api/events/{$event->id}/ticket-types", [
            'name' => 'Late Ticket',
            'price' => 100000,
            'capacity' => 100,
            'sales_start_at' => now()->addDay()->toIso8601String(),
            'sales_end_at' => now()->addDays(10)->toIso8601String(), // After event starts_at
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['sales_end_at']);
    }

    public function test_cannot_delete_ticket_type_with_sold_quantity()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        $ticketType = TicketType::factory()->create([
            'event_id' => $event->id,
            'sold_quantity' => 1,
        ]);

        $response = $this->actingAs($user)->deleteJson("/api/events/{$event->id}/ticket-types/{$ticketType->id}");

        $response->assertStatus(422);

        $this->assertDatabaseHas('ticket_types', [
            'id' => $ticketType->id,
        ]);
    }

    public function test_can_delete_ticket_type_with_no_sales()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        $ticketType = TicketType::factory()->create([
            'event_id' => $event->id,
            'sold_quantity' => 0,
            'reserved_quantity' => 0,
        ]);

        $response = $this->actingAs($user)->deleteJson("/api/events/{$event->id}/ticket-types/{$ticketType->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('ticket_types', [
            'id' => $ticketType->id,
        ]);
    }
}
