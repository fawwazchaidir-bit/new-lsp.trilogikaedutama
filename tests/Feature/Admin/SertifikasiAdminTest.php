<?php

use App\Livewire\Admin\Schema\ElemenKukManager;
use App\Models\BuktiPersyaratan;
use App\Models\DataSertifikasi;
use App\Models\ElemenKompetensi;
use App\Models\KriteriaUnjukKerja;
use App\Models\UnitKompetensi;
use App\Models\User;
use App\Models\UserData;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

// Seluruh data di file ini rekaan (CONTOH).

beforeEach(function () {
    Storage::fake('private');
});

function isianManual(array $ubah = []): array
{
    Role::findOrCreate('guest');

    return array_merge([
        'name' => 'Akun CONTOH',
        'email' => 'manual@example.com',
        'password' => 'sandi-contoh-1',
        'nama' => 'Peserta CONTOH',
        'alamat' => 'Alamat CONTOH',
        'telepon' => '080000000000',
        'nik' => '0000000000000001',
        'provinsi' => '11',
        'kabupaten' => '1101',
        'kecamatan' => '1101010',
        'kalurahan' => '1101010001',
        'kode_pos' => '00000',
        'pendidikan' => 'S1',
        'nama_sekolah' => 'CONTOH',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Kota CONTOH',
        'tanggal_lahir' => '2000-01-01',
        'warga_negara' => 'WNI',
        'schema_id' => skema()->id,
        'tujuan' => 'Sertifikasi',
        'ktp' => UploadedFile::fake()->create('ktp.pdf', 10, 'application/pdf'),
    ], $ubah);
}

function pendaftarTanpaDataDiri(): User
{
    $user = peserta();
    DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => skema()->id, 'tujuan' => 'x', 'status' => 'daftar']);

    return $user;
}

it('menampilkan pendaftar yang belum mengisi data diri', function () {
    $user = pendaftarTanpaDataDiri();

    $this->actingAs(peserta('admin'))->get('/admin/data-sertifikasi')
        ->assertOk()
        ->assertSee($user->name)
        ->assertSee('Belum isi APL-01');
});

it('menjawab 404 yang jelas untuk PDF APL-01 tanpa data diri', function () {
    pendaftarTanpaDataDiri();

    $this->actingAs(peserta('admin'))->get('/admin/downloadPdf/'.DataSertifikasi::sole()->id)->assertNotFound();
});

