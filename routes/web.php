<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    KamarController, 
    TransaksiController, 
    ProfilController, 
    AuthController, 
    PaymentController, 
    ReservasiController
};

// --- KAMAR ---
Route::get('/', [KamarController::class, 'landing'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/katalog-kamar', [KamarController::class, 'katalog'])->name('katalog.kamar');


Route::middleware(['auth'])->group(function () {
    
    // Rute Logout 
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // User Biasa
    Route::get('/lengkapi-profil', [ProfilController::class, 'create'])->name('profil.create');
    Route::post('/lengkapi-profil/simpan', [ProfilController::class, 'store'])->name('profil.store');
    
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    
    Route::get('/payment/{id}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
    Route::get('/bukti-pembayaran/{id}', [PaymentController::class, 'bukti'])->name('bukti.pembayaran');

    // Admin Routes 
    Route::prefix('kamar')->group(function () {
        Route::get('/', [KamarController::class, 'index'])->name('kamar.index');
        Route::get('/create', [KamarController::class, 'create'])->name('kamar.create');
        Route::post('/simpan', [KamarController::class, 'store'])->name('kamar.store');
        Route::get('/edit/{id}', [KamarController::class, 'edit'])->name('kamar.edit');
        Route::post('/update/{id}', [KamarController::class, 'update'])->name('kamar.update');
        Route::get('/hapus/{id}', [KamarController::class, 'destroy'])->name('kamar.destroy');
    });
    
    Route::get('/transaksi/{id}', [TransaksiController::class, 'showTransaksi'])->name('transaksi.show');
    Route::get('/admin/pembayaran/{id}', [TransaksiController::class, 'showPembayaran'])->name('admin.pembayaran');
});