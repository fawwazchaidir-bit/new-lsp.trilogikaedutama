<?php

namespace App\Http\Requests;

use App\Support\SignatureImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi form APL-01 (data pribadi + data pekerjaan + pilihan skema).
 * Data selalu milik user yang sedang login; tidak ada ID dari URL/input. Pola dari web utama.
 */
class FormAppRequest extends FormRequest
{
    public const PRIBADI = [
        'nama', 'alamat', 'telepon', 'nik', 'provinsi', 'kabupaten', 'kecamatan',
        'kalurahan', 'kode_pos', 'pendidikan', 'nama_sekolah', 'jenis_kelamin',
        'tempat_lahir', 'tanggal_lahir', 'warga_negara',
    ];

    public const PEKERJAAN = [
        'jabatan', 'nama_institusi', 'alamat_kantor', 'tlp_kantor',
        'kode_pos_kantor', 'fax_kantor', 'email_kantor',
    ];

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $pribadi = array_fill_keys(self::PRIBADI, ['required', 'string', 'max:255']);
        $pribadi['jenis_kelamin'] = ['required', 'in:L,P'];
        $pribadi['tanggal_lahir'] = ['required', 'date'];

        return $pribadi + array_fill_keys(self::PEKERJAAN, ['nullable', 'string', 'max:255']) + [
            'schema_id' => ['nullable', Rule::exists('schemas', 'id')->where('status', 'active')],
            'tujuan_assessment' => ['nullable', 'string', 'max:255'],
            // Tanda tangan wajib saat pertama kali mengisi.
            'signature' => [$this->isMethod('post') ? 'required' : 'nullable', 'string', 'max:'.SignatureImage::MAX_LENGTH],
        ];
    }

    public function pribadi(): array
    {
        return $this->safe()->only(self::PRIBADI);
    }

    public function pekerjaan(): array
    {
        return $this->safe()->only(self::PEKERJAAN);
    }
}
