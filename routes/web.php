<?php

// use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));
// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('pelanggan', PelangganController::class)->except(['show']);
    Route::resource('pemasok', PemasokController::class)->except(['show']);
    Route::resource('produk', ProdukController::class)->except(['show']);

    Route::resource('penjualan', PenjualanController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::resource('pembelian', PembelianController::class)->only(['index', 'create', 'store', 'show', 'destroy']);

    Route::resource('pembayaran', PembayaranController::class)->only(['index', 'create', 'store']);
});
