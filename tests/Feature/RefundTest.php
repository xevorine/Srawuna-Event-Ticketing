<?php

namespace Tests\Feature;

use App\Actions\Payments\HandleWebhook;
use App\Enums\OrganizationMemberStatus;
use App\Enums\OrganizationRole;
use App\Enums\RefundSource;
use App\Enums\RefundStatus;
use App\Enums\TicketStatus;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Organization;
use App\Models\OrganizationMember;
use App\Models\PaymentAttempt;
use App\Models\Refund;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RefundTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $owner;

    private User $viewer;

    private Organization $organization;

    private Event $event;

    private Order $order;

    private PaymentAttempt $payment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $this->admin->roles()->attach(Role::create(['name' => 'admin']));

        $this->owner = User::factory()->create();
        $this->viewer = User::factory()->create();

        $this->organization = Organization::factory()->create();
        OrganizationMember::create([
            'organization_id' => $this->organization->id,
            'user_id' => $this->owner->id,
            'member_role' => OrganizationRole::Owner,
            'status' => OrganizationMemberStatus::Active,
        ]);
        OrganizationMember::create([
            'organization_id' => $this->organization->id,
            'user_id' => $this->viewer->id,
            'member_role' => OrganizationRole::Viewer,
            'status' => OrganizationMemberStatus::Active,
        ]);

        $this->event = Event::factory()->create(['organization_id' => $this->organization->id]);
        $ticketType = TicketType::factory()->create(['event_id' => $this->event->id, 'price' => 10000]);

        $participant = User::factory()->create();
        $this->order = Order::factory()->create([
            'event_id' => $this->event->id,
            'user_id' => $participant->id,
            'status' => Order::STATUS_PAID,
            'total_amount' => 10000,
        ]);

        $orderItem = OrderItem::factory()->create([
            'order_id' => $this->order->id,
            'ticket_type_id' => $ticketType->id,
            'quantity' => 1,
            'unit_price' => 10000,
            'subtotal' => 10000,
        ]);

        $attendee = Attendee::factory()->create([
            'order_id' => $this->order->id,
            'order_item_id' => $orderItem->id,
            'ticket_type_id' => $ticketType->id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        Ticket::factory()->create([
            'order_item_id' => $orderItem->id,
            'order_item_attendee_id' => $attendee->id,
            'ticket_type_id' => $ticketType->id,
            'owner_user_id' => $participant->id,
            'status' => TicketStatus::Active,
        ]);

        $this->payment = PaymentAttempt::factory()->create([
            'order_id' => $this->order->id,
            'status' => PaymentAttempt::STATUS_SUCCESS,
            'amount' => 10000,
        ]);
    }

    public function test_organizer_with_capability_can_request_refund()
    {
        $response = $this->actingAs($this->owner)->postJson("/api/orders/{$this->order->public_id}/refund", [
            'reason' => 'Customer requested',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('refunds', [
            'order_id' => $this->order->id,
            'source' => RefundSource::Organizer->value,
            'status' => RefundStatus::Requested->value,
            'requested_by' => $this->owner->id,
        ]);
    }

    public function test_organizer_without_capability_cannot_request_refund()
    {
        $response = $this->actingAs($this->viewer)->postJson("/api/orders/{$this->order->public_id}/refund", [
            'reason' => 'Customer requested',
        ]);

        $response->assertStatus(403);
    }

    public function test_request_refund_for_unpaid_order_is_rejected()
    {
        $this->order->update(['status' => Order::STATUS_PENDING]);

        $response = $this->actingAs($this->owner)->postJson("/api/orders/{$this->order->public_id}/refund", [
            'reason' => 'Customer requested',
        ]);

        $response->assertStatus(422);
    }

    public function test_admin_approve_processes_full_refund()
    {
        $refund = Refund::factory()->create([
            'order_id' => $this->order->id,
            'payment_attempt_id' => $this->payment->id,
            'requested_by' => $this->owner->id,
            'source' => RefundSource::Organizer,
            'status' => RefundStatus::Requested,
            'amount' => 10000,
        ]);

        $response = $this->actingAs($this->admin)->postJson("/api/refunds/{$refund->public_id}/review", [
            'decision' => 'approve',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('refunds', [
            'id' => $refund->id,
            'status' => RefundStatus::Succeeded->value,
            'approved_by' => $this->admin->id,
        ]);

        $this->assertEquals(Order::STATUS_REFUNDED, $this->order->fresh()->status);
        $this->assertEquals(TicketStatus::Refunded, $this->order->items()->first()->tickets()->first()->status);
        $this->assertEquals(PaymentAttempt::STATUS_REFUNDED, $this->payment->fresh()->status);
    }

    public function test_admin_reject_refund()
    {
        $refund = Refund::factory()->create([
            'order_id' => $this->order->id,
            'payment_attempt_id' => $this->payment->id,
            'requested_by' => $this->owner->id,
            'source' => RefundSource::Organizer,
            'status' => RefundStatus::Requested,
            'amount' => 10000,
        ]);

        $response = $this->actingAs($this->admin)->postJson("/api/refunds/{$refund->public_id}/review", [
            'decision' => 'reject',
            'reject_reason' => 'Not eligible',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('refunds', [
            'id' => $refund->id,
            'status' => RefundStatus::Rejected->value,
        ]);

        $this->assertEquals(Order::STATUS_PAID, $this->order->fresh()->status);
    }

    public function test_admin_can_initiate_direct_refund()
    {
        $response = $this->actingAs($this->admin)->postJson("/api/orders/{$this->order->public_id}/admin-refund", [
            'reason' => 'Event cancelled',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('refunds', [
            'order_id' => $this->order->id,
            'source' => RefundSource::PlatformAdmin->value,
            'status' => RefundStatus::Succeeded->value,
            'approved_by' => $this->admin->id,
        ]);

        $this->assertEquals(Order::STATUS_REFUNDED, $this->order->fresh()->status);
    }

    public function test_late_payment_after_expiry_triggers_system_refund()
    {
        $this->order->update(['status' => Order::STATUS_EXPIRED]);
        $this->payment->update(['status' => PaymentAttempt::STATUS_PENDING]);

        $action = app(HandleWebhook::class);
        $action->execute($this->payment->transaction_id, []);

        $this->assertDatabaseHas('refunds', [
            'order_id' => $this->order->id,
            'source' => RefundSource::System->value,
            'reason' => 'late_payment_after_expiry',
            'status' => RefundStatus::Succeeded->value,
        ]);

        $this->assertEquals(Order::STATUS_REFUNDED, $this->order->fresh()->status);
    }
}
