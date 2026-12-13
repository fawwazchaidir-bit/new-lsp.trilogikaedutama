<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Persetujuan asesi di berkas fisik, dinyatakan oleh staf. Data lama tidak diubah. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asesmens', function (Blueprint $table) {
            $table->date('kertas_tanggal')->nullable();
            $table->foreignId('kertas_dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('kertas_dicatat_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('asesmens', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kertas_dicatat_oleh');
            $table->dropColumn(['kertas_tanggal', 'kertas_dicatat_at']);
        });
    }
};
