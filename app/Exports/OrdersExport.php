<?php

namespace App\Exports;

use App\Models\Order;
use App\Models\ReportExport;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrdersExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    public function __construct(public ReportExport $export)
    {
    }

    public function query()
    {
        $query = Order::query()
            ->with(['event', 'user'])
            ->where('organization_id', $this->export->organization_id);

        if ($this->export->event_id) {
            $query->where('event_id', $this->export->event_id);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Order ID',
            'Event',
            'User',
            'Status',
            'Subtotal',
            'Platform Fee',
            'Total',
            'Created At',
        ];
    }

    public function map($order): array
    {
        return [
            $order->public_id,
            $order->event ? $order->event->title : '-',
            $order->user ? $order->user->name : '-',
            $order->status,
            $order->subtotal_amount,
            $order->platform_fee_amount,
            $order->total_amount,
            $order->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
