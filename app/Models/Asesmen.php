<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asesmen extends Model
{
    use HasFactory;

    /** Dipakai setiap kali persetujuan di kertas tidak lagi berlaku. */
    public const TANPA_KERTAS = ['kertas_tanggal' => null, 'kertas_dicatat_oleh' => null, 'kertas_dicatat_at' => null];

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_asesi_setuju' => 'datetime',
        'tgl_asesor_setuju' => 'datetime',
        'kertas_tanggal' => 'date',
        'kertas_dicatat_at' => 'datetime',
    ];

    /** Satu asesmen per peserta per skema, dengan nilai bawaan yang sama dari mana pun dibuka. */
    public static function untukPendaftaran(int $userId, int $schemaId): self
    {
        return static::firstOrCreate(
            ['user_id' => $userId, 'schema_id' => $schemaId],
            ['status' => 'pra-asesmen']
        );
    }

    /**
     * Asesi sudah menyetujui: ia mengirim sendiri (tgl_asesi_setuju, hanya diisi oleh peserta), atau
     * staf menyatakan ia menandatangani berkas fisik. Aturan yang sama dipakai kedua scope di bawah.
     */
    public function sudahDisetujuiAsesi(): bool
    {
        return $this->tgl_asesi_setuju !== null || $this->kertas_tanggal !== null;
    }

    public function scopeDisetujuiAsesi(Builder $query): Builder
    {
        // Dikelompokkan supaya "atau" tidak melonggarkan filter lain.
        return $query->where(fn (Builder $q) => $q->whereNotNull('tgl_asesi_setuju')->orWhereNotNull('kertas_tanggal'));
    }

    public function scopeBelumDisetujuiAsesi(Builder $query): Builder
    {
        return $query->whereNull('tgl_asesi_setuju')->whereNull('kertas_tanggal');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schema()
    {
        return $this->belongsTo(Schema::class);
    }

    public function detailKuks()
    {
        return $this->hasMany(AsesmenDetailKuk::class);
    }

    public function asesor()
    {
        return $this->belongsTo(User::class, 'asesor_id');
    }

    /** Staf yang menyatakan persetujuan di kertas. */
    public function pencatatKertas()
    {
        return $this->belongsTo(User::class, 'kertas_dicatat_oleh');
    }
}
