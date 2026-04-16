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
        // 1. Master Pertanyaan
        Schema::create('fr_ia_03_pertanyaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_kompetensi_id')->constrained('unit_kompetensis')->onDelete('cascade');
            $table->text('pertanyaan');
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        // 2. Header Ujian (Asesmen)
        Schema::create('fr_ia_03_asesmens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asesmen_id')->constrained('asesmens')->onDelete('cascade');
            $table->text('umpan_balik')->nullable();
            $table->boolean('is_kompeten')->nullable();
            $table->timestamps();
        });

        // 3. Detail Jawaban
        Schema::create('fr_ia_03_jawabans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fr_ia_03_asesmen_id')->constrained('fr_ia_03_asesmens')->onDelete('cascade');
            $table->foreignId('pertanyaan_id')->nullable()->constrained('fr_ia_03_pertanyaans')->onDelete('set null');
            $table->text('pertanyaan_text'); // Snapshot of the question just in case master changes
            $table->text('tanggapan')->nullable();
            $table->boolean('pencapaian')->nullable(); // 1: Ya, 0: Tdk
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fr_ia_03_jawabans');
        Schema::dropIfExists('fr_ia_03_asesmens');
        Schema::dropIfExists('fr_ia_03_pertanyaans');
    }
};
