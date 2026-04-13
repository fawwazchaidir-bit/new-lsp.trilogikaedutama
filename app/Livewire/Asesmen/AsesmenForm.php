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
    public $rekomendasi_asesi;
    
    // UI state
    public $isSaved = false;

    public function mount($asesmen_id)
    {
        $this->asesmen_id = $asesmen_id;
        $this->asesmen = Asesmen::with('schema.unitKompetensis.elemenKompetensis.kriteriaUnjukKerjas', 'detailKuks')->findOrFail($asesmen_id);
        $this->schema_id = $this->asesmen->schema_id;
        $this->rekomendasi_asesi = $this->asesmen->rekomendasi_asesi;

        // Load existing selections
        foreach ($this->asesmen->detailKuks as $detail) {
            $this->pilihanKuk[$detail->kriteria_unjuk_kerja_id] = $detail->status_kompeten;
        }
    }

    public function hitungRekomendasi()
    {
        // Simple logic: if any is BK, recommend "tidak_dilanjutkan", otherwise "dilanjutkan"
        // But users can override it, so we might just auto-select it if not set
        $hasBK = in_array('BK', $this->pilihanKuk);
        $this->rekomendasi_asesi = $hasBK ? 'tidak_dilanjutkan' : 'dilanjutkan';
    }

    public function simpan()
    {
        // Save to detail kuks
        foreach ($this->pilihanKuk as $kuk_id => $status) {
            if ($status) {
                AsesmenDetailKuk::updateOrCreate(
                    [
                        'asesmen_id' => $this->asesmen_id,
                        'kriteria_unjuk_kerja_id' => $kuk_id
                    ],
                    [
                        'status_kompeten' => $status
                    ]
                );
            }
        }

        // Simpan field tambahan ke asesmens table (APL-02 persetujuan)
        $this->asesmen->update([
            'rekomendasi_asesi' => $this->rekomendasi_asesi,
            'tgl_asesi_setuju' => now(), // Automatically set timestamp when asesi submits
        ]);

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
