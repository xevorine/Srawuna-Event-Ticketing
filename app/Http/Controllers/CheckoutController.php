<?php

namespace App\Http\Controllers;

use App\Actions\Orders\CreateOrder;
use App\Models\Event;
use App\Enums\EventStatus;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CheckoutController extends Controller
{
    public function create(Request $request, Event $event)
    {
        abort_if($event->status !== EventStatus::Published->value, 404);

        $tickets = $request->query('tickets', []);

        if (empty($tickets) || ! is_array($tickets)) {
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

    public function store(Request $request, Event $event, CreateOrder $createOrder, \App\Actions\Payments\InitiatePayment $initiatePayment)
    {
        $validated = $request->validate([
            'tickets' => ['required', 'array', 'min:1'],
            'tickets.*.ticket_type_id' => ['required', 'integer', 'exists:ticket_types,id'],
            'tickets.*.quantity' => ['required', 'integer', 'min:1'],
            'tickets.*.attendees' => ['required', 'array'],
            'tickets.*.attendees.*.name' => ['required', 'string', 'max:255'],
            'tickets.*.attendees.*.email' => ['required', 'email', 'max:255'],
            'promotion_code' => ['nullable', 'string'],
        ]);

        foreach ($validated['tickets'] as $ticketData) {
            if (count($ticketData['attendees']) !== (int) $ticketData['quantity']) {
                return back()->withErrors(['tickets' => 'Jumlah data peserta harus sama dengan jumlah tiket yang dibeli.']);
            }
        }

        try {
            $order = $createOrder->execute(
                $request->user(),
                $event,
                $validated['tickets'],
                $validated['promotion_code'] ?? null
            );

            if ($order->total_amount > 0) {
                $paymentData = $initiatePayment->execute($order);
                if (!empty($paymentData['payment_url'])) {
                    return Inertia::location($paymentData['payment_url']);
                }
            }

            return redirect()->route('orders.show', $order->public_id)->with('success', 'Pesanan berhasil dibuat!');

        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['tickets' => $e->getMessage()]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Checkout error: '.$e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['tickets' => 'Terjadi kesalahan saat memproses pesanan: '.$e->getMessage()]);
        }
    }

    public function validatePromo(Request $request, Event $event)
    {
        $request->validate([
            'promotion_code' => ['required', 'string'],
        ]);

        $promotion = $event->promotions()
            ->where('code', $request->promotion_code)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            })
            ->first();

        if (!$promotion) {
            return response()->json(['message' => 'Kode promo tidak valid atau sudah kadaluarsa.'], 400);
        }

        if ($promotion->usage_limit !== null && $promotion->times_used >= $promotion->usage_limit) {
            return response()->json(['message' => 'Kode promo sudah mencapai batas penggunaan.'], 400);
        }

        return response()->json([
            'valid' => true,
            'promotion' => [
                'code' => $promotion->code,
                'discount_type' => $promotion->discount_type,
                'discount_value' => $promotion->discount_value,
            ]
        ]);
    }
}
