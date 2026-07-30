<?php

namespace App\Actions\Tickets;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use InvalidArgumentException;

class VoidTicket
{
    /**
     * Void a ticket.
     *
     * Allowed from: active, checked_in.
     * Not allowed from: void, refunded.
     *
     * @param Ticket $ticket
     * @param string $reason
     * @return void
     * @throws InvalidArgumentException
     */
    public function execute(Ticket $ticket, string $reason): void
    {
        if (!in_array($ticket->status, [TicketStatus::Active, TicketStatus::CheckedIn])) {
            throw new InvalidArgumentException(
                "Cannot void a ticket with status [{$ticket->status->value}]."
            );
        }

        $ticket->update([
            'status'     => TicketStatus::Void,
            'voided_at'  => now(),
            'void_reason' => $reason,
        ]);
    }
}
