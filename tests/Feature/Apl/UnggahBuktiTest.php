<?php

use App\Models\BuktiPersyaratan;
use Illuminate\Foundation\Http\Middleware\ValidatePostSize;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

// Unggah bukti persyaratan (Paket 15). Seluruh data dan berkas di file ini rekaan (CONTOH).

beforeEach(function () {
    Storage::fake('private');
});

function pdfContoh(int $kb = 10, string $nama = 'contoh.pdf'): UploadedFile
{
    return UploadedFile::fake()->create($nama, $kb, 'application/pdf');
}

/** Berkas dengan isi sungguhan, supaya jenisnya ditebak dari isi, bukan dari nama. */
function berkasBerisi(string $nama, string $isi): UploadedFile
{
    $jalur = tempnam(sys_get_temp_dir(), 'contoh');
    file_put_contents($jalur, $isi);

    return new UploadedFile($jalur, $nama, 'application/pdf', null, true);
}

/** Berkas yang sudah ditolak PHP (melewati upload_max_filesize) sebelum sampai ke aplikasi. */
function berkasDitolakServer(): UploadedFile
{
    return new UploadedFile(__FILE__, 'besar.pdf', 'application/pdf', UPLOAD_ERR_INI_SIZE, true);
}

function sudahAdaBukti(int $userId, string $jenis, string $status = 'pending'): BuktiPersyaratan
{
    $jalur = "bukti_persyaratan/{$jenis}/contoh-{$userId}.pdf";
    Storage::disk('private')->put($jalur, 'CONTOH');

    return BuktiPersyaratan::create(['user_id' => $userId, 'type' => $jenis, 'path' => $jalur, 'status' => $status]);
}

/** @return array<string, array{0: ?string, 1: ?string, 2: bool}> jenis => [status, penilaian, ada tautan] */
function kartuDokumen(string $html): array
{
    $dom = new DOMDocument;
    @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);
    $xpath = new DOMXPath($dom);
    $hasil = [];

    foreach ($xpath->query('//div[@data-jenis]') as $kartu) {
        $teks = function (string $query) use ($xpath, $kartu) {
            $simpul = $xpath->query($query, $kartu)->item(0);

            return $simpul && ! $simpul->hasAttribute('hidden') ? trim($simpul->textContent) : null;
        };
        $jenis = $kartu->getAttribute('data-jenis');
        expect($xpath->query(".//label[@for='berkas-{$jenis}']", $kartu)->length)->toBe(1)
            ->and($xpath->query(".//input[@type='file' and @id='berkas-{$jenis}']", $kartu)->length)->toBe(1);

        $hasil[$jenis] = [
            $teks('.//span[contains(@class,"status")]'),
            $teks('.//span[contains(@class,"penilaian")]'),
            $teks('.//a[contains(@class,"lihat")]') !== null,
        ];
    }

    return $hasil;
}

// 1
it('unggahan otomatis menyimpan satu dokumen sah dengan nama acak', function () {
    $user = peserta();

    $balasan = $this->actingAs($user)
        ->postJson('/bukti-persyaratan/ktp', ['file' => pdfContoh(10, 'ktp-asli-dari-klien.pdf')])
        ->assertOk()
        ->assertJsonPath('jenis', 'ktp')
        ->assertJsonPath('status', 'pending')
        ->assertJsonMissingPath('path');

    $bukti = BuktiPersyaratan::sole();
    expect($bukti->user_id)->toBe($user->id)
        ->and($bukti->type)->toBe('ktp')
        ->and($bukti->status)->toBe('pending')
        ->and($bukti->path)->toStartWith('bukti_persyaratan/ktp/')->not->toContain('ktp-asli-dari-klien')
        ->and($balasan->getContent())->not->toContain(basename($bukti->path));
    Storage::disk('private')->assertExists($bukti->path);
    $balasan->assertJsonPath('lihat', route('bukti.persyaratan.lihat', $bukti->id));
});

