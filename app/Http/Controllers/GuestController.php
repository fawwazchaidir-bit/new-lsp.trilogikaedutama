<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormAppRequest;
use App\Models\BuktiPersyaratan;
use App\Models\DataPekerjaan;
use App\Models\DataSertifikasi;
use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use App\Models\Schema;
use App\Models\User;
use App\Models\UserData;
use App\Models\Village;
use App\Support\SignatureImage;
use App\Support\Signatures;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class GuestController extends Controller
{
    public function index()
    {
        // Get all progress data for guest
        $userId = auth()->id();

        // Check form app status
        $userData = UserData::where('user_id', $userId)->first();
        $formAppStatus = $userData ? 'selesai' : 'belum';

        // Check bukti persyaratan status: dihitung per jenis, bukan per baris.
        $buktiPerlu = array_keys(BuktiPersyaratan::JENIS);
        $buktiSelesai = count($buktiPerlu) - count(BuktiPersyaratan::kurangUntuk($userId));
        $buktiStatus = ($buktiSelesai >= count($buktiPerlu)) ? 'selesai' : 'proses';

        // Check sertifikasi status (satu pendaftaran per skema)
        $registrasi = DataSertifikasi::with('schema')->where('user_id', $userId)->latest('id')->get();
        $dataSertifikasi = $registrasi->first();
        $sertifikasiStatus = $dataSertifikasi ? ($dataSertifikasi->status ?? 'proses') : 'belum';

        // Get schema data for peserta
        $schemas = Schema::where('status', 'active')->get();

        return view('guest.apl_01.index', compact([
            'formAppStatus',
            'buktiStatus',
            'buktiSelesai',
            'buktiPerlu',
            'sertifikasiStatus',
            'dataSertifikasi',
            'registrasi',
            'userData',
            'schemas',
        ]));
    }

    public function formApp()
    {
        $userData = UserData::where('user_id', auth()->id())->first();
        $dataPekerjaan = DataPekerjaan::where('user_id', auth()->id())->first();
        $dataSertifikasi = DataSertifikasi::where('user_id', auth()->id())->latest('id')->first();
        $provinces = Province::pluck('name', 'id');
        $schemas = Schema::where('status', 'active')->get(); // Get available programs/schemas

        if ($userData) {
            $regencies = Regency::where('province_id', $userData->provinsi)->pluck('name', 'id');
            $districts = District::where('regency_id', $userData->kabupaten)->pluck('name', 'id');
            $villages = Village::where('district_id', $userData->kecamatan)->pluck('name', 'id');

            return view('guest.form_app_edit', compact(['userData', 'dataPekerjaan', 'provinces', 'regencies', 'districts', 'villages', 'schemas', 'dataSertifikasi']));
        }

        return view('guest.form_app', compact(['provinces', 'schemas']));
    }

    public function formAppStore(FormAppRequest $request)
    {
        $this->simpanApl01($request);

        return redirect('dashboard')->with('success', 'Data anda berhasil di simpan');
    }

    public function formAppUpdate(FormAppRequest $request)
    {
        $this->simpanApl01($request);

        return redirect('dashboard')->with('success', 'Data Anda berhasil di update');
    }

    /**
     * Simpan APL-01 milik user yang sedang login. Setiap penyimpanan mengembalikan seluruh
     * pendaftarannya ke "daftar" supaya admin menyetujui ulang data yang baru.
     */
    private function simpanApl01(FormAppRequest $request): void
    {
        $png = null;
        if ($request->filled('signature')) {
            $png = SignatureImage::toPng($request->input('signature'));
            if ($png === null) {
                throw ValidationException::withMessages(['signature' => 'Tanda tangan harus berupa gambar.']);
            }
        }

        $userId = auth()->id();
        $oldSignature = null;

        DB::transaction(function () use ($request, $png, $userId, &$oldSignature) {
            // Kunci baris user supaya dua kiriman bersamaan tidak membuat data ganda.
            User::whereKey($userId)->lockForUpdate()->first();

            $userData = UserData::firstOrNew(['user_id' => $userId]);
            $userData->fill($request->pribadi());
            if ($png !== null) {
                $oldSignature = $userData->signature_path;
                $userData->signature_path = Signatures::store($png);
            }
            $userData->save();

            DataPekerjaan::updateOrCreate(['user_id' => $userId], $request->pekerjaan());

            DataSertifikasi::where('user_id', $userId)->update(['status' => 'daftar'] + DataSertifikasi::TANPA_PERSETUJUAN);

            if ($request->filled('schema_id')) {
                DataSertifikasi::updateOrCreate(
                    ['user_id' => $userId, 'schema_id' => $request->input('schema_id')],
                    [
                        'status' => 'daftar',
                        'tujuan' => $request->input('tujuan_assessment') ?? 'Sertifikasi',
                    ] + DataSertifikasi::TANPA_PERSETUJUAN
                );
            }
        });

        Signatures::delete($oldSignature);
    }

    public function buktiPersyaratan()
    {
        $datas = BuktiPersyaratan::terbaruUntuk(auth()->id());

        return view('guest.bukti_persyaratan', compact('datas'));
    }

    /** Unggahan otomatis: satu berkas untuk satu jenis dokumen. */
    public function buktiPersyaratanUnggah(Request $request, string $jenis)
    {
        $berkas = $request->file('file');
        $validator = Validator::make(
            ['file' => $berkas],
            // 'required' menggantikan 'nullable'; batas dan format tetap dari model.
            ['file' => ['required', ...array_slice(BuktiPersyaratan::ATURAN_FILE, 1)]],
            BuktiPersyaratan::pesanBerkas('file', $jenis, $berkas)
        );

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first('file')], 422);
        }

        $bukti = $this->simpanSatuBukti(auth()->id(), $jenis, $berkas);

        if ($bukti === null) {
            return response()->json(['message' => BuktiPersyaratan::pesanGangguan($jenis)], 500);
        }

        return response()->json([
            'jenis' => $jenis,
            'status' => $bukti->status,
            'lihat' => route('bukti.persyaratan.lihat', $bukti->id),
        ]);
    }

    public function buktiPersyaratanStore(Request $request)
    {
        return $this->kirimBuktiPersyaratan($request);
    }

    public function buktiPersyaratanUpdate(Request $request)
    {
        return $this->kirimBuktiPersyaratan($request);
    }

    /**
     * Pengiriman akhir. Tanpa JavaScript, berkas ikut terkirim di sini: tiap berkas diproses
     * sendiri, jadi satu berkas yang ditolak tidak membatalkan yang lain. Kelengkapan dihitung
     * dari database.
     */
    private function kirimBuktiPersyaratan(Request $request)
    {
        // 'type' wajib ada di daftar, sehingga tidak pernah jadi nama folder dari input bebas.
        $request->validate([
            'type' => 'required|array',
            'type.*' => ['required', 'string', 'distinct', Rule::in(array_keys(BuktiPersyaratan::JENIS))],
            'file' => 'nullable|array',
        ]);

        $userId = auth()->id();
        $masalah = [];

        foreach ($request->input('type') as $i => $jenis) {
            $berkas = $request->file('file')[$i] ?? null;

            if ($berkas === null) {
                continue;
            }

            $validator = Validator::make(
                ['file' => $berkas],
                ['file' => BuktiPersyaratan::ATURAN_FILE],
                BuktiPersyaratan::pesanBerkas('file', $jenis, $berkas)
            );

            if ($validator->fails()) {
                $masalah[] = $validator->errors()->first('file');
            } elseif ($this->simpanSatuBukti($userId, $jenis, $berkas) === null) {
                $masalah[] = BuktiPersyaratan::pesanGangguan($jenis);
            }
        }

        $kurang = BuktiPersyaratan::kurangUntuk($userId);

        if ($kurang !== []) {
            $masalah[] = 'Belum lengkap: '.implode(', ', $kurang);
        }

        if ($masalah !== []) {
            return redirect()->route('bukti.persyaratan')->withErrors(['bukti' => $masalah]);
        }

        return redirect()->route('apl-01.index')
            ->with('success', 'Bukti persyaratan lengkap dan terkirim. Tunggu pemeriksaan admin.');
    }

    /**
     * Simpan satu berkas yang sudah lolos validasi: satu record per (user, jenis), nama acak di
     * disk private. Berkas lama baru dihapus setelah berkas baru tercatat. null = gagal, dan
     * data serta berkas lama tidak berubah.
     */
    private function simpanSatuBukti(int $userId, string $jenis, UploadedFile $berkas): ?BuktiPersyaratan
    {
        $disk = Storage::disk('private');
        $path = null;

        try {
            $path = $berkas->store('bukti_persyaratan/'.$jenis, 'private');

            // Disk 'private' tidak melempar exception: penulisan yang gagal mengembalikan false.
            if (! $path || ! $disk->exists($path)) {
                throw new RuntimeException('Berkas tidak tertulis ke disk.');
            }

            [$bukti, $pathLama] = DB::transaction(function () use ($userId, $jenis, $path) {
                // Kunci baris user supaya dua unggahan bersamaan tidak membuat baris ganda.
                User::whereKey($userId)->lockForUpdate()->first();

                $bukti = BuktiPersyaratan::where(['user_id' => $userId, 'type' => $jenis])->latest('id')->first()
                    ?? new BuktiPersyaratan(['user_id' => $userId, 'type' => $jenis]);
                $pathLama = $bukti->path;
                $bukti->fill(['path' => $path, 'status' => 'pending'])->save();

                return [$bukti, $pathLama];
            });
        } catch (Throwable $e) {
            if ($path) {
                $disk->delete($path);
            }
            // Pesan exception tidak dicatat: bisa memuat nama berkas.
            Log::error('Bukti persyaratan gagal disimpan', [
                'user_id' => $userId,
                'jenis' => $jenis,
                'sebab' => $e::class,
            ]);

            return null;
        }

        if ($pathLama) {
            $disk->delete($pathLama);
        }

        return $bukti;
    }

    public function allSertifikasi()
    {
        $schemas = Schema::where('status', 'active')->get();

        return view('guest.daftar_sertifikasi', compact('schemas'));
    }

    public function showSertifikasi($id)
    {
        $schemas = Schema::with('unitKompetensis')->findOrFail($id);

        if ($this->sudahTerdaftar($schemas->id)) {
            return redirect('dashboard')->with('success', 'Anda sudah mendaftar skema ini, lihat statusnya di halaman APL-01');
        }

        return view('guest.show_sertifikasi', compact('schemas'));
    }

    public function daftarSertifikasi(Request $request)
    {
        $validated = $request->validate([
            'schema_id' => ['required', Rule::exists('schemas', 'id')->where('status', 'active')],
            'tujuan' => 'required|string|max:255',
        ]);

        $schema = Schema::findOrFail($validated['schema_id']);

        $terdaftar = DB::transaction(function () use ($schema, $validated) {
            User::whereKey(auth()->id())->lockForUpdate()->first();

            if ($this->sudahTerdaftar($schema->id)) {
                return false;
            }

            // Pendaftaran yang "tidak diterima" diajukan ulang di baris yang sama.
            DataSertifikasi::updateOrCreate(
                ['user_id' => auth()->id(), 'schema_id' => $schema->id],
                ['tujuan' => $validated['tujuan'], 'status' => 'daftar'] + DataSertifikasi::TANPA_PERSETUJUAN
            );

            return true;
        });

        return redirect('dashboard')->with('success', $terdaftar
            ? 'berhasil mendaftar sertifikasi '.$schema->judul
            : 'Anda sudah mendaftar sertifikasi '.$schema->judul);
    }

    /** Satu pendaftaran per skema; yang ditolak boleh diajukan lagi. */
    private function sudahTerdaftar(int $schemaId): bool
    {
        return DataSertifikasi::where(['user_id' => auth()->id(), 'schema_id' => $schemaId])
            ->where('status', '!=', 'tidak diterima')
            ->exists();
    }
}
