<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ticket_types', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('event_id')->constrained('events')->restrictOnDelete();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->bigInteger('price');
            $table->char('currency', 3)->default('IDR');
            $table->integer('capacity');
            $table->integer('reserved_quantity')->default(0);
            $table->integer('sold_quantity')->default(0);
            $table->integer('min_per_order')->default(1);
            $table->integer('max_per_order')->default(10);
            $table->timestampTz('sales_start_at');
            $table->timestampTz('sales_end_at');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestampsTz();
        });

        DB::statement('ALTER TABLE ticket_types ADD CONSTRAINT check_ticket_types_capacity CHECK (reserved_quantity + sold_quantity <= capacity)');
        DB::statement('ALTER TABLE ticket_types ADD CONSTRAINT check_ticket_types_price CHECK (price >= 0)');
        DB::statement('ALTER TABLE ticket_types ADD CONSTRAINT check_ticket_types_reserved_quantity CHECK (reserved_quantity >= 0)');
        DB::statement('ALTER TABLE ticket_types ADD CONSTRAINT check_ticket_types_sold_quantity CHECK (sold_quantity >= 0)');
        DB::statement('ALTER TABLE ticket_types ADD CONSTRAINT check_ticket_types_capacity_positive CHECK (capacity > 0)');
        DB::statement('ALTER TABLE ticket_types ADD CONSTRAINT check_ticket_types_min_per_order CHECK (min_per_order >= 1)');
        DB::statement('ALTER TABLE ticket_types ADD CONSTRAINT check_ticket_types_max_per_order CHECK (max_per_order >= min_per_order)');
        DB::statement('ALTER TABLE ticket_types ADD CONSTRAINT check_ticket_types_sales_dates CHECK (sales_end_at > sales_start_at)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_types');
    }
};
