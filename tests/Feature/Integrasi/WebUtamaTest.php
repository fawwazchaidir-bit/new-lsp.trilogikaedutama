<?php

use App\Models\DataSertifikasi;
use App\Models\Schema;
use App\Models\User;
use App\Models\UserData;
use App\Services\WebUtamaPesertaService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

// Seluruh data di file ini rekaan (CONTOH).

beforeEach(function () {
    // Integrasi nonaktif secara bawaan; dinyalakan di sini untuk menjaga perilakunya bila dipakai lagi.
    config([
        'services.web_utama.enabled' => true,
        'services.web_utama.url' => 'http://web-utama.test/',
        'services.web_utama.api_key' => 'kunci-apl-contoh',
    ]);
});

function kontrakContoh(): array
{
    return json_decode(file_get_contents(base_path('tests/Fixtures/apl-peserta-CONTOH.json')), true);
}

/** Pendaftaran yang data dirinya sama dengan contoh kontrak. */
function pendaftaranContoh(string $status = 'daftar', array $ubahData = []): DataSertifikasi
{
    $contoh = kontrakContoh();
    $user = User::factory()->create(['email' => $contoh['email']]);
    $skema = Schema::create(['jenis' => 'CONTOH', 'nomor' => $contoh['kode_skema'], 'judul' => $contoh['nama_skema']]);

    UserData::create(array_merge(
        collect($contoh)->except(['user_id', 'email', 'kode_skema', 'nama_skema'])->all(),
        ['user_id' => $user->id, 'provinsi' => '11', 'kabupaten' => '1101', 'kecamatan' => '1101010', 'kalurahan' => '1101010001'],
        $ubahData
    ));

    return DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => $skema->id, 'tujuan' => 'x', 'status' => $status]);
}

function ubahStatus($test, DataSertifikasi $pendaftaran, string $status)
{
    return $test->actingAs(peserta('admin'))
        ->patchJson('/admin/update_status_sertifikasi', ['id' => $pendaftaran->id, 'status' => $status]);
}

it('mengirim bentuk yang sama dengan kontrak saat pendaftaran diterima', function () {
    Http::fake(['web-utama.test/*' => Http::response(['peserta_id' => 77, 'exists' => true, 'status' => 'active'], 201)]);
    $pendaftaran = pendaftaranContoh();

    ubahStatus($this, $pendaftaran, 'diterima')->assertOk()->assertJson(['terkirim' => true]);

    Http::assertSentCount(1);
    Http::assertSent(function (ClientRequest $request) use ($pendaftaran) {
        $harapan = ['user_id' => $pendaftaran->user_id] + kontrakContoh();

        return $request->url() === 'http://web-utama.test/api/peserta/from-apl'
            && $request->hasHeader('X-API-Key', 'kunci-apl-contoh')
            && $request->data() == $harapan
            && ! array_key_exists('program_id', $request->data());
    });

    $pendaftaran->refresh();
    expect($pendaftaran->kirim_status)->toBe('berhasil')
        ->and($pendaftaran->kirim_kode_http)->toBe(201)
        ->and($pendaftaran->web_utama_peserta_id)->toBe(77)
        ->and($pendaftaran->kirim_at)->not->toBeNull();
});

it('hanya mengirim saat status berubah menjadi diterima', function () {
    Http::fake(['web-utama.test/*' => Http::response(['peserta_id' => 1], 200)]);
    $pendaftaran = pendaftaranContoh('diterima');

    ubahStatus($this, $pendaftaran, 'diterima')->assertOk()->assertJson(['terkirim' => null]);
    ubahStatus($this, $pendaftaran, 'tidak diterima')->assertOk();

    Http::assertNothingSent();
});

it('mencatat kegagalan dan bisa dikirim ulang', function () {
    Http::fake(['web-utama.test/*' => Http::sequence()
        ->push(['errors' => ['nik' => ['terlalu panjang']]], 422)
        ->push(['peserta_id' => 5], 200)]);
    $pendaftaran = pendaftaranContoh();

    ubahStatus($this, $pendaftaran, 'diterima')->assertJson(['terkirim' => false]);
    expect($pendaftaran->fresh()->kirim_status)->toBe('gagal')
        ->and($pendaftaran->fresh()->kirim_kode_http)->toBe(422)
        ->and($pendaftaran->fresh()->kirim_pesan)->toContain('nik');
    $this->get('/admin/data-sertifikasi')->assertSee('Gagal (422)')->assertSee('Kirim ulang');

    $this->post("/admin/data-sertifikasi/{$pendaftaran->id}/kirim-ulang")->assertSessionHas('success');

    expect($pendaftaran->fresh()->kirim_status)->toBe('berhasil')
        ->and($pendaftaran->fresh()->kirim_pesan)->toBeNull();
});

