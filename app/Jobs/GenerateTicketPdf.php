<?php

namespace App\Jobs;

use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class GenerateTicketPdf implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $timeout = 60;

    /**
     * @param int    $ticketId          Primary key of the Ticket record.
     * @param string $qrSecretPlaintext Plaintext QR secret (not persisted in DB).
     */
    public function __construct(
        private int    $ticketId,
        private string $qrSecretPlaintext,
    ) {}

    public function handle(): void
    {
        $ticket = Ticket::with([
            'ticketType',
            'orderItem.order.event',
        ])->findOrFail($this->ticketId);

        $orderItem  = $ticket->orderItem;
        $order      = $orderItem->order;
        $ticketType = $ticket->ticketType;
        $event      = $order->event;

        // ── QR Code ────────────────────────────────────────────────────────
        // QR payload: public_id + secret. Scanner verifies via sha256 hash.
        $qrPayload = json_encode([
            'id'     => $ticket->public_id,
            'secret' => $this->qrSecretPlaintext,
            'v'      => $ticket->qr_version,
        ]);

        // endroid/qr-code v6 uses constructor injection
        $builder = new Builder(
            writer: new SvgWriter(),
            data: $qrPayload,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
        );

        $qrResult = $builder->build();
        $qrBase64 = base64_encode($qrResult->getString());

        // ── PDF ────────────────────────────────────────────────────────────
        $pdf = Pdf::loadView('tickets.pdf', compact('ticket', 'ticketType', 'order', 'event', 'qrBase64'));
        $pdf->setPaper([0, 0, 595, 310], 'portrait');

        $relativePath = "tickets/{$ticket->ticket_code}.pdf";

        Storage::disk('local')->put(
            "private/{$relativePath}",
            $pdf->output()
        );

        $ticket->update(['pdf_path' => $relativePath]);
    }
}
