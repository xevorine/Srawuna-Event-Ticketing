<?php

namespace App\Models;

use Database\Factories\AttendeeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Attendee extends Model
{
    /** @use HasFactory<AttendeeFactory> */
    use HasFactory;

    protected $fillable = [
        'public_id',
        'order_id',
        'order_item_id',
        'ticket_type_id',
        'name',
        'email',
    ];

    protected static function booted(): void
    {
        static::creating(function (Attendee $attendee) {
            if (empty($attendee->public_id)) {
                $attendee->public_id = (string) Str::uuid();
            }
        });
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function ticketType()
    {
        return $this->belongsTo(TicketType::class);
    }

    public function ticket()
    {
        return $this->hasOne(Ticket::class, 'order_item_attendee_id');
    }
}
