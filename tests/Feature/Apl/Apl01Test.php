<?php

use App\Models\BuktiPersyaratan;
use App\Models\DataPekerjaan;
use App\Models\DataSertifikasi;
use App\Models\Schema;
use App\Models\UserData;
use App\Support\Signatures;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

// Seluruh data di file ini rekaan (CONTOH).

beforeEach(function () {
    Storage::fake('public');
    Storage::fake('private');
});

it('hanya mengubah data milik pengguna yang login', function () {
    $a = peserta();
    $b = peserta();
    $this->actingAs($b)->post('/form-app', formApl01(['nama' => 'Milik B']))->assertSessionHasNoErrors();
    $dataB = UserData::where('user_id', $b->id)->sole();

    $this->actingAs($a)->patch("/form-app/{$dataB->id}", formApl01(['nama' => 'Diubah A']))->assertNotFound();
    $this->actingAs($a)->patch('/form-app', formApl01(['nama' => 'Diubah A', 'user_id' => $b->id]))
        ->assertSessionHasNoErrors();

    expect($dataB->fresh()->nama)->toBe('Milik B')
        ->and(UserData::where('user_id', $a->id)->sole()->nama)->toBe('Diubah A');
});

it('tidak membuat data ganda bila formulir dikirim dua kali', function () {
    $this->actingAs(peserta());

    $this->post('/form-app', formApl01());
    $this->post('/form-app', formApl01());

    expect(UserData::count())->toBe(1)
        ->and(DataPekerjaan::count())->toBe(1)
        ->and(Storage::disk('private')->allFiles('signatures'))->toHaveCount(1);
});

it('mewajibkan tanda tangan gambar saat pertama mengisi', function (?string $isi) {
    $this->actingAs(peserta())->post('/form-app', formApl01(['signature' => $isi]))
        ->assertSessionHasErrors('signature');

    expect(UserData::count())->toBe(0);
})->with([null, 'data:image/png;base64,'.base64_encode('bukan gambar')]);

it('menyimpan tanda tangan peserta di disk private saja', function () {
    $user = peserta();

    $this->actingAs($user)->post('/form-app', formApl01());

    $path = $user->userData()->sole()->signature_path;
    Storage::disk('private')->assertExists($path);
    expect(Storage::disk('public')->allFiles())->toBe([])
        ->and(Signatures::dataUri($path))->toStartWith('data:image/png;base64,');
});

it('menyajikan tanda tangan hanya kepada pemilik, admin, dan asesor', function () {
    $pemilik = peserta();
    $this->actingAs($pemilik)->post('/form-app', formApl01());

    $this->get("/tanda-tangan/{$pemilik->id}")->assertOk()->assertHeader('content-type', 'image/png');
    $this->actingAs(peserta())->get("/tanda-tangan/{$pemilik->id}")->assertForbidden();
    $this->actingAs(peserta('admin'))->get("/tanda-tangan/{$pemilik->id}")->assertOk();
    $this->actingAs(peserta('asesor'))->get("/tanda-tangan/{$pemilik->id}")->assertOk();

    auth()->logout();
    $this->get("/tanda-tangan/{$pemilik->id}")->assertRedirect('/login');
});

it('memindahkan tanda tangan lama dari folder publik dan mengarantina file bukan gambar', function () {
    $gambar = base64_decode(substr(formApl01()['signature'], strlen('data:image/png;base64,')));
    Storage::disk('public')->put('signatures/lama.png', $gambar);
    Storage::disk('public')->put('signatures/jahat.php', '<?php echo "CONTOH";');
    expect(Signatures::dataUri('signatures/lama.png'))->not->toBeNull();

    $this->withoutMockingConsoleOutput();
    $kode = Artisan::call('signatures:move-to-private');

    expect($kode)->toBe(1)->and(Storage::disk('public')->allFiles())->toBe([]);
    Storage::disk('private')->assertExists('signatures/lama.png');
    Storage::disk('private')->assertExists('karantina-signatures/jahat.php');
    expect(Artisan::call('signatures:move-to-private'))->toBe(0);
});

it('mengembalikan pendaftaran ke "daftar" saat APL-01 diubah', function () {
    $user = peserta();
    $satu = skema('Satu');
    $dua = skema('Dua');
    $this->actingAs($user)->post('/form-app', formApl01(['schema_id' => $satu->id, 'tujuan_assessment' => 'Sertifikasi']));
    DataSertifikasi::query()->update(['status' => 'diterima']);

    $this->patch('/form-app', formApl01(['schema_id' => $dua->id, 'signature' => null]))->assertSessionHasNoErrors();

    expect(DataSertifikasi::orderBy('id')->pluck('status', 'schema_id')->all())
        ->toBe([$satu->id => 'daftar', $dua->id => 'daftar']);
});

