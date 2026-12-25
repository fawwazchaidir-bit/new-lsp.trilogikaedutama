<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormAppRequest;
use App\Models\BuktiPersyaratan;
use App\Models\DataPekerjaan;
use App\Models\DataSertifikasi;
use App\Models\Province;
use App\Models\Schema;
use App\Models\User;
use App\Models\UserData;
use App\Services\WebUtamaPesertaService;
use App\Support\Signatures;
use App\Support\TanggalIndonesia;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DataSertifikasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // leftJoin user_data: pendaftar yang belum mengisi data diri tetap terlihat.
        $datas = User::select(
            'users.id as user_id',
            'users.*',
            'schemas.judul as judul_schema',
            'schemas.nomor as nomor_schema',
            'data_sertifikasis.tujuan as tujuan',
            'data_sertifikasis.status as status',
            'user_data.nama as nama',
            'data_sertifikasis.id as data_id',
            'data_sertifikasis.kirim_status',
            'data_sertifikasis.kirim_kode_http',
            'data_sertifikasis.kirim_pesan',
            'data_sertifikasis.kirim_at',
        )
            ->join('data_sertifikasis', 'users.id', '=', 'data_sertifikasis.user_id')
            ->join('schemas', 'data_sertifikasis.schema_id', '=', 'schemas.id')
            ->leftJoin('user_data', 'users.id', '=', 'user_data.user_id')
            ->orderBy('data_sertifikasis.created_at', 'desc')
            ->get();

        // PDF APL-01 mencetak tanda tangan admin penyetuju; ingatkan admin yang belum menyimpannya.
        $belumAdaTandaTangan = Signatures::disk(auth()->user()->userData?->signature_path) === null;

        return view('dataSertifikasi.index', compact('datas', 'belumAdaTandaTangan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(DataSertifikasi $dataSertifikasi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DataSertifikasi $dataSertifikasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DataSertifikasi $dataSertifikasi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DataSertifikasi $dataSertifikasi)
    {
        //
    }

    public function updateStatus(Request $request, WebUtamaPesertaService $webUtama)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'status' => ['required', Rule::in(DataSertifikasi::STATUSES)],
        ]);

        $data = DataSertifikasi::findOrFail($validated['id']);
        $oldStatus = $data->status;
        $persetujuan = match (true) {
            $validated['status'] !== 'diterima' => DataSertifikasi::TANPA_PERSETUJUAN,
            $oldStatus !== 'diterima' => ['diterima_oleh' => auth()->id(), 'diterima_at' => now()],
            default => [], // disimpan "diterima" lagi: penyetuju pertama dipertahankan
        };
        $data->update(['status' => $validated['status']] + $persetujuan);

        // Kirim ke web utama saat status berubah menjadi "diterima", hanya bila integrasinya dinyalakan.
        $terkirim = null;
        if (config('services.web_utama.enabled') && $data->status === 'diterima' && $oldStatus !== 'diterima') {
            $terkirim = $webUtama->kirim($data);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'terkirim' => $terkirim]);
        }

        return redirect()->route('data-sertifikasi.index')->with('success', 'Status pendaftaran diperbarui');
    }

    public function kirimUlang(DataSertifikasi $dataSertifikasi, WebUtamaPesertaService $webUtama)
    {
        abort_unless(config('services.web_utama.enabled'), 404);

        $kembali = redirect()->route('data-sertifikasi.index');

        if ($dataSertifikasi->status !== 'diterima') {
            return $kembali->with('error', 'Hanya pendaftaran yang diterima yang dikirim ke web utama.');
        }

        return $webUtama->kirim($dataSertifikasi)
            ? $kembali->with('success', 'Data peserta terkirim ke web utama.')
            : $kembali->with('error', 'Belum terkirim: '.$dataSertifikasi->kirim_pesan);
    }

    public function downloadPdf(Request $request, $id)
    {
        // Blok Admin (nama, tanda tangan, tanggal) tampil kecuali diminta tidak: ?blok_admin=0
        $tampilkanAdmin = $request->boolean('blok_admin', true);

        $dataSertif = DataSertifikasi::findOrFail($id);
        $schema = Schema::with('unitKompetensis')->findOrFail($dataSertif->schema_id);
        $dataKerja = DataPekerjaan::where('user_id', $dataSertif->user_id)->first();

        // Alias di bawah menimpa kode wilayah dengan namanya. Jangan refresh() model ini: aliasnya hilang.
        // leftJoin: kode wilayah yang tidak dikenal mengosongkan namanya, bukan menggagalkan PDF.
        $user = UserData::select(
            'user_data.*',
            'provinces.name as provinsi',
            'regencies.name as kabupaten',
            'districts.name as kecamatan',
            'villages.name as kalurahan',
            'users.email as email',
        )
            ->leftJoin('provinces', 'user_data.provinsi', '=', 'provinces.id')
            ->leftJoin('regencies', 'user_data.kabupaten', '=', 'regencies.id')
            ->leftJoin('districts', 'user_data.kecamatan', '=', 'districts.id')
            ->leftJoin('villages', 'user_data.kalurahan', '=', 'villages.id')
            ->join('users', 'user_data.user_id', '=', 'users.id')
            ->where('user_id', $dataSertif->user_id)
            ->first();

        if (!$user) {
            abort(404, 'Peserta belum mengisi data diri (APL-01).');
        }

        // Embed signature as base64 so DomPDF tidak perlu fetch remote URL
        $signatureData = Signatures::dataUri($user->signature_path);

        $documents = BuktiPersyaratan::where('user_id', $dataSertif->user_id)->orderByDesc('id')->get();

        $buktiDocs = [];
        foreach (BuktiPersyaratan::JENIS as $type => $label) {
            $doc = $documents->firstWhere('type', $type);
            // Baris tanpa file dibuat saat peserta menyimpan formulir tanpa mengunggah. Keputusan admin
            // tetap menang, misalnya untuk berkas fisik yang diserahkan langsung.
            $diputuskan = in_array($doc?->status, ['memenuhi_syarat', 'tidak_memenuhi_syarat'], true);
            $buktiDocs[] = [
                'label' => $label,
                'status' => ! $doc || (blank($doc->path) && ! $diputuskan) ? 'tidak_ada' : $doc->status,
            ];
        }

        // Get timestamps for signing dates
        $createdAt = TanggalIndonesia::panjang($user->created_at);

        // Nama dan tanda tangan admin yang MENYETUJUI, bukan yang sedang mengunduh.
        $namaAdmin = $ttdAdmin = $tanggalAdmin = null;
        if ($tampilkanAdmin) {
            // Hanya pendaftaran yang berstatus diterima punya penyetuju (kode lama bisa meninggalkan sisanya).
            $penyetuju = $dataSertif->status === 'diterima' ? $dataSertif->penyetuju : null;
            $namaAdmin = ($penyetuju?->userData?->nama ?: $penyetuju?->name) ?: '-';
            $ttdAdmin = Signatures::dataUri($penyetuju?->userData?->signature_path);
            $waktu = $dataSertif->diterima_at ?? $dataSertif->updated_at;
            $tanggalAdmin = TanggalIndonesia::panjang($waktu);
        }

        $pdf = Pdf::loadView('dataSertifikasi.pdf', compact(['schema', 'user', 'dataSertif', 'dataKerja', 'buktiDocs', 'signatureData', 'createdAt', 'tampilkanAdmin', 'namaAdmin', 'ttdAdmin', 'tanggalAdmin']))
            ->setPaper('a4', 'portrait');

        // dompdf 3 menolak "/" dan "\" (juga karakter kontrol) pada nama file.
        return $pdf->stream(preg_replace('#[/\\\\\x00-\x1F\x7F]+#', '-', 'APL01-' . $user->nama . '.pdf'));
    }

    /**
     * Show form for admin to manually create APL data
     */
    public function createManual()
    {
        $provinces = Province::pluck('name', 'id');
        $schemas = Schema::where('status', 'active')->get();
        // Batas total berkas yang boleh dipilih: di bawah post_max_size, menyisakan ruang untuk isian lain.
        $batasKiriman = max(0, $this->byteIni((string) ini_get('post_max_size')) - 256 * 1024);

        return view('dataSertifikasi.create-manual', compact('provinces', 'schemas', 'batasKiriman'));
    }

    /** "8M" => 8388608; 0 = tanpa batas. */
    private function byteIni(string $nilai): int
    {
        $angka = (int) $nilai;

        return match (strtoupper(substr(trim($nilai), -1))) {
            'G' => $angka * 1073741824,
            'M' => $angka * 1048576,
            'K' => $angka * 1024,
            default => $angka,
        };
    }

    /**
     * Store manually created APL data by admin
     */
    public function storeManual(Request $request)
    {
        $pesanBerkas = [];
        foreach (array_keys(BuktiPersyaratan::JENIS) as $type) {
            $pesanBerkas += BuktiPersyaratan::pesanBerkas($type, $type, $request->file($type));
        }

        // Validate all data
        $request->validate([
            // User credentials
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:6',

            // Personal data
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'telepon' => 'required|string|max:255',
            'nik' => 'required|string|max:255|unique:user_data,nik',
            'provinsi' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kalurahan' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:255',
            'pendidikan' => 'required|string|max:255',
            'nama_sekolah' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'warga_negara' => 'required|string|max:255',

            // Work data
            'nama_institusi' => 'nullable|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'alamat_kantor' => 'nullable|string|max:255',
            'tlp_kantor' => 'nullable|string|max:255',
            'kode_pos_kantor' => 'nullable|string|max:255',
            'fax_kantor' => 'nullable|string|max:255',
            'email_kantor' => 'nullable|email|max:255',

            // Certification
            'schema_id' => 'required|exists:schemas,id',
            'tujuan' => 'required|string|max:255',
        ] + array_fill_keys(array_keys(BuktiPersyaratan::JENIS), BuktiPersyaratan::ATURAN_FILE), $pesanBerkas);

        // Semua atau tidak sama sekali: kegagalan di tengah tidak boleh meninggalkan akun setengah jadi.
        $tersimpan = [];

        try {
            DB::transaction(function () use ($request, &$tersimpan) {
                $user = (new User)->forceFill([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'email_verified_at' => now(),
                ]);
                $user->save();
                $user->assignRole('guest');

                UserData::create(['user_id' => $user->id] + $request->only(FormAppRequest::PRIBADI));
                DataPekerjaan::create(['user_id' => $user->id] + $request->only(FormAppRequest::PEKERJAAN));

                foreach (array_keys(BuktiPersyaratan::JENIS) as $type) {
                    if ($request->hasFile($type)) {
                        $path = $request->file($type)->store('bukti_persyaratan/' . $type, 'private');
                        $tersimpan[] = $path;

                        BuktiPersyaratan::create([
                            'user_id' => $user->id,
                            'path' => $path,
                            'type' => $type,
                            'status' => 'pending',
                        ]);
                    }
                }

                DataSertifikasi::create([
                    'user_id' => $user->id,
                    'schema_id' => $request->schema_id,
                    'tujuan' => $request->tujuan,
                    'status' => 'daftar',
                ]);
            });
        } catch (\Throwable $e) {
            // Database sudah di-rollback; file yang terlanjur tersimpan ikut dibuang.
            Storage::disk('private')->delete($tersimpan);

            throw $e;
        }

        return redirect()->route('data-sertifikasi.index')
            ->with('success', 'Data APL berhasil ditambahkan secara manual');
    }

    /**
     * Get user documents for admin review
     */
    public function getUserDocuments(Request $request)
    {
        $mintaJson = $request->ajax() || $request->wantsJson();
        $user = User::find($request->input('userId'));

        if ($user === null) {
            return $mintaJson
                ? response()->json(['success' => false, 'message' => 'Data pengguna tidak ditemukan'], 404)
                : redirect()->route('data-sertifikasi.index')->with('error', 'Data pengguna tidak ditemukan');
        }

        $documents = BuktiPersyaratan::where('user_id', $user->id)->orderByDesc('id')->get();

        $result = [];
        foreach (BuktiPersyaratan::JENIS as $type => $label) {
            $doc = $documents->firstWhere('type', $type);
            $result[] = [
                'type' => $type,
                'label' => $label,
                'status' => $doc ? $doc->status : 'tidak_ada',
                'id' => $doc?->id,
                'exists' => $doc && ! empty($doc->path),
            ];
        }

        $data = [
            'user_name' => $user->userData?->nama ?? $user->name,
            'documents' => $result,
        ];

        return $mintaJson
            ? response()->json(['success' => true] + $data)
            : view('dataSertifikasi.documents-modal', $data);
    }

    /**
     * Update document status (approve/reject)
     */
    public function updateDocumentStatus(Request $request)
    {
        $request->validate([
            'document_id' => 'required|exists:bukti_persyaratans,id',
            'status' => 'required|in:memenuhi_syarat,tidak_memenuhi_syarat',
        ]);

        $document = BuktiPersyaratan::findOrFail($request->document_id);
        $document->status = $request->status;
        $document->save();

        // If AJAX or expecting JSON, return JSON response so front-end can handle without redirect
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status dokumen berhasil diperbarui',
            ]);
        }

        return redirect()->route('data-sertifikasi.index')->with('success', 'Status dokumen berhasil diperbarui');
    }

    /**
     * View document file inline (not download)
     */
    public function downloadDocument($documentId)
    {
        $document = BuktiPersyaratan::findOrFail($documentId);

        // Check if user is authorized (admin or owner)
        abort_unless(
            auth()->id() === (int) $document->user_id || auth()->user()->hasAnyRole(['super-admin', 'admin']),
            403,
            'Unauthorized access'
        );

        abort_if(
            ! $document->path || ! Storage::disk('private')->exists($document->path),
            404,
            'File tidak ditemukan'
        );

        // View inline instead of download
        return Storage::disk('private')->response($document->path);
    }
}
