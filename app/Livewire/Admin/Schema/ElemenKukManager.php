<?php

namespace App\Livewire\Admin\Schema;

use Livewire\Component;
use App\Models\UnitKompetensi;
use App\Models\ElemenKompetensi;
use App\Models\KriteriaUnjukKerja;

class ElemenKukManager extends Component
{
    public $unit;
    
    // Form Elemen
    public $elemen_judul = '';
    public $edit_elemen_id = null;

    // Form KUK
    public $kuk_pernyataan = '';
    public $active_elemen_id = null; // untuk form add KUK
    public $edit_kuk_id = null;

    protected $rules = [
        'elemen_judul' => 'required',
    ];

    public function mount($unitId)
    {
        $this->unit = UnitKompetensi::findOrFail($unitId);
    }

    public function render()
    {
        $elemens = ElemenKompetensi::with('kriteriaUnjukKerjas')
            ->where('unit_kompetensi_id', $this->unit->id)
            ->get();
            
        return view('livewire.admin.schema.elemen-kuk-manager', [
            'elemens' => $elemens
        ]);
    }

    // --- ELEMEN CRUD ---
    public function saveElemen()
    {
        $this->validate(['elemen_judul' => 'required|string|max:255']);
        
        if ($this->edit_elemen_id) {
            $elemen = ElemenKompetensi::find($this->edit_elemen_id);
            $elemen->update(['judul' => $this->elemen_judul]);
            $this->edit_elemen_id = null;
        } else {
            ElemenKompetensi::create([
                'unit_kompetensi_id' => $this->unit->id,
                'judul' => $this->elemen_judul
            ]);
        }
        
        $this->elemen_judul = '';
        $this->dispatch('close-modal', 'modal-elemen');
        $this->dispatch('notify', 'Elemen berhasil disimpan');
    }

    public function editElemen($id)
    {
        $elemen = ElemenKompetensi::find($id);
        $this->edit_elemen_id = $id;
        $this->elemen_judul = $elemen->judul;
        $this->dispatch('open-modal', 'modal-elemen');
    }

    public function deleteElemen($id)
    {
        ElemenKompetensi::find($id)->delete();
        $this->dispatch('notify', 'Elemen berhasil dihapus');
    }

    // --- KUK CRUD ---
    public function addKuk($elemenId)
    {
        $this->active_elemen_id = $elemenId;
        $this->edit_kuk_id = null;
        $this->kuk_pernyataan = '';
        $this->dispatch('open-modal', 'modal-kuk');
    }

    public function saveKuk()
    {
        $this->validate(['kuk_pernyataan' => 'required|string']);
        
        if ($this->edit_kuk_id) {
            $kuk = KriteriaUnjukKerja::find($this->edit_kuk_id);
            $kuk->update(['pernyataan' => $this->kuk_pernyataan]);
            $this->edit_kuk_id = null;
        } else {
            KriteriaUnjukKerja::create([
                'elemen_kompetensi_id' => $this->active_elemen_id,
                'pernyataan' => $this->kuk_pernyataan
            ]);
        }
        
        $this->kuk_pernyataan = '';
        $this->dispatch('close-modal', 'modal-kuk');
        $this->dispatch('notify', 'KUK berhasil disimpan');
    }

    public function editKuk($id)
    {
        $kuk = KriteriaUnjukKerja::find($id);
        $this->edit_kuk_id = $id;
        $this->active_elemen_id = $kuk->elemen_kompetensi_id;
        $this->kuk_pernyataan = $kuk->pernyataan;
        $this->dispatch('open-modal', 'modal-kuk');
    }

    public function deleteKuk($id)
    {
        KriteriaUnjukKerja::find($id)->delete();
        $this->dispatch('notify', 'KUK berhasil dihapus');
    }
}
