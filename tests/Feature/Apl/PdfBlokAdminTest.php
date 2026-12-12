<?php

use App\Models\Asesmen;
use App\Models\DataSertifikasi;
use App\Models\User;
use App\Models\UserData;
use App\Support\Signatures;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

/**
 * Paket 13: blok Admin opsional di PDF APL-01/APL-02, tanda tangan dari admin yang menyetujui,
 * dan tidak pernah menandatangani atas nama orang lain. Seluruh data rekaan (CONTOH).
 */
beforeEach(function () {
    Storage::fake('public');
    Storage::fake('private');
});

/** PNG berukuran tertentu, supaya tanda tangan tiap orang bisa dibedakan. */
function pngCONTOH(int $sisi): string
{
    $gambar = imagecreatetruecolor($sisi, $sisi);
    ob_start();
    imagepng($gambar);

    return ob_get_clean();
}

function dataUriPng(int $sisi): string
{
    return 'data:image/png;base64,'.base64_encode(pngCONTOH($sisi));
}

/** Admin atau asesor dengan nama profil dan (opsional) tanda tangan tersimpan. */
function petugas(string $peran, string $nama, ?int $sisiTtd = null): User
{
    $user = peserta($peran);
    UserData::create([
        'user_id' => $user->id,
        'nama' => $nama,
        'signature_path' => $sisiTtd ? Signatures::store(pngCONTOH($sisiTtd)) : null,
    ]);

    return $user;
}

function pendaftaranApl01(): DataSertifikasi
{
    $user = peserta();
    UserData::create(['user_id' => $user->id] + collect(formApl01())->except('signature')->all());

    return DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => skema()->id, 'tujuan' => 'x', 'status' => 'daftar']);
}

function setujui($test, User $admin, DataSertifikasi $pendaftaran, string $status = 'diterima')
{
    return $test->actingAs($admin)
        ->patchJson('/admin/update_status_sertifikasi', ['id' => $pendaftaran->id, 'status' => $status])
        ->assertOk();
}

/** Unduh PDF lalu kembalikan HTML yang dirender dari data yang dikirim controller. */
function htmlPdf($test, string $template, string $url): string
{
    $data = [];
    View::composer($template, function ($view) use (&$data) {
        $data = $view->getData();
    });

    $test->get($url)->assertOk();

    return view($template, $data)->render();
}

function apl01($test, User $pengunduh, DataSertifikasi $pendaftaran, string $query = ''): string
{
    $test->actingAs($pengunduh);

    return htmlPdf($test, 'dataSertifikasi.pdf', "/admin/downloadPdf/{$pendaftaran->id}{$query}");
}

function apl02($test, User $pengunduh, Asesmen $asesmen, string $query = ''): string
{
    $test->actingAs($pengunduh);

    return htmlPdf($test, 'asesmen.admin.pdf', "/admin/apl-02/{$asesmen->id}/pdf{$query}");
}

/** Asesmen yang sudah ditinjau. Pesertanya sengaja tanpa tanda tangan. */
function asesmenDitinjau(?User $asesor): Asesmen
{
    $pendaftaran = pendaftaranApl01();

    return Asesmen::create([
        'user_id' => $pendaftaran->user_id, 'schema_id' => $pendaftaran->schema_id,
        'asesor_id' => $asesor?->id, 'hasil_asesmen' => 'kompeten',
        'tgl_asesor_setuju' => $asesor ? '2026-03-05' : null,
    ]);
}

it('1. APL-01 memuat nama dan tanda tangan admin yang menyetujui, bukan yang mengunduh', function () {
    $adminA = petugas('admin', 'Admin Penyetuju CONTOH', 5);
    $adminB = petugas('admin', 'Admin Pengunduh CONTOH', 7);
    $pendaftaran = pendaftaranApl01();
    setujui($this, $adminA, $pendaftaran);

    $baru = $pendaftaran->fresh();
    expect($baru->diterima_oleh)->toBe($adminA->id)->and($baru->diterima_at)->not->toBeNull();
    // Tanggal dibuat berbeda dari hari ini, supaya tidak tertukar dengan tanggal pemohon.
    $pendaftaran->forceFill(['diterima_at' => '2026-02-03 10:00:00'])->save();

    $html = apl01($this, $adminB, $pendaftaran);

    expect($html)
        ->toContain('<b>Admin</b>', 'Admin Penyetuju CONTOH', dataUriPng(5))
        ->not->toContain('Admin Pengunduh CONTOH')
        ->not->toContain(dataUriPng(7));
    expect(substr_count($html, '03 February 2026'))->toBe(1)
        ->and(strpos($html, '03 February 2026'))->toBeGreaterThan(strpos($html, '<b>Admin</b>'));
});

