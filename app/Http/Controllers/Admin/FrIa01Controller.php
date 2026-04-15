<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Asesmen;
use App\Models\FrIa01;
use App\Models\FrIa01Detail;

class FrIa01Controller extends Controller
{
    /**
     * Show form to fill FR.IA.01
     */
    public function create($asesmenId)
    {
        $asesmen = Asesmen::with(['user', 'schema.unitKompetensis.elemenKompetensis.kriteriaUnjukKerjas'])->findOrFail($asesmenId);
        
        $units = $asesmen->schema ? $asesmen->schema->unitKompetensis : collect();

        return view('admin.fr_ia_01.create', compact('asesmen', 'units'));
    }

    /**
     * Store the assessment results
     */
    public function store(Request $request, $asesmenId)
    {
        $asesmen = Asesmen::findOrFail($asesmenId);

        $request->validate([
            'tuk_name' => 'required|string',
            'tanggal_asesmen' => 'required|date',
            'is_kompeten' => 'required|boolean',
            'kuk' => 'required|array', // kuk[kuk_id] = K / BK (1 / 0)
        ]);

        $frIa01 = FrIa01::create([
            'asesmen_id' => $asesmen->id,
            'asesor_id' => auth()->id() ?? 1,
            'tuk_name' => $request->tuk_name,
            'tanggal_asesmen' => $request->tanggal_asesmen,
            'catatan_asesor' => $request->catatan_asesor,
            'is_kompeten' => $request->is_kompeten,
        ]);

        foreach ($request->kuk as $kukId => $isKompeten) {
            // Find which Elemen & Unit this KUK belongs to
            $kuk = \App\Models\KriteriaUnjukKerja::with('elemenKompetensi')->find($kukId);

            if ($kuk && $kuk->elemenKompetensi) {
                FrIa01Detail::create([
                    'fr_ia_01_id' => $frIa01->id,
                    'unit_kompetensi_id' => $kuk->elemenKompetensi->unit_kompetensi_id,
                    'elemen_kompetensi_id' => $kuk->elemen_kompetensi_id,
                    'kriteria_unjuk_kerja_id' => $kuk->id,
                    'kompeten' => $isKompeten,
                    'penilaian_lanjut' => $request->penilaian_lanjut[$kukId] ?? null,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Form FR.IA.01 berhasil disimpan.');
    }
}
