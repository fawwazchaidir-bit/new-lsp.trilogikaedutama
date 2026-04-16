<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsesmenDetailKuk extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    
    public function asesmen()
    {
        return $this->belongsTo(Asesmen::class);
    }
    
    public function kriteriaUnjukKerja()
    {
        return $this->belongsTo(KriteriaUnjukKerja::class);
    }
}
