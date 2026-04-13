<?php

namespace App\Http\Controllers;

use App\Models\KriteriaUnjukKerja;
use App\Models\ElemenKompetensi;
use Illuminate\Http\Request;

class KriteriaUnjukKerjaController extends Controller
{
    public function index($elemenId)
    {
        $elemen = ElemenKompetensi::with('unitKompetensi')->findOrFail($elemenId);
        $kuks = KriteriaUnjukKerja::where('elemen_kompetensi_id', $elemenId)->get();
        return view('schema.kuk', compact('kuks', 'elemen'));
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'pernyataan' => 'required',
            'elemen_kompetensi_id' => 'required|exists:elemen_kompetensis,id',
        ]);

        KriteriaUnjukKerja::create($validate);
        return redirect()->back()->with('success', 'Kriteria Unjuk Kerja berhasil ditambahkan');
    }

    public function edit(KriteriaUnjukKerja $kuk)
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail Data Kriteria Unjuk Kerja',
            'data'    => $kuk
        ]);
    }

    public function update(Request $request, KriteriaUnjukKerja $kuk)
    {
        $validate = $request->validate([
            'pernyataan' => 'required',
        ]);
        $kuk->update($validate);
        return redirect()->back()->with('success', 'Kriteria Unjuk Kerja berhasil diupdate');
    }

    public function destroy(KriteriaUnjukKerja $kuk)
    {
        $kuk->delete();
        return redirect()->back()->with('success', 'Kriteria Unjuk Kerja berhasil dihapus');
    }
}
