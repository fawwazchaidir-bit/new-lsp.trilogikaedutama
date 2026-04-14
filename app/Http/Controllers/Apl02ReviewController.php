<?php

namespace App\Http\Controllers;

use App\Models\Asesmen;
use Illuminate\Http\Request;

class Apl02ReviewController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $hasil = $request->query('hasil');
        $submission = $request->query('submission');

        $asesmens = Asesmen::query()
            ->with(['user.userData', 'schema'])
            ->withCount([
                'detailKuks as total_k' => function ($query) {
                    $query->where('status_kompeten', 'K');
                },
                'detailKuks as total_bk' => function ($query) {
                    $query->where('status_kompeten', 'BK');
                },
                'detailKuks as total_diisi',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })->orWhereHas('user.userData', function ($userDataQuery) use ($search) {
                        $userDataQuery->where('nama', 'like', '%' . $search . '%')
                            ->orWhere('nik', 'like', '%' . $search . '%');
                    });
                });
            })
            ->when(in_array($hasil, ['kompeten', 'belum_kompeten', 'pending'], true), function ($query) use ($hasil) {
                if ($hasil === 'pending') {
                    $query->whereNull('hasil_asesmen');
                    return;
                }

                $query->where('hasil_asesmen', $hasil);
            })
            ->when(in_array($submission, ['submitted', 'pending'], true), function ($query) use ($submission) {
                if ($submission === 'submitted') {
                    $query->whereNotNull('tgl_asesi_setuju');
                    return;
                }

                $query->whereNull('tgl_asesi_setuju');
            })
            ->latest('updated_at')
            ->paginate(20);

        $asesmens->appends($request->query());

        return view('asesmen.admin.index', compact('asesmens', 'search', 'hasil', 'submission'));
    }

    public function show(Asesmen $asesmen)
    {
        $asesmen->load([
            'user.userData',
            'asesor',
            'schema.unitKompetensis.elemenKompetensis.kriteriaUnjukKerjas',
            'detailKuks',
        ]);

        $statusByKukId = $asesmen->detailKuks
            ->pluck('status_kompeten', 'kriteria_unjuk_kerja_id')
            ->toArray();

        $totalKuk = 0;
        foreach ($asesmen->schema->unitKompetensis as $unit) {
            foreach ($unit->elemenKompetensis as $elemen) {
                $totalKuk += $elemen->kriteriaUnjukKerjas->count();
            }
        }

        $totalFilled = count($statusByKukId);
        $totalKompeten = collect($statusByKukId)->filter(function ($status) {
            return $status === 'K';
        })->count();
        $totalBelumKompeten = collect($statusByKukId)->filter(function ($status) {
            return $status === 'BK';
        })->count();

        $summary = [
            'total_kuk' => $totalKuk,
            'terisi' => $totalFilled,
            'kompeten' => $totalKompeten,
            'belum_kompeten' => $totalBelumKompeten,
            'belum_diisi' => max($totalKuk - $totalFilled, 0),
        ];

        return view('asesmen.admin.show', compact('asesmen', 'statusByKukId', 'summary'));
    }

    public function review(Request $request, Asesmen $asesmen)
    {
        $validated = $request->validate([
            'hasil_asesmen' => ['required', 'in:kompeten,belum_kompeten'],
            'catatan_asesor' => ['nullable', 'string', 'max:5000'],
        ]);

        if (is_null($asesmen->tgl_asesi_setuju)) {
            return redirect()
                ->route('admin.apl02.show', $asesmen)
                ->with('error', 'Asesi belum mengirim APL-02, review belum bisa diproses.');
        }

        $asesmen->update([
            'status' => 'selesai',
            'hasil_asesmen' => $validated['hasil_asesmen'],
            'catatan_asesor' => $validated['catatan_asesor'] ?? null,
            'asesor_id' => auth()->id(),
            'tgl_asesor_setuju' => now(),
            'rekomendasi_asesi' => $validated['hasil_asesmen'] === 'kompeten'
                ? 'dilanjutkan'
                : 'tidak_dilanjutkan',
        ]);

        // Jika hasil asesmen APL-02 adalah "kompeten", kirim data pendaftaran ke web utama (dev)
        if ($validated['hasil_asesmen'] === 'kompeten') {
            $dataSertifikasi = \App\Models\DataSertifikasi::where('user_id', $asesmen->user_id)->latest()->first();
            if ($dataSertifikasi) {
                // Mengirim payload peserta ke sistem utama agar otomatis masuk ke fitur Sertifikasi
                app(\App\Services\RedesignPesertaService::class)->sendPesertaToRedesign($dataSertifikasi);
            }
        }

        return redirect()
            ->route('admin.apl02.show', $asesmen)
            ->with('success', 'Review APL-02 berhasil disimpan.');
    }
}
