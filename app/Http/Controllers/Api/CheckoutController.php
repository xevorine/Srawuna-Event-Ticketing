<?php

namespace App\Http\Controllers\Api;

use App\Actions\Orders\CreateOrder;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function store(Request $request, Event $event, CreateOrder $createOrder)
    {
        $validated = $request->validate([
            'tickets' => ['required', 'array', 'min:1'],
            'tickets.*.ticket_type_id' => ['required', 'integer', 'exists:ticket_types,id'],
            'tickets.*.quantity' => ['required', 'integer', 'min:1'],
            'tickets.*.attendees' => ['required', 'array'],
            'tickets.*.attendees.*.name' => ['required', 'string', 'max:255'],
            'tickets.*.attendees.*.email' => ['required', 'email', 'max:255'],
        ]);

        // Validate that attendee count matches quantity
        foreach ($validated['tickets'] as $ticketData) {
            if (count($ticketData['attendees']) !== $ticketData['quantity']) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => [
                        'tickets' => ['The number of attendees must match the quantity of tickets.'],
                    ],
                ], 422);
            }
        }

        try {
            $order = $createOrder->execute(
                $request->user(),
                $event,
                $validated['tickets']
            );

            $order->load(['items.ticketType', 'attendees']);

            return response()->json([
                'message' => 'Order created successfully.',
                'order' => $order,
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred during checkout. Please try again.',
            ], 500);
        }
    }
}
