<?php

use App\Livewire\Asesmen\AsesmenForm;
use App\Models\Asesmen;
use App\Models\AsesmenDetailKuk;
use App\Models\DataSertifikasi;
use App\Models\User;
use App\Models\UserData;
use Livewire\Livewire;

/**
 * Paket 16: pengisian staf, persetujuan kertas, dan review APL-02 ditolak bila pendaftaran tidak lagi
 * diterima (K1); review dikunci per baris dan dijaga dari halaman usang; asesor boleh menilai APL-02
 * yang ia isikan sendiri (K2). Nomor test mengikuti instruksi. Seluruh data rekaan (CONTOH).
 */
const PR_PESAN_ISI = 'Pendaftaran peserta ini tidak lagi berstatus diterima. APL-02 tidak dapat diisi atau diubah.';
const PR_PESAN_REVIEW = 'Pendaftaran peserta ini tidak lagi berstatus diterima. Review tidak dapat disimpan.';
const PR_PESAN_USANG = 'Isian, persetujuan, atau review APL-02 ini sudah berubah sejak halaman dibuka. Muat ulang halaman, periksa kembali, lalu simpan review lagi.';

/** Dua status selain "diterima". */
function prStatusLain(): array
{
    return array_values(array_diff(DataSertifikasi::STATUSES, ['diterima']));
}

/** @return array{0: User, 1: Asesmen, 2: array<int, int>} peserta diterima, asesmennya, dan ID KUK */
function prSiap(): array
{
    $user = peserta();
    UserData::create(['user_id' => $user->id, 'nama' => 'Peserta CONTOH']);
    $skema = skemaBerKuk();

    return [$user, asesmenUntuk($user, $skema), kukDari($skema)];
}

function prForm(User $sebagai, Asesmen $asesmen)
{
    return Livewire::actingAs($sebagai)->test(AsesmenForm::class, ['asesmen_id' => $asesmen->id]);
}

function prIsi($komponen, array $kuk, string $nilai = 'K')
{
    foreach ($kuk as $id) {
        $komponen->set("pilihanKuk.{$id}", $nilai);
    }

    return $komponen;
}

/** Ubah status pendaftaran seperti yang dilakukan admin. */
function prStatus(Asesmen $asesmen, string $status): void
{
    DataSertifikasi::where(['user_id' => $asesmen->user_id, 'schema_id' => $asesmen->schema_id])->update(['status' => $status]);
}

function prKeadaan(Asesmen $asesmen): array
{
    $baru = $asesmen->fresh();

    return [
        'setuju' => $baru->tgl_asesi_setuju?->toDateTimeString(),
        'kertas' => $baru->kertas_tanggal?->toDateString(),
        'oleh' => $baru->kertas_dicatat_oleh,
        'hasil' => $baru->hasil_asesmen,
        'asesor' => $baru->asesor_id,
        'tglAsesor' => $baru->tgl_asesor_setuju?->toDateTimeString(),
        'catatan' => $baru->catatan_asesor,
        'jawaban' => AsesmenDetailKuk::where('asesmen_id', $asesmen->id)->orderBy('id')
            ->get(['status_kompeten', 'bukti_pendukung'])->map->only('status_kompeten', 'bukti_pendukung')->all(),
    ];
}

/** Sidik yang dikirim halaman review kepada asesor, persis seperti yang tampil di browser. */
function prSidikHalaman($test, User $asesor, Asesmen $asesmen): string
{
    $html = $test->actingAs($asesor)->get("/admin/apl-02/{$asesmen->id}")->assertOk()->getContent();
    preg_match('/<input type="hidden" name="sidik" value="([0-9a-f]{64})"/', $html, $cocok);
    expect($cocok)->not->toBeEmpty('halaman review tidak mengirim sidik');

    return $cocok[1];
}

function prReview($test, User $asesor, Asesmen $asesmen, ?string $sidik, array $ubah = [])
{
    $data = $ubah + ['hasil_asesmen' => 'kompeten', 'catatan_asesor' => 'Catatan CONTOH'];
    if ($sidik !== null) {
        $data['sidik'] = $sidik;
    }

    return $test->actingAs($asesor)->patch("/admin/apl-02/{$asesmen->id}", $data);
}

/** Tombol (button) yang teksnya memuat $teks, atau null. */
function prTombol(string $html, string $teks): ?DOMElement
{
    $dom = new DOMDocument;
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
    libxml_clear_errors();

    foreach ((new DOMXPath($dom))->query('//button') as $tombol) {
        if (str_contains(preg_replace('/\s+/', ' ', $tombol->textContent), $teks)) {
            return $tombol;
        }
    }

    return null;
}

