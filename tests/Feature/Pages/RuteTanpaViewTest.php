<?php

use App\Http\Controllers\PesanProgramController;
use App\Models\FbAds;
use App\Models\FbMessage;
use App\Models\PesanProgram;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;
use Midtrans\MT_Tests;

/**
 * Paket 17: rute yang view-nya sudah tidak ada dibuang (/metamassage; create dan store admin
 * pesan-program), dan satu test penjaga menelusuri semua rute GET tanpa parameter supaya rute
 * semacam itu langsung ketahuan. Nomor test mengikuti instruksi. Seluruh data rekaan (CONTOH).
 */

/**
 * Awalan jalur GET tanpa parameter yang sengaja tidak ditelusuri, beserta alasannya.
 * Setiap rute yang dilewati penelusuran WAJIB tercantum di sini.
 */
const RT_PENGECUALIAN = [
    // Alat pengembangan yang hanya ada saat debug menyala; bukan halaman aplikasi.
    '_debugbar' => 'rute Debugbar (paket pengembangan)',
    '_ignition' => 'rute Ignition (halaman galat paket pengembangan)',
    // Berkas JavaScript dan peta sumber Livewire; bukan halaman.
    'livewire' => 'berkas JavaScript Livewire',
    // Mengatur cookie CSRF untuk klien SPA; tidak memakai view.
    'sanctum' => 'cookie CSRF Sanctum',
];

/** Namespace paket pihak ketiga yang boleh memiliki rute yang dilewati (diperiksa di test 7b). */
const RT_PEMILIK = [
    'Barryvdh\\Debugbar\\',
    'Spatie\\LaravelIgnition\\',
    'Livewire\\',
    'Laravel\\Sanctum\\',
];

function rtPesanan(array $ubah = []): PesanProgram
{
    return PesanProgram::create(['status' => 'pending'] + $ubah + collect(formulirDaftar(programBayar()))->except('harga')->all());
}

it('1. /metamassage tidak ada lagi: 404, dan rute bernama metamassage tidak terdaftar', function () {
    $this->get('/metamassage')->assertNotFound();

    expect(Route::has('metamassage'))->toBeFalse();
});

it('2. halaman iklan FB dan pengiriman formulirnya tetap berjalan', function () {
    $iklan = FbAds::create(['title' => 'Iklan CONTOH', 'price' => 1000, 'image' => 'contoh.jpg', 'pixels' => 'px-contoh', 'link' => 'iklan-contoh']);

    $this->get('/meta/iklan-contoh')->assertOk()->assertSee('Iklan CONTOH');
    $this->get('/meta/tidak-ada')->assertNotFound();

    $this->postJson('/meta/sukses', ['phone' => '+6280000000000', 'fbads_id' => $iklan->id, 'name' => 'Nama CONTOH', 'institution' => 'Instansi CONTOH'])
        ->assertOk()->assertJson(['success' => true]);

    expect(FbMessage::where('fbads_id', $iklan->id)->value('name'))->toBe('Nama CONTOH')
        ->and(Route::has('page.meta'))->toBeTrue()
        ->and(Route::has('meta.store'))->toBeTrue();
});

it('3. /admin/pesan-program/create tidak error 500: 404, dan rute create dan store admin tidak terdaftar', function () {
    $this->actingAs(peserta('super-admin'))->get('/admin/pesan-program/create')->assertNotFound();

    expect(Route::has('pesan-program.create'))->toBeFalse()
        ->and(Route::has('pesan-program.store'))->toBeFalse()
        ->and(method_exists(PesanProgramController::class, 'create'))->toBeFalse()
        ->and(method_exists(PesanProgramController::class, 'store'))->toBeFalse();
});

it('4. POST /admin/pesan-program ditolak 405 dan tidak membuat pesanan', function () {
    $isian = collect(formulirDaftar(programBayar()))->except('harga')->all();

    $this->actingAs(peserta('super-admin'))->post('/admin/pesan-program', $isian)->assertStatus(405);

    expect(PesanProgram::withTrashed()->count())->toBe(0);
});

