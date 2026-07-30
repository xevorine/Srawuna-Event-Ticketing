<?php

namespace App\Exports;

use App\Models\ReportExport;
use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TicketsExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    public function __construct(public ReportExport $export)
    {
    }

    public function query()
    {
        $query = Ticket::query()
            ->with(['event', 'ticketType', 'order'])
            ->whereHas('event', function ($q) {
                $q->where('organization_id', $this->export->organization_id);
            });

        if ($this->export->event_id) {
            $query->where('event_id', $this->export->event_id);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Ticket ID',
            'Event',
            'Ticket Type',
            'Order ID',
            'Status',
            'Attendee Name',
            'Attendee Email',
            'Created At',
        ];
    }

    public function map($ticket): array
    {
        return [
            $ticket->public_id,
            $ticket->event ? $ticket->event->title : '-',
            $ticket->ticketType ? $ticket->ticketType->name : '-',
            $ticket->order ? $ticket->order->public_id : '-',
            $ticket->status,
            $ticket->attendee_name,
            $ticket->attendee_email,
            $ticket->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
