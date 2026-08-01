<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TicketType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TicketTypeController extends Controller
{
    public function store(Request $request, Event $event)
    {
        Gate::authorize('update', $event);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'price' => 'required|integer|min:0',
            'quota' => 'required|integer|min:1',
            'sort_order' => 'integer',
        ]);

        $validated['capacity'] = $validated['quota'];
        unset($validated['quota']);

        $validated['sales_start_at'] = $request->input('sales_start_at', now());
        $validated['sales_end_at'] = $request->input('sales_end_at', $event->starts_at ?? now()->addMonths(1));

        $event->ticketTypes()->create($validated);

        return back()->with('success', 'Tipe tiket berhasil ditambahkan.');
    }

    public function update(Request $request, Event $event, TicketType $ticketType)
    {
        Gate::authorize('update', $event);

        if ($ticketType->event_id !== $event->id) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'price' => 'required|integer|min:0',
            'quota' => 'required|integer|min:1',
            'sort_order' => 'integer',
        ]);

        if ($validated['quota'] < ($ticketType->sold_quantity + $ticketType->reserved_quantity)) {
            return back()->withErrors(['quota' => 'Kuota tidak boleh kurang dari jumlah yang sudah terjual atau dipesan.']);
        }

        $validated['capacity'] = $validated['quota'];
        unset($validated['quota']);

        if ($request->has('sales_start_at')) {
            $validated['sales_start_at'] = $request->input('sales_start_at');
        }
        
        if ($request->has('sales_end_at')) {
            $validated['sales_end_at'] = $request->input('sales_end_at');
        }

        $ticketType->update($validated);

        return back()->with('success', 'Tipe tiket berhasil diperbarui.');
    }

    public function destroy(Request $request, Event $event, TicketType $ticketType)
    {
        Gate::authorize('update', $event);

        if ($ticketType->event_id !== $event->id) {
            abort(404);
        }

        if ($ticketType->sold_quantity > 0 || $ticketType->reserved_quantity > 0) {
            return back()->withErrors(['ticket_type' => 'Tidak dapat menghapus tipe tiket yang telah dipesan atau terjual.']);
        }

        $ticketType->delete();

        return back()->with('success', 'Tipe tiket berhasil dihapus.');
    }
}
