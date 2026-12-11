<?php

use App\Models\DataSertifikasi;
use App\Models\User;
use App\Models\UserData;
use App\Services\WebUtamaPesertaService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

it('tidak punya nilai bawaan untuk API key web utama', function () {
    expect(file_get_contents(config_path('services.php')))
        ->toContain("'api_key' => env('APL_API_KEY'),")
        ->not->toContain('PESERTA_API_KEY')
        ->not->toContain('REDESIGN_API_URL');
});

it('tidak mengirim apa pun ke web utama bila API key kosong', function (?string $kunci) {
    config(['services.web_utama.enabled' => true, 'services.web_utama.api_key' => $kunci, 'services.web_utama.url' => 'http://web-utama.test']);
    Http::fake();
    Log::spy();

    $user = User::factory()->create();
    UserData::create(['user_id' => $user->id] + collect(formApl01())->except('signature')->all());
    $pendaftaran = DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => skema()->id, 'tujuan' => 'x', 'status' => 'diterima']);

    expect((new WebUtamaPesertaService)->kirim($pendaftaran))->toBeFalse()
        ->and($pendaftaran->fresh()->kirim_status)->toBe('gagal');

    Http::assertNothingSent();
    Log::shouldHaveReceived('warning')->once();
})->with([null, '', '   ']);
