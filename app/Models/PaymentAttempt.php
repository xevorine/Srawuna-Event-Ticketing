<?php

namespace App\Models;

use Database\Factories\PaymentAttemptFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PaymentAttempt extends Model
{
    /** @use HasFactory<PaymentAttemptFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_SUCCESS = 'success';

    public const STATUS_FAILED = 'failed';

    public const STATUS_REFUNDED = 'refunded';

    protected $fillable = [
        'public_id',
        'provider_order_id',
        'order_id',
        'gateway',
        'transaction_id',
        'amount',
        'status',
        'payment_method',
        'payload',
    ];

    protected $casts = [
        'amount' => 'integer',
        'payload' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (PaymentAttempt $attempt) {
            if (empty($attempt->public_id)) {
                $attempt->public_id = (string) Str::uuid();
            }
        });
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function refund()
    {
        return $this->hasOne(Refund::class);
    }
}
