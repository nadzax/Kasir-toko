<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiskonController;
use App\Http\Controllers\ExpiredController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Guest routes
Route::view('login', 'auth.login')->name('login')->middleware('guest');
Route::post('login', [AuthController::class, 'login'])->middleware('guest');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Home route
    Route::get('/', function () {
        return view('welcome');
    })->name('home');

    // Auth
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Profile
    Route::singleton('profile', ProfileController::class);

    // User management (admin only)
    Route::resource('user', UserController::class)->middleware('can:admin');

    // Pelanggan & Kategori
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('kategori', KategoriController::class)->middleware('can:admin');

    // Produk
    Route::resource('produk', ProdukController::class);

    // Stok
    Route::get('stok/produk', [StokController::class, 'produk'])->name('stok.produk');
    Route::resource('stok', StokController::class)->only('index', 'create', 'store', 'destroy');

    // Transaksi
    Route::get('transaksi/produk', [TransaksiController::class, 'produk'])->name('transaksi.produk');
    Route::get('transaksi/pelanggan', [TransaksiController::class, 'pelanggan'])->name('transaksi.pelanggan');

    Route::post('transaksi/pelanggan/remove', [TransaksiController::class, 'removePelanggan'])->name('transaksi.pelanggan.remove');
    Route::get('transaksi/{transaksi}/cetak', [TransaksiController::class, 'cetak'])->name('transaksi.cetak');
    Route::resource('transaksi', TransaksiController::class)->except(['edit', 'update']);

    Route::post('transaksi/pelanggan', [TransaksiController::class, 'addPelanggan'])->name('transaksi.pelanggan.add');
    Route::post('transaksi/pelanggan/umum', [TransaksiController::class, 'setPelangganUmum'])->name('transaksi.pelanggan.umum');

    // Cart
    Route::get('cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::resource('cart', CartController::class)->except(['create', 'show', 'edit'])->parameters(['cart' => 'hash']);

    // Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/harian', [LaporanController::class, 'harian'])->name('laporan.harian');
    Route::get('laporan/bulanan', [LaporanController::class, 'bulanan'])->name('laporan.bulanan');

    // Routes untuk Laporan Laba Rugi
    Route::get('/laporan/laba-rugi', [LaporanController::class, 'labaRugi'])->name('laporan.laba-rugi');

    // Laporan Pajak
    Route::get('/laporan/pajak-harian', [LaporanController::class, 'pajakHarian'])->name('laporan.pajak-harian');
    Route::get('/laporan/pajak-bulanan', [LaporanController::class, 'pajakBulanan'])->name('laporan.pajak-bulanan');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('home')->middleware('auth');

    // Diskon
    Route::resource('diskon', DiskonController::class);
    Route::patch('/diskon/{diskon}/toggle', [DiskonController::class, 'toggleStatus'])->name('diskon.toggle');

    //Expired
    Route::resource('expired', \App\Http\Controllers\ExpiredController::class)->except(['edit', 'update', 'show']);
    Route::get('expired/produk', [\App\Http\Controllers\ExpiredController::class, 'produk'])->name('expired.produk');

    // Route untuk memproses expired secara manual
    Route::post('/stok/process-expired', [StokController::class, 'processExpired'])->name('stok.process-expired');

    // Route untuk auto process (bisa digunakan untuk cron job)
    Route::get('/stok/auto-process-expired', [StokController::class, 'autoProcessExpired'])->name('stok.auto-process-expired');
});
