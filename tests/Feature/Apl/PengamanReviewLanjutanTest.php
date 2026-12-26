<?php

use App\Livewire\Asesmen\AsesmenForm;
use App\Models\Asesmen;
use App\Models\DataSertifikasi;
use App\Models\FrIa01;
use App\Models\FrIa01Detail;
use App\Models\FrIa03Asesmen;
use App\Models\FrIa03Jawaban;
use App\Models\FrIa03Pertanyaan;
use App\Models\Schema;
use App\Models\User;
use App\Models\UserData;
use Livewire\Livewire;

/**
 * Paket 16b: sesudah review ditolak hanya catatan yang kembali (K3); staf tidak me-review APL-02 atau
 * mengisi FR.IA.01/FR.IA.03 untuk asesmen miliknya sendiri (K4); FR.IA ditolak bila pendaftaran tidak
 * lagi diterima (K5). Nomor test mengikuti instruksi. Seluruh data rekaan (CONTOH).
 * Kunci baris (lockForUpdate) tidak bisa dibuktikan di SQLite; yang diuji adalah hasil pemeriksaannya.
 */
const PL_PESAN_USANG = 'Isian, persetujuan, atau review APL-02 ini sudah berubah sejak halaman dibuka. Muat ulang halaman, periksa kembali, lalu simpan review lagi.';
const PL_PESAN_TIDAK_DITERIMA = 'Pendaftaran peserta ini tidak lagi berstatus diterima. Review tidak dapat disimpan.';
const PL_PESAN_PEMILIK = 'Anda tidak dapat me-review APL-02 milik Anda sendiri.';
const PL_PESAN_FRIA = 'Pendaftaran peserta ini tidak lagi berstatus diterima. FR.IA tidak dapat disimpan.';

/** Dua status selain "diterima". */
function plStatusLain(): array
{
    return array_values(array_diff(DataSertifikasi::STATUSES, ['diterima']));
}

function plForm(User $sebagai, Asesmen $asesmen)
{
    return Livewire::actingAs($sebagai)->test(AsesmenForm::class, ['asesmen_id' => $asesmen->id]);
}

/** Peserta mengirim APL-02 (semua KUK diisi K). */
function plKirim(User $peserta, Asesmen $asesmen, array $kuk): void
{
    $form = plForm($peserta, $asesmen);
    foreach ($kuk as $id) {
        $form->set("pilihanKuk.{$id}", 'K');
    }
    $form->call('simpan')->assertHasNoErrors();
}

/** @return array{0: User, 1: Asesmen, 2: array<int, int>, 3: Schema} peserta diterima yang sudah mengirim APL-02 */
function plSiap(): array
{
    $user = peserta();
    UserData::create(['user_id' => $user->id, 'nama' => 'Peserta CONTOH']);
    $skema = skemaBerKuk();
    $asesmen = asesmenUntuk($user, $skema);
    plKirim($user, $asesmen, kukDari($skema));

    return [$user, $asesmen, kukDari($skema), $skema];
}

/** Staf yang juga peserta skema itu, dengan APL-02 yang sudah ia kirim sendiri. */
function plPemilik(string $peran): array
{
    $staf = petugas($peran, 'Staf Peserta CONTOH');
    $skema = skemaBerKuk();
    $asesmen = asesmenUntuk($staf, $skema);
    plKirim($staf, $asesmen, kukDari($skema));

    return [$staf, $asesmen, $skema];
}

function plStatus(Asesmen $asesmen, string $status): void
{
    DataSertifikasi::where(['user_id' => $asesmen->user_id, 'schema_id' => $asesmen->schema_id])->update(['status' => $status]);
}

/** Kolom review dan jumlah baris FR.IA, sebagaimana tersimpan. */
function plKeadaan(Asesmen $asesmen): array
{
    $baru = $asesmen->fresh();

    return [
        'status' => $baru->status,
        'hasil' => $baru->hasil_asesmen,
        'catatan' => $baru->catatan_asesor,
        'asesor' => $baru->asesor_id,
        'tglAsesor' => $baru->tgl_asesor_setuju?->toDateTimeString(),
        'rekomendasi' => $baru->rekomendasi_asesi,
        'frIa01' => FrIa01::query()->orderBy('id')->get()->map->getAttributes()->all(),
        'frIa01Detail' => FrIa01Detail::query()->orderBy('id')->get()->map->getAttributes()->all(),
        'frIa03' => FrIa03Asesmen::query()->orderBy('id')->get()->map->getAttributes()->all(),
        'frIa03Jawaban' => FrIa03Jawaban::query()->orderBy('id')->get()->map->getAttributes()->all(),
    ];
}

/** Sidik yang dikirim halaman review kepada asesor, persis seperti yang tampil di browser. */
function plSidik($test, User $asesor, Asesmen $asesmen): string
{
    $html = $test->actingAs($asesor)->get("/admin/apl-02/{$asesmen->id}")->assertOk()->getContent();
    preg_match('/<input type="hidden" name="sidik" value="([0-9a-f]{64})"/', $html, $cocok);
    expect($cocok)->not->toBeEmpty('halaman review tidak mengirim sidik');

    return $cocok[1];
}

function plReview($test, User $asesor, Asesmen $asesmen, ?string $sidik, array $ubah = [])
{
    $data = $ubah + ['hasil_asesmen' => 'kompeten', 'catatan_asesor' => 'Catatan CONTOH'];
    if ($sidik !== null) {
        $data['sidik'] = $sidik;
    }

    return $test->actingAs($asesor)->patch("/admin/apl-02/{$asesmen->id}", $data);
}

/** Pilihan hasil tidak boleh ikut kembali: kuncinya tidak ada di input lama, bukan sekadar bernilai kosong. */
function plHasilTidakKembali(): void
{
    expect(session()->getOldInput())->not->toHaveKey('hasil_asesmen');
}

function plDom(string $html): DOMXPath
{
    $dom = new DOMDocument;
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
    libxml_clear_errors();

    return new DOMXPath($dom);
}

/** Jumlah elemen yang cocok dengan ekspresi XPath. */
function plHitung(string $html, string $xpath): int
{
    return plDom($html)->query($xpath)->length;
}

/** Elemen (button atau a) yang teksnya memuat $teks, atau null. */
function plElemenBerTeks(string $html, string $tag, string $teks): ?DOMElement
{
    foreach (plDom($html)->query("//{$tag}") as $elemen) {
        if (str_contains(preg_replace('/\s+/', ' ', $elemen->textContent), $teks)) {
            return $elemen;
        }
    }

    return null;
}

function plIsianFrIa01(array $kuk, string $tuk = 'TUK CONTOH', int $nilai = 1): array
{
    return [
        'tuk_name' => $tuk,
        'tanggal_asesmen' => '2026-12-20',
        'is_kompeten' => $nilai,
        'catatan_asesor' => 'Catatan FR.IA.01 CONTOH',
        'kuk' => array_fill_keys($kuk, $nilai),
    ];
}

/** @return array{0: array<string, mixed>, 1: FrIa03Pertanyaan} isian FR.IA.03 dan pertanyaan yang dijawabnya */
function plIsianFrIa03(Schema $skema, string $tanggapan = 'Tanggapan CONTOH', string $umpan = 'Umpan balik CONTOH'): array
{
    $pertanyaan = FrIa03Pertanyaan::firstOrCreate(
        ['unit_kompetensi_id' => $skema->unitKompetensis()->firstOrFail()->id],
        ['pertanyaan' => 'Pertanyaan CONTOH', 'urutan' => 1]
    );

    return [[
        'tanggapan' => [$pertanyaan->id => $tanggapan],
        'pencapaian' => [$pertanyaan->id => 1],
        'umpan_balik' => $umpan,
        'is_kompeten' => 1,
    ], $pertanyaan];
}

// ---- K3: hanya catatan yang kembali ----------------------------------------------------------------

it('1. review ditolak karena halaman usang: hasil tidak kembali, catatan kembali', function () {
    [, $asesmen] = plSiap();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    $sidik = plSidik($this, $asesor, $asesmen);
    // Ada yang mengubah review sesudah halaman dibuka: sidik lama menjadi usang.
    $asesmen->update(['catatan_asesor' => 'Diubah pihak lain']);
    $catatan = 'Catatan panjang CONTOH yang tidak boleh hilang';

    plReview($this, $asesor, $asesmen, $sidik, ['hasil_asesmen' => 'belum_kompeten', 'catatan_asesor' => $catatan])
        ->assertRedirect(route('admin.apl02.show', $asesmen))
        ->assertSessionHas('error', PL_PESAN_USANG)
        ->assertSessionHasInput('catatan_asesor', $catatan)
        ->assertSessionMissing('_old_input.hasil_asesmen');
    plHasilTidakKembali();

    $html = $this->get("/admin/apl-02/{$asesmen->id}")->assertOk()->assertSee($catatan)->getContent();
    expect(plHitung($html, "//input[@name='hasil_asesmen'][@checked]"))->toBe(0);
});

it('1b. sesudah penolakan, pilihan hasil kembali ke hasil review terakhir yang sah, bukan yang diketik', function () {
    [, $asesmen] = plSiap();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    plReview($this, $asesor, $asesmen, plSidik($this, $asesor, $asesmen), ['hasil_asesmen' => 'kompeten'])->assertSessionHas('success');
    $sidikLama = plSidik($this, $asesor, $asesmen);
    $asesmen->update(['catatan_asesor' => 'Diubah pihak lain']);

    plReview($this, $asesor, $asesmen, $sidikLama, ['hasil_asesmen' => 'belum_kompeten'])->assertSessionHas('error', PL_PESAN_USANG);

    $html = $this->get("/admin/apl-02/{$asesmen->id}")->assertOk()->getContent();
    expect(plHitung($html, "//input[@id='hasil_kompeten'][@checked]"))->toBe(1)
        ->and(plHitung($html, "//input[@id='hasil_belum_kompeten'][@checked]"))->toBe(0)
        ->and($asesmen->fresh()->hasil_asesmen)->toBe('kompeten');
});

it('2. review ditolak karena pendaftaran tidak lagi diterima: hasil tidak kembali, catatan kembali', function (string $status) {
    [, $asesmen] = plSiap();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    $sidik = plSidik($this, $asesor, $asesmen);
    plStatus($asesmen, $status);
    $sebelum = plKeadaan($asesmen);
    $catatan = 'Catatan panjang CONTOH yang tidak boleh hilang';

    plReview($this, $asesor, $asesmen, $sidik, ['hasil_asesmen' => 'belum_kompeten', 'catatan_asesor' => $catatan])
        ->assertRedirect(route('admin.apl02.show', $asesmen))
        ->assertSessionHas('error', PL_PESAN_TIDAK_DITERIMA)
        ->assertSessionHasInput('catatan_asesor', $catatan)
        ->assertSessionMissing('_old_input.hasil_asesmen');
    plHasilTidakKembali();

    $html = $this->get("/admin/apl-02/{$asesmen->id}")->assertOk()->assertSee($catatan)->getContent();
    expect(plHitung($html, "//input[@name='hasil_asesmen'][@checked]"))->toBe(0)
        ->and(plKeadaan($asesmen))->toBe($sebelum);
})->with(fn () => plStatusLain());

it('3. review tanpa sidik atau dengan hasil tidak sah: hasil tidak kembali, catatan kembali', function (?string $sidik, array $ubah, string $kolom) {
    [, $asesmen] = plSiap();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    $sidik = $sidik === 'halaman' ? plSidik($this, $asesor, $asesmen) : $sidik;
    $sebelum = plKeadaan($asesmen);
    $catatan = 'Catatan panjang CONTOH yang tidak boleh hilang';

    plReview($this, $asesor, $asesmen, $sidik, ['catatan_asesor' => $catatan] + $ubah)
        ->assertRedirect(route('admin.apl02.show', $asesmen))
        ->assertSessionHasErrors($kolom)
        ->assertSessionHasInput('catatan_asesor', $catatan)
        ->assertSessionMissing('_old_input.hasil_asesmen');
    plHasilTidakKembali();

    expect(plKeadaan($asesmen))->toBe($sebelum);
})->with([
    'tanpa sidik' => [null, [], 'sidik'],
    'hasil di luar pilihan' => ['halaman', ['hasil_asesmen' => 'mungkin'], 'hasil_asesmen'],
    'hasil kosong' => ['halaman', ['hasil_asesmen' => ''], 'hasil_asesmen'],
]);

it('3b. permintaan JSON tetap dijawab 422 dengan galat validasi', function () {
    [, $asesmen] = plSiap();
    $asesor = petugas('asesor', 'Asesor CONTOH');

    $this->actingAs($asesor)->patchJson("/admin/apl-02/{$asesmen->id}", ['hasil_asesmen' => 'kompeten'])
        ->assertStatus(422)->assertJsonValidationErrors('sidik');
});

// ---- K4: tidak menilai asesmen sendiri -------------------------------------------------------------

it('4. staf yang juga peserta tidak bisa me-review APL-02 miliknya sendiri', function (string $peran, string $status) {
    [$staf, $asesmen] = plPemilik($peran);
    $sidik = plSidik($this, $staf, $asesmen);
    plStatus($asesmen, $status);
    $sebelum = plKeadaan($asesmen);

    plReview($this, $staf, $asesmen, $sidik)
        ->assertRedirect(route('admin.apl02.show', $asesmen))
        ->assertSessionHas('error', PL_PESAN_PEMILIK);

    // Pemeriksaan kepemilikan didahulukan dari status pendaftaran (urutan terhadap syarat lain di 4b dan 4c).
    expect(plKeadaan($asesmen))->toBe($sebelum)
        ->and($sebelum['hasil'])->toBeNull()->and($sebelum['asesor'])->toBeNull()->and($sebelum['tglAsesor'])->toBeNull();
})->with(['asesor', 'admin', 'super-admin'])->with(['diterima', 'daftar', 'tidak diterima']);

it('4b. pemilik yang belum mengirim APL-02 mendapat penolakan pemilik, bukan "asesi belum mengirim"', function (string $peran) {
    $staf = petugas($peran, 'Staf Peserta CONTOH');
    $asesmen = asesmenUntuk($staf, skemaBerKuk());
    $sidik = plSidik($this, $staf, $asesmen);
    $sebelum = plKeadaan($asesmen);

    plReview($this, $staf, $asesmen, $sidik)->assertSessionHas('error', PL_PESAN_PEMILIK);

    expect(plKeadaan($asesmen))->toBe($sebelum)->and($asesmen->fresh()->sudahDisetujuiAsesi())->toBeFalse();
})->with(['asesor', 'admin', 'super-admin']);

it('4c. pemilik dengan halaman usang mendapat penolakan pemilik, bukan "halaman usang"', function (string $peran) {
    [$staf, $asesmen] = plPemilik($peran);
    $sidik = plSidik($this, $staf, $asesmen);
    $asesmen->update(['catatan_asesor' => 'Diubah pihak lain']);
    $sebelum = plKeadaan($asesmen);

    plReview($this, $staf, $asesmen, $sidik)->assertSessionHas('error', PL_PESAN_PEMILIK);

    expect(plKeadaan($asesmen))->toBe($sebelum);
})->with(['asesor', 'admin', 'super-admin']);

it('5. staf yang juga peserta membuka halaman review miliknya: peringatan tampil, formulir dan tombol FR.IA mati', function (string $peran, string $keadaan) {
    // "belum kirim": APL-02 belum dikirim pemiliknya; selain itu sudah dikirim dan statusnya diubah admin.
    if ($keadaan === 'belum kirim') {
        $staf = petugas($peran, 'Staf Peserta CONTOH');
        $asesmen = asesmenUntuk($staf, skemaBerKuk());
    } else {
        [$staf, $asesmen] = plPemilik($peran);
        plStatus($asesmen, $keadaan);
    }

    $respons = $this->actingAs($staf)->get("/admin/apl-02/{$asesmen->id}")->assertOk()
        ->assertSee('Ini APL-02 milik Anda sendiri')->assertSee('Jawaban dan PDF tetap bisa dilihat');
    if (in_array($keadaan, plStatusLain(), true)) {
        $respons->assertSee('tidak lagi berstatus diterima');
    }
    $html = $respons->getContent();

    foreach (['hasil_kompeten', 'hasil_belum_kompeten', 'catatan_asesor'] as $id) {
        expect(plHitung($html, "//*[@id='{$id}'][@disabled]"))->toBe(1, $id);
    }
    expect(plElemenBerTeks($html, 'button', 'Simpan Keputusan')?->hasAttribute('disabled'))->toBeTrue()
        ->and(plElemenBerTeks($html, 'button', 'Isi FR.IA.01')?->hasAttribute('disabled'))->toBeTrue()
        ->and(plElemenBerTeks($html, 'button', 'Isi FR.IA.03')?->hasAttribute('disabled'))->toBeTrue()
        ->and(plHitung($html, "//a[contains(@href, '/fr-ia-')]"))->toBe(0);

    // PDF tetap bisa dibuka.
    $this->get("/admin/apl-02/{$asesmen->id}/pdf")->assertOk();
})->with(['asesor', 'admin', 'super-admin'])->with(['diterima', 'daftar', 'tidak diterima', 'belum kirim']);

