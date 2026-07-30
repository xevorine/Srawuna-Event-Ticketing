<?php

namespace App\Models;

use App\Enums\CheckinResult;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CheckinAttempt extends Model
{
    protected $fillable = [
        'ticket_id',
        'event_id',
        'scanned_by',
        'ticket_code',
        'result',
        'scanned_at',
        'ip_address',
        'device_info',
    ];

    protected function casts(): array
    {
        return [
            'result' => CheckinResult::class,
            'scanned_at' => 'datetime',
        ];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function scanner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scanned_by');
    }
}
