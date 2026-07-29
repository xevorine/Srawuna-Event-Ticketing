<?php

namespace App\Actions\Events;

use App\Enums\EventFormat;
use App\Enums\EventStatus;
use App\Enums\OrganizationStatus;
use App\Models\Event;
use Illuminate\Validation\ValidationException;

class SubmitEventForReview
{
    public function execute(Event $event, int $submitterId): Event
    {
        if ($event->status !== EventStatus::Draft->value) {
            throw ValidationException::withMessages([
                'status' => 'Only draft events can be submitted for review.',
            ]);
        }

        if ($event->organization->status !== OrganizationStatus::Approved) {
            throw ValidationException::withMessages([
                'organization' => 'Organization must be approved before publishing events.',
            ]);
        }

        if (empty($event->summary) || empty($event->description) || empty($event->venue_name) || empty($event->venue_address) || empty($event->city) || empty($event->timezone) || empty($event->terms) || empty($event->refund_policy)) {
            throw ValidationException::withMessages([
                'event' => 'Missing required fields for publishing (summary, description, venue details, terms, refund policy).',
            ]);
        }

        if ($event->format === EventFormat::Hybrid->value) {
            if (empty($event->online_access_url) || empty($event->online_access_instructions)) {
                throw ValidationException::withMessages([
                    'hybrid' => 'Hybrid events require online access URL and instructions.',
                ]);
            }
        }

        if ($event->ends_at <= $event->starts_at) {
            throw ValidationException::withMessages([
                'schedule' => 'Event end time must be after start time.',
            ]);
        }

        $event->update([
            'status' => EventStatus::PendingReview->value,
            'submitted_at' => now(),
            'updated_by' => $submitterId,
        ]);

        return $event;
    }
}
