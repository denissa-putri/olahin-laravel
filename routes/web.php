<?php

use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MasterBahanController as AdminMasterBahanController;
use App\Http\Controllers\Admin\MasterKategoriController as AdminMasterKategoriController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnggaranController;
use App\Http\Controllers\MasterBahanController;
use App\Http\Controllers\MasterKategoriController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\StokUserController;
use App\Models\StokUser;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $uid = auth()->id();
    $expired = StokUser::milikUser($uid)->expired()->count();
    $menipis = StokUser::milikUser($uid)->menipis(3)->count();
    $totalStok = StokUser::milikUser($uid)->count();
    $stokTerbaru = StokUser::with('bahan')->milikUser($uid)->orderBy('tanggal_kadaluarsa')->limit(5)->get();
    return view('dashboard', compact('expired', 'menipis', 'totalStok', 'stokTerbaru'));
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('master-kategori', MasterKategoriController::class)->except(['show'])->parameters([
        'master-kategori' => 'master_kategori',
    ]);
    Route::resource('master-bahan', MasterBahanController::class)->except(['show'])->parameters([
        'master-bahan' => 'master_bahan',
    ]);
    Route::resource('stok', StokUserController::class)->except(['show'])->parameters([
        'stok' => 'stok',
    ]);
    Route::resource('resep', ResepController::class);

    // Modul Anggaran & Belanja (Farrel)
    Route::get('/anggaran', [AnggaranController::class, 'index'])->name('anggaran.index');
    Route::post('/anggaran/target', [AnggaranController::class, 'updateTarget'])->name('anggaran.target.update');
    Route::post('/anggaran/grocery', [AnggaranController::class, 'storeGrocery'])->name('anggaran.grocery.store');
    Route::put('/anggaran/grocery/{id}', [AnggaranController::class, 'updateGrocery'])->name('anggaran.grocery.update');
    Route::delete('/anggaran/grocery/{id}', [AnggaranController::class, 'destroyGrocery'])->name('anggaran.grocery.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('berita', AdminBeritaController::class)->except(['show'])->parameters([
        'berita' => 'berita',
    ]);
    Route::resource('users', AdminUserController::class)->except(['show'])->parameters([
        'users' => 'user',
    ]);
    Route::resource('master-bahan', AdminMasterBahanController::class)->except(['show'])->parameters([
        'master-bahan' => 'master_bahan',
    ]);
    Route::resource('master-kategori', AdminMasterKategoriController::class)->except(['show'])->parameters([
        'master-kategori' => 'master_kategori',
    ]);
});

require __DIR__.'/auth.php';
