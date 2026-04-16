<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElemenKompetensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_kompetensi_id',
        'judul',
    ];

    public function unitKompetensi()
    {
        return $this->belongsTo(UnitKompetensi::class);
    }

    public function kriteriaUnjukKerjas()
    {
        return $this->hasMany(KriteriaUnjukKerja::class);
    }
}
