<?php

use App\Models\DataSertifikasi;
use App\Models\PesanProgram;
use App\Models\User;
use App\Models\UserData;
use App\Services\WebUtamaPesertaService;
use Illuminate\Support\Facades\Http;

/**
 * Paket 12: selama sakelar mati, LSP tidak mengirim data ke web utama. Semua nama kunci, lama maupun
 * baru, sengaja diisi nilai rekaan supaya terbukti sakelarlah yang menentukan, bukan isi kunci.
 * Seluruh data di file ini rekaan (CONTOH).
 */
const ENV_INTEGRASI = ['WEB_UTAMA_INTEGRASI', 'WEB_UTAMA_API_URL', 'APL_API_KEY', 'REDESIGN_API_URL', 'PESERTA_API_KEY'];

const ENV_TERISI = [
    'WEB_UTAMA_API_URL' => 'http://web-utama.test',
    'APL_API_KEY' => 'kunci-apl-contoh',
    'REDESIGN_API_URL' => 'http://nama-lama.test',
    'PESERTA_API_KEY' => 'kunci-lama-contoh',
];

function setEnvUji(string $nama, ?string $nilai): void
{
    if ($nilai === null) {
        putenv($nama);
        unset($_ENV[$nama], $_SERVER[$nama]);

        return;
    }

    putenv("{$nama}={$nilai}");
    $_ENV[$nama] = $_SERVER[$nama] = $nilai;
}

/** Isi environment lalu baca ulang config/services.php, seperti saat aplikasi mulai. */
function muatIntegrasi(array $env): void
{
    foreach (ENV_INTEGRASI as $nama) {
        setEnvUji($nama, $env[$nama] ?? null);
    }

    config(['services.web_utama' => (require config_path('services.php'))['web_utama']]);
}

/** Pendaftaran yang datanya lengkap, jadi pasti terkirim bila integrasinya menyala. */
function pendaftaranSiapKirim(string $status = 'daftar'): DataSertifikasi
{
    $user = User::factory()->create();
    UserData::create(['user_id' => $user->id] + collect(formApl01())->except('signature')->all());

    return DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => skema()->id, 'tujuan' => 'x', 'status' => $status]);
}

function terimaPendaftaran($test, DataSertifikasi $pendaftaran)
{
    return $test->actingAs(peserta('admin'))
        ->patchJson('/admin/update_status_sertifikasi', ['id' => $pendaftaran->id, 'status' => 'diterima']);
}

/** @return array{0:int,1:int} jumlah sel header dan sel baris pertama tabel pendaftaran. */
function jumlahKolom(string $html): array
{
    $dom = new DOMDocument;
    @$dom->loadHTML($html);
    $tabel = $dom->getElementsByTagName('table')->item(0);
    $baris = $tabel->getElementsByTagName('tbody')->item(0)->getElementsByTagName('tr')->item(0);

    return [$tabel->getElementsByTagName('th')->length, $baris->getElementsByTagName('td')->length];
}

beforeEach(function () {
    $this->envAsli = collect(ENV_INTEGRASI)->mapWithKeys(fn ($nama) => [$nama => getenv($nama)])->all();
    muatIntegrasi(ENV_TERISI);
    Http::fake();
});

afterEach(function () {
    foreach ($this->envAsli as $nama => $nilai) {
        setEnvUji($nama, $nilai === false ? null : $nilai);
    }
});

it('tidak mengirim apa pun saat pendaftaran diterima dengan sakelar mati', function () {
    $pendaftaran = pendaftaranSiapKirim();

    terimaPendaftaran($this, $pendaftaran)->assertOk()->assertExactJson(['success' => true, 'terkirim' => null]);

    $baru = $pendaftaran->fresh();
    expect($baru->status)->toBe('diterima')
        ->and($baru->only('kirim_status', 'kirim_pesan', 'kirim_at'))
        ->toBe(['kirim_status' => null, 'kirim_pesan' => null, 'kirim_at' => null]);
    Http::assertNothingSent();
});

it('data yang sama terkirim bila sakelar dinyalakan (kontrol untuk test di atas)', function () {
    muatIntegrasi(['WEB_UTAMA_INTEGRASI' => 'true'] + ENV_TERISI);

    terimaPendaftaran($this, pendaftaranSiapKirim())->assertJson(['terkirim' => true]);

    Http::assertSentCount(1);
});

