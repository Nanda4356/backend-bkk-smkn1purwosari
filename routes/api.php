<?php

use App\Http\Controllers\API\AlumniController;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\JadwalController;
use App\Http\Controllers\API\JurusanController;
use App\Http\Controllers\API\LamaranController;
use App\Http\Controllers\API\LaporanPenempatanController;
use App\Http\Controllers\API\LowonganController;
use App\Http\Controllers\API\PengumumanController;
use App\Http\Controllers\API\PerusahaanController;
use App\Http\Controllers\API\UserController;
use App\Models\Pengumuman;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::apiResource('jadwal', JadwalController::class);
Route::prefix('admin')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index']);
    Route::get('dashboard/lamaran', [DashboardController::class, 'lamaran']);

    Route::get('alumni/stats', [AlumniController::class, 'stats']);
    Route::post('alumni/{alumni}/verifikasi', [AlumniController::class, 'verifikasi']);
    Route::post('alumni/{alumni}/minta-perbaikan', [AlumniController::class, 'mintaPerbaikan']);
    Route::apiResource('alumni', AlumniController::class)->parameters(['alumni' => 'alumni']);

    Route::apiResource('perusahaan', PerusahaanController::class);
    Route::post('perusahaan/{perusahaan}/setujui', [PerusahaanController::class, 'setujui']);
    Route::post('perusahaan/{perusahaan}/tolak', [PerusahaanController::class, 'tolak']);

    Route::apiResource('lowongan', LowonganController::class);
    Route::post('lowongan/{lowongan}/setujui', [LowonganController::class, 'setujui']);
    Route::post('lowongan/{lowongan}/tolak', [LowonganController::class, 'tolak']);

    Route::apiResource('lamaran', LamaranController::class);

    Route::apiResource('laporan-penempatan', LaporanPenempatanController::class);

    Route::apiResource('pengumuman', PengumumanController::class);

    Route::patch('user/{user}/status', [UserController::class, 'ubahStatus']);
    Route::apiResource('user', UserController::class);
});

Route::get('jurusan', [JurusanController::class, 'index']);