/** Elemen dengan id tertentu, atau null. */
function prElemen(string $html, string $id): ?DOMElement
{
    $dom = new DOMDocument;
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
    libxml_clear_errors();

    return $dom->getElementById($id);
}

/** Jumlah elemen yang cocok dengan ekspresi XPath. */
function prHitung(string $html, string $xpath): int
{
    $dom = new DOMDocument;
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
    libxml_clear_errors();

    return (new DOMXPath($dom))->query($xpath)->length;
}

it('1. staf tidak bisa menyimpan draf bila pendaftaran tidak lagi diterima', function (string $status) {
    [, $asesmen, $kuk] = prSiap();
    prStatus($asesmen, $status);
    $sebelum = prKeadaan($asesmen);

    prIsi(prForm(petugas('admin', 'Admin CONTOH'), $asesmen), $kuk)
        ->call('simpanDraf')->assertHasErrors('simpan')->assertSee(PR_PESAN_ISI)->assertDispatched('toast-error');

    expect(prKeadaan($asesmen))->toBe($sebelum)->and($sebelum['jawaban'])->toBe([]);
})->with(fn () => prStatusLain());

it('2. staf tidak bisa mencatat persetujuan kertas bila pendaftaran tidak lagi diterima', function (string $status) {
    [, $asesmen, $kuk] = prSiap();
    prStatus($asesmen, $status);
    $sebelum = prKeadaan($asesmen);

    prIsi(prForm(petugas('asesor', 'Asesor CONTOH'), $asesmen), $kuk)
        ->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)
        ->call('simpanKertas')->assertHasErrors('simpan')->assertSee(PR_PESAN_ISI);

    expect(prKeadaan($asesmen))->toBe($sebelum)->and($sebelum['kertas'])->toBeNull()->and($sebelum['oleh'])->toBeNull();
})->with(fn () => prStatusLain());

it('3. halaman staf yang dibuka saat diterima ditolak sesudah statusnya diubah admin', function (string $tindakan, string $status) {
    [, $asesmen, $kuk] = prSiap();
    $staf = petugas('admin', 'Admin CONTOH');
    $tab = prIsi(prForm($staf, $asesmen), $kuk);
    prStatus($asesmen, $status);
    $sebelum = prKeadaan($asesmen);

    $this->actingAs($staf);
    $tab->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)
        ->call($tindakan)->assertHasErrors('simpan')->assertSee(PR_PESAN_ISI);

    expect(prKeadaan($asesmen))->toBe($sebelum)->and($sebelum['jawaban'])->toBe([]);
})->with(['simpanDraf', 'simpanKertas'])->with(fn () => prStatusLain());

it('4. peserta tidak bisa mengirim dari halaman yang dibuka sebelum statusnya berubah', function (string $status) {
    [$user, $asesmen, $kuk] = prSiap();
    $tab = prIsi(prForm($user, $asesmen), $kuk);
    prStatus($asesmen, $status);
    $sebelum = prKeadaan($asesmen);

    $this->actingAs($user);
    $tab->call('simpan')->assertForbidden();

    expect(prKeadaan($asesmen))->toBe($sebelum)->and($sebelum['setuju'])->toBeNull();
})->with(fn () => prStatusLain());

it('4b. pemeriksaan kedua di dalam kunci menolak pemilik yang juga staf', function (string $status) {
    // Staf yang memiliki asesmen diperlakukan sebagai peserta; hak aksesnya lolos, jadi hanya kunci yang menolak.
    $staf = petugas('admin', 'Admin Peserta CONTOH');
    $skema = skemaBerKuk();
    $asesmen = asesmenUntuk($staf, $skema);
    $tab = prIsi(prForm($staf, $asesmen), kukDari($skema));
    prStatus($asesmen, $status);
    $sebelum = prKeadaan($asesmen);

    $tab->call('simpan')->assertHasErrors('simpan')->assertSee(PR_PESAN_ISI);

    expect(prKeadaan($asesmen))->toBe($sebelum)->and($sebelum['setuju'])->toBeNull();
})->with(fn () => prStatusLain());