// 2
it('menolak berkas terlalu besar atau bukan PDF/JPG/PNG dan membiarkan yang lama', function (Closure $berkas, string $pesan) {
    $this->actingAs(peserta());
    $this->postJson('/bukti-persyaratan/ktp', ['file' => pdfContoh()])->assertOk();
    $lama = BuktiPersyaratan::sole();

    $this->postJson('/bukti-persyaratan/ktp', ['file' => $berkas()])
        ->assertStatus(422)
        ->assertJsonPath('message', $pesan);

    expect(BuktiPersyaratan::sole()->only('path', 'status'))->toBe($lama->only('path', 'status'))
        ->and(Storage::disk('private')->allFiles())->toBe([$lama->path]);
})->with([
    '2049 KB' => [fn () => pdfContoh(2049), 'Copy KTP belum tersimpan: ukuran berkas 2,1 MB, maksimal 2 MB.'],
    'teks bernama .pdf' => [fn () => berkasBerisi('palsu.pdf', 'CONTOH bukan PDF'), 'Copy KTP belum tersimpan: gunakan PDF, JPG, atau PNG.'],
    'HEIC' => [fn () => UploadedFile::fake()->create('foto.heic', 10, 'image/heic'), 'Copy KTP belum tersimpan: gunakan PDF, JPG, atau PNG.'],
    'ditolak server' => [fn () => berkasDitolakServer(), 'Copy KTP belum tersimpan: ukuran berkas terlalu besar, maksimal 2 MB.'],
    'tanpa berkas' => [fn () => null, 'Copy KTP belum tersimpan: pilih berkas terlebih dahulu.'],
]);

// 3
it('menjawab 404 untuk jenis dokumen di luar daftar', function (string $jenis) {
    $this->actingAs(peserta())
        ->postJson('/bukti-persyaratan/'.$jenis, ['file' => pdfContoh()])
        ->assertNotFound();

    expect(BuktiPersyaratan::count())->toBe(0)->and(Storage::disk('private')->allFiles())->toBe([]);
})->with(['lain', 'KTP', '..', '../../public', '..%2F..%2Fpublic']);

// 4
it('menolak unggahan tanpa login', function () {
    $this->postJson('/bukti-persyaratan/ktp', ['file' => pdfContoh()])->assertUnauthorized();
    $this->post('/bukti-persyaratan/ktp', ['file' => pdfContoh()])->assertRedirect('/login');

    expect(BuktiPersyaratan::count())->toBe(0)->and(Storage::disk('private')->allFiles())->toBe([]);
});

// 5
it('selalu menyimpan atas nama yang login, bukan user_id kiriman', function () {
    $a = peserta();
    $b = peserta();
    $this->actingAs($b)->postJson('/bukti-persyaratan/ktp', ['file' => pdfContoh()])->assertOk();
    $milikB = BuktiPersyaratan::sole();

    $this->actingAs($a)->postJson('/bukti-persyaratan/ktp', ['file' => pdfContoh(), 'user_id' => $b->id])->assertOk();

    expect($milikB->fresh()->only('user_id', 'path', 'status'))->toBe($milikB->only('user_id', 'path', 'status'))
        ->and(BuktiPersyaratan::where('user_id', $a->id)->count())->toBe(1);
    Storage::disk('private')->assertExists($milikB->path);
});

// 6
it('mengganti dokumen yang sudah diterima: berkas lama terhapus dan status kembali pending', function () {
    $user = peserta();
    $lama = sudahAdaBukti($user->id, 'ktp', 'memenuhi_syarat')->path;

    $this->actingAs($user)->postJson('/bukti-persyaratan/ktp', ['file' => pdfContoh()])->assertOk();

    $bukti = BuktiPersyaratan::sole();
    expect($bukti->status)->toBe('pending')->and($bukti->path)->not->toBe($lama);
    Storage::disk('private')->assertExists($bukti->path);
    Storage::disk('private')->assertMissing($lama);
});

// 7
it('tidak mengubah data lama bila penyimpanan gagal', function (Closure $gagalkan) {
    $user = peserta();
    $lama = sudahAdaBukti($user->id, 'ktp', 'memenuhi_syarat');
    $asli = Storage::disk('private');
    $rusak = Mockery::mock($asli);
    $gagalkan($rusak->shouldReceive('putFileAs')->once());
    Storage::set('private', $rusak);

    $this->actingAs($user)->postJson('/bukti-persyaratan/ktp', ['file' => pdfContoh()])
        ->assertStatus(500)
        ->assertJsonPath('message', 'Copy KTP belum tersimpan karena gangguan. Coba lagi.');

    expect(BuktiPersyaratan::sole()->only('path', 'status'))->toBe(['path' => $lama->path, 'status' => 'memenuhi_syarat'])
        ->and($asli->allFiles())->toBe([$lama->path]);
})->with([
    'disk mengembalikan false' => [fn () => fn ($harapan) => $harapan->andReturn(false)],
    'disk melempar exception' => [fn () => fn ($harapan) => $harapan->andThrow(new RuntimeException('disk penuh (CONTOH)'))],
]);

