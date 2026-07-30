<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read Organization $organization
 * @property-read Category $category
 * @property-read User $creator
 * @property-read User $updater
 */
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory, \Illuminate\Database\Eloquent\SoftDeletes;

    protected $fillable = [
        'public_id',
        'organization_id',
        'category_id',
        'title',
        'slug',
        'summary',
        'description',
        'format',
        'status',
        'timezone',
        'starts_at',
        'ends_at',
        'venue_name',
        'venue_address',
        'city',
        'latitude',
        'longitude',
        'online_access_url',
        'online_access_instructions',
        'banner_path',
        'terms',
        'refund_policy',
        'checkin_opens_at',
        'checkin_closes_at',
        'submitted_at',
        'published_at',
        'cancelled_at',
        'cancellation_reason',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'checkin_opens_at' => 'datetime',
        'checkin_closes_at' => 'datetime',
        'submitted_at' => 'datetime',
        'published_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'online_access_url' => 'encrypted',
        'online_access_instructions' => 'encrypted',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(EventReview::class);
    }

    /**
     * @return HasMany<TicketType, $this>
     */
    public function ticketTypes(): HasMany
    {
        return $this->hasMany(TicketType::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(EventStaff::class);
    }

    public function checkinAttempts(): HasMany
    {
        return $this->hasMany(CheckinAttempt::class);
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class);
    }

    public function isCheckinOpen(): bool
    {
        if (! $this->checkin_opens_at || ! $this->checkin_closes_at) {
            return false;
        }

        return now()->between($this->checkin_opens_at, $this->checkin_closes_at);
    }
}
