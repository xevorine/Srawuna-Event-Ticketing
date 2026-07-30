<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    /**
     * GET /api/tickets
     *
     * List all tickets owned by the authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $tickets = Ticket::with(['ticketType', 'orderItem.order.event'])
            ->where('owner_user_id', $request->user()->id)
            ->orderByDesc('issued_at')
            ->get()
            ->map(fn (Ticket $t) => $this->formatTicket($t));

        return response()->json(['data' => $tickets]);
    }

    /**
     * GET /api/tickets/{ticket}
     *
     * Show a single ticket (Wallet view).
     */
    public function show(Ticket $ticket): JsonResponse
    {
        Gate::authorize('view', $ticket);

        $ticket->loadMissing(['ticketType', 'orderItem.order.event']);

        return response()->json(['data' => $this->formatTicket($ticket)]);
    }

    /**
     * GET /api/tickets/{ticket}/qr
     *
     * Return the QR payload.
     * The client uses this to render the QR on screen.
     * Note: the secret is only transmitted here — not stored in plaintext anywhere.
     * For live scanning we store hash only, so this endpoint returns a fresh signed payload.
     *
     * For the MVP we simply return the ticket_code + public_id.
     * The scanner verifies by hashing the secret it receives and comparing to qr_secret_hash.
     */
    public function qr(Request $request, Ticket $ticket): JsonResponse
    {
        Gate::authorize('view', $ticket);

        // We cannot recover the original plaintext secret from the hash.
        // So we generate a NEW rotation secret every time this endpoint is called,
        // which also rotates qr_version. This ensures the QR is always valid.
        $newSecret = Str::random(32);
        $newHash = hash('sha256', $newSecret);

        $ticket->update([
            'qr_secret_hash' => $newHash,
            'qr_version' => $ticket->qr_version + 1,
        ]);

        AuditLogger::log('ticket.qr_rotated', $ticket);

        return response()->json([
            'data' => [
                'ticket_code' => $ticket->ticket_code,
                'public_id' => $ticket->public_id,
                'secret' => $newSecret,
                'version' => $ticket->qr_version,
                'status' => $ticket->status,
            ],
        ]);
    }

    /**
     * GET /api/tickets/{ticket}/pdf
     *
     * Stream the PDF file to the client.
     */
    public function pdf(Request $request, Ticket $ticket): Response
    {
        Gate::authorize('view', $ticket);

        abort_if($ticket->pdf_path === null, 404, 'PDF belum tersedia, coba beberapa saat lagi.');

        $path = "private/{$ticket->pdf_path}";

        abort_unless(Storage::disk('local')->exists($path), 404, 'File PDF tidak ditemukan.');

        $file = Storage::disk('local')->get($path);

        return response($file, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"tiket-{$ticket->ticket_code}.pdf\"",
        ]);
    }

    /**
     * GET /api/tickets/{ticket}/online-access
     *
     * Return the decrypted online access URL for hybrid events.
     * Policy verifies: owner + active ticket + hybrid event + paid order.
     */
    public function onlineAccess(Request $request, Ticket $ticket): JsonResponse
    {
        Gate::authorize('viewOnlineAccess', $ticket);

        $event = $ticket->orderItem->order->event;

        return response()->json([
            'data' => [
                'online_access_url' => $event->online_access_url,
                'online_access_instructions' => $event->online_access_instructions,
            ],
        ]);
    }

    // ─── Private helpers ─────────────────────────────────────────────────────

    private function formatTicket(Ticket $ticket): array
    {
        $orderItem = $ticket->relationLoaded('orderItem') ? $ticket->orderItem : null;
        $order = $orderItem?->relationLoaded('order') ? $orderItem->order : null;
        $event = $order?->relationLoaded('event') ? $order->event : null;

        return [
            'public_id' => $ticket->public_id,
            'ticket_code' => $ticket->ticket_code,
            'status' => $ticket->status,
            'attendee_name' => $ticket->attendee_name,
            'attendee_email' => $ticket->attendee_email,
            'unit_sequence' => $ticket->unit_sequence,
            'issued_at' => $ticket->issued_at?->toIso8601String(),
            'ticket_type' => $ticket->ticketType ? [
                'name' => $ticket->ticketType->name,
                'price' => $ticket->ticketType->price,
            ] : null,
            'event' => $event ? [
                'title' => $event->title,
                'starts_at' => $event->starts_at?->toIso8601String(),
                'venue_name' => $event->venue_name,
                'city' => $event->city,
                'format' => $event->format,
            ] : null,
            'order' => $order ? [
                'public_id' => $order->public_id,
                'status' => $order->status,
            ] : null,
            'pdf_available' => $ticket->pdf_path !== null,
        ];
    }
}
