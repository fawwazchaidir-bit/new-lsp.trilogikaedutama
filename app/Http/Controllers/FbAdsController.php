<?php

namespace App\Http\Controllers;

use App\Models\FbAds;
use Illuminate\Http\Request;

class FbAdsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fbAds =  FbAds::orderBy('created_at', 'desc')->get();

        return view('fbAds.index', compact('fbAds'));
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
        $validatedData = $request->validate([
            'title' => 'required',
            'price' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:1024',
            'link' => 'required|unique:fb_ads,link|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = $file->getClientOriginalName();
            $filePath = public_path() . '/image/fbadds/';
            $file->move($filePath, $fileName);
        }

        FbAds::create([
            'title' => $validatedData['title'],
            'price' => $validatedData['price'],
            'image' => $fileName,
            'link' => $validatedData['link'],

        ]);

        return redirect()->route('fbAds.index')->with('success', 'Program berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show($link)
{
    $fbAd = FbAds::where('link', $link)->firstOrFail(); // Ambil data berdasarkan 'link'

    return view('layouts.meta.fb_ads', compact('fbAd')); // Kirim data ke view
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FbAds $fbAd)
    {
        // dd($fbAd);
        return view('fbAds.edit', compact('fbAd'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FbAds $fbAd)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'price' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
            'link' => 'required|unique:fb_ads,link|string|max:255',
        ]);

        // Inisialisasi nama file untuk gambar
        $fileName = $fbAd->image;

        // Jika ada file gambar baru yang diunggah
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = $file->getClientOriginalName();
            $filePath = public_path() . '/image/fbadds/';

            // Hapus gambar lama jika ada
            if (file_exists($filePath . $fbAd->image)) {
                unlink($filePath . $fbAd->image);
            }

            // Simpan gambar baru
            $file->move($filePath, $fileName);
        }

        // Update data FbAds
        $fbAd->update([
            'title' => $validatedData['title'],
            'price' => $validatedData['price'],
            'image' => $fileName,
            'link' => $validatedData['link'],
        ]);

        return redirect()->route('fbAds.index')->with('success', 'Program berhasil diperbarui');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FbAds $fbAds)
    {

        $filePath = public_path() . '/image/fbadds/' . $fbAds->image;

        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $fbAds->delete();

        return redirect()->route('fbAds.index')->with('success', 'Program berhasil dihapus');
    }
}
