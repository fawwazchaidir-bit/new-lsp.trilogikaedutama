<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asesmen extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_asesi_setuju' => 'datetime',
        'tgl_asesor_setuju' => 'datetime',
    ];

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

    public function asesor()
    {
        return $this->belongsTo(User::class, 'asesor_id');
    }
}
