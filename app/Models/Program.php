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
        'harga',
        'harga_dp',
        'harga_diskon',
        'link',
        'rundown',
            'category_id',
        'kurikulum',
        'setifikasi',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

        public function category()
        {
            return $this->belongsTo(\App\Models\Category::class, 'category_id');
        }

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

    // Fallback attributes to keep legacy views working after schedule fields moved
    public function getStartDateAttribute($value)
    {
        return $value ?? optional($this->schedules->first())->event_start;
    }

    public function getEndDateAttribute($value)
    {
        return $value ?? optional($this->schedules->first())->event_end;
    }
}
