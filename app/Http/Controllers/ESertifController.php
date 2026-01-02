<?php

namespace App\Http\Controllers;

use App\Models\ESertif;
use App\Models\Peserta;
use App\Models\Program;
use App\Models\Schema;
use App\Services\SertifikatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ESertifController extends Controller
{
    protected $sertifikatService;

    public function __construct(SertifikatService $sertifikatService)
    {
        $this->sertifikatService = $sertifikatService;
    }

    /**
     * Display a listing of the resource.
     * Also displays status labels.
     */
    public function index()
    {
        $sertifikats = ESertif::with(['peserta', 'program', 'schema'])
            ->orderBy('tanggal_terbit', 'desc')
            ->paginate(10);

        return view('esertif.index', compact('sertifikats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pesertas = Peserta::orderBy('nama')->get();
        $programs = Program::orderBy('title')->get();
        // schemas table uses 'judul' column
        $schemas = Schema::orderBy('judul')->get();

        return view('esertif.create', compact('pesertas', 'programs', 'schemas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'peserta_id' => 'required|exists:pesertas,id',
            'program_id' => 'required|exists:programs,id',
            'schema_id' => 'required|exists:schemas,id',
            'predikat' => 'required|string',
            'predikat_en' => 'required|string',
        ]);

        try {
            // Create draft certificate using service
            $sertifikat = $this->sertifikatService->createSertifikat([
                'peserta_id' => $validated['peserta_id'],
                'program_id' => $validated['program_id'],
                'schema_id' => $validated['schema_id'],
                // Status will be 'draft' by default in service
            ]);

            // If request expects JSON (e.g. from AJAX in Peserta Index)
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pengajuan sertifikat berhasil (Status: Draft)',
                    'data' => $sertifikat
                ]);
            }

            return redirect()
                ->route('esertif.index') // Redirect to list
                ->with('success', 'Pengajuan sertifikat berhasil (Status: Draft)');

        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengajukan sertifikat: ' . $e->getMessage()
                ], 500);
            }
            return back()
                ->withInput()
                ->with('error', 'Gagal membuat sertifikat: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data = $this->sertifikatService->getSertifikatData($id);

        return view('esertif.show', $data);
    }

    /**
     * Edit certificate (disabled/simplified for now)
     */
    public function edit(ESertif $esertif)
    {
        $pesertas = Peserta::orderBy('nama')->get();
        $programs = Program::orderBy('title')->get();
        $schemas = Schema::orderBy('judul')->get();

        return view('esertif.edit', compact('esertif', 'pesertas', 'programs', 'schemas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ESertif $esertif)
    {
        $validated = $request->validate([
            'peserta_id' => 'required|exists:pesertas,id',
            'program_id' => 'required|exists:programs,id',
            'schema_id' => 'required|exists:schemas,id',
            'predikat' => 'required|string',
            'predikat_en' => 'required|string',
            // 'tanggal_terbit' => 'required|date', // Not strictly required if still draft
        ]);

        try {
            $esertif->update($validated);

            return redirect()
                ->route('esertif.show', $esertif->id)
                ->with('success', 'Sertifikat berhasil diupdate!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal mengupdate sertifikat: ' . $e->getMessage());
        }
    }

    /**
     * Publish sertifikat (ACC)
     */
    public function publish($id)
    {
        try {
            $this->sertifikatService->publishSertifikat($id);

            return back()->with('success', 'Sertifikat berhasil di-ACC (Published).');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mempublish sertifikat: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ESertif $esertif)
    {
        try {
            // Hapus file QR code jika ada
            if ($esertif->qr_code_path) {
                \Storage::disk('public')->delete($esertif->qr_code_path);
            }

            $esertif->delete();

            return redirect()
                ->route('esertif.index')
                ->with('success', 'Sertifikat berhasil dihapus!');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus sertifikat: ' . $e->getMessage());
        }
    }

    /**
     * Preview sertifikat (HTML)
     */
    public function preview($id)
    {
        return $this->sertifikatService->previewSertifikat($id);
    }

    /**
     * Download PDF sertifikat
     */
    public function download($id)
    {
        return $this->sertifikatService->generatePDF($id);
    }

    /**
     * Show bulk create form
     */
    public function bulkCreate()
    {
        $pesertas = Peserta::orderBy('nama')->get();
        // program uses 'title', schema uses 'judul'
        $programs = Program::orderBy('title')->get();
        $schemas = Schema::orderBy('judul')->get();

        return view('esertif.bulk-create', compact('pesertas', 'programs', 'schemas'));
    }

    /**
     * Process bulk create
     */
    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'peserta_ids' => 'required|array',
            'peserta_ids.*' => 'exists:pesertas,id',
            'program_id' => 'required|exists:programs,id',
            'schema_id' => 'required|exists:schemas,id',
        ]);

        $result = $this->sertifikatService->bulkCreateSertifikat(
            $validated['peserta_ids'],
            $validated['program_id'],
            $validated['schema_id']
        );

        $message = "Berhasil membuat {$result['total']} sertifikat.";
        if ($result['failed'] > 0) {
            $message .= " {$result['failed']} gagal.";
        }

        return redirect()
            ->route('esertif.index')
            ->with('success', $message);
    }
}
