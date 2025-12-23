<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'value',
        'is_percentage',
        'is_active',
        'used_count',
        'created_by',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'is_percentage' => 'boolean',
        'is_active' => 'boolean',
        'used_count' => 'integer',
    ];

    /**
     * Relasi ke user yang membuat kode
     */
    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    /**
     * Relasi ke pendaftaran yang menggunakan kode ini
     */
    public function pesanPrograms()
    {
        return $this->hasMany(\App\Models\PesanProgram::class, 'referral_code_id');
    }

    /**
     * Hitung nilai diskon/cashback berdasarkan harga
     */
    public function calculateDiscount($price)
    {
        if ($this->is_percentage) {
            return round($price * ($this->value / 100), 2);
        }
        return min($this->value, $price); // Tidak boleh lebih dari harga
    }

    /**
     * Increment used_count
     */
    public function incrementUsage()
    {
        $this->increment('used_count');
    }

    /**
     * Check if code is valid for use
     */
    public function isValid()
    {
        return $this->is_active;
    }
}
