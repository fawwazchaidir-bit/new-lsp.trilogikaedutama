<?php

namespace App\Services;

use App\Models\ESertif;
use App\Models\Peserta;
use App\Models\Program;
use App\Models\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;
use Spipu\Html2Pdf\Html2Pdf;

class SertifikatService
{
    /**
     * Generate nomor sertifikat otomatis
     * Format: SERTIF-YYYY-XXXXX
     */
    public function generateNomorSertifikat()
    {
        $year = Carbon::now()->format('Y');
        $prefix = "SERTIF-{$year}-";

        // Ambil nomor terakhir di tahun ini
        $lastSertif = ESertif::where('no_sertifikat', 'LIKE', "{$prefix}%")
            ->orderBy('no_sertifikat', 'desc')
            ->first();

        if ($lastSertif) {
            $lastNumber = (int) substr($lastSertif->no_sertifikat, -5);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Generate UUID unik untuk validasi
     */
    public function generateUUID()
    {
        return (string) Str::uuid();
    }

    /**
     * Generate QR Code dan simpan sebagai file
     */
    public function generateQRCode($uuid)
    {
        $url = url("/sertifikat/validasi/{$uuid}");
        $filename = $uuid . '.png';
        $path = 'qrcodes/' . $filename;

        Storage::disk('public')->makeDirectory('qrcodes');

        // Prefer explicit PNG generation using the QR library (GD writer).
        // This avoids relying on ImageMagick/SVG rasterization and keeps behavior
        // consistent across environments that have GD available.
        $qrBuilder = QrCode::format('png')
            ->size(250)
            ->margin(1)
            ->errorCorrection('M');

        if (method_exists(QrCode::class, 'writer')) {
            try {
                $qrBuilder = $qrBuilder->writer('gd');
            } catch (\Throwable $e) {
                \Log::info('QrCode writer(gd) not available or failed: ' . $e->getMessage());
            }
        }

        $png = $qrBuilder->generate($url);

        Storage::disk('public')->put($path, $png);
        return $path;
    }

    /**
     * Buat sertifikat baru (Draft)
     */
    public function createSertifikat(array $data)
    {
        $peserta = Peserta::findOrFail($data['peserta_id']);
        $program = Program::findOrFail($data['program_id']);
        $schema = Schema::findOrFail($data['schema_id']);

        // Draft: No UUID, No QR, No Number yet (or maybe temporary number?)
        // Requirement: UUID is null.
        
        $sertifikat = ESertif::create([
            'peserta_id' => $peserta->id,
            'program_id' => $program->id,
            'schema_id' => $schema->id,
            'status' => 'draft',
            // 'tanggal_terbit' is null for draft
        ]);

        return $sertifikat;
    }

    /**
     * Publish sertifikat: Generate Number, UUID, QR Code
     */
    public function publishSertifikat($id)
    {
        $sertifikat = ESertif::findOrFail($id);
        
        if ($sertifikat->status !== 'draft') {
             return $sertifikat;
        }

        $nomorSertifikat = $this->generateNomorSertifikat();
        $uuid = $this->generateUUID();
        $qrCodePath = $this->generateQRCode($uuid);

        $sertifikat->update([
            'no_sertifikat' => $nomorSertifikat,
            'tanggal_terbit' => Carbon::now(),
            'uuid' => $uuid,
            'qr_code_path' => $qrCodePath,
            'status' => 'published',
        ]);

        return $sertifikat;
    }

    /**
     * Validasi sertifikat berdasarkan UUID
     */
    public function validateSertifikat($uuid)
    {
        return ESertif::where('uuid', $uuid)
            ->with(['peserta', 'program', 'schema'])
            ->first();
    }

    /**
     * Ambil data lengkap sertifikat untuk tampilan
     */
    public function getSertifikatData($id)
    {
        $sertifikat = ESertif::with(['peserta', 'program', 'schema.unitKompetensis'])->findOrFail($id);

        $program = $sertifikat->program;
        if ($sertifikat->schema && $sertifikat->schema->judul) {
            $program->title = $sertifikat->schema->judul;
        }

        $gelar_non_akademik = $sertifikat->schema->gelar_non_akademik ?? null;

        return [
            'sertifikat' => $sertifikat,
            'esertif' => $sertifikat,
            'peserta' => $sertifikat->peserta,
            'program' => $program,
            'schema' => $sertifikat->schema,
            'unit_kompetensis' => $sertifikat->schema->unitKompetensis,

            'lembaga' => 'TRILOGIKA EDUTAMA',
            'direktur_nama' => 'Susanto, S.Kom',
            'direktur_nip' => '123456789',
            'hasil' => $sertifikat->predikat ?? 'KOMPETEN',
            'hasil_en' => $sertifikat->predikat_en ?? 'COMPETENT',

            'gelar_non_akademik' => $gelar_non_akademik,
            'acuan_skkni' => 'SKKNI Nomor 299 Tahun 2014',

            // 'total_jpl' => $sertifikat->schema->unitKompetensis->count() * 8,
            'total_jpl' => $sertifikat->schema->unitKompetensis->sum('jpl'),
            'qr_code_url' => Storage::url($sertifikat->qr_code_path),
            'qr_code_base64' => $this->qrToBase64($sertifikat->qr_code_path),
            'validation_url' => url("/sertifikat/validasi/{$sertifikat->uuid}"),
        ];
    }

    /**
     * Convert storage public file to base64 data URI.
     */
    private function qrToBase64($storagePath)
    {
        if (empty($storagePath)) return '';

        if (!Storage::disk('public')->exists($storagePath)) {
            \Log::error("QR file not found on disk public: {$storagePath}");
            return '';
        }

        $data = Storage::disk('public')->get($storagePath);
        $ext = strtolower(pathinfo($storagePath, PATHINFO_EXTENSION));

        // Detect SVG content either by extension or by inspecting the file bytes
        $isSvg = in_array($ext, ['svg', 'svgz']);
        if (! $isSvg) {
            $trim = ltrim($data);
            if (stripos($trim, '<svg') === 0 || (stripos($trim, '<?xml') === 0 && stripos($trim, '<svg') !== false)) {
                $isSvg = true;
            }
        }

        if ($isSvg) {
            // Prefer Imagick rasterization if available
            if (extension_loaded('imagick') && class_exists('\\Imagick')) {
                try {
                    $imagick = new \Imagick();
                    $imagick->readImageBlob($data);
                    $imagick->setBackgroundColor(new \ImagickPixel('transparent'));
                    $imagick->setImageFormat('png24');
                    $pngBlob = $imagick->getImageBlob();
                    return 'data:image/png;base64,' . base64_encode($pngBlob);
                } catch (\Throwable $e) {
                    \Log::warning('Imagick failed converting SVG: ' . $e->getMessage());
                }
            }

            // If Imagick is not available, try regenerating the QR as PNG using the QR library (prefer GD writer)
            try {
                $uuid = pathinfo($storagePath, PATHINFO_FILENAME);
                $url = url("/sertifikat/validasi/{$uuid}");

                $qrBuilder = QrCode::format('png')
                    ->size(250)
                    ->margin(1)
                    ->errorCorrection('M');

                if (method_exists(QrCode::class, 'writer')) {
                    try {
                        $qrBuilder = $qrBuilder->writer('gd');
                    } catch (\Throwable $e) {
                        \Log::info('QrCode writer(gd) not available or failed during regen: ' . $e->getMessage());
                    }
                }

                $png = $qrBuilder->generate($url);

                // If GD is available, re-encode via GD to ensure a valid PNG raster
                if (extension_loaded('gd')) {
                    try {
                        $im = @imagecreatefromstring($png);
                        if ($im !== false) {
                            ob_start();
                            // preserve alpha
                            imagesavealpha($im, true);
                            imagepng($im);
                            $pngBlob = ob_get_clean();
                            imagedestroy($im);
                            return 'data:image/png;base64,' . base64_encode($pngBlob);
                        }
                    } catch (\Throwable $e) {
                        \Log::warning('GD re-encoding of regenerated QR failed: ' . $e->getMessage());
                    }
                }

                // Fallback: use raw generated PNG bytes
                return 'data:image/png;base64,' . base64_encode($png);
            } catch (\Throwable $e) {
                \Log::warning('Failed regenerating QR PNG from SVG storage: ' . $e->getMessage());
            }

            // Fallback: return raw SVG data URI
            return 'data:image/svg+xml;base64,' . base64_encode($data);
        }

        $mime = 'image/png';
        if ($ext === 'jpg' || $ext === 'jpeg') $mime = 'image/jpeg';

        return 'data:' . $mime . ';base64,' . base64_encode($data);
    }

    /**
     * Convert image file path to base64 (filesystem path)
     */
    private function imageToBase64($path)
    {
        if (!file_exists($path)) {
            \Log::error("Image not found: {$path}");
            return '';
        }

        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }

    /**
     * Generate PDF sertifikat
     */
    public function generatePDF($id)
    {

        $data = $this->getSertifikatData($id);
        $data['is_pdf'] = true;

        $html = view('certificates.sertif-pdf-spipu', $data)->render();

        // ambil nomor sertifikat
        $noSertifikat = $data['sertifikat']->no_sertifikat ?? 'unknown';

        // buat nama file dinamis
        $filename = 'sertifikat-' . $noSertifikat . '.pdf';

        $pdf = new Html2Pdf('P', 'A4', 'en');
        $pdf->setDefaultFont('helvetica');
        $pdf->writeHTML($html);

        // output sebagai string (S)
        $fileContent = $pdf->output($filename, 'S');

        return response($fileContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');

        // $data = $this->getSertifikatData($id);
        // $data['is_pdf'] = true;

        // $html = view('certificates.sertif-pdf-spipu', $data)->render();

        // $pdf = new Html2Pdf('P', 'A4', 'en');
        // $pdf->setDefaultFont('Arial');
        // $pdf->writeHTML($html);

        // return response($pdf->output('sertifikat.pdf', 'S'))
        //     ->header('Content-Type', 'application/pdf')
        //     ->header('Content-Disposition', 'attachment; filename="sertifikat.pdf"');
    }

    /**
     * Preview sertifikat di browser (HTML)
     */
    public function previewSertifikat($id)
    {
        $data = $this->getSertifikatData($id);
        $data['is_pdf'] = false;
        return view('certificates.sertif-preview', $data);
    }

    /**
     * Bulk create sertifikat untuk multiple peserta
     */
    public function bulkCreateSertifikat(array $pesertaIds, $programId, $schemaId)
    {
        $created = [];
        $errors = [];

        foreach ($pesertaIds as $pesertaId) {
            try {
                $sertifikat = $this->createSertifikat([
                    'peserta_id' => $pesertaId,
                    'program_id' => $programId,
                    'schema_id' => $schemaId,
                    'tanggal_terbit' => Carbon::now(),
                ]);

                $created[] = $sertifikat;
            } catch (\Exception $e) {
                $errors[] = ['peserta_id' => $pesertaId, 'error' => $e->getMessage()];
            }
        }

        return ['created' => $created, 'errors' => $errors, 'total' => count($created), 'failed' => count($errors)];
    }

    /**
     * Search sertifikat (untuk publik)
     */
    public function searchSertifikat(array $params)
    {
        $query = ESertif::with(['peserta', 'program', 'schema']);

        if (!empty($params['no_sertifikat'])) {
            $query->where('no_sertifikat', 'LIKE', "%{$params['no_sertifikat']}%");
        }

        if (!empty($params['nama_peserta'])) {
            $query->whereHas('peserta', function ($q) use ($params) {
                $q->where('nama', 'LIKE', "%{$params['nama_peserta']}%");
            });
        }

        if (!empty($params['nik'])) {
            $query->whereHas('peserta', function ($q) use ($params) {
                $q->where('nik', $params['nik']);
            });
        }

        if (!empty($params['program_id'])) {
            $query->where('program_id', $params['program_id']);
        }

        if (!empty($params['tanggal_dari'])) {
            $query->whereDate('tanggal_terbit', '>=', $params['tanggal_dari']);
        }

        if (!empty($params['tanggal_sampai'])) {
            $query->whereDate('tanggal_terbit', '<=', $params['tanggal_sampai']);
        }

        return $query->orderBy('tanggal_terbit', 'desc')->paginate(10);
    }

    // =========================================================================
    // SERTIFIKAT KOMPETENSI
    // =========================================================================

    /**
     * Generate Nomor Sertifikat Kompetensi
     * Format: No. XXX/TE-SKOM/002/I/2026
     * Mulai dari 084
     */
    public function generateNomorSertifikatKompetensi()
    {
        // Format: No. {number}/TE-SKOM/002/I/2026
        // Part dinamis yang kita tracking adalah {number} (XXX)
        // Bagian belakang sementara hardcoded sesuai requirement user atau bisa dibuat dinamis per bulan/tahun jika perlu.
        // Request: "No. 084/TE-SKOM/002/I/2026"

        $suffix = "/TE-SKOM/002/I/2026"; // Bisa disesuaikan logicnya nanti jika perlu bulan/tahun berjalan

        // Ambil sertifikat kompetensi terakhir
        // Kita perlu parse nomor dari string "No. XXX/TE-SKOM..."
        // Cara paling aman, urutkan berdasarkan ID desc, lalu parse.
        // Atau simpan sequence number di tabel terpisah?
        // Untuk simpelnya, kita ambil record terakhir dan regex nomor depannya.

        $lastSertif = \App\Models\SertifikatKompetensi::whereNotNull('no_sertifikat')
            ->orderBy('id', 'desc')
            ->first();

        // Default start defined by user
        $nextNumber = 84; 

        if ($lastSertif) {
            // Coba ambil angka di antara "No. " dan "/" pertama
            if (preg_match('/No\.\s*(\d+)\//', $lastSertif->no_sertifikat, $matches)) {
                $lastNumber = (int) $matches[1];
                $nextNumber = $lastNumber + 1;
            }
        }

        $paddedNumber = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        
        return "No. {$paddedNumber}{$suffix}";
    }

    public function createSertifikatKompetensi(array $data)
    {
        $peserta = Peserta::findOrFail($data['peserta_id']);
        $program = Program::findOrFail($data['program_id']);
        $schema = Schema::findOrFail($data['schema_id']);

        $sertifikat = \App\Models\SertifikatKompetensi::create([
            'peserta_id' => $peserta->id,
            'program_id' => $program->id,
            'schema_id' => $schema->id,
            'status' => 'draft',
            'predikat' => $data['predikat'] ?? null,
            'predikat_en' => $data['predikat_en'] ?? null,
        ]);

        return $sertifikat;
    }

    public function publishSertifikatKompetensi($id)
    {
        $sertifikat = \App\Models\SertifikatKompetensi::findOrFail($id);
        
        if ($sertifikat->status !== 'draft') {
             return $sertifikat;
        }

        $nomorSertifikat = $this->generateNomorSertifikatKompetensi();
        $uuid = $this->generateUUID();
        $qrCodePath = $this->generateQRCode($uuid); // Reuse QR generator (validasi URL might need adjustment if logic differs)

        // Note on QR: URL validasi saat ini /sertifikat/validasi/{uuid}
        // Kita harus pastikan Controller validasi bisa cek ke tabel sertifikat_kompetensi juga.

        $sertifikat->update([
            'no_sertifikat' => $nomorSertifikat,
            'tanggal_terbit' => Carbon::now(),
            'uuid' => $uuid,
            'qr_code_path' => $qrCodePath,
            'status' => 'published',
        ]);

        return $sertifikat;
    }

    public function getSertifikatKompetensiData($id)
    {
        $sertifikat = \App\Models\SertifikatKompetensi::with(['peserta', 'program', 'schema.unitKompetensis'])->findOrFail($id);

        $program = $sertifikat->program;
        if ($sertifikat->schema && $sertifikat->schema->judul) {
            $program->title = $sertifikat->schema->judul;
        }

        $gelar_non_akademik = $sertifikat->schema->gelar_non_akademik ?? null;

        return [
            'sertifikat' => $sertifikat,
            'esertif' => $sertifikat, // Alias for View compatibility if reusing template
            'peserta' => $sertifikat->peserta,
            'program' => $program,
            'schema' => $sertifikat->schema,
            'unit_kompetensis' => $sertifikat->schema->unitKompetensis,

            'lembaga' => 'TRILOGIKA EDUTAMA',
            'direktur_nama' => 'Susanto, S.Kom',
            'direktur_nip' => '123456789',
            'hasil' => $sertifikat->predikat ?? 'KOMPETEN',
            'hasil_en' => $sertifikat->predikat_en ?? 'COMPETENT',

            'gelar_non_akademik' => $gelar_non_akademik,
            'acuan_skkni' => 'SKKNI Nomor 299 Tahun 2014',

            'total_jpl' => $sertifikat->schema->unitKompetensis->sum('jpl'),
            'qr_code_url' => Storage::url($sertifikat->qr_code_path),
            'qr_code_base64' => $this->qrToBase64($sertifikat->qr_code_path),
            'validation_url' => url("/sertifikat/validasi/{$sertifikat->uuid}"),
        ];
    }

    public function validateSertifikatKompetensi($uuid)
    {
         return \App\Models\SertifikatKompetensi::where('uuid', $uuid)
            ->with(['peserta', 'program', 'schema'])
            ->first();
    }

    // Overload or update generic validate to check both tables?
    public function validateAnySertifikat($uuid)
    {
        $esertif = $this->validateSertifikat($uuid);
        if ($esertif) return $esertif;

        return $this->validateSertifikatKompetensi($uuid);
    }

    /**
     * Helper to get data based on model instance
     */
    public function getSertifikatDataByModel($sertifikat)
    {
        if ($sertifikat instanceof \App\Models\SertifikatKompetensi) {
            return $this->getSertifikatKompetensiData($sertifikat->id);
        }
        // Default to ESertif
        return $this->getSertifikatData($sertifikat->id);
    }
}
