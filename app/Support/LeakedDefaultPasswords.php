<?php

namespace App\Support;

use Illuminate\Support\Facades\Hash;
use Throwable;

/**
 * Password bawaan LAMA yang dulu tertulis di seeder (ada di riwayat git, jadi dianggap bocor).
 * Disimpan hanya untuk dicocokkan oleh users:audit-default-passwords; BUKAN rahasia dan tidak
 * boleh dipakai lagi sebagai password. Disalin dari web utama.
 */
final class LeakedDefaultPasswords
{
    /** Akun yang pernah dibuat seeder LSP dengan password tertulis di repo. */
    public const SEEDED_EMAILS = [
        'trilogikaedutamayk@gmail.com',
        'test@gmail.com',
        'asesor1@gmail.com',
        'asesor2@gmail.com',
    ];

    /** @var array<int, string> */
    private const PASSWORDS = [
        'Superpasswd3logi',
        'passwd3logi',
        'password',
    ];

    public static function matches(?string $hash): bool
    {
        if (! is_string($hash) || $hash === '') {
            return false;
        }

        foreach (self::PASSWORDS as $password) {
            try {
                if (Hash::check($password, $hash)) {
                    return true;
                }
            } catch (Throwable) {
                // Hash dengan algoritma tak dikenal: tidak bisa dicocokkan, anggap bukan default.
                return false;
            }
        }

        return false;
    }
}