it('5. super-admin tetap bisa membuka daftar, detail, dan ubah pesanan, mengubah status, menghapus, dan mengekspor', function () {
    $pesanan = rtPesanan();
    $this->actingAs(peserta('super-admin'));

    $this->get('/admin/pesan-program')->assertOk();
    // DataTables memuat barisnya lewat permintaan AJAX ke alamat yang sama.
    $this->get('/admin/pesan-program', ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->assertJsonFragment(['nama' => 'Peserta CONTOH']);
    $this->get("/admin/pesan-program/{$pesanan->id}")->assertOk();
    $this->get("/admin/pesan-program/{$pesanan->id}/edit")->assertOk();

    // Form ubah memakai PATCH ke pesan-program.update; jalur suksesnya ikut dijaga karena resource-nya diubah.
    $this->patch("/admin/pesan-program/{$pesanan->id}", ['status' => 'paid_dp'])->assertRedirect(route('pesan-program.index'));
    expect($pesanan->fresh()->status)->toBe('paid_dp');

    $this->patchJson("/admin/pesan-program/update-status/{$pesanan->id}", ['status' => 'paid_full'])->assertOk();
    expect($pesanan->fresh()->status)->toBe('paid_full');

    Excel::fake();
    $this->post('/admin/pesan-program/export', ['start_date' => '2026-12-01', 'end_date' => '2026-12-09'])->assertOk();
    Excel::assertDownloaded('pesan_program2026-12-01_2026-12-09.xlsx');

    $this->delete("/admin/pesan-program/{$pesanan->id}")->assertStatus(303)->assertRedirect(route('pesan-program.index'));
    $this->assertSoftDeleted($pesanan);

    expect(Route::has('pesan-program.index'))->toBeTrue()
        ->and(Route::has('pesan-program.show'))->toBeTrue()
        ->and(Route::has('pesan-program.edit'))->toBeTrue()
        ->and(Route::has('pesan-program.update'))->toBeTrue()
        ->and(Route::has('pesan-program.destroy'))->toBeTrue()
        ->and(Route::has('pesan.program.export'))->toBeTrue()
        ->and(Route::has('pesan-program.update-status'))->toBeTrue();
});

it('6. peserta tetap bisa membuat pesanan lewat rute publik pesan.program.store', function () {
    MT_Tests::$stubHttpResponse = '{"token":"token-contoh"}';
    $program = programBayar();

    $this->post('/pesan-program/store', formulirDaftar($program))->assertRedirect();

    expect(PesanProgram::sole()->id_program)->toBe($program->id)
        ->and(Route::has('pesan.program.store'))->toBeTrue()
        ->and(route('pesan.program.store', [], false))->toBe('/pesan-program/store');
});

it('7. tidak ada rute GET tanpa parameter yang menghasilkan error 500', function (string $sebagai, bool $debug) {
    config(['app.debug' => $debug]);
    if ($sebagai === 'super-admin') {
        $this->actingAs(peserta('super-admin'));
    }

    // Rute ber-parameter (termasuk auth/{provider} milik Socialite, yang memanggil layanan luar) dilewati sesuai instruksi bagian C.
    $rute = collect(app('router')->getRoutes()->getRoutes())
        ->filter(fn ($r) => in_array('GET', $r->methods(), true) && ! str_contains($r->uri(), '{'))
        ->reject(fn ($r) => collect(array_keys(RT_PENGECUALIAN))->contains(fn (string $awalan) => str_starts_with($r->uri(), $awalan)))
        ->map(fn ($r) => '/'.ltrim($r->uri(), '/'))
        ->unique()->sort()->values();

    // Penelusuran yang kosong atau salah saring tidak membuktikan apa pun: alamat kunci harus ikut tertelusuri.
    expect($rute->count())->toBeGreaterThan(30)
        ->and($rute->all())->toContain('/', '/login', '/gallery', '/payment-method', '/admin/pesan-program', '/admin/program', '/admin/user');

    $gagal = [];
    $status = [];
    foreach ($rute as $alamat) {
        $status[$alamat] = $this->get($alamat)->getStatusCode();
        if ($status[$alamat] >= 500) {
            $gagal[] = "{$alamat} -> {$status[$alamat]}";
        }
    }

    expect($gagal)->toBe([]);

    // Dan putaran ini sungguh menjangkau halamannya, bukan hanya pengalihan atau penolakan.
    $harusTerbuka = $sebagai === 'super-admin'
        ? ['/admin/pesan-program', '/admin/program', '/admin/user', '/admin/data-sertifikasi', '/admin/schema']
        : ['/', '/login', '/gallery', '/payment-method'];
    foreach ($harusTerbuka as $alamat) {
        expect($status[$alamat])->toBe(200, "{$sebagai}: {$alamat}");
    }
})->with(['tamu', 'super-admin'])->with([true, false]);

it('7b. daftar pengecualian tidak menutupi rute milik aplikasi', function () {
    foreach (RT_PENGECUALIAN as $awalan => $alasan) {
        expect($alasan)->toBeString()->not->toBeEmpty($awalan);
    }

    $dilewati = collect(app('router')->getRoutes()->getRoutes())
        ->filter(fn ($r) => in_array('GET', $r->methods(), true) && ! str_contains($r->uri(), '{'))
        ->filter(fn ($r) => collect(array_keys(RT_PENGECUALIAN))->contains(fn (string $awalan) => str_starts_with($r->uri(), $awalan)));

    foreach ($dilewati as $rute) {
        // Daftar putih pemilik rute: yang dilewati harus milik paket pihak ketiga yang dikenal, bukan
        // controller aplikasi, closure, Route::view, atau Route::redirect yang kebetulan berawalan sama.
        $pemilik = collect(RT_PEMILIK)->first(fn (string $namespace) => str_starts_with($rute->getActionName(), $namespace));

        expect($pemilik)->not->toBeNull($rute->uri().' -> '.$rute->getActionName());
    }
});
