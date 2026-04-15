<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\FrIa01;
use App\Models\FrIa01Detail;
use App\Models\Schema;
use App\Models\UnitKompetensi;

class FrIa01Controller extends Controller
{
    /**
     * Show form to fill FR.IA.01
     */
    public function create($userId)
    {
        $asesi = User::findOrFail($userId);
        
        // Load all units that the Asesi might be assessed against.
        // Usually, would map user's selected Schema -> Units
        $units = UnitKompetensi::with('elemenKompetensis.kriteriaUnjukKerjas')->get();

        return view('admin.fr_ia_01.create', compact('asesi', 'units'));
    }

    /**
     * Store the assessment results
     */
    public function store(Request $request, $userId)
    {
        $asesi = User::findOrFail($userId);

        $request->validate([
            'tuk_name' => 'required|string',
            'tanggal_asesmen' => 'required|date',
            'is_kompeten' => 'required|boolean',
            'kuk' => 'required|array', // kuk[kuk_id] = K / BK (1 / 0)
        ]);

        $frIa01 = FrIa01::create([
            'user_id' => $asesi->id,
            'asesor_id' => auth()->id() ?? 1,
            'schema_id' => null, // Provide default or selected schema if applicable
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
