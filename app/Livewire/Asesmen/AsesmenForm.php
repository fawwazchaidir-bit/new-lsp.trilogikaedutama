<?php

namespace App\Livewire\Asesmen;

use App\Models\Asesmen;
use App\Models\AsesmenDetailKuk;
use App\Models\DataSertifikasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

class AsesmenForm extends Component
{
    // Properti #[Locked] tidak bisa diubah dari browser.
    #[Locked]
    public $asesmen_id;

    #[Locked]
    public $schema_id;

    // State form
    public $pilihanKuk = [];

    public $buktiKuk = [];

    // UI state
    public $isSaved = false;

    #[Locked]
    public $isLockedByAsesor = false;

    public function mount($asesmen_id)
    {
        $asesmen = $this->asesmenYangBolehDiakses((int) $asesmen_id);

        $this->asesmen_id = $asesmen->id;
        $this->schema_id = $asesmen->schema_id;
        $this->isLockedByAsesor = ! is_null($asesmen->tgl_asesor_setuju);

        // Load existing selections
        foreach ($asesmen->detailKuks as $detail) {
            $this->pilihanKuk[$detail->kriteria_unjuk_kerja_id] = $detail->status_kompeten;
            $this->buktiKuk[$detail->kriteria_unjuk_kerja_id] = $detail->bukti_pendukung;
        }
    }

    public function simpan()
    {
        // Hak akses dan status kunci diperiksa ulang dari database setiap kali menyimpan.
        $asesmen = $this->asesmenYangBolehDiakses($this->asesmen_id);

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

        $tersimpan = DB::transaction(function () {
            $asesmen = Asesmen::whereKey($this->asesmen_id)->lockForUpdate()->firstOrFail();

            if ($asesmen->tgl_asesor_setuju !== null) {
                return false;
            }

            // Save to detail kuks
            foreach ($this->pilihanKuk as $kukId => $status) {
                if ($status) {
                    AsesmenDetailKuk::updateOrCreate(
                        ['asesmen_id' => $asesmen->id, 'kriteria_unjuk_kerja_id' => $kukId],
                        ['status_kompeten' => $status, 'bukti_pendukung' => $this->buktiKuk[$kukId] ?? null]
                    );
                }
            }

            // Rekomendasi diisi asesor saat review, bukan oleh peserta.
            $asesmen->update([
                'status' => 'berjalan',
                'tgl_asesi_setuju' => now(), // Automatically set timestamp when asesi submits
            ]);

            return true;
        });

        if (! $tersimpan) {
            $this->isLockedByAsesor = true;
            $this->dispatch('toast-error', message: 'APL-02 sudah ditinjau asesor dan tidak dapat diubah lagi.');

            return;
        }

        $this->isSaved = true;

        // Dispatch browser event to show toast
        $this->dispatch('toast-success', message: 'Formulir APL-02 Berhasil Disimpan!');
    }

    public function render()
    {
        $asesmen = $this->asesmenYangBolehDiakses($this->asesmen_id);

        return view('livewire.asesmen.asesmen-form', [
            'asesmen' => $asesmen,
            'units' => $asesmen->schema->unitKompetensis,
        ])->extends('layouts.admin.main')->section('content');
    }

    /**
     * Admin dan asesor boleh membuka asesmen siapa pun. Peserta hanya miliknya, dan hanya selama
     * pendaftaran skema itu berstatus "diterima".
     */
    private function asesmenYangBolehDiakses(int $id): Asesmen
    {
        $asesmen = Asesmen::with('schema.unitKompetensis.elemenKompetensis.kriteriaUnjukKerjas', 'detailKuks')
            ->findOrFail($id);

        if (auth()->user()->hasAnyRole(['super-admin', 'admin', 'asesor'])) {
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