it('5. staf tetap bisa membuka APL-02, review, dan PDF; peringatan tampil dan tombol simpan mati', function (string $status) {
    // Peserta sudah mengirim, supaya formulir review hanya mati karena status pendaftarannya.
    [$user, $asesmen, $kuk] = prSiap();
    prIsi(prForm($user, $asesmen), $kuk)->call('simpan')->assertHasNoErrors();
    $staf = petugas('admin', 'Admin CONTOH');
    prStatus($asesmen, $status);

    $form = $this->actingAs($staf)->get("/asesmen/{$asesmen->id}/apl02")->assertOk()->assertSee('tidak lagi berstatus diterima');
    expect(prTombol($form->getContent(), 'Simpan draf untuk peserta')?->hasAttribute('disabled'))->toBeTrue()
        ->and(prTombol($form->getContent(), 'Simpan dan catat persetujuan di kertas')?->hasAttribute('disabled'))->toBeTrue()
        ->and(prElemen($form->getContent(), 'kertasTanggal')?->hasAttribute('disabled'))->toBeTrue()
        ->and(prElemen($form->getContent(), 'kertasPernyataan')?->hasAttribute('disabled'))->toBeTrue();
    // Isian K/BK dan kotak bukti ikut mati, supaya staf tidak mengetik sesuatu yang tidak bisa disimpan.
    expect(prHitung($form->getContent(), "//input[@type='radio'][not(@disabled)]"))->toBe(0)
        ->and(prHitung($form->getContent(), "//input[@type='radio']"))->toBe(4)
        ->and(prHitung($form->getContent(), '//textarea[not(@disabled)]'))->toBe(0);
    // Livewire mencabut atribut disabled sesudah permintaan selesai bila tombol memakai wire:loading.attr.
    foreach (['Simpan draf untuk peserta', 'Simpan dan catat persetujuan di kertas'] as $teks) {
        expect(prTombol($form->getContent(), $teks)?->hasAttribute('wire:loading.attr'))->toBeFalse($teks);
    }

    $review = $this->get("/admin/apl-02/{$asesmen->id}")->assertOk()->assertSee('Jawaban dan PDF tetap bisa dilihat')
        ->assertDontSee(route('asesmen.apl02', $asesmen->id), false);
    expect(prTombol($review->getContent(), 'Isi APL-02')?->hasAttribute('disabled'))->toBeTrue()
        ->and(prTombol($review->getContent(), 'Simpan Keputusan')?->hasAttribute('disabled'))->toBeTrue();
    foreach (['hasil_kompeten', 'hasil_belum_kompeten', 'catatan_asesor'] as $id) {
        expect(prElemen($review->getContent(), $id)?->hasAttribute('disabled'))->toBeTrue($id);
    }

    expect(apl02($this, $staf, $asesmen))->toContain('Peserta CONTOH');
})->with(fn () => prStatusLain());

it('5b. pendaftaran diterima: tombol simpan, Isi APL-02, dan sidik review tersedia', function () {
    [$user, $asesmen, $kuk] = prSiap();
    prIsi(prForm($user, $asesmen), $kuk)->call('simpan')->assertHasNoErrors();
    $staf = petugas('admin', 'Admin CONTOH');

    $form = $this->actingAs($staf)->get("/asesmen/{$asesmen->id}/apl02")->assertOk()->assertDontSee('tidak lagi berstatus diterima');
    expect(prTombol($form->getContent(), 'Simpan draf untuk peserta')?->hasAttribute('disabled'))->toBeFalse()
        ->and(prTombol($form->getContent(), 'Simpan dan catat persetujuan di kertas')?->hasAttribute('disabled'))->toBeFalse()
        ->and(prElemen($form->getContent(), 'kertasTanggal')?->hasAttribute('disabled'))->toBeFalse()
        ->and(prElemen($form->getContent(), 'kertasPernyataan')?->hasAttribute('disabled'))->toBeFalse();
    foreach (['Simpan draf untuk peserta', 'Simpan dan catat persetujuan di kertas'] as $teks) {
        expect(prTombol($form->getContent(), $teks)?->hasAttribute('wire:loading.attr'))->toBeTrue($teks);
    }
    expect(prHitung($form->getContent(), "//input[@type='radio'][not(@disabled)]"))->toBe(4)
        ->and(prHitung($form->getContent(), '//textarea[not(@disabled)]'))->toBe(2);

    $review = $this->get("/admin/apl-02/{$asesmen->id}")->assertOk()->assertDontSee('tidak lagi berstatus diterima')
        ->assertDontSee('Jawaban dan PDF tetap bisa dilihat')->assertSee(route('asesmen.apl02', $asesmen->id), false);
    foreach (['hasil_kompeten', 'hasil_belum_kompeten', 'catatan_asesor'] as $id) {
        expect(prElemen($review->getContent(), $id)?->hasAttribute('disabled'))->toBeFalse($id);
    }
    // Klik ganda membawa sidik lama dan tampak gagal padahal review sudah tersimpan; tombol dimatikan saat dikirim.
    expect(prElemen($review->getContent(), 'form-review')?->hasAttribute('onsubmit'))->toBeTrue()
        ->and(prTombol($review->getContent(), 'Simpan Keputusan')?->hasAttribute('disabled'))->toBeFalse()
        ->and(prSidikHalaman($this, $staf, $asesmen))->toBe($asesmen->fresh()->sidikReview());
});

it('5c. pemilik yang juga staf melihat tombol kirim mati bila pendaftaran tidak lagi diterima', function () {
    $staf = petugas('admin', 'Admin Peserta CONTOH');
    $asesmen = asesmenUntuk($staf, skemaBerKuk());
    $html = $this->actingAs($staf)->get("/asesmen/{$asesmen->id}/apl02")->assertOk()->getContent();
    expect(prTombol($html, 'Simpan & Kirim APL-02')?->hasAttribute('disabled'))->toBeFalse()
        ->and(prTombol($html, 'Simpan & Kirim APL-02')?->hasAttribute('wire:loading.attr'))->toBeTrue();

    prStatus($asesmen, 'daftar');
    $html = $this->get("/asesmen/{$asesmen->id}/apl02")->assertOk()->assertSee('tidak lagi berstatus diterima')->getContent();
    expect(prTombol($html, 'Simpan & Kirim APL-02')?->hasAttribute('disabled'))->toBeTrue()
        ->and(prTombol($html, 'Simpan & Kirim APL-02')?->hasAttribute('wire:loading.attr'))->toBeFalse();
});

it('6. review ditolak bila pendaftaran tidak lagi diterima, dan catatan kembali ke formulir', function (string $status) {
    [$user, $asesmen, $kuk] = prSiap();
    prIsi(prForm($user, $asesmen), $kuk)->call('simpan')->assertHasNoErrors();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    $sidik = prSidikHalaman($this, $asesor, $asesmen);
    prStatus($asesmen, $status);
    $sebelum = prKeadaan($asesmen);
    $catatan = 'Catatan panjang CONTOH yang tidak boleh hilang';

    prReview($this, $asesor, $asesmen, $sidik, ['catatan_asesor' => $catatan])
        ->assertRedirect(route('admin.apl02.show', $asesmen))
        ->assertSessionHas('error', PR_PESAN_REVIEW)
        ->assertSessionHasInput('catatan_asesor', $catatan);

    expect(prKeadaan($asesmen))->toBe($sebelum)
        ->and($sebelum['hasil'])->toBeNull()->and($sebelum['asesor'])->toBeNull()->and($sebelum['tglAsesor'])->toBeNull();
    $this->get("/admin/apl-02/{$asesmen->id}")->assertOk()->assertSee($catatan);
})->with(fn () => prStatusLain());

it('7. review dengan sidik lama ditolak sesudah peserta mengirim ulang jawaban yang berbeda', function () {
    [$user, $asesmen, $kuk] = prSiap();
    prIsi(prForm($user, $asesmen), $kuk)->call('simpan')->assertHasNoErrors();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    $sidikLama = prSidikHalaman($this, $asesor, $asesmen);

    prForm($user, $asesmen)->set("pilihanKuk.{$kuk[0]}", 'BK')->call('simpan')->assertHasNoErrors();
    $sebelum = prKeadaan($asesmen);

    prReview($this, $asesor, $asesmen, $sidikLama)
        ->assertRedirect(route('admin.apl02.show', $asesmen))
        ->assertSessionHas('error', PR_PESAN_USANG);

    expect(prKeadaan($asesmen))->toBe($sebelum)->and($sebelum['hasil'])->toBeNull()
        ->and($sebelum['jawaban'][0]['status_kompeten'])->toBe('BK');

    // Sesudah memuat ulang halaman, asesor bisa menilai jawaban yang kini ia lihat.
    prReview($this, $asesor, $asesmen, prSidikHalaman($this, $asesor, $asesmen))->assertSessionHas('success');
    expect($asesmen->fresh()->hasil_asesmen)->toBe('kompeten');
});

