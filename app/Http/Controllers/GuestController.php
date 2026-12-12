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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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
        $buktiSelesai = BuktiPersyaratan::where('user_id', $userId)
            ->whereIn('type', $buktiPerlu)
            ->whereNotNull('path')
            ->distinct()
            ->count('type');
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
        // Dikunci per jenis agar view tidak bergantung pada urutan/jumlah baris.
        $datas = BuktiPersyaratan::where('user_id', auth()->id())->orderBy('id')->get()->keyBy('type');

        $inputs = collect(BuktiPersyaratan::JENIS)->map(fn (string $label, string $type) => (object) [
            'type' => $type,
            'name' => $type,
            'label' => $label,
            'description' => BuktiPersyaratan::KETERANGAN_FILE,
        ])->values();

        if ($datas->count() > 0) {
            return view('guest.bukti_persyaratan_edit', compact(['datas', 'inputs']));
        }

        return view('guest.bukti_persyaratan', compact('inputs'));
    }

    public function buktiPersyaratanStore(Request $request)
    {
        $this->simpanBuktiPersyaratan($request);

        return redirect('dashboard')->with('success', 'Data Anda berhasil di simpan');
    }

    public function buktiPersyaratanUpdate(Request $request)
    {
        $this->simpanBuktiPersyaratan($request);

        return redirect('dashboard')->with('success', 'Data Anda berhasil di update');
    }

    /**
     * - 'type' wajib ada di daftar (tidak pernah jadi nama folder dari input bebas).
     * - Satu record per (user, type); file disimpan dengan nama acak di disk private.
     * - Jenis tanpa file tetap dibuatkan record (path null) bila belum ada.
     */
    private function simpanBuktiPersyaratan(Request $request): void
    {
        $request->validate([
            'type' => 'required|array',
            'type.*' => ['required', 'string', 'distinct', Rule::in(array_keys(BuktiPersyaratan::JENIS))],
            'file' => 'nullable|array',
            'file.*' => BuktiPersyaratan::ATURAN_FILE,
        ]);

        $userId = auth()->id();

        foreach ($request->input('type') as $i => $type) {
            $record = BuktiPersyaratan::where(['user_id' => $userId, 'type' => $type])->latest('id')->first()
                ?? new BuktiPersyaratan(['user_id' => $userId, 'type' => $type]);
            $file = $request->file('file')[$i] ?? null;

            if ($file === null) {
                if (! $record->exists) {
                    $record->fill(['path' => null, 'status' => 'pending'])->save();
                }

                continue;
            }

            $pathLama = $record->path;
            $record->fill([
                'path' => $file->store('bukti_persyaratan/'.$type, 'private'),
                'status' => 'pending',
            ])->save();

            if ($pathLama) {
                Storage::disk('private')->delete($pathLama);
            }
        }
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
