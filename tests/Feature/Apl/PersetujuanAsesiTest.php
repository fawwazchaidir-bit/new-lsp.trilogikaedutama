<?php

use App\Livewire\Asesmen\AsesmenForm;
use App\Models\Asesmen;
use App\Models\AsesmenDetailKuk;
use App\Models\DataSertifikasi;
use App\Models\User;
use App\Models\UserData;
use App\Support\Signatures;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/**
 * Paket 14 (A dan B): tanda tangan asesi hanya bila ia sendiri yang mengirim; staf boleh mengisikan
 * APL-02, tetapi persetujuan hanya lewat peserta atau pernyataan "sudah tanda tangan di kertas".
 * Nomor test mengikuti instruksi. Seluruh data rekaan (CONTOH).
 */
beforeEach(function () {
    Storage::fake('public');
    Storage::fake('private');
});

/** @return array{0: User, 1: Asesmen, 2: array<int, int>} peserta diterima, asesmennya, dan ID KUK */
function asesiSiap(string $nama = 'Peserta CONTOH'): array
{
    $user = peserta();
    UserData::create(['user_id' => $user->id, 'nama' => $nama, 'signature_path' => Signatures::store(pngCONTOH(6))]);
    $skema = skemaBerKuk();

    return [$user, asesmenUntuk($user, $skema), kukDari($skema)];
}

function formApl02(User $sebagai, Asesmen $asesmen)
{
    return Livewire::actingAs($sebagai)->test(AsesmenForm::class, ['asesmen_id' => $asesmen->id]);
}

function isiJawaban($komponen, array $kuk, string $nilai = 'K')
{
    foreach ($kuk as $id) {
        $komponen->set("pilihanKuk.{$id}", $nilai);
    }

    return $komponen;
}

/** Kirim review asesor; kembalikan apakah hasilnya tersimpan. */
function cobaReview($test, User $asesor, Asesmen $asesmen): bool
{
    $test->actingAs($asesor)->patch("/admin/apl-02/{$asesmen->id}", ['hasil_asesmen' => 'kompeten', 'sidik' => $asesmen->fresh()->sidikReview()]);

    return $asesmen->fresh()->hasil_asesmen === 'kompeten';
}

function keadaan(Asesmen $asesmen): array
{
    $baru = $asesmen->fresh();

    return [
        'setuju' => $baru->tgl_asesi_setuju?->toDateTimeString(),
        'kertas' => $baru->kertas_tanggal?->toDateString(),
        'oleh' => $baru->kertas_dicatat_oleh,
        'jawaban' => AsesmenDetailKuk::where('asesmen_id', $asesmen->id)->orderBy('id')->pluck('status_kompeten')->all(),
    ];
}

/** Bagian tabel tanda tangan asesi pada PDF APL-02. */
function blokAsesi(string $html): string
{
    preg_match('/Nama Asesi:.*?<\/table>/s', $html, $cocok);

    return $cocok[0] ?? '';
}

it('1. PDF APL-02 tanpa persetujuan tidak memuat tanda tangan asesi', function () {
    [, $asesmen] = asesiSiap('Asesi Belum Setuju CONTOH');

    $blok = blokAsesi(apl02($this, petugas('asesor', 'Asesor CONTOH'), $asesmen));

    expect($blok)->toContain('Asesi Belum Setuju CONTOH')->not->toContain('<img')->not->toContain('berkas fisik');
    expect(preg_match('/Tanggal:<br>\s*-\s*<\/td>/', $blok))->toBe(1);
});

it('2. PDF APL-02 setelah peserta mengirim memuat tanda tangan dan tanggalnya', function () {
    [$user, $asesmen, $kuk] = asesiSiap();
    $this->travelTo('2026-03-07 09:00:00');
    isiJawaban(formApl02($user, $asesmen), $kuk)->call('simpan')->assertHasNoErrors();

    $blok = blokAsesi(apl02($this, petugas('asesor', 'Asesor CONTOH'), $asesmen));

    expect($blok)->toContain(dataUriPng(6), '07 Maret 2026')->not->toContain('berkas fisik');
});

