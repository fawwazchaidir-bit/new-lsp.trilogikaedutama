<?php

namespace App\Http\Controllers;

use App\Models\PesanProgram;
use Illuminate\Http\Request;

class PesanProgramController extends Controller
{
    private $index= 0;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      
        if (request()->ajax()) {
              $index = 0;
            $data = PesanProgram::orderBy('created_at','desc');
            return datatables()->of($data)
            ->addColumn('DT_RowIndex', function ($row) {
                // Menghitung nomor urut secara manual
                return ++$this->index;
            })
            ->make(true);
        }
        return view('pesan_program.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(PesanProgram $pesanProgram)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PesanProgram $pesanProgram)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PesanProgram $pesanProgram)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PesanProgram $pesanProgram)
    {
        //
    }
}
