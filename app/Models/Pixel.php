<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pixel extends Model
{
    use HasFactory;

    // Hanya fokus pada pixel_id
    protected $fillable = ['pixel_id'];

    /**
     * Relasi dengan model FbAds (One-to-Many)
     */
    public function fbads()
    {
        return $this->hasMany(FbAds::class, 'pixel_id');
    }
}
