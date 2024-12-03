<?php

namespace App\Http\Controllers;

use App\Models\FbAds;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FbAdsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fbAds = FbAds::orderBy('created_at', 'desc')->get();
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
            'price' => 'required|numeric|min:500000',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:1024',
            'link' => 'required|unique:fb_ads,link|string|max:255',
        ]);

        // Handle the image upload
        $imagePath = $request->file('image')->storeAs('public/fbadds', uniqid() . '.' . $request->file('image')->getClientOriginalExtension());

        // Create the FbAd record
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
        $validatedData = $request->validate([
            'title' => 'required',
            'price' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
            'link' => 'required|unique:fb_ads,link,' . $fbAd->id . '|string|max:255',
        ]);

        // Update image if a new one is uploaded
        if ($request->hasFile('image')) {
            // Delete old image from storage
            if (Storage::exists('public/fbadds/' . $fbAd->image)) {
                Storage::delete('public/fbadds/' . $fbAd->image);
            }

            // Store new image
            $imagePath = $request->file('image')->storeAs('public/fbadds', uniqid() . '.' . $request->file('image')->getClientOriginalExtension());
            $fbAd->image = basename($imagePath);
        }

        // Update FbAd data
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
        // Delete the image from storage
        if (Storage::exists('public/fbadds/' . $fbAd->image)) {
            Storage::delete('public/fbadds/' . $fbAd->image);
        }

        // Delete the FbAd record
        $fbAd->delete();

        return redirect()->route('fbAds.index')->with('success', 'Program berhasil dihapus');
    }
}
