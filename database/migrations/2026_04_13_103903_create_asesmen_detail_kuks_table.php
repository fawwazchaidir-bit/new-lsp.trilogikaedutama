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
        Schema::create('asesmen_detail_kuks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asesmen_id')->constrained('asesmens')->cascadeOnDelete();
            $table->foreignId('kriteria_unjuk_kerja_id')->constrained('kriteria_unjuk_kerjas')->cascadeOnDelete();
            $table->enum('status_kompeten', ['K', 'BK'])->nullable();
            $table->text('komentar_asesor')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asesmen_detail_kuks');
    }
};
