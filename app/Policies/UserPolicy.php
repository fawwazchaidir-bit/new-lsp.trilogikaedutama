<?php

namespace App\Policies;

use App\Models\User;

/**
 * Pola web utama: super-admin mengelola semua akun; admin biasa hanya boleh menyunting nama
 * dan email akun peserta. Karena tidak ada yang bisa mengubah atau menghapus dirinya sendiri,
 * super-admin terakhir tidak bisa hilang lewat halaman ini.
 */
class UserPolicy
{
    public function create(User $actor): bool
    {
        return $actor->hasRole('super-admin');
    }

    public function update(User $actor, User $target): bool
    {
        if ($actor->hasRole('super-admin')) {
            return true;
        }

        return $actor->hasRole('admin') && ! $target->hasAnyRole(User::STAFF_ROLES);
    }

    public function changeRole(User $actor, User $target): bool
    {
        return $actor->hasRole('super-admin') && ! $actor->is($target);
    }

    public function delete(User $actor, User $target): bool
    {
        return $actor->hasRole('super-admin') && ! $actor->is($target);
    }
}
