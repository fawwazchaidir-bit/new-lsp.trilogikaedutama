<?php

use App\Http\Controllers\ArticleController;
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
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ProgramImageController;
use App\Http\Controllers\ProgramScheduleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FbAdsController;

use App\Http\Controllers\SchemaController;
use App\Http\Controllers\UnitKompetensiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TestimonialController;


// use App\Http\Controllers\CertificateController;

use App\Http\Controllers\ESertifController;
use App\Http\Controllers\SertifikatKompetensiController;
use App\Http\Controllers\SertifikatPublicController;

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
Route::get('/contact', [PageController::class, 'contact'])->name('page.contact');
Route::get('/list_portofolio', [PageController::class, 'list_portofolio'])->name('page.list.portofolio');
Route::get('/privacy-policy', [PageController::class, 'privacy_policy'])->name('page.privacy_policy');
// Route::get('/delivery-policy', [PageController::class, 'delivery_policy'])->name('page.delivery_policy');
// Route::get('/refund-policy', [PageController::class, 'refund_policy'])->name('page.refund_policy');

Route::get('/programs', [PageController::class, 'programs'])->name('page.programs');
Route::get('/category-program/{category}',[PageController::class,'categoryProgram'])->name('page.category.program');
Route::get('/articles', [PageController::class, 'articles'])->name('page.articles');
Route::get('/visi-misi', [PageController::class, 'visiMisi'])->name('page.visi-misi');
Route::get('/history', [PageController::class, 'history'])->name('page.history');
Route::get('/cara-daftar', [PageController::class, 'howToRegister'])->name('page.how.to.register');
Route::get('/cara-bayar', [PageController::class, 'howToPay'])->name('page.how.to.pay');
Route::get('/contoh-sertifikat', [PageController::class, 'sampleCertificate'])->name('certificate.sample');
Route::get('/sertif-dummy', [PageController::class, 'sertifDummy'])->name('certificate.sertif-dummy');
Route::get('/profil-pimpinan', [PageController::class, 'profilPimpinan'])->name('page.profil-pimpinan');
Route::get('/kerja-sama', [PageController::class, 'kerjaSama'])->name('page.kerja-sama');
Route::get('/kelas-alumni', [PageController::class, 'kelasAlumni'])->name('page.kelas-alumni');
Route::get('/profil-lembaga', [PageController::class, 'profilLembaga'])->name('page.profil-lembaga');

// route meta
Route::get('/meta/{link}', [PageController::class, 'meta'])->name('page.meta');


Route::post('/meta/sukses', [PageController::class, 'metaStore'])->name('meta.store');

Route::get('/metamassage', function () {
    return view('layouts/meta/fb_massage');
})->name('metamassage');
// end

Route::get('/daftar/{link}', [PageController::class, 'mendaftarProgram'])->name('mendaftar.program');
Route::post('/pesan-program/store', [PageController::class, 'pesanProgramStore'])->name('pesan.program.store');
Route::get('/pay-program/{uuid}', [PageController::class, 'payProgram'])->name('pay.program');
Route::post('/pay-success/{pesanProgram}', [PageController::class, 'paySuccess'])->name('pay.success');
Route::get('/payment-method',[PageController::class,'paymentMethod'])->name('payment.method');
Route::get('/gallery',[PageController::class,'gallery'])->name('page.gallery');
// Route::patch('/pay-dp/{pesanProgram}', [PageController::class, 'payDP'])->name('down.payment.program');

// Route::get('/pesan-program/{slug}', [PageController::class, 'pesanProgram'])->name('pesan.program');

// certificate start
// Route::get('/certificate/{id}/preview', [CertificateController::class, 'preview'])
//     ->name('certificate.preview');

// Route::get('/certificate/{id}/pdf', [CertificateController::class, 'pdf'])
//     ->name('certificate.pdf');

// Route::get('/certificate/{id}/verify', [CertificateController::class, 'verify'])
//     ->name('certificate.verify');
// certificate end