// 8
it('menghapus berkas baru bila database gagal sesudah berkas tersimpan', function () {
    $user = peserta();
    $lama = sudahAdaBukti($user->id, 'ktp');
    $saatGagal = [];
    BuktiPersyaratan::updating(function () use (&$saatGagal) {
        $saatGagal = Storage::disk('private')->allFiles();
        throw new RuntimeException('database mati (CONTOH)');
    });
    Log::spy();

    $this->actingAs($user)->postJson('/bukti-persyaratan/ktp', ['file' => pdfContoh()])->assertStatus(500);

    expect($saatGagal)->toHaveCount(2)
        ->and(BuktiPersyaratan::sole()->path)->toBe($lama->path)
        ->and(Storage::disk('private')->allFiles())->toBe([$lama->path]);
    // Log tidak memuat nama atau isi berkas.
    Log::shouldHaveReceived('error')->once()->withArgs(fn (string $pesan, array $konteks) => $konteks === [
        'user_id' => $user->id, 'jenis' => 'ktp', 'sebab' => RuntimeException::class,
    ]);
});

// 9
it('menolak pengiriman akhir yang belum lengkap tanpa mengubah data', function () {
    $user = peserta();
    foreach (['ijazah', 'sk_kerja', 'ktp'] as $jenis) {
        sudahAdaBukti($user->id, $jenis, 'memenuhi_syarat');
    }
    // Baris lama tanpa berkas tetap dianggap belum diunggah.
    BuktiPersyaratan::create(['user_id' => $user->id, 'type' => 'foto', 'path' => null, 'status' => 'pending']);
    BuktiPersyaratan::create(['user_id' => $user->id, 'type' => 'cv', 'path' => '', 'status' => 'pending']);
    $sebelum = BuktiPersyaratan::orderBy('id')->get()->toArray();
    $berkas = Storage::disk('private')->allFiles();
    $pesan = 'Belum lengkap: Pas Foto 3x4 Background Merah, CV (Curriculum Vitae)';

    $this->actingAs($user)->patch('/bukti-persyaratan', ['type' => array_keys(BuktiPersyaratan::JENIS)])
        ->assertRedirect(route('bukti.persyaratan'))
        ->assertSessionHasErrors(['bukti' => $pesan]);
    $this->get('/bukti-persyaratan')->assertSee($pesan);
    $this->get('/apl-01')->assertSee('(3/5)');

    expect(BuktiPersyaratan::orderBy('id')->get()->toArray())->toBe($sebelum)
        ->and(Storage::disk('private')->allFiles())->toBe($berkas);
});

// 10
it('menerima pengiriman akhir bila kelima dokumen ada', function (string $metode) {
    $user = peserta();
    foreach (array_keys(BuktiPersyaratan::JENIS) as $jenis) {
        sudahAdaBukti($user->id, $jenis);
    }
    $this->actingAs($user);

    $this->{$metode}('/bukti-persyaratan', ['type' => array_keys(BuktiPersyaratan::JENIS)])
        ->assertRedirect(route('apl-01.index'));
    $this->get('/apl-01')
        ->assertSee('Bukti persyaratan lengkap dan terkirim. Tunggu pemeriksaan admin.')
        ->assertSee('(5/5)');
})->with(['post', 'patch']);

// 11
it('tanpa JavaScript, satu berkas yang ditolak tidak membatalkan yang lain', function () {
    $this->actingAs(peserta());
    $jenis = array_keys(BuktiPersyaratan::JENIS);

    $this->followingRedirects()->post('/bukti-persyaratan', [
        'type' => $jenis,
        'file' => [pdfContoh(), pdfContoh(), pdfContoh(2500), pdfContoh(), pdfContoh()],
    ])
        ->assertOk()
        ->assertSee('Copy KTP belum tersimpan: ukuran berkas 2,5 MB, maksimal 2 MB.')
        ->assertSee('Belum lengkap: Copy KTP');

    expect(BuktiPersyaratan::orderBy('id')->pluck('type')->all())->toBe(['ijazah', 'sk_kerja', 'foto', 'cv'])
        ->and(Storage::disk('private')->allFiles())->toHaveCount(4);
});

it('tidak menyatakan terkirim bila berkas pengganti ditolak walau dokumen lama lengkap', function () {
    $user = peserta();
    foreach (array_keys(BuktiPersyaratan::JENIS) as $jenis) {
        sudahAdaBukti($user->id, $jenis);
    }

    $this->actingAs($user)->patch('/bukti-persyaratan', [
        'type' => array_keys(BuktiPersyaratan::JENIS),
        'file' => [2 => berkasDitolakServer()],
    ])
        ->assertRedirect(route('bukti.persyaratan'))
        ->assertSessionHasErrors(['bukti' => 'Copy KTP belum tersimpan: ukuran berkas terlalu besar, maksimal 2 MB.'])
        ->assertSessionMissing('success');
});

