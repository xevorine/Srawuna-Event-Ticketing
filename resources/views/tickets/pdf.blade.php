<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tiket — {{ $ticket->attendee_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1a1a2e;
            background: #ffffff;
        }

        .ticket {
            width: 595px;
            min-height: 280px;
            border: 2px solid #6c63ff;
            border-radius: 12px;
            overflow: hidden;
            margin: 20px auto;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #6c63ff 0%, #4a90e2 100%);
            color: #fff;
            padding: 18px 24px;
        }
        .header .event-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .header .event-meta {
            font-size: 10px;
            opacity: 0.85;
        }

        /* Body */
        .body {
            display: flex;
            flex-direction: row;
        }
        .info {
            flex: 1;
            padding: 18px 24px;
        }
        .qr-section {
            width: 130px;
            padding: 12px;
            border-left: 1px dashed #d1d1e0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .qr-section img {
            width: 106px;
            height: 106px;
        }
        .qr-section .code {
            font-size: 8px;
            color: #888;
            margin-top: 6px;
            text-align: center;
            word-break: break-all;
        }

        /* Info rows */
        .info-row {
            margin-bottom: 10px;
        }
        .info-row .label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            margin-bottom: 2px;
        }
        .info-row .value {
            font-size: 13px;
            font-weight: bold;
            color: #1a1a2e;
        }
        .info-row .value.small {
            font-size: 11px;
        }

        /* Footer */
        .footer {
            background: #f4f4fb;
            padding: 10px 24px;
            border-top: 1px solid #e0e0f0;
            font-size: 9px;
            color: #aaa;
            text-align: center;
        }
        .badge {
            display: inline-block;
            background: #6c63ff;
            color: #fff;
            border-radius: 4px;
            padding: 2px 8px;
            font-size: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="ticket">

        {{-- Header --}}
        <div class="header">
            <div class="event-name">{{ $event->title }}</div>
            <div class="event-meta">
                {{ \Carbon\Carbon::parse($event->starts_at)->timezone($event->timezone)->format('D, d M Y • H:i') }}
                &mdash;
                {{ $event->venue_name }}, {{ $event->city }}
            </div>
        </div>

        {{-- Body --}}
        <div class="body">
            <div class="info">
                <div class="info-row">
                    <div class="label">Nama Peserta</div>
                    <div class="value">{{ $ticket->attendee_name }}</div>
                </div>

                @if($ticket->attendee_email)
                <div class="info-row">
                    <div class="label">Email</div>
                    <div class="value small">{{ $ticket->attendee_email }}</div>
                </div>
                @endif

                <div class="info-row">
                    <div class="label">Jenis Tiket</div>
                    <div class="value">
                        {{ $ticketType->name }}
                        <span class="badge">#{{ $ticket->unit_sequence }}</span>
                    </div>
                </div>

                <div class="info-row">
                    <div class="label">Order</div>
                    <div class="value small">{{ $order->public_id }}</div>
                </div>

                <div class="info-row">
                    <div class="label">Tiket Berlaku</div>
                    <div class="value small">
                        Tunjukkan QR code ini kepada petugas saat check-in.
                    </div>
                </div>

                @if($event->format === 'hybrid')
                <div class="info-row">
                    <div class="label">Akses Online</div>
                    <div class="value small">
                        Kunjungi Ticket Wallet Anda untuk mendapatkan tautan akses online.
                    </div>
                </div>
                @endif
            </div>

            {{-- QR --}}
            <div class="qr-section">
                <img src="data:image/svg+xml;base64,{{ $qrBase64 }}" alt="QR Code" />
                <div class="code">{{ $ticket->ticket_code }}</div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            PDF ini bukan sumber kebenaran tiket. Validasi selalu dilakukan melalui sistem check-in Srawuna.
            &bull; Diterbitkan {{ \Carbon\Carbon::parse($ticket->issued_at)->format('d M Y H:i') }} WIB
        </div>

    </div>
</body>
</html>
