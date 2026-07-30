<?php

namespace App\Actions\Tickets;

use App\Enums\TicketStatus;
use App\Jobs\GenerateTicketPdf;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IssueTickets
{
    /**
     * Issue tickets for a paid order.
     *
     * Idempotent: skips attendees that already have a ticket record.
     *
     * @param Order $order
     * @return void
     */
    public function execute(Order $order): void
    {
        // Load items and their attendees fresh each time (no caching)
        $order->load(['items.attendees']);

        foreach ($order->items as $item) {
            $unitSequence = 0;

            foreach ($item->attendees as $attendee) {
                $unitSequence++;

                // Idempotency guard: skip if ticket already exists for this attendee
                $alreadyIssued = Ticket::where('order_item_attendee_id', $attendee->id)->exists();
                if ($alreadyIssued) {
                    continue;
                }

                $ticket = DB::transaction(function () use ($order, $item, $attendee, $unitSequence) {
                    $secret   = Str::random(32);
                    $hash     = hash('sha256', $secret);
                    $code     = $this->generateUniqueCode();

                    $ticket = Ticket::create([
                        'order_item_id'           => $item->id,
                        'order_item_attendee_id'  => $attendee->id,
                        'ticket_type_id'          => $item->ticket_type_id,
                        'owner_user_id'           => $order->user_id,
                        'unit_sequence'           => $unitSequence,
                        'attendee_name'           => $attendee->name,
                        'attendee_email'          => $attendee->email,
                        'status'                  => TicketStatus::Active,
                        'ticket_code'             => $code,
                        'qr_secret_hash'          => $hash,
                        'qr_version'              => 1,
                        'issued_at'               => now(),
                    ]);

                    // Store plaintext secret temporarily on the model (not persisted)
                    // so the PDF job can use it. The job dispatches after transaction commit.
                    $ticket->_qr_secret_plaintext = $secret;

                    return $ticket;
                });

                // Dispatch PDF generation outside the transaction
                GenerateTicketPdf::dispatch($ticket->id, $ticket->_qr_secret_plaintext);
            }
        }
    }

    /**
     * Generate a unique 16-character uppercase ticket code.
     * Retries up to 5 times on collision (astronomically unlikely).
     */
    private function generateUniqueCode(): string
    {
        for ($i = 0; $i < 5; $i++) {
            $code = strtoupper(Str::random(16));
            if (!Ticket::where('ticket_code', $code)->exists()) {
                return $code;
            }
        }

        // Fallback: UUID-based code (collision-safe)
        return strtoupper(str_replace('-', '', (string) Str::uuid()))->substr(0, 16);
    }
}