it('8. dua asesor membuka halaman yang sama: yang menyimpan kedua ditolak dan review pertama tetap', function () {
    [$user, $asesmen, $kuk] = prSiap();
    prIsi(prForm($user, $asesmen), $kuk)->call('simpan')->assertHasNoErrors();
    $a = petugas('asesor', 'Asesor A CONTOH');
    $b = petugas('asesor', 'Asesor B CONTOH');
    $sidikA = prSidikHalaman($this, $a, $asesmen);
    $sidikB = prSidikHalaman($this, $b, $asesmen);
    expect($sidikB)->toBe($sidikA);

    prReview($this, $a, $asesmen, $sidikA, ['hasil_asesmen' => 'kompeten', 'catatan_asesor' => 'Dari A'])->assertSessionHas('success');
    $sesudahA = prKeadaan($asesmen);

    prReview($this, $b, $asesmen, $sidikB, ['hasil_asesmen' => 'belum_kompeten', 'catatan_asesor' => 'Dari B'])
        ->assertSessionHas('error', PR_PESAN_USANG);

    expect(prKeadaan($asesmen))->toBe($sesudahA)
        ->and($sesudahA['hasil'])->toBe('kompeten')->and($sesudahA['asesor'])->toBe($a->id)->and($sesudahA['catatan'])->toBe('Dari A');
});

it('9. asesor yang menyimpan draf boleh me-review sesudah peserta mengirim (K2)', function () {
    [$user, $asesmen, $kuk] = prSiap();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    prIsi(prForm($asesor, $asesmen), $kuk)->call('simpanDraf')->assertHasNoErrors();
    prForm($user, $asesmen)->call('simpan')->assertHasNoErrors();

    prReview($this, $asesor, $asesmen, prSidikHalaman($this, $asesor, $asesmen))->assertSessionHas('success');

    expect(prKeadaan($asesmen))->toMatchArray(['hasil' => 'kompeten', 'asesor' => $asesor->id]);
});

it('10. asesor yang mencatat persetujuan kertas boleh me-review (K2)', function (string $peran) {
    [, $asesmen, $kuk] = prSiap();
    $staf = petugas($peran, 'Staf CONTOH');
    prIsi(prForm($staf, $asesmen), $kuk)
        ->set('kertasTanggal', now()->toDateString())->set('kertasPernyataan', true)
        ->call('simpanKertas')->assertHasNoErrors();
    expect($asesmen->fresh()->kertas_dicatat_oleh)->toBe($staf->id);

    prReview($this, $staf, $asesmen, prSidikHalaman($this, $staf, $asesmen))->assertSessionHas('success');

    expect(prKeadaan($asesmen))->toMatchArray(['hasil' => 'kompeten', 'asesor' => $staf->id, 'oleh' => $staf->id]);
})->with(['asesor', 'admin', 'super-admin']);

it('11. review tanpa sidik, dengan sidik tidak sah, atau dengan sidik sembarang tidak menyimpan apa pun', function (?string $sidik, string $jenis) {
    [$user, $asesmen, $kuk] = prSiap();
    prIsi(prForm($user, $asesmen), $kuk)->call('simpan')->assertHasNoErrors();
    $sebelum = prKeadaan($asesmen);

    $respons = prReview($this, petugas('asesor', 'Asesor CONTOH'), $asesmen, $sidik)->assertStatus(302);

    $jenis === 'validasi'
        ? $respons->assertSessionHasErrors(['sidik' => 'Halaman review sudah usang. Muat ulang halaman, periksa kembali, lalu simpan review lagi.'])
        : $respons->assertSessionHas('error', PR_PESAN_USANG);
    expect(prKeadaan($asesmen))->toBe($sebelum)->and($sebelum['hasil'])->toBeNull();
})->with([
    'tanpa sidik' => [null, 'validasi'],
    'bukan hash' => ['abc', 'validasi'],
    'enam puluh empat karakter sembarang' => [str_repeat('a', 64), 'usang'],
]);

it('12. review dari halaman terbaru, lalu mengubah review dari halaman yang dimuat ulang, berhasil', function () {
    [$user, $asesmen, $kuk] = prSiap();
    prIsi(prForm($user, $asesmen), $kuk)->call('simpan')->assertHasNoErrors();
    $asesor = petugas('asesor', 'Asesor CONTOH');

    $pertama = prSidikHalaman($this, $asesor, $asesmen);
    prReview($this, $asesor, $asesmen, $pertama)->assertSessionHas('success');
    $kedua = prSidikHalaman($this, $asesor, $asesmen);
    expect($kedua)->not->toBe($pertama);

    prReview($this, $asesor, $asesmen, $kedua, ['hasil_asesmen' => 'belum_kompeten', 'catatan_asesor' => 'Direvisi CONTOH'])
        ->assertSessionHas('success');

    expect(prKeadaan($asesmen))->toMatchArray(['hasil' => 'belum_kompeten', 'catatan' => 'Direvisi CONTOH', 'asesor' => $asesor->id]);
});

