<?php

use App\Http\Controllers\NotifikasiController;
use App\Http\Middleware\HanyaAdmin;
use App\Http\Middleware\PastikanAkunAktif;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', PastikanAkunAktif::class])->group(function () {
    Route::post('/notifikasi/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');

    Route::post('/pesanan-auto-update', [NotifikasiController::class, 'autoUpdate'])
        ->middleware(HanyaAdmin::class)->name('pesanan.auto-update');
});
