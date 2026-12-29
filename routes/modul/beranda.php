<?php

use App\Http\Controllers\AreaController;
use App\Http\Controllers\BerandaController;
use App\Http\Middleware\PastikanAkunAktif;
use Illuminate\Support\Facades\Route;

Route::get('/beranda', [BerandaController::class, 'index'])
    ->middleware(['auth', PastikanAkunAktif::class])->name('beranda');

// Boleh dibuka siapa saja
Route::get('/cakupan-area', [AreaController::class, 'index'])->name('area');
Route::post('/cakupan-area/kerja-sama', [AreaController::class, 'store'])
    ->middleware('throttle:10,1')->name('kerjasama.store');
