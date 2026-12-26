<?php

use App\Models\Article;
use App\Models\FbAds;
use App\Models\FbMessage;
use App\Models\Partner;
use App\Models\Portofolio;
use App\Models\Program;
use Symfony\Component\Finder\Finder;

/**
 * Paket 10 (kebersihan kode): halaman publik dan menu admin yang masih aktif harus tetap terbuka sesudah
 * kode mati dibuang, dan alamat detail pesan FB tidak lagi membuang data. Seluruh data rekaan (CONTOH).
 */
function kbPesanFb(): FbMessage
{
    $iklan = FbAds::create(['title' => 'Iklan CONTOH', 'price' => 1000, 'image' => 'contoh.jpg', 'pixels' => 'px-contoh', 'link' => 'iklan-contoh']);

    return FbMessage::create(['fbads_id' => $iklan->id, 'name' => 'Nama Pesan CONTOH', 'no_tlp' => '080000000000', 'instansi' => 'Instansi CONTOH']);
}

it('A. alamat detail pesan FB tidak ada di daftar rute, tetapi hapus, ubah status, dan daftar tetap ada', function () {
    $rute = collect(app('router')->getRoutes()->getRoutes())->filter(fn ($r) => str_starts_with($r->uri(), 'admin/fbMessage'));

    expect($rute->map(fn ($r) => $r->getActionMethod())->all())->not->toContain('show')
        ->and($rute->map(fn ($r) => $r->getActionMethod())->all())->toContain('index', 'destroy', 'updateStatus');
});

it('A. alamat detail pesan FB tidak menampilkan data', function () {
    // Dengan debug menyala (bawaan .env.example), halaman galat ikut mencetak kode test ini sendiri.
    config(['app.debug' => false]);
    $pesan = kbPesanFb();

    $respons = $this->actingAs(peserta('admin'))->get("/admin/fbMessage/{$pesan->id}");

    expect($respons->getStatusCode())->toBeIn([404, 405]);
    $respons->assertDontSee('Nama Pesan CONTOH')->assertDontSee('Iklan CONTOH');
});

it('A. menghapus pesan FB tetap berhasil', function () {
    $pesan = kbPesanFb();

    $this->actingAs(peserta('admin'))->delete("/admin/fbMessage/{$pesan->id}")->assertRedirect();

    expect(FbMessage::count())->toBe(0)->and(FbMessage::withTrashed()->count())->toBe(1);
});

it('mengubah status pesan FB tetap berhasil', function () {
    $pesan = kbPesanFb();

    $this->actingAs(peserta('admin'))->post("/admin/fbMessage/update-status/{$pesan->id}")->assertOk()->assertJson(['success' => true]);

    expect($pesan->fresh()->status)->toBe('check');
});

it('halaman iklan FB dan pengiriman formulirnya tetap berfungsi', function () {
    $iklan = FbAds::create(['title' => 'Iklan CONTOH', 'price' => 1000, 'image' => 'contoh.jpg', 'pixels' => 'px-contoh', 'link' => 'iklan-contoh']);

    $this->get('/meta/iklan-contoh')->assertOk()->assertSee('Iklan CONTOH');
    $this->get('/meta/tidak-ada')->assertNotFound();

    $this->postJson('/meta/sukses', ['phone' => '+6280000000000', 'fbads_id' => $iklan->id, 'name' => 'Nama CONTOH', 'institution' => 'Instansi CONTOH'])
        ->assertOk()->assertJson(['success' => true]);

    expect(FbMessage::where('fbads_id', $iklan->id)->value('name'))->toBe('Nama CONTOH');
});

it('halaman publik yang masih aktif tetap terbuka', function () {
    $program = Program::create(['title' => 'Program CONTOH', 'content' => '<p>Isi</p>', 'image' => 'contoh.jpg', 'status' => 'active', 'harga' => 1500000, 'harga_dp' => 500000, 'link' => 'program-contoh']);
    $artikel = Article::create(['title' => 'Artikel CONTOH', 'content' => 'Isi', 'image' => 'contoh.jpg']);
    $portofolio = Portofolio::create(['title' => 'Portofolio CONTOH', 'content' => 'Isi', 'image' => 'contoh.jpg']);

    $this->get('/')->assertOk();
    $this->get('/gallery')->assertOk()->assertSee('Portofolio CONTOH');
    $this->get("/program/{$program->slug}")->assertOk()->assertSee('Program CONTOH');
    $this->get("/article/{$artikel->slug}")->assertOk()->assertSee('Artikel CONTOH');
    // Memakai view show_portofolio, yang sengaja dipertahankan.
    $this->get("/portofolio/{$portofolio->slug}")->assertOk()->assertSee('Portofolio CONTOH');
    $this->get('/payment-method')->assertOk();
});

it('menu admin yang masih aktif tetap terbuka', function (string $url) {
    Program::create(['title' => 'Program CONTOH', 'content' => 'Isi', 'image' => 'contoh.jpg', 'status' => 'active', 'harga' => 1500000, 'harga_dp' => 500000, 'link' => 'program-contoh']);
    Article::create(['title' => 'Artikel CONTOH', 'content' => 'Isi', 'image' => 'contoh.jpg']);
    Portofolio::create(['title' => 'Portofolio CONTOH', 'content' => 'Isi', 'image' => 'contoh.jpg']);
    Partner::create(['title' => 'Mitra CONTOH', 'image' => 'contoh.jpg', 'slug' => 'mitra-contoh', 'content' => 'Isi']);
    kbPesanFb();

    $this->actingAs(peserta('admin'))->get($url)->assertOk();
})->with([
    'program' => '/admin/program',
    'artikel' => '/admin/article',
    'portofolio' => '/admin/portofolio',
    'partner' => '/admin/partner',
    'pesan program' => '/admin/pesan-program',
    'fb ads' => '/admin/fbAds',
    'fb message' => '/admin/fbMessage',
]);

it('G. tidak ada dd(), ddd(), atau dump() di kode aplikasi, termasuk yang dikomentari', function () {
    $ditemukan = [];
    foreach (['app', 'routes', 'config', 'database', 'resources/views'] as $folder) {
        foreach (Finder::create()->files()->in(base_path($folder))->name('*.php') as $berkas) {
            foreach (file($berkas->getRealPath()) as $nomor => $baris) {
                // (?<![\w$>:]) mengecualikan add(, $this->dump(, dan Foo::dd(.
                if (preg_match('/(?<![\w$>:])(dd|ddd|dump)\(/', $baris)) {
                    $ditemukan[] = str_replace(base_path().DIRECTORY_SEPARATOR, '', $berkas->getRealPath()).':'.($nomor + 1);
                }
            }
        }
    }

    expect($ditemukan)->toBe([]);
});
