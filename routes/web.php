<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'beranda')->name('beranda');
    Route::get('/profil', 'profil')->name('profil');
    Route::get('/program-studi', 'programStudi')->name('program-studi');
    Route::get('/fasilitas', 'fasilitas')->name('fasilitas');

    Route::get('/berita', 'beritaIndex')->name('berita.index');
    Route::get('/berita/{slug}', 'beritaDetail')->name('berita.detail');

    Route::get('/produk', 'katalog')->name('produk.index');
    Route::get('/produk/{slug}', 'produkDetail')->name('produk.detail');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

        Route::get('/', DashboardController::class)->name('dashboard');

        Route::middleware('role:admin')->group(function () {
            Route::get('users', [UserController::class, 'index'])->name('users.index');
        });
    });
});