it('menolak skema yang tidak ada di APL-01', function () {
    $this->actingAs(peserta())->post('/form-app', formApl01(['schema_id' => 999]))
        ->assertSessionHasErrors('schema_id');
});

it('mendaftarkan skema yang benar-benar dipilih', function () {
    skema('Skema Pertama');
    $dipilih = skema('Skema Dipilih');

    $this->actingAs(peserta())
        ->post('/daftar-sertifikasi', ['schema_id' => $dipilih->id, 'tujuan' => 'sertifikasi'])
        ->assertSessionHas('success', 'berhasil mendaftar sertifikasi Skema Dipilih');

    expect(DataSertifikasi::sole()->schema_id)->toBe($dipilih->id);
});

it('mencegah pendaftaran ganda per skema tetapi membolehkan skema lain dan pengajuan ulang', function () {
    $satu = skema('Satu');
    $dua = skema('Dua');
    $this->actingAs(peserta());
    $daftar = fn (Schema $s) => $this->post('/daftar-sertifikasi', ['schema_id' => $s->id, 'tujuan' => 'sertifikasi']);

    $daftar($satu);
    $daftar($satu)->assertSessionHas('success', 'Anda sudah mendaftar sertifikasi Satu');
    $daftar($dua);
    expect(DataSertifikasi::count())->toBe(2);
    $this->get("/show-sertifikasi/{$satu->id}")->assertRedirect('dashboard');

    DataSertifikasi::where('schema_id', $satu->id)->update(['status' => 'tidak diterima']);
    $this->get("/show-sertifikasi/{$satu->id}")->assertOk();
    $daftar($satu);

    expect(DataSertifikasi::count())->toBe(2)
        ->and(DataSertifikasi::where('schema_id', $satu->id)->value('status'))->toBe('daftar');
    $this->post('/daftar-sertifikasi', ['schema_id' => 999, 'tujuan' => 'x'])->assertSessionHasErrors('schema_id');
});

it('menolak jenis dokumen di luar daftar', function () {
    $this->actingAs(peserta());

    $this->postJson('/bukti-persyaratan', ['type' => ['../../public'], 'file' => [UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')]])
        ->assertStatus(422);

    expect(BuktiPersyaratan::count())->toBe(0)->and(Storage::disk('private')->allFiles())->toBe([]);
});

it('menyimpan satu dokumen per jenis dengan nama acak', function () {
    $user = peserta();
    $this->actingAs($user);
    $kirim = fn (string $nama) => [
        'type' => ['ktp', 'cv'],
        'file' => [0 => UploadedFile::fake()->create($nama, 10, 'application/pdf')],
    ];

    // Berkasnya tersimpan; satu-satunya keluhan adalah dokumen lain yang belum ada.
    $belumLengkap = ['bukti' => ['Belum lengkap: Copy Ijazah Terakhir, Surat Rekomendasi/ Pengalaman Kerja, Pas Foto 3x4 Background Merah, CV (Curriculum Vitae)']];

    $this->post('/bukti-persyaratan', $kirim('ktp-asli-dari-klien.pdf'));
    expect(session('errors')->getMessages())->toBe($belumLengkap);
    $lama = BuktiPersyaratan::where('type', 'ktp')->sole()->path;
    $this->patch('/bukti-persyaratan', $kirim('ktp-baru.pdf'));
    expect(session('errors')->getMessages())->toBe($belumLengkap);

    $ktp = BuktiPersyaratan::where('type', 'ktp')->sole();
    // Jenis tanpa berkas (cv) tidak lagi dibuatkan baris kosong.
    expect(BuktiPersyaratan::count())->toBe(1)
        ->and($lama)->not->toContain('ktp-asli-dari-klien')
        ->and($ktp->path)->not->toBe($lama);
    Storage::disk('private')->assertMissing($lama);
    $this->get('/bukti-persyaratan')->assertOk()->assertSee('Copy KTP');
    $this->get('/apl-01')->assertOk()->assertSee('(1/5)');
});

it('menampilkan halaman formulir dan ringkasan APL-01', function () {
    $user = peserta();
    $satu = skema('Satu');
    $dua = skema('Dua');
    $this->actingAs($user)->get('/form-app')->assertOk();

    $this->post('/form-app', formApl01(['schema_id' => $satu->id]));
    $this->post('/daftar-sertifikasi', ['schema_id' => $dua->id, 'tujuan' => 'sertifikasi']);

    $this->get('/form-app')->assertOk()->assertSee(route('form.app.update'), false);
    $this->get('/apl-01')->assertOk()->assertSee('Pendaftaran Anda')->assertSee('Dua');
});