it('3. PDF APL-02 dengan persetujuan di kertas tanpa gambar tanda tangan asesi', function () {
    [, $asesmen, $kuk] = asesiSiap();
    $staf = petugas('admin', 'Admin CONTOH');
    isiJawaban(formApl02($staf, $asesmen), $kuk)
        ->set('kertasTanggal', '2026-01-15')->set('kertasPernyataan', true)
        ->call('simpanKertas')->assertHasNoErrors();

    $blok = blokAsesi(apl02($this, $staf, $asesmen));

    expect($blok)->toContain('Ditandatangani pada berkas fisik', '15 Januari 2026')->not->toContain('<img');
});

it('4. staf tidak bisa mengirim, peserta tidak bisa membuat draf atau pernyataan kertas', function () {
    [$user, $asesmen, $kuk] = asesiSiap();
    $sebelum = keadaan($asesmen);

    foreach (['admin', 'asesor', 'super-admin'] as $peran) {
        isiJawaban(formApl02(peserta($peran), $asesmen), $kuk)->call('simpan')->assertForbidden();
    }
    foreach (['simpanDraf', 'simpanKertas'] as $tindakan) {
        isiJawaban(formApl02($user, $asesmen), $kuk)
            ->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)
            ->call($tindakan)->assertForbidden();
    }

    // Peserta lain tidak bisa membuka formulirnya, dan sesi yang berganti pengguna tetap ditolak.
    formApl02(peserta(), $asesmen)->assertForbidden();
    foreach (['simpan', 'simpanDraf', 'simpanKertas'] as $tindakan) {
        $komponen = isiJawaban(formApl02($user, $asesmen), $kuk)
            ->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true);
        $this->actingAs(peserta());
        $komponen->call($tindakan)->assertForbidden();
    }

    expect(keadaan($asesmen))->toBe($sebelum)->and(AsesmenDetailKuk::count())->toBe(0);
});

it('5. draf dari staf tersimpan tanpa persetujuan, dan review ditolak', function (string $peran) {
    [, $asesmen, $kuk] = asesiSiap();
    $staf = petugas($peran, 'Staf CONTOH');

    isiJawaban(formApl02($staf, $asesmen), $kuk)
        ->call('simpanDraf')->assertHasNoErrors()->assertDispatched('toast-success');

    expect(keadaan($asesmen))->toBe(['setuju' => null, 'kertas' => null, 'oleh' => null, 'jawaban' => ['K', 'K']])
        ->and($asesmen->fresh()->sudahDisetujuiAsesi())->toBeFalse()
        ->and(cobaReview($this, peserta('asesor'), $asesmen))->toBeFalse();
})->with(['admin', 'asesor', 'super-admin']);

it('6. peserta melihat draf petugas, mengirimnya, lalu review diizinkan', function () {
    [$user, $asesmen, $kuk] = asesiSiap();
    isiJawaban(formApl02(petugas('admin', 'Admin CONTOH'), $asesmen), $kuk)->call('simpanDraf');

    formApl02($user, $asesmen)
        ->assertSee('Formulir ini sudah diisikan petugas')
        ->assertSee('Simpan & Kirim APL-02', false)
        ->assertDontSee('Simpan draf untuk peserta')
        ->assertDontSee('Persetujuan di kertas')
        ->call('simpan')->assertHasNoErrors();

    expect($asesmen->fresh()->tgl_asesi_setuju)->not->toBeNull()
        ->and(cobaReview($this, peserta('asesor'), $asesmen))->toBeTrue();
});

