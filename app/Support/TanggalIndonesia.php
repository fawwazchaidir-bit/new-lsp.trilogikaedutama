<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Tanggal untuk dokumen PDF. Locale ditetapkan di sini karena locale aplikasi "en".
 * Tanggal kosong menjadi "-": dokumen tidak boleh memuat tanggal karangan.
 */
final class TanggalIndonesia
{
    /** Contoh: "13 Desember 2026". */
    public static function panjang(mixed $tanggal): string
    {
        return blank($tanggal) ? '-' : Carbon::parse($tanggal)->locale('id')->isoFormat('DD MMMM YYYY');
    }
}
