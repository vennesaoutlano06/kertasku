<?php

use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Middleware\HanyaAdmin;
use App\Http\Middleware\PastikanAkunAktif;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', PastikanAkunAktif::class, HanyaAdmin::class])
    ->prefix('admin/pengguna')->name('pengguna.')->group(function () {
        Route::get('/', [PenggunaController::class, 'index'])->name('index');
        Route::post('/', [PenggunaController::class, 'store'])->name('store');
        Route::patch('/{user}/toggle', [PenggunaController::class, 'toggle'])->name('toggle');
        Route::delete('/{user}', [PenggunaController::class, 'destroy'])->name('destroy');
    });
