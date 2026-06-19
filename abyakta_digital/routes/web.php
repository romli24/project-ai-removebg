<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    Web_BerandaController,
    ImageController,
    RiwayatController,
    StatisticController
};
// landing page
Route::get('/', [Web_BerandaController::class, 'index'])
    ->name('web_beranda');

// =========================
// LOGIN REGISTER
// =========================

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// =========================
// FITUR REMOVE BG
// WAJIB LOGIN
// =========================

Route::middleware('auth')->group(function () {

    Route::get(
        '/remove-bg-ai',
        [ImageController::class, 'index']
    )->name('remove_bg_ai');

    Route::post(
        '/remove-bg',
        [ImageController::class, 'removeBgAi']
    );

    Route::get(
        '/riwayat',
        [RiwayatController::class, 'index']
    )->name('riwayat');

    Route::get(
        '/statistik',
        [StatisticController::class, 'index']
    )->name('statistik');

    Route::delete(
        '/riwayat/hapus-semua',
        [RiwayatController::class, 'destroyAll']
    )->name('riwayat.destroyAll');
    
    Route::delete(
        '/riwayat/{id}',
        [RiwayatController::class, 'destroy']
    )->name('riwayat.destroy');


});
