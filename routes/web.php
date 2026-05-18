<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\KasirDashboardController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Auth Routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    Route::resource('users', UserController::class)->names([
        'index' => 'admin.users.index',
        'store' => 'admin.users.store',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ]);

    Route::resource('products', ProductController::class)->names([
        'index' => 'admin.products.index',
        'store' => 'admin.products.store',
        'update' => 'admin.products.update',
        'destroy' => 'admin.products.destroy',
    ]);

    Route::get('/sales', [SaleController::class, 'index'])->name('admin.sales.index');
    Route::delete('/sales/{sale}', [SaleController::class, 'destroy'])->name('admin.sales.destroy');
    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');
});

// Kasir Routes
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->group(function () {
    Route::get('/dashboard', [KasirDashboardController::class, 'index'])->name('kasir.dashboard');
    
    Route::get('/pos', [PosController::class, 'index'])->name('kasir.pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('kasir.pos.store');
    Route::get('/pos/receipt/{sale}', [PosController::class, 'showReceipt'])->name('kasir.pos.receipt');
});
