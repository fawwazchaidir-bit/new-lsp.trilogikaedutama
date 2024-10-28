<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\PesanProgram;
use App\Models\Program;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Storage;
use Midtrans\Transaction;
use Midtrans\Config as MidtransConfig;
use Midtrans\CoreApi as MidtransCoreApi;

class PesanProgramController extends Controller
{
    private $index = 0;

    public function __construct(){
        MidtransConfig::$serverKey = env('MIDTRANS_SERVER_KEY');
        MidtransConfig::$isProduction = env('MIDTRANS_IS_PRODUCTION');
        MidtransConfig::$isSanitized = env('MIDTRANS_IS_SANITIZED');
        MidtransConfig::$is3ds = env('MIDTRANS_IS_3DS');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        if (request()->ajax()) {
            $this->index = 0; // Initialize the index counter

            $query = PesanProgram::with('program'); // Eager load the 'program' relation
            // Apply sorting (optional)
            $query->orderBy('created_at', 'desc'); // Example sorting by 'created_at'
            $data = $query->get(); // Execute the Eloquent query
            return datatables()->of($data)
                ->addColumn('DT_RowIndex', function ($row) {
                    return ++$this->index; // Increment the index
                })
                ->rawColumns(['created_at', 'status', 'program'])
                ->addColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->addColumn('status', function ($data) {
                    $dataCreatedAt = $data->created_at;
                        if ($data->status == 'canceled') {
                            return '<span class="badge bg-danger">canceled</span>';
                        }
                         elseif (($dataCreatedAt->diffInDays(Carbon::now()) >= 1 && $data->status == 'process_dp') || ($dataCreatedAt->diffInDays(Carbon::now()) >= 1 && $data->status == 'process_full')) {
                            return '<span class="badge text-bg-warning">need action</span>';
                        }

                         elseif ($data->status == 'paid_dp' || $data->status == 'dp') {
                            return '<span class="badge bg-success">paid dp</span>';
                        } elseif ($data->status == 'paid_full' || $data->status == 'full') {
                            return '<span class="badge bg-success">paid full</span>';
                        } else {
                            return '<span class="badge text-bg-warning">pending</span>';
                        }
                })
                // ->addColumn('status', function ($data) {

                //     try {
                //         // jika data ada di midtrans
                //         $status =  Transaction::status($data->order_id);
                //         if ($status->transaction_status == 'settlement') {
                //             return '<span class="badge bg-success">paid ' . $data->status . ' </span>';
                //         } elseif ($status->transaction_status == 'pending') {
                //             return '<span class="badge bg-warning">pending</span>';
                //         } else {
                //             return '<span class="badge bg-danger">unpaid</span>';
                //         }
                //     } catch (\Exception $e) {
                //         // jika data tidak ada di midtrans maka akan menggunakan status secara manual
                //         $dataCreatedAt = $data->created_at;
                //         if ($data->status == 'canceled') {
                //             return '<span class="badge bg-danger">canceled</span>';
                //         } elseif (($dataCreatedAt->diffInDays(Carbon::now()) >= 1 && $data->status == 'process_dp') || ($dataCreatedAt->diffInDays(Carbon::now()) >= 1 && $data->status == 'process_full')) {
                //             return '<span class="badge bg-danger">canceled</span>';
                //         } elseif ($data->status == 'paid_dp') {
                //             return '<span class="badge bg-success">paid dp</span>';
                //         } elseif ($data->status == 'paid_full') {
                //             return '<span class="badge bg-success">paid full</span>';
                //         } else {
                //             return '<span class="badge bg-warning">pending</span>';
                //         }
                //     }
                // })

                ->addColumn('action', function ($row) {
                    $button = '
                    <a href="' . route('pesan-program.show', $row->id) . '" class="btn icon btn-primary"><i class="bi bi-eye"></i></a>
                    <a href="' . route('pesan-program.edit', $row->id) . '" class="btn icon btn-success"><i class="bi bi-pencil"></i></a>
                    <a href="#" class="btn icon btn-danger" onclick="deletePost(' . $row->id . ')"><i class="bi bi-trash"></i></a>
                    ';
                    // <a href="#" onclick="updateStatus(' . $row->id . ')" class="btn icon ' . ($row->status == 'paid' ? 'btn-success' : 'btn-secondary') . ' updateStatusBtn" data-id="' . $row->id . '"><i class="bi ' . ($row->status == 'paid' ? 'bi-check-square' : 'bi-square') . '"></i></a>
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
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(PesanProgram $pesanProgram)
    {
        try{
            $midtransStatus =  Transaction::status($pesanProgram->order_id)->transaction_status;
        }catch (\Exception $e) {
            $midtransStatus = 'empty';
        }

        $program = Program::where('id', $pesanProgram->id_program)->first();
        return view('pesan_program.show', compact(['pesanProgram', 'program', 'midtransStatus']));
        // return json_encode($pesanProgram);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PesanProgram $pesanProgram)
    {


        // Check if tags relationship is not null
        // $tags = $pesanProgram->tags ? $pesanProgram->tags->pluck('name')->toArray() : [];
        // $tags = implode(',', $tags);

        try {
            $transaction =  Transaction::status($pesanProgram->order_id);
            $status = $transaction->transaction_status;
            // dd($transaction);
        } catch (\Exception $e) {
            $status = 'not found';
        }

        // dd($transaction->transaction_status);

        return view('pesan_program.edit', compact(['pesanProgram', 'status']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PesanProgram $pesanProgram)
    {
        // Validasi data
        $validatedData = $request->validate([
            'status' => 'required'
        ]);

        // Handle file image jika ada
        // if ($request->hasFile('image')) {
        //     $image = $request->file('image');
        //     if (file_exists(public_path('images/pesan_program/' . $pesanProgram->image))) {
        //         unlink(public_path('images/pesan_program/' . $pesanProgram->image));
        //     }
        //     $newImage = date('YmdHis') . '_' . $image->getClientOriginalName();
        //     $image->move(public_path('images/pesan_program'), $newImage);
        //     $validatedData['image'] = $newImage;
        // } else {
        //     $validatedData['image'] = $pesanProgram->image;
        // }

        // Update data program
        $pesanProgram->update($validatedData);

        // Sinkronisasi tags jika ada
        // if ($request->tags) {
        //     $tags = explode(',', $request->tags);
        //     $tags = collect($tags)->unique()->values()->all();
        //     $tagIds = [];
        //     foreach ($tags as $tag) {
        //         $tag = Tag::firstOrCreate(['name' => $tag]);
        //         $tagIds[] = $tag->id;
        //     }
        //     $pesanProgram->tags()->sync($tagIds);
        // }

        return redirect()->route('pesan-program.index')->with('success', 'Program berhasil diperbarui');
    }
    public function destroy(PesanProgram $pesanProgram)
    {
        $pesanProgram->delete();
        return redirect()->route('home')->with('success', 'Program berhasil di hapus');
    }
}
