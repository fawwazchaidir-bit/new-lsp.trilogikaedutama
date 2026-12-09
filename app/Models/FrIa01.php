<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrIa01 extends Model
{
    use HasFactory;

    protected $table = 'fr_ia_01s';
    
    protected $guarded = ['id'];

    public function asesmen()
    {
        return $this->belongsTo(Asesmen::class);
    }

    public function asesor()
    {
        return $this->belongsTo(User::class, 'asesor_id');
    }

    public function details()
    {
        return $this->hasMany(FrIa01Detail::class, 'fr_ia_01_id');
    }
}
