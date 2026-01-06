<?php

namespace App\Http\Controllers;

use App\Models\BuktiPersyaratan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuktiPersyaratanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function show(BuktiPersyaratan $buktiPersyaratan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BuktiPersyaratan $buktiPersyaratan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BuktiPersyaratan $buktiPersyaratan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BuktiPersyaratan $buktiPersyaratan)
    {
        //
    }

    public function lihat($id)
    {
        $bukti = BuktiPersyaratan::findOrFail($id);

        // Optional: pastikan user hanya buka miliknya sendiri
        if ($bukti->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$bukti->path || !Storage::disk('private')->exists($bukti->path)) {
            abort(404, 'File tidak ditemukan');
        }

        return response()->file(
            Storage::disk('private')->path($bukti->path)
        );
    }
}
