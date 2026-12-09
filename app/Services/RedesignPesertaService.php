<?php

namespace App\Services;

use App\Models\DataPekerjaan;
use App\Models\DataSertifikasi;
use App\Models\UserData;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RedesignPesertaService
{
    private function hasApiKey(): bool
    {
        return trim((string) config('app.peserta_api_key')) !== '';
    }

    /**
     * Send peserta data to redesign branch via API
     * Called when DataSertifikasi status changes to "diterima"
     */
    public function sendPesertaToRedesign(DataSertifikasi $dataSertifikasi)
    {
        if (! $this->hasApiKey()) {
            Log::warning('PESERTA_API_KEY kosong: data peserta tidak dikirim ke web utama.', [
                'data_sertifikasi_id' => $dataSertifikasi->id,
            ]);

            return false;
        }

        try {
            // Get user data
            $userData = UserData::where('user_id', $dataSertifikasi->user_id)->first();
            if (!$userData) {
                Log::error('UserData not found for user_id: ' . $dataSertifikasi->user_id);
                return false;
            }

            // Get work data
            $dataPekerjaan = DataPekerjaan::where('user_id', $dataSertifikasi->user_id)->first();

            // Get schema program_id if needed
            $schema = $dataSertifikasi->schema;
            $programId = null;
            
            // Try to find program_id from schema or default
            if ($schema && property_exists($schema, 'program_id')) {
                $programId = $schema->program_id;
            }

            // Prepare payload for redesign API
            $payload = [
                'user_id' => $dataSertifikasi->user_id,
                'nama' => $userData->nama,
                'nik' => $userData->nik,
                'email' => $userData->user->email ?? null,
                'telepon' => $userData->telepon,
                'tanggal_lahir' => $userData->tanggal_lahir,
                'tempat_lahir' => $userData->tempat_lahir,
                'jenis_kelamin' => $userData->jenis_kelamin === 'Laki-laki' ? 'L' : 'P',
                'warga_negara' => $userData->warga_negara,
                'pendidikan' => $userData->pendidikan,
                'alamat' => $userData->alamat,
                'kode_pos' => $userData->kode_pos,
                'nama_sekolah' => $userData->nama_sekolah,
                'program_id' => $programId,
            ];

            // Send to redesign API with API Key header
            $response = Http::timeout(10)
                ->withHeaders([
                    'X-API-Key' => config('app.peserta_api_key'),
                ])
                ->post(config('app.redesign_api_url') . '/api/peserta/from-apl', $payload);

            if ($response->successful()) {
                Log::info('Peserta data sent to redesign', [
                    'user_id' => $dataSertifikasi->user_id,
                    'response_status' => $response->status(),
                    'peserta_id' => $response->json('peserta_id')
                ]);

                return true;
            } else {
                Log::warning('Failed to send peserta to redesign', [
                    'user_id' => $dataSertifikasi->user_id,
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return false;
            }

        } catch (\Exception $e) {
            Log::error('Error sending peserta to redesign', [
                'user_id' => $dataSertifikasi->user_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }

    /**
     * Check if peserta already exists in redesign
     */
    public function checkPesertaExists(UserData $userData)
    {
        if (! $this->hasApiKey()) {
            Log::warning('PESERTA_API_KEY kosong: pemeriksaan peserta ke web utama tidak dijalankan.');

            return false;
        }

        try {
            $response = Http::timeout(5)
                ->withHeaders([
                    'X-API-Key' => config('app.peserta_api_key'),
                ])
                ->get(config('app.redesign_api_url') . '/api/peserta/check-email', [
                    'email' => $userData->user->email
                ]);

            return $response->successful() && $response->json('exists') === true;

        } catch (\Exception $e) {
            Log::warning('Error checking peserta existence', [
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }
}
