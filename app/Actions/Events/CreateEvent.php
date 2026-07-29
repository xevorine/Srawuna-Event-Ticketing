<?php

namespace App\Actions\Events;

use App\Enums\EventFormat;
use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\Organization;
use Illuminate\Support\Str;

class CreateEvent
{
    public function execute(Organization $organization, array $data, int $creatorId): Event
    {
        $data['organization_id'] = $organization->id;
        $data['public_id'] = (string) Str::uuid();
        $data['slug'] = Str::slug($data['title']).'-'.strtolower(Str::random(6));
        $data['status'] = EventStatus::Draft->value;
        $data['format'] = $data['format'] ?? EventFormat::Offline->value;
        $data['created_by'] = $creatorId;

        return Event::create($data);
    }
}
