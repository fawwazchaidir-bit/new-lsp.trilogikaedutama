<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrIa03Pertanyaan extends Model
{
    use HasFactory;

    protected $table = 'fr_ia_03_pertanyaans';
    protected $guarded = ['id'];

    public function unitKompetensi()
    {
        return $this->belongsTo(UnitKompetensi::class, 'unit_kompetensi_id');
    }
}
