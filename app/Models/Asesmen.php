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

    /** Asesmen ini milik pengguna itu sendiri (ia pesertanya). Staf tidak menilai asesmennya sendiri. */
    public function milik(User|int $user): bool
    {
        return (int) $this->user_id === (int) ($user instanceof User ? $user->id : $user);
    }

    /** Pendaftaran peserta untuk skema ini masih berstatus diterima. Syarat mengisi, menyetujui, dan me-review. */
    public function pendaftaranMasihDiterima(): bool
    {
        return DataSertifikasi::where(['user_id' => $this->user_id, 'schema_id' => $this->schema_id, 'status' => 'diterima'])->exists();
    }

    /**
     * Jawaban (KUK, K/BK, bukti) dan persetujuan sebagaimana tersimpan. Dipakai halaman isian untuk
     * mengenali halaman usang: bila berbeda saat menyimpan, ada yang berubah sejak halaman dibuka.
     * Memakai detailKuks yang sudah dimuat; muat ulang dulu bila baris baru saja dikunci.
     */
    public function sidikIsian(): string
    {
        $jawaban = $this->detailKuks
            ->sortBy('kriteria_unjuk_kerja_id')
            ->map(fn (AsesmenDetailKuk $detail) => [
                (int) $detail->kriteria_unjuk_kerja_id,
                (string) $detail->status_kompeten,
                (string) $detail->bukti_pendukung,
            ])
            ->values()
            ->all();
        $persetujuan = array_map(
            fn (string $kolom) => (string) $this->getRawOriginal($kolom),
            ['tgl_asesi_setuju', 'kertas_tanggal', 'kertas_dicatat_oleh', 'kertas_dicatat_at']
        );

        return hash('sha256', json_encode([$jawaban, $persetujuan]));
    }

    /** Sidik isian ditambah review asesor: halaman review usang bila salah satunya berubah. */
    public function sidikReview(): string
    {
        $review = array_map(
            fn (string $kolom) => (string) $this->getRawOriginal($kolom),
            ['hasil_asesmen', 'catatan_asesor', 'asesor_id', 'tgl_asesor_setuju']
        );

        return hash('sha256', $this->sidikIsian().json_encode($review));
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
