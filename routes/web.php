<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| ATURAN KERJA TIM
|--------------------------------------------------------------------------
| Tiap anggota hanya mengganti baris route fiturnya sendiri (yang masih
| memakai view('placeholder', ...) atau view statis) dengan route ke
| controller buatannya. Jangan menghapus/menggeser baris milik orang lain
| supaya merge di Git tidak bentrok.
*/

Route::middleware('auth')->group(function () {

    // ===== Owner + Staf =====
    Route::middleware('role:owner,staf')->group(function () {
        // [#4 #5 POS & transaksi]
        Route::get('/pos', fn () => view('staf.pos'))->name('pos.index');
        Route::get('/pesanan', fn () => view('staf.pesanan'))->name('orders.index');

        // [#3 CRUD master / stok harian]
        Route::get('/stok', fn () => view('placeholder', ['title' => 'Stok Harian']))->name('stock.index');
    });

    // ===== Owner saja =====
    Route::middleware('role:owner')->group(function () {
// [#9 Dashboard]
        Route::get('/dashboard', fn () => view('owner.dashboard'))->name('dashboard');

        // [#3 CRUD master]
        Route::resource('menus', MenuController::class);
        Route::get('/categories', fn () => view('placeholder', ['title' => 'Master Kategori']))->name('categories.index');
        Route::get('/users', fn () => view('placeholder', ['title' => 'Master Pengguna']))->name('users.index');

        // [#6 #7 Laporan]
        Route::get('/laporan', fn () => view('owner.laporan'))->name('reports.index');
    });
});