<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FbAds extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi
    protected $fillable = ['title', 'price', 'image', 'link', 'pixel_id'];

    /**
     * Relasi dengan model Pixel (Many-to-One)
     */
    public function pixel()
    {
        return $this->belongsTo(Pixel::class, 'pixel_id', 'pixel_id');
    }

    /**
     * Relasi dengan model FbMessage (One-to-Many)
     */
    public function fbmessages()
    {
        return $this->hasMany(FbMessage::class, 'fbads_id');
    }
}
