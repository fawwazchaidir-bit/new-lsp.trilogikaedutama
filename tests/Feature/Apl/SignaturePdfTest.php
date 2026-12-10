<?php

use App\Models\Asesmen;
use App\Models\DataSertifikasi;
use App\Models\UserData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

// Seluruh data di file ini rekaan (CONTOH).

beforeEach(function () {
    Storage::fake('public');
    Storage::fake('private');

    DB::table('provinces')->insert(['id' => '11', 'name' => 'PROVINSI CONTOH']);
    DB::table('regencies')->insert(['id' => '1101', 'province_id' => '11', 'name' => 'KABUPATEN CONTOH']);
    DB::table('districts')->insert(['id' => '1101010', 'regency_id' => '1101', 'name' => 'KECAMATAN CONTOH']);
    DB::table('villages')->insert(['id' => '1101010001', 'district_id' => '1101010', 'name' => 'KALURAHAN CONTOH']);
});

it('tetap membuat PDF bila nama peserta mengandung garis miring', function () {
    $user = peserta();
    $skema = skema();
    $this->actingAs($user)->post('/form-app', formApl01([
        'nama' => 'Peserta CONTOH a/l Uji \\ Dua',
        'provinsi' => '11', 'kabupaten' => '1101', 'kecamatan' => '1101010', 'kalurahan' => '1101010001',
        'schema_id' => $skema->id,
    ]));
    DataSertifikasi::query()->update(['status' => 'diterima']);
    $user->update(['name' => 'Peserta CONTOH a/l Uji']);
    $asesmen = Asesmen::create(['user_id' => $user->id, 'schema_id' => $skema->id]);

    $this->actingAs(peserta('admin'));
    $this->get('/admin/downloadPdf/'.DataSertifikasi::sole()->id)->assertOk();
    $this->get("/admin/apl-02/{$asesmen->id}/pdf")->assertOk();
});

it('menampilkan nama wilayah dan e-mail peserta di PDF APL-01', function () {
    $user = peserta();
    $this->actingAs($user)->post('/form-app', formApl01([
        'provinsi' => '11', 'kabupaten' => '1101', 'kecamatan' => '1101010', 'kalurahan' => '1101010001',
        'schema_id' => skema()->id,
    ]));

    // Tangkap data yang dikirim controller ke template PDF.
    $data = [];
    View::composer('dataSertifikasi.pdf', function ($view) use (&$data) {
        $data = $view->getData();
    });

    $this->actingAs(peserta('admin'));
    $this->get('/admin/downloadPdf/'.DataSertifikasi::sole()->id)->assertOk();

    expect(view('dataSertifikasi.pdf', $data)->render())->toContain(
        '<td>KALURAHAN CONTOH</td>',
        '<td>KECAMATAN CONTOH</td>',
        '<td>KABUPATEN CONTOH</td>',
        '<td>PROVINSI CONTOH</td>',
        "<td>{$user->email}</td>",
    )->and($data['signatureData'])->toStartWith('data:image/png;base64,');
});

it('membuat PDF APL-01 dan APL-02 dengan tanda tangan dari disk private', function () {
    $user = peserta();
    $skema = skema();
    $this->actingAs($user)->post('/form-app', formApl01([
        'provinsi' => '11', 'kabupaten' => '1101', 'kecamatan' => '1101010', 'kalurahan' => '1101010001',
        'schema_id' => $skema->id,
    ]));
    DataSertifikasi::query()->update(['status' => 'diterima']);
    $asesmen = Asesmen::create(['user_id' => $user->id, 'schema_id' => $skema->id]);
    expect(UserData::sole()->signature_path)->not->toBeNull();

    $this->actingAs(peserta('admin'));
    $apl01 = $this->get('/admin/downloadPdf/'.DataSertifikasi::sole()->id)->assertOk();
    $apl02 = $this->get("/admin/apl-02/{$asesmen->id}/pdf")->assertOk();

    expect($apl01->headers->get('content-type'))->toBe('application/pdf')
        ->and($apl02->headers->get('content-type'))->toBe('application/pdf')
        // Gambar tanda tangan tertanam di PDF.
        ->and($apl01->getContent())->toContain('/Subtype /Image');
});
