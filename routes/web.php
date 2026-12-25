<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Apl02ReviewController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataSertifikasiController;
use App\Http\Controllers\FbMessageController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\IndoRegionController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PesanProgramController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\FbAdsController;
use App\Http\Controllers\BuktiPersyaratanController;

use App\Http\Controllers\SchemaController;
use App\Http\Controllers\UnitKompetensiController;
use App\Http\Controllers\UserController;
use App\Models\FbMessage;
use App\Models\Partner;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [PageController::class, 'home'])->name('page.home');
// Route::get('/contact', [PageController::class, 'contact'])->name('page.contact');
// Route::get('/list_portofolio', [PageController::class, 'list_portofolio'])->name('page.list.portofolio');
// Route::get('/privacy-policy', [PageController::class, 'privacy_policy'])->name('page.privacy_policy');
// Route::get('/delivery-policy', [PageController::class, 'delivery_policy'])->name('page.delivery_policy');
// Route::get('/refund-policy', [PageController::class, 'refund_policy'])->name('page.refund_policy');

// Route::get('/programs', [PageController::class, 'programs'])->name('page.programs');
// Route::get('/category-program/{category}',[PageController::class,'categoryProgram'])->name('page.category.program');
// Route::get('/articles', [PageController::class, 'articles'])->name('page.articles');
// Route::get('/visi-misi', [PageController::class, 'visiMisi'])->name('page.visi-misi');
// Route::get('/history', [PageController::class, 'history'])->name('page.history');

// route meta
Route::get('/meta/{link}', [PageController::class, 'meta'])->name('page.meta');


Route::post('/meta/sukses', [PageController::class, 'metaStore'])->middleware('throttle:20,1')->name('meta.store');

Route::get('/metamassage', function () {
    return view('layouts/meta/fb_massage');
})->name('metamassage');
// end

Route::get('/daftar/{link}', [PageController::class, 'mendaftarProgram'])->name('mendaftar.program');
Route::post('/pesan-program/store', [PageController::class, 'pesanProgramStore'])->middleware('throttle:20,1')->name('pesan.program.store');
Route::get('/pay-program/{uuid}', [PageController::class, 'payProgram'])->name('pay.program');
Route::post('/pay-success/{pesanProgram}', [PageController::class, 'paySuccess'])->middleware('throttle:20,1')->name('pay.success');
Route::get('/payment-method', [PageController::class, 'paymentMethod'])->name('payment.method');
Route::get('/gallery', [PageController::class, 'gallery'])->name('page.gallery');
// Route::patch('/pay-dp/{pesanProgram}', [PageController::class, 'payDP'])->name('down.payment.program');

// Route::get('/pesan-program/{slug}', [PageController::class, 'pesanProgram'])->name('pesan.program');

