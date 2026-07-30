<?php

namespace App\Listeners;

use App\Actions\Tickets\IssueTickets;
use App\Events\OrderPaid;

class IssueTicketsOnOrderPaid
{
    public function __construct(
        private IssueTickets $issueTickets
    ) {}

    public function handle(OrderPaid $event): void
    {
        $this->issueTickets->execute($event->order);
    }
}