it('mencatat gagal tanpa kode HTTP bila web utama tidak bisa dihubungi atau kunci kosong', function () {
    Http::fake(fn () => throw new ConnectionException('CONTOH'));
    $pendaftaran = pendaftaranContoh();

    ubahStatus($this, $pendaftaran, 'diterima')->assertOk();
    expect($pendaftaran->fresh()->only('kirim_status', 'kirim_kode_http'))->toBe(['kirim_status' => 'gagal', 'kirim_kode_http' => null]);

    config(['services.web_utama.api_key' => '']);
    $this->post("/admin/data-sertifikasi/{$pendaftaran->id}/kirim-ulang")->assertSessionHas('error');
    expect($pendaftaran->fresh()->kirim_pesan)->toContain('API key');
});

it('tidak mengirim data yang akan ditolak, dan tidak mengubah jenis kelamin diam-diam', function (array $data, string $isian) {
    Http::fake();
    $pendaftaran = pendaftaranContoh('daftar', $data);

    ubahStatus($this, $pendaftaran, 'diterima')->assertJson(['terkirim' => false]);

    expect($pendaftaran->fresh()->kirim_pesan)->toContain($isian);
    Http::assertNothingSent();
})->with([
    'alamat kepanjangan' => [['alamat' => str_repeat('a', 256)], 'alamat'],
    'alamat kosong' => [['alamat' => null], 'alamat'],
]);

it('menjelaskan penolakan karena bentrok dengan peserta yang sudah ada di web utama', function (string $isian) {
    Http::fake(['web-utama.test/*' => Http::response(['errors' => [$isian => ['CONTOH']]], 422)]);
    $pendaftaran = pendaftaranContoh();

    ubahStatus($this, $pendaftaran, 'diterima')->assertJson(['terkirim' => false]);

    expect($pendaftaran->fresh()->kirim_pesan)
        ->toBe("Berbeda dengan peserta di web utama (isian: {$isian}). Samakan datanya, lalu Kirim ulang.");
})->with(['nik', 'nama']);

it('tidak mengubah updated_at pendaftaran saat mencatat hasil kirim', function () {
    Http::fake(['web-utama.test/*' => Http::response(['peserta_id' => 1], 200)]);
    $pendaftaran = pendaftaranContoh('diterima');
    $pendaftaran->forceFill(['updated_at' => now()->subWeek()])->save();
    $lama = $pendaftaran->fresh()->updated_at;

    (new WebUtamaPesertaService)->kirim($pendaftaran->fresh());

    expect($pendaftaran->fresh()->updated_at->equalTo($lama))->toBeTrue();
});

it('tidak menulis data pribadi atau isi respons ke log', function () {
    Http::fake(['web-utama.test/*' => Http::response(['data' => ['nama' => 'Peserta CONTOH']], 500)]);
    Log::spy();

    ubahStatus($this, pendaftaranContoh(), 'diterima');

    Log::shouldHaveReceived('warning')->withArgs(function (string $pesan, array $konteks) {
        $gabung = $pesan.json_encode($konteks);

        return ! str_contains($gabung, 'CONTOH') && ! str_contains($gabung, '0000000000000000');
    })->once();
});

it('menolak status yang tidak dikenal, id yang salah, dan peran lain', function () {
    Http::fake();
    $pendaftaran = pendaftaranContoh();

    ubahStatus($this, $pendaftaran, 'lulus')->assertStatus(422);
    $this->patchJson('/admin/update_status_sertifikasi', ['id' => 9999, 'status' => 'daftar'])->assertNotFound();
    // Tanpa AJAX tetap ada respons yang benar.
    $this->patch('/admin/update_status_sertifikasi', ['id' => $pendaftaran->id, 'status' => 'tidak diterima'])
        ->assertRedirect(route('data-sertifikasi.index'));
    $this->post("/admin/data-sertifikasi/{$pendaftaran->id}/kirim-ulang")->assertSessionHas('error');
    expect($pendaftaran->fresh()->kirim_status)->toBeNull();
    Http::assertNothingSent();

    $this->actingAs(peserta())->post("/admin/data-sertifikasi/{$pendaftaran->id}/kirim-ulang")->assertForbidden();
});
