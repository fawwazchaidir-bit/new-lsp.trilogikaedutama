<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitKompetensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'judul',
        'jenis_standar',
        'schema_id',
    ];

    public function schema()
    {
        return $this->belongsTo(Schema::class);
    }

    public function elemenKompetensis()
    {
        return $this->hasMany(ElemenKompetensi::class);
    }

    public function frIa03Pertanyaans()
    {
        return $this->hasMany(FrIa03Pertanyaan::class, 'unit_kompetensi_id');
    }
}
