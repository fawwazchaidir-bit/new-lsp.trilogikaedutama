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
        if (!Schema::hasColumn('asesmens', 'hasil_asesmen')) {
            Schema::table('asesmens', function (Blueprint $table) {
                $table->enum('hasil_asesmen', ['kompeten', 'belum_kompeten'])->nullable();
            });
        }

        if (!Schema::hasColumn('asesmens', 'catatan_asesor')) {
            Schema::table('asesmens', function (Blueprint $table) {
                $table->text('catatan_asesor')->nullable();
            });
        }

        if (!Schema::hasColumn('asesmens', 'asesor_id')) {
            Schema::table('asesmens', function (Blueprint $table) {
                $table->foreignId('asesor_id')->nullable()->constrained('users')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('asesmens', 'asesor_id')) {
            Schema::table('asesmens', function (Blueprint $table) {
                $table->dropConstrainedForeignId('asesor_id');
            });
        }

        $columnsToDrop = [];

        if (Schema::hasColumn('asesmens', 'hasil_asesmen')) {
            $columnsToDrop[] = 'hasil_asesmen';
        }

        if (Schema::hasColumn('asesmens', 'catatan_asesor')) {
            $columnsToDrop[] = 'catatan_asesor';
        }

        if (!empty($columnsToDrop)) {
            Schema::table('asesmens', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }
    }
};
