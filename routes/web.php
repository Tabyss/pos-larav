<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Belum Login (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Wajib Login (Owner & Kasir)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Kasir (POS)
    Route::get('/', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('/pos/receipt/{invoice}', [PosController::class, 'receipt'])->name('pos.receipt');
    Route::get('/api/products/barcode/{barcode}', [PosController::class, 'findByBarcode'])->name('api.barcode');

    // Khusus Owner (Stok & Laporan Laba Rugi)
    Route::middleware('role:owner')->group(function () {
        Route::resource('products', ProductController::class);
        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');
        Route::post('/expenses', [ReportController::class, 'storeExpense'])->name('expenses.store');
        Route::delete('/expenses/{expense}', [ReportController::class, 'destroyExpense'])->name('expenses.destroy');
    });
});
