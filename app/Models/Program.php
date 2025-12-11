<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;


class Program extends Model
{
    use HasFactory, Sluggable;
    protected $fillable = ['title', 'content', 'image', 'slug', 'status', 'harga', 'link', 'rundown','harga_dp'];

    // Derived attributes from schedules
    protected $appends = ['earliest_schedule_start', 'latest_schedule_end'];

    public function pesanProgram()
    {
        return $this->hasMany(PesanProgram::class, 'id_program');
    }

    public function schedules()
    {
        return $this->hasMany(ProgramSchedule::class, 'program_id');
    }

    public function getEarliestScheduleStartAttribute()
    {
        $d = $this->schedules()->min('start_date');
        return $d ? $d : null;
    }

    public function getLatestScheduleEndAttribute()
    {
        $d = $this->schedules()->max('end_date');
        return $d ? $d : null;
    }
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
