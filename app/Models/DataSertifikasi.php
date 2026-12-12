<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataSertifikasi extends Model
{
    use HasFactory;

    public const STATUSES = ['daftar', 'diterima', 'tidak diterima'];

    /** Dipakai setiap kali pendaftaran tidak lagi berstatus diterima. */
    public const TANPA_PERSETUJUAN = ['diterima_oleh' => null, 'diterima_at' => null];

    protected $guarded = ['id'];

    protected $casts = ['kirim_at' => 'datetime', 'diterima_at' => 'datetime'];

    /** Admin yang menyetujui pendaftaran; kosong untuk persetujuan sebelum dicatat. */
    public function penyetuju()
    {
        return $this->belongsTo(User::class, 'diterima_oleh');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schema()
    {
        return $this->belongsTo(Schema::class);
    }
    
}
