<?php

namespace App\Livewire\Asesmen;

use App\Models\Asesmen;
use App\Models\AsesmenDetailKuk;
use App\Models\UnitKompetensi;
use App\Models\Schema;
use Livewire\Component;

class AsesmenForm extends Component
{
    public $asesmen_id;
    public $schema_id;
    public $asesmen;
    
    // State form
    public $pilihanKuk = [];
    public $buktiKuk = [];
    public $rekomendasi_asesi;
    
    // UI state
    public $isSaved = false;
    public $isLockedByAsesor = false;

    public function mount($asesmen_id)
    {
        $this->asesmen_id = $asesmen_id;
        $this->asesmen = Asesmen::with('schema.unitKompetensis.elemenKompetensis.kriteriaUnjukKerjas', 'detailKuks')->findOrFail($asesmen_id);

        $isAdmin = auth()->user()->hasAnyRole(['admin', 'co-admin']);
        if (!$isAdmin && (int) $this->asesmen->user_id !== (int) auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke formulir APL-02 ini.');
        }

        $this->schema_id = $this->asesmen->schema_id;
        $this->rekomendasi_asesi = $this->asesmen->rekomendasi_asesi;
        $this->isLockedByAsesor = !is_null($this->asesmen->tgl_asesor_setuju);

        // Load existing selections
        foreach ($this->asesmen->detailKuks as $detail) {
            $this->pilihanKuk[$detail->kriteria_unjuk_kerja_id] = $detail->status_kompeten;
            $this->buktiKuk[$detail->kriteria_unjuk_kerja_id] = $detail->bukti_pendukung;
        }
    }



    public function simpan()
    {
        if ($this->isLockedByAsesor) {
            $this->dispatch('toast-error', message: 'APL-02 sudah ditinjau asesor dan tidak dapat diubah lagi.');
            return;
        }

        // Save to detail kuks
        foreach ($this->pilihanKuk as $kuk_id => $status) {
            if ($status) {
                AsesmenDetailKuk::updateOrCreate(
                    [
                        'asesmen_id' => $this->asesmen_id,
                        'kriteria_unjuk_kerja_id' => $kuk_id
                    ],
                    [
                        'status_kompeten' => $status,
                        'bukti_pendukung' => $this->buktiKuk[$kuk_id] ?? null,
                    ]
                );
            }
        }

        // Simpan field tambahan ke asesmens table (APL-02 persetujuan)
        $this->asesmen->update([
            'status' => 'berjalan',
            'rekomendasi_asesi' => $this->rekomendasi_asesi,
            'tgl_asesi_setuju' => now(), // Automatically set timestamp when asesi submits
        ]);
        $this->asesmen->refresh();

        $this->isSaved = true;
        
        // Dispatch browser event to show toast
        $this->dispatch('toast-success', message: 'Formulir APL-02 Berhasil Disimpan!');
    }

    public function render()
    {
        return view('livewire.asesmen.asesmen-form', [
            'units' => $this->asesmen->schema->unitKompetensis
        ])->extends('layouts.admin.main')->section('content');
    }
}
