<?php

use App\Models\PesanProgram;
use App\Models\Program;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Artisan;
use Midtrans\MT_Tests;

// Seluruh data di file ini rekaan (CONTOH). Kunci server berasal dari phpunit.xml.

function pesananBayar(array $atribut = []): PesanProgram
{
    $pesanan = PesanProgram::create(array_merge([
        'id_program' => 1,
        'nama' => 'Peserta CONTOH',
        'email' => 'contoh@example.com',
        'no_hp' => '080000000000',
        'tempat_lahir' => 'Kota CONTOH',
        'tgl_lahir' => '2000-01-01',
        'jenis_kelamin' => 'Perempuan',
        'alamat_ktp' => 'Alamat CONTOH',
        'alamat_domisili' => 'Alamat CONTOH',
        'pendidikan' => 'S1',
        'harga' => 1000000,
        'status' => 'process_full',
    ], $atribut));
    $pesanan->update(['order_id' => $pesanan->uuid]);

    return $pesanan->fresh();
}

/** Atur jawaban API Midtrans untuk pengecekan status. */
function jawabanMidtrans(string $status, string $gross = '1000000.00'): void
{
    MT_Tests::$stubHttpResponse = json_encode([
        'status_code' => '200',
        'transaction_status' => $status,
        'fraud_status' => 'accept',
        'gross_amount' => $gross,
        'payment_type' => 'bank_transfer',
        'settlement_time' => '2026-12-09 10:00:00',
    ]);
}

function notifikasi(PesanProgram $pesanan, ?string $signature = null): array
{
    $payload = [
        'order_id' => $pesanan->order_id,
        'status_code' => '200',
        'gross_amount' => '1000000.00',
        'transaction_status' => 'settlement',
    ];
    $payload['signature_key'] = $signature ?? hash(
        'sha512',
        $payload['order_id'].$payload['status_code'].$payload['gross_amount'].config('midtrans.server_key')
    );

    return $payload;
}

const URL_NOTIFIKASI = '/api/payments/midtrans/notification';

it('POST /pay-success tidak bisa mengubah status bila Midtrans tidak menyatakan lunas', function (?string $status) {
    $pesanan = pesananBayar();
    if ($status !== null) {
        jawabanMidtrans($status);
    }

    $this->postJson("/pay-success/{$pesanan->id}", ['status' => 'paid_full'])
        ->assertOk()
        ->assertExactJson(['received' => true]);

    expect($pesanan->fresh()->status)->toBe('process_full');
})->with([
    'transaksi tidak ada' => [null],
    'masih pending' => ['pending'],
    'ditolak' => ['deny'],
]);

it('POST /pay-success menandai lunas hanya dari hasil pengecekan server', function () {
    $pesanan = pesananBayar(['status' => 'process_dp']);
    jawabanMidtrans('settlement');

    $this->postJson("/pay-success/{$pesanan->id}")->assertOk();

    expect($pesanan->fresh()->status)->toBe('paid_dp')
        ->and($pesanan->fresh()->paid_at)->not->toBeNull()
        ->and(MT_Tests::$lastHttpRequest['url'])->toContain($pesanan->order_id);
});

it('menolak notifikasi dengan signature salah', function () {
    $pesanan = pesananBayar();
    jawabanMidtrans('settlement');

    $this->postJson(URL_NOTIFIKASI, notifikasi($pesanan, str_repeat('0', 128)))->assertForbidden();
    $this->postJson(URL_NOTIFIKASI, ['order_id' => ['x'], 'signature_key' => 'y'])->assertForbidden();

    expect($pesanan->fresh()->status)->toBe('process_full')
        ->and(MT_Tests::$lastHttpRequest)->toBeNull();
});

it('menerima notifikasi sah dan mengubah status, termasuk bila diulang', function () {
    $pesanan = pesananBayar();
    jawabanMidtrans('settlement');

    $this->postJson(URL_NOTIFIKASI, notifikasi($pesanan))->assertOk();
    $this->postJson(URL_NOTIFIKASI, notifikasi($pesanan))->assertOk();

    expect($pesanan->fresh()->status)->toBe('paid_full')
        ->and($pesanan->fresh()->payment_type)->toBe('bank_transfer');
});

