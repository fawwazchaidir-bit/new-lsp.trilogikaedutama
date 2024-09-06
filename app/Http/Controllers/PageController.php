<?php

namespace App\Http\Controllers;

use App\Models\PesanProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Card;
use App\Models\Program;
use App\Models\Article;
use App\Models\Course;
use App\Models\Portofolio;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Symfony\Contracts\Service\Attribute\Required;

class PageController extends Controller
{
    //
    protected $courses;
    public function __construct()
    {
        $this->courses = Course::orderBy('created_at', 'desc')->where('status', 'active')->take(6)->get();
        View::share('courses', $this->courses);
    }
    public function home()
    {
        $cards = Card::all();
        $programs = Program::orderBy('created_at', 'desc')->take(6)->get();
        $articles = Article::orderBy('created_at', 'desc')->take(6)->get();
        $portofolios = Portofolio::orderBy('created_at', 'desc')->take(3)->get();

        // dd($article);
        return view('home', compact(['cards', 'programs', 'articles', 'portofolios']));
    }

    public function contact()
    {
        return view('contact_us');
    }

    public function list_portofolio()
    {
        $portofolios = Portofolio::orderBy('created_at', 'desc')->paginate(12);
        return view('list_portofolio', compact('portofolios'));
    }
    public function show_portofolio($id)
    {
        $portofolio = Portofolio::find($id);
        return view('show_portofolio', compact('portofolio'));
    }
    public function programs()
    {
        $programs = Program::orderByDesc('created_at')->paginate(6);
        $ads = Program::inRandomOrder()->first();
        // dd($programs);
        return view('programs', compact(['programs', 'ads']));
    }
    public function articles()
    {
        $articles = Article::orderBy('created_at', 'desc')->paginate(6);
        return view('articles', compact('articles'));
    }

    public function visiMisi()
    {
        return view('visi_misi');
    }

    public function mendaftarProgram($link)
    {
        $program = Program::where('link', $link)->first();
        return view('pesan_program', compact('program'));
    }

    public function pesanProgram($slug)
    {
        $program = Program::where('slug', $slug)->firstOrFail();
        return view('pesan_program', compact('program'));
    }

    public function pesanProgramStore(Request $request)
    {
        // dd($request->all());
        $validate = $request->validate([
            'nama' => 'required',
            'email' => 'required',
            'no_hp' => 'required',
            'tempat_lahir' => 'required',
            'tgl_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'profesi' => 'required',
            'instansi' => 'required',
            'alamat_ktp' => 'required',
            'alamat_domisili' => 'required',
            'pendidikan' => 'required',
            'nama_sekolah' => 'required',
            'program' => 'required',
            'harga' => 'required',
            // 'alamat' => 'required',
        ]);
        $pesan = PesanProgram::create($validate);
        $idBaru = $pesan->id;
        // $program = Program::where('id', $request->program)->firstOrFail();
        return redirect()->route('pay.program', $idBaru)->with([
            'success' => 'pendaftaran program ' . $request->program . ' berhasil dikirim',
            // 'id_pesan' => $idBaru,
            // 'harga' => $request->harga
        ]);
    }

    public function payProgram(PesanProgram $pesanProgram)
    {
        // dd($pesanProgram);
        $program = Program::where('id', $pesanProgram->program)->first();
        return view('pay_program', compact(['pesanProgram', 'program']));
    }

    public function programSlug($slug)
    {
        $program = Program::where('slug', $slug)->first();
        if (!$program) {
            abort(404);
        }
        return view('show_program', compact('program'));
    }
    public function articleSlug($slug)
    {
        $article = Article::where('slug', $slug)->first();
        $related = Article::whereDate('created_at', '<=', $article->created_at)
            ->where('id', '!=', $article->id)
            ->orderBy('created_at', 'desc')
            ->take(3)->get();
        if ($related->count() === 0) {
            $related = Article::whereDate('created_at', '>=', $article->created_at)
                ->where('id', '!=', $article->id)
                ->orderBy('created_at', 'desc')
                ->take(3)->get();
        }

        // dd($related);
        if (!$article) {
            abort(404);
        }
        return view('show_article', compact(['article', 'related']));
    }
    public function courseSlug($slug)
    {
        $course = Course::where('slug', $slug)->first();
        if (!$course) {
            abort(404);
        }
        return view('show_course', compact('course'));
    }
    public function portofolioSlug($slug)
    {
        $portofolio = Portofolio::where('slug', $slug)->first();
        if (!$portofolio) {
            abort(404);
        }
        return view('show_portofolio', compact('portofolio'));
    }

    public function history()
    {
        return view('history');
    }

    public function edit($id)
    {
        $data = PesanProgram::find($id);

        return response()->json([
            'data' => $data
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = PesanProgram::find($id);

        $data->nama = $request->input('nama');
        $data->email = $request->input('email');
        $data->tempat_lahir = $request->input('tempat_lahir');
        $data->tgl_lahir = $request->input('tgl_lahir');
        $data->no_hp = $request->input('no_hp');
        $data->alamat = $request->input('alamat');
        $data->pendidikan = $request->input('pendidikan');
        $data->nama_sekolah = $request->input('nama_sekolah');
        $data->program = $request->input('program');
        $data->harga = $request->input('harga');
        $data->status = $request->input('status');

        $data->save();

        return redirect()->route('pesan-program.index')->with('success', 'Data berhasil diperbarui!');
    }
}


