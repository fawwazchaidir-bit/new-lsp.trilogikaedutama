<?php

namespace App\Http\Controllers;

use App\Models\BuktiPersyaratan;
use Illuminate\Support\Facades\Storage;

class BuktiPersyaratanController extends Controller
{
    public function lihat($id)
    {
        $bukti = BuktiPersyaratan::findOrFail($id);

        // Optional: pastikan user hanya buka miliknya sendiri
        if ($bukti->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$bukti->path || !Storage::disk('private')->exists($bukti->path)) {
            abort(404, 'File tidak ditemukan');
        }

        return response()->file(
            Storage::disk('private')->path($bukti->path)
        );
    }
}
