<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Console\Output\BufferedOutput;

/** @return array{0: int, 1: string} kode keluar dan keluaran konsol */
function jalankanAudit(array $opsi = []): array
{
    $kode = Artisan::call('users:audit-default-passwords', $opsi, $buffer = new BufferedOutput);

    return [$kode, $buffer->fetch()];
}

function akunUji(string $email, ?string $password): User
{
    return User::forceCreate([
        'name' => 'Uji',
        'email' => $email,
        'password' => $password === null ? null : Hash::make($password),
    ]);
}

beforeEach(function () {
    // Supaya Artisan::call() menangkap output asli (bukan mock bekas migrate RefreshDatabase).
    $this->withoutMockingConsoleOutput();
});

it('melaporkan akun bawaan dengan password lama tanpa mencetak password', function () {
    akunUji('trilogikaedutamayk@gmail.com', 'passwd3logi');
    akunUji('asesor1@gmail.com', 'password');
    akunUji('orang@example.com', 'password');

    [$kode, $keluaran] = jalankanAudit();

    expect($kode)->toBe(1)
        ->and($keluaran)->toContain('trilogikaedutamayk@gmail.com')
        ->and($keluaran)->toContain('asesor1@gmail.com')
        ->and($keluaran)->not->toContain('orang@example.com')
        ->and($keluaran)->not->toContain('passwd3logi')
        ->and(Hash::check('passwd3logi', User::where('email', 'trilogikaedutamayk@gmail.com')->value('password')))->toBeTrue();
});

it('--all memeriksa seluruh user dan melewati akun tanpa password', function () {
    akunUji('admin-lain@example.com', 'passwd3logi');
    akunUji('aman@example.com', 'Sandi-Aman-Uji-9');
    akunUji('google@example.com', null);

    [$kode, $keluaran] = jalankanAudit(['--all' => true]);

    expect($kode)->toBe(1)
        ->and($keluaran)->toContain('admin-lain@example.com')
        ->and($keluaran)->not->toContain('aman@example.com')
        ->and($keluaran)->not->toContain('google@example.com')
        ->and($keluaran)->not->toContain('$2y$');
});

it('--rotate mengganti password, mencetaknya sekali, dan mengingatkan hapus sesi', function () {
    $bocor = akunUji('trilogikaedutamayk@gmail.com', 'passwd3logi');
    $bocor->forceFill(['remember_token' => 'token-lama'])->save();
    $aman = akunUji('test@gmail.com', 'Sudah-Diganti-Operator-7');

    [$kode, $keluaran] = jalankanAudit(['--rotate' => true]);

    $bocor->refresh();
    expect($kode)->toBe(0)
        ->and(Hash::check('passwd3logi', $bocor->password))->toBeFalse()
        ->and($bocor->remember_token)->not->toBe('token-lama')
        ->and(preg_match('/trilogikaedutamayk@gmail\.com\s*\|?\s*([A-Za-z0-9]{20})\b/', $keluaran, $m))->toBe(1)
        ->and(Hash::check($m[1], $bocor->password))->toBeTrue()
        ->and(strtolower($keluaran))->toContain('sesi')
        ->and(Hash::check('Sudah-Diganti-Operator-7', $aman->fresh()->password))->toBeTrue();

    [$kodeUlang] = jalankanAudit(['--rotate' => true]);
    expect($kodeUlang)->toBe(0)
        ->and(Hash::check($m[1], $bocor->fresh()->password))->toBeTrue();
});
