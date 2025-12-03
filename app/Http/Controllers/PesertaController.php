<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;

class PesertaController extends Controller
{

    public function index()
    {
        // Simple query dengan pagination Laravel
        $pesertas = Peserta::orderBy('created_at', 'desc')->paginate(10);

        return view('peserta.index', compact('pesertas'));
    }
}
