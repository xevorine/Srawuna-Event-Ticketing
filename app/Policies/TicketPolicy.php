<?php

namespace App\Policies;

use App\Enums\TicketStatus;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    /**
     * The ticket owner can view their own ticket.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        return $ticket->owner_user_id === $user->id;
    }

    /**
     * View online access URL — only allowed if:
     *  - User is the ticket owner
     *  - Ticket is active
     *  - Event format is 'hybrid'
     *  - Order is paid
     */
    public function viewOnlineAccess(User $user, Ticket $ticket): bool
    {
        if ($ticket->owner_user_id !== $user->id) {
            return false;
        }

        if ($ticket->status !== TicketStatus::Active) {
            return false;
        }

        $orderItem = $ticket->orderItem()->with('order.event')->first();
        $order     = $orderItem?->order;
        $event     = $order?->event;

        if (!$order || !$event) {
            return false;
        }

        if ($order->status !== Order::STATUS_PAID) {
            return false;
        }

        if ($event->format !== 'hybrid') {
            return false;
        }

        return true;
    }
}
