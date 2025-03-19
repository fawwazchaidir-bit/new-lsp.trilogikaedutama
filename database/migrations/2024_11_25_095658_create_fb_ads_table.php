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
        Schema::create('fb_ads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->decimal('price',15 ,2);
            $table->text('description')->nullable();
            $table->unsignedBigInteger('program_id');  // Program ID yang merujuk ke Program
            $table->string('image');
            $table->string('pixels', 50); // Menggunakan tipe data string dengan panjang maksimum 50 karakter.
            $table->string('link')->unique();
            $table->timestamps();

            // Menambahkan foreign key
            $table->foreign('program_id')->references('id')->on('programs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fb_ads');
    }
};
