<?php

namespace App\Http\Controllers;

use App\Models\ElemenKompetensi;
use App\Models\UnitKompetensi;
use Illuminate\Http\Request;

class ElemenKompetensiController extends Controller
{
    public function index($unitId)
    {
        $unit = UnitKompetensi::findOrFail($unitId);
        $elemenKompetensis = ElemenKompetensi::where('unit_kompetensi_id', $unitId)->get();
        return view('schema.elemenKom', compact('elemenKompetensis', 'unit'));
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'judul' => 'required',
            'unit_kompetensi_id' => 'required|exists:unit_kompetensis,id',
        ]);

        ElemenKompetensi::create($validate);
        return redirect()->back()->with('success', 'Elemen Kompetensi berhasil ditambahkan');
    }

    public function edit(ElemenKompetensi $elemenKompetensi)
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail Data Elemen Kompetensi',
            'data'    => $elemenKompetensi
        ]);
    }

    public function update(Request $request, ElemenKompetensi $elemenKompetensi)
    {
        $validate = $request->validate([
            'judul' => 'required',
        ]);
        $elemenKompetensi->update($validate);
        return redirect()->back()->with('success', 'Elemen Kompetensi berhasil diupdate');
    }

    public function destroy(ElemenKompetensi $elemenKompetensi)
    {
        $elemenKompetensi->delete();
        return redirect()->back()->with('success', 'Elemen Kompetensi berhasil dihapus');
    }
}
