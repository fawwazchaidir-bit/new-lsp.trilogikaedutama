<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Status kiriman data peserta ke web utama, per pendaftaran. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_sertifikasis', function (Blueprint $table) {
            $table->string('kirim_status')->nullable();
            $table->unsignedSmallInteger('kirim_kode_http')->nullable();
            $table->string('kirim_pesan')->nullable();
            $table->timestamp('kirim_at')->nullable();
            $table->unsignedBigInteger('web_utama_peserta_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('data_sertifikasis', function (Blueprint $table) {
            $table->dropColumn(['kirim_status', 'kirim_kode_http', 'kirim_pesan', 'kirim_at', 'web_utama_peserta_id']);
        });
    }
};
