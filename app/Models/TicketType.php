<?php

namespace App\Models;

use Database\Factories\TicketTypeFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TicketType extends Model
{
    /** @use HasFactory<TicketTypeFactory> */
    use HasFactory;

    protected $fillable = [
        'public_id',
        'event_id',
        'name',
        'description',
        'price',
        'currency',
        'capacity',
        'reserved_quantity',
        'sold_quantity',
        'min_per_order',
        'max_per_order',
        'sales_start_at',
        'sales_end_at',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'integer',
        'capacity' => 'integer',
        'reserved_quantity' => 'integer',
        'sold_quantity' => 'integer',
        'min_per_order' => 'integer',
        'max_per_order' => 'integer',
        'sort_order' => 'integer',
        'sales_start_at' => 'datetime',
        'sales_end_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function booted(): void
    {
        static::creating(function (TicketType $ticketType) {
            if (empty($ticketType->public_id)) {
                $ticketType->public_id = (string) Str::uuid();
            }
        });
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    protected function availableQuantity(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => $attributes['capacity'] - $attributes['sold_quantity'] - $attributes['reserved_quantity'],
        );
    }

    /**
     * Atomically reserve tickets if enough capacity is available.
     * 
     * @param int $quantity
     * @return bool
     */
    public function reserve(int $quantity): bool
    {
        return (bool) static::where('id', $this->id)
            ->whereRaw('capacity - sold_quantity - reserved_quantity >= ?', [$quantity])
            ->increment('reserved_quantity', $quantity);
    }

    /**
     * Atomically release reserved tickets.
     * 
     * @param int $quantity
     * @return void
     */
    public function release(int $quantity): void
    {
        static::where('id', $this->id)
            ->where('reserved_quantity', '>=', $quantity)
            ->decrement('reserved_quantity', $quantity);
    }
}
