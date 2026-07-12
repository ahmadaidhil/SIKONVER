<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// ── Public / Guest Routes ─────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// ── Root Route ──────────────────────────────────────────────
Route::get('/', function () {
    return view('landing');
});

// ── Authenticated Routes ──────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Mahasiswa Routes ──────────────────────────────────
    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'mahasiswa'])->name('dashboard');
        Route::get('/rekomendasi', [\App\Http\Controllers\Mahasiswa\PengajuanController::class, 'index'])->name('rekomendasi');
        Route::post('/pengajuan', [\App\Http\Controllers\Mahasiswa\PengajuanController::class, 'store'])->name('pengajuan.store');
    });

    // ── Kaprodi Routes ────────────────────────────────────
    Route::middleware('role:kaprodi')->prefix('kaprodi')->name('kaprodi.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'kaprodi'])->name('dashboard');
        Route::get('/semua-pengajuan', [DashboardController::class, 'kaprodiAll'])->name('all');
        Route::get('/review/{kegiatan}', [\App\Http\Controllers\Kaprodi\ReviewController::class, 'show'])->name('review.show');
        Route::post('/review/{pengajuan}/approve', [\App\Http\Controllers\Kaprodi\ReviewController::class, 'approve'])->name('review.approve');
        Route::post('/review/{pengajuan}/reject', [\App\Http\Controllers\Kaprodi\ReviewController::class, 'reject'])->name('review.reject');
        Route::post('/review/{kegiatan}/approve-all', [\App\Http\Controllers\Kaprodi\ReviewController::class, 'approveAll'])->name('review.approveAll');
    });

    // ── Admin Routes ──────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::post('/mata-kuliah', [\App\Http\Controllers\Admin\MataKuliahController::class, 'store'])->name('mata_kuliah.store');
        Route::put('/mata-kuliah/{mataKuliah}', [\App\Http\Controllers\Admin\MataKuliahController::class, 'update'])->name('mata_kuliah.update');
        Route::delete('/mata-kuliah/{mataKuliah}', [\App\Http\Controllers\Admin\MataKuliahController::class, 'destroy'])->name('mata_kuliah.destroy');
    });
});
