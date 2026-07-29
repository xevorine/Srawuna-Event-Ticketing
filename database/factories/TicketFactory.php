<?php

namespace Database\Factories;

use App\Enums\TicketStatus;
use App\Models\Attendee;
use App\Models\OrderItem;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_item_id'           => OrderItem::factory(),
            'order_item_attendee_id'  => Attendee::factory(),
            'ticket_type_id'          => TicketType::factory(),
            'owner_user_id'           => User::factory(),
            'unit_sequence'           => 1,
            'attendee_name'           => $this->faker->name(),
            'attendee_email'          => $this->faker->safeEmail(),
            'status'                  => TicketStatus::Active,
            'ticket_code'             => strtoupper(Str::random(16)),
            'qr_secret_hash'          => hash('sha256', Str::random(32)),
            'qr_version'              => 1,
            'issued_at'               => now(),
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => TicketStatus::Active]);
    }

    public function void(): static
    {
        return $this->state([
            'status'     => TicketStatus::Void,
            'voided_at'  => now(),
            'void_reason' => 'Voided for testing',
        ]);
    }

    public function refunded(): static
    {
        return $this->state(['status' => TicketStatus::Refunded]);
    }
}
