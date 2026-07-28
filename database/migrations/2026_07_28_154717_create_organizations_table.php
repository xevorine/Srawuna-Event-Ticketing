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
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('CREATE EXTENSION IF NOT EXISTS citext');
        }

        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->string('name', 160);
            $table->string('slug', 180)->unique();
            $table->string('legal_name', 200)->nullable();
            
            if (DB::connection()->getDriverName() === 'pgsql') {
                $table->addColumn('citext', 'email');
            } else {
                $table->string('email');
            }

            $table->string('phone', 30)->nullable();
            $table->string('status', 30);
            $table->integer('commission_rate_bps')->nullable();
            $table->text('verification_notes')->nullable();

            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('verified_at')->nullable();

            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
