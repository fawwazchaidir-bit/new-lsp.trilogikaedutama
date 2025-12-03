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
            'nik' => 'required|string|max:20|unique:pesertas',
            'email' => 'required|email|unique:pesertas',
            'telepon' => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string',
            'pendidikan_terakhir' => 'required|string|max:50',
            'pekerjaan' => 'required|string|max:100',
        ]);

        Peserta::create($validated);

        return redirect()->route('peserta.index')
            ->with('success', 'Peserta berhasil ditambahkan');
    }

    public function show(Peserta $pesertum)
    {
        return view('peserta.show', compact('pesertum'));
    }

    public function edit(Peserta $pesertum)
    {
        return view('peserta.edit', compact('pesertum'));
    }

    public function update(Request $request, Peserta $pesertum)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:20|unique:pesertas,nik,' . $pesertum->id,
            'email' => 'required|email|unique:pesertas,email,' . $pesertum->id,
            'telepon' => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string',
            'pendidikan_terakhir' => 'required|string|max:50',
            'pekerjaan' => 'required|string|max:100',
        ]);

        $pesertum->update($validated);

        return redirect()->route('peserta.index')
            ->with('success', 'Peserta berhasil diupdate');
    }

    public function destroy(Peserta $pesertum)
    {
        $pesertum->delete();

        return redirect()->route('peserta.index')
            ->with('success', 'Peserta berhasil dihapus');
    }
}
