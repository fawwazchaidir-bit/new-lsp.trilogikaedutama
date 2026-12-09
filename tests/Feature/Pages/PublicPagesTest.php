<?php

use App\Models\Article;
use App\Models\PesanProgram;
use App\Models\Portofolio;
use App\Models\Program;
use App\Models\User;
use Spatie\Permission\Models\Role;

// Seluruh data di file ini rekaan (CONTOH).
function programContoh(): Program
{
    return Program::create([
        'title' => 'Program CONTOH',
        'content' => '<p>Isi CONTOH</p>',
        'image' => 'contoh.jpg',
        'status' => 'active',
        'harga' => 1500000,
        'harga_dp' => 500000,
        'link' => 'program-contoh',
    ]);
}

function pesananContoh(Program $program): PesanProgram
{
    return PesanProgram::create([
        'id_program' => $program->id,
        'nama' => 'Peserta CONTOH',
        'email' => 'contoh@example.com',
        'no_hp' => '080000000000',
        'tempat_lahir' => 'Kota CONTOH',
        'tgl_lahir' => '2000-01-01',
        'jenis_kelamin' => 'Perempuan',
        'alamat_ktp' => 'Alamat CONTOH',
        'alamat_domisili' => 'Alamat CONTOH',
        'pendidikan' => 'S1',
        'harga' => 500000,
        'status' => 'process_dp',
        'snap_token' => 'token-contoh',
    ]);
}

it('menampilkan formulir daftar program', function () {
    programContoh();

    $this->get('/daftar/program-contoh')->assertOk()->assertSee('Program CONTOH');
});

it('menampilkan halaman bayar', function () {
    $pesanan = pesananContoh(programContoh());

    $this->get("/pay-program/{$pesanan->uuid}")->assertOk();
});

it('menampilkan galeri', function () {
    Portofolio::create(['title' => 'Galeri CONTOH', 'content' => 'Isi', 'image' => 'contoh.jpg']);

    $this->get('/gallery')->assertOk();
});

it('menampilkan halaman program', function () {
    $program = programContoh();

    $this->get("/program/{$program->slug}")->assertOk()->assertSee('Program CONTOH');
});

it('menampilkan metode pembayaran', function () {
    $this->get('/payment-method')->assertOk();
});

it('menampilkan halaman artikel', function () {
    $article = Article::create(['title' => 'Artikel CONTOH', 'content' => 'Isi', 'image' => 'contoh.jpg']);

    $this->get("/article/{$article->slug}")->assertOk()->assertSee('Artikel CONTOH');
});

it('mengalihkan alamat lama ke alamat baru', function () {
    $this->get('/apl')->assertRedirect('/apl-01');
    $this->get('/from-app')->assertRedirect('/form-app');
});

it('tidak lagi menyediakan rute uji', function () {
    $this->actingAs(User::factory()->create())->get('/test/form')->assertNotFound();
});

it('membuka daftar unit kompetensi di bawah skema tanpa menutup rute unit', function () {
    Role::findOrCreate('admin');
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    expect(route('unit-kompetensi.index', 5, false))->toBe('/admin/schema/5/unit-kompetensi')
        ->and(app('router')->getRoutes()->match(request()->create('/admin/unit-kompetensi/create'))->getName())
        ->toBe('unit-kompetensi.create')
        ->and(app('router')->getRoutes()->match(request()->create('/admin/unit-kompetensi/7'))->getName())
        ->toBe('unit-kompetensi.show');

    $this->actingAs($admin)->get('/admin/schema/999/unit-kompetensi')->assertNotFound();
});

it('hanya merujuk method controller yang ada', function () {
    $hilang = [];
    foreach (app('router')->getRoutes() as $route) {
        $uses = $route->getAction('uses');
        if (! is_string($uses) || ! str_starts_with($uses, 'App\\')) {
            continue;
        }
        [$class, $method] = array_pad(explode('@', $uses), 2, '__invoke');
        if (! method_exists($class, $method)) {
            $hilang[] = class_basename($class).'@'.$method;
        }
    }

    // PesanProgramController@updateStatus dibuat di Paket 3.
    expect(array_diff($hilang, ['PesanProgramController@updateStatus']))->toBe([]);
});
