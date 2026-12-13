<?php

use App\Models\Asesmen;
use App\Models\BuktiPersyaratan;
use App\Models\DataSertifikasi;
use App\Models\UserData;
use App\Support\TanggalIndonesia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Paket 14 (C dan D): kotak "Tidak Ada" di PDF APL-01 dan tanggal berbahasa Indonesia.
 * Nomor test mengikuti instruksi. Seluruh data rekaan (CONTOH).
 */
beforeEach(function () {
    Storage::fake('public');
    Storage::fake('private');
});

const BULAN_INGGRIS = '/\b(January|February|March|May|June|July|August|October|December)\b/';

function pendaftaranPdf(): DataSertifikasi
{
    $user = peserta();
    UserData::create(['user_id' => $user->id] + collect(formApl01())->except('signature')->all());

    return DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => skema()->id, 'tujuan' => 'x', 'status' => 'diterima']);
}

/** @return array<string, array<int, bool>> label bukti => [memenuhi, tidak memenuhi, tidak ada] tercentang */
function kotakBukti(string $html): array
{
    $dom = new DOMDocument;
    @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);
    $hasil = [];
    foreach ($dom->getElementsByTagName('tr') as $baris) {
        $sel = $baris->getElementsByTagName('td');
        if ($sel->length !== 5 || ! in_array(trim($sel->item(1)->textContent), BuktiPersyaratan::JENIS, true)) {
            continue;
        }
        $hasil[trim($sel->item(1)->textContent)] = array_map(
            fn (int $i) => $sel->item($i)->getElementsByTagName('input')->item(0)?->hasAttribute('checked') ?? false,
            [2, 3, 4]
        );
    }

    return $hasil;
}

function buktiUntuk(DataSertifikasi $pendaftaran, string $type, ?string $path, string $status): void
{
    BuktiPersyaratan::create(['user_id' => $pendaftaran->user_id, 'type' => $type, 'path' => $path, 'status' => $status]);
}

it('14. dokumen tanpa baris mencentang "Tidak Ada" tanpa karakter centang', function () {
    $pendaftaran = pendaftaranPdf();

    $html = apl01($this, peserta('admin'), $pendaftaran);

    expect($html)->not->toContain('✓');
    expect(kotakBukti($html))->toHaveCount(count(BuktiPersyaratan::JENIS))
        ->each->toBe([false, false, true]);
});

it('15. baris tanpa file dianggap "Tidak Ada" kecuali admin sudah memutuskan', function (string $status, array $kotak) {
    $pendaftaran = pendaftaranPdf();
    $type = array_key_first(BuktiPersyaratan::JENIS);
    buktiUntuk($pendaftaran, $type, null, $status);

    expect(kotakBukti(apl01($this, peserta('admin'), $pendaftaran))[BuktiPersyaratan::JENIS[$type]])->toBe($kotak);
})->with([
    'belum diputuskan' => ['pending', [false, false, true]],
    'memenuhi' => ['memenuhi_syarat', [true, false, false]],
    'tidak memenuhi' => ['tidak_memenuhi_syarat', [false, true, false]],
]);

it('16. dokumen berfile tidak pernah ditandai "Tidak Ada"', function (string $status, array $kotak) {
    $pendaftaran = pendaftaranPdf();
    $type = array_key_first(BuktiPersyaratan::JENIS);
    buktiUntuk($pendaftaran, $type, 'bukti_persyaratan/contoh.pdf', $status);

    expect(kotakBukti(apl01($this, peserta('admin'), $pendaftaran))[BuktiPersyaratan::JENIS[$type]])->toBe($kotak);
})->with([
    'belum diperiksa' => ['pending', [false, false, false]],
    'memenuhi' => ['memenuhi_syarat', [true, false, false]],
    'tidak memenuhi' => ['tidak_memenuhi_syarat', [false, true, false]],
]);

it('17. semua tanggal PDF berbahasa Indonesia, dengan dan tanpa blok admin', function (string $tanggal, string $bulan) {
    $pendaftaran = pendaftaranPdf();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    DB::table('user_data')->where('user_id', $pendaftaran->user_id)
        ->update(['created_at' => "{$tanggal} 08:00:00", 'tanggal_lahir' => $tanggal]);
    $pendaftaran->forceFill(['diterima_at' => "{$tanggal} 09:00:00"])->save();
    $asesmen = Asesmen::create([
        'user_id' => $pendaftaran->user_id, 'schema_id' => $pendaftaran->schema_id, 'asesor_id' => $asesor->id,
        'tgl_asesi_setuju' => "{$tanggal} 10:00:00", 'tgl_asesor_setuju' => "{$tanggal} 11:00:00",
    ]);
    $tulisan = substr($tanggal, 8, 2)." {$bulan} 2026";
    $admin = peserta('admin');

    foreach (['' => [3, 2], '?blok_admin=0' => [2, 2]] as $query => [$diApl01, $diApl02]) {
        $satu = apl01($this, $admin, $pendaftaran, $query);
        $dua = apl02($this, $admin, $asesmen, $query);
        // APL-01: tanggal lahir, pemohon, dan admin. APL-02: asesi dan asesor.
        expect(substr_count($satu, $tulisan))->toBe($diApl01)
            ->and(substr_count($dua, $tulisan))->toBe($diApl02)
            ->and(preg_match(BULAN_INGGRIS, $satu.$dua))->toBe(0);
    }
})->with([
    'Desember' => ['2026-12-05', 'Desember'],
    'Maret' => ['2026-03-07', 'Maret'],
    'Januari' => ['2026-01-15', 'Januari'],
]);

it('18. tanggal yang kosong tampil "-", bukan tanggal hari ini', function () {
    $this->travelTo('2026-03-07 09:00:00');
    $pendaftaran = pendaftaranPdf();
    DB::table('user_data')->where('user_id', $pendaftaran->user_id)->update(['created_at' => null, 'tanggal_lahir' => null]);
    DB::table('data_sertifikasis')->where('id', $pendaftaran->id)->update(['updated_at' => null, 'diterima_at' => null]);
    $asesmen = Asesmen::create(['user_id' => $pendaftaran->user_id, 'schema_id' => $pendaftaran->schema_id]);
    $admin = peserta('admin');

    $satu = apl01($this, $admin, $pendaftaran);
    $dua = apl02($this, $admin, $asesmen);

    foreach ([$satu, $dua] as $html) {
        expect($html)->not->toContain('07 Maret 2026')->not->toContain('07 March 2026');
    }
    // Tanggal lahir, tanggal pemohon, dan tanggal admin di APL-01.
    expect(preg_match('/<a style="font-size: 10px;"\s*>-<\/a>/', $satu))->toBe(1)
        ->and(substr_count($satu, '>-</a>'))->toBe(2)
        ->and($satu)->toContain('Kota CONTOH / -');
    expect(TanggalIndonesia::panjang(null))->toBe('-')->and(TanggalIndonesia::panjang(''))->toBe('-');
});
