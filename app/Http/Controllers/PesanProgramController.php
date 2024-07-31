<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\PesanProgram;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;

class PesanProgramController extends Controller
{
    private $index = 0;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $index = 0;
            $data = PesanProgram::orderBy('created_at', 'desc');
            return datatables()->of($data)
                ->addColumn('DT_RowIndex', function ($row) {
                    // Menghitung nomor urut secara manual
                    return ++$this->index;
                })
                ->addColumn('action', function ($row) {
                    $button = '<a href="' . route('pesan-program.edit', $row->id) . '" class="btn icon btn-success"><i class="bi bi-pencil"></i></a>
                        <a href="#" class="btn icon btn-danger" onclick="deletePost(' . $row->id . ')"><i class="bi bi-trash"></i></a>
                        <a href="javascript:void(0)" class="btn icon btn-primary updateStatusBtn" data-id="' . $row->id . '" id="btn-status"><i class="'.($row->status == 'active' ? 'bi bi-eye':'bi bi-eye-slash').'"></i></a>
                        <a href="#" class="btn icon btn-secondary btn-konfirmasi" data-id="' . $row->id . '" id="btn-konfirmasi"><i class="bi bi-check"></i></a>';
                    return new HtmlString($button);
                })
                ->make(true);
        }
        return view('pesan_program.index');
    }

    // ... methods lainnya tetap sama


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
        return response()->json([
            'data' => $pesanProgram,
            'success' => true,
            'message' => 'Success',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PesanProgram $pesanProgram)
    {
        return response()->json([
            'data' => $pesanProgram,
            'success' => true,
            'message' => 'Success',
        ]);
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

    public function updateStatus(PesanProgram $pesanProgram) {
        $newStatus = $pesanProgram->status == 'active' ? 'inactive' : 'active';
        $pesanProgram->update(['status' => $newStatus]);
        return response()->json(['message' => "status update to $newStatus"], 200);
    }
}