it('7. draf sesudah peserta setuju mengosongkan persetujuan hanya bila ada yang berubah', function () {
    [$user, $asesmen, $kuk] = asesiSiap();
    isiJawaban(formApl02($user, $asesmen), $kuk)->call('simpan');
    $setuju = keadaan($asesmen)['setuju'];
    $staf = petugas('admin', 'Admin CONTOH');

    // Disimpan tanpa perubahan, termasuk kotak bukti yang diketik lalu dikosongkan lagi.
    formApl02($staf, $asesmen)
        ->assertSee('Anda mengisi APL-02 milik')
        ->assertSee('Simpan draf untuk peserta')
        ->assertDontSee('Simpan & Kirim APL-02', false)
        ->set("buktiKuk.{$kuk[0]}", '')
        ->call('simpanDraf')->assertHasNoErrors();
    expect(keadaan($asesmen)['setuju'])->toBe($setuju);

    formApl02($staf, $asesmen)->set("buktiKuk.{$kuk[0]}", 'Bukti baru CONTOH')->call('simpanDraf');
    expect(keadaan($asesmen)['setuju'])->toBeNull();

    // Perubahan pilihan K/BK juga menggugurkan persetujuan di kertas.
    formApl02($staf, $asesmen)->set('kertasTanggal', '2026-03-07')->set('kertasPernyataan', true)->call('simpanKertas');
    formApl02($staf, $asesmen)->call('simpanDraf');
    expect(keadaan($asesmen)['kertas'])->toBe('2026-03-07');
    formApl02($staf, $asesmen)->set("pilihanKuk.{$kuk[1]}", 'BK')->call('simpanDraf');
    expect(keadaan($asesmen))->toMatchArray(['setuju' => null, 'kertas' => null, 'oleh' => null]);
});

it('8. persetujuan di kertas butuh tanggal sah dan pernyataan', function (string $tanggal, bool $pernyataan, string $isian) {
    [, $asesmen, $kuk] = asesiSiap();
    $this->travelTo('2026-03-07 09:00:00');

    isiJawaban(formApl02(petugas('admin', 'Admin CONTOH'), $asesmen), $kuk)
        ->set('kertasTanggal', $tanggal)->set('kertasPernyataan', $pernyataan)
        ->call('simpanKertas')->assertHasErrors($isian);

    expect(keadaan($asesmen))->toBe(['setuju' => null, 'kertas' => null, 'oleh' => null, 'jawaban' => []]);
})->with([
    'tanpa tanggal' => ['', true, 'kertasTanggal'],
    // Lolos aturan "tidak setelah hari ini", jadi hanya pemeriksaan format yang menolaknya.
    'format tanggal salah' => ['01/02/2026', true, 'kertasTanggal'],
    'tanggal besok' => ['2026-03-08', true, 'kertasTanggal'],
    'tanpa pernyataan' => ['2026-03-07', false, 'kertasPernyataan'],
]);

it('halaman yang dibuka sebelum draf petugas tidak bisa menyetujui jawaban yang belum tampil', function () {
    [$user, $asesmen, $kuk] = asesiSiap();
    // Peserta membuka formulir yang masih kosong, lalu petugas menyimpan draf di perangkat lain.
    $tabPeserta = formApl02($user, $asesmen);
    isiJawaban(formApl02(petugas('admin', 'Admin CONTOH'), $asesmen), $kuk, 'BK')->call('simpanDraf');
    $sebelum = keadaan($asesmen);

    $this->actingAs($user);
    $tabPeserta->set("pilihanKuk.{$kuk[0]}", 'K')->call('simpan')
        ->assertHasErrors('simpan')->assertDispatched('toast-error')->assertNotDispatched('toast-success');
    expect(keadaan($asesmen))->toBe($sebelum);

    // Sesudah dimuat ulang, semua jawaban tampil dan boleh dikirim.
    formApl02($user, $asesmen)->call('simpan')->assertHasNoErrors();
    expect(keadaan($asesmen)['setuju'])->not->toBeNull();
});

it('jawaban baru dari petugas menggugurkan persetujuan, lewat draf maupun kertas', function (string $tindakan) {
    [$user, $asesmen, $kuk] = asesiSiap();
    // Peserta mengirim satu KUK saja; petugas lalu mengisi KUK kedua (baris baru).
    formApl02($user, $asesmen)->set("pilihanKuk.{$kuk[0]}", 'K')->call('simpan')->assertHasNoErrors();
    $staf = petugas('admin', 'Admin CONTOH');

    formApl02($staf, $asesmen)->set("pilihanKuk.{$kuk[1]}", 'K')
        ->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)
        ->call($tindakan)->assertHasNoErrors();

    expect(keadaan($asesmen)['setuju'])->toBeNull()
        ->and(blokAsesi(apl02($this, $staf, $asesmen)))->not->toContain('<img');
})->with(['simpanDraf', 'simpanKertas']);

