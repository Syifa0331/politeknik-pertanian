<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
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

        // Berita & pengumuman: Admin dan Editor.
        Route::middleware('role:admin,editor')->group(function () {
            Route::resource('posts', PostController::class)->except(['show']);
        });

        // Modul lainnya hanya Admin; Editor mendapat 403.
        Route::middleware('role:admin')->group(function () {
            Route::resource('products', ProductController::class)->except(['show']);
            Route::resource('hero-slides', HeroSlideController::class)->except(['show']);
            Route::resource('study-programs', StudyProgramController::class)->except(['show']);
            Route::resource('facilities', FacilityController::class)->except(['show']);
            Route::resource('testimonials', TestimonialController::class)->except(['show']);
            Route::resource('site-links', SiteLinkController::class)->except(['show']);

            Route::get('sambutan', [PageController::class, 'editSambutan'])->name('sambutan.edit');
            Route::put('sambutan', [PageController::class, 'updateSambutan'])->name('sambutan.update');
            Route::get('visi-misi', [PageController::class, 'editVisiMisi'])->name('visi-misi.edit');
            Route::put('visi-misi', [PageController::class, 'updateVisiMisi'])->name('visi-misi.update');
            Route::resource('pages', PageController::class)->except(['show']);

            Route::resource('users', UserController::class)->except(['show']);
        });
    });
});
