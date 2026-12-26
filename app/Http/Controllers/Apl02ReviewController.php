<?php

namespace App\Http\Controllers;

use App\Models\Asesmen;
use App\Models\DataSertifikasi;
use App\Support\Signatures;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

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
                // "Sudah Submit" mencakup persetujuan di kertas (lihat Asesmen::sudahDisetujuiAsesi).
                $submission === 'submitted' ? $query->disetujuiAsesi() : $query->belumDisetujuiAsesi();
            })
            ->latest('updated_at')
            ->paginate(20);

        $asesmens->appends($request->query());

        // Pendaftaran diterima yang belum punya APL-02, supaya staf bisa mengisikannya.
        $belumPunyaApl02 = DataSertifikasi::with(['user.userData', 'schema'])
            ->where('status', 'diterima')
            ->whereHas('user')
            ->whereHas('schema')
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('asesmens')
                ->whereColumn('asesmens.user_id', 'data_sertifikasis.user_id')
                ->whereColumn('asesmens.schema_id', 'data_sertifikasis.schema_id'))
            ->latest('id')
            ->get();

        return view('asesmen.admin.index', compact('asesmens', 'search', 'hasil', 'submission', 'belumPunyaApl02'));
    }

    /** Buka formulir APL-02 milik peserta untuk diisikan staf. */
    public function isi(DataSertifikasi $dataSertifikasi)
    {
        if ($dataSertifikasi->status !== 'diterima') {
            return redirect()->route('admin.apl02.index')
                ->with('error', 'APL-02 hanya untuk pendaftaran yang sudah diterima.');
        }

        $asesmen = Asesmen::untukPendaftaran($dataSertifikasi->user_id, $dataSertifikasi->schema_id);

        return redirect()->route('asesmen.apl02', ['asesmen_id' => $asesmen->id]);
    }

    public function show(Asesmen $asesmen)
    {
        $asesmen->load([
            'user.userData',
            'asesor',
            'pencatatKertas.userData',
            'schema.unitKompetensis.elemenKompetensis.kriteriaUnjukKerjas',
            'detailKuks',
        ]);

        $statusByKukId = $asesmen->detailKuks
            ->pluck('status_kompeten', 'kriteria_unjuk_kerja_id')
            ->toArray();

        $buktiByKukId = $asesmen->detailKuks
            ->pluck('bukti_pendukung', 'kriteria_unjuk_kerja_id')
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

        // Sidik dikirim kembali oleh formulir review: tanpanya halaman usang tidak bisa dikenali.
        $sidikReview = $asesmen->sidikReview();
        $masihDiterima = $asesmen->pendaftaranMasihDiterima();
        // Staf yang juga peserta skema ini tidak menilai asesmennya sendiri; halaman dan PDF tetap bisa dibuka.
        $asesmenSendiri = $asesmen->milik(auth()->user());

        return view('asesmen.admin.show', compact('asesmen', 'statusByKukId', 'buktiByKukId', 'summary', 'sidikReview', 'masihDiterima', 'asesmenSendiri'));
    }

    public function review(Request $request, Asesmen $asesmen)
    {
        $validator = Validator::make($request->all(), [
            'hasil_asesmen' => ['required', 'in:kompeten,belum_kompeten'],
            'catatan_asesor' => ['nullable', 'string', 'max:5000'],
            'sidik' => ['required', 'string', 'size:64'],
        ], [
            // Formulir review yang dibuka sebelum rilis tidak membawa sidik; pesannya harus bisa ditindaklanjuti.
            'sidik.*' => 'Halaman review sudah usang. Muat ulang halaman, periksa kembali, lalu simpan review lagi.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                throw new ValidationException($validator);
            }

            // Hanya catatan yang kembali ke formulir; hasil harus dipilih ulang sesudah penolakan (K3).
            return redirect()
                ->route('admin.apl02.show', $asesmen)
                ->withErrors($validator)
                ->withInput($request->only('catatan_asesor'));
        }

        $validated = $validator->validated();

        // Baris dikunci supaya dua asesor tidak saling menimpa, dan semua syarat diperiksa ulang di dalam kunci.
        $penolakan = DB::transaction(function () use ($asesmen, $validated) {
            $terkunci = Asesmen::whereKey($asesmen->id)->lockForUpdate()->firstOrFail()->load('detailKuks');

            // Pertama dan tanpa syarat lain: tidak ada yang menilai asesmennya sendiri (K4).
            if ($terkunci->milik(auth()->user())) {
                return 'Anda tidak dapat me-review APL-02 milik Anda sendiri.';
            }

            if (! $terkunci->pendaftaranMasihDiterima()) {
                return 'Pendaftaran peserta ini tidak lagi berstatus diterima. Review tidak dapat disimpan.';
            }

            if (! $terkunci->sudahDisetujuiAsesi()) {
                return 'Asesi belum mengirim APL-02, review belum bisa diproses.';
            }

            if (! hash_equals($validated['sidik'], $terkunci->sidikReview())) {
                return 'Isian, persetujuan, atau review APL-02 ini sudah berubah sejak halaman dibuka. Muat ulang halaman, periksa kembali, lalu simpan review lagi.';
            }

            $terkunci->update([
                'status' => 'selesai',
                'hasil_asesmen' => $validated['hasil_asesmen'],
                'catatan_asesor' => $validated['catatan_asesor'] ?? null,
                'asesor_id' => auth()->id(),
                'tgl_asesor_setuju' => now(),
                'rekomendasi_asesi' => $validated['hasil_asesmen'] === 'kompeten'
                    ? 'dilanjutkan'
                    : 'tidak_dilanjutkan',
            ]);

            return null;
        });

        if ($penolakan !== null) {
            // Catatan dikembalikan supaya yang panjang tidak hilang; hasil tidak, supaya dipilih ulang (K3).
            return redirect()
                ->route('admin.apl02.show', $asesmen)
                ->withInput($request->only('catatan_asesor'))
                ->with('error', $penolakan);
        }

        return redirect()
            ->route('admin.apl02.show', $asesmen)
            ->with('success', 'Review APL-02 berhasil disimpan.');
    }

    public function pdf(Request $request, Asesmen $asesmen)
    {
        // Nama dan tanda tangan asesor tampil kecuali diminta tidak: ?blok_admin=0
        $tampilkanAdmin = $request->boolean('blok_admin', true);

        $asesmen->load([
            'user.userData',
            'asesor.userData',
            'schema.unitKompetensis.elemenKompetensis.kriteriaUnjukKerjas',
            'detailKuks',
        ]);

        $signatureData = Signatures::dataUri($asesmen->user?->userData?->signature_path);
        $asesorSignatureData = $tampilkanAdmin ? Signatures::dataUri($asesmen->asesor?->userData?->signature_path) : null;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('asesmen.admin.pdf', compact('asesmen', 'signatureData', 'asesorSignatureData', 'tampilkanAdmin'));
        $namaFile = 'APL-02 ' . ($asesmen->user->nama ?? $asesmen->user->name ?? 'User') . '.pdf';

        // dompdf 3 menolak "/" dan "\" (juga karakter kontrol) pada nama file.
        return $pdf->stream(preg_replace('#[/\\\\\x00-\x1F\x7F]+#', '-', $namaFile));
    }
}
