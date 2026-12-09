<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesan_programs', function (Blueprint $table) {
            $table->string('midtrans_status')->nullable();
            $table->string('payment_type')->nullable();
            $table->timestamp('payment_synced_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::table('pesan_programs', function (Blueprint $table) {
            $table->dropIndex(['order_id']);
            $table->dropColumn(['midtrans_status', 'payment_type', 'payment_synced_at', 'paid_at']);
        });
    }
};
