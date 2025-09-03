<?php
use App\Http\Controllers\RumahSakitController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('login', [AuthenticatedSessionController::class, 'store']);
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::middleware('auth')->group(function() {
    Route::get('/dashboard', function(){ return view('dashboard'); })->name('dashboard');

    Route::apiResource('rumah-sakit', RumahSakitController::class);
    Route::apiResource('pasien', PasienController::class);
});
