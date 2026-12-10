<?php

namespace App\Http\Controllers;

use App\Models\DataPekerjaan;
use App\Models\DataSertifikasi;
use App\Models\Schema;
use App\Models\User;
use App\Models\UserData;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;
use App\Models\BuktiPersyaratan;
use App\Services\RedesignPesertaService;
use App\Support\Signatures;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DataSertifikasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datas = User::select(
            'users.id as user_id',
            'users.*',
            'schemas.judul as judul_schema',
            'schemas.nomor as nomor_schema',
            'data_sertifikasis.tujuan as tujuan',
            'data_sertifikasis.status as status',
            'user_data.nama as nama',
            'data_sertifikasis.id as data_id',
        )
            ->join('data_sertifikasis', 'users.id', '=', 'data_sertifikasis.user_id')
            ->join('schemas', 'data_sertifikasis.schema_id', '=', 'schemas.id')
            ->join('user_data', 'users.id', '=', 'user_data.user_id')
            ->orderBy('data_sertifikasis.created_at', 'desc')
            ->get();
        // dd($datas);
        return view('dataSertifikasi.index', compact('datas'));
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

    public function updateStatus(Request $request)
    {
        if (request()->ajax()) {
            $data = DataSertifikasi::find($request->id);
            $oldStatus = $data->status;
            $data->status = $request->status;
            $data->save();

            // Send peserta data to redesign when status changes to "diterima"
            if ($request->status === 'diterima' && $oldStatus !== 'diterima') {
                $pesertaService = new RedesignPesertaService();
                $pesertaService->sendPesertaToRedesign($data);
            }

            return response()->json(['success' => true]);
        }
    }

    public function downloadPdf($id)
    {
        $dataSertif = DataSertifikasi::findOrFail($id);
        $schema = Schema::with('unitKompetensis')->findOrFail($dataSertif->schema_id);
        $dataKerja = DataPekerjaan::where('user_id', $dataSertif->user_id)->first();

        // Alias di bawah menimpa kode wilayah dengan namanya. Jangan refresh() model ini: aliasnya hilang.
        $user = UserData::select(
            'user_data.*',
            'provinces.name as provinsi',
            'regencies.name as kabupaten',
            'districts.name as kecamatan',
            'villages.name as kalurahan',
            'users.email as email',
        )
            ->join('provinces', 'user_data.provinsi', '=', 'provinces.id')
            ->join('regencies', 'user_data.kabupaten', '=', 'regencies.id')
            ->join('districts', 'user_data.kecamatan', '=', 'districts.id')
            ->join('villages', 'user_data.kalurahan', '=', 'villages.id')
            ->join('users', 'user_data.user_id', '=', 'users.id')
            ->where('user_id', $dataSertif->user_id)
            ->first();

        if (!$user) {
            abort(404, 'Data pengguna tidak ditemukan');
        }

        // Embed signature as base64 so DomPDF tidak perlu fetch remote URL
        $signatureData = Signatures::dataUri($user->signature_path);

        $documents = BuktiPersyaratan::where('user_id', $dataSertif->user_id)->orderByDesc('id')->get();

        $buktiDocs = [];
        foreach (BuktiPersyaratan::JENIS as $type => $label) {
            $doc = $documents->firstWhere('type', $type);
            $buktiDocs[] = [
                'label' => $label,
                'status' => $doc ? $doc->status : 'tidak_ada',
            ];
        }

        // Get admin user with role admin
        $adminUser = User::role('admin')->first();
        $adminName = $adminUser->name ?? 'Admin LSP';

        // Get timestamps for signing dates
        $createdAt = $user->created_at ? $user->created_at->isoFormat('DD MMMM YYYY') : date('d F Y');
        $updatedAt = $dataSertif->updated_at ? $dataSertif->updated_at->isoFormat('DD MMMM YYYY') : date('d F Y');

        $pdf = Pdf::loadView('dataSertifikasi.pdf', compact(['schema', 'user', 'dataSertif', 'dataKerja', 'buktiDocs', 'adminName', 'signatureData', 'createdAt', 'updatedAt']))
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
        return view('dataSertifikasi.create-manual', compact('provinces', 'schemas'));
    }

    /**
     * Store manually created APL data by admin
     */
    public function storeManual(Request $request)
    {
        // Validate all data
        $request->validate([
            // User credentials
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',

            // Personal data
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'telepon' => 'required|string',
            'nik' => 'required|string|unique:user_data,nik',
            'provinsi' => 'required',
            'kabupaten' => 'required',
            'kecamatan' => 'required',
            'kalurahan' => 'required',
            'kode_pos' => 'required|string',
            'pendidikan' => 'required|string',
            'nama_sekolah' => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'warga_negara' => 'required|string',

            // Work data
            'nama_institusi' => 'nullable|string',
            'jabatan' => 'nullable|string',
            'alamat_kantor' => 'nullable|string',
            'tlp_kantor' => 'nullable|string',
            'kode_pos_kantor' => 'nullable|string',
            'fax_kantor' => 'nullable|string',
            'email_kantor' => 'nullable|email',

            // Certification
            'schema_id' => 'required|exists:schemas,id',
            'tujuan' => 'required|string',
        ] + array_fill_keys(array_keys(BuktiPersyaratan::JENIS), BuktiPersyaratan::ATURAN_FILE));

        // Create user account
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(),
        ]);

        // Assign guest role
        $user->assignRole('guest');

        // Create user personal data
        UserData::create([
            'user_id' => $user->id,
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'nik' => $request->nik,
            'provinsi' => $request->provinsi,
            'kabupaten' => $request->kabupaten,
            'kecamatan' => $request->kecamatan,
            'kalurahan' => $request->kalurahan,
            'kode_pos' => $request->kode_pos,
            'pendidikan' => $request->pendidikan,
            'nama_sekolah' => $request->nama_sekolah,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'warga_negara' => $request->warga_negara,
        ]);

        // Create work data
        DataPekerjaan::create([
            'user_id' => $user->id,
            'nama_institusi' => $request->nama_institusi,
            'jabatan' => $request->jabatan,
            'alamat_kantor' => $request->alamat_kantor,
            'tlp_kantor' => $request->tlp_kantor,
            'kode_pos_kantor' => $request->kode_pos_kantor,
            'fax_kantor' => $request->fax_kantor,
            'email_kantor' => $request->email_kantor,
        ]);

        // Upload documents
        foreach (array_keys(BuktiPersyaratan::JENIS) as $type) {
            if ($request->hasFile($type)) {
                $path = $request->file($type)->store('bukti_persyaratan/' . $type, 'private');

                BuktiPersyaratan::create([
                    'user_id' => $user->id,
                    'path' => $path,
                    'type' => $type,
                ]);
            }
        }

        // Create certification registration
        DataSertifikasi::create([
            'user_id' => $user->id,
            'schema_id' => $request->schema_id,
            'tujuan' => $request->tujuan,
            'status' => 'daftar',
        ]);

        return redirect()->route('data-sertifikasi.index')
            ->with('success', 'Data APL berhasil ditambahkan secara manual');
    }

    /**
     * Get user documents for admin review
     */
    public function getUserDocuments(Request $request)
    {
        try {
            $userId = $request->input('userId');
            \Log::info('getUserDocuments called with userId: ' . $userId);

            if (!$userId) {
                \Log::error('userId is empty!');
                return redirect()->back()->with('error', 'User ID tidak ditemukan');
            }

            $documents = BuktiPersyaratan::where('user_id', $userId)->orderByDesc('id')->get();
            $userData = UserData::where('user_id', $userId)->first();

            \Log::info('Found ' . count($documents) . ' documents for user ' . $userId);

            if (!$userData) {
                \Log::error('UserData not found for user ' . $userId);
                return redirect()->back()->with('error', 'Data pengguna tidak ditemukan');
            }

            $result = [];
            foreach (BuktiPersyaratan::JENIS as $type => $label) {
                $doc = $documents->firstWhere('type', $type);
                $result[] = [
                    'type' => $type,
                    'label' => $label,
                    'status' => $doc ? $doc->status : 'tidak_ada',
                    'path' => $doc ? $doc->path : null,
                    'id' => $doc ? $doc->id : null,
                    'exists' => $doc && !empty($doc->path) ? true : false,
                ];
            }

            return view('dataSertifikasi.documents-modal', [
                'user_name' => $userData->nama ?? 'Unknown',
                'documents' => $result
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getUserDocuments: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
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

        try {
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
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage(),
                ], 500);
            }

            return redirect()->route('data-sertifikasi.index')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * View document file inline (not download)
     */
    public function downloadDocument($documentId)
    {
        try {
            $document = BuktiPersyaratan::findOrFail($documentId);

            // Check if user is authorized (admin or owner)
            if (auth()->user()->id != $document->user_id && !auth()->user()->hasRole('admin')) {
                abort(403, 'Unauthorized access');
            }

            $path = $document->path;
            if (!Storage::disk('private')->exists($path)) {
                abort(404, 'File not found');
            }

            // View inline instead of download
            return Storage::disk('private')->response($path);
        } catch (\Exception $e) {
            abort(404, 'File not found: ' . $e->getMessage());
        }
    }
}