// socialite auth
Route::get('auth/{provider}', [SocialiteController::class, 'redirectToProvider']);
Route::get('auth/{provider}/callback', [SocialiteController::class, 'handleProvideCallback']);

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/apl-01', [GuestController::class, 'index'])->name('apl-01.index');
    Route::get('/from-app', [GuestController::class, 'formApp'])->name('form.app');
    Route::post('/form-app', [GuestController::class, 'formAppStore'])->name('form.app.store');
    Route::patch('/form-app/{userData}', [GuestController::class, 'formAppUpdate'])->name('form.app.update');

    Route::get('/bukti-persyaratan', [GuestController::class, 'buktiPersyaratan'])->name('bukti.persyaratan');
    Route::post('/bukti-persyaratan', [GuestController::class, 'buktiPersyaratanStore'])->name('bukti.persyaratan.store');
    Route::patch('/bukti-persyaratan', [GuestController::class, 'buktiPersyaratanUpdate'])->name('bukti.persyaratan.update');

    // Route::get('/berkas',[GuestController::class,'berkas'])->name('berkas');
    // Route::post('/berkas',[GuestController::class,'berkasStore'])->name('berkas.store');
    // Route::patch('/berkas/{buktiPersyaratan}',[GuestController::class,'berkasUpdate'])->name('berkas.update');
    Route::get('/programs/{program}/edit', [ProgramController::class, 'edit'])->name('program.edit');

    Route::get('/daftar-sertifikasi', [GuestController::class, 'allSertifikasi'])->name('all.sertifikasi');
    Route::get('/show-sertifikasi/{id}', [GuestController::class, 'showSertifikasi'])->name('show.sertifikasi');
    Route::post('/daftar-sertifikasi', [GuestController::class, 'daftarSertifikasi'])->name('daftar.sertifikasi');

    Route::post('/regence', [IndoRegionController::class, 'getRegencies'])->name('get_regencies');
    Route::post('/district', [IndoRegionController::class, 'getDistricts'])->name('get_districts');
    Route::post('/village', [IndoRegionController::class, 'getVillages'])->name('get_villages');

    Route::get('/test/form', [GuestController::class, 'testForm'])->name('test.form');
    Route::post('/test/form', [GuestController::class, 'testFormStore'])->name('test.form.store');
});

Route::middleware(['auth', 'role:admin|super-admin'])->group(function () {
    Route::resource('/admin/card', CardController::class);
    Route::resource('/admin/program', ProgramController::class)->names('admin.program');
    
    // FilePond image upload for program content
    Route::post('/admin/program/upload-content-image', [ProgramImageController::class, 'upload'])->name('admin.program.upload-content-image');
    Route::delete('/admin/program/delete-content-image', [ProgramImageController::class, 'delete'])->name('admin.program.delete-content-image');

    // Categories Management
    Route::resource('/admin/categories', CategoryController::class)->names('admin.categories');
    // Program Schedules Management (separated UI)
    Route::get('/admin/program/{program}/schedules', [ProgramScheduleController::class, 'index'])->name('admin.program.schedules.index');
    Route::get('/admin/program/{program}/schedules/create', [ProgramScheduleController::class, 'create'])->name('admin.program.schedules.create');
    Route::post('/admin/program/{program}/schedules', [ProgramScheduleController::class, 'store'])->name('admin.program.schedules.store');
    Route::get('/admin/program-schedules/{schedule}/edit', [ProgramScheduleController::class, 'edit'])->name('admin.program.schedules.edit');
    Route::patch('/admin/program-schedules/{schedule}', [ProgramScheduleController::class, 'update'])->name('admin.program.schedules.update');
    Route::delete('/admin/program-schedules/{programSchedule}', [ProgramScheduleController::class, 'destroy'])->name('admin.program.schedules.destroy');
    Route::resource('/admin/article', ArticleController::class);

    Route::resource('/admin/portofolio', PortofolioController::class);
    Route::post('/admin/pesan-program/export', [PesanProgramController::class, 'export'])->name('pesan.program.export');
    Route::resource('/admin/pesan-program', PesanProgramController::class);
    Route::post('/admin/pesan-program/export-to-peserta/{pesanProgram}', [PesanProgramController::class, 'exportToPeserta'])->name('pesan-program.export-to-peserta');

    Route::resource('/admin/fbAds', FbAdsController::class);
    Route::resource('/admin/fbMessage', FbMessageController::class);
    Route::post('/admin/fbMessage/update-status/{id}', [FbMessageController::class, 'updateStatus'])->name('fbMessage.update.status');

    // SCHEMA
    Route::patch('/admin/schema-status/{schema}', [SchemaController::class, 'status'])->name('schema.status');
    Route::get('/admin/schema/get-schema', [SchemaController::class, 'getSchema'])->name('getSchema');
    Route::resource('/admin/schema', SchemaController::class);
    // END SCHEMA

    Route::resource('/admin/data-sertifikasi', DataSertifikasiController::class);
    Route::patch('/admin/update_status_sertifikasi', [DataSertifikasiController::class, 'updateStatus'])->name('update_status_sertifikasi');
    Route::get('/admin/getDataSertifikasi', [DataSertifikasiController::class, 'getDataSertifikasi'])->name('getdataSertifikasi');
    Route::get('/admin/downloadPdf/{id}', [DataSertifikasiController::class, 'downloadPdf'])->name('sertifikasi.pdf');

    Route::get('/admin/unit-kompetensi/{schemaId}', [UnitKompetensiController::class, 'index'])->name('unit-kompetensi.index');
    Route::resource('/admin/unit-kompetensi', UnitKompetensiController::class)->except('index');

    Route::get('/admin/get-user', [UserController::class, 'getUsers'])->name('getUsers');
    Route::resource('/admin/user', UserController::class);

    Route::get('/admin/pesan-program', [PesanProgramController::class, 'index'])->name('pesan.program.index');
    Route::resource('/admin/pesan-program', PesanProgramController::class);
    Route::patch('/admin/pesan-program/update-status/{pesanProgram}', [PesanProgramController::class, 'updateStatus'])->name('pesan-program.update-status');

    Route::resource('admin/partner', PartnerController::class);

    Route::resource('admin/testimonial', TestimonialController::class);



    // Peserta Management
    Route::resource('/admin/peserta', PesertaController::class);

    // E-Sertifikat Management (CRUD - accessible by admin)
    Route::resource('/admin/esertif', ESertifController::class);
    Route::get('/admin/esertif/{id}/preview', [ESertifController::class, 'preview'])->name('esertif.preview');
    Route::get('/admin/esertif/{id}/download', [ESertifController::class, 'download'])->name('esertif.download');
    Route::get('/admin/esertif/bulk/create', [ESertifController::class, 'bulkCreate'])->name('esertif.bulk.create');
    Route::post('/admin/esertif/bulk/store', [ESertifController::class, 'bulkStore'])->name('esertif.bulk.store');

    // Sertifikat Kompetensi Management
    Route::resource('/admin/sertifikat-kompetensi', SertifikatKompetensiController::class);
    Route::get('/admin/sertifikat-kompetensi/{id}/preview', [SertifikatKompetensiController::class, 'preview'])->name('sertifikat-kompetensi.preview');
    Route::get('/admin/sertifikat-kompetensi/{id}/download', [SertifikatKompetensiController::class, 'download'])->name('sertifikat-kompetensi.download');
});

