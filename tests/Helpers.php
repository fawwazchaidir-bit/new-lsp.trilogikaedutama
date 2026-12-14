<?php

// Fungsi bantu yang dipakai lebih dari satu file test (dimuat otomatis oleh Pest).
// Seluruh data di sini rekaan (CONTOH).

use App\Models\Asesmen;
use App\Models\DataSertifikasi;
use App\Models\KriteriaUnjukKerja;
use App\Models\Program;
use App\Models\Schema;
use App\Models\User;
use App\Models\UserData;
use App\Support\Signatures;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\View;
use Spatie\Permission\Models\Role;

function peserta(string $peran = 'guest'): User
{
    Role::findOrCreate($peran);
    $user = User::factory()->create();
    $user->assignRole($peran);

    return $user;
}

function skema(string $judul = 'Skema CONTOH'): Schema
{
    return Schema::create(['jenis' => 'CONTOH', 'nomor' => 'C-01', 'judul' => $judul, 'status' => 'active']);
}

/** Data URL berisi PNG 2x2 sungguhan. */
function tandaTanganContoh(string $mime = 'image/png'): string
{
    $gambar = imagecreatetruecolor(2, 2);
    ob_start();
    imagepng($gambar);

    return "data:{$mime};base64,".base64_encode(ob_get_clean());
}

function formApl01(array $ubah = []): array
{
    return array_merge([
        'nama' => 'Peserta CONTOH', 'alamat' => 'Alamat CONTOH', 'telepon' => '080000000000',
        'nik' => '0000000000000000', 'provinsi' => '1', 'kabupaten' => '1', 'kecamatan' => '1',
        'kalurahan' => '1', 'kode_pos' => '00000', 'pendidikan' => 'S1', 'nama_sekolah' => 'CONTOH',
        'jenis_kelamin' => 'P', 'tempat_lahir' => 'Kota CONTOH', 'tanggal_lahir' => '2000-01-01',
        'warga_negara' => 'Indonesia',
        'signature' => tandaTanganContoh(),
    ], $ubah);
}

function programBayar(array $atribut = []): Program
{
    return Program::create(array_merge([
        'title' => 'Program CONTOH '.uniqid(),
        'content' => 'Isi',
        'status' => 'active',
        'harga' => 1500000,
        'harga_dp' => 500000,
    ], $atribut));
}

function formulirDaftar(Program $program, array $ubah = []): array
{
    return array_merge([
        'nama' => 'Peserta CONTOH',
        'email' => 'contoh@example.com',
        'no_hp' => '080000000000',
        'tempat_lahir' => 'Kota CONTOH',
        'tgl_lahir' => '2000-01-01',
        'jenis_kelamin' => 'Perempuan',
        'profesi' => 'CONTOH',
        'instansi' => 'CONTOH',
        'alamat_ktp' => 'Alamat CONTOH',
        'alamat_domisili' => 'Alamat CONTOH',
        'pendidikan' => 'S1',
        'nama_sekolah' => 'CONTOH',
        'id_program' => $program->id,
        'harga' => 'FULL',
    ], $ubah);
}

// APL-02

/** Skema dengan satu unit, satu elemen, dua KUK. */
function skemaBerKuk(string $judul = 'Skema CONTOH'): Schema
{
    $skema = skema($judul);
    $elemen = $skema->unitKompetensis()
        ->create(['kode' => 'U-1', 'judul' => 'Unit CONTOH', 'jenis_standar' => 'SKKNI'])
        ->elemenKompetensis()
        ->create(['judul' => 'Elemen CONTOH']);
    $elemen->kriteriaUnjukKerjas()->create(['pernyataan' => 'KUK satu']);
    $elemen->kriteriaUnjukKerjas()->create(['pernyataan' => 'KUK dua']);

    return $skema;
}

/** @return array<int, int> */
function kukDari(Schema $skema): array
{
    return KriteriaUnjukKerja::whereHas('elemenKompetensi.unitKompetensi', fn ($q) => $q->where('schema_id', $skema->id))
        ->pluck('id')
        ->all();
}

function asesmenUntuk(User $user, Schema $skema, string $status = 'diterima'): Asesmen
{
    DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => $skema->id, 'tujuan' => 'Sertifikasi', 'status' => $status]);

    return Asesmen::create(['user_id' => $user->id, 'schema_id' => $skema->id]);
}

// Tanda tangan dan PDF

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

function isianManual(array $ubah = []): array
{
    Role::findOrCreate('guest');

    return array_merge([
        'name' => 'Akun CONTOH',
        'email' => 'manual@example.com',
        'password' => 'sandi-contoh-1',
        'nama' => 'Peserta CONTOH',
        'alamat' => 'Alamat CONTOH',
        'telepon' => '080000000000',
        'nik' => '0000000000000001',
        'provinsi' => '11',
        'kabupaten' => '1101',
        'kecamatan' => '1101010',
        'kalurahan' => '1101010001',
        'kode_pos' => '00000',
        'pendidikan' => 'S1',
        'nama_sekolah' => 'CONTOH',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Kota CONTOH',
        'tanggal_lahir' => '2000-01-01',
        'warga_negara' => 'WNI',
        'schema_id' => skema()->id,
        'tujuan' => 'Sertifikasi',
        'ktp' => UploadedFile::fake()->create('ktp.pdf', 10, 'application/pdf'),
    ], $ubah);
}
