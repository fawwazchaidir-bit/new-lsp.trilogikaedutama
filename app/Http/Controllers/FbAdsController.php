<?php

namespace App\Http\Controllers;

use App\Models\FbAds;
use App\Models\Pixel;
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
            ->addIndexColumn()
            ->addColumn('action', function($row) {
                return '
                    <a href="' . route('fbAds.edit', $row->id) . '" class="btn btn-warning btn-sm">Edit</a>
                    <button type="button" onclick="deletePost(' . $row->id . ')" class="btn btn-danger btn-sm">Delete</button>
                    <a href="' . route('page.meta', ['link' => $row->link]) . '" class="btn btn-info">Show</a>
                ';
            })
            ->addColumn('image', function($row) {
                return '<img src="' . asset('storage/fbadds/' . $row->image) . '" width="100" height="100" alt="Image">';
            })
            ->addColumn('pixel_id', function($row) {
                return $row->pixel_id;
            })
            ->rawColumns(['action', 'image']) // pastikan kolom image dirender sebagai HTML
            ->make(true);
    }

    return view('fbAds.index');
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil daftar pixel untuk dropdown
        $pixels = Pixel::all();
        return view('fbAds.create', compact('pixels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data yang diterima dari form
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2084',
            'link' => 'required|unique:fb_ads,link|string|max:255',
    //         'pixel_id' => ['required',
    // 'numeric',
    // 'digits_between:13,16', // Pixel ID biasanya antara 13-16 digit
    // 'exists:pixels,pixel_id'],
        ]);

        // Menyimpan gambar yang diupload
        $imagePath = $request->file('image')->storeAs('public/fbadds', uniqid() . '.' . $request->file('image')->getClientOriginalExtension());


        // Membuat record FbAds
        $fbAd = FbAds::create([
            'title' => $validatedData['title'],
            'price' => $validatedData['price'],
            'image' => basename($imagePath),
            'link' => $validatedData['link'],
            // 'pixel_id' => $validatedData['pixel_id'],
        ]);

        return redirect()->route('fbAds.index')->with('success', 'Iklan Facebook berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FbAds $fbAd)
    {
        // Ambil daftar pixel untuk dropdown
        $pixels = Pixel::all();
        return view('fbAds.edit', compact('fbAd', 'pixels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FbAds $fbAd)
{
    // Validasi data yang diterima dari form
    $validatedData = $request->validate([
        'title' => 'required|string|max:255',
        'price' => 'required|numeric',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
        'link' => 'required|unique:fb_ads,link,' . $fbAd->id . '|string|max:255',
        // 'pixel_id' => 'required|exists:pixels,pixel_id', // Pastikan pixel_id valid
    ]);

    // Jika ada gambar baru yang diupload
    if ($request->hasFile('image')) {
        // Menghapus gambar lama jika ada
        if (Storage::exists('public/fbadds/' . $fbAd->image)) {
            Storage::delete('public/fbadds/' . $fbAd->image);
        }

        // Menyimpan gambar baru
        $imagePath = $request->file('image')->storeAs('public/fbadds', uniqid() . '.' . $request->file('image')->getClientOriginalExtension());
        $fbAd->image = basename($imagePath);
    }

    // Memperbarui data FbAd
    $fbAd->update([
        'title' => $validatedData['title'],
        'price' => $validatedData['price'],
        'link' => $validatedData['link'],
        // 'pixel_id' => $validatedData['pixel_id'],
        'image' => $fbAd->image,
    ]);

    // Mengirimkan pesan flash untuk sukses
    return redirect()->route('fbAds.index')->with('success', 'Iklan Facebook berhasil diperbarui');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FbAds $fbAd)
{
    try {
        // Menghapus gambar dari storage
        if (Storage::exists('public/fbadds/' . $fbAd->image)) {
            Storage::delete('public/fbadds/' . $fbAd->image);
        }

        // Menghapus record FbAd
        $fbAd->delete();

        // Mengembalikan response dengan status sukses
        return response()->json(['status' => 'success', 'message' => 'Iklan Facebook berhasil dihapus']);
    } catch (\Exception $e) {
        // Menangani error jika ada masalah
        return response()->json(['status' => 'error', 'message' => 'Terjadi kesalahan saat menghapus data']);
    }
}

}
