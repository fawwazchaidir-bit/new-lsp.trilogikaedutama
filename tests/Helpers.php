<?php

// Fungsi bantu yang dipakai lebih dari satu file test (dimuat otomatis oleh Pest).
// Seluruh data di sini rekaan (CONTOH).

use App\Models\Program;
use App\Models\Schema;
use App\Models\User;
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
