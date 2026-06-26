<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DisposisiController;
use App\Http\Controllers\Api\SuratKeluarController;
use App\Http\Controllers\Api\SuratMasukController;
use App\Http\Middleware\SetInstansi;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', SetInstansi::class])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', DashboardController::class);

    Route::apiResource('surat-masuk', SuratMasukController::class)->parameters(['surat-masuk' => 'suratMasuk']);
    Route::apiResource('surat-keluar', SuratKeluarController::class)->only(['index', 'store', 'show'])->parameters(['surat-keluar' => 'suratKeluar']);
    Route::post('surat-keluar/{suratKeluar}/tandatangani', [SuratKeluarController::class, 'tandatangani']);

    Route::get('disposisi', [DisposisiController::class, 'index']);
    Route::post('disposisi', [DisposisiController::class, 'store']);
    Route::post('disposisi/{disposisi}/tindak-lanjut', [DisposisiController::class, 'tindakLanjut']);
});