it('menjawab 404 untuk Kirim ulang saat sakelar mati, apa pun status pendaftarannya', function (string $status) {
    $pendaftaran = pendaftaranSiapKirim($status);

    $this->actingAs(peserta('admin'))
        ->post("/admin/data-sertifikasi/{$pendaftaran->id}/kirim-ulang")
        ->assertNotFound();

    expect($pendaftaran->fresh()->kirim_status)->toBeNull();
    Http::assertNothingSent();
})->with(['diterima', 'daftar']);

it('layanan pengirim tidak mengirim dan tidak mengisi kolom kirim saat sakelar mati', function () {
    $pendaftaran = pendaftaranSiapKirim('diterima');

    expect((new WebUtamaPesertaService)->kirim($pendaftaran))->toBeFalse()
        ->and($pendaftaran->fresh()->only('kirim_status', 'kirim_pesan', 'kirim_at'))
        ->toBe(['kirim_status' => null, 'kirim_pesan' => null, 'kirim_at' => null]);
    Http::assertNothingSent();
});

it('tidak menampilkan kolom Web Utama dan tombol Kirim ulang saat sakelar mati', function () {
    $pendaftaran = pendaftaranSiapKirim('diterima');
    $this->actingAs(peserta('admin'));

    $mati = $this->get('/admin/data-sertifikasi')->assertOk()
        ->assertDontSee('Web Utama')
        ->assertDontSee('Kirim ulang')
        ->assertDontSee('kirim-ulang');
    [$header, $sel] = jumlahKolom($mati->getContent());
    expect($sel)->toBe($header);

    muatIntegrasi(['WEB_UTAMA_INTEGRASI' => 'true'] + ENV_TERISI);
    $nyala = $this->get('/admin/data-sertifikasi')->assertOk()
        ->assertSee('Web Utama')
        ->assertSee(route('sertifikasi.kirim-ulang', $pendaftaran->id), false);
    expect(jumlahKolom($nyala->getContent()))->toBe([$header + 1, $sel + 1]);
});

it('sakelarnya mati bila WEB_UTAMA_INTEGRASI tidak diisi atau nilainya bukan perintah menyalakan', function (?string $nilai) {
    muatIntegrasi($nilai === null ? ENV_TERISI : ['WEB_UTAMA_INTEGRASI' => $nilai] + ENV_TERISI);

    expect(config('services.web_utama.enabled'))->toBeFalse();
})->with([null, '', 'false', '0', 'off', 'no', 'mati']);

it('sakelarnya menyala hanya dengan nilai yang tegas', function (string $nilai) {
    muatIntegrasi(['WEB_UTAMA_INTEGRASI' => $nilai] + ENV_TERISI);

    expect(config('services.web_utama.enabled'))->toBeTrue();
})->with(['true', '1', 'on', 'yes']);

it('tidak lagi membaca nama lama PESERTA_API_KEY dan REDESIGN_API_URL', function () {
    muatIntegrasi([
        'WEB_UTAMA_INTEGRASI' => 'true',
        'REDESIGN_API_URL' => ENV_TERISI['REDESIGN_API_URL'],
        'PESERTA_API_KEY' => ENV_TERISI['PESERTA_API_KEY'],
    ]);

    expect(config('services.web_utama.url'))->toBeNull()
        ->and(config('services.web_utama.api_key'))->toBeNull();

    terimaPendaftaran($this, pendaftaranSiapKirim())->assertJson(['terkirim' => false]);

    Http::assertNothingSent();
});

it('menyalin tautan bayar domain LSP sendiri dengan uuid di detail Pesan Program', function () {
    $pesanan = PesanProgram::create(['nama' => 'Peserta CONTOH', 'status' => 'pending']
        + collect(formulirDaftar(programBayar()))->except(['harga', 'nama'])->all());
    // order_id sengaja dibedakan: yang dipakai tautan harus uuid, kunci rute /pay-program/{uuid}.
    $pesanan->forceFill(['order_id' => 'ORDER-CONTOH'])->save();

    $html = $this->actingAs(peserta('admin'))->get("/admin/pesan-program/{$pesanan->id}")
        ->assertOk()
        ->assertDontSee('trilogikaedutama.id/pay-program', false)
        ->getContent();

    expect(preg_match('/getElementById\(\'btnLink\'\).*?writeText\((".*?")\)/s', $html, $cocok))->toBe(1);
    $tautan = json_decode($cocok[1]);
    expect($tautan)->toStartWith(rtrim(config('app.url'), '/').'/')
        ->and($tautan)->toEndWith('/pay-program/'.$pesanan->uuid)
        ->and($html)->not->toContain('trilogikaedutama.id\/pay-program');

    $this->get(parse_url($tautan, PHP_URL_PATH))->assertOk();
});
