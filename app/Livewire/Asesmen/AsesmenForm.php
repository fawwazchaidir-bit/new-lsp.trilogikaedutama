<?php

namespace App\Livewire\Asesmen;

use App\Models\Asesmen;
use App\Models\AsesmenDetailKuk;
use App\Models\DataSertifikasi;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * APL-02. Peserta mengirim sendiri (simpan); staf boleh mengisikan sebagai draf (simpanDraf) atau
 * menyatakan peserta sudah menandatangani berkas fisik (simpanKertas). tgl_asesi_setuju hanya diisi
 * oleh peserta yang bersangkutan.
 */
class AsesmenForm extends Component
{
    private const PERAN_STAF = ['super-admin', 'admin', 'asesor'];

    // Properti #[Locked] tidak bisa diubah dari browser.
    #[Locked]
    public $asesmen_id;

    #[Locked]
    public $schema_id;

    // State form
    public $pilihanKuk = [];

    public $buktiKuk = [];

    // Persetujuan di kertas (hanya staf)
    public $kertasTanggal = '';

    public $kertasPernyataan = false;

    // UI state
    public $isSaved = false;

    #[Locked]
    public $isLockedByAsesor = false;

    /** Sidik isi dan persetujuan yang tampil di halaman ini; lihat sidikDari(). */
    #[Locked]
    public $sidik = '';

    public function mount($asesmen_id)
    {
        $asesmen = $this->asesmenYangBolehDiakses((int) $asesmen_id);

        $this->asesmen_id = $asesmen->id;
        $this->schema_id = $asesmen->schema_id;
        $this->isLockedByAsesor = ! is_null($asesmen->tgl_asesor_setuju);
        $this->kertasTanggal = $asesmen->kertas_tanggal?->format('Y-m-d') ?? '';
        $this->sidik = $this->sidikDari($asesmen);

        // Load existing selections
        foreach ($asesmen->detailKuks as $detail) {
            $this->pilihanKuk[$detail->kriteria_unjuk_kerja_id] = $detail->status_kompeten;
            $this->buktiKuk[$detail->kriteria_unjuk_kerja_id] = $detail->bukti_pendukung;
        }
    }

    /** Peserta pemilik mengirim APL-02: inilah persetujuannya. */
    public function simpan()
    {
        // Hak akses dan status kunci diperiksa ulang dari database setiap kali menyimpan.
        $asesmen = $this->asesmenYangBolehDiakses($this->asesmen_id);
        abort_unless($this->milikSendiri($asesmen), 403, 'Hanya peserta pemilik yang bisa mengirim APL-02.');
        $this->periksaIsian($asesmen);

        $berhasil = $this->simpanTerkunci(function (Asesmen $asesmen) {
            $this->simpanJawaban($asesmen);
            // Rekomendasi diisi asesor saat review, bukan oleh peserta.
            $asesmen->update(['status' => 'berjalan', 'tgl_asesi_setuju' => now()] + Asesmen::TANPA_KERTAS);
        });

        if ($berhasil) {
            $this->dispatch('toast-success', message: 'Formulir APL-02 Berhasil Disimpan!');
        }
    }

    /** Staf mengisikan jawaban; peserta masih harus memeriksa dan mengirimnya sendiri. */
    public function simpanDraf()
    {
        $this->periksaIsian($this->asesmenUntukStaf());

        $pesan = '';
        $berhasil = $this->simpanTerkunci(function (Asesmen $asesmen) use (&$pesan) {
            // Jawaban yang berubah belum disetujui siapa pun, jadi persetujuan lama gugur.
            $berubah = $this->simpanJawaban($asesmen);
            $pesan = match (true) {
                ! $asesmen->sudahDisetujuiAsesi() => 'Draf tersimpan. Peserta perlu memeriksa lalu mengirimnya.',
                $berubah => 'Draf tersimpan. Persetujuan sebelumnya dikosongkan karena jawaban berubah.',
                default => 'Tidak ada jawaban yang berubah; persetujuan tetap berlaku.',
            };
            $asesmen->update(['status' => 'berjalan'] + ($berubah ? ['tgl_asesi_setuju' => null] + Asesmen::TANPA_KERTAS : []));
        });

        if ($berhasil) {
            $this->kertasPernyataan = false;
            $this->dispatch('toast-success', message: $pesan);
        }
    }

