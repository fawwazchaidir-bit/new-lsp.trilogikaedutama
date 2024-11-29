<?php

namespace App\Http\Controllers;

use App\Models\FbMessage;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;

class FbMessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(request()->ajax()){
            $this->index = 0;
            $data = FbMessage::orderBy("created_at","desc")->get();
            return datatables()->of($data)
            ->addColumn("DT_RowIndex", function ($data) {
                return ++$this->index;
            })
                ->addColumn('created_at', function ($data) {
            })
            ->addColumn('action', function ($row) {
                $button = '
                <div class="btn-group">
                <a href="https://wa.me/'.$row->no_tlp.'" class="btn icon btn-success"><i class="bi bi-whatsapp"></i></a>';
                if ($row->status == 'uncheck') {
                    $button .= '<a href="#" class="btn icon btn-secondary btn-status" data-id=' . $row->id . '><i class="bi bi-x-circle"></i></a>';
                } else {
                    $button .= '<a href="#" class="btn icon btn-primary btn-status" data-id=' . $row->id . '><i class="bi bi-check-circle"></i></a>';
                }
                $button .= '<a href="#" class="btn icon btn-danger" onclick="deletePost(' . $row->id . ')"><i class="bi bi-trash"></i></a>
                </div>';
                return new HtmlString($button);
            })
            ->make(true);
        }

        return view("fbMessage.index");
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(FbMessage $fbMessage)
    {
        $data = FbMessage::with("fbads")->get();
        dd($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FbMessage $fbMessage)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FbMessage $fbMessage)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FbMessage $fbMessage)
    {
        $fbMessage->delete();
        return redirect()->back()->with('success', 'Pesan berhasil di hapus');
    }

    public function updateStatus($id){
        $fbMessage = FbMessage::find($id);
        // dd($data);
        if ($fbMessage->status == "check") {
            $fbMessage->update([
                "status" => "uncheck"
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil di update'
            ]);
        }else{
            $fbMessage->update([
                "status" => "check"
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil di update'
            ]);
        }
    }
}
