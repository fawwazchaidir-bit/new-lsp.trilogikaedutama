<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\PesanProgram;
use App\Models\Program;
use App\Models\Tag;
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
        // dd(PesanProgram::with('program')->orderBy('created_at', 'desc')->get());
        if (request()->ajax()) {
            $this->index = 0; // Initialize the index counter
            // $data = PesanProgram::with('program')->orderBy('created_at', 'desc');
            $query = PesanProgram::with('program'); // Eager load the 'program' relation
            // Apply sorting (optional)
            $query->orderBy('created_at', 'desc'); // Example sorting by 'created_at'
            $data = $query->get(); // Execute the Eloquent query

            return datatables()->of($data)
                ->addColumn('DT_RowIndex', function ($row) {
                    return ++$this->index; // Increment the index
                })
                ->rawColumns(['created_at'])
                ->addColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->addColumn('action', function ($row) {
                    $button = '
                    <a href="#" onclick="updateStatus(' . $row->id . ')" class="btn icon ' . ($row->status == 'paid' ? 'btn-success' : 'btn-secondary') . ' updateStatusBtn" data-id="' . $row->id . '"><i class="bi ' . ($row->status == 'paid' ? 'bi-check-square' : 'bi-square') . '"></i></a>  
                    <a href="' . route('pesan-program.show', $row->id) . '" class="btn icon btn-primary"><i class="bi bi-eye"></i></a>   
                    <a href="' . route('pesan-program.show', $row->id) . '" class="btn icon btn-success"><i class="bi bi-pencil"></i></a>
                    <a href="#" class="btn icon btn-danger" onclick="deletePost(' . $row->id . ')"><i class="bi bi-trash"></i></a>
                       ';
                    //    <a href="#" class="btn icon btn-primary" data-bs-toggle="modal" data-bs-target="#modalShow"><i class="bi bi-people"></i></a>   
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

    }

    /**
     * Display the specified resource.
     */
    public function show(PesanProgram $pesanProgram)
    {
        // dd($pesanProgram);
        $program = Program::where('id', $pesanProgram->program)->first();
        return view('pesan_program.show', compact(['pesanProgram', 'program']));
        // return json_encode($pesanProgram);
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
    public function destroy(PesanProgram $pesanProgram)
    {
        $pesanProgram->delete();
        return redirect()->route('home')->with('success', 'Program berhasil di hapus');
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
    public function updateStatus(PesanProgram $pesanProgram)
    {
        $newStatus = $pesanProgram->status == 'unpaid' ? 'paid' : 'unpaid';
        $pesanProgram->update(['status' => $newStatus]);
        return response()->json(['message' => "Status updated to $newStatus"], 200);
    }
}
