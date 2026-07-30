<?php

namespace App\Models;

use App\Enums\RefundSource;
use App\Enums\RefundStatus;
use Database\Factories\RefundFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Refund extends Model
{
    /** @use HasFactory<RefundFactory> */
    use HasFactory;

    protected $fillable = [
        'public_id',
        'payment_attempt_id',
        'order_id',
        'source',
        'requested_by',
        'approved_by',
        'provider_reference',
        'idempotency_key',
        'amount',
        'ticket_amount',
        'participant_fee_amount',
        'commission_reversal_amount',
        'status',
        'reason',
        'reject_reason',
        'requested_at',
        'processed_at',
    ];

    protected $casts = [
        'source' => RefundSource::class,
        'status' => RefundStatus::class,
        'amount' => 'integer',
        'ticket_amount' => 'integer',
        'participant_fee_amount' => 'integer',
        'commission_reversal_amount' => 'integer',
        'requested_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Refund $refund) {
            if (empty($refund->public_id)) {
                $refund->public_id = (string) Str::uuid();
            }
        });
    }

    public function paymentAttempt()
    {
        return $this->belongsTo(PaymentAttempt::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
