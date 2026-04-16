<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asesmen;
use App\Models\FrIa03Asesmen;
use App\Models\FrIa03Jawaban;
use App\Models\FrIa03Pertanyaan;
use Illuminate\Http\Request;

class FrIa03Controller extends Controller
{
    /**
     * Show the form for creating or editing a new FR.IA.03.
     */
    public function create($id)
    {
        $asesmen = Asesmen::with(['user', 'schema.unitKompetensis'])->findOrFail($id);
        $units = $asesmen->schema->unitKompetensis;
        $units->load('frIa03Pertanyaans');

        // Check if data already exists to populate the form
        $frIa03 = FrIa03Asesmen::with('jawabans')->where('asesmen_id', $id)->first();
        $jawabans = [];
        if ($frIa03) {
            foreach ($frIa03->jawabans as $jawaban) {
                $jawabans[$jawaban->pertanyaan_id] = [
                    'tanggapan' => $jawaban->tanggapan,
                    'pencapaian' => $jawaban->pencapaian
                ];
            }
        }

        return view('admin.fr_ia_03.create', compact('asesmen', 'units', 'frIa03', 'jawabans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id)
    {
        $asesmen = Asesmen::findOrFail($id);

        $request->validate([
            'tanggapan' => 'nullable|array',
            'pencapaian' => 'nullable|array',
            'umpan_balik' => 'nullable|string',
            'is_kompeten' => 'nullable|boolean',
        ]);

        $frIa03Asesmen = FrIa03Asesmen::updateOrCreate(
            ['asesmen_id' => $asesmen->id],
            [
                'umpan_balik' => $request->umpan_balik,
                'is_kompeten' => $request->is_kompeten,
            ]
        );

        if ($request->has('tanggapan')) {
            foreach ($request->tanggapan as $pertanyaan_id => $tanggapan_text) {
                $pertanyaan = FrIa03Pertanyaan::find($pertanyaan_id);
                if ($pertanyaan) {
                    // Check if pencapaian is set for this question
                    $pencapaian = null;
                    if (isset($request->pencapaian) && isset($request->pencapaian[$pertanyaan_id])) {
                        $pencapaian = $request->pencapaian[$pertanyaan_id];
                    }

                    FrIa03Jawaban::updateOrCreate(
                        [
                            'fr_ia_03_asesmen_id' => $frIa03Asesmen->id,
                            'pertanyaan_id' => $pertanyaan_id,
                        ],
                        [
                            'pertanyaan_text' => $pertanyaan->pertanyaan,
                            'tanggapan' => $tanggapan_text,
                            'pencapaian' => $pencapaian,
                        ]
                    );
                }
            }
        }

        return redirect()->route('admin.apl02.show', $asesmen->id)
            ->with('success', 'Laporan FR.IA.03 berhasil disimpan.');
    }
}
