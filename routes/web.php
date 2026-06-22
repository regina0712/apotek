<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ApotekerController;
use App\Http\Controllers\AdminController;

// Public Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/obat/{kdObat}', [PublicController::class, 'detail'])->name('obat.detail');

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Pelanggan Protected Routes
Route::middleware(['auth', 'role:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/dashboard', [PelangganController::class, 'dashboard'])->name('dashboard');
    Route::post('/beli', [PelangganController::class, 'beli'])->name('beli');
});

// Apoteker Protected Routes
Route::middleware(['auth', 'role:apoteker'])->prefix('apoteker')->name('apoteker.')->group(function () {
    Route::get('/dashboard', [ApotekerController::class, 'dashboard'])->name('dashboard');
    
    // Kelola Obat
    Route::get('/obat', [ApotekerController::class, 'indexObat'])->name('obat.index');
    Route::post('/obat', [ApotekerController::class, 'storeObat'])->name('obat.store');
    Route::delete('/obat/{kdObat}', [ApotekerController::class, 'destroyObat'])->name('obat.destroy');
    
    // Transaksi & Histori Penjualan
    Route::get('/penjualan', [ApotekerController::class, 'indexPenjualan'])->name('penjualan.index');
    Route::post('/penjualan', [ApotekerController::class, 'storePenjualan'])->name('penjualan.store');
    
    // Manajemen Kedaluwarsa
    Route::get('/kadaluarsa', [ApotekerController::class, 'indexKadaluarsa'])->name('kadaluarsa.index');
    Route::delete('/kadaluarsa/{kdObat}', [ApotekerController::class, 'destroyKadaluarsa'])->name('kadaluarsa.destroy');
});

// Admin Protected Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Manajemen Apoteker
    Route::get('/apoteker', [AdminController::class, 'indexApoteker'])->name('apoteker.index');
    Route::post('/apoteker', [AdminController::class, 'storeApoteker'])->name('apoteker.store');
    Route::put('/apoteker/{id}', [AdminController::class, 'updateApoteker'])->name('apoteker.update');
    
    // Manajemen Obat & Supplier
    Route::get('/obat-supplier', [AdminController::class, 'indexObatSupplier'])->name('obat_supplier.index');
    Route::post('/supplier', [AdminController::class, 'storeSupplier'])->name('supplier.store');
    Route::post('/obat', [AdminController::class, 'storeObat'])->name('obat.store');
    Route::put('/obat/{kdObat}', [AdminController::class, 'updateObat'])->name('obat.update');
    Route::post('/obat/{kdObat}/toggle', [AdminController::class, 'toggleObatStatus'])->name('obat.toggle');
    Route::delete('/obat/{kdObat}', [AdminController::class, 'destroyObat'])->name('obat.destroy');
    
    // Laporan & Rekapitulasi
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
    Route::post('/pembelian', [AdminController::class, 'storePembelian'])->name('pembelian.store');
});

