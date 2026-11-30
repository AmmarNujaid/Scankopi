<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ScanController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DiseaseController;
use App\Http\Controllers\Admin\ScanHistoryController;
use App\Http\Controllers\DiseaseInfoController;

// ==========================================
// PUBLIC ROUTES
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('landing');

// ==========================================
// AUTHENTICATION ROUTES
// ==========================================

require __DIR__ . '/auth.php';

// ==========================================
// ADMIN ROUTES
// ==========================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Manajemen Akun Pekerja
    Route::get('/admin/users', [UserController::class, 'index'])
        ->name('admin.users.index');

    Route::get('/admin/users/create', [UserController::class, 'create'])
        ->name('admin.users.create');

    Route::post('/admin/users', [UserController::class, 'store'])
        ->name('admin.users.store');

    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])
        ->name('admin.users.edit');

    Route::patch('/admin/users/{user}', [UserController::class, 'update'])
        ->name('admin.users.update');

    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])
        ->name('admin.users.destroy');

    // Riwayat Seluruh Hasil Analisis
    Route::get('/admin/scan-history', [ScanHistoryController::class, 'index'])
        ->name('admin.scan-history.index');

    // Manajemen Penyakit
    Route::get('/admin/diseases', [DiseaseController::class, 'index'])
        ->name('admin.diseases.index');

    Route::get('/admin/diseases/create', [DiseaseController::class, 'create'])
        ->name('admin.diseases.create');

    Route::post('/admin/diseases', [DiseaseController::class, 'store'])
        ->name('admin.diseases.store');

    Route::get('/admin/diseases/{disease}/edit', [DiseaseController::class, 'edit'])
        ->name('admin.diseases.edit');

    Route::patch('/admin/diseases/{disease}', [DiseaseController::class, 'update'])
        ->name('admin.diseases.update');

    Route::delete('/admin/diseases/{disease}', [DiseaseController::class, 'destroy'])
        ->name('admin.diseases.destroy');
});

// ==========================================
// PEKERJA ROUTES
// ==========================================

Route::middleware(['auth', 'role:pekerja'])->group(function () {

    // Dashboard Pekerja
    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');

    // Scan Penyakit
    Route::prefix('scan')->group(function () {

        Route::get('/', [ScanController::class, 'index'])
            ->name('scan');

        Route::post('/process', [ScanController::class, 'process'])
            ->name('scan.process');

        Route::get('/result/{scan}', [ScanController::class, 'show'])
            ->name('scan.result');

        Route::get('/history', [ScanController::class, 'history'])
            ->name('scan.history');
    });

    // Panduan Perawatan
    Route::get('/articles', [ArticleController::class, 'index'])
        ->name('articles');

    Route::get('/articles/{article}', [ArticleController::class, 'show'])
        ->name('articles.show');

        // Solusi Penyakit
    Route::get('/solusi-penyakit', [DiseaseInfoController::class, 'index'])
        ->name('diseases.info');

    // Profil Pekerja
    Route::prefix('profile')->group(function () {

        Route::get('/', [ProfileController::class, 'index'])
            ->name('profile.index');

        Route::get('/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::patch('/update', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::delete('/', [ProfileController::class, 'destroy'])
            ->name('profile.destroy');
    });
});
