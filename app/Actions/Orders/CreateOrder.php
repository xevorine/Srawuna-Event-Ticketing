<?php

namespace App\Actions\Orders;

use App\Actions\Payments\InitiatePayment;
use App\Jobs\ExpireOrder;
use App\Models\Event;
use App\Models\Order;
use App\Models\TicketType;
use App\Models\User;
use App\Notifications\OrderPendingNotification;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CreateOrder
{
    /**
     * Create a new order with reserved tickets.
     *
     * @param  array  $tickets  Array of ['ticket_type_id' => int, 'quantity' => int, 'attendees' => [['name' => '', 'email' => '']]]
     *
     * @throws \Exception
     */
    public function execute(User $user, Event $event, array $tickets): Order
    {
        if ($event->status !== 'published') {
            throw new InvalidArgumentException('Event is not published.');
        }

        return DB::transaction(function () use ($user, $event, $tickets) {
            $totalAmount = 0;
            $currency = 'IDR';

            $orderItemsData = [];
            $attendeesData = [];
            $ticketTypesToReserve = [];

            foreach ($tickets as $ticketData) {
                $ticketType = TicketType::where('event_id', $event->id)
                    ->where('id', $ticketData['ticket_type_id'])
                    ->where('is_active', true)
                    ->lockForUpdate() // Lock row to prevent race conditions during availability check
                    ->firstOrFail();

                $quantity = $ticketData['quantity'];

                // Check min/max per order limits
                if ($ticketType->min_per_order && $quantity < $ticketType->min_per_order) {
                    throw new InvalidArgumentException("Minimum quantity for {$ticketType->name} is {$ticketType->min_per_order}.");
                }
                if ($ticketType->max_per_order && $quantity > $ticketType->max_per_order) {
                    throw new InvalidArgumentException("Maximum quantity for {$ticketType->name} is {$ticketType->max_per_order}.");
                }

                // Verify and reserve capacity using the atomic reserve method
                if (! $ticketType->reserve($quantity)) {
                    throw new InvalidArgumentException("Not enough capacity available for {$ticketType->name}.");
                }

                $subtotal = $ticketType->price * $quantity;
                $totalAmount += $subtotal;
                $currency = $ticketType->currency;

                $orderItemsData[] = [
                    'ticket_type_id' => $ticketType->id,
                    'quantity' => $quantity,
                    'unit_price' => $ticketType->price,
                    'subtotal' => $subtotal,
                    'attendees' => $ticketData['attendees'],
                ];
            }

            // Create Order
            $order = Order::create([
                'user_id' => $user->id,
                'event_id' => $event->id,
                'status' => Order::STATUS_PENDING,
                'total_amount' => $totalAmount,
                'currency' => $currency,
                'expires_at' => now()->addMinutes(config('ticketing.reservation_time', 15)),
            ]);

            // Create Items & Attendees
            foreach ($orderItemsData as $itemData) {
                $orderItem = $order->items()->create([
                    'ticket_type_id' => $itemData['ticket_type_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'subtotal' => $itemData['subtotal'],
                ]);

                foreach ($itemData['attendees'] as $attendeeData) {
                    $orderItem->attendees()->create([
                        'order_id' => $order->id,
                        'ticket_type_id' => $itemData['ticket_type_id'],
                        'name' => $attendeeData['name'],
                        'email' => $attendeeData['email'],
                    ]);
                }
            }

            // Dispatch job to expire the order if unpaid
            if ($order->total_amount > 0) {
                ExpireOrder::dispatch($order->id)->delay($order->expires_at);
                $order->user->notify(new OrderPendingNotification($order));
            } else {
                // Automatically mark free orders as paid
                app(InitiatePayment::class)->execute($order);
            }

            return $order;
        });
    }
}
