<?php

namespace App\Actions\Checkin;

use App\Enums\CheckinResult;
use App\Enums\TicketStatus;
use App\Events\TicketScanned;
use App\Models\CheckinAttempt;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ScanTicket
{
    public function execute(string $ticketCode, string $secret, Event $event, User $scanner, ?string $ipAddress = null, ?string $deviceInfo = null): CheckinAttempt
    {
        return DB::transaction(function () use ($ticketCode, $secret, $event, $scanner, $ipAddress, $deviceInfo) {
            // Must use lockForUpdate to prevent race conditions during duplicate checks
            $ticket = Ticket::where('ticket_code', $ticketCode)->lockForUpdate()->first();

            if (!$ticket) {
                return $this->logAttempt(null, $event, $scanner, $ticketCode, CheckinResult::InvalidTicket, $ipAddress, $deviceInfo);
            }

            // Verify event
            if ($ticket->ticketType->event_id !== $event->id) {
                return $this->logAttempt($ticket, $event, $scanner, $ticketCode, CheckinResult::WrongEvent, $ipAddress, $deviceInfo);
            }

            // Verify secret hash
            if (hash('sha256', $secret) !== $ticket->qr_secret_hash) {
                return $this->logAttempt($ticket, $event, $scanner, $ticketCode, CheckinResult::InvalidTicket, $ipAddress, $deviceInfo);
            }

            // Verify status
            if ($ticket->status === TicketStatus::Void || $ticket->status === TicketStatus::Refunded) {
                return $this->logAttempt($ticket, $event, $scanner, $ticketCode, CheckinResult::TicketVoid, $ipAddress, $deviceInfo);
            }

            // Verify checkin window
            if (!$event->isCheckinOpen()) {
                return $this->logAttempt($ticket, $event, $scanner, $ticketCode, CheckinResult::WindowClosed, $ipAddress, $deviceInfo);
            }

            // Verify duplicate
            if ($ticket->status === TicketStatus::CheckedIn) {
                return $this->logAttempt($ticket, $event, $scanner, $ticketCode, CheckinResult::Duplicate, $ipAddress, $deviceInfo);
            }

            // Success: update ticket and log
            $ticket->update(['status' => TicketStatus::CheckedIn]);
            
            $attempt = $this->logAttempt($ticket, $event, $scanner, $ticketCode, CheckinResult::Success, $ipAddress, $deviceInfo);
            
            return $attempt;
        });
    }

    private function logAttempt(?Ticket $ticket, Event $event, User $scanner, string $ticketCode, CheckinResult $result, ?string $ipAddress, ?string $deviceInfo): CheckinAttempt
    {
        $attempt = CheckinAttempt::create([
            'ticket_id' => $ticket?->id,
            'event_id' => $event->id,
            'scanned_by' => $scanner->id,
            'ticket_code' => $ticketCode,
            'result' => $result,
            'ip_address' => $ipAddress,
            'device_info' => $deviceInfo,
        ]);
        
        TicketScanned::dispatch($attempt);
        
        return $attempt;
    }
}
