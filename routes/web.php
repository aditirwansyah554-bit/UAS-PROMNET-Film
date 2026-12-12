<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== 1. POV PENGUNJUNG UMUM (Bisa diakses sebelum login) ===== //
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{produk}', [HomeController::class, 'detail'])->name('produk.detail');

// ===== 2. PENGARAH SETELAH LOGIN / REGISTER (Sesuai Modul Pertemuan 13) ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware('auth')->name('dashboard');

// ===== 3. POV USER / PEMBELI (Wajib login & role user) ===== //
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/{produk}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::delete('/keranjang/{keranjang}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
    Route::post('/checkout', [KeranjangController::class, 'checkout'])->name('checkout');
    Route::get('/riwayat-pesanan', [KeranjangController::class, 'riwayat'])->name('pesanan.riwayat');
});

// ===== 4. POV ADMIN (Wajib login & role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kategori', KategoriController::class)->except(['show']);
    Route::resource('produk', ProdukController::class);
    Route::get('/penjualan', [TransaksiController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/{transaksi}', [TransaksiController::class, 'show'])->name('penjualan.show');
    Route::get('/pengguna', [DashboardController::class, 'pengguna'])->name('pengguna.index');
});

// ===== 5. PROFIL PENGGUNA (Bawaan Breeze - Semua yang sudah login) ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
