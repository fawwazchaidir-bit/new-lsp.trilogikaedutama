<?php

namespace App\Http\Controllers;

use App\Models\UnitKompetensi;
use Illuminate\Http\Request;
use App\Models\Schema;

class UnitKompetensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($schemaId)
    {
        $schema = Schema::findOrFail($schemaId);
        $units = UnitKompetensi::where('schema_id', $schemaId)->get();

        return view('schema.unitKom', compact(['units','schema']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate($this->aturan() + [
            'schema_id' => 'required|exists:schemas,id',
        ]);

        UnitKompetensi::create($validate);

        return redirect()->back()->with('success', 'Unit Kompetensi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(UnitKompetensi $unitKompetensi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UnitKompetensi $unitKompetensi)
    {
        return response()->json([
                'success' => true,
                'message' => 'Detail Data Unit Kompetensi',
                'data'    => $unitKompetensi
            ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UnitKompetensi $unitKompetensi)
    {
        // Skema unit tidak dipindahkan lewat formulir edit.
        $unitKompetensi->update($request->validate($this->aturan()));

        return redirect()->back()->with('success', 'Unit Kompetensi berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UnitKompetensi $unitKompetensi)
    {
        $unitKompetensi->delete();

        // 303 supaya fetch() mengikuti pengalihan dengan GET, bukan DELETE.
        return redirect()->back(303)->with('success', 'Unit Kompetensi berhasil di hapus');
    }

    /** @return array<string, string> */
    private function aturan(): array
    {
        return [
            'kode' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'jenis_standar' => 'required|string|max:255',
        ];
    }
}