// socialite auth
Route::get('auth/{provider}', [SocialiteController::class, 'redirectToProvider'])->whereIn('provider', ['google', 'github']);
Route::get('auth/{provider}/callback', [SocialiteController::class, 'handleProvideCallback'])->whereIn('provider', ['google', 'github']);

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/admin/my-profile', [\App\Http\Controllers\AdminProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('/admin/my-profile', [\App\Http\Controllers\AdminProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('/admin/my-profile/signature', [\App\Http\Controllers\AdminProfileController::class, 'updateSignature'])->middleware('role:super-admin|admin|asesor')->name('admin.profile.signature');

    Route::get('/apl-01', [GuestController::class, 'index'])->name('apl-01.index');
    Route::get('/form-app', [GuestController::class, 'formApp'])->name('form.app');
    Route::post('/form-app', [GuestController::class, 'formAppStore'])->name('form.app.store');
    Route::patch('/form-app', [GuestController::class, 'formAppUpdate'])->name('form.app.update');
    Route::get('/tanda-tangan/{user}', [\App\Http\Controllers\SignatureController::class, 'show'])->name('signature.show');

    Route::get('/bukti-persyaratan', [GuestController::class, 'buktiPersyaratan'])->name('bukti.persyaratan');
    Route::post('/bukti-persyaratan', [GuestController::class, 'buktiPersyaratanStore'])->name('bukti.persyaratan.store');
    Route::patch('/bukti-persyaratan', [GuestController::class, 'buktiPersyaratanUpdate'])->name('bukti.persyaratan.update');
    // Unggahan otomatis satu berkas. Awalan 'bukti' memisahkan hitungan throttle dari rute lain.
    Route::post('/bukti-persyaratan/{jenis}', [GuestController::class, 'buktiPersyaratanUnggah'])
        ->whereIn('jenis', array_keys(\App\Models\BuktiPersyaratan::JENIS))
        ->middleware('throttle:30,1,bukti')
        ->name('bukti.persyaratan.unggah');
    Route::get('/bukti-persyaratan/{id}/lihat', [BuktiPersyaratanController::class, 'lihat'])->name('bukti.persyaratan.lihat');

    // APL-02 Asesmen
    Route::get('/asesmen/{asesmen_id}/apl02', \App\Livewire\Asesmen\AsesmenForm::class)->name('asesmen.apl02');

    // Route::get('/berkas',[GuestController::class,'berkas'])->name('berkas');

    // Rute masuk APL-02 Peserta
    Route::get('/peserta/apl-02', [DashboardController::class, 'apl02Peserta'])->name('peserta.apl02');
    // Route::post('/berkas',[GuestController::class,'berkasStore'])->name('berkas.store');
    // Route::patch('/berkas/{buktiPersyaratan}',[GuestController::class,'berkasUpdate'])->name('berkas.update');

    Route::get('/daftar-sertifikasi', [GuestController::class, 'allSertifikasi'])->name('all.sertifikasi');
    Route::get('/show-sertifikasi/{id}', [GuestController::class, 'showSertifikasi'])->name('show.sertifikasi');
    Route::post('/daftar-sertifikasi', [GuestController::class, 'daftarSertifikasi'])->name('daftar.sertifikasi');

    Route::post('/regence', [IndoRegionController::class, 'getRegencies'])->name('get_regencies');
    Route::post('/district', [IndoRegionController::class, 'getDistricts'])->name('get_districts');
    Route::post('/village', [IndoRegionController::class, 'getVillages'])->name('get_villages');
});

// Alamat lama, dipertahankan supaya tautan/bookmark peserta tetap berfungsi.
Route::redirect('/apl', '/apl-01');
Route::redirect('/from-app', '/form-app');

// Review APL-02 dan FR.IA: asesor dan admin.
Route::middleware(['auth', 'role:super-admin|admin|asesor'])->group(function () {
    Route::get('/admin/apl-02', [Apl02ReviewController::class, 'index'])->name('admin.apl02.index');
    Route::get('/admin/apl-02/{asesmen}', [Apl02ReviewController::class, 'show'])->name('admin.apl02.show');
    Route::patch('/admin/apl-02/{asesmen}', [Apl02ReviewController::class, 'review'])->name('admin.apl02.review');
    Route::post('/admin/apl-02/isi/{dataSertifikasi}', [Apl02ReviewController::class, 'isi'])->name('admin.apl02.isi');
    Route::get('/admin/apl-02/{asesmen}/pdf', [Apl02ReviewController::class, 'pdf'])->name('admin.apl02.pdf');

    // FR.IA.01 (Checklist Observasi)
    Route::get('/admin/asesmen/{asesmen}/fr-ia-01', [\App\Http\Controllers\Admin\FrIa01Controller::class, 'create'])->name('admin.fr-ia-01.create');
    Route::post('/admin/asesmen/{asesmen}/fr-ia-01', [\App\Http\Controllers\Admin\FrIa01Controller::class, 'store'])->name('admin.fr-ia-01.store');

    // FR.IA.03 (Pertanyaan Mendukung Observasi)
    Route::get('/admin/asesmen/{asesmen}/fr-ia-03', [\App\Http\Controllers\Admin\FrIa03Controller::class, 'create'])->name('admin.fr-ia-03.create');
    Route::post('/admin/asesmen/{asesmen}/fr-ia-03', [\App\Http\Controllers\Admin\FrIa03Controller::class, 'store'])->name('admin.fr-ia-03.store');
});

