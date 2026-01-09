<?php

namespace App\Http\Controllers;

use App\Models\SertifikatKompetensi;
use App\Models\Peserta;
use App\Models\Program;
use App\Models\Schema;
use App\Services\SertifikatService;
use Illuminate\Http\Request;
use Spipu\Html2Pdf\Html2Pdf;

class SertifikatKompetensiController extends Controller
{
    protected $sertifikatService;

    public function __construct(SertifikatService $sertifikatService)
    {
        $this->sertifikatService = $sertifikatService;
    }

    public function index()
    {
        $sertifikats = SertifikatKompetensi::with(['peserta', 'program', 'schema'])
            ->orderBy('tanggal_terbit', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('sertifikat-kompetensi.index', compact('sertifikats'));
    }

    public function create()
    {
        $pesertas = Peserta::orderBy('nama')->get();
        $programs = Program::orderBy('title')->get();
        $schemas = Schema::orderBy('judul')->get();

        return view('sertifikat-kompetensi.create', compact('pesertas', 'programs', 'schemas'));
    }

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
            $sertifikat = $this->sertifikatService->createSertifikatKompetensi($validated);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pengajuan sertifikat kompetensi berhasil (Status: Draft)',
                    'data' => $sertifikat
                ]);
            }

            return redirect()
                ->route('sertifikat-kompetensi.index')
                ->with('success', 'Pengajuan sertifikat kompetensi berhasil (Status: Draft)');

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

    public function show($id)
    {
        $data = $this->sertifikatService->getSertifikatKompetensiData($id);
        return view('sertifikat-kompetensi.show', $data);
    }

    public function publish($id)
    {
        try {
            $this->sertifikatService->publishSertifikatKompetensi($id);
            return back()->with('success', 'Sertifikat berhasil di-ACC (Published).');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mempublish sertifikat: ' . $e->getMessage());
        }
    }

    public function destroy(SertifikatKompetensi $sertifikatKompetensi)
    {
        try {
            if ($sertifikatKompetensi->qr_code_path) {
                \Storage::disk('public')->delete($sertifikatKompetensi->qr_code_path);
            }

            $sertifikatKompetensi->delete();

            return redirect()
                ->route('sertifikat-kompetensi.index')
                ->with('success', 'Sertifikat berhasil dihapus!');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus sertifikat: ' . $e->getMessage());
        }
    }

    // Reuse existing template views, just passing different data
    public function preview($id)
    {
        $data = $this->sertifikatService->getSertifikatKompetensiData($id);
        $data['is_pdf'] = false;
        // Reusing the same template for now as requested
        return view('certificates.sertif-kompetensi-preview', $data);
        // return view('certificates.coba', $data);
    }

    public function download($id)
    {
        // Reusing the same PDF generation logic via service manually or separate?
        // Service generates PDF using 'certificates.sertif-pdf-spipu' which expects $data.
        // We can replicate the logic here or add a method to service.
        // Let's replicate logic for now to keep it simple or use a new service method if strictly needed.
        // Actually, let's just use the view directly here.

        $data = $this->sertifikatService->getSertifikatKompetensiData($id);
        $data['is_pdf'] = true;

        $html = view('certificates.sertif-kompetensi-pdf', $data)->render();

        $noSertifikat = $data['sertifikat']->no_sertifikat ?? 'unknown';
        // Clean filename
        $safeNo = str_replace(['/', '\\'], '-', $noSertifikat);
        $filename = 'sertifikat-kompetensi-' . $safeNo . '.pdf';

        $pdf = new Html2Pdf('P', 'A4', 'en');
        $pdf->setDefaultFont('helvetica');
        $pdf->writeHTML($html);

        $fileContent = $pdf->output($filename, 'S');

        return response($fileContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }
}
