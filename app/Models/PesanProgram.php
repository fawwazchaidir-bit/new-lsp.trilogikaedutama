<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesanProgram extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function program()
    {
        return $this->belongsTo(Program::class, 'id');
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
