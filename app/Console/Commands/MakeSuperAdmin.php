<?php

namespace App\Console\Commands;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Console\Command;

/** Jadikan satu akun yang sudah ada sebagai super-admin (dipakai untuk super-admin pertama). */
class MakeSuperAdmin extends Command
{
    protected $signature = 'users:make-super-admin {email : Email akun yang sudah terdaftar}';

    protected $description = 'Jadikan akun yang sudah ada sebagai super-admin';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Akun dengan email itu tidak ditemukan. Daftarkan dulu lewat halaman Register.');

            return self::FAILURE;
        }

        (new RoleSeeder)->run();
        $sebelumnya = $user->getRoleNames()->implode(', ') ?: 'tanpa role';
        $user->syncRoles(['super-admin']);

        $this->info("{$user->email} sekarang super-admin (sebelumnya: {$sebelumnya}).");

        return self::SUCCESS;
    }
}
