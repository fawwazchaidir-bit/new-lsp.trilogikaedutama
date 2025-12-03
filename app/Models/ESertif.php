<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ESertif extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'program_id',
        'schema_id',
        'no_sertifikat',
        'tanggal_terbit',
        'uuid',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function schema()
    {
        return $this->belongsTo(Schema::class);
    }
}
