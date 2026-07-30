<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlatformSetting extends Model
{
    protected $fillable = [
        'id',
        'default_commission_rate_bps',
        'participant_fee_enabled',
        'participant_fee_rate_bps',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'participant_fee_enabled' => 'boolean',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'default_commission_rate_bps' => 500,
                'participant_fee_enabled' => false,
                'participant_fee_rate_bps' => 0,
            ]
        );
    }
}