// Super Admin Only - ACC/Publish Sertifikat
Route::middleware(['auth', 'role:super-admin'])->group(function () {
    Route::post('/admin/esertif/{id}/publish', [ESertifController::class, 'publish'])->name('esertif.publish');
    Route::post('/admin/sertifikat-kompetensi/{id}/publish', [SertifikatKompetensiController::class, 'publish'])->name('sertifikat-kompetensi.publish');
});

// Public Certificate Routes (no auth required)
Route::get('/sertifikat/search', [SertifikatPublicController::class, 'search'])->name('sertifikat.search');
Route::get('/sertifikat/validasi/{uuid}', [SertifikatPublicController::class, 'validasi'])->name('sertifikat.validasi');
Route::get('/sertifikat/scanner', [SertifikatPublicController::class, 'scanner'])->name('sertifikat.scanner');
Route::get('/api/sertifikat/validate/{uuid}', [SertifikatPublicController::class, 'validateApi'])->name('sertifikat.validate.api');

Route::get('/program/{slug}', [PageController::class, 'programSlug'])->name('program.slug');
Route::get('/article/{slug}', [PageController::class, 'articleSlug'])->name('article.slug');
Route::get('/portofolio/{slug}', [PageController::class, 'portofolioSlug'])->name('portofolio.slug');
// Route::get('/data/create', 'DataController@create')->name('data.create');

Route::get('/cek-imagick', function () {
    return extension_loaded('imagick') ? 'Imagick Aktif!' : 'Imagick TIDAK Aktif';
});

require __DIR__ . '/auth.php';

// Local debug route to inspect program data quickly
if (app()->environment('local')) {
    Route::get('/debug/program/{program}', function (\App\Models\Program $program) {
        $program->load('schedules');
        return response()->json([
            'id' => $program->id,
            'title' => $program->title,
            'start_date_attr' => $program->getAttributes()['start_date'] ?? null,
            'end_date_attr' => $program->getAttributes()['end_date'] ?? null,
            'start_date_accessor' => optional($program->start_date) instanceof \Carbon\Carbon ? $program->start_date->toDateTimeString() : (string) $program->start_date,
            'end_date_accessor' => optional($program->end_date) instanceof \Carbon\Carbon ? $program->end_date->toDateTimeString() : (string) $program->end_date,
            'kurikulum' => $program->kurikulum,
            'schedules' => $program->schedules->map(function ($s) {
                return [
                    'id' => $s->id,
                    'start_time' => optional($s->start_time)->toDateTimeString(),
                    'end_time' => optional($s->end_time)->toDateTimeString(),
                    'status' => $s->status,
                ];
            })->values(),
        ]);
    })->name('debug.program');
}