it('tetap membuat PDF APL-01 bila kode wilayah tidak dikenal', function () {
    $user = pendaftarTanpaDataDiri();
    UserData::create(['user_id' => $user->id] + collect(formApl01(['provinsi' => '99']))->except('signature')->all());

    $this->actingAs(peserta('admin'))->get('/admin/downloadPdf/'.DataSertifikasi::sole()->id)
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

it('menyimpan input manual lengkap dengan jenis kelamin L/P dan dokumen berstatus pending', function () {
    $this->actingAs(peserta('admin'))->post('/admin/apl-manual/store', isianManual())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('data-sertifikasi.index'));

    $user = User::where('email', 'manual@example.com')->sole();
    expect($user->email_verified_at)->not->toBeNull()
        ->and($user->hasRole('guest'))->toBeTrue()
        ->and($user->userData->jenis_kelamin)->toBe('L')
        ->and(BuktiPersyaratan::where('user_id', $user->id)->sole()->status)->toBe('pending')
        ->and(DataSertifikasi::where('user_id', $user->id)->sole()->status)->toBe('daftar');
});

it('menolak jenis kelamin selain L atau P', function () {
    $this->actingAs(peserta('admin'))->post('/admin/apl-manual/store', isianManual(['jenis_kelamin' => 'Laki-laki']))
        ->assertSessionHasErrors('jenis_kelamin');

    expect(User::where('email', 'manual@example.com')->exists())->toBeFalse();
});

it('tidak meninggalkan akun atau file bila input manual gagal di tengah', function () {
    $this->actingAs(peserta('admin'));
    DataSertifikasi::creating(fn () => throw new RuntimeException('gagal di langkah terakhir (CONTOH)'));

    $this->post('/admin/apl-manual/store', isianManual())->assertStatus(500);

    expect(User::where('email', 'manual@example.com')->exists())->toBeFalse()
        ->and(UserData::count())->toBe(0)
        ->and(BuktiPersyaratan::count())->toBe(0)
        ->and(Storage::disk('private')->allFiles())->toBe([]);
});

it('mengirim JSON untuk permintaan AJAX daftar dokumen', function () {
    $user = pendaftarTanpaDataDiri();
    $this->actingAs(peserta('admin'));

    $this->postJson('/admin/get-user-documents', ['userId' => $user->id])
        ->assertOk()
        ->assertJsonPath('user_name', $user->name)
        ->assertJsonCount(count(BuktiPersyaratan::JENIS), 'documents')
        ->assertJsonMissingPath('documents.0.path');

    $this->postJson('/admin/get-user-documents', ['userId' => 9999])->assertNotFound()->assertJsonPath('success', false);

    // Formulir biasa tetap mendapat halaman.
    $this->post('/admin/get-user-documents', ['userId' => $user->id])->assertOk()->assertSee('Validasi Dokumen');
});

it('tidak membocorkan detail error saat dokumen tidak ada', function () {
    $dokumen = BuktiPersyaratan::create(['user_id' => peserta()->id, 'type' => 'ktp', 'path' => null]);
    $this->actingAs(peserta('admin'));

    $this->get("/admin/download-document/{$dokumen->id}")->assertNotFound();
    $this->get('/admin/download-document/9999')->assertNotFound()->assertDontSee('No query results');

    Storage::disk('private')->put('bukti_persyaratan/ktp/contoh.pdf', 'CONTOH');
    $dokumen->update(['path' => 'bukti_persyaratan/ktp/contoh.pdf']);
    $this->get("/admin/download-document/{$dokumen->id}")->assertOk();
});

it('menyimpan perubahan unit kompetensi', function () {
    $unit = skema()->unitKompetensis()->create(['kode' => 'U-1', 'judul' => 'Lama', 'jenis_standar' => 'SKKNI']);
    $this->actingAs(peserta('admin'));

    $this->patch("/admin/unit-kompetensi/{$unit->id}", ['kode' => 'U-2', 'judul' => 'Baru', 'jenis_standar' => 'SKKNI'])
        ->assertSessionHasNoErrors();
    expect($unit->fresh()->only('kode', 'judul'))->toBe(['kode' => 'U-2', 'judul' => 'Baru']);

    $this->patch("/admin/unit-kompetensi/{$unit->id}", ['kode' => ''])->assertSessionHasErrors(['kode', 'judul']);
    $this->get("/admin/schema/{$unit->schema_id}/unit-kompetensi")->assertOk()->assertSee('form-edit-unit', false);

    $this->delete("/admin/unit-kompetensi/{$unit->id}")->assertStatus(303);
    expect(UnitKompetensi::count())->toBe(0);
});

it('mengelola elemen dan KUK hanya lewat komponen Livewire', function () {
    $unit = skema()->unitKompetensis()->create(['kode' => 'U-1', 'judul' => 'Unit', 'jenis_standar' => 'SKKNI']);
    $this->actingAs(peserta('admin'));

    $this->get("/admin/unit-kompetensi/{$unit->id}/elemen")->assertOk()->assertSeeLivewire(ElemenKukManager::class);

    $komponen = Livewire::test(ElemenKukManager::class, ['unitId' => $unit->id])
        ->set('elemen_judul', 'Elemen CONTOH')
        ->call('saveElemen');
    $komponen->call('addKuk', ElemenKompetensi::sole()->id)
        ->set('kuk_pernyataan', 'KUK CONTOH')
        ->call('saveKuk');
    expect(KriteriaUnjukKerja::sole()->pernyataan)->toBe('KUK CONTOH');

    $this->get('/admin/elemen-kompetensi/1/kuk')->assertNotFound();
    $this->post('/admin/kuk', ['pernyataan' => 'x'])->assertNotFound();
});