    /** Staf menyatakan peserta sudah menandatangani APL-02 pada berkas fisik. */
    public function simpanKertas()
    {
        $this->periksaIsian($this->asesmenUntukStaf());
        $this->validate([
            'kertasTanggal' => 'required|date_format:Y-m-d|before_or_equal:today',
            'kertasPernyataan' => 'accepted',
        ], [
            'kertasTanggal.required' => 'Isi tanggal peserta menandatangani berkas fisik.',
            'kertasTanggal.date_format' => 'Tanggal tanda tangan tidak sah.',
            'kertasTanggal.before_or_equal' => 'Tanggal tanda tangan tidak boleh setelah hari ini.',
            'kertasPernyataan.accepted' => 'Centang pernyataan bahwa peserta sudah menandatangani berkas fisik.',
        ]);

        $berhasil = $this->simpanTerkunci(function (Asesmen $asesmen) {
            // Persetujuan langsung dari peserta lebih kuat; tidak diganti tanpa perubahan jawaban.
            if (! $this->simpanJawaban($asesmen) && $asesmen->tgl_asesi_setuju !== null) {
                return 'Peserta sudah mengirim APL-02 sendiri dan tidak ada jawaban yang diubah, jadi persetujuannya tidak diganti.';
            }

            $asesmen->update([
                'status' => 'berjalan',
                'tgl_asesi_setuju' => null,
                'kertas_tanggal' => $this->kertasTanggal,
                'kertas_dicatat_oleh' => auth()->id(),
                'kertas_dicatat_at' => now(),
            ]);
        });

        if ($berhasil) {
            $this->kertasPernyataan = false;
            $this->dispatch('toast-success', message: 'Persetujuan di kertas dicatat.');
        }
    }

    public function render()
    {
        $asesmen = $this->asesmenYangBolehDiakses($this->asesmen_id);
        $asesmen->loadMissing('user.userData', 'pencatatKertas.userData');
        $milikSendiri = $this->milikSendiri($asesmen);

        return view('livewire.asesmen.asesmen-form', [
            'asesmen' => $asesmen,
            'units' => $asesmen->schema->unitKompetensis,
            'sebagaiStaf' => ! $milikSendiri,
            'diisikanPetugas' => $milikSendiri && ! $asesmen->sudahDisetujuiAsesi() && $asesmen->detailKuks->isNotEmpty(),
        ])->extends('layouts.admin.main')->section('content');
    }

    private function periksaIsian(Asesmen $asesmen): void
    {
        $this->validate([
            'pilihanKuk' => 'array',
            'pilihanKuk.*' => 'nullable|in:K,BK',
            'buktiKuk' => 'array',
            'buktiKuk.*' => 'nullable|string|max:255',
        ]);

        $kukSkema = $asesmen->schema->unitKompetensis
            ->flatMap->elemenKompetensis
            ->flatMap->kriteriaUnjukKerjas
            ->pluck('id')
            ->all();

        if (array_diff(array_keys($this->pilihanKuk + $this->buktiKuk), $kukSkema) !== []) {
            throw ValidationException::withMessages([
                'pilihanKuk' => 'Ada kriteria yang bukan bagian dari skema asesmen ini.',
            ]);
        }
    }

    /** @return bool apakah ada jawaban atau bukti yang berubah */
    private function simpanJawaban(Asesmen $asesmen): bool
    {
        $buktiLama = $asesmen->detailKuks()->pluck('bukti_pendukung', 'kriteria_unjuk_kerja_id');
        $berubah = false;

        foreach ($this->pilihanKuk as $kukId => $status) {
            if (! $status) {
                continue;
            }

            $bukti = $this->buktiKuk[$kukId] ?? null;
            if ($bukti === '' && $buktiLama->get($kukId) === null) {
                $bukti = null; // kotak bukti yang tetap kosong bukan perubahan
            }

            $detail = AsesmenDetailKuk::updateOrCreate(
                ['asesmen_id' => $asesmen->id, 'kriteria_unjuk_kerja_id' => $kukId],
                ['status_kompeten' => $status, 'bukti_pendukung' => $bukti]
            );
            $berubah = $berubah || $detail->wasRecentlyCreated || $detail->wasChanged();
        }

        return $berubah;
    }

