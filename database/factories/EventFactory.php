<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Event;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'public_id' => Str::uuid(),
            'organization_id' => Organization::factory(),
            'category_id' => Category::factory(),
            'title' => $this->faker->sentence(),
            'slug' => $this->faker->unique()->slug(),
            'summary' => $this->faker->paragraph(),
            'description' => $this->faker->text(),
            'format' => 'offline',
            'status' => 'published',
            'timezone' => 'Asia/Jakarta',
            'starts_at' => now()->addDays(7),
            'ends_at' => now()->addDays(7)->addHours(4),
            'venue_name' => $this->faker->company(),
            'venue_address' => $this->faker->address(),
            'city' => $this->faker->city(),
            'terms' => $this->faker->text(),
            'refund_policy' => $this->faker->text(),
        ];
    }
}
