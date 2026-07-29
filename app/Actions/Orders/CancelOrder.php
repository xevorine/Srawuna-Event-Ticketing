<?php

namespace App\Actions\Orders;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class CancelOrder
{
    /**
     * Cancel a pending order and release its reserved tickets.
     *
     * @param Order $order
     * @return bool
     */
    public function execute(Order $order): bool
    {
        if ($order->status !== Order::STATUS_PENDING) {
            return false;
        }

        return DB::transaction(function () use ($order) {
            // Lock the order to prevent concurrent transitions (like payment success while canceling)
            $order = Order::where('id', $order->id)->lockForUpdate()->first();
            
            if ($order->status !== Order::STATUS_PENDING) {
                return false;
            }

            $order->update([
                'status' => Order::STATUS_CANCELLED,
            ]);

            // Release reserved tickets
            foreach ($order->items as $item) {
                $item->ticketType->release($item->quantity);
            }

            return true;
        });
    }
}
