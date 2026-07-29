<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventReview extends Model
{
    /** @use HasFactory<\Database\Factories\EventReviewFactory> */
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'event_id',
        'reviewer_id',
        'decision',
        'notes',
        'snapshot',
    ];

    protected $casts = [
        'snapshot' => 'array',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
