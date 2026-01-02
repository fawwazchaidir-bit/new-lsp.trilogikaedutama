<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schema extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis',
        'nomor',
        'judul',
        'deskripsi',
        'status',
        'gelar_non_akademik',
        'use_jpl',
        'predikat',
        'predikat_en',
    ];

    // Backwards compatibility: some code expects `tujuan` field
    public function getTujuanAttribute()
    {
        return $this->attributes['deskripsi'] ?? null;
    }

    public function setTujuanAttribute($value)
    {
        $this->attributes['deskripsi'] = $value;
    }

    public function unitKompetensis()
    {
        return $this->hasMany(UnitKompetensi::class);
    }

    public function users(){
        return $this->belongsToMany(User::class,'data_sertifikasi');
    }

    public function units()
    {
        return $this->hasMany(Unit::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function programs()
    {
        return $this->hasMany(Program::class);
    }

}
