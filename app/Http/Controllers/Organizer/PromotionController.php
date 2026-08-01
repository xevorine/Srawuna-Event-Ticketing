<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function store(Request $request, string $public_id)
    {
        $event = \App\Models\Event::where('public_id', $public_id)->firstOrFail();
        \Illuminate\Support\Facades\Gate::authorize('update', $event);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', \Illuminate\Validation\Rule::unique('promotions')->where('event_id', $event->id)],
            'discount_type' => ['required', 'in:percentage,fixed'],
            'discount_value' => ['required', 'integer', 'min:1'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['boolean'],
        ]);

        $event->promotions()->create($validated);

        return back()->with('success', 'Promo code created successfully.');
    }

    public function update(Request $request, string $public_id, \App\Models\Promotion $promotion)
    {
        $event = \App\Models\Event::where('public_id', $public_id)->firstOrFail();
        \Illuminate\Support\Facades\Gate::authorize('update', $event);
        abort_if($promotion->event_id !== $event->id, 404);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', \Illuminate\Validation\Rule::unique('promotions')->where('event_id', $event->id)->ignore($promotion->id)],
            'discount_type' => ['required', 'in:percentage,fixed'],
            'discount_value' => ['required', 'integer', 'min:1'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['boolean'],
        ]);

        $promotion->update($validated);

        return back()->with('success', 'Promo code updated successfully.');
    }

    public function destroy(Request $request, string $public_id, \App\Models\Promotion $promotion)
    {
        $event = \App\Models\Event::where('public_id', $public_id)->firstOrFail();
        \Illuminate\Support\Facades\Gate::authorize('update', $event);
        abort_if($promotion->event_id !== $event->id, 404);

        if ($promotion->times_used > 0) {
            // Cannot delete if it has been used, maybe soft delete is enough?
            // Since we use soft deletes, it's fine.
            $promotion->delete();
            return back()->with('success', 'Promo code deleted successfully.');
        }

        $promotion->forceDelete();
        return back()->with('success', 'Promo code deleted successfully.');
    }
}
