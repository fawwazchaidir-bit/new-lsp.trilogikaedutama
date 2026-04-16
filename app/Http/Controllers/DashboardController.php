<?php

namespace App\Http\Controllers;

use App\Models\DataSertifikasi;
use App\Models\Asesmen;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index()
    {
        $data = DataSertifikasi::where('user_id', auth()->user()->id)->first(); 
        if ($data->status ?? '' == 'diterima') {
            session()->flash('check', 'Anda sudah diterima oleh admin');        
        }
        return view('dashboard2', compact('data'));
    }

    public function apl02Peserta()
    {
        $user_id = auth()->user()->id;
        
        // Pastikan peserta sudah memiliki data sertifikasi (sudah daftar jurusan)
        $dataSertifikasi = DataSertifikasi::where('user_id', $user_id)->first();

        if (!$dataSertifikasi) {
            return redirect()->route('dashboard')->with('error', 'Anda belum memilih skema sertifikasi.');
        }

        // Cek atau buat Asesmen baru untuk peserta user ini
        $asesmen = Asesmen::firstOrCreate(
            [
                'user_id' => $user_id,
                'schema_id' => $dataSertifikasi->schema_id,
            ],
            [
                'status' => 'pra-asesmen'
            ]
        );

        // Redirect ke form Livewire yang baru saja kita buat menggunakan Asesmen_id
        return redirect()->route('asesmen.apl02', ['asesmen_id' => $asesmen->id]);
    }
}