it('tidak mempercayai isi notifikasi: status diambil ulang dari Midtrans', function () {
    $pesanan = pesananBayar();
    jawabanMidtrans('pending');

    $this->postJson(URL_NOTIFIKASI, notifikasi($pesanan))->assertOk();

    expect($pesanan->fresh()->status)->toBe('process_full');
});

it('tidak menandai lunas bila nominal berbeda dari tagihan', function () {
    $pesanan = pesananBayar();
    jawabanMidtrans('settlement', '10000.00');

    $this->postJson(URL_NOTIFIKASI, notifikasi($pesanan))->assertOk();

    expect($pesanan->fresh()->status)->toBe('process_full');
});

it('membatalkan pesanan yang kedaluwarsa', function () {
    $pesanan = pesananBayar();
    jawabanMidtrans('expire');

    $this->postJson(URL_NOTIFIKASI, notifikasi($pesanan))->assertOk();

    expect($pesanan->fresh()->status)->toBe('canceled');
});

it('meminta Midtrans mengirim ulang bila API tidak bisa dihubungi', function () {
    $pesanan = pesananBayar();
    MT_Tests::$stubHttpResponse = '{"status_code":"500"}';

    $this->postJson(URL_NOTIFIKASI, notifikasi($pesanan))->assertStatus(503);

    expect($pesanan->fresh()->status)->toBe('process_full');
});

it('tidak menghidupkan pesanan yang sudah dihapus admin', function () {
    $pesanan = pesananBayar();
    $pesanan->delete();
    jawabanMidtrans('settlement');

    $this->postJson(URL_NOTIFIKASI, notifikasi($pesanan))->assertOk();

    expect(PesanProgram::withTrashed()->find($pesanan->id)->status)->toBe('process_full');
});

it('payments:sync-pending melunasi pesanan yang notifikasinya tidak sampai', function () {
    $pesanan = pesananBayar();
    $lama = pesananBayar();
    $lama->forceFill(['created_at' => now()->subDays(10)])->save();
    jawabanMidtrans('settlement');

    Artisan::call('payments:sync-pending');

    expect($pesanan->fresh()->status)->toBe('paid_full')
        ->and($lama->fresh()->status)->toBe('process_full');
});

it('menjadwalkan sinkron tiap 10 menit', function () {
    $this->withoutMockingConsoleOutput();
    $this->artisan('schedule:list');

    expect(Artisan::output())->toMatch('/\*\/10\s+\*\s+\*\s+\*\s+\*.*payments:sync-pending/');
});

it('menolak jalan di production tanpa server key', function () {
    $this->app['env'] = 'production';
    config(['midtrans.server_key' => '']);

    (new AppServiceProvider($this->app))->boot();
})->throws(RuntimeException::class, 'midtrans.server_key');

it('tidak memakai env() di luar folder config', function () {
    $file = collect([app_path(), resource_path('views'), base_path('routes')])
        ->flatMap(fn (string $dir) => Illuminate\Support\Facades\File::allFiles($dir));

    $pelanggar = $file->filter(fn ($f) => preg_match('/(?<![\w>:$])env\(/', $f->getContents()))
        ->map->getRelativePathname()
        ->values()
        ->all();

    expect($pelanggar)->toBe([]);
});

it('mengirim URL notifikasi per transaksi hanya bila https', function () {
    $program = Program::create(['title' => 'Program CONTOH', 'content' => 'Isi', 'harga' => 1500000, 'harga_dp' => 500000]);
    MT_Tests::$stubHttpResponse = '{"token":"token-contoh"}';

    config(['midtrans.notification_url' => 'https://lsp.example.test/api/payments/midtrans/notification']);
    $this->post('/pesan-program/store', formulirDaftar($program))->assertRedirect();
    expect(MT_Tests::$lastHttpRequest['curl'][CURLOPT_HTTPHEADER])
        ->toContain('X-Override-Notification: https://lsp.example.test/api/payments/midtrans/notification');

    config(['midtrans.notification_url' => null]);
    $this->post('/pesan-program/store', formulirDaftar($program))->assertRedirect();
    expect(implode("\n", MT_Tests::$lastHttpRequest['curl'][CURLOPT_HTTPHEADER]))
        ->not->toContain('X-Override-Notification');
});