it('mengubah jawaban lewat persetujuan kertas membuang tanda tangan peserta', function () {
    [$user, $asesmen, $kuk] = asesiSiap();
    isiJawaban(formApl02($user, $asesmen), $kuk)->call('simpan');
    $staf = petugas('admin', 'Admin CONTOH');

    formApl02($staf, $asesmen)->set("pilihanKuk.{$kuk[0]}", 'BK')
        ->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)
        ->call('simpanKertas')->assertHasNoErrors()->assertSet('kertasPernyataan', false);

    expect(keadaan($asesmen))->toMatchArray(['setuju' => null, 'oleh' => $staf->id])
        ->and(blokAsesi(apl02($this, $staf, $asesmen)))->toContain('berkas fisik')->not->toContain('<img');
});

it('staf melihat persetujuan kertas yang ada dan diberi tahu bila digugurkan', function () {
    [, $asesmen, $kuk] = asesiSiap();
    $staf = petugas('admin', 'Admin Pencatat CONTOH');
    isiJawaban(formApl02($staf, $asesmen), $kuk)
        ->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)->call('simpanKertas');

    formApl02($staf, $asesmen)
        ->assertSee('Admin Pencatat CONTOH')
        ->assertSee('persetujuan itu dikosongkan')
        ->assertSeeHtml('wire:submit.prevent="simpanDraf"')
        ->assertSeeHtml('wire:click="simpanKertas"')
        ->set("pilihanKuk.{$kuk[0]}", 'BK')
        ->call('simpanDraf')
        ->assertDispatched('toast-success', message: 'Draf tersimpan. Persetujuan sebelumnya dikosongkan karena jawaban berubah.')
        ->assertDontSee('persetujuan itu dikosongkan');
});

it('staf yang juga peserta diperlakukan sebagai pemilik, bukan pencatat kertas', function () {
    $staf = petugas('admin', 'Admin Peserta CONTOH', 5);
    $asesmen = asesmenUntuk($staf, skemaBerKuk());

    formApl02($staf, $asesmen)
        ->assertSeeHtml('wire:submit.prevent="simpan"')
        ->assertDontSee('Persetujuan di kertas')
        ->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)
        ->call('simpanKertas')->assertForbidden();

    expect(keadaan($asesmen)['kertas'])->toBeNull();
});

it('8. persetujuan di kertas yang lengkap mencatat staf dan mengizinkan review', function () {
    [, $asesmen, $kuk] = asesiSiap();
    $staf = petugas('asesor', 'Asesor Pencatat CONTOH');
    $this->travelTo('2026-03-07 09:00:00');

    isiJawaban(formApl02($staf, $asesmen), $kuk)
        ->set('kertasTanggal', '2026-03-07')->set('kertasPernyataan', true)
        ->call('simpanKertas')->assertHasNoErrors()->assertDispatched('toast-success');

    expect(keadaan($asesmen))->toBe(['setuju' => null, 'kertas' => '2026-03-07', 'oleh' => $staf->id, 'jawaban' => ['K', 'K']])
        ->and($asesmen->fresh()->kertas_dicatat_at->toDateTimeString())->toBe('2026-03-07 09:00:00');

    $this->actingAs($staf);
    $this->get('/admin/apl-02')->assertOk()->assertSee('Persetujuan di kertas');
    $this->get("/admin/apl-02/{$asesmen->id}")->assertOk()
        ->assertSee('Persetujuan di kertas')
        ->assertSee('Asesor Pencatat CONTOH')
        ->assertDontSee('Belum Submit');

    expect(cobaReview($this, $staf, $asesmen))->toBeTrue();
    $this->get("/admin/apl-02/{$asesmen->id}")->assertOk()->assertDontSee(route('asesmen.apl02', $asesmen->id), false);
});

it('9. persetujuan peserta tidak diganti pernyataan kertas tanpa perubahan jawaban', function () {
    [$user, $asesmen, $kuk] = asesiSiap();
    isiJawaban(formApl02($user, $asesmen), $kuk)->call('simpan');
    $sebelum = keadaan($asesmen);

    formApl02(petugas('admin', 'Admin CONTOH'), $asesmen)
        ->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)
        ->call('simpanKertas')
        ->assertHasErrors('simpan')
        ->assertDispatched('toast-error')
        ->assertSee('persetujuannya tidak diganti');

    expect(keadaan($asesmen))->toBe($sebelum);
});

