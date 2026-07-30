<?php

namespace App\Console\Commands;

use App\Actions\Tickets\IssueTickets;
use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RepairMissedTickets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:repair-missed-tickets';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Find paid orders with missing tickets and issue them idempotently';

    /**
     * Execute the console command.
     */
    public function handle(IssueTickets $issueTickets)
    {
        $this->info('Starting ticket repair job...');

        // Find orders that are paid but the number of tickets is less than the total quantity
        $orders = Order::where('status', Order::STATUS_PAID)
            ->whereHas('items')
            ->get()
            ->filter(function ($order) {
                $totalQuantity = $order->items->sum('quantity');
                $ticketCount = $order->tickets()->count();
                return $ticketCount < $totalQuantity;
            });

        if ($orders->isEmpty()) {
            $this->info('No orders found with missing tickets.');
            return;
        }

        foreach ($orders as $order) {
            $this->info("Repairing order: {$order->public_id}");
            $issueTickets->execute($order);
        }

        $this->info('Repair job completed successfully.');
    }
}
