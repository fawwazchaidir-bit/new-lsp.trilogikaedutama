<?php

namespace App\Http\Controllers;


use App\Models\FbAds;
use App\Models\Program;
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
                ->addColumn('action', function ($row) {
                    return '
                        <a href="' . route('fbAds.edit', $row->id) . '" class="btn btn-primary"><i class="bi bi-pencil"></i></a>
                        <a href="' . route('page.meta', ['link' => $row->link]) . '" class="btn btn-primary" target="_blank"><i class="bi bi-eye"></i></a>
                        <button type="button" onclick="deletePost(' . $row->id . ')" class="btn btn-danger"><i class="bi bi-trash"></i></button>
                    ';
                })
                ->addColumn('image', function ($row) {
                    return '
                    <img src="' . asset('storage/fbadds/' . $row->image) . '"
                         class="img-thumbnail rounded"
                         style="max-width: 100px; height: auto;"
                         alt="Ad Image"
                         onclick="showFullImage(this.src)"
                         role="button">';
                })
                ->addColumn('pixels', function ($row) {
                    return $row->pixels; // Menampilkan pixel_id yang disimpan di kolom pixels
                })
                ->rawColumns(['action', 'image']) // pastikan kolom image dirender sebagai HTML
                ->make(true);
        }

        return view('fbAds.index');
    }


    public function showByPixel($pixelId)
    {
        // Ambil data iklan berdasarkan pixel_id
        $data = FbAds::where('pixels', $pixelId)->first();

        if (!$data) {
            abort(404, 'Data iklan tidak ditemukan');
        }

        // Ambil program terkait
        $program = Program::find($data->program_id);

        return view('fbAds.show', compact('data', 'program'));
    }

    public function programSlug($slug)
    {
        $program = Program::where('slug', $slug)->firstOrFail();
        return view('show_program', compact('program'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programs = Program::all(); // Ambil semua program dari database
        return view('fbAds.create', compact('programs'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $date = str_replace([' ', '-', ':'], '', date('Y-m-d_H:i:s', time()));

        // Validasi data yang diterima dari form
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'program_id' => 'required|exists:programs,id', // Validasi program_id
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2084',
            'link' => 'required|unique:fb_ads,link|string|max:255',
            'pixels' => 'required|string|max:16',
        ]);

        // Menyimpan gambar yang diupload
        if($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = $date. '_' . $file->getClientOriginalName();
            $filePath = public_path() . '/image/fbadds/';
            $file->move($filePath, $fileName);
        }

        // Menyimpan gambar yang diupload
        // $imagePath = $request->file('image')->storeAs('public/fbadds', uniqid() . '.' . $request->file('image')->getClientOriginalExtension());

        // Membuat record FbAd
        $fbAd = FbAds::create([
            'title' => $validatedData['title'],
            'program_id' => $validatedData['program_id'],
            'price' => $validatedData['price'],
            'image' => $fileName,
            'link' => $validatedData['link'],
            'pixels' => $validatedData['pixels'], // Menyimpan pixel_id
        ]);

        return redirect()->route('fbAds.index')->with('success', 'Iklan Facebook berhasil ditambahkan');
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
        $date = str_replace([' ', '-', ':'], '', date('Y-m-d_H:i:s', time()));
        $fileName = $fbAd->image;
        // Validasi data yang diterima dari form
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
            'link' => 'required|unique:fb_ads,link,' . $fbAd->id . '|string|max:255',
            'pixels' => 'required|string|max:16', // Validasi pixels dengan panjang 16 karakter
        ]);

        // dd(file_exists(public_path() . '/image/fbadds/' . $fbAd->image));
        // Jika ada gambar baru yang diupload
        if ($request->hasFile('image')) {
            // Menghapus gambar lama jika ada
            if (file_exists(public_path() . '/image/fbadds/' . $fbAd->image)) {
                unlink(public_path('image/fbadds/' . $fbAd->image));
            }

            // Menyimpan gambar baru
            $file = $request->file('image');
            $fileName = $date. '_' . $file->getClientOriginalName();
            $filePath = public_path() . '/image/fbadds/';
            $file->move($filePath, $fileName);
        }

        // Memperbarui data FbAd
        $fbAd->update([
            'title' => $validatedData['title'],
            'price' => $validatedData['price'],
            'link' => $validatedData['link'],
            'pixels' => $validatedData['pixels'], // Memperbarui pixel_id
            'image' => $fileName,
        ]);

        return redirect()->route('fbAds.index')->with('success', 'Iklan Facebook berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FbAds $fbAd)
    {
        try {
            // Menghapus gambar dari storage
            if (Storage::exists('public/image/fbadds/' . $fbAd->image)) {
                Storage::delete('public/image/fbadds/' . $fbAd->image);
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
