<?php

use App\Http\Controllers\PesananController;
use App\Http\Middleware\HanyaAdmin;
use App\Http\Middleware\PastikanAkunAktif;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', PastikanAkunAktif::class])->group(function () {
    Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');

    Route::middleware(HanyaAdmin::class)->group(function () {
        Route::patch('/pesanan/{pesanan}/status', [PesananController::class, 'ubahStatus'])->name('pesanan.status');
        Route::delete('/pesanan/{pesanan}', [PesananController::class, 'destroy'])->name('pesanan.destroy');
    });
});
