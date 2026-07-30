<?php

namespace App\Events;

use App\Models\CheckinAttempt;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketScanned implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public CheckinAttempt $attempt)
    {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('event.' . $this->attempt->event_id . '.checkin'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'attempt_id'   => $this->attempt->id,
            'ticket_code'  => $this->attempt->ticket_code,
            'result'       => $this->attempt->result->value,
            'attendee_name'=> $this->attempt->ticket?->attendee_name,
            'scanned_at'   => $this->attempt->scanned_at->toIso8601String(),
        ];
    }
}
