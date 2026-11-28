<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes (Daftar Rute Web)
|--------------------------------------------------------------------------
| File ini mendefinisikan seluruh endpoint URL dan rute web aplikasi.
| Setiap rute diarahkan ke Controller atau Closure yang merender tampilan Inertia Vue.
*/

// ==========================================
// 1. RUTE PUBLIK (Dapat diakses oleh siapa saja tanpa login)
// ==========================================

// Menampilkan halaman daftar postingan publik (hanya method 'index')
Route::resource('posts', PostController::class)->only(['index']);

// Pengalihan URL: Mengarahkan rute lama '/index' langsung ke rute resmi '/posts'
Route::redirect('/index', '/posts');

// Rute Beranda (Landing Page): Menampilkan halaman utama aplikasi
Route::get('/', function () {
    return Inertia::render('Landing');
})->name('home');

// ==========================================
// 2. RUTE TERPROTEKSI (Wajib Login / Otentikasi)
// ==========================================

// Grup rute CRUD Postingan (Create, Store, Edit, Update, Destroy) yang mewajibkan pengguna login
Route::middleware('auth')->group(function () {
    Route::resource('posts', PostController::class)->except(['index', 'show']);
});

// Halaman Dashboard: Hanya dapat diakses oleh user yang telah login dan emailnya terverifikasi
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grup rute Profil Pengguna (Edit profil, update informasi/password, dan hapus akun)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Memuat rute otentikasi bawaan Laravel Breeze (login, register, logout, reset password) dari routes/auth.php
require __DIR__.'/auth.php';