it('10. peserta yang mengirim sesudah persetujuan kertas menggantikannya', function () {
    [$user, $asesmen, $kuk] = asesiSiap();
    isiJawaban(formApl02(petugas('admin', 'Admin CONTOH'), $asesmen), $kuk)
        ->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)->call('simpanKertas');

    formApl02($user, $asesmen)->assertSee('Persetujuan Anda pada berkas fisik')->call('simpan')->assertHasNoErrors();

    $baru = $asesmen->fresh();
    expect($baru->tgl_asesi_setuju)->not->toBeNull()
        ->and($baru->only('kertas_tanggal', 'kertas_dicatat_oleh', 'kertas_dicatat_at'))
        ->toBe(['kertas_tanggal' => null, 'kertas_dicatat_oleh' => null, 'kertas_dicatat_at' => null]);
});

it('11. sesudah di-review asesor semua tindakan simpan ditolak', function (string $tindakan) {
    [$user, $asesmen, $kuk] = asesiSiap();
    $pengirim = $tindakan === 'simpan' ? $user : petugas('admin', 'Admin CONTOH');
    // Komponen dibuka sebelum review, seperti tab yang dibiarkan terbuka.
    $komponen = isiJawaban(formApl02($pengirim, $asesmen), $kuk, 'BK')
        ->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true);
    $asesmen->update(['tgl_asesor_setuju' => now(), 'hasil_asesmen' => 'kompeten']);
    $sebelum = keadaan($asesmen);

    $komponen->call($tindakan)->assertDispatched('toast-error')->assertHasErrors('simpan');

    expect(keadaan($asesmen))->toBe($sebelum)->and(AsesmenDetailKuk::count())->toBe(0);
})->with(['simpan', 'simpanDraf', 'simpanKertas']);

it('12. filter submit mencakup persetujuan di kertas tanpa melonggarkan pencarian', function () {
    // Kata carinya sengaja tidak mungkin muncul pada nama atau email acak buatan Faker.
    [, $kirim] = asesiSiap('Zzq Kirim CONTOH');
    [, $kertas] = asesiSiap('Zzq Kertas CONTOH');
    [, $belum] = asesiSiap('Zzw Belum CONTOH');
    $kirim->update(['tgl_asesi_setuju' => now()]);
    $kertas->update(['kertas_tanggal' => now()]);
    $this->actingAs(peserta('asesor'));

    $hasil = fn (string $query) => $this->get('/admin/apl-02?'.$query)->assertOk()
        ->viewData('asesmens')->pluck('id')->sort()->values()->all();

    expect($hasil('submission=submitted'))->toBe([$kirim->id, $kertas->id])
        ->and($hasil('submission=pending'))->toBe([$belum->id])
        ->and($hasil('submission=submitted&search=Zzq+Kertas'))->toBe([$kertas->id])
        ->and($hasil('submission=submitted&search=Zzq+Kirim'))->toBe([$kirim->id])
        ->and($hasil('submission=submitted&search=Zzw'))->toBe([])
        ->and($hasil('submission=pending&search=Zzq'))->toBe([]);
});

it('13. staf membuka APL-02 untuk peserta diterima yang belum punya asesmen', function () {
    $user = peserta();
    UserData::create(['user_id' => $user->id, 'nama' => 'Belum Login CONTOH', 'nik' => '9999999999999999']);
    $diterima = DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => skemaBerKuk('Skema Diterima CONTOH')->id, 'tujuan' => 'x', 'status' => 'diterima']);
    $belum = DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => skema('Skema Belum CONTOH')->id, 'tujuan' => 'x', 'status' => 'daftar']);
    $this->actingAs(petugas('asesor', 'Asesor CONTOH'));

    $this->get('/admin/apl-02')->assertOk()
        ->assertSee('Belum Login CONTOH')
        ->assertSee(route('admin.apl02.isi', $diterima->id), false)
        ->assertDontSee(route('admin.apl02.isi', $belum->id), false)
        ->assertDontSee('9999999999999999');

    $this->post("/admin/apl-02/isi/{$belum->id}")->assertSessionHas('error');
    expect(Asesmen::count())->toBe(0);

    $this->post("/admin/apl-02/isi/{$diterima->id}")->assertRedirect(route('asesmen.apl02', Asesmen::sole()->id));
    $this->post("/admin/apl-02/isi/{$diterima->id}")->assertRedirect(route('asesmen.apl02', Asesmen::sole()->id));
    expect(Asesmen::count())->toBe(1)
        ->and(Asesmen::sole()->only('user_id', 'schema_id', 'status'))
        ->toBe(['user_id' => $user->id, 'schema_id' => $diterima->schema_id, 'status' => 'pra-asesmen']);

    $this->get('/admin/apl-02')->assertOk()->assertDontSee(route('admin.apl02.isi', $diterima->id), false);
    $this->get('/admin/apl-02/'.Asesmen::sole()->id)->assertOk()->assertSee(route('asesmen.apl02', Asesmen::sole()->id), false);
    $this->actingAs($user)->post("/admin/apl-02/isi/{$diterima->id}")->assertForbidden();
});

// Halaman usang: isi formulir atau persetujuannya berubah sesudah halaman dibuka.

it('halaman petugas yang usang tidak bisa menimpa kiriman peserta', function (string $tindakan) {
    [$user, $asesmen, $kuk] = asesiSiap();
    $staf = petugas('admin', 'Admin CONTOH');
    isiJawaban(formApl02($staf, $asesmen), $kuk)->call('simpanDraf');
    // Halaman petugas kedua dibuka lalu dibiarkan; sementara itu peserta mengubah dan mengirim.
    $tabStaf = formApl02($staf, $asesmen);
    isiJawaban(formApl02($user, $asesmen), $kuk, 'BK')->call('simpan')->assertHasNoErrors();
    $sebelum = keadaan($asesmen);

    $this->actingAs($staf);
    $tabStaf->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)
        ->call($tindakan)
        ->assertHasErrors('simpan')->assertDispatched('toast-error')->assertNotDispatched('toast-success')
        // Ditolak lagi selama halaman belum dimuat ulang.
        ->call($tindakan)->assertHasErrors('simpan');

    expect(keadaan($asesmen))->toBe($sebelum)
        ->and($sebelum['setuju'])->not->toBeNull()
        ->and($sebelum['jawaban'])->toBe(['BK', 'BK']);
})->with(['simpanDraf', 'simpanKertas']);

it('bukti yang berubah tanpa perubahan K/BK juga membuat halaman usang', function (string $tindakan) {
    $this->travelTo('2026-03-07 09:00:00'); // waktu persetujuan sama, jadi hanya bukti yang berbeda
    [$user, $asesmen, $kuk] = asesiSiap();
    isiJawaban(formApl02($user, $asesmen), $kuk)->call('simpan');
    $staf = petugas('admin', 'Admin CONTOH');
    $tabStaf = formApl02($staf, $asesmen);
    formApl02($user, $asesmen)->set("buktiKuk.{$kuk[0]}", 'Bukti peserta CONTOH')->call('simpan')->assertHasNoErrors();

    $this->actingAs($staf);
    $tabStaf->set('kertasTanggal', '2026-03-07')->set('kertasPernyataan', true)
        ->call($tindakan)->assertHasErrors('simpan');

    expect(AsesmenDetailKuk::where('kriteria_unjuk_kerja_id', $kuk[0])->value('bukti_pendukung'))->toBe('Bukti peserta CONTOH')
        ->and(keadaan($asesmen)['setuju'])->toBe('2026-03-07 09:00:00');
})->with(['simpanDraf', 'simpanKertas']);

it('persetujuan kertas yang dicatat petugas lain juga membuat halaman usang', function () {
    [, $asesmen, $kuk] = asesiSiap();
    $satu = petugas('admin', 'Admin Satu CONTOH');
    $dua = petugas('asesor', 'Asesor Dua CONTOH');
    isiJawaban(formApl02($satu, $asesmen), $kuk)->call('simpanDraf');
    $tabSatu = formApl02($satu, $asesmen);
    formApl02($dua, $asesmen)->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)
        ->call('simpanKertas')->assertHasNoErrors();
    $sebelum = keadaan($asesmen);

    $this->actingAs($satu);
    $tabSatu->set("pilihanKuk.{$kuk[0]}", 'BK')->call('simpanDraf')->assertHasErrors('simpan');

    expect(keadaan($asesmen))->toBe($sebelum)->and($sebelum['oleh'])->toBe($dua->id);
});

