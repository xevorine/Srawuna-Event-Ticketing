<?php

namespace App\Http\Controllers\Organizer;

use App\Actions\Events\CreateEvent;
use App\Actions\Events\SubmitEventForReview;
use App\Actions\Events\UpdateEvent;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class EventController extends Controller
{
    public function index(Request $request)
    {
        // TODO: Ensure user has organization and appropriate role
        $organization = $request->user()->organizations()->first();
        if (! $organization) {
            abort(403, 'Anda belum memiliki organisasi.');
        }

        $events = Event::where('organization_id', $organization->id)
            ->withSum('ticketTypes', 'capacity')
            ->withSum('ticketTypes', 'sold_quantity')
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Organizer/Events/Index', [
            'events' => $events,
        ]);
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();

        return Inertia::render('Organizer/Events/Create', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request, CreateEvent $createEvent)
    {
        $organization = $request->user()->organizations()->first();
        if (! $organization) {
            abort(403, 'Anda belum memiliki organisasi.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'format' => 'required|string|in:offline,online,hybrid',
        ]);

        $event = $createEvent->execute($organization, $validated, $request->user()->id);

        return redirect()->route('organizer.events.edit', $event->public_id)
            ->with('success', 'Event berhasil dibuat, silakan lengkapi detailnya.');
    }

    public function edit(Request $request, Event $event)
    {
        Gate::authorize('update', $event);

        $event->load(['ticketTypes', 'promotions']);
        $categories = Category::where('is_active', true)->get();

        return Inertia::render('Organizer/Events/Edit', [
            'event' => $event,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Event $event, UpdateEvent $updateEvent)
    {
        Gate::authorize('update', $event);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'category_id' => 'sometimes|exists:categories,id',
            'format' => 'sometimes|string|in:offline,online,hybrid',
            'summary' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'timezone' => 'nullable|string|timezone',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'venue_name' => 'nullable|string|max:255',
            'venue_address' => 'nullable|string|max:1000',
            'city' => 'nullable|string|max:255',
            'online_access_url' => 'nullable|url|max:1000',
            'online_access_instructions' => 'nullable|string',
            'terms' => 'nullable|string',
            'refund_policy' => 'nullable|string',
        ]);

        try {
            $updateEvent->execute($event, $validated, $request->user()->id);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        // Check if there's a banner upload
        if ($request->hasFile('banner_path')) {
            $path = $request->file('banner_path')->store('event-banners', 'public');
            $event->update(['banner_path' => $path]);
        }

        return back()->with('success', 'Perubahan berhasil disimpan.');
    }

    public function submit(Request $request, Event $event, SubmitEventForReview $submitEvent)
    {
        Gate::authorize('update', $event);

        try {
            $submitEvent->execute($event, $request->user()->id);

            return redirect()->route('organizer.events.index')
                ->with('success', 'Event berhasil diajukan untuk review.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }

    public function destroy(Request $request, Event $event)
    {
        Gate::authorize('update', $event);

        if ($event->orders()->where('status', 'Paid')->exists()) {
            return back()->with('error', 'Tidak dapat menghapus event yang sudah memiliki pesanan dibayar.');
        }

        $event->delete();

        return redirect()->route('organizer.events.index')
            ->with('success', 'Event berhasil dihapus.');
    }
}
