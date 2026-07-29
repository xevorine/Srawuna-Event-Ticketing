<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Actions\Events\CreateEvent;
use App\Actions\Events\SubmitEventForReview;
use App\Actions\Events\ReviewEvent;
use App\Actions\Events\UpdateEvent;
use App\Actions\Events\CancelEvent;
use App\Enums\EventReviewDecision;
use App\Models\Event;
use App\Models\Organization;
class EventController extends Controller
{
    public function store(Request $request, CreateEvent $action)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:200',
            'timezone' => 'required|string|max:64',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'format' => 'nullable|string',
        ]);

        $organization = Organization::findOrFail($validated['organization_id']);
        
        // For simulation, we assume user ID 1 is the actor
        return response()->json([
            'data' => $action->execute($organization, $validated, 1)
        ], 201);
    }

    public function update(Request $request, Event $event, UpdateEvent $action)
    {
        // Add basic update logic
        $validated = $request->all();
        return response()->json([
            'data' => $action->execute($event, $validated, 1)
        ]);
    }

    public function submit(Event $event, SubmitEventForReview $action)
    {
        return response()->json([
            'data' => $action->execute($event, 1)
        ]);
    }

    public function review(Request $request, Event $event, ReviewEvent $action)
    {
        $validated = $request->validate([
            'decision' => 'required|in:approved,rejected',
            'notes' => 'nullable|string'
        ]);

        $decision = EventReviewDecision::tryFrom($validated['decision']);
        
        return response()->json([
            'data' => $action->execute($event, $decision, $validated['notes'], 1)
        ]);
    }

    public function cancel(Request $request, Event $event, CancelEvent $action)
    {
        $validated = $request->validate([
            'reason' => 'required|string'
        ]);

        return response()->json([
            'data' => $action->execute($event, $validated['reason'], 1)
        ]);
    }
}
