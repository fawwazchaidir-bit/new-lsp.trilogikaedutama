<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramSchedule extends Model
{
    use HasFactory;
    protected $table = 'program_schedules';

    protected $fillable = [
        'program_id',
        'batch',
        'registration_start',
        'registration_end',
        'start_date',
        'end_date',
        'quota',
    ];

    protected $casts = [
        'registration_start' => 'date',
        'registration_end' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }
}
