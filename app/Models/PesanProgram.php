<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PesanProgram extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];
    protected $date = ['deleted_at'];

    public static function boot(){
        parent::boot();
        static::creating(function($model){
            $model->uuid=Str::uuid();
        });
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'id_program');
    }

    public function schedule()
    {
        return $this->belongsTo(ProgramSchedule::class, 'program_schedule_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'pesan_program_tag', 'pesan_program_id', 'tag_id');
    }

    /**
     * Delete the PesanProgram record and its associated tags.
     *
     * @return bool|null
     * @throws \Exception
     */
    public function deletePesanProgram()
    {
        try {
            // Menghapus relasi many-to-many dengan tabel 'tags'
            $this->tags()->detach();

            // Menghapus PesanProgram itu sendiri
            return $this->delete();
        } catch (\Exception $e) {
            // Tangani error jika diperlukan
            return false;
        }
    }
}