it('2. blok_admin=0 menghilangkan blok Admin di APL-01, baris Catatan tetap ada', function () {
    $admin = petugas('admin', 'Admin Penyetuju CONTOH', 5);
    $pendaftaran = pendaftaranApl01();
    setujui($this, $admin, $pendaftaran);

    expect(apl01($this, $admin, $pendaftaran, '?blok_admin=0'))
        ->toContain('<b>Catatan :</b>', '<b>Pemohon / Kandidat</b>')
        ->not->toContain('<b>Admin</b>')
        ->not->toContain('Admin Penyetuju CONTOH')
        ->not->toContain(dataUriPng(5));
});

it('3. blok_admin=0 di APL-02 menghilangkan nama dan tanda tangan asesor, rekomendasi tetap', function () {
    $asesor = petugas('asesor', 'Asesor CONTOH', 9);
    $asesmen = asesmenDitinjau($asesor);

    expect(apl02($this, $asesor, $asesmen))->toContain('Asesor CONTOH', dataUriPng(9), 'Rekomendasi:', '05 March 2026');

    $tanpa = apl02($this, $asesor, $asesmen, '?blok_admin=0');
    expect($tanpa)
        ->toContain('Asesmen dapat dilanjutkan', '05 March 2026')
        ->not->toContain('Asesor CONTOH')
        ->not->toContain(dataUriPng(9))
        ->not->toContain('Nama Asesor/Admin')
        ->not->toContain('Tanda Tangan dan Tanggal');
    // Sel Rekomendasi sendiri yang melebar tiga kolom (judul tabel juga memakai colspan="3").
    expect(preg_match('/<td\s+colspan="3"\s*>\s*Rekomendasi:/', $tanpa))->toBe(1);
});

it('4. asesor tanpa tanda tangan tidak digantikan tanda tangan siapa pun', function () {
    $asesor = petugas('asesor', 'Asesor CONTOH');
    $html = apl02($this, $asesor, asesmenDitinjau($asesor));

    expect($html)->toContain('Asesor CONTOH')->not->toContain('<img')->not->toContain('ttd-ariska');
});

it('5. APL-02 tanpa asesor menulis "-" sebagai nama', function () {
    $html = apl02($this, petugas('admin', 'Admin CONTOH'), asesmenDitinjau(null));

    expect(preg_match('/Nama Asesor\/Admin:<br>\s*<span class="font-bold">\s*-\s*<\/span>/', $html))->toBe(1)
        ->and($html)->not->toContain('Ariska')->not->toContain('<img');
});

it('6. gambar dan nama tetap lama sudah tidak ada di aplikasi', function () {
    $temuan = [];
    // Nama berkas diperiksa di ketiga folder; isinya hanya pada berkas yang kita tulis sendiri
    // (pustaka JS/CSS di public dilewati supaya test tetap cepat).
    foreach (['resources' => null, 'app' => null, 'public' => ['php', 'html', 'txt', 'json']] as $folder => $jenisDibaca) {
        $berkas = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(base_path($folder), FilesystemIterator::SKIP_DOTS));
        foreach ($berkas as $f) {
            $nama = $f->getFilename();
            $dibaca = $f->isFile() && ! $f->isLink() && ($jenisDibaca === null || in_array($f->getExtension(), $jenisDibaca, true));
            if (str_contains($nama, 'ttd-ariska')
                || ($dibaca && preg_match('/ttd-ariska|Ariska Hanum/', file_get_contents($f->getPathname())))) {
                $temuan[] = $f->getPathname();
            }
        }
    }

    expect($temuan)->toBe([]);
});

it('7. tanda tangan yang belum disimpan atau filenya hilang menghasilkan kotak kosong', function (bool $fileHilang) {
    $admin = petugas('admin', 'Admin Penyetuju CONTOH', $fileHilang ? 5 : null);
    $asesor = petugas('asesor', 'Asesor CONTOH', $fileHilang ? 9 : null);
    $pendaftaran = pendaftaranApl01();
    setujui($this, $admin, $pendaftaran);
    $asesmen = asesmenDitinjau($asesor);
    if ($fileHilang) {
        Storage::disk('private')->delete(Storage::disk('private')->allFiles());
    }

    expect(apl01($this, $admin, $pendaftaran))
        ->toContain('Admin Penyetuju CONTOH')->not->toContain('data:image');
    expect(apl02($this, $admin, $asesmen))
        ->toContain('Asesor CONTOH')->not->toContain('<img');
})->with(['belum disimpan' => false, 'file hilang' => true]);

it('8. persetujuan lama tanpa penyetuju menampilkan "-" tanpa tanda tangan', function () {
    $admin = petugas('admin', 'Admin CONTOH', 5);
    $pendaftaran = pendaftaranApl01();
    DB::table('data_sertifikasis')->where('id', $pendaftaran->id)
        ->update(['status' => 'diterima', 'updated_at' => '2026-01-04 08:00:00']);

    $html = apl01($this, $admin, $pendaftaran);

    expect(preg_match('/<td>Nama<\/td>\s*<td style="font-size: 9pt;"><b>-<\/b><\/td>/', $html))->toBe(1)
        ->and($html)->toContain('04 January 2026')
        ->not->toContain('Admin CONTOH')
        ->not->toContain(dataUriPng(5));
});

