<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockController;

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
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos/orders', [PosController::class, 'store'])->name('orders.store');
        Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/pesanan/{order}/proses', [OrderController::class, 'process'])->name('orders.process');
        Route::post('/pesanan/{order}/selesai', [OrderController::class, 'complete'])->name('orders.complete');
        Route::post('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');

        // [#3 CRUD master / stok harian]
        Route::get('/stok', [StockController::class, 'index'])->name('stock.index');
        Route::post('/stok', [StockController::class, 'update'])->name('stock.update');
    });

    // ===== Owner saja =====
    Route::middleware('role:owner')->group(function () {
// [#9 Dashboard]
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // [#3 CRUD master]
        Route::resource('menus', MenuController::class);
        Route::resource('categories', CategoryController::class)->except(['create', 'show']);
        Route::resource('users', UserController::class)->except(['show']);

        // [#6 #7 Laporan]
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/csv', [ReportController::class, 'csv'])->name('reports.csv');
        Route::get('/laporan/cetak', [ReportController::class, 'print'])->name('reports.print');
    });
});