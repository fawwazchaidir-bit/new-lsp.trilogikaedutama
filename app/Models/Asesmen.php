<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asesmen extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schema()
    {
        return $this->belongsTo(Schema::class);
    }

    public function detailKuks()
    {
        return $this->hasMany(AsesmenDetailKuk::class);
    }
}
