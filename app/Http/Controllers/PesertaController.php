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
        $schemas = \App\Models\Schema::all(['id', 'judul', 'nomor']);
        $programs = \App\Models\Program::all(['id', 'title', 'schema_id']);

        return view('peserta.index', compact('pesertas', 'schemas', 'programs'));
    }

    public function create()
    {
        return view('peserta.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:20|unique:pesertas',
            'email' => 'nullable|email|unique:pesertas',
            'telepon' => 'nullable|string|max:20',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'warga_negara' => 'nullable|string|max:50',
            'pendidikan' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'kode_pos' => 'nullable|string|max:10',
            'nama_sekolah' => 'nullable|string|max:255',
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
        // Jika request AJAX, return JSON untuk modal edit
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $pesertum
            ]);
        }

        // Jika bukan AJAX, return view
        return view('peserta.edit', compact('pesertum'));
    }

    public function update(Request $request, Peserta $pesertum)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:20|unique:pesertas,nik,' . $pesertum->id,
            'email' => 'nullable|email|unique:pesertas,email,' . $pesertum->id,
            'telepon' => 'nullable|string|max:20',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'warga_negara' => 'nullable|string|max:50',
            'pendidikan' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'kode_pos' => 'nullable|string|max:10',
            'nama_sekolah' => 'nullable|string|max:255',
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