it('13. review ditolak bila pendaftaran sudah tidak ada', function () {
    [$user, $asesmen, $kuk] = prSiap();
    prIsi(prForm($user, $asesmen), $kuk)->call('simpan')->assertHasNoErrors();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    $sidik = prSidikHalaman($this, $asesor, $asesmen);
    DataSertifikasi::where('user_id', $user->id)->delete();

    prReview($this, $asesor, $asesmen, $sidik)->assertSessionHas('error', PR_PESAN_REVIEW);

    expect($asesmen->fresh()->hasil_asesmen)->toBeNull();
});

it('14. pendaftaranMasihDiterima hanya benar untuk pendaftaran peserta dan skema yang sama berstatus diterima', function () {
    [$user, $asesmen] = prSiap();
    expect($asesmen->pendaftaranMasihDiterima())->toBeTrue();

    foreach (prStatusLain() as $status) {
        prStatus($asesmen, $status);
        expect($asesmen->pendaftaranMasihDiterima())->toBeFalse($status);
    }

    // Pendaftaran diterima milik peserta lain, atau untuk skema lain, tidak dihitung.
    prStatus($asesmen, 'daftar');
    DataSertifikasi::create(['user_id' => peserta()->id, 'schema_id' => $asesmen->schema_id, 'tujuan' => 'Sertifikasi', 'status' => 'diterima']);
    DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => skema('Skema Lain CONTOH')->id, 'tujuan' => 'Sertifikasi', 'status' => 'diterima']);
    expect($asesmen->pendaftaranMasihDiterima())->toBeFalse();

    prStatus($asesmen, 'diterima');
    expect($asesmen->pendaftaranMasihDiterima())->toBeTrue();
});

it('15. sidikIsian mengikuti isian dan persetujuan, sidikReview juga mengikuti review', function () {
    [, $asesmen, $kuk] = prSiap();
    $staf = petugas('asesor', 'Asesor CONTOH');
    $isian = fn () => $asesmen->fresh()->sidikIsian();
    $review = fn () => $asesmen->fresh()->sidikReview();

    // Kolom review: sidikReview berubah, sidikIsian tidak.
    foreach (['hasil_asesmen' => 'kompeten', 'catatan_asesor' => 'CONTOH', 'asesor_id' => $staf->id, 'tgl_asesor_setuju' => '2026-03-07 09:00:00'] as $kolom => $nilai) {
        [$isianAwal, $reviewAwal] = [$isian(), $review()];
        $asesmen->update([$kolom => $nilai]);
        expect($isian())->toBe($isianAwal, $kolom)->and($review())->not->toBe($reviewAwal, $kolom);
    }

    // Isian dan persetujuan: keduanya berubah.
    $perubahan = [
        'tgl_asesi_setuju' => fn () => $asesmen->update(['tgl_asesi_setuju' => '2026-03-07 09:00:00']),
        'kertas_tanggal' => fn () => $asesmen->update(['kertas_tanggal' => '2026-03-06']),
        'kertas_dicatat_oleh' => fn () => $asesmen->update(['kertas_dicatat_oleh' => $staf->id]),
        'kertas_dicatat_at' => fn () => $asesmen->update(['kertas_dicatat_at' => '2026-03-07 10:00:00']),
        'jawaban baru' => fn () => AsesmenDetailKuk::create(['asesmen_id' => $asesmen->id, 'kriteria_unjuk_kerja_id' => $kuk[0], 'status_kompeten' => 'K']),
        'jawaban diubah' => fn () => AsesmenDetailKuk::where('asesmen_id', $asesmen->id)->update(['status_kompeten' => 'BK']),
        'bukti diubah' => fn () => AsesmenDetailKuk::where('asesmen_id', $asesmen->id)->update(['bukti_pendukung' => 'Bukti CONTOH']),
    ];
    foreach ($perubahan as $nama => $ubah) {
        [$isianAwal, $reviewAwal] = [$isian(), $review()];
        $ubah();
        expect($isian())->not->toBe($isianAwal, $nama)->and($review())->not->toBe($reviewAwal, $nama);
    }
});
