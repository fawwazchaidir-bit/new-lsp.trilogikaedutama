<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrIa01Detail extends Model
{
    use HasFactory;

    protected $table = 'fr_ia_01_details';
    
    protected $guarded = ['id'];

    public function frIa01()
    {
        return $this->belongsTo(FrIa01::class, 'fr_ia_01_id');
    }

    public function unitKompetensi()
    {
        return $this->belongsTo(UnitKompetensi::class, 'unit_kompetensi_id');
    }

    public function elemenKompetensi()
    {
        return $this->belongsTo(ElemenKompetensi::class, 'elemen_kompetensi_id');
    }

    public function kriteriaUnjukKerja()
    {
        return $this->belongsTo(KriteriaUnjukKerja::class, 'kriteria_unjuk_kerja_id');
    }
}
