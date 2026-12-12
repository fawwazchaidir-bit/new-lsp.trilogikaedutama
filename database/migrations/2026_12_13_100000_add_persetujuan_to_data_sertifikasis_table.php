<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Admin yang menyetujui pendaftaran; tanda tangannya dicetak di PDF APL-01. Data lama tidak diubah. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_sertifikasis', function (Blueprint $table) {
            $table->foreignId('diterima_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diterima_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('data_sertifikasis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diterima_oleh');
            $table->dropColumn('diterima_at');
        });
    }
};
