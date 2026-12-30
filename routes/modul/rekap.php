<?php

use App\Http\Controllers\Admin\RekapController;
use App\Http\Middleware\HanyaAdmin;
use App\Http\Middleware\PastikanAkunAktif;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', PastikanAkunAktif::class, HanyaAdmin::class])
    ->prefix('admin/rekap')->name('rekap.')->group(function () {
        Route::get('/', [RekapController::class, 'index'])->name('index');
        Route::get('/excel', [RekapController::class, 'excel'])->name('excel');
        Route::get('/pdf', [RekapController::class, 'pdf'])->name('pdf');
    });