it('6. staf yang juga peserta tidak bisa membuka atau menyimpan FR.IA.01 dan FR.IA.03 miliknya', function (string $peran, string $formulir) {
    [$staf, $asesmen, $skema] = plPemilik($peran);
    $rute = $formulir === 'FR.IA.01' ? 'fr-ia-01' : 'fr-ia-03';
    $isian = $formulir === 'FR.IA.01' ? plIsianFrIa01(kukDari($skema)) : plIsianFrIa03($skema)[0];
    $sebelum = plKeadaan($asesmen);
    $pesan = "Anda tidak dapat mengisi {$formulir} untuk APL-02 milik Anda sendiri.";

    $this->actingAs($staf)->get("/admin/asesmen/{$asesmen->id}/{$rute}")
        ->assertRedirect(route('admin.apl02.show', $asesmen))->assertSessionHas('error', $pesan);
    $this->get(route('admin.apl02.show', $asesmen))->assertOk()->assertSee($pesan);

    $this->post("/admin/asesmen/{$asesmen->id}/{$rute}", $isian)
        ->assertRedirect(route('admin.apl02.show', $asesmen))->assertSessionHas('error', $pesan);
    $this->get(route('admin.apl02.show', $asesmen))->assertOk()->assertSee($pesan);

    expect(plKeadaan($asesmen))->toBe($sebelum)
        ->and(FrIa01::count())->toBe(0)->and(FrIa03Asesmen::count())->toBe(0)->and(FrIa03Jawaban::count())->toBe(0);
})->with(['asesor', 'admin', 'super-admin'])->with(['FR.IA.01', 'FR.IA.03']);

it('7. asesor me-review APL-02 peserta lain yang drafnya ia isikan sendiri (K2)', function () {
    $user = peserta();
    UserData::create(['user_id' => $user->id, 'nama' => 'Peserta CONTOH']);
    $skema = skemaBerKuk();
    $asesmen = asesmenUntuk($user, $skema);
    $asesor = petugas('asesor', 'Asesor CONTOH');
    $draf = plForm($asesor, $asesmen);
    foreach (kukDari($skema) as $id) {
        $draf->set("pilihanKuk.{$id}", 'K');
    }
    $draf->call('simpanDraf')->assertHasNoErrors();
    plForm($user, $asesmen)->call('simpan')->assertHasNoErrors();

    plReview($this, $asesor, $asesmen, plSidik($this, $asesor, $asesmen))->assertSessionHas('success');

    expect(plKeadaan($asesmen))->toMatchArray(['hasil' => 'kompeten', 'asesor' => $asesor->id]);
});

// ---- K5: FR.IA ditolak bila pendaftaran tidak lagi diterima ----------------------------------------

