<?php

use App\Livewire\Asesmen\AsesmenForm;
use App\Models\Asesmen;
use App\Models\AsesmenDetailKuk;
use App\Models\DataSertifikasi;
use App\Models\FrIa01;
use App\Models\FrIa01Detail;
use App\Models\KriteriaUnjukKerja;
use App\Models\Schema;
use App\Models\User;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

// Seluruh data di file ini rekaan (CONTOH).

/** Skema dengan satu unit, satu elemen, dua KUK. */
function skemaBerKuk(string $judul = 'Skema CONTOH'): Schema
{
    $skema = skema($judul);
    $elemen = $skema->unitKompetensis()
        ->create(['kode' => 'U-1', 'judul' => 'Unit CONTOH', 'jenis_standar' => 'SKKNI'])
        ->elemenKompetensis()
        ->create(['judul' => 'Elemen CONTOH']);
    $elemen->kriteriaUnjukKerjas()->create(['pernyataan' => 'KUK satu']);
    $elemen->kriteriaUnjukKerjas()->create(['pernyataan' => 'KUK dua']);

    return $skema;
}

/** @return array<int, int> */
function kukDari(Schema $skema): array
{
    return KriteriaUnjukKerja::whereHas('elemenKompetensi.unitKompetensi', fn ($q) => $q->where('schema_id', $skema->id))
        ->pluck('id')
        ->all();
}

function asesmenUntuk(User $user, Schema $skema, string $status = 'diterima'): Asesmen
{
    DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => $skema->id, 'tujuan' => 'Sertifikasi', 'status' => $status]);

    return Asesmen::create(['user_id' => $user->id, 'schema_id' => $skema->id]);
}

it('menyimpan APL-02 milik sendiri', function () {
    $user = peserta();
    $skema = skemaBerKuk();
    $asesmen = asesmenUntuk($user, $skema);
    [$satu, $dua] = kukDari($skema);

    Livewire::actingAs($user)->test(AsesmenForm::class, ['asesmen_id' => $asesmen->id])
        ->set("pilihanKuk.{$satu}", 'K')
        ->set("pilihanKuk.{$dua}", 'BK')
        ->set("buktiKuk.{$satu}", 'Bukti CONTOH')
        ->call('simpan')
        ->assertHasNoErrors()
        ->assertDispatched('toast-success');

    expect(AsesmenDetailKuk::pluck('status_kompeten', 'kriteria_unjuk_kerja_id')->all())->toBe([$satu => 'K', $dua => 'BK'])
        ->and($asesmen->fresh()->tgl_asesi_setuju)->not->toBeNull();
});

it('menolak perubahan asesmen_id dan status kunci dari browser', function (string $properti) {
    $user = peserta();
    $asesmen = asesmenUntuk($user, skemaBerKuk());

    Livewire::actingAs($user)->test(AsesmenForm::class, ['asesmen_id' => $asesmen->id])->set($properti, 999);
})->with(['asesmen_id', 'schema_id', 'isLockedByAsesor'])->throws(CannotUpdateLockedPropertyException::class);

it('tidak menyimpan APL-02 yang dikunci asesor setelah halaman terbuka', function () {
    $user = peserta();
    $skema = skemaBerKuk();
    $asesmen = asesmenUntuk($user, $skema);
    [$satu] = kukDari($skema);

    $form = Livewire::actingAs($user)->test(AsesmenForm::class, ['asesmen_id' => $asesmen->id]);
    $asesmen->update(['tgl_asesor_setuju' => now()]);

    $form->set("pilihanKuk.{$satu}", 'K')->call('simpan')->assertDispatched('toast-error');

    expect(AsesmenDetailKuk::count())->toBe(0);
});

it('menolak KUK skema lain dan nilai selain K atau BK', function () {
    $user = peserta();
    $skema = skemaBerKuk();
    $asesmen = asesmenUntuk($user, $skema);
    [$milik] = kukDari($skema);
    [$asing] = kukDari(skemaBerKuk('Skema lain'));

    Livewire::actingAs($user)->test(AsesmenForm::class, ['asesmen_id' => $asesmen->id])
        ->set("pilihanKuk.{$asing}", 'K')->call('simpan')->assertHasErrors('pilihanKuk');

    Livewire::actingAs($user)->test(AsesmenForm::class, ['asesmen_id' => $asesmen->id])
        ->set("pilihanKuk.{$milik}", 'LULUS')->call('simpan')->assertHasErrors("pilihanKuk.{$milik}");

    expect(AsesmenDetailKuk::count())->toBe(0);
});

