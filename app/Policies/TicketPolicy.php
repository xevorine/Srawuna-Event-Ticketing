<?php

namespace App\Policies;

use App\Enums\TicketStatus;
use App\Models\EventStaff;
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
        $order = $orderItem?->order;
        $event = $order?->event;

        if (! $order || ! $event) {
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

    /**
     * Check if a user can scan/check-in this ticket.
     */
    public function checkin(User $user, Ticket $ticket): bool
    {
        $orderItem = $ticket->orderItem()->with('order.event')->first();
        $event = $orderItem?->order?->event;

        if (! $event) {
            return false;
        }

        // Check if user is event staff
        $isStaff = EventStaff::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($isStaff) {
            return true;
        }

        // Check organization capabilities
        $member = $user->organizations()
            ->where('organizations.id', $event->organization_id)
            ->first()
            ?->membership;

        if (! $member) {
            return false;
        }

        return $member->hasCapability('checkin.manage') || $member->hasCapability('ticket.manage');
    }
}
