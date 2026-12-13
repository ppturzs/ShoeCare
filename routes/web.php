<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\JenisSepatuController;
use App\Http\Controllers\ProsesController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\Pelanggan\AuthController as PelangganAuthController;
use App\Http\Controllers\Pelanggan\BerandaController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboardController;
use App\Http\Controllers\Pelanggan\PesananController as PelangganPesananController;
use App\Http\Controllers\Pelanggan\RatingController as PelangganRatingController;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/beranda', [BerandaController::class, 'index'])->name('user.beranda');

Route::post('midtrans/webhook', [MidtransWebhookController::class, 'handle'])
    ->name('midtrans.webhook');

// Auth Routes (Public)
Route::prefix('user')->name('pelanggan.')->group(function () {
    Route::get('login', [PelangganAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [PelangganAuthController::class, 'login'])->name('login.post');
    Route::get('register', [PelangganAuthController::class, 'showRegister'])->name('register');
    Route::post('register', [PelangganAuthController::class, 'register'])->name('register.post');
    Route::post('logout', [PelangganAuthController::class, 'logout'])->name('logout');
});

// Protected Routes (wajib login pelanggan)
Route::prefix('user')->name('user.')->middleware('pelanggan.auth')->group(function () {
    Route::get('dashboard', [PelangganDashboardController::class, 'index'])->name('dashboard');

    Route::get('pesanan/buat', [PelangganPesananController::class, 'create'])->name('pesanan.create');
    Route::get('pesanan', [PelangganPesananController::class, 'index'])->name('pesanan.index');
    Route::post('pesanan', [PelangganPesananController::class, 'store'])->name('pesanan.store');
    Route::get('pesanan/{id}', [PelangganPesananController::class, 'show'])->name('pesanan.show');
    Route::post('pesanan/{id}/batal', [PelangganPesananController::class, 'batal'])->name('pesanan.batal');

//Rating dipindah ke sini (protected) pakai controller yang benar
    Route::post('pesanan/{id}/rating', [App\Http\Controllers\Pelanggan\RatingController::class, 'store'])->name('pesanan.rating');

    Route::get('pesanan/{id}/bayar', [PaymentController::class, 'userPay'])->name('pesanan.bayar');
});

// Admin Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('layanan', LayananController::class);
    Route::resource('teknisi', TeknisiController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::resource('jenis-sepatu', JenisSepatuController::class);

    Route::get('transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::put('transaksi/{transaksi}', [TransaksiController::class, 'update'])->name('transaksi.update');
    Route::delete('transaksi/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
    Route::get('transaksi/{id}/bayar', [PaymentController::class, 'adminPay'])->name('transaksi.bayar');
    Route::post('transaksi/{id}/lunas', [PaymentController::class, 'adminMarkLunas'])->name('transaksi.lunas');

    Route::get('pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');

    Route::resource('proses', ProsesController::class)
        ->parameters(['proses' => 'proses']);

    Route::get('laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// Google OAuth
Route::prefix('user')->name('pelanggan.')->group(function () {
    Route::get('auth/google', [App\Http\Controllers\Pelanggan\GoogleController::class, 'redirect'])->name('google');
    Route::get('auth/google/callback', [App\Http\Controllers\Pelanggan\GoogleController::class, 'callback'])->name('google.callback');
});

require __DIR__.'/auth.php';