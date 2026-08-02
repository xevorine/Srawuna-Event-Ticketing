<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): InertiaResponse
    {
        $tickets = Ticket::with(['ticketType', 'orderItem.order.event'])
            ->where('owner_user_id', $request->user()->id)
            ->orderByDesc('issued_at')
            ->get()
            ->map(fn (Ticket $t) => $this->formatTicket($t));

        return Inertia::render('Tickets/Index', [
            'tickets' => $tickets,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket): InertiaResponse
    {
        Gate::authorize('view', $ticket);

        $ticket->loadMissing(['ticketType', 'orderItem.order.event']);

        return Inertia::render('Tickets/Show', [
            'ticket' => $this->formatTicket($ticket),
        ]);
    }

    /**
     * GET /tickets/{ticket}/pdf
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

    // ─── Private helpers ─────────────────────────────────────────────────────

    private function formatTicket(Ticket $ticket): array
    {
        $orderItem = $ticket->relationLoaded('orderItem') ? $ticket->orderItem : null;
        $order = $orderItem?->relationLoaded('order') ? $orderItem->order : null;
        $event = $order?->relationLoaded('event') ? $order->event : null;

        return [
            'public_id' => $ticket->public_id,
            'ticket_code' => $ticket->ticket_code,
            'status' => $ticket->status?->value ?? $ticket->status,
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
                'slug' => $event->slug,
            ] : null,
            'order' => $order ? [
                'public_id' => $order->public_id,
                'status' => $order->status,
            ] : null,
            'pdf_available' => $ticket->pdf_path !== null,
            // For QR fetching later
            'qr_version' => $ticket->qr_version,
            'can_access_online' => Gate::allows('viewOnlineAccess', $ticket),
        ];
    }
}
