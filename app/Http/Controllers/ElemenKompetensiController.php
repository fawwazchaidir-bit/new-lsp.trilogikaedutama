<?php

namespace App\Http\Controllers;

use App\Models\UnitKompetensi;

class ElemenKompetensiController extends Controller
{
    /** Halaman elemen dan KUK satu unit; tambah/ubah/hapus ditangani ElemenKukManager. */
    public function index($unitId)
    {
        $unit = UnitKompetensi::findOrFail($unitId);

        return view('schema.elemenKom', compact('unit'));
    }
}
