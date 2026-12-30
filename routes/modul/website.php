<?php

use App\Http\Controllers\Admin\WebsiteController;
use App\Http\Middleware\HanyaAdmin;
use App\Http\Middleware\PastikanAkunAktif;
use Illuminate\Support\Facades\Route;

// Halaman profil perusahaan: boleh dilihat siapa saja
Route::view('/profil-perusahaan', 'perusahaan')->name('perusahaan');

// Kelola website: hanya admin
Route::middleware(['auth', PastikanAkunAktif::class, HanyaAdmin::class])
    ->prefix('admin/website')->name('website.')->group(function () {
        Route::get('/', [WebsiteController::class, 'edit'])->name('edit');
        Route::put('/harga', [WebsiteController::class, 'updateHarga'])->name('harga');
        Route::put('/info', [WebsiteController::class, 'updateInfo'])->name('info');
    });
