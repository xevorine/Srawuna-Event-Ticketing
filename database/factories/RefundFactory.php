<?php

namespace Database\Factories;

use App\Enums\RefundSource;
use App\Enums\RefundStatus;
use App\Models\Order;
use App\Models\PaymentAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RefundFactory extends Factory
{
    public function definition(): array
    {
        return [
            'amount' => 10000,
            'ticket_amount' => 10000,
            'participant_fee_amount' => 0,
            'commission_reversal_amount' => 500,
            'source' => RefundSource::Organizer,
            'status' => RefundStatus::Requested,
            'reason' => $this->faker->sentence,
            'idempotency_key' => $this->faker->uuid,
            'requested_at' => now(),
        ];
    }

    public function requested(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RefundStatus::Requested,
            'requested_at' => now(),
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RefundStatus::Approved,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RefundStatus::Rejected,
            'reject_reason' => 'Rejected by admin',
        ]);
    }

    public function succeeded(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RefundStatus::Succeeded,
            'provider_reference' => 'ref-' . $this->faker->uuid,
            'processed_at' => now(),
        ]);
    }

    public function adminRefund(): static
    {
        return $this->state(fn (array $attributes) => [
            'source' => RefundSource::PlatformAdmin,
            'status' => RefundStatus::Succeeded,
        ]);
    }

    public function systemRefund(): static
    {
        return $this->state(fn (array $attributes) => [
            'source' => RefundSource::System,
            'requested_by' => null,
            'status' => RefundStatus::Succeeded,
        ]);
    }
}
