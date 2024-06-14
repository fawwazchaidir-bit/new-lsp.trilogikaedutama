<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datas = Partner::orderBy('created_at')->get();
        return view('partner.index', compact('datas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('partner.add_partner');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'title'   => 'required',
        'image'   => 'required|image|mimes:jpeg,jpg,png,gif,svg|max:2048',
        'slug'    => 'required',
        'content' => 'required'
    ]);

    $image = $request->file('image');
    $imagePath = $image->store('partner', 'public');
    $imageName = basename($imagePath);

    Partner::create([
        'title'   => $request->title,
        'image'   => $imageName,
        'slug'    => $request->slug,
        'content' => $request->content,
    ]);

    return redirect()->route('partner.index')->with('success', 'Partner berhasil ditambahkan');
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Partner $partner)
    {
        return view('partner.edit_partner', compact('partner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Partner $partner): RedirectResponse
    {
        $request->validate([
            'title'   => 'required',
            'image'   => 'sometimes|image|mimes:jpeg,jpg,png,gif,svg|max:2048',
            'slug'    => 'required',
            'content' => 'required'
        ]);

        if ($request->hasFile('image')) {
            if ($partner->image) {
                Storage::disk('public')->delete('partner/' . $partner->image);
            }
            $imagePath = $request->file('image')->store('partner', 'public');
            $partner->image = basename($imagePath);
        }

        $partner->update([
            'title'   => $request->input('title'),
            'slug'    => $request->input('slug'),
            'content' => $request->input('content'),
            'image'   => $partner->image ?? $partner->image
        ]);

        return redirect()->route('partner.index')->with('success', 'Data Berhasil Diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partner $partner): RedirectResponse
    {
        if ($partner->image) {
            Storage::disk('public')->delete('partner/' . $partner->image);
        }

        $partner->delete();

        return redirect()->back()->with('success', 'Partner berhasil dihapus');
    }
}
