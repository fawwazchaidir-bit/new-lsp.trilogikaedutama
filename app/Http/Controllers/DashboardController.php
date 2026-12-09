<?php

namespace App\Http\Controllers;

use App\Models\Asesmen;
use App\Models\DataSertifikasi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index()
    {
        // Satu pendaftaran per skema: yang sudah diterima didahulukan.
        $registrasi = DataSertifikasi::where('user_id', auth()->id())->latest('id')->get();
        $data = $registrasi->firstWhere('status', 'diterima') ?? $registrasi->first();

        if (($data->status ?? null) === 'diterima') {
            session()->flash('check', 'Anda sudah diterima oleh admin');
        }

        return view('dashboard2', compact('data'));
    }

    public function apl02Peserta(Request $request)
    {
        // APL-02 hanya untuk skema yang pendaftarannya sudah diterima admin.
        $diterima = DataSertifikasi::with('schema')
            ->where(['user_id' => auth()->id(), 'status' => 'diterima'])
            ->latest('id')
            ->get();

        if ($request->filled('schema')) {
            $diterima = $diterima->where('schema_id', (int) $request->query('schema'))->values();
        }

        if ($diterima->isEmpty()) {
            return redirect()->route('dashboard')
                ->with('error', 'APL-02 bisa diisi setelah pendaftaran sertifikasi Anda diterima admin.');
        }

        if ($diterima->count() > 1) {
            return view('asesmen.pilih-skema', ['registrasi' => $diterima]);
        }

        // Cek atau buat Asesmen baru untuk peserta user ini
        $asesmen = Asesmen::firstOrCreate(
            [
                'user_id' => auth()->id(),
                'schema_id' => $diterima->first()->schema_id,
            ],
            [
                'status' => 'pra-asesmen',
            ]
        );

        // Redirect ke form Livewire yang baru saja kita buat menggunakan Asesmen_id
        return redirect()->route('asesmen.apl02', ['asesmen_id' => $asesmen->id]);
    }
}