    /**
     * Jawaban, bukti, dan persetujuan sebagaimana tersimpan. Disimpan saat halaman dibuka; bila sudah
     * berbeda saat menyimpan, halaman itu usang: peserta tidak boleh menyetujui yang belum ia lihat, dan
     * petugas tidak boleh menimpa jawaban atau persetujuan yang baru.
     */
    private function sidikDari(Asesmen $asesmen): string
    {
        $jawaban = $asesmen->detailKuks
            ->sortBy('kriteria_unjuk_kerja_id')
            ->map(fn (AsesmenDetailKuk $detail) => [
                (int) $detail->kriteria_unjuk_kerja_id,
                (string) $detail->status_kompeten,
                (string) $detail->bukti_pendukung,
            ])
            ->values()
            ->all();
        $persetujuan = array_map(
            fn (string $kolom) => (string) $asesmen->getRawOriginal($kolom),
            ['tgl_asesi_setuju', 'kertas_tanggal', 'kertas_dicatat_oleh', 'kertas_dicatat_at']
        );

        return hash('sha256', json_encode([$jawaban, $persetujuan]));
    }

    /**
     * Jalankan penyimpanan dengan baris asesmen terkunci. $kerja boleh mengembalikan pesan penolakan.
     *
     * @param  Closure(Asesmen): ?string  $kerja
     * @return bool false bila ditolak (pesannya sudah ditampilkan)
     */
    private function simpanTerkunci(Closure $kerja): bool
    {
        $penolakan = DB::transaction(function () use ($kerja) {
            $asesmen = Asesmen::whereKey($this->asesmen_id)->lockForUpdate()->firstOrFail();

            if ($asesmen->tgl_asesor_setuju !== null) {
                $this->isLockedByAsesor = true;

                return 'APL-02 sudah ditinjau asesor dan tidak dapat diubah lagi.';
            }

            if (! hash_equals($this->sidik, $this->sidikDari($asesmen->load('detailKuks')))) {
                return 'Isian atau persetujuan APL-02 ini sudah berubah sejak halaman dibuka. Salin dulu isian yang belum tersimpan, muat ulang halaman, periksa, lalu simpan lagi.';
            }

            $penolakan = $kerja($asesmen);
            if ($penolakan === null) {
                // Halaman ini kini menampilkan yang baru tersimpan, jadi boleh menyimpan lagi. refresh() wajib:
                // format tanggal MySQL (kertas_tanggal) berbeda dari nilai yang masih menempel di model.
                $this->sidik = $this->sidikDari($asesmen->refresh()->load('detailKuks'));
            }

            return $penolakan;
        });

        if ($penolakan !== null) {
            $this->addError('simpan', $penolakan);
            $this->dispatch('toast-error', message: $penolakan);

            return false;
        }

        $this->isSaved = true;

        return true;
    }

    private function milikSendiri(Asesmen $asesmen): bool
    {
        return (int) $asesmen->user_id === (int) auth()->id();
    }

    private function asesmenUntukStaf(): Asesmen
    {
        $asesmen = $this->asesmenYangBolehDiakses($this->asesmen_id);
        abort_unless(
            auth()->user()->hasAnyRole(self::PERAN_STAF) && ! $this->milikSendiri($asesmen),
            403,
            'Hanya staf yang bisa mengisikan APL-02 untuk peserta.'
        );

        return $asesmen;
    }

    /**
     * Admin dan asesor boleh membuka asesmen siapa pun. Peserta hanya miliknya, dan hanya selama
     * pendaftaran skema itu berstatus "diterima".
     */
    private function asesmenYangBolehDiakses(int $id): Asesmen
    {
        $asesmen = Asesmen::with('schema.unitKompetensis.elemenKompetensis.kriteriaUnjukKerjas', 'detailKuks')
            ->findOrFail($id);

        if (auth()->user()->hasAnyRole(self::PERAN_STAF)) {
            return $asesmen;
        }

        abort_unless((int) $asesmen->user_id === (int) auth()->id(), 403, 'Anda tidak memiliki akses ke formulir APL-02 ini.');

        abort_unless(
            DataSertifikasi::where(['user_id' => $asesmen->user_id, 'schema_id' => $asesmen->schema_id, 'status' => 'diterima'])->exists(),
            403,
            'APL-02 baru bisa diisi setelah pendaftaran Anda diterima.'
        );

        return $asesmen;
    }
}
