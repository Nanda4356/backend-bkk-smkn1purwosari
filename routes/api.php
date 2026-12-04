
<?php

use App\Http\Controllers\API\AlumniController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\JadwalController;
use App\Http\Controllers\API\JurusanController;
use App\Http\Controllers\API\LamaranController;
use App\Http\Controllers\API\LaporanPenempatanController;
use App\Http\Controllers\API\LowonganController;
use App\Http\Controllers\API\PengumumanController;
use App\Http\Controllers\API\PerusahaanController;
use App\Http\Controllers\API\RegistrasiAlumniController;
use App\Http\Controllers\API\UserController;
use Illuminate\Support\Facades\Route;

// AUTH
Route::post('login', [AuthController::class, 'login']);
Route::post('register/alumni', [AuthController::class, 'registerAlumni']);

Route::get('alumni/cek-nisn/{nisn}', [
    RegistrasiAlumniController::class,
    'cekNisn'
])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {

    Route::get('me', [AuthController::class, 'me']);
    Route::put('ubah-password', [AuthController::class, 'ubahPassword']);
    Route::post('logout', [AuthController::class, 'logout']);

    // ADMIN
    Route::prefix('admin')
        ->middleware('role:admin')
        ->group(function () {

            Route::get('dashboard', [DashboardController::class, 'index']);
            Route::get('dashboard/lamaran', [DashboardController::class, 'lamaran']);

            Route::get('alumni/stats', [AlumniController::class, 'stats']);
            Route::post('alumni/{alumni}/verifikasi', [AlumniController::class, 'verifikasi']);
            Route::post('alumni/{alumni}/minta-perbaikan', [AlumniController::class, 'mintaPerbaikan']);
            Route::apiResource('alumni', AlumniController::class);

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

    // PERUSAHAAN
    Route::prefix('perusahaan')
        ->middleware('role:perusahaan')
        ->group(function () {

            Route::get('dashboard', [DashboardController::class, 'perusahaan']);

            Route::get('pelamar', [LamaranController::class, 'indexPerusahaan']);
        });

    // ALUMNI
    Route::prefix('alumni')
        ->middleware('role:alumni')
        ->group(function () {

            Route::get('dashboard', [DashboardController::class, 'alumni']);

            Route::get('lamaran', [LamaranController::class, 'indexAlumni']);

            Route::get('profil', [AlumniController::class, 'profilSaya']);
            Route::post('profil', [AlumniController::class, 'simpanProfilSaya']);
        });
});

// PUBLIC
Route::get('jurusan', [JurusanController::class, 'index']);