it('pilihan K/BK yang berubah saja sudah membuat halaman usang', function () {
    [, $asesmen, $kuk] = asesiSiap();
    $satu = petugas('admin', 'Admin Satu CONTOH');
    isiJawaban(formApl02($satu, $asesmen), $kuk)->call('simpanDraf');
    $tabSatu = formApl02($satu, $asesmen);
    // Tanpa persetujuan dan tanpa bukti: hanya pilihan yang berbeda.
    formApl02(petugas('asesor', 'Asesor Dua CONTOH'), $asesmen)
        ->set("pilihanKuk.{$kuk[0]}", 'BK')->call('simpanDraf')->assertHasNoErrors();

    $this->actingAs($satu);
    $tabSatu->call('simpanDraf')->assertHasErrors('simpan');

    expect(keadaan($asesmen)['jawaban'])->toBe(['BK', 'K']);
});

it('kiriman peserta tanpa perubahan jawaban juga membuat halaman petugas usang', function () {
    [$user, $asesmen, $kuk] = asesiSiap();
    $staf = petugas('admin', 'Admin CONTOH');
    isiJawaban(formApl02($staf, $asesmen), $kuk)->call('simpanDraf');
    $tabStaf = formApl02($staf, $asesmen);
    // Peserta menyetujui apa adanya: satu-satunya yang berubah adalah persetujuannya.
    formApl02($user, $asesmen)->call('simpan')->assertHasNoErrors();
    $sebelum = keadaan($asesmen);

    $this->actingAs($staf);
    $tabStaf->set("pilihanKuk.{$kuk[0]}", 'BK')->call('simpanDraf')->assertHasErrors('simpan');

    expect(keadaan($asesmen))->toBe($sebelum)->and($sebelum['setuju'])->not->toBeNull();
});

it('peserta tidak bisa mengirim dari halaman lama bila petugas mengubah jawaban atau bukti', function (string $isian, string $nilai) {
    [$user, $asesmen, $kuk] = asesiSiap();
    $staf = petugas('admin', 'Admin CONTOH');
    isiJawaban(formApl02($staf, $asesmen), $kuk)->call('simpanDraf');
    $tabPeserta = formApl02($user, $asesmen);
    formApl02($staf, $asesmen)->set("{$isian}.{$kuk[0]}", $nilai)->call('simpanDraf')->assertHasNoErrors();

    $this->actingAs($user);
    $tabPeserta->call('simpan')->assertHasErrors('simpan');

    expect(keadaan($asesmen)['setuju'])->toBeNull();
})->with([
    'pilihan diubah' => ['pilihanKuk', 'BK'],
    'bukti diubah' => ['buktiKuk', 'Bukti petugas CONTOH'],
]);

it('menyimpan berturut-turut dari halaman yang sama tetap bisa', function () {
    [$user, $asesmen, $kuk] = asesiSiap();

    isiJawaban(formApl02(petugas('admin', 'Admin CONTOH'), $asesmen), $kuk)
        ->call('simpanDraf')->assertHasNoErrors()
        ->set("pilihanKuk.{$kuk[0]}", 'BK')->call('simpanDraf')->assertHasNoErrors()
        ->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)
        ->call('simpanKertas')->assertHasNoErrors()
        ->set('kertasPernyataan', true)->call('simpanKertas')->assertHasNoErrors()
        ->set("buktiKuk.{$kuk[1]}", 'Bukti CONTOH')->call('simpanDraf')->assertHasNoErrors()
        ->call('simpanDraf')->assertHasNoErrors();

    formApl02($user, $asesmen)
        ->call('simpan')->assertHasNoErrors()
        ->set("pilihanKuk.{$kuk[1]}", 'BK')->call('simpan')->assertHasNoErrors()->assertDispatched('toast-success');

    expect(keadaan($asesmen)['jawaban'])->toBe(['BK', 'BK'])
        ->and(keadaan($asesmen)['setuju'])->not->toBeNull();
});