// 12
it('memakai satu halaman untuk peserta baru dan yang sudah punya dokumen', function () {
    $this->actingAs(peserta());
    $balasan = $this->get('/bukti-persyaratan')->assertOk()->assertViewIs('guest.bukti_persyaratan')
        ->assertSee('Kirim Bukti Persyaratan')
        ->assertDontSee('Data Diri');

    expect(kartuDokumen($balasan->getContent()))
        ->toBe(array_fill_keys(array_keys(BuktiPersyaratan::JENIS), ['Belum diunggah', null, false]));

    $user = peserta();
    sudahAdaBukti($user->id, 'ijazah', 'memenuhi_syarat');
    sudahAdaBukti($user->id, 'sk_kerja', 'tidak_memenuhi_syarat');
    sudahAdaBukti($user->id, 'ktp');
    BuktiPersyaratan::create(['user_id' => $user->id, 'type' => 'foto', 'path' => null, 'status' => 'pending']);

    $balasan = $this->actingAs($user)->get('/bukti-persyaratan')->assertOk()->assertViewIs('guest.bukti_persyaratan');

    expect(kartuDokumen($balasan->getContent()))->toBe([
        'ijazah' => ['✓ Tersimpan', 'Diterima', true],
        'sk_kerja' => ['✓ Tersimpan', 'Ditolak', true],
        'ktp' => ['✓ Tersimpan', 'Pending', true],
        'foto' => ['Belum diunggah', null, false],
        'cv' => ['Belum diunggah', null, false],
    ]);
});

// 13
it('menerima berkas tepat 2 MB dan 1,5 MB, lewat unggahan otomatis maupun input manual admin', function (int $kb) {
    $user = peserta();
    $this->actingAs($user)->postJson('/bukti-persyaratan/ktp', ['file' => pdfContoh($kb)])->assertOk();
    Storage::disk('private')->assertExists(BuktiPersyaratan::sole()->path);

    $this->actingAs(peserta('admin'))->post('/admin/apl-manual/store', isianManual(['ktp' => pdfContoh($kb)]))
        ->assertSessionHasNoErrors();

    $manual = BuktiPersyaratan::where('user_id', '!=', $user->id)->sole();
    Storage::disk('private')->assertExists($manual->path);
})->with([2048, 1536]);

it('menolak berkas terlalu besar di input manual admin dengan pesan yang menyebut dokumennya', function () {
    $this->actingAs(peserta('admin'))->post('/admin/apl-manual/store', isianManual(['ktp' => pdfContoh(2049)]))
        ->assertSessionHasErrors(['ktp' => 'Copy KTP belum tersimpan: ukuran berkas 2,1 MB, maksimal 2 MB.']);

    expect(BuktiPersyaratan::count())->toBe(0)->and(Storage::disk('private')->allFiles())->toBe([]);
});

// 14
it('menampilkan batas 2 MB di semua halaman terkait', function () {
    $this->actingAs(peserta());
    foreach (['/bukti-persyaratan', '/apl-01'] as $alamat) {
        $this->get($alamat)->assertOk()->assertSee('2 MB')->assertDontSee('1 MB')->assertDontSee('1MB');
    }

    $this->actingAs(peserta('admin'))->get('/admin/apl-manual/create')
        ->assertOk()->assertSee('max 2 MB')->assertDontSee('1 MB')->assertDontSee('1MB');
});

// 15
it('menjawab 413 berbahasa Indonesia bila kiriman melebihi batas server', function (string $alamat) {
    app()->instance(ValidatePostSize::class, new class extends ValidatePostSize
    {
        protected function getPostMaxSize()
        {
            return 1024;
        }
    });

    $this->call('POST', $alamat, server: ['CONTENT_LENGTH' => 4096])
        ->assertStatus(413)
        ->assertSee('Kiriman terlalu besar')
        ->assertSee('Dokumen persyaratan maksimal 2 MB per berkas.');
})->with(['/bukti-persyaratan', '/admin/apl-manual/store']);

it('membatasi unggahan otomatis 30 kali per menit', function () {
    $this->actingAs(peserta());

    for ($i = 0; $i < 30; $i++) {
        $this->postJson('/bukti-persyaratan/ktp', ['file' => pdfContoh()])->assertOk();
    }

    $this->postJson('/bukti-persyaratan/ktp', ['file' => pdfContoh()])->assertStatus(429);
});
