<?php

use App\Models\Asesmen;
use App\Models\DataSertifikasi;
use App\Models\UserData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

// Seluruh data di file ini rekaan (CONTOH).

beforeEach(function () {
    Storage::fake('public');
    Storage::fake('private');

    DB::table('provinces')->insert(['id' => '11', 'name' => 'PROVINSI CONTOH']);
    DB::table('regencies')->insert(['id' => '1101', 'province_id' => '11', 'name' => 'KABUPATEN CONTOH']);
    DB::table('districts')->insert(['id' => '1101010', 'regency_id' => '1101', 'name' => 'KECAMATAN CONTOH']);
    DB::table('villages')->insert(['id' => '1101010001', 'district_id' => '1101010', 'name' => 'KALURAHAN CONTOH']);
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
