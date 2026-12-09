<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {

    // ===== Owner + Staf =====
    Route::middleware('role:owner,staf')->group(function () {
        // TODO M3: PosController (index = layar kasir, store, show, process, complete, cancel)
        // TODO M3: StokHarianController (index, update)
        // Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        // PLACEHOLDER sementara (hapus saat PosController dibuat):
        Route::get('/pos', fn () => view('placeholder', ['title' => 'Kasir (POS)']))->name('pos.index');
    });

    // ===== Owner saja =====
    Route::middleware('role:owner')->group(function () {
        // [#9 Dashboard]
        Route::get('/dashboard', fn () => view('owner.dashboard'))->name('dashboard');

        // [#3 CRUD master]
        Route::resource('menus', MenuController::class);
        Route::resource('categories', CategoryController::class);
        Route::get('/users', fn () => view('placeholder', ['title' => 'Master Pengguna']))->name('users.index');

        // [#6 #7 Laporan]
        Route::get('/laporan', fn () => view('owner.laporan'))->name('reports.index');
    });
});