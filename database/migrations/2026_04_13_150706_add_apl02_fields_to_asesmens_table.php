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
        Schema::table('asesmens', function (Blueprint $table) {
            $table->enum('rekomendasi_asesi', ['dilanjutkan', 'tidak_dilanjutkan'])->nullable();
            $table->timestamp('tgl_asesi_setuju')->nullable();
            $table->timestamp('tgl_asesor_setuju')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmens', function (Blueprint $table) {
            $table->dropColumn(['rekomendasi_asesi', 'tgl_asesi_setuju', 'tgl_asesor_setuju']);
        });
    }
};
