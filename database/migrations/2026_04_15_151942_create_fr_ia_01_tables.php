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
        Schema::create('fr_ia_01s', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('asesmen_id'); // Link to Asesmen (APL-01/02 Record)
            $table->unsignedBigInteger('asesor_id')->nullable(); // Link to User (Asesor)
            $table->string('tuk_name')->nullable();
            $table->date('tanggal_asesmen')->nullable();
            $table->text('catatan_asesor')->nullable();
            $table->boolean('is_kompeten')->nullable(); // Final result
            $table->timestamps();
            
            $table->foreign('asesmen_id')->references('id')->on('asesmens')->onDelete('cascade');
        });

        Schema::create('fr_ia_01_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fr_ia_01_id');
            $table->unsignedBigInteger('unit_kompetensi_id');
            $table->unsignedBigInteger('elemen_kompetensi_id');
            $table->unsignedBigInteger('kriteria_unjuk_kerja_id');
            
            $table->boolean('kompeten')->nullable(); // true for K, false for BK
            $table->string('penilaian_lanjut')->nullable();
            $table->timestamps();

            $table->foreign('fr_ia_01_id')->references('id')->on('fr_ia_01s')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fr_ia_01_details');
        Schema::dropIfExists('fr_ia_01s');
    }
};
