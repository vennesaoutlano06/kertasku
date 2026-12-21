<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SetoranController;

Route::get('/', function () {
    return view('welcome');
});

// ===== MODUL SETORAN (Outlano) =====
Route::middleware('auth')->prefix('setoran')->name('setoran.')->group(function () {
    Route::get('/', [SetoranController::class, 'index'])->name('index');
    Route::get('/create', [SetoranController::class, 'create'])->name('create');
    Route::post('/', [SetoranController::class, 'store'])->name('store');
});
// ===== AKHIR MODUL SETORAN =====

// Login sementara untuk development (hapus kalau login Titus sudah masuk main)
if (app()->environment('local') && file_exists(base_path('routes/dev.php'))) {
    require base_path('routes/dev.php');
}
