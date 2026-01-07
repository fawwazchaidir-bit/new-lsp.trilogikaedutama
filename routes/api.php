<?php

use App\Http\Controllers\API\PesertaController;
use App\Http\Middleware\ValidateApiKey;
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

// Protected API endpoints for receiving data from APL (revive-apl branch)
Route::prefix('peserta')->middleware(ValidateApiKey::class)->group(function () {
    // Receive peserta data from APL when status changes to "diterima"
    Route::post('/from-apl', [PesertaController::class, 'storeFromApl']);
    
    // Check if peserta exists by email
    Route::get('/check-email', [PesertaController::class, 'checkByEmail']);
    
    // Check if peserta exists by NIK
    Route::get('/check-nik', [PesertaController::class, 'checkByNik']);
});
