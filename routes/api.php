<?php

use App\Http\Controllers\Api\Admin\BeritaController as ApiAdminBeritaController;
use App\Http\Controllers\Api\Admin\DashboardController as ApiAdminDashboardController;
use App\Http\Controllers\Api\Admin\MasterBahanController as ApiAdminMasterBahanController;
use App\Http\Controllers\Api\Admin\MasterKategoriController as ApiAdminMasterKategoriController;
use App\Http\Controllers\Api\Admin\UserController as ApiAdminUserController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/register', [AuthController::class, 'register'])->name('api.register');

Route::middleware('jwt.auth')->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::post('/refresh', [AuthController::class, 'refresh'])->name('api.refresh');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    Route::middleware('admin')->prefix('admin')->name('api.admin.')->group(function () {
        Route::get('/dashboard', [ApiAdminDashboardController::class, 'index'])->name('dashboard');
        Route::apiResource('berita', ApiAdminBeritaController::class)->parameters([
            'berita' => 'berita',
        ]);
        Route::apiResource('users', ApiAdminUserController::class)->parameters([
            'users' => 'user',
        ]);
        Route::apiResource('master-bahan', ApiAdminMasterBahanController::class)->parameters([
            'master-bahan' => 'master_bahan',
        ]);
        Route::apiResource('master-kategori', ApiAdminMasterKategoriController::class)->parameters([
            'master-kategori' => 'master_kategori',
        ]);
    });
});
