<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\Order;
// wait, let's just use DB or models
use App\Notifications\EventReminderNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendEventReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-event-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder emails for events starting in 24 hours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $startWindow = now()->addHours(24)->startOfHour();
        $endWindow = now()->addHours(24)->endOfHour();

        $events = Event::where('status', 'published')
            ->whereBetween('start_date', [$startWindow, $endWindow])
            ->get();

        $count = 0;
        foreach ($events as $event) {
            // Get all paid orders for this event
            $orders = Order::with('items.attendees')
                ->where('event_id', $event->id)
                ->where('status', Order::STATUS_PAID)
                ->get();

            foreach ($orders as $order) {
                foreach ($order->items as $item) {
                    foreach ($item->attendees as $attendee) {
                        $email = $attendee->email ?? $order->buyer_email ?? $order->user->email;
                        $name = $attendee->name ?? $order->buyer_name ?? $order->user->name;

                        if ($email) {
                            Notification::route('mail', $email)
                                ->notify(new EventReminderNotification($event, $name));
                            $count++;
                        }
                    }
                }
            }
        }

        $this->info("Sent {$count} event reminders.");
    }
}