it('mengabaikan sisa penyetuju pada pendaftaran yang tidak berstatus diterima', function () {
    $admin = petugas('admin', 'Admin Lama CONTOH', 5);
    $pendaftaran = pendaftaranApl01();
    // Bisa terjadi bila kode lama (sesudah rollback) mengubah status tanpa mengosongkan penyetuju.
    $pendaftaran->forceFill(['status' => 'daftar', 'diterima_oleh' => $admin->id, 'diterima_at' => now()])->save();

    expect(apl01($this, $admin, $pendaftaran))
        ->not->toContain('Admin Lama CONTOH')
        ->not->toContain(dataUriPng(5));
});

it('9. persetujuan dikosongkan saat status berubah atau peserta mengubah APL-01', function () {
    $pertama = petugas('admin', 'Admin Satu CONTOH');
    $kedua = petugas('admin', 'Admin Dua CONTOH');
    $pendaftaran = pendaftaranApl01();
    $peserta = $pendaftaran->user;
    $persetujuan = fn () => $pendaftaran->fresh()->only('diterima_oleh', 'diterima_at');
    $kosong = ['diterima_oleh' => null, 'diterima_at' => null];

    setujui($this, $pertama, $pendaftaran);
    // Disimpan "diterima" lagi oleh admin lain: penyetuju pertama dipertahankan.
    setujui($this, $kedua, $pendaftaran);
    expect($pendaftaran->fresh()->diterima_oleh)->toBe($pertama->id);

    setujui($this, $pertama, $pendaftaran, 'tidak diterima');
    expect($persetujuan())->toBe($kosong);

    setujui($this, $pertama, $pendaftaran);
    $this->actingAs($peserta)->patch('/form-app', formApl01(['provinsi' => '1']))->assertSessionHasNoErrors();
    expect($pendaftaran->fresh()->status)->toBe('daftar')->and($persetujuan())->toBe($kosong);

    // Jalur ajukan ulang dari halaman Daftar Sertifikasi.
    $pendaftaran->forceFill(['status' => 'tidak diterima', 'diterima_oleh' => $pertama->id, 'diterima_at' => now()])->save();
    $this->actingAs($peserta)->post('/daftar-sertifikasi', ['schema_id' => $pendaftaran->schema_id, 'tujuan' => 'Sertifikasi']);
    expect($pendaftaran->fresh()->status)->toBe('daftar')->and($persetujuan())->toBe($kosong);
});

it('10. blok_admin=0 tidak membuka unduhan bagi peran yang ditolak', function () {
    $asesmen = asesmenDitinjau(null);
    $pendaftaran = DataSertifikasi::sole();

    $this->actingAs(peserta())->get("/admin/downloadPdf/{$pendaftaran->id}?blok_admin=0")->assertForbidden();
    $this->get("/admin/apl-02/{$asesmen->id}/pdf?blok_admin=0")->assertForbidden();
    $this->actingAs(peserta('asesor'))->get("/admin/downloadPdf/{$pendaftaran->id}?blok_admin=0")->assertForbidden();
});

it('halaman admin menyediakan unduhan dengan dan tanpa blok admin', function () {
    $admin = petugas('admin', 'Admin CONTOH', 5);
    $asesmen = asesmenDitinjau(null);
    $pendaftaran = DataSertifikasi::sole();
    $this->actingAs($admin);

    $halaman = $this->get('/admin/data-sertifikasi')->assertOk()
        ->assertSee('href="'.route('sertifikasi.pdf', $pendaftaran->id).'"', false)
        ->assertSee('href="'.route('sertifikasi.pdf', [$pendaftaran->id, 'blok_admin' => 0]).'"', false)
        ->assertDontSee('Anda belum menyimpan tanda tangan');
    // Belum diterima: tombol unduh APL-01 nonaktif.
    expect(preg_match('/title="Unduh PDF APL-01"\s+disabled/', $halaman->getContent()))->toBe(1);

    setujui($this, $admin, $pendaftaran);
    $diterima = $this->get('/admin/data-sertifikasi')->assertOk()->getContent();
    expect(preg_match('/title="Unduh PDF APL-01"\s*>/', $diterima))->toBe(1);

    $this->get('/admin/apl-02')->assertOk()
        ->assertSee('href="'.route('admin.apl02.pdf', $asesmen).'"', false)
        ->assertSee('href="'.route('admin.apl02.pdf', [$asesmen, 'blok_admin' => 0]).'"', false);
});

it('mengingatkan admin yang belum menyimpan tanda tangan', function (bool $fileHilang) {
    $admin = petugas('admin', 'Admin CONTOH', $fileHilang ? 5 : null);
    if ($fileHilang) {
        Storage::disk('private')->delete(Storage::disk('private')->allFiles());
    }

    $this->actingAs($admin)->get('/admin/data-sertifikasi')->assertOk()
        ->assertSee('Anda belum menyimpan tanda tangan')
        ->assertSee(route('admin.profile.edit'), false);
})->with(['belum disimpan' => false, 'file hilang' => true]);
