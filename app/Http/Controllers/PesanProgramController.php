<?php

namespace App\Http\Controllers;

use App\Exports\PesanProgramExport;
use App\Models\PesanProgram;
use App\Models\Program;
use App\Models\Tag;
use App\Models\Peserta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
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
            $query = PesanProgram::with(['program', 'schedule']); // Eager load program and schedule relations

            // Apply sorting (optional)
            $query->orderBy('created_at', 'desc'); // Example sorting by 'created_at'
            $data = $query->get(); // Execute the Eloquent query
            return datatables()->of($data)
                ->addColumn('DT_RowIndex', function ($row) {
                    return ++$this->index; // Increment the index
                })
                ->addColumn('program.title', function ($data) {
                    return $data->program ? $data->program->title : '<span class="text-muted">(Program terhapus)</span>';
                })
                ->addColumn('jadwal', function ($data) {
                    if ($data->schedule) {
                        $start = \Carbon\Carbon::parse($data->schedule->start_time)->translatedFormat('d M Y');
                        $end = \Carbon\Carbon::parse($data->schedule->end_time)->translatedFormat('d M Y');
                        return '<span class="badge bg-info text-dark">' . $start . ' - ' . $end . '</span>';
                    }
                    return '<span class="text-muted">-</span>';
                })
                ->rawColumns(['created_at', 'status', 'program.title', 'jadwal'])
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
                

                ->addColumn('action', function ($row) {
                    $button = '
                    <div class="btn-group" role="group" aria-label="Actions">
                        <a href="' . route('pesan-program.show', $row->id) . '" class="btn icon btn-primary"><i class="bi bi-eye"></i></a>
                        <a href="' . route('pesan-program.edit', $row->id) . '" class="btn icon btn-warning"><i class="bi bi-pencil"></i></a>';
                    
                    // Tombol delete hanya untuk super-admin
                    if (auth()->user()->hasRole('super-admin')) {
                        $button .= '<a href="#" class="btn icon btn-danger" onclick="deletePost(' . $row->id . ')"><i class="bi bi-trash"></i></a>';
                    }
                    
                    $button .= '<a href="#" class="btn icon btn-info export-to-peserta" data-id="' . $row->id . '" title="Export to Peserta"><i class="bi bi-person-plus"></i></a>
                    </div>
                    ';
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
        // Eager load schedule relationship
        $pesanProgram->load('schedule');
        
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
        // Hanya super-admin yang boleh menghapus data pendaftaran
        if (!auth()->user()->hasRole('super-admin')) {
            return redirect()->route('pesan-program.index')
                ->with('error', 'Anda tidak memiliki izin untuk menghapus data pendaftaran.');
        }
        
        $pesanProgram->delete();
        return redirect()->route('home')->with('success', 'Program berhasil di hapus');
    }

    public function export(Request $request){

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        // $data = PesanProgram::with('program')
        // ->whereBetween('created_at', [$startDate, $endDate])
        // ->get();
        // dd($data);
        // $request->validate([
        //     'start_date' => 'required|date',
        //     'end_date' => 'required|date|after_or_equal:start_date',
        // ]);
        $date = $startDate.'_'.$endDate;

        return Excel::download(new PesanProgramExport($startDate, $endDate), 'pesan_program'.$date.'.xlsx');
    }

    /**
     * Export a single pendaftar (PesanProgram) to Peserta table.
     */
    public function exportToPeserta(PesanProgram $pesanProgram)
    {
        try {
            // Map jenis_kelamin to enum values 'L' or 'P'
            $jkRaw = strtolower(trim((string) $pesanProgram->jenis_kelamin));
            $jk = null;
            if (in_array($jkRaw, ['l', 'laki', 'laki-laki', 'male', 'm'])) {
                $jk = 'L';
            } elseif (in_array($jkRaw, ['p', 'perempuan', 'perempuan', 'female', 'f'])) {
                $jk = 'P';
            }

            // Normalize tanggal_lahir to Y-m-d or null
            $tanggal = null;
            if (!empty($pesanProgram->tgl_lahir)) {
                try {
                    $tanggal = \Carbon\Carbon::parse($pesanProgram->tgl_lahir)->toDateString();
                } catch (\Exception $e) {
                    $tanggal = null;
                }
            }

            $data = [
                'nama' => $pesanProgram->nama,
                'email' => $pesanProgram->email,
                'telepon' => $pesanProgram->no_hp,
                'tanggal_lahir' => $tanggal,
                'tempat_lahir' => $pesanProgram->tempat_lahir,
                'jenis_kelamin' => $jk,
                'pendidikan' => $pesanProgram->pendidikan,
                'nama_sekolah' => $pesanProgram->nama_sekolah,
                'alamat' => $pesanProgram->alamat_domisili ?? $pesanProgram->alamat_ktp ?? '',
                'status' => 'active', // Default status untuk peserta yang diexport dari pendaftaran
                'program_id' => $pesanProgram->id_program, // Menyimpan ID program dari pendaftaran
            ];

            // Prevent duplicate peserta by email or telepon
            $existsQuery = Peserta::query();
            if (!empty($data['email'])) {
                $existsQuery->orWhere('email', $data['email']);
            }
            if (!empty($data['telepon'])) {
                $existsQuery->orWhere('telepon', $data['telepon']);
            }

            $existing = $existsQuery->first();
            if ($existing) {
                return response()->json(["success" => false, "message" => "Peserta sudah ada dengan email/telepon yang sama.", "peserta" => $existing], 409);
            }

            $peserta = Peserta::create($data);

            return response()->json(["success" => true, "message" => "Data berhasil diexport ke peserta", "peserta" => $peserta]);
        } catch (\Exception $e) {
            return response()->json(["success" => false, "message" => "Gagal export: " . $e->getMessage()], 500);
        }
    }

    
}
