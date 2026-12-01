<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PresensiController;
use Illuminate\Support\Facades\Route;

// ─── Root Redirect ──────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('login');
});

// ─── Auth Routes ───────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Public Routes (Presensi Peserta) ──────────────────────────
Route::get('/presensi/sukses', [PresensiController::class, 'sukses'])->name('presensi.sukses');
Route::get('/presensi/{jadwal_id}', [PresensiController::class, 'showForm'])->name('presensi.form');
Route::post('/presensi/{jadwal_id}', [PresensiController::class, 'store'])->name('presensi.store');

// ─── Admin Routes (Protected by auth middleware) ────────────────
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Peserta (Resource)
    Route::resource('peserta', PesertaController::class)
        ->except(['show'])
        ->parameters(['peserta' => 'peserta']);

    // Jadwal (Resource + custom status update)
    Route::resource('jadwal', JadwalController::class)
        ->except(['show'])
        ->parameters(['jadwal' => 'jadwal']);
    Route::patch('/jadwal/{id}/status', [JadwalController::class, 'updateStatus'])
        ->name('jadwal.updateStatus');

    // Presensi (Admin view)
    Route::get('/presensi/{jadwal_id}', [PresensiController::class, 'index'])
        ->name('presensi.index');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});
