<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('organization_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title', 200);
            $table->string('slug', 230)->unique();
            $table->string('summary', 500)->nullable();
            $table->text('description')->nullable();
            $table->string('format', 20);
            $table->string('status', 30);
            $table->string('timezone', 64);
            $table->dateTimeTz('starts_at');
            $table->dateTimeTz('ends_at');
            $table->string('venue_name', 200)->nullable();
            $table->text('venue_address')->nullable();
            $table->string('city', 100)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->text('online_access_url')->nullable();
            $table->text('online_access_instructions')->nullable();
            $table->text('banner_path')->nullable();
            $table->text('terms')->nullable();
            $table->text('refund_policy')->nullable();
            $table->dateTimeTz('checkin_opens_at')->nullable();
            $table->dateTimeTz('checkin_closes_at')->nullable();
            $table->dateTimeTz('submitted_at')->nullable();
            $table->dateTimeTz('published_at')->nullable();
            $table->dateTimeTz('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
            $table->softDeletesTz();
            
            $table->index(['organization_id', 'status', 'starts_at']);
            $table->index(['status', 'starts_at']);
            $table->index(['category_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
