<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('payment_attempt_id')->constrained('payment_attempts')->restrictOnDelete();
            $table->foreignId('order_id')->constrained()->restrictOnDelete();

            // Source & actors
            $table->string('source', 30);         // organizer, platform_admin, system
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            // Provider tracking
            $table->string('provider_reference', 150)->nullable();
            $table->string('idempotency_key', 64)->unique();

            // Amounts (bigint for money)
            $table->bigInteger('amount');                       // = ticket_amount + participant_fee_amount
            $table->bigInteger('ticket_amount');                // subtotal - discount
            $table->bigInteger('participant_fee_amount');       // participant fee
            $table->bigInteger('commission_reversal_amount');   // platform commission reversed

            // Lifecycle
            $table->string('status', 30);         // requested, approved, rejected, processing, succeeded, failed
            $table->text('reason');
            $table->text('reject_reason')->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            // Constraints
            $table->unique('payment_attempt_id');   // MVP: satu refund per payment
            $table->index(['order_id', 'status']);
            $table->index(['source', 'status']);
        });

        // Add check constraint
        DB::statement('ALTER TABLE refunds ADD CONSTRAINT check_amount_components CHECK (amount = ticket_amount + participant_fee_amount)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};
