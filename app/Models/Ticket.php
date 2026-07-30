<?php

namespace App\Models;

use App\Enums\TicketStatus;
use Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory;

    protected $fillable = [
        'public_id',
        'ticket_code',
        'order_item_id',
        'order_item_attendee_id',
        'ticket_type_id',
        'owner_user_id',
        'unit_sequence',
        'attendee_name',
        'attendee_email',
        'status',
        'qr_secret_hash',
        'qr_version',
        'issued_at',
        'voided_at',
        'void_reason',
        'pdf_path',
    ];

    protected $casts = [
        'status' => TicketStatus::class,
        'qr_version' => 'integer',
        'unit_sequence' => 'integer',
        'issued_at' => 'datetime',
        'voided_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket) {
            if (empty($ticket->public_id)) {
                $ticket->public_id = (string) Str::uuid();
            }
        });
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function attendee()
    {
        return $this->belongsTo(Attendee::class, 'order_item_attendee_id');
    }

    public function ticketType()
    {
        return $this->belongsTo(TicketType::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function checkinAttempts()
    {
        return $this->hasMany(CheckinAttempt::class);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    /**
     * Generate a unique 16-character uppercase ticket code.
     */
    public static function generateCode(): string
    {
        return strtoupper(Str::random(16));
    }

    public function isActive(): bool
    {
        return $this->status === TicketStatus::Active;
    }
}
