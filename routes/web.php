<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

// Halaman Publik (Beranda, Katalog & Pencarian, Detail Game)
Route::get('/', [FrontController::class, 'index'])->name('beranda');
Route::get('/katalog', [FrontController::class, 'katalog'])->name('katalog');
Route::get('/game/{id}', [FrontController::class, 'detail'])->name('detail');

// Autentikasi (Login & Registrasi khusus Pengunjung)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout (Admin & Pengunjung yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman Khusus Admin (Kelola Produk, Kelola Kategori, Pelaporan)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::resource('produk', ProductController::class);
    Route::resource('kategori', CategoryController::class)->except(['create', 'show', 'edit']);
    Route::get('/laporan', [ProductController::class, 'laporan'])->name('admin.laporan');
});