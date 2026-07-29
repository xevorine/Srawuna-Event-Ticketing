<?php

namespace Tests\Feature;

use App\Actions\Tickets\IssueTickets;
use App\Enums\TicketStatus;
use App\Events\OrderPaid;
use App\Jobs\GenerateTicketPdf;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event as EventFacade;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketingWalletTest extends TestCase
{
    use RefreshDatabase;

    // ─── Helper ──────────────────────────────────────────────────────────────

    /**
     * Create a minimal paid order with one order item and one attendee.
     */
    private function createPaidOrderWithAttendee(
        ?User $user = null,
        string $format = 'offline',
        int $price = 100000
    ): array {
        $user      = $user ?? User::factory()->create();
        $event     = Event::factory()->create([
            'status' => 'published',
            'format' => $format,
            // Provide online access fields for hybrid
            'online_access_url'          => $format === 'hybrid' ? 'https://meet.example.com/room' : null,
            'online_access_instructions' => $format === 'hybrid' ? 'Klik link di atas 5 menit sebelum acara.' : null,
        ]);
        $ticketType = TicketType::factory()->create([
            'event_id'          => $event->id,
            'price'             => $price,
            'capacity'          => 10,
            'sold_quantity'     => 1,
            'reserved_quantity' => 0,
        ]);
        $order = Order::factory()->create([
            'user_id'      => $user->id,
            'event_id'     => $event->id,
            'status'       => Order::STATUS_PAID,
            'total_amount' => $price,
        ]);
        $item = $order->items()->create([
            'ticket_type_id' => $ticketType->id,
            'quantity'       => 1,
            'unit_price'     => $price,
            'subtotal'       => $price,
        ]);
        $attendee = $item->attendees()->create([
            'order_id'       => $order->id,
            'ticket_type_id' => $ticketType->id,
            'name'           => 'Budi Santoso',
            'email'          => 'budi@example.com',
        ]);

        return compact('user', 'event', 'ticketType', 'order', 'item', 'attendee');
    }

    // ─── Tests ───────────────────────────────────────────────────────────────

    /**
     * Setelah IssueTickets dipanggil untuk paid order, tiket harus diterbitkan
     * sesuai jumlah attendee, berstatus active, dan issued_at terisi.
     */
    public function test_tickets_are_issued_after_paid_order(): void
    {
        Queue::fake();

        [
            'order'    => $order,
            'attendee' => $attendee,
        ] = $this->createPaidOrderWithAttendee();

        app(IssueTickets::class)->execute($order);

        $this->assertCount(1, Ticket::all());

        $ticket = Ticket::first();
        $this->assertEquals(TicketStatus::Active, $ticket->status);
        $this->assertNotNull($ticket->issued_at);
        $this->assertNotNull($ticket->ticket_code);
        $this->assertNotNull($ticket->qr_secret_hash);
        $this->assertEquals($attendee->id, $ticket->order_item_attendee_id);
        $this->assertEquals($order->user_id, $ticket->owner_user_id);

        Queue::assertPushed(GenerateTicketPdf::class);
    }

    /**
     * Memanggil IssueTickets dua kali untuk order yang sama tidak boleh
     * menghasilkan tiket duplikat (idempotent).
     */
    public function test_issue_tickets_is_idempotent(): void
    {
        Queue::fake();

        ['order' => $order] = $this->createPaidOrderWithAttendee();

        $action = app(IssueTickets::class);
        $action->execute($order);
        $action->execute($order); // panggil kedua kali

        $this->assertCount(1, Ticket::all());
    }

    /**
     * OrderPaid event harus me-trigger IssueTickets melalui listener.
     */
    public function test_order_paid_event_triggers_ticket_issuance(): void
    {
        Queue::fake();

        ['order' => $order] = $this->createPaidOrderWithAttendee();

        OrderPaid::dispatch($order);

        $this->assertCount(1, Ticket::all());
        $this->assertEquals(TicketStatus::Active, Ticket::first()->status);
    }

    /**
     * Pemilik tiket dapat melihat detail tiket via wallet API.
     */
    public function test_owner_can_view_ticket(): void
    {
        Queue::fake();

        ['user' => $user, 'order' => $order] = $this->createPaidOrderWithAttendee();
        app(IssueTickets::class)->execute($order);

        $ticket = Ticket::first();

        $this->actingAs($user)
            ->getJson("/api/tickets/{$ticket->public_id}")
            ->assertOk()
            ->assertJsonPath('data.ticket_code', $ticket->ticket_code)
            ->assertJsonPath('data.attendee_name', 'Budi Santoso');
    }

    /**
     * User lain tidak boleh melihat tiket milik orang lain (403).
     */
    public function test_other_user_cannot_view_ticket(): void
    {
        Queue::fake();

        ['order' => $order] = $this->createPaidOrderWithAttendee();
        app(IssueTickets::class)->execute($order);

        $otherUser = User::factory()->create();
        $ticket    = Ticket::first();

        $this->actingAs($otherUser)
            ->getJson("/api/tickets/{$ticket->public_id}")
            ->assertForbidden();
    }

    /**
     * Endpoint QR mengembalikan ticket_code, public_id, dan secret.
     */
    public function test_qr_endpoint_returns_payload(): void
    {
        Queue::fake();

        ['user' => $user, 'order' => $order] = $this->createPaidOrderWithAttendee();
        app(IssueTickets::class)->execute($order);

        $ticket = Ticket::first();
        $oldVersion = $ticket->qr_version;

        $response = $this->actingAs($user)
            ->getJson("/api/tickets/{$ticket->public_id}/qr")
            ->assertOk()
            ->assertJsonStructure(['data' => ['ticket_code', 'public_id', 'secret', 'version', 'status']]);

        // QR rotation: version harus naik
        $ticket->refresh();
        $this->assertEquals($oldVersion + 1, $ticket->qr_version);

        // Hash baru harus cocok dengan secret yang dikembalikan
        $returnedSecret = $response->json('data.secret');
        $this->assertEquals($ticket->qr_secret_hash, hash('sha256', $returnedSecret));
    }

    /**
     * Endpoint PDF mengembalikan 404 jika PDF belum digenerate.
     */
    public function test_pdf_returns_404_when_not_generated(): void
    {
        Queue::fake();

        ['user' => $user, 'order' => $order] = $this->createPaidOrderWithAttendee();
        app(IssueTickets::class)->execute($order);

        $ticket = Ticket::first();

        $this->actingAs($user)
            ->get("/api/tickets/{$ticket->public_id}/pdf")
            ->assertNotFound();
    }

    /**
     * Endpoint PDF streaming berhasil jika file ada.
     */
    public function test_owner_can_download_pdf_when_available(): void
    {
        Queue::fake();
        Storage::fake('local');

        ['user' => $user, 'order' => $order] = $this->createPaidOrderWithAttendee();
        app(IssueTickets::class)->execute($order);

        $ticket = Ticket::first();

        // Simulasikan file PDF sudah ada
        $pdfContent = '%PDF-1.4 fake content';
        Storage::disk('local')->put("private/tickets/{$ticket->ticket_code}.pdf", $pdfContent);
        $ticket->update(['pdf_path' => "tickets/{$ticket->ticket_code}.pdf"]);

        $this->actingAs($user)
            ->get("/api/tickets/{$ticket->public_id}/pdf")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    /**
     * User dengan tiket active pada event hybrid dapat mengakses online URL.
     */
    public function test_online_access_allowed_for_hybrid_event_with_active_ticket(): void
    {
        Queue::fake();

        ['user' => $user, 'order' => $order] = $this->createPaidOrderWithAttendee(format: 'hybrid');
        app(IssueTickets::class)->execute($order);

        $ticket = Ticket::first();

        $this->actingAs($user)
            ->getJson("/api/tickets/{$ticket->public_id}/online-access")
            ->assertOk()
            ->assertJsonStructure(['data' => ['online_access_url', 'online_access_instructions']]);
    }

    /**
     * User dengan tiket pada event offline tidak boleh mengakses online-access (403).
     */
    public function test_online_access_denied_for_non_hybrid_event(): void
    {
        Queue::fake();

        ['user' => $user, 'order' => $order] = $this->createPaidOrderWithAttendee(format: 'offline');
        app(IssueTickets::class)->execute($order);

        $ticket = Ticket::first();

        $this->actingAs($user)
            ->getJson("/api/tickets/{$ticket->public_id}/online-access")
            ->assertForbidden();
    }

    /**
     * User lain tidak dapat mengakses online-access tiket orang lain.
     */
    public function test_other_user_cannot_access_online_url(): void
    {
        Queue::fake();

        ['order' => $order] = $this->createPaidOrderWithAttendee(format: 'hybrid');
        app(IssueTickets::class)->execute($order);

        $otherUser = User::factory()->create();
        $ticket    = Ticket::first();

        $this->actingAs($otherUser)
            ->getJson("/api/tickets/{$ticket->public_id}/online-access")
            ->assertForbidden();
    }
}
