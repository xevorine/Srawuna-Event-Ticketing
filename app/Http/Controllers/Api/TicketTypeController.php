<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketTypeRequest;
use App\Http\Requests\UpdateTicketTypeRequest;
use App\Models\Event;
use App\Models\TicketType;
use Illuminate\Http\JsonResponse;

class TicketTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Event $event): JsonResponse
    {
        // TODO: add authorization check
        $ticketTypes = TicketType::where('event_id', $event->id)->orderBy('sort_order')->get();

        return response()->json(['data' => $ticketTypes]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTicketTypeRequest $request, Event $event): JsonResponse
    {
        // TODO: add authorization check
        /** @var array<string, mixed> $data */
        $data = $request->validated();

        $ticketType = $event->ticketTypes()->create($data);

        return response()->json(['data' => $ticketType], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event, TicketType $ticketType): JsonResponse
    {
        // TODO: add authorization check
        if ($ticketType->event_id !== $event->id) {
            abort(404);
        }

        return response()->json(['data' => $ticketType]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTicketTypeRequest $request, Event $event, TicketType $ticketType): JsonResponse
    {
        // TODO: add authorization check
        if ($ticketType->event_id !== $event->id) {
            abort(404);
        }

        $ticketType->update($request->validated());

        return response()->json(['data' => $ticketType]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event, TicketType $ticketType): JsonResponse
    {
        // TODO: add authorization check
        if ($ticketType->event_id !== $event->id) {
            abort(404);
        }

        if ($ticketType->sold_quantity > 0 || $ticketType->reserved_quantity > 0) {
            return response()->json([
                'message' => 'Cannot delete a ticket type that has been reserved or sold.',
            ], 422);
        }

        $ticketType->delete();

        return response()->json(null, 204);
    }
}
