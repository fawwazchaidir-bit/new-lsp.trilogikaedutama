<?php

namespace App\Services;

use App\Models\ESertif;
use App\Models\Peserta;
use App\Models\Program;
use App\Models\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
// use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
// use Barryvdh\Snappy\Facades\SnappyPdf as SnappyPDF;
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
            // Extract nomor urut dari format SERTIF-YYYY-XXXXX
            $lastNumber = (int) substr($lastSertif->no_sertifikat, -5);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        // Format dengan leading zeros (5 digit)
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
     *
     * @param string $uuid
     * @return string Path file QR code
     */
    public function generateQRCode($uuid)
    {
        // dd('SERVICE QR DIPANGGIL');
        // coba start
        $url = url("/sertifikat/validasi/{$uuid}");
        $filename = $uuid . '.png';
        $path = 'qrcodes/' . $filename;

        // ensure directory exists on the public disk
        Storage::disk('public')->makeDirectory('qrcodes');

        // Generate PNG binary using simplesoftwareio/simple-qrcode (no Imagick needed)
        $png = QrCode::format('png')
            ->size(250)
            ->margin(1)
            ->errorCorrection('M')
            ->generate($url);

        // Save to storage/app/public/qrcodes/{filename}
        Storage::disk('public')->put($path, $png);

        // return relative storage path for DB
        return $path;
        // coba end


        // generate tanpa imagick start
        // $validationUrl = url("/sertifikat/validasi/{$uuid}");

        // $filename = "{$uuid}.png";
        // $path = "qrcodes/{$filename}";

        // // pastikan folder ada
        // Storage::disk('public')->makeDirectory('qrcodes');

        // // Generate QR => PNG + GD (tanpa Imagick)
        // $qrCode = QrCode::format('png')
        //     ->size(250)
        //     ->margin(1)
        //     ->errorCorrection('M')
        //     ->generate($validationUrl);

        // Storage::disk('public')->put($path, $qrCode);

        // return $path;
        //end========================================================= 

        //start
        // URL validasi publik
        // $validationUrl = url("/sertifikat/validasi/{$uuid}");

        // // Generate QR code sebagai SVG (tidak perlu imagick/gd)
        // $qrCode = QrCode::format('png')
        // // $qrCode = QrCode::format('svg')
        //     ->size(300)
        //     ->margin(1)
        //     ->generate($validationUrl);

        // // Simpan ke storage/app/public/qrcodes
        // $filename = "{$uuid}.png";
        // // $filename = "{$uuid}.svg";
        // $path = "qrcodes/{$filename}";

        // Storage::disk('public')->put($path, $qrCode);

        // return $path;
        //end
    }

    /**
     * Buat sertifikat baru
     *
     * @param array $data
     * @return ESertif
     */
    public function createSertifikat(array $data)
    {
        // Validasi peserta, program, schema exist
        $peserta = Peserta::findOrFail($data['peserta_id']);
        $program = Program::findOrFail($data['program_id']);
        $schema = Schema::findOrFail($data['schema_id']);

        // Generate data otomatis
        $nomorSertifikat = $this->generateNomorSertifikat();
        $uuid = $this->generateUUID();

        // Generate QR Code
        $qrCodePath = $this->generateQRCode($uuid);

        // Buat sertifikat
        $sertifikat = ESertif::create([
            'peserta_id' => $peserta->id,
            'program_id' => $program->id,
            'schema_id' => $schema->id,
            'no_sertifikat' => $nomorSertifikat,
            'tanggal_terbit' => $data['tanggal_terbit'] ?? Carbon::now(),
            'uuid' => $uuid,
            'qr_code_path' => $qrCodePath,
        ]);

        return $sertifikat;
    }

    /**
     * Validasi sertifikat berdasarkan UUID
     *
     * @param string $uuid
     * @return ESertif|null
     */
    public function validateSertifikat($uuid)
    {
        return ESertif::where('uuid', $uuid)
            ->with(['peserta', 'program', 'schema'])
            ->first();
    }

    /**
     * Ambil data lengkap sertifikat untuk tampilan
     *
     * @param int $id
     * @return array
     */
    public function getSertifikatData($id)
    {
        $sertifikat = ESertif::with([
            'peserta',
            'program',
            'schema.unitKompetensis'
        ])->findOrFail($id);

        // Ambil judul program dari schema->judul
        $program = $sertifikat->program;
        if ($sertifikat->schema && $sertifikat->schema->judul) {
            $program->title = $sertifikat->schema->judul;
        }

        // Ambil gelar_non_akademik dari schema
        $gelar_non_akademik = $sertifikat->schema->gelar_non_akademik ?? null;

        $data = [
            'sertifikat' => $sertifikat,
            'esertif' => $sertifikat, // Alias untuk template compatibility
            'peserta' => $sertifikat->peserta,
            'program' => $program,
            'schema' => $sertifikat->schema,
            'unit_kompetensis' => $sertifikat->schema->unitKompetensis,

            // Data hardcoded
            'lembaga' => 'TRILOGIKA EDUTAMA',
            'direktur_nama' => 'Susanto, S.Kom',
            'direktur_nip' => '123456789',
            'hasil' => 'KOMPETEN',

            'gelar_non_akademik' => $gelar_non_akademik,

            'acuan_skkni' => 'SKKNI Nomor 299 Tahun 2014',

            // Data calculated
            'total_jpl' => $sertifikat->schema->unitKompetensis->count() * 8, // Asumsi 8 JPL per unit
            'qr_code_url' => Storage::url($sertifikat->qr_code_path),
            'validation_url' => url("/sertifikat/validasi/{$sertifikat->uuid}"),
        ];

        return $data;
    }

    /**
     * Convert image to base64
     */
    private function imageToBase64($path)
    {
        if (!file_exists($path)) {
            \Log::error("Image not found: {$path}");
            return '';
        }

        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

        \Log::info("Image converted to base64: {$path}, length: " . strlen($base64));

        return $base64;
    }

    /**
     * Generate PDF sertifikat
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function generatePDF($id)
    {
    //    spipu start
        $data = $this->getSertifikatData($id);
        $data['is_pdf'] = true;

        $html = view('certificates.sertif-pdf-spipu', $data)->render();

        // Buat PDF
        $pdf = new Html2Pdf('P', 'A4', 'en');
        $pdf->setDefaultFont('Arial'); // Default font agar stabil
        
        $pdf->writeHTML($html);

        return response($pdf->output('sertifikat.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="sertifikat.pdf"');

    // spipu end
        
        // wkhtmltopdf start
        // $data = $this->getSertifikatData($id);
        // $data['is_pdf'] = true;

        // $pdf = SnappyPDF::loadView('certificates.sertif-pdf', $data)
        //     ->setPaper('a4')
        //     ->setOption('enable-local-file-access', true)
        //     ->setOption('javascript-delay', 300)
        //     ->setOption('no-stop-slow-scripts', true)
        //     ->setOption('disable-smart-shrinking', true)
        
        //     ->setOption('dpi', 300)
          
        //     ->setOption('margin-top', 0)
        //     ->setOption('margin-bottom', 0)
        //     ->setOption('margin-left', 0)
        //     ->setOption('margin-right', 0);

        // return $pdf->download("Sertifikat_{$data['sertifikat']->no_sertifikat}.pdf");
        // wkhtmltopdf end

        // $data = $this->getSertifikatData($id);
        // $data['isPdf'] = true;

        // // Render HTML Blade
        // $html = view('certificates.sertif-dummy', $data)->render();

        // // Temp PDF
        // $fileName = "Sertifikat_{$data['sertifikat']->no_sertifikat}.pdf";
        // $filePath = storage_path("app/certificates/{$fileName}");


    }

    /**
     * Preview sertifikat di browser (HTML)
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function previewSertifikat($id)
    {
        $data = $this->getSertifikatData($id);
        $data['is_pdf'] = false; // Flag untuk preview mode (browser)

        // return view('certificates.sertif-template', $data);
        return view('certificates.sertif-dummy', $data);
    }

    /**
     * Bulk create sertifikat untuk multiple peserta
     *
     * @param array $pesertaIds
     * @param int $programId
     * @param int $schemaId
     * @return array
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
                $errors[] = [
                    'peserta_id' => $pesertaId,
                    'error' => $e->getMessage()
                ];
            }
        }

        return [
            'created' => $created,
            'errors' => $errors,
            'total' => count($created),
            'failed' => count($errors),
        ];
    }

    /**
     * Search sertifikat (untuk publik)
     *
     * @param array $params
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function searchSertifikat(array $params)
    {
        $query = ESertif::with(['peserta', 'program', 'schema']);

        // Search by nomor sertifikat
        if (!empty($params['no_sertifikat'])) {
            $query->where('no_sertifikat', 'LIKE', "%{$params['no_sertifikat']}%");
        }

        // Search by nama peserta
        if (!empty($params['nama_peserta'])) {
            $query->whereHas('peserta', function ($q) use ($params) {
                $q->where('nama', 'LIKE', "%{$params['nama_peserta']}%");
            });
        }

        // Search by NIK
        if (!empty($params['nik'])) {
            $query->whereHas('peserta', function ($q) use ($params) {
                $q->where('nik', $params['nik']);
            });
        }

        // Filter by program
        if (!empty($params['program_id'])) {
            $query->where('program_id', $params['program_id']);
        }

        // Filter by tanggal terbit
        if (!empty($params['tanggal_dari'])) {
            $query->whereDate('tanggal_terbit', '>=', $params['tanggal_dari']);
        }

        if (!empty($params['tanggal_sampai'])) {
            $query->whereDate('tanggal_terbit', '<=', $params['tanggal_sampai']);
        }

        return $query->orderBy('tanggal_terbit', 'desc')->paginate(10);
    }
}
