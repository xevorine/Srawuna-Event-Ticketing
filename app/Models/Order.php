<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_REFUNDED = 'refunded';

    protected $fillable = [
        'public_id',
        'user_id',
        'event_id',
        'status',
        'total_amount',
        'currency',
        'expires_at',
        'ticket_refund_total',
        'participant_fee_refund_total',
        'commission_reversal_total',
        'promotion_id',
        'discount_amount',
    ];

    protected $casts = [
        'total_amount' => 'integer',
        'ticket_refund_total' => 'integer',
        'participant_fee_refund_total' => 'integer',
        'commission_reversal_total' => 'integer',
        'discount_amount' => 'integer',
        'expires_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->public_id)) {
                $order->public_id = (string) Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function attendees()
    {
        return $this->hasMany(Attendee::class);
    }

    public function paymentAttempts()
    {
        return $this->hasMany(PaymentAttempt::class);
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }
}
