<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Order;
use App\Models\PaymentAttempt;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_order_automatically_marked_as_paid()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create(['status' => 'published']);
        $ticketType = TicketType::factory()->create([
            'event_id' => $event->id,
            'capacity' => 10,
            'price' => 0, // Free
        ]);

        $response = $this->actingAs($user)->postJson("/api/events/{$event->id}/checkout", [
            'tickets' => [
                [
                    'ticket_type_id' => $ticketType->id,
                    'quantity' => 1,
                    'attendees' => [
                        ['name' => 'John Doe', 'email' => 'john@example.com'],
                    ],
                ],
            ],
        ]);

        $response->assertStatus(201);
        $order = Order::first();

        $this->assertEquals('paid', $order->status);
        $this->assertCount(1, $order->paymentAttempts);
        $this->assertEquals('success', $order->paymentAttempts->first()->status);
        $this->assertEquals('free', $order->paymentAttempts->first()->gateway);

        $ticketType->refresh();
        $this->assertEquals(0, $ticketType->reserved_quantity);
        $this->assertEquals(1, $ticketType->sold_quantity);
    }

    public function test_can_initiate_payment()
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'total_amount' => 100000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->postJson("/api/orders/{$order->public_id}/pay");

        $response->assertStatus(200)
            ->assertJsonStructure(['payment_url']);

        $this->assertCount(1, $order->paymentAttempts);
        $this->assertEquals('pending', $order->paymentAttempts->first()->status);
    }

    public function test_webhook_can_mark_order_paid_and_finalize_inventory()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        $ticketType = TicketType::factory()->create([
            'event_id' => $event->id,
            'capacity' => 10,
            'reserved_quantity' => 1,
            'sold_quantity' => 0,
        ]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'total_amount' => 100000,
            'status' => 'pending',
        ]);
        $order->items()->create([
            'ticket_type_id' => $ticketType->id,
            'quantity' => 1,
            'unit_price' => 100000,
            'subtotal' => 100000,
        ]);

        $attempt = PaymentAttempt::factory()->create([
            'order_id' => $order->id,
            'transaction_id' => 'tx-123',
            'status' => 'pending',
        ]);

        $statusCode = '200';
        $grossAmount = '100000.00';
        $serverKey = 'test-midtrans-server-key';
        config(['services.midtrans.server_key' => $serverKey]);

        $response = $this->postJson('/api/webhooks/payment', [
            'order_id' => 'tx-123',
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'signature_key' => hash('sha512', 'tx-123'.$statusCode.$grossAmount.$serverKey),
        ]);

        $response->assertStatus(200);

        $attempt->refresh();
        $this->assertEquals('success', $attempt->status);

        $order->refresh();
        $this->assertEquals('paid', $order->status);

        $ticketType->refresh();
        $this->assertEquals(0, $ticketType->reserved_quantity);
        $this->assertEquals(1, $ticketType->sold_quantity);
    }
}