Route::middleware(['auth', 'role:super-admin|admin'])->group(function () {
    Route::resource('/admin/card', CardController::class);
    Route::resource('/admin/program', ProgramController::class);
    Route::resource('/admin/article', ArticleController::class);

    Route::resource('/admin/portofolio', PortofolioController::class);
    Route::post('/admin/pesan-program/export', [PesanProgramController::class, 'export'])->name('pesan.program.export');
    Route::resource('/admin/pesan-program', PesanProgramController::class);

    Route::resource('/admin/fbAds', FbAdsController::class)->except('show');
    Route::resource('/admin/fbMessage', FbMessageController::class)->except('show');
    Route::post('/admin/fbMessage/update-status/{id}', [FbMessageController::class, 'updateStatus'])->name('fbMessage.update.status');

    // SCHEMA
    Route::patch('/admin/schema-status/{schema}', [SchemaController::class, 'status'])->name('schema.status');
    Route::get('/admin/schema/get-schema', [SchemaController::class, 'getSchema'])->name('getSchema');
    Route::resource('/admin/schema', SchemaController::class);
    // END SCHEMA

    // Admin Document Review - Place before resource route
    Route::post('/admin/get-user-documents', [DataSertifikasiController::class, 'getUserDocuments'])->name('get.user.documents');
    Route::post('/admin/update-document-status', [DataSertifikasiController::class, 'updateDocumentStatus'])->name('update.document.status');
    Route::get('/admin/download-document/{documentId}', [DataSertifikasiController::class, 'downloadDocument'])->name('download.document');

    // Admin Manual APL Entry
    Route::get('/admin/apl-manual/create', [DataSertifikasiController::class, 'createManual'])->name('apl.manual.create');
    Route::post('/admin/apl-manual/store', [DataSertifikasiController::class, 'storeManual'])->name('apl.manual.store');

    Route::resource('/admin/data-sertifikasi', DataSertifikasiController::class);
    Route::patch('/admin/update_status_sertifikasi', [DataSertifikasiController::class, 'updateStatus'])->name('update_status_sertifikasi');
    Route::post('/admin/data-sertifikasi/{dataSertifikasi}/kirim-ulang', [DataSertifikasiController::class, 'kirimUlang'])->name('sertifikasi.kirim-ulang');
    Route::get('/admin/downloadPdf/{id}', [DataSertifikasiController::class, 'downloadPdf'])->name('sertifikasi.pdf');

    // Daftar unit per skema. Sengaja di bawah /admin/schema supaya tidak menutup unit-kompetensi/create dan /{id}.
    Route::get('/admin/schema/{schemaId}/unit-kompetensi', [UnitKompetensiController::class, 'index'])->name('unit-kompetensi.index');
    Route::resource('/admin/unit-kompetensi', UnitKompetensiController::class)->except('index');

    // Elemen dan KUK dikelola oleh komponen Livewire ElemenKukManager di halaman ini.
    Route::get('/admin/unit-kompetensi/{unitId}/elemen', [App\Http\Controllers\ElemenKompetensiController::class, 'index'])->name('elemen-kompetensi.index');


    // Hak per akun diperiksa UserPolicy (membuat, mengubah role, dan menghapus: super-admin).
    Route::resource('/admin/user', UserController::class)->except(['create', 'show']);

    Route::patch('/admin/pesan-program/update-status/{pesanProgram}', [PesanProgramController::class, 'updateStatus'])->name('pesan-program.update-status');

    Route::resource('admin/partner', PartnerController::class)->except('show');
});

Route::get('/program/{slug}', [PageController::class, 'programSlug'])->name('program.slug');
Route::get('/article/{slug}', [PageController::class, 'articleSlug'])->name('article.slug');
Route::get('/portofolio/{slug}', [PageController::class, 'portofolioSlug'])->name('portofolio.slug');
// Route::get('/data/create', 'DataController@create')->name('data.create');

require __DIR__ . '/auth.php';
