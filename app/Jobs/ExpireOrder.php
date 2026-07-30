<?php

namespace App\Jobs;

use App\Models\Order;
use App\Notifications\OrderExpiredNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class ExpireOrder implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $orderId
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        DB::transaction(function () {
            // Lock order row to ensure we don't expire it while it's being paid/cancelled
            $order = Order::where('id', $this->orderId)->lockForUpdate()->first();

            if (! $order || $order->status !== Order::STATUS_PENDING) {
                return; // Only pending orders can be expired
            }

            // Transition to expired
            $order->update([
                'status' => Order::STATUS_EXPIRED,
            ]);

            // Release reserved tickets
            foreach ($order->items as $item) {
                $item->ticketType->release($item->quantity);
            }

            $order->user->notify(new OrderExpiredNotification($order));
        });
    }
}
