<?php

namespace App\Http\Controllers;

use App\Models\FbAds;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class FbAdsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fbAds = FbAds::orderBy('created_at', 'desc');

        // Menggunakan DataTables untuk server-side processing
        if (request()->ajax()) {
            return DataTables::of($fbAds)
                ->addIndexColumn() // Menambahkan nomor urut otomatis
                ->addColumn('action', function($row) {
                    // Kolom aksi: Edit, Hapus, Show
                    return '
                        <a href="' . route('fbAds.edit', $row->id) . '" class="btn btn-warning btn-sm">Edit</a>
                        <button type="button" onclick="deletePost(' . $row->id . ')" class="btn btn-danger btn-sm">Delete</button>
                        <a href="' . route('page.meta', ['link' => $row->link]) . '" class="btn btn-info">Show</a>
                    ';
                })
                ->editColumn('image', function($row) {
                    // Menampilkan gambar jika ada
                    return $row->image ? '<img src="' . asset('storage/'.$row->image) . '" width="50">' : 'No Image';
                })
                ->rawColumns(['action', 'image']) // Mengaktifkan HTML pada kolom aksi dan gambar
                ->make(true);  // Mengembalikan response dalam format JSON
        }

        // Jika bukan AJAX, tampilkan halaman biasa
        return view('fbAds.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('fbAds.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data yang diterima dari form
        $validatedData = $request->validate([
            'title' => 'required',
            'price' => 'required|numeric|min:500000',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2084', // Validasi untuk file gambar
            'link' => 'required|unique:fb_ads,link|string|max:255',
        ]);

        // Menyimpan gambar yang diupload
        $imagePath = $request->file('image')->storeAs('public/fbadds', uniqid() . '.' . $request->file('image')->getClientOriginalExtension());

        // Membuat record FbAds
        FbAds::create([
            'title' => $validatedData['title'],
            'price' => $validatedData['price'],
            'image' => basename($imagePath),
            'link' => $validatedData['link'],
        ]);

        return redirect()->route('fbAds.index')->with('success', 'Program berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(FbAds $fbAd)
    {
        return view('layouts.meta.fb_ads', compact('fbAd'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FbAds $fbAd)
    {
        return view('fbAds.edit', compact('fbAd'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FbAds $fbAd)
    {
        // Validasi data yang diterima dari form
        $validatedData = $request->validate([
            'title' => 'required',
            'price' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
            'link' => 'required|unique:fb_ads,link,' . $fbAd->id . '|string|max:255',
        ]);

        // Jika ada gambar baru yang diupload
        if ($request->hasFile('image')) {
            // Menghapus gambar lama jika ada
            if (Storage::exists('public/fbadds/' . $fbAd->image)) {
                Storage::delete('public/fbadds/' . $fbAd->image);
            }

            // Menyimpan gambar baru
            $imagePath = $request->file('image')->storeAs('public/fbadds', uniqid() . '.' . $request->file('image')->getClientOriginalExtension());
            $fbAd->image = basename($imagePath); // Mengupdate path gambar di database
        }

        // Memperbarui data FbAd
        $fbAd->update([
            'title' => $validatedData['title'],
            'price' => $validatedData['price'],
            'link' => $validatedData['link'],
        ]);

        return redirect()->route('fbAds.index')->with('success', 'Program berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FbAds $fbAd)
    {
        // Menghapus gambar dari storage
        if (Storage::exists('public/fbadds/' . $fbAd->image)) {
            Storage::delete('public/fbadds/' . $fbAd->image);
        }

        // Menghapus record FbAd
        $fbAd->delete();

        return redirect()->route('fbAds.index')->with('success', 'Program berhasil dihapus');
    }
}
