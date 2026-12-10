<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Signatures;

class SignatureController extends Controller
{
    /** Tampilkan tanda tangan kepada pemiliknya, atau kepada super-admin, admin, dan asesor. */
    public function show(User $user)
    {
        abort_unless(
            auth()->id() === $user->id || auth()->user()->hasAnyRole(['super-admin', 'admin', 'asesor']),
            403
        );

        $path = $user->userData?->signature_path;
        $disk = Signatures::disk($path);

        abort_if($disk === null, 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
