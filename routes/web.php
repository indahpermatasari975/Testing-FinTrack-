<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinancialNotificationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->middleware('throttle:5,1')->name('login.authenticate');
    Route::get('/register', [LoginController::class, 'showRegister'])->name('register');
    Route::post('/register', [LoginController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kategori', CategoryController::class)->except(['show'])->parameters(['kategori' => 'category']);
    Route::resource('akun', AccountController::class)->except(['show'])->parameters(['akun' => 'account']);
    Route::get('/transaksi/export', [TransactionController::class, 'export'])->name('transaksi.export');
    Route::resource('transaksi', TransactionController::class)->except(['show'])->parameters(['transaksi' => 'transaction']);
    Route::resource('anggaran', BudgetController::class)->except(['show'])->parameters(['anggaran' => 'budget']);
    Route::get('/notifikasi', [FinancialNotificationController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/baca-semua', [FinancialNotificationController::class, 'markAllAsRead'])->name('notifikasi.read-all');
    Route::get('/notifikasi/{financialNotification}', [FinancialNotificationController::class, 'show'])->name('notifikasi.show');
    Route::post('/notifikasi/{financialNotification}/baca', [FinancialNotificationController::class, 'markAsRead'])->name('notifikasi.read');
    Route::delete('/notifikasi/{financialNotification}', [FinancialNotificationController::class, 'destroy'])->name('notifikasi.destroy');
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
});
