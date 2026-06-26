<?php

use App\Http\Controllers\ArsipController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisposisiController;
use App\Http\Controllers\InstansiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Surat Masuk
    Route::middleware('permission:surat-masuk.view')->group(function () {
        Route::get('surat-masuk', [SuratMasukController::class, 'index'])->name('surat-masuk.index');
        Route::get('surat-masuk/{suratMasuk}', [SuratMasukController::class, 'show'])->name('surat-masuk.show');
    });
    Route::middleware('permission:surat-masuk.create')->group(function () {
        Route::get('surat-masuk-create/form', [SuratMasukController::class, 'create'])->name('surat-masuk.create');
        Route::post('surat-masuk', [SuratMasukController::class, 'store'])->name('surat-masuk.store');
    });
    Route::middleware('permission:surat-masuk.update')->group(function () {
        Route::get('surat-masuk/{suratMasuk}/edit', [SuratMasukController::class, 'edit'])->name('surat-masuk.edit');
        Route::put('surat-masuk/{suratMasuk}', [SuratMasukController::class, 'update'])->name('surat-masuk.update');
    });
    Route::delete('surat-masuk/{suratMasuk}', [SuratMasukController::class, 'destroy'])->middleware('permission:surat-masuk.delete')->name('surat-masuk.destroy');

    // Surat Keluar
    Route::middleware('permission:surat-keluar.view')->group(function () {
        Route::get('surat-keluar', [SuratKeluarController::class, 'index'])->name('surat-keluar.index');
        Route::get('surat-keluar/{suratKeluar}', [SuratKeluarController::class, 'show'])->name('surat-keluar.show');
        Route::get('surat-keluar/{suratKeluar}/cetak', [SuratKeluarController::class, 'cetak'])->name('surat-keluar.cetak');
    });
    Route::middleware('permission:surat-keluar.create')->group(function () {
        Route::get('surat-keluar-create/form', [SuratKeluarController::class, 'create'])->name('surat-keluar.create');
        Route::post('surat-keluar', [SuratKeluarController::class, 'store'])->name('surat-keluar.store');
    });
    Route::middleware('permission:surat-keluar.update')->group(function () {
        Route::get('surat-keluar/{suratKeluar}/edit', [SuratKeluarController::class, 'edit'])->name('surat-keluar.edit');
        Route::put('surat-keluar/{suratKeluar}', [SuratKeluarController::class, 'update'])->name('surat-keluar.update');
    });
    Route::post('surat-keluar/{suratKeluar}/tandatangani', [SuratKeluarController::class, 'tandatangani'])->middleware('permission:surat-keluar.sign')->name('surat-keluar.tandatangani');
    Route::delete('surat-keluar/{suratKeluar}', [SuratKeluarController::class, 'destroy'])->middleware('permission:surat-keluar.delete')->name('surat-keluar.destroy');

    // Disposisi
    Route::middleware('permission:disposisi.view')->group(function () {
        Route::get('disposisi', [DisposisiController::class, 'index'])->name('disposisi.index');
        Route::get('disposisi/{disposisi}', [DisposisiController::class, 'show'])->name('disposisi.show');
    });
    Route::post('disposisi', [DisposisiController::class, 'store'])->middleware('permission:disposisi.create')->name('disposisi.store');
    Route::post('disposisi/{disposisi}/tindak-lanjut', [DisposisiController::class, 'tindakLanjut'])->middleware('permission:disposisi.follow-up')->name('disposisi.tindak-lanjut');

    // Arsip
    Route::middleware('permission:arsip.view')->group(function () {
        Route::get('arsip', [ArsipController::class, 'index'])->name('arsip.index');
        Route::get('arsip/lampiran/{lampiran}/download', [ArsipController::class, 'download'])->name('arsip.download');
    });

    // Master data
    Route::resource('kategori', KategoriController::class)->middleware('permission:kategori.view')->except(['show']);
    Route::resource('template', TemplateController::class)->middleware('permission:template.view');
    Route::resource('unit', UnitController::class)->middleware('permission:unit.view')->except(['show']);

    // Manajemen pengguna
    Route::middleware('permission:user.view')->group(function () {
        Route::resource('users', UserController::class);
        Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::post('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    });

    // Role & permission
    Route::middleware('permission:role.view')->group(function () {
        Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
        Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
    });

    // Laporan
    Route::middleware('permission:laporan.view')->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('surat-masuk', [LaporanController::class, 'suratMasuk'])->name('surat-masuk');
        Route::get('surat-keluar', [LaporanController::class, 'suratKeluar'])->name('surat-keluar');
        Route::get('disposisi', [LaporanController::class, 'disposisi'])->name('disposisi');
        Route::get('pengguna', [LaporanController::class, 'pengguna'])->name('pengguna');
        Route::get('export/{jenis}/{format}', [LaporanController::class, 'export'])->name('export');
    });

    // Notifikasi
    Route::get('notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('notifikasi/{id}/read', [NotifikasiController::class, 'read'])->name('notifikasi.read');
    Route::post('notifikasi/read-all', [NotifikasiController::class, 'readAll'])->name('notifikasi.read-all');

    // Pengaturan instansi
    Route::middleware('permission:pengaturan.view')->group(function () {
        Route::get('pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
        Route::put('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    });

    // Super Admin only
    Route::middleware('superadmin')->group(function () {
        Route::resource('instansi', InstansiController::class);
        Route::post('instansi-switch', [InstansiController::class, 'switch'])->name('instansi.switch');
        Route::get('pengaturan-aplikasi', [PengaturanController::class, 'aplikasi'])->name('pengaturan.aplikasi');
        Route::put('pengaturan-aplikasi', [PengaturanController::class, 'updateAplikasi'])->name('pengaturan.aplikasi.update');
        Route::get('backup', [BackupController::class, 'index'])->name('backup.index');
        Route::post('backup', [BackupController::class, 'create'])->name('backup.create');
        Route::get('backup/{file}/download', [BackupController::class, 'download'])->name('backup.download');
        Route::delete('backup/{file}', [BackupController::class, 'destroy'])->name('backup.destroy');
    });
});

require __DIR__.'/auth.php';
