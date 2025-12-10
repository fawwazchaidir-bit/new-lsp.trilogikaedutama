<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;


class Program extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
        'title',
        'content',
        'image',
        'slug',
        'status',
        'start_date',
        'end_date',
        'harga',
        'harga_dp',
        'harga_diskon',
        'link',
        'rundown',
        'category',
        'kurikulum',
        'setifikasi',
        'quota',
        'registration_start',
        'registration_end',
        'event_start',
        'event_end',
    ];

    public function pesanProgram()
    {
        return $this->hasMany(PesanProgram::class, 'id_program');
    }

    public function schedules()
    {
        return $this->hasMany(ProgramSchedule::class);
    }

    public function activeSchedules()
    {
        return $this->schedules()->where('status', 'open');
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }
}
