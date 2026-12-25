<?php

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