it('8. FR.IA.01 tidak tersimpan bila pendaftaran tidak lagi diterima, dan isian kembali', function (string $status, bool $sudahAda) {
    [, $asesmen, $kuk] = plSiap();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    if ($sudahAda) {
        $this->actingAs($asesor)->post("/admin/asesmen/{$asesmen->id}/fr-ia-01", plIsianFrIa01($kuk, 'TUK LAMA'))->assertSessionHasNoErrors();
        expect(FrIa01::count())->toBe(1)->and(FrIa01Detail::count())->toBe(2);
    }
    plStatus($asesmen, $status);
    $sebelum = plKeadaan($asesmen);

    $this->actingAs($asesor)->post("/admin/asesmen/{$asesmen->id}/fr-ia-01", plIsianFrIa01($kuk, 'TUK BARU', 0))
        ->assertRedirect(route('admin.fr-ia-01.create', $asesmen))
        ->assertSessionHas('error', PL_PESAN_FRIA)
        ->assertSessionHasInput('tuk_name', 'TUK BARU');
    // Pesan benar-benar tampil di formulir (peringatan statisnya memakai tanda titik koma, bukan titik).
    $this->get(route('admin.fr-ia-01.create', $asesmen))->assertOk()->assertSee(PL_PESAN_FRIA);

    expect(plKeadaan($asesmen))->toBe($sebelum)
        ->and(FrIa01::count())->toBe($sudahAda ? 1 : 0)->and(FrIa01Detail::count())->toBe($sudahAda ? 2 : 0);
})->with(fn () => plStatusLain())->with([false, true]);

it('9. FR.IA.03 tidak tersimpan bila pendaftaran tidak lagi diterima, dan isian kembali', function (string $status, bool $sudahAda) {
    [, $asesmen, , $skema] = plSiap();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    [$lama] = plIsianFrIa03($skema, 'Tanggapan LAMA', 'Umpan LAMA');
    if ($sudahAda) {
        $this->actingAs($asesor)->post("/admin/asesmen/{$asesmen->id}/fr-ia-03", $lama)->assertSessionHasNoErrors();
        expect(FrIa03Asesmen::count())->toBe(1)->and(FrIa03Jawaban::count())->toBe(1);
    }
    plStatus($asesmen, $status);
    $sebelum = plKeadaan($asesmen);
    [$baru] = plIsianFrIa03($skema, 'Tanggapan BARU', 'Umpan BARU');

    $this->actingAs($asesor)->post("/admin/asesmen/{$asesmen->id}/fr-ia-03", $baru)
        ->assertRedirect(route('admin.fr-ia-03.create', $asesmen))
        ->assertSessionHas('error', PL_PESAN_FRIA)
        ->assertSessionHasInput('umpan_balik', 'Umpan BARU');
    $this->get(route('admin.fr-ia-03.create', $asesmen))->assertOk()->assertSee(PL_PESAN_FRIA);

    expect(plKeadaan($asesmen))->toBe($sebelum)
        ->and(FrIa03Asesmen::count())->toBe($sudahAda ? 1 : 0)->and(FrIa03Jawaban::count())->toBe($sudahAda ? 1 : 0);
})->with(fn () => plStatusLain())->with([false, true]);

it('10. FR.IA.01 dan FR.IA.03 tetap bisa dibuka untuk dilihat: peringatan tampil dan tombol simpan mati', function (string $status) {
    [, $asesmen] = plSiap();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    plStatus($asesmen, $status);

    foreach (['fr-ia-01' => 'Simpan Laporan Asesmen', 'fr-ia-03' => 'Simpan Laporan FR.IA.03'] as $rute => $tombol) {
        $html = $this->actingAs($asesor)->get("/admin/asesmen/{$asesmen->id}/{$rute}")->assertOk()
            ->assertSee('tidak lagi berstatus diterima')->getContent();
        expect(plElemenBerTeks($html, 'button', $tombol)?->hasAttribute('disabled'))->toBeTrue($rute);
    }

    // Di halaman review, kedua tombol tetap tautan, dengan keterangan hanya lihat.
    $review = $this->get("/admin/apl-02/{$asesmen->id}")->assertOk()->getContent();
    foreach (['FR.IA.01' => 'admin.fr-ia-01.create', 'FR.IA.03' => 'admin.fr-ia-03.create'] as $nama => $rute) {
        $tautan = plElemenBerTeks($review, 'a', $nama);
        expect($tautan)->not->toBeNull($nama)
            ->and(preg_replace('/\s+/', ' ', $tautan->textContent))->toContain('hanya lihat')
            ->and($tautan->getAttribute('href'))->toBe(route($rute, $asesmen));
    }
})->with(fn () => plStatusLain());