it('menolak peserta lain', function () {
    $asesmen = asesmenUntuk(peserta(), skemaBerKuk());

    Livewire::actingAs(peserta())->test(AsesmenForm::class, ['asesmen_id' => $asesmen->id])->assertForbidden();
});

it('tidak membuka APL-02 untuk peserta yang belum diterima', function (string $status) {
    $user = peserta();
    $skema = skemaBerKuk();
    DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => $skema->id, 'tujuan' => 'Sertifikasi', 'status' => $status]);

    $this->actingAs($user)->get('/peserta/apl-02')->assertRedirect(route('dashboard'))->assertSessionHas('error');
    expect(Asesmen::count())->toBe(0);

    $asesmen = Asesmen::create(['user_id' => $user->id, 'schema_id' => $skema->id]);
    $this->get("/asesmen/{$asesmen->id}/apl02")->assertForbidden();
})->with(['daftar', 'tidak diterima']);

it('membuat asesmen untuk pendaftaran yang diterima dan membuka halamannya', function () {
    $user = peserta();
    $skema = skemaBerKuk();
    DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => $skema->id, 'tujuan' => 'Sertifikasi', 'status' => 'diterima']);

    $response = $this->actingAs($user)->get('/peserta/apl-02');

    $asesmen = Asesmen::sole();
    $response->assertRedirect(route('asesmen.apl02', $asesmen->id));
    $this->get("/asesmen/{$asesmen->id}/apl02")->assertOk()->assertSee('KUK satu');
});

it('meminta peserta memilih bila lebih dari satu skema diterima', function () {
    $user = peserta();
    $satu = skemaBerKuk('Skema Satu');
    $dua = skemaBerKuk('Skema Dua');
    foreach ([$satu, $dua] as $skema) {
        DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => $skema->id, 'tujuan' => 'Sertifikasi', 'status' => 'diterima']);
    }

    $this->actingAs($user)->get('/peserta/apl-02')->assertOk()->assertSee('Skema Satu')->assertSee('Skema Dua');
    $this->get("/peserta/apl-02?schema={$dua->id}")->assertRedirect();

    expect(Asesmen::sole()->schema_id)->toBe($dua->id);
});

it('hanya menandai diterima di dasbor bila statusnya memang diterima', function () {
    $user = peserta();
    $registrasi = DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => skema()->id, 'tujuan' => 'x', 'status' => 'daftar']);

    $this->actingAs($user)->get('/dashboard')->assertOk()->assertSessionMissing('check');

    $registrasi->update(['status' => 'diterima']);
    $this->get('/dashboard')->assertSessionHas('check')->assertSee('Pendaftaran Sertifikasi Diterima');
});

it('memperbarui FR.IA.01 yang sama, bukan menambah record', function () {
    $skema = skemaBerKuk();
    $asesmen = asesmenUntuk(peserta(), $skema);
    [$satu, $dua] = kukDari($skema);
    $admin = peserta('admin');
    $isian = fn (int $nilai) => [
        'tuk_name' => 'TUK CONTOH', 'tanggal_asesmen' => '2026-12-09', 'is_kompeten' => $nilai,
        'kuk' => [$satu => $nilai, $dua => 1],
    ];

    $this->actingAs($admin)->post("/admin/asesmen/{$asesmen->id}/fr-ia-01", $isian(0))->assertSessionHasNoErrors();
    $this->post("/admin/asesmen/{$asesmen->id}/fr-ia-01", $isian(1))->assertSessionHasNoErrors();

    $form = FrIa01::sole();
    expect($form->asesor_id)->toBe($admin->id)
        ->and($form->details)->toHaveCount(2)
        ->and(FrIa01Detail::where('kriteria_unjuk_kerja_id', $satu)->sole()->kompeten)->toBeTruthy()
        ->and(FrIa01Detail::first()->frIa01->id)->toBe($form->id);
});

it('menolak KUK skema lain di FR.IA.01', function () {
    $asesmen = asesmenUntuk(peserta(), skemaBerKuk());
    [$asing] = kukDari(skemaBerKuk('Skema lain'));

    $this->actingAs(peserta('admin'))
        ->post("/admin/asesmen/{$asesmen->id}/fr-ia-01", [
            'tuk_name' => 'TUK CONTOH', 'tanggal_asesmen' => '2026-12-09', 'is_kompeten' => 1, 'kuk' => [$asing => 1],
        ])
        ->assertSessionHasErrors('kuk');

    expect(FrIa01::count())->toBe(0);
});
