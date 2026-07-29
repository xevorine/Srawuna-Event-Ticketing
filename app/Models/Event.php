<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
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

    public function reviews()
    {
        return $this->hasMany(EventReview::class);
    }
}
