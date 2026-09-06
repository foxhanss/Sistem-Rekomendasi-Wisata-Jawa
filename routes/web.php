<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ForwardChainingController;
use App\Http\Controllers\BackwardChainingController;
use App\Http\Controllers\DestinasiWisataController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\Admin\AturanController;
use App\Http\Controllers\Admin\DestinasiController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\KonsultasiController;

use App\Http\Controllers\RekomendasiController;

// =====================
// PUBLIC
// =====================
Route::get('/', fn() => view('beranda'))->name('beranda');

// =====================
// API REKOMENDASI (opsional)
// =====================
Route::post('/api/rekomendasi', [RekomendasiController::class, 'rekomendasi'])
    ->name('api.rekomendasi');

// =====================
// FORWARD CHAINING
// =====================
Route::prefix('forward-chaining')->name('forward.')->group(function () {

    // start page: GET (reset session) + tampilkan landing
    Route::get('/start', [ForwardChainingController::class, 'start'])->name('start');

    // akses /forward-chaining langsung -> arahkan ke start
    Route::redirect('/', '/forward-chaining/start')->name('home');

    // tombol "Mulai" dari halaman start: POST -> reset session lalu redirect ke pertanyaan/1
    Route::post('/mulai', [ForwardChainingController::class, 'mulai'])->name('mulai');

    // pertanyaan
    Route::get('/pertanyaan/{step}', [ForwardChainingController::class, 'pertanyaan'])->name('pertanyaan');
    Route::post('/pertanyaan/{step}', [ForwardChainingController::class, 'simpanJawaban'])->name('simpan');

    // hasil
    Route::get('/hasil', [ForwardChainingController::class, 'hasil'])->name('hasil');

    // opsional: route khusus reset kapan pun
    Route::post('/ulang', [ForwardChainingController::class, 'ulang'])->name('ulang');
});


// =====================
// BACKWARD CHAINING
// =====================
Route::prefix('backward')->name('backward.')->group(function () {
    Route::get('/', [BackwardChainingController::class, 'index'])->name('index');
    Route::get('/destinasi/{id}', [BackwardChainingController::class, 'pilihDestinasi'])->name('pilih');
    Route::post('/proses/{id}', [BackwardChainingController::class, 'proses'])->name('proses');
});

// =====================
// DESTINASI (PUBLIC)
// =====================
Route::middleware(['throttle:60,1'])->group(function () {
    Route::resource('destinasi', DestinasiWisataController::class)->only(['index', 'show']);
});

// =====================
// ADMIN
// =====================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('destinasi', DestinasiController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('gejala', GejalaController::class);
    Route::resource('aturan', AturanController::class);

    Route::resource('konsultasi', KonsultasiController::class)->only(['index', 'show', 'destroy']);
});

require __DIR__ . '/auth.php';
