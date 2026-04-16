<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrIa03Asesmen extends Model
{
    use HasFactory;

    protected $table = 'fr_ia_03_asesmens';
    protected $guarded = ['id'];

    public function asesmen()
    {
        return $this->belongsTo(Asesmen::class, 'asesmen_id');
    }

    public function jawabans()
    {
        return $this->hasMany(FrIa03Jawaban::class, 'fr_ia_03_asesmen_id');
    }
}
