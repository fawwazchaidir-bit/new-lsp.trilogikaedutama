<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuktiPersyaratan extends Model
{
    use HasFactory;

    /** Satu-satunya daftar jenis dokumen persyaratan dan labelnya. */
    public const JENIS = [
        'ijazah' => 'Copy Ijazah Terakhir',
        'sk_kerja' => 'Surat Rekomendasi/ Pengalaman Kerja',
        'ktp' => 'Copy KTP',
        'foto' => 'Pas Foto 3x4 Background Merah',
        'cv' => 'CV (Curriculum Vitae)',
    ];

    public const ATURAN_FILE = ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:1024'];

    public const KETERANGAN_FILE = 'File maksimal 1 MB, format PDF, JPG, atau PNG';

    protected $fillable = [
        'user_id',
        'type',
        'path',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
