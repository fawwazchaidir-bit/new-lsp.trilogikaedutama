<?php

namespace App\Http\Controllers;

use App\Models\DataSertifikasi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index()
    {
        $data = DataSertifikasi::where('user_id', auth()->user()->id)->first();
        if ($data->status ?? '' == 'diterima') {
            session()->flash('check', 'Anda sudah diterima oleh admin');
        }
        return view('dashboard2');
    }
}
