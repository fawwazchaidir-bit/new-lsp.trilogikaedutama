<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

class BuktiPersyaratan extends Model
{
    use HasFactory;

    /** Satu-satunya daftar jenis dokumen persyaratan dan labelnya. */
    public const JENIS = [
        'ijazah' => 'Copy Ijazah Terakhir',
        'sk_kerja' => 'Surat Rekomendasi/ Pengalaman Kerja',
        'ktp' => 'Copy KTP',
        'foto' => 'Pas Foto 3x4 Background Merah',
        'cv' => 'CV (Curriculum Vitae)',
    ];

    /**
     * Batas ukuran satu berkas. Satu-satunya tempat batas ini ditulis. Bila dinaikkan, naikkan juga
     * upload_max_filesize dan post_max_size di server (docs/DEPLOY.md).
     */
    public const MAKS_KB = 2048;

    public const MAKS_LABEL = (self::MAKS_KB / 1024).' MB';

    public const ATURAN_FILE = ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:'.self::MAKS_KB];

    public const KETERANGAN_FILE = 'File maksimal '.self::MAKS_LABEL.', format PDF, JPG, atau PNG';

    protected $fillable = [
        'user_id',
        'type',
        'path',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Baris yang berlaku untuk tiap jenis (yang terbaru), dikunci per jenis. */
    public static function terbaruUntuk(int $userId): Collection
    {
        return static::where('user_id', $userId)->orderBy('id')->get()->keyBy('type');
    }

    /** Baris lama dengan "path" kosong dianggap belum diunggah. */
    public function adaBerkas(): bool
    {
        return ! empty($this->path);
    }

    /** @return array<string, string> jenis => label yang belum ada berkasnya */
    public static function kurangUntuk(int $userId): array
    {
        $datas = static::terbaruUntuk($userId);

        return array_filter(
            self::JENIS,
            fn (string $jenis) => ! $datas->get($jenis)?->adaBerkas(),
            ARRAY_FILTER_USE_KEY
        );
    }

    /**
     * Pesan validasi satu berkas, dalam bahasa Indonesia dan menyebut nama dokumennya.
     *
     * @return array<string, string>
     */
    public static function pesanBerkas(string $atribut, string $jenis, mixed $berkas): array
    {
        $belum = self::JENIS[$jenis].' belum tersimpan: ';
        $unggahan = $berkas instanceof UploadedFile ? $berkas : null;
        // Ukuran hanya bisa dibaca bila berkasnya benar-benar sampai.
        $byte = $unggahan?->isValid() ? $unggahan->getSize() : 0;
        $ditolakServer = in_array($unggahan?->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true);
        $gangguan = self::pesanGangguan($jenis);

        return [
            "{$atribut}.required" => $belum.'pilih berkas terlebih dahulu.',
            "{$atribut}.file" => $gangguan,
            "{$atribut}.mimes" => $belum.'gunakan PDF, JPG, atau PNG.',
            "{$atribut}.max" => $belum.'ukuran berkas '.self::ukuran($byte).', maksimal '.self::MAKS_LABEL.'.',
            "{$atribut}.uploaded" => $ditolakServer
                ? $belum.'ukuran berkas terlalu besar, maksimal '.self::MAKS_LABEL.'.'
                : $gangguan,
        ];
    }

    public static function pesanGangguan(string $jenis): string
    {
        return self::JENIS[$jenis].' belum tersimpan karena gangguan. Coba lagi.';
    }

    /** Dibulatkan ke atas, supaya berkas yang ditolak tidak tampak pas di batas. */
    private static function ukuran(int $byte): string
    {
        return number_format(ceil($byte / 1048576 * 10) / 10, 1, ',', '.').' MB';
    }
}
