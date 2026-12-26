<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Asesmen;
use Illuminate\Http\RedirectResponse;

/**
 * Pembatasan yang sama untuk FR.IA.01 dan FR.IA.03 (Paket 16b): staf tidak mengisinya untuk asesmen
 * miliknya sendiri, dan keduanya tidak disimpan bila pendaftaran peserta tidak lagi diterima.
 */
trait MembatasFrIa
{
    /** Pengalihan penolakan bila asesmen ini milik pengguna yang login; null bila boleh dilanjutkan. */
    protected function tolakBilaMilikSendiri(Asesmen $asesmen, string $formulir): ?RedirectResponse
    {
        if (! $asesmen->milik(auth()->user())) {
            return null;
        }

        return redirect()
            ->route('admin.apl02.show', $asesmen)
            ->with('error', "Anda tidak dapat mengisi {$formulir} untuk APL-02 milik Anda sendiri.");
    }

    /**
     * Pesan penolakan bila pendaftaran peserta tidak lagi diterima; null bila masih diterima. Panggil di
     * dalam transaksi, sesudah baris asesmen dikunci, supaya perubahan status tidak terlewat.
     */
    protected function penolakanBilaTidakDiterima(Asesmen $terkunci): ?string
    {
        return $terkunci->pendaftaranMasihDiterima()
            ? null
            : 'Pendaftaran peserta ini tidak lagi berstatus diterima. FR.IA tidak dapat disimpan.';
    }
}
