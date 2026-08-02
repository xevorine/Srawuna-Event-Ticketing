<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Enums\EventStatus;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EventCatalogController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::with(['category', 'organization', 'ticketTypes'])
            ->where('status', EventStatus::Published->value);

        if ($request->filled('search')) {
            $events->where('title', 'ilike', '%'.$request->search.'%');
        }

        if ($request->filled('category')) {
            $events->where('category_id', $request->category);
        }

        if ($request->filled('city')) {
            $events->where('city', $request->city);
        }

        if ($request->filled('format')) {
            $events->where('format', $request->format);
        }

        $sortBy = $request->input('sort', 'newest');
        if ($sortBy === 'closest') {
            $events->where('starts_at', '>=', now())->orderBy('starts_at', 'asc');
        } else {
            $events->orderBy('published_at', 'desc');
        }

        return Inertia::render('Catalog/Index', [
            'events' => $events->paginate(12)->withQueryString(),
            'filters' => $request->only(['search', 'category', 'city', 'format', 'sort']),
            'categories' => Category::where('is_active', true)->get(),
        ]);
    }

    public function show(Event $event)
    {
        if ($event->status !== EventStatus::Published->value) {
            abort(404);
        }

        $event->load([
            'organization',
            'category',
            'ticketTypes' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            },
        ]);

        return Inertia::render('Catalog/Show', [
            'event' => $event,
        ]);
    }
}
