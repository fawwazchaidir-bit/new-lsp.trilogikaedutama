<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'nik',
        'email',
        'telepon',
        'tanggal_lahir',
        'tempat_lahir',
        'jenis_kelamin',
        'warga_negara',
        'pendidikan',
        'alamat',
        'kode_pos',
        'nama_sekolah',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
