<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataSertifikasi extends Model
{
    use HasFactory;

    public const STATUSES = ['daftar', 'diterima', 'tidak diterima'];

    protected $guarded = ['id'];

    protected $casts = ['kirim_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schema()
    {
        return $this->belongsTo(Schema::class);
    }
    
}
