<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrIa01 extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function user() // Usually Asesi is represented by User in this codebase
    {
        return $this->belongsTo(User::class);
    }

    public function asesor()
    {
        return $this->belongsTo(User::class, 'asesor_id');
    }

    public function details()
    {
        return $this->hasMany(FrIa01Detail::class);
    }
}
