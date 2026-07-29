<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\TicketType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TicketType>
 */
class TicketTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'public_id' => $this->faker->uuid(),
            'event_id' => Event::factory(),
            'name' => 'Ticket '.$this->faker->word(),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->numberBetween(50000, 500000),
            'currency' => 'IDR',
            'capacity' => $this->faker->numberBetween(10, 100),
            'reserved_quantity' => 0,
            'sold_quantity' => 0,
            'min_per_order' => 1,
            'max_per_order' => 10,
            'sales_start_at' => now(),
            'sales_end_at' => now()->addDays(30),
            'is_active' => true,
            'sort_order' => $this->faker->numberBetween(0, 10),
        ];
    }
}
