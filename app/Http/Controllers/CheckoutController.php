<?php

namespace App\Http\Controllers;

use App\Actions\Orders\CreateOrder;
use App\Models\Event;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CheckoutController extends Controller
{
    public function create(Request $request, Event $event)
    {
        abort_if($event->status->value !== 'Published', 404);

        $tickets = $request->query('tickets', []);
        
        if (empty($tickets) || !is_array($tickets)) {
            return redirect()->route('catalog.show', $event->slug);
        }

        $ticketIds = array_keys($tickets);
        $ticketTypes = $event->ticketTypes()->whereIn('id', $ticketIds)->get();

        if ($ticketTypes->isEmpty()) {
            return redirect()->route('catalog.show', $event->slug);
        }

        $cart = [];
        foreach ($ticketTypes as $ticket) {
            $qty = (int) ($tickets[$ticket->id] ?? 0);
            if ($qty > 0) {
                // Ensure they don't exceed max_per_order here for safety? 
                // We let CreateOrder action validate it later, but UI will cap it anyway.
                $cart[] = [
                    'ticket_type_id' => $ticket->id,
                    'quantity' => $qty,
                    'ticket_type' => $ticket, 
                ];
            }
        }

        if (empty($cart)) {
            return redirect()->route('catalog.show', $event->slug);
        }

        $event->load('organization');

        return Inertia::render('Checkout/Create', [
            'event' => $event,
            'cart' => $cart,
        ]);
    }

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

        foreach ($validated['tickets'] as $ticketData) {
            if (count($ticketData['attendees']) !== (int)$ticketData['quantity']) {
                return back()->withErrors(['tickets' => 'Jumlah data peserta harus sama dengan jumlah tiket yang dibeli.']);
            }
        }

        try {
            $order = $createOrder->execute(
                $request->user(),
                $event,
                $validated['tickets']
            );

            // Redirect to dashboard (or order detail later)
            return redirect()->route('dashboard')->with('success', 'Pesanan berhasil dibuat!');

        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['tickets' => $e->getMessage()]);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memproses pesanan.']);
        }
    }
}
