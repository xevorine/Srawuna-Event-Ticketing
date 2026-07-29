<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->string('ticket_code', 32)->unique();

            $table->foreignId('order_item_id')->constrained()->restrictOnDelete();
            $table->foreignId('order_item_attendee_id')
                ->unique()
                ->constrained('attendees')
                ->restrictOnDelete();
            $table->foreignId('ticket_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('owner_user_id')->constrained('users')->restrictOnDelete();

            $table->unsignedInteger('unit_sequence');

            $table->string('attendee_name', 150);
            $table->string('attendee_email')->nullable();   // citext-equivalent in app layer

            $table->string('status', 20)->default('active'); // active, checked_in, void, refunded

            $table->string('qr_secret_hash', 255);
            $table->unsignedInteger('qr_version')->default(1);

            $table->timestamp('issued_at')->nullable();
            $table->timestamp('voided_at')->nullable();
            $table->text('void_reason')->nullable();

            $table->text('pdf_path')->nullable();

            $table->timestamps();

            // Composite unique: satu attendee satu tiket per order item
            $table->unique(['order_item_id', 'unit_sequence']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
