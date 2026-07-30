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
        Schema::table('orders', function (Blueprint $table) {
            $table->bigInteger('ticket_refund_total')->default(0);
            $table->bigInteger('participant_fee_refund_total')->default(0);
            $table->bigInteger('commission_reversal_total')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'ticket_refund_total',
                'participant_fee_refund_total',
                'commission_reversal_total',
            ]);
        });
    }
};
