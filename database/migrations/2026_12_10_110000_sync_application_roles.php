<?php

use Database\Seeders\RoleSeeder;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Production tidak menjalankan seeder, jadi peran disiapkan lewat migrasi: super-admin, admin,
 * asesor, guest dibuat bila belum ada, dan co-admin dihapus (akunnya tetap ada, tanpa peran itu).
 * Akun super-admin pertama: php artisan users:make-super-admin {email}
 */
return new class extends Migration
{
    public function up(): void
    {
        (new RoleSeeder)->run();

        Role::where('name', 'co-admin')->where('guard_name', 'web')->get()->each->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        // Tidak dikembalikan: peran co-admin sengaja dihapus.
    }
};
