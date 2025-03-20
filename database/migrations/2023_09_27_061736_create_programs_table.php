<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->string('image')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->string('status')->default('active');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('harga', 14, 2)->nullable();
            $table->decimal('harga_dp',14,2)->default(500000);
            $table->string('link')->unique()->nullable();
            $table->string('rundown')->nullable();
            // new =====================================================
            $table->string('category')->default('pelatihan_berbasis_kompetensi');
            $table->decimal('harga_diskon',14,2)->nullable();
            $table->json('kurikulum')->nullable(); //menggantikan rundown
            $table->enum('setifikasi',['pelatihan','bnsp'])->default('pelatihan');
            $table->integer('quota')->default(1);
            $table->date('registration_start')->nullable(); // menggantikan start date
            $table->date('registration_end')->nullable(); // menggantikan end date
            $table->date('event_start')->nullable();
            $table->date('event_end')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
