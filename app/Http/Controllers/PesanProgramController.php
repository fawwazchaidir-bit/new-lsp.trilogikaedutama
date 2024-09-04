<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\PesanProgram;
use App\Models\Tag; // Assuming that 'PesanProgram' can also have tags like 'Article'
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Storage;

class PesanProgramController extends Controller
{
    private $index = 0;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $this->index = 0; // Initialize the index counter
            $data = PesanProgram::orderBy('created_at', 'desc');
            return datatables()->of($data)
                ->addColumn('DT_RowIndex', function () {
                    return ++$this->index; // Increment the index
                })
                ->addColumn('action', function ($row) {
                    $button = '<a href="' . route('pesan-program.edit', $row->id) . '" class="btn icon btn-success"><i class="bi bi-pencil"></i></a>
                        <a href="#" class="btn icon btn-danger" onclick="deletePost(' . $row->id . ')"><i class="bi bi-trash"></i></a>
                        <a href="javascript:void(0)" class="btn icon btn-primary updateStatusBtn" data-id="' . $row->id . '" id="btn-status"><i class="' . ($row->status == 'active' ? 'bi bi-eye' : 'bi bi-eye-slash') . '"></i></a>
                        <a href="#" class="btn icon btn-secondary btn-konfirmasi" data-id="' . $row->id . '" id="btn-konfirmasi"><i class="bi bi-check"></i></a>';
                    return new HtmlString($button);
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
        return view('pesan_program.add_program');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'no_hp' => 'required|numeric|max:9999999999999',
            'tempat_lahir' => 'required|string|max:255',
            'tgl_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:pria,perempuan',
            'profesi' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'alamat_ktp' => 'required|string',
            'alamat_domisili' => 'required|string',
            'pendidikan' => 'required|in:SMA,D3,S1/D4,S2,S3',
            'nama_sekolah' => 'required|string|max:255',
        ]);

        // Simpan data ke database
        // Contoh: Program::create($validated);

        return redirect()->route('some.route')->with('success', 'Data berhasil disimpan!');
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
        // Check if tags relationship is not null
        $tags = $pesanProgram->tags ? $pesanProgram->tags->pluck('name')->toArray() : [];
        $tags = implode(',', $tags);

        return view('pesan_program.edit_pesan_program', compact(['pesanProgram']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PesanProgram $pesanProgram)
    {
        // Validasi data
        $validatedData = $request->validate([
            'title' => 'required|min:5',
            'content' => 'required|min:10',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle file image jika ada
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            if (file_exists(public_path('images/pesan_program/' . $pesanProgram->image))) {
                unlink(public_path('images/pesan_program/' . $pesanProgram->image));
            }
            $newImage = date('YmdHis') . '_' . $image->getClientOriginalName();
            $image->move(public_path('images/pesan_program'), $newImage);
            $validatedData['image'] = $newImage;
        } else {
            $validatedData['image'] = $pesanProgram->image;
        }

        // Update data program
        $pesanProgram->update($validatedData);

        // Sinkronisasi tags jika ada
        if ($request->tags) {
            $tags = explode(',', $request->tags);
            $tags = collect($tags)->unique()->values()->all();
            $tagIds = [];
            foreach ($tags as $tag) {
                $tag = Tag::firstOrCreate(['name' => $tag]);
                $tagIds[] = $tag->id;
            }
            $pesanProgram->tags()->sync($tagIds);
        }

        return redirect()->route('pesan_program.index')->with('success', 'Program berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy($id)
    // {
    //     try {
    //         // Menggunakan model PesanProgram yang benar
    //         $pesanProgram = PesanProgram::findOrFail($id);

    //         // Hapus data
    //         $pesanProgram->delete();

    //         return response()->json(['success' => 'Data berhasil dihapus.']);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => 'Terjadi kesalahan saat menghapus data.'], 500);
    //     }
    // }
    // public function destroy($id): RedirectResponse
    // {
    //     //get post by ID
    //     $id = PesanProgram::findOrFail($id);

    //     //delete image
    //     Storage::delete('public/posts/'. $post->image);

    //     //delete post
    //     $post->delete();

    //     //redirect to index
    //     return redirect()->route('posts.index')->with(['success' => 'Data Berhasil Dihapus!']);
    // }

    /**
     * Update the status of the specified resource.
     */
    // public function updateStatus(PesanProgram $pesanProgram)
    // {
    //     $newStatus = $pesanProgram->status == 'active' ? 'inactive' : 'active';
    //     $pesanProgram->update(['status' => $newStatus]);
    //     return response()->json(['message' => "Status updated to $newStatus"], 200);
    // }
}