it('11. asesor yang bukan pemilik tetap bisa menyimpan FR.IA.01 dan FR.IA.03 untuk pendaftaran yang diterima', function () {
    [, $asesmen, $kuk, $skema] = plSiap();
    $asesor = petugas('asesor', 'Asesor CONTOH');

    $this->actingAs($asesor)->post("/admin/asesmen/{$asesmen->id}/fr-ia-01", plIsianFrIa01($kuk))
        ->assertSessionHasNoErrors()->assertSessionHas('success');
    $this->post("/admin/asesmen/{$asesmen->id}/fr-ia-03", plIsianFrIa03($skema)[0])
        ->assertSessionHasNoErrors()->assertSessionHas('success');

    expect(FrIa01::sole()->asesor_id)->toBe($asesor->id)
        ->and(FrIa01Detail::count())->toBe(2)
        ->and(FrIa03Asesmen::sole()->umpan_balik)->toBe('Umpan balik CONTOH')
        ->and(FrIa03Jawaban::sole()->tanggapan)->toBe('Tanggapan CONTOH');

    $html = $this->get("/admin/asesmen/{$asesmen->id}/fr-ia-01")->assertOk()->assertDontSee('tidak lagi berstatus diterima')->getContent();
    expect(plElemenBerTeks($html, 'button', 'Simpan Laporan Asesmen')?->hasAttribute('disabled'))->toBeFalse();
    $html03 = $this->get("/admin/asesmen/{$asesmen->id}/fr-ia-03")->assertOk()->assertDontSee('tidak lagi berstatus diterima')->getContent();
    expect(plElemenBerTeks($html03, 'button', 'Simpan Laporan FR.IA.03')?->hasAttribute('disabled'))->toBeFalse();
    $review = $this->get("/admin/apl-02/{$asesmen->id}")->assertOk()->assertDontSee('hanya lihat')->getContent();
    expect(plElemenBerTeks($review, 'a', 'Isi FR.IA.01')?->getAttribute('href'))->toBe(route('admin.fr-ia-01.create', $asesmen))
        ->and(plElemenBerTeks($review, 'a', 'Isi FR.IA.03')?->getAttribute('href'))->toBe(route('admin.fr-ia-03.create', $asesmen));
});

it('13. kegagalan di tengah penyimpanan FR.IA.03 membatalkan seluruh laporan', function () {
    [, $asesmen, , $skema] = plSiap();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    [$isian] = plIsianFrIa03($skema);
    FrIa03Jawaban::creating(fn () => throw new RuntimeException('gagal sengaja (CONTOH)'));

    try {
        $this->withoutExceptionHandling()->actingAs($asesor);
        expect(fn () => $this->post("/admin/asesmen/{$asesmen->id}/fr-ia-03", $isian))
            ->toThrow(RuntimeException::class, 'gagal sengaja (CONTOH)');
    } finally {
        FrIa03Jawaban::getEventDispatcher()->forget('eloquent.creating: '.FrIa03Jawaban::class);
    }

    expect(FrIa03Asesmen::count())->toBe(0)->and(FrIa03Jawaban::count())->toBe(0);
});

it('14. kegagalan di tengah penyimpanan FR.IA.01 membatalkan seluruh laporan', function () {
    [, $asesmen, $kuk] = plSiap();
    $asesor = petugas('asesor', 'Asesor CONTOH');
    FrIa01Detail::creating(fn () => throw new RuntimeException('gagal sengaja (CONTOH)'));

    try {
        $this->withoutExceptionHandling()->actingAs($asesor);
        expect(fn () => $this->post("/admin/asesmen/{$asesmen->id}/fr-ia-01", plIsianFrIa01($kuk)))
            ->toThrow(RuntimeException::class, 'gagal sengaja (CONTOH)');
    } finally {
        FrIa01Detail::getEventDispatcher()->forget('eloquent.creating: '.FrIa01Detail::class);
    }

    expect(FrIa01::count())->toBe(0)->and(FrIa01Detail::count())->toBe(0);
});

it('12. Asesmen::milik menerima pengguna atau ID', function () {
    $user = peserta();
    $lain = peserta();
    $asesmen = asesmenUntuk($user, skemaBerKuk());

    expect($asesmen->milik($user))->toBeTrue()
        ->and($asesmen->milik($user->id))->toBeTrue()
        ->and($asesmen->milik($lain))->toBeFalse()
        ->and($asesmen->milik($lain->id))->toBeFalse();
});
