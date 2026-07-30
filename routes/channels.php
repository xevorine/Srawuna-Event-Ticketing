<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('event.{eventId}.checkin', function (\App\Models\User $user, int $eventId) {
    $event = \App\Models\Event::find($eventId);
    if (!$event) return false;

    $isStaff = \App\Models\EventStaff::where('event_id', $eventId)->where('user_id', $user->id)->exists();
    $isMember = $user->organizations()->where('organizations.id', $event->organization_id)->exists();
    
    return $isStaff || $isMember;
});
