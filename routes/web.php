<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JasaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [ShopController::class, 'index'])->name('shop.index');
Route::get('/katalog/{produk}', [ShopController::class, 'show'])->name('shop.show');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Admin Routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori', KategoriController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('jasa', JasaController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('produk', ProdukController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('produk/bulk-delete', [ProdukController::class, 'bulkDestroy'])->name('produk.bulk-destroy');
    Route::resource('supplier', SupplierController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('transaksi', TransaksiController::class)->only(['index', 'store', 'update', 'destroy']);
});
