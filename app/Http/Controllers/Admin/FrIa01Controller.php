<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Asesmen;
use App\Models\FrIa01;
use App\Models\FrIa01Detail;
use App\Models\KriteriaUnjukKerja;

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

        $validated = $request->validate([
            'tuk_name' => 'required|string|max:255',
            'tanggal_asesmen' => 'required|date',
            'is_kompeten' => 'required|boolean',
            'catatan_asesor' => 'nullable|string|max:5000',
            'kuk' => 'required|array', // kuk[kuk_id] = K / BK (1 / 0)
            'kuk.*' => 'required|boolean',
            'penilaian_lanjut' => 'nullable|array',
            'penilaian_lanjut.*' => 'nullable|string|max:255',
        ]);

        // Hanya KUK milik skema asesmen ini.
        $kukSkema = KriteriaUnjukKerja::with('elemenKompetensi')
            ->whereHas('elemenKompetensi.unitKompetensi', fn ($query) => $query->where('schema_id', $asesmen->schema_id))
            ->get()
            ->keyBy('id');

        if (array_diff(array_keys($validated['kuk']), $kukSkema->keys()->all()) !== []) {
            throw ValidationException::withMessages([
                'kuk' => 'Ada kriteria yang bukan bagian dari skema asesmen ini.',
            ]);
        }

        DB::transaction(function () use ($asesmen, $validated, $kukSkema) {
            $frIa01 = FrIa01::where('asesmen_id', $asesmen->id)->latest('id')->first()
                ?? new FrIa01(['asesmen_id' => $asesmen->id]);

            $frIa01->fill([
                'asesor_id' => auth()->id(),
                'tuk_name' => $validated['tuk_name'],
                'tanggal_asesmen' => $validated['tanggal_asesmen'],
                'catatan_asesor' => $validated['catatan_asesor'] ?? null,
                'is_kompeten' => $validated['is_kompeten'],
            ])->save();

            foreach ($validated['kuk'] as $kukId => $isKompeten) {
                $kuk = $kukSkema[$kukId];

                FrIa01Detail::updateOrCreate(
                    ['fr_ia_01_id' => $frIa01->id, 'kriteria_unjuk_kerja_id' => $kuk->id],
                    [
                        'unit_kompetensi_id' => $kuk->elemenKompetensi->unit_kompetensi_id,
                        'elemen_kompetensi_id' => $kuk->elemen_kompetensi_id,
                        'kompeten' => $isKompeten,
                        'penilaian_lanjut' => $validated['penilaian_lanjut'][$kukId] ?? null,
                    ]
                );
            }
        });

        return redirect()->back()->with('success', 'Form FR.IA.01 berhasil disimpan.');
    }
}
