<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Akun bawaan. Password TIDAK ditulis di sini: diambil dari config('seeding.passwords.*')
     * (env SEED_*_PASSWORD) atau dibuat acak di non-production.
     *
     * @var array<int, array{key: string, env: string, email: string, name: string, role: string}>
     */
    private const ACCOUNTS = [
        ['key' => 'admin', 'env' => 'SEED_ADMIN_PASSWORD', 'email' => 'trilogikaedutamayk@gmail.com', 'name' => 'trilogikaedutama', 'role' => 'admin'],
        ['key' => 'guest', 'env' => 'SEED_GUEST_PASSWORD', 'email' => 'test@gmail.com', 'name' => 'test', 'role' => 'guest'],
    ];

    /**
     * Run the database seeds. Aman diulang: akun yang sudah ada tidak diubah.
     */
    public function run(): void
    {
        $missing = array_filter(
            self::ACCOUNTS,
            fn (array $account) => ! User::where('email', $account['email'])->exists()
        );

        $this->assertPasswordsAvailable($missing);

        foreach (['admin', 'co-admin', 'guest'] as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $generated = [];

        foreach ($missing as $account) {
            $password = $this->configuredPassword($account['key']);

            if ($password === null) {
                // Hanya mungkin di non-production (production sudah dihentikan di atas).
                $password = Str::random(20);
                $generated[] = ['email' => $account['email'], 'password' => $password];
            }

            $user = (new User)->forceFill([
                'name' => $account['name'],
                'email' => $account['email'],
                'email_verified_at' => now(),
                'password' => Hash::make($password),
                'remember_token' => Str::random(10),
            ]);
            $user->save();
            $user->assignRole($account['role']);
        }

        if ($generated !== [] && $this->command) {
            $this->command->warn('Password acak (SEED_*_PASSWORD kosong). Dicetak SEKALI ini saja, simpan sekarang:');
            $this->command->table(['Email', 'Password'], $generated);
        }
    }

    private function configuredPassword(string $key): ?string
    {
        $value = config("seeding.passwords.{$key}");

        return is_string($value) && trim($value) !== '' ? $value : null;
    }

    /**
     * Di production, hentikan seeding SEBELUM membuat akun apa pun bila password env belum diisi.
     *
     * @param  array<int, array{key: string, env: string}>  $accounts  akun yang akan dibuat
     */
    private function assertPasswordsAvailable(array $accounts): void
    {
        if (! app()->isProduction()) {
            return;
        }

        $kosong = [];
        foreach ($accounts as $account) {
            if ($this->configuredPassword($account['key']) === null) {
                $kosong[] = $account['env'];
            }
        }

        if ($kosong !== []) {
            throw new RuntimeException(
                'Seeding dihentikan di production: password akun bawaan wajib diisi lewat environment ('
                .implode(', ', $kosong).'). Tidak ada akun yang dibuat. Isi variabel tersebut di .env '
                .'(jalankan php artisan config:clear bila config di-cache), lalu ulangi.'
            );
        }
    }
}
