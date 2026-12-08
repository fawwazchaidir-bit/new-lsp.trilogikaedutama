<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Admin dan asesor menyimpan tanda tangan di user_data tanpa mengisi data diri APL-01.
 * Kewajiban isian peserta tetap ditegakkan oleh validasi formulir.
 */
return new class extends Migration
{
    private const KOLOM_TEKS = [
        'nama', 'pendidikan', 'tempat_lahir', 'alamat', 'kalurahan', 'kecamatan', 'kabupaten',
        'provinsi', 'warga_negara', 'telepon', 'kode_pos', 'nik', 'nama_sekolah',
    ];

    public function up(): void
    {
        // MySQL mengubah kolom secara native. SQLite (test) memakai doctrine/dbal dari require-dev.
        Schema::useNativeSchemaOperationsIfPossible();

        Schema::table('user_data', function (Blueprint $table) {
            foreach (self::KOLOM_TEKS as $kolom) {
                $table->string($kolom)->nullable()->change();
            }
            $table->date('tanggal_lahir')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Tidak dikembalikan: baris tanpa data diri akan membuat kolom wajib gagal dipasang lagi.
    }
};
