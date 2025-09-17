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

Route::get('/', function () {
    return view('welcome');
})->name('home')->middleware('auth');

// 🔐 Auth
Route::view('login', 'auth.login')->name('login')->middleware('guest');
Route::post('login', [AuthController::class, 'login'])->middleware('guest');
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// 🔒 Routes yang butuh login
Route::middleware('auth')->group(function () {
    Route::singleton('profile', ProfileController::class);

    // User hanya bisa diakses admin
    Route::resource('user', UserController::class)->middleware('can:admin');

    // Pelanggan
    Route::resource('pelanggan', PelangganController::class);
    Route::get('/pelanggan/cari', [PelangganController::class, 'cari'])->name('pelanggan.cari');

    // Kategori hanya admin
    Route::resource('kategori', KategoriController::class)->middleware('can:admin');

    // Produk
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/search', [ProdukController::class, 'search'])->name('produk.search');
    Route::resource('produk', ProdukController::class);
    Route::delete('produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');

    // Stok
    Route::get('stok/produk', [StokController::class, 'produk'])->name('stok.produk');
    Route::resource('stok', StokController::class)->only('index', 'create', 'store', 'destroy');

    // Transaksi
    Route::get('transaksi/produk', [TransaksiController::class, 'produk'])->name('transaksi.produk');
    Route::get('transaksi/pelanggan', [TransaksiController::class, 'pelanggan'])->name('transaksi.pelanggan');
    Route::post('transaksi/pelanggan', [TransaksiController::class, 'addPelanggan'])->name('transaksi.pelanggan.add');
    Route::post('/transaksi/pelanggan/store', [TransaksiController::class, 'storePelanggan'])->name('transaksi.pelanggan.store');
    Route::get('transaksi/{transaksi}/cetak', [TransaksiController::class, 'cetak'])->name('transaksi.cetak');
    Route::get('/transaksi/produk', [TransaksiController::class, 'cariProduk']);
    Route::resource('transaksi', TransaksiController::class)->except('edit', 'update');

    // Cart
    Route::get('cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::resource('cart', CartController::class)
        ->except('create', 'show', 'edit')
        ->parameters(['cart' => 'hash']);

    // Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/harian', [LaporanController::class, 'harian'])->name('laporan.harian');
    Route::get('/laporan/bulanan', [LaporanController::class, 'bulanan'])->name('laporan.bulanan');
    Route::get('/laporan/keuntungan', [LaporanController::class, 'keuntungan'])->name('laporan.keuntungan');
    Route::get('/laporan/keuntungan/harian', [LaporanController::class, 'keuntunganHarian'])->name('laporan.keuntungan.harian');
    Route::get('/laporan/keuntungan/bulanan', [LaporanController::class, 'keuntunganBulanan'])->name('laporan.keuntungan.bulanan');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('home')->middleware('auth');
});
