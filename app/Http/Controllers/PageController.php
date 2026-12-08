<?php

namespace App\Http\Controllers;

use App\Models\PesanProgram;
use Illuminate\Http\Request;
use App\Models\Card;
use App\Models\Program;
use App\Models\Article;
use App\Models\FbAds;
use App\Models\FbMessage;
use App\Models\Portofolio;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;
use App\Services\Payment\MidtransPaymentService;
use App\Models\Notification;

class PageController extends Controller
{
    //

    public function __construct()
    {
    }
    public function home()
    {
        // $cards = Card::all();
        // $programs = Program::orderBy('created_at', 'desc')->take(3)->get();
        // $articles = Article::orderBy('created_at', 'desc')->take(6)->get();
        // $portofolios = Portofolio::orderBy('created_at', 'desc')->take(3)->get();

        return view('home');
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

    public function portofolioSlug($slug)
    {
        $portofolio = Portofolio::where('slug', $slug)->first();
        if (!$portofolio) {
            abort(404);
        }
        return view('show_portofolio', compact('portofolio'));
    }
    public function programs()
    {
        $programs = Program::orderByDesc('created_at')->paginate(6);
        // $ads = Program::inRandomOrder()->first();
        return view('guest.category_program', compact(['programs']));
    }
    public function categoryProgram($category)
    {
        $programs = Program::where('category', $category)->orderBy('created_at', 'desc')->paginate(6);
        return view('guest.category_program', compact('programs'));
        // dd($programs);
    }
    public function programSlug($slug)
    {
        $program = Program::where('slug', $slug)->firstOrFail();

        return view('guest.show_program', compact('program'));
    }

    public function articles()
    {
        $articles = Article::orderBy('created_at', 'desc')->paginate(6);
        return view('guest.article-list', compact('articles'));
    }

    public function articleSlug($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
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

        return view('guest.article-show', compact(['article', 'related']));
    }
    public function visiMisi()
    {
        return view('visi_misi');
    }

    public function mendaftarProgram($link)
    {
        $program = Program::where('link', $link)->firstOrFail();
        if ($program->status == 'active') {
            return view('guest.form_daftar_program', compact('program'));
            // return view('pesan_program', compact('program'));
        } else {
            return abort(404);
        }
    }

    public function pesanProgram($slug)
    {
        return 404;
    }

    public function pesanProgramStore(Request $request, MidtransPaymentService $payments)
    {
        $validate = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:30',
            'tempat_lahir' => 'required|string|max:255',
            'tgl_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string|max:30',
            'profesi' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'alamat_ktp' => 'required|string|max:255',
            'alamat_domisili' => 'required|string|max:255',
            'pendidikan' => 'required|string|max:255',
            'nama_sekolah' => 'required|string|max:255',
            'id_program' => ['required', Rule::exists('programs', 'id')->where('status', 'active')],
            'harga' => 'required|in:DP,FULL',
        ]);
        $program = Program::findOrFail($validate['id_program']);

        $pakaiDp = $validate['harga'] === 'DP' && $program->harga_dp > Program::BATAS_TANPA_DP;
        // Midtrans menerima rupiah bulat.
        $harga = (int) round((float) ($pakaiDp ? $program->harga_dp : $program->harga));
        $status = $pakaiDp
            ? MidtransPaymentService::STATUS_PROCESS_DP
            : MidtransPaymentService::STATUS_PROCESS_FULL;

        $pesanProgram = PesanProgram::create([
            'nama' => $validate['nama'],
            'email' => $validate['email'],
            'no_hp' => $validate['no_hp'],
            'tempat_lahir' => $validate['tempat_lahir'],
            'tgl_lahir' => $validate['tgl_lahir'],
            'jenis_kelamin' => $validate['jenis_kelamin'],
            'profesi' => $validate['profesi'],
            'instansi' => $validate['instansi'],
            'alamat_ktp' => $validate['alamat_ktp'],
            'alamat_domisili' => $validate['alamat_domisili'],
            'pendidikan' => $validate['pendidikan'],
            'nama_sekolah' => $validate['nama_sekolah'],
            'id_program' => $validate['id_program'],
            'harga' => $harga,
        ]);

        $params = array(
            'transaction_details' => array(
                'order_id' => $pesanProgram->uuid,
                'gross_amount' => $harga,
            ),
            'customer_details' => array(
                'first_name' => $validate['nama'],
                'phone' => $validate['no_hp'],
                'email' => $validate['email'],
                'billing_address' => array(
                    'first_name' => $validate['nama'],
                    'phone' => $validate['no_hp'],
                    'address' => $validate['alamat_ktp'],
                )
            ),
            'item_details' => array(
                array(
                    'id' => $validate['id_program'],
                    'price' => $harga,
                    'quantity' => 1,
                    'name' => $program->title,
                )
            ),
        );
        $notificationUrl = config('midtrans.notification_url') ?: route('midtrans.notification');

        $pesanProgram->snap_token = $payments->createSnapToken(
            $params,
            // Midtrans hanya bisa mengirim ke alamat https publik.
            str_starts_with($notificationUrl, 'https://') ? $notificationUrl : null
        );
        $pesanProgram->status = $status;
        $pesanProgram->order_id = $params['transaction_details']['order_id'];
        $pesanProgram->save();

        return redirect()->route('pay.program', $pesanProgram->uuid)->with([
            'success' => 'pendaftaran program ' . $program->title . ' berhasil dikirim',
        ]);
    }

    public function payProgram($uuid)
    {
        $pesanProgram = PesanProgram::where('uuid', $uuid)->firstOrFail();
        $program = Program::findOrFail($pesanProgram->id_program);

        return view('guest.payment', compact(['pesanProgram', 'program']));
    }

    /**
     * Dipanggil browser setelah popup Snap selesai. Browser tidak dipercaya: ini hanya meminta
     * server mengecek ulang status transaksi langsung ke Midtrans.
     */
    public function paySuccess(PesanProgram $pesanProgram, MidtransPaymentService $payments)
    {
        $payments->sync($pesanProgram);

        return response()->json(['received' => true]);
    }

    public function paymentMethod()
    {
        return view('guest.payment_method');
    }
    public function gallery()
    {
        $gallery = Portofolio::orderBy('created_at', 'desc')->paginate(12);
        // dd($images);
        return view('guest.gallery', compact('gallery'));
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

    public function privacy_policy()
    {
        return view('guest.privacy-policy');
    }

    public function delivery_policy()
    {
        return view('delivery-policy');
    }

    public function refund_policy()
    {
        return view('refund-policy');
    }

    // controller metas
    public function meta($link)
    {
        $data = FbAds::where('link', $link)->firstOrFail();

        // Kirim data ke view
        return view('layouts.meta.fb_ads', compact('data'));

    }

    public function metaStore(Request $request)
    {
        // Validasi input
        $request->validate([
            'phone' => 'required|string',
            'fbads_id' => 'required|integer',
            'name' => 'required|string',
            'institution' => 'nullable|string',
        ]);

        // Ambil data dari form
        $phone = $request->input('phone'); // Nomor telepon lengkap (dengan kode negara)


        // Simpan data ke database jika belum ada
        FbMessage::create([
            'fbads_id' => $request->input('fbads_id'),
            'name' => $request->input('name'),
            'no_tlp' => $phone, // Menyimpan nomor telepon lengkap dengan kode negara
            'instansi' => $request->input('institution'),
        ]);

        // Kembalikan tampilan sukses
        return response()->json([
            'message' => 'Data berhasil disimpan!',
            'success' => true
        ]);
    }
}
