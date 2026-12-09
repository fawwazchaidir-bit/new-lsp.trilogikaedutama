<?php

use App\Models\DataSertifikasi;
use App\Models\UserData;
use App\Services\RedesignPesertaService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

it('tidak punya nilai bawaan untuk PESERTA_API_KEY', function () {
    expect(file_get_contents(config_path('app.php')))->toContain("env('PESERTA_API_KEY'),");
});

it('tidak mengirim apa pun ke web utama bila PESERTA_API_KEY kosong', function (?string $kunci) {
    config(['app.peserta_api_key' => $kunci]);
    Http::fake();
    Log::spy();

    $service = new RedesignPesertaService;

    expect($service->sendPesertaToRedesign(new DataSertifikasi(['user_id' => 1])))->toBeFalse()
        ->and($service->checkPesertaExists(new UserData))->toBeFalse();

    Http::assertNothingSent();
    Log::shouldHaveReceived('warning')->twice();
})->with([null, '', '   ']);
