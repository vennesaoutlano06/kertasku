<?php

use App\Http\Controllers\Admin\PenarikanController as AdminPenarikanController;
use App\Http\Controllers\Admin\VerifikasiSetoranController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenarikanController;
use App\Http\Controllers\SaldoController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }

    return redirect()->route('login');
});

// Halaman untuk yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Halaman yang wajib login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Area User (Nasabah)
    Route::middleware('role:user')->group(function () {
               Route::get('/dashboard', [DashboardController::class, 'user'])->name('user.dashboard');

        // Modul Setoran User (Outlano)
        Route::prefix('setoran')->name('setoran.')->group(function () {
            Route::get('/', [SetoranController::class, 'index'])->name('index');
            Route::get('/create', [SetoranController::class, 'create'])->name('create');
            Route::post('/', [SetoranController::class, 'store'])->name('store');
        });

        // Modul Saldo dan Penarikan User (George)
        Route::get('/saldo', [SaldoController::class, 'index'])->name('saldo.index');
        Route::prefix('penarikan')->name('penarikan.')->group(function () {
            Route::get('/', [PenarikanController::class, 'index'])->name('index');
            Route::post('/', [PenarikanController::class, 'store'])->name('store');
        });
    });

    // Area Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
        Route::get('/laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');

        // CRUD Pengguna (Titus)
        Route::resource('users', UserController::class)->except(['show']);

        // Verifikasi Setoran Admin (Outlano)
        Route::prefix('setoran')->name('setoran.')->group(function () {
            Route::get('/', [VerifikasiSetoranController::class, 'index'])->name('index');
            Route::get('/{setoran}', [VerifikasiSetoranController::class, 'show'])->name('show');
            Route::post('/{setoran}/verifikasi', [VerifikasiSetoranController::class, 'verifikasi'])->name('verifikasi');
            Route::post('/{setoran}/tolak', [VerifikasiSetoranController::class, 'tolak'])->name('tolak');
        });

        // Persetujuan Penarikan (George)
        Route::prefix('penarikan')->name('penarikan.')->group(function () {
            Route::get('/', [AdminPenarikanController::class, 'index'])->name('index');
            Route::post('/{penarikan}/setujui', [AdminPenarikanController::class, 'setujui'])->name('setujui');
            Route::post('/{penarikan}/tolak', [AdminPenarikanController::class, 'tolak'])->name('tolak');
        });
    });
        // CRUD Jenis Kertas Admin (Tegar)
        Route::resource('jenis-kertas', \App\Http\Controllers\JenisKertasController::class)
            ->parameters(['jenis-kertas' => 'jenisKertas'])
            ->except('show')
            ->middleware(['auth', 'role:admin']);
});

foreach (glob(base_path('routes/modul/*.php')) as $berkas) {
require $berkas;
}
