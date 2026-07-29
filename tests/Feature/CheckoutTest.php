<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Order;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use App\Jobs\ExpireOrder;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_checkout_tickets_and_reserve_capacity()
    {
        Queue::fake();

        $user = User::factory()->create();
        $event = Event::factory()->create(['status' => 'published']);
        $ticketType = TicketType::factory()->create([
            'event_id' => $event->id,
            'capacity' => 10,
            'sold_quantity' => 0,
            'reserved_quantity' => 0,
            'price' => 100000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->postJson("/api/events/{$event->id}/checkout", [
            'tickets' => [
                [
                    'ticket_type_id' => $ticketType->id,
                    'quantity' => 2,
                    'attendees' => [
                        ['name' => 'John Doe', 'email' => 'john@example.com'],
                        ['name' => 'Jane Doe', 'email' => 'jane@example.com'],
                    ],
                ]
            ]
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('message', 'Order created successfully.');

        $order = Order::first();
        $this->assertEquals($user->id, $order->user_id);
        $this->assertEquals($event->id, $order->event_id);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals(200000, $order->total_amount);

        $this->assertCount(1, $order->items);
        $this->assertCount(2, $order->attendees);

        $ticketType->refresh();
        $this->assertEquals(2, $ticketType->reserved_quantity);

        Queue::assertPushed(ExpireOrder::class, function ($job) use ($order) {
            return $job->orderId === $order->id;
        });
    }

    public function test_cannot_checkout_more_than_capacity()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create(['status' => 'published']);
        $ticketType = TicketType::factory()->create([
            'event_id' => $event->id,
            'capacity' => 10,
            'sold_quantity' => 5,
            'reserved_quantity' => 4, // only 1 left
            'price' => 100000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->postJson("/api/events/{$event->id}/checkout", [
            'tickets' => [
                [
                    'ticket_type_id' => $ticketType->id,
                    'quantity' => 2,
                    'attendees' => [
                        ['name' => 'John Doe', 'email' => 'john@example.com'],
                        ['name' => 'Jane Doe', 'email' => 'jane@example.com'],
                    ],
                ]
            ]
        ]);

        $response->assertStatus(422)
                 ->assertJsonPath('message', "Not enough capacity available for {$ticketType->name}.");
    }

    public function test_user_can_view_their_orders()
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->getJson('/api/orders');
        
        $response->assertStatus(200)
                 ->assertJsonPath('data.0.id', $order->id);
    }

    public function test_user_can_cancel_pending_order()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        $ticketType = TicketType::factory()->create([
            'event_id' => $event->id,
            'capacity' => 10,
            'reserved_quantity' => 2,
        ]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'status' => 'pending'
        ]);
        $order->items()->create([
            'ticket_type_id' => $ticketType->id,
            'quantity' => 2,
            'unit_price' => 100,
            'subtotal' => 200,
        ]);

        $response = $this->actingAs($user)->postJson("/api/orders/{$order->public_id}/cancel");
        $response->assertStatus(200);

        $order->refresh();
        $this->assertEquals('cancelled', $order->status);

        $ticketType->refresh();
        $this->assertEquals(0, $ticketType->reserved_quantity);
    }
}
