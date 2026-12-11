<?php

namespace App\Services;

use App\Models\DataSertifikasi;
use App\Models\UserData;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * Kirim data APL-01 peserta yang diterima ke web utama: POST /api/peserta/from-apl.
 *
 * Mati secara bawaan (config services.web_utama.enabled); dinyalakan lewat WEB_UTAMA_INTEGRASI
 * sesuai docs/DEPLOY.md. Perilaku di bawah berlaku bila menyala.
 *
 * Web utama pemilik data peserta yang sudah ada di sana: kiriman hanya melengkapi isian kosong,
 * dan ditolak bila tampaknya milik orang lain. Bentuk kirimannya adalah kontrak bersama (lihat
 * tests/Fixtures/apl-peserta-CONTOH.json, file yang sama ada di web utama).
 * Hasil tiap kiriman dicatat di pendaftaran supaya admin bisa melihat dan mengirim ulang.
 * Isi data peserta dan isi respons tidak pernah ditulis ke log.
 */
class WebUtamaPesertaService
{
    public const STATUS_BERHASIL = 'berhasil';

    public const STATUS_GAGAL = 'gagal';

    /** Aturan yang sama dengan penerima di web utama. */
    public const ATURAN = [
        'user_id' => ['required', 'integer'],
        'nama' => ['required', 'string', 'max:255'],
        'nik' => ['nullable', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'telepon' => ['nullable', 'string', 'max:255'],
        'tanggal_lahir' => ['nullable', 'date_format:Y-m-d'],
        'tempat_lahir' => ['nullable', 'string', 'max:255'],
        'jenis_kelamin' => ['required', 'in:L,P'],
        'warga_negara' => ['nullable', 'string', 'max:255'],
        'pendidikan' => ['nullable', 'string', 'max:255'],
        'alamat' => ['required', 'string', 'max:255'],
        'kode_pos' => ['nullable', 'string', 'max:255'],
        'nama_sekolah' => ['nullable', 'string', 'max:255'],
        'kode_skema' => ['required', 'string', 'max:255'],
        'nama_skema' => ['nullable', 'string', 'max:255'],
    ];

    public function kirim(DataSertifikasi $pendaftaran): bool
    {
        // Dijaga di sini juga supaya pemanggil lain tidak bisa mengirim. Sengaja tanpa catat():
        // kolom kirim_* tidak diisi karena memang tidak ada percobaan kirim.
        if (! config('services.web_utama.enabled')) {
            return false;
        }

        $userData = UserData::where('user_id', $pendaftaran->user_id)->first();

        if (! $userData) {
            return $this->catat($pendaftaran, 'Peserta belum mengisi data diri (APL-01).');
        }

        $payload = $this->payload($pendaftaran, $userData);
        $validator = Validator::make($payload, self::ATURAN);

        if ($validator->fails()) {
            // Hanya nama isian; nilainya data pribadi.
            return $this->catat($pendaftaran, 'Data belum lengkap atau tidak sah: '.implode(', ', $validator->errors()->keys()).'.');
        }

        $url = rtrim((string) config('services.web_utama.url'), '/');
        $apiKey = trim((string) config('services.web_utama.api_key'));

        if ($url === '' || $apiKey === '') {
            return $this->catat($pendaftaran, 'Alamat atau API key web utama belum diisi di server.');
        }

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withHeaders(['X-API-Key' => $apiKey])
                ->post($url.'/api/peserta/from-apl', $payload);
        } catch (\Throwable $e) {
            return $this->catat($pendaftaran, 'Tidak bisa terhubung ke web utama.');
        }

        if (! $response->successful()) {
            $isian = array_keys((array) $response->json('errors'));
            $pesan = match (true) {
                $response->status() === 401 => 'API key ditolak web utama.',
                // Web utama menolak karena bentrok dengan peserta yang sudah ada di sana.
                $response->status() === 422 && array_intersect($isian, ['nik', 'nama']) !== [] => 'Berbeda dengan peserta di web utama (isian: '.implode(', ', $isian).'). Samakan datanya, lalu Kirim ulang.',
                $isian !== [] => 'Ditolak web utama pada isian: '.implode(', ', $isian).'.',
                default => 'Web utama menjawab dengan kesalahan.',
            };

            return $this->catat($pendaftaran, $pesan, $response->status());
        }

        return $this->catat($pendaftaran, null, $response->status(), $response->json('peserta_id'));
    }

    /** @return array<string, mixed> */
    public function payload(DataSertifikasi $pendaftaran, UserData $userData): array
    {
        $schema = $pendaftaran->schema;

        return [
            'user_id' => (int) $pendaftaran->user_id,
            'nama' => $userData->nama,
            'nik' => $userData->nik,
            'email' => $userData->user?->email,
            'telepon' => $userData->telepon,
            'tanggal_lahir' => $userData->tanggal_lahir
                ? Carbon::parse($userData->tanggal_lahir)->toDateString()
                : null,
            'tempat_lahir' => $userData->tempat_lahir,
            // Dikirim apa adanya (L/P); nilai lain ditolak validasi, tidak diubah diam-diam.
            'jenis_kelamin' => $userData->jenis_kelamin,
            'warga_negara' => $userData->warga_negara,
            'pendidikan' => $userData->pendidikan,
            'alamat' => $userData->alamat,
            'kode_pos' => $userData->kode_pos,
            'nama_sekolah' => $userData->nama_sekolah,
            // Kode skema bersama = nomor skema LSP.
            'kode_skema' => $schema?->nomor,
            'nama_skema' => $schema?->judul,
        ];
    }

    /** Simpan hasil kiriman di pendaftaran. $pesanGagal null berarti berhasil. */
    private function catat(DataSertifikasi $pendaftaran, ?string $pesanGagal, ?int $kodeHttp = null, mixed $pesertaId = null): bool
    {
        $berhasil = $pesanGagal === null;

        $pendaftaran->forceFill([
            'kirim_status' => $berhasil ? self::STATUS_BERHASIL : self::STATUS_GAGAL,
            'kirim_kode_http' => $kodeHttp,
            'kirim_pesan' => $pesanGagal === null ? null : mb_substr($pesanGagal, 0, 255),
            'kirim_at' => now(),
            'web_utama_peserta_id' => is_numeric($pesertaId) ? (int) $pesertaId : $pendaftaran->web_utama_peserta_id,
        ]);
        // Mencatat hasil kirim bukan perubahan pendaftaran: updated_at dipakai di PDF APL-01.
        $pendaftaran->timestamps = false;
        $pendaftaran->save();
        $pendaftaran->timestamps = true;

        $konteks = ['data_sertifikasi_id' => $pendaftaran->id, 'status_http' => $kodeHttp];
        $berhasil
            ? Log::info('Data peserta terkirim ke web utama.', $konteks)
            : Log::warning('Data peserta gagal dikirim ke web utama: '.$pesanGagal, $konteks);

        return $berhasil;
    }
}
