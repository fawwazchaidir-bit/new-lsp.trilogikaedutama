<?php

use App\Models\User;
use Database\Seeders\UserAsesmenSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Console\Output\BufferedOutput;

const EMAIL_ADMIN = 'trilogikaedutamayk@gmail.com';
const EMAIL_GUEST = 'test@gmail.com';

function isiPasswordSeed(?string $admin, ?string $guest): void
{
    config(['seeding.passwords.admin' => $admin, 'seeding.passwords.guest' => $guest]);
}

function jalankanSeeder(string $seeder = UserSeeder::class): string
{
    Artisan::call('db:seed', ['--class' => $seeder, '--force' => true], $buffer = new BufferedOutput);

    return $buffer->fetch();
}

beforeEach(function () {
    $this->withoutMockingConsoleOutput();
});

it('berhenti di production bila password env belum diisi dan tidak membuat akun', function () {
    $this->app['env'] = 'production';
    isiPasswordSeed('Rahasia-Admin-Uji-2', null);

    expect(fn () => jalankanSeeder())->toThrow(RuntimeException::class, 'SEED_GUEST_PASSWORD')
        ->and(User::count())->toBe(0);
});

it('memakai password dari env tanpa mencetaknya', function () {
    isiPasswordSeed('Rahasia-Admin-Uji-2', 'Rahasia-Guest-Uji-3');

    $keluaran = jalankanSeeder();

    $admin = User::where('email', EMAIL_ADMIN)->first();
    expect(Hash::check('Rahasia-Admin-Uji-2', $admin->password))->toBeTrue()
        ->and($admin->hasRole('admin'))->toBeTrue()
        ->and($admin->email_verified_at)->not->toBeNull()
        ->and(Hash::check('Rahasia-Guest-Uji-3', User::where('email', EMAIL_GUEST)->value('password')))->toBeTrue()
        ->and($keluaran)->not->toContain('Rahasia-Admin-Uji-2');
});

it('membuat password acak di non-production dan mencetaknya sekali', function () {
    isiPasswordSeed(null, null);

    $keluaran = jalankanSeeder();

    foreach ([EMAIL_ADMIN, EMAIL_GUEST] as $email) {
        $hash = User::where('email', $email)->value('password');
        expect(preg_match('/'.preg_quote($email, '/').'\s*\|?\s*([A-Za-z0-9]{20})\b/', $keluaran, $m))->toBe(1)
            ->and(Hash::check($m[1], $hash))->toBeTrue()
            ->and(Hash::check('password', $hash))->toBeFalse()
            ->and(substr_count($keluaran, $m[1]))->toBe(1);
    }
});

it('tidak menimpa akun yang sudah ada saat diulang', function () {
    isiPasswordSeed('Rahasia-Admin-Uji-2', 'Rahasia-Guest-Uji-3');
    jalankanSeeder();
    $hashAwal = User::where('email', EMAIL_ADMIN)->value('password');

    $this->app['env'] = 'production';
    isiPasswordSeed(null, null);
    jalankanSeeder();

    expect(User::where('email', EMAIL_ADMIN)->value('password'))->toBe($hashAwal)
        ->and(User::count())->toBe(2);
});

it('tidak membuat data contoh di production', function () {
    $this->app['env'] = 'production';

    jalankanSeeder(UserAsesmenSeeder::class);

    expect(User::count())->toBe(0);
});

it('tidak memuat password literal di seeder', function () {
    foreach (glob(database_path('seeders/*.php')) as $file) {
        expect(file_get_contents($file))
            ->not->toContain('passwd3logi')
            ->not->toContain("Hash::make('")
            ->not->toContain("bcrypt('");
    }
});
