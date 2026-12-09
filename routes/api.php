<?php

use App\Http\Controllers\Payment\MidtransNotificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Notifikasi Midtrans: tanpa session/CSRF, diverifikasi dengan signature_key lalu status diambil
// ulang dari API Midtrans. Tanpa throttle supaya notifikasi tidak tertahan saat ramai.
Route::post('/payments/midtrans/notification', MidtransNotificationController::class)
    ->withoutMiddleware('throttle:api')
    ->name('midtrans.notification');
