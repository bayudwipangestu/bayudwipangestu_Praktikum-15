<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\TagController;
// Rute umum non-autentikasi
Route::get('/', function () {
    return view('welcome');
});
Route::get('/beranda', function () {
    return view('user.beranda');
});
Route::get('/tentang', function () {
    return view('user.tentang');
});

// Autentikasi bawaan Laravel UI
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Rute Group untuk Admin (Hanya boleh diakses oleh user yang sudah Login)
Route::middleware(['auth'])->group(function () {

    // Halaman Utama Dashboard
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // CRUD Pengguna, Kategori & Berita
    Route::resource('/admin/users', UserController::class);
    Route::resource('/admin/categories', CategoryController::class);
    Route::resource('/admin/articles', ArticleController::class);
    Route::resource('/admin/tags', TagController::class);
    Route::get('/admin/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::post('/admin/profile', [ProfileController::class, 'update'])->name('profile.update');

Route::get('/berita/{slug}', [FrontendController::class, 'show'])
    ->name('berita.show');


});
