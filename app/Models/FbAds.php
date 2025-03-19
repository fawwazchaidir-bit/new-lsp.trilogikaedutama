<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FbAds extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi
    protected $fillable = ['title','program_id', 'price', 'image', 'link', 'pixels'];
    /**
     * Relasi dengan model FbMessage (One-to-Many)
     */
    public function fbmessages()
    {
        return $this->hasMany(FbMessage::class, 'fbads_id');
    }

    public function program()
    {
        // Setiap FbAd terkait dengan satu Program
        return $this->belongsTo(Program::class, 'program_id');
    }
}
