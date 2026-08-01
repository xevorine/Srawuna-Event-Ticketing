<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EventController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Events/Index', [
            'events' => Event::with(['organization', 'category'])->latest()->get(),
        ]);
    }

    public function moderate(Request $request, Event $event)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validated['action'] === 'approve') {
            $event->update([
                'status' => \App\Enums\EventStatus::Published,
                'published_at' => now(),
                'updated_by' => $request->user()->id,
            ]);
        } else {
            // Reject event - send back to draft
            $event->update([
                'status' => \App\Enums\EventStatus::Draft,
                'submitted_at' => null,
                'updated_by' => $request->user()->id,
            ]);
        }

        return back()->with('success', 'Status event berhasil diperbarui.');
    }
}
