<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KriteriaUnjukKerja extends Model
{
    use HasFactory;

    protected $fillable = [
        'elemen_kompetensi_id',
        'pernyataan',
    ];

    public function elemenKompetensi()
    {
        return $this->belongsTo(ElemenKompetensi::class);
    }
}
