<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrIa03Jawaban extends Model
{
    use HasFactory;

    protected $table = 'fr_ia_03_jawabans';
    protected $guarded = ['id'];

    public function pertanyaan()
    {
        return $this->belongsTo(FrIa03Pertanyaan::class, 'pertanyaan_id');
    }
}
