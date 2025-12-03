<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;

class PesertaController extends Controller
{

    public function index()
    {
        // Simple query dengan pagination Laravel
        $pesertas = Peserta::orderBy('created_at', 'desc')->paginate(10);

        return view('peserta.index', compact('pesertas'));
    }

    public function create()
    {
        return view('peserta.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:16',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:15',
            'tanggal_lahir' => 'nullable|date',
            'tempat_lahir' => 'nullable|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
            'warga_negara' => 'nullable|string|max:255',
            'pendidikan' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'kode_pos' => 'nullable|string|max:10',
            'nama_sekolah' => 'nullable|string|max:255',
        ]);

        Peserta::create($validated);

        return redirect()->route('peserta.index')->with('success', 'Data peserta berhasil ditambahkan');
    }

    public function show(Peserta $peserta)
    {
        //
    }


    public function edit(Peserta $peserta)
    {
        return view('peserta.edit', compact('peserta'));
    }

    public function update(Request $request, Peserta $peserta)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:16',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:15',
            'tanggal_lahir' => 'nullable|date',
            'tempat_lahir' => 'nullable|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
            'warga_negara' => 'nullable|string|max:255',
            'pendidikan' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'kode_pos' => 'nullable|string|max:10',
            'nama_sekolah' => 'nullable|string|max:255',
        ]);

        $peserta->update($validated);

        return redirect()->route('peserta.index')->with('success', 'Data peserta berhasil diupdate');
    }


    public function destroy(Peserta $peserta)
    {
        $peserta->delete();
        return redirect()->route('peserta.index')->with('success', 'Data peserta berhasil dihapus');
    }
}
