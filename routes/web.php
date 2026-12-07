<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinancialNotificationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// ==========================================
// ROUTE PEMICU CRON JOB EKSTERNAL
// ==========================================

Route::get('/cron-fintrack-2000', function () {
    Artisan::call('notifications:daily-expense-summary');

    return response('OK', 200);
});

// ==========================================
// ROUTE LOGIN DAN REGISTER
// Hanya bisa diakses pengguna yang belum login
// ==========================================

Route::middleware('guest')->group(function (): void {

    // Halaman login
    Route::get('/login', [LoginController::class, 'show'])
        ->name('login');

    // Proses login
    Route::post('/login', [LoginController::class, 'authenticate'])
        ->middleware('throttle:5,1')
        ->name('login.authenticate');

    // Halaman register
    Route::get('/register', [LoginController::class, 'showRegister'])
        ->name('register');

    // Proses register
    Route::post('/register', [LoginController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});

// ==========================================
// ROUTE PENGGUNA YANG SUDAH LOGIN
// ==========================================

Route::middleware('auth')->group(function (): void {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Kategori
    Route::resource('kategori', CategoryController::class)
        ->except(['show'])
        ->parameters([
            'kategori' => 'category',
        ]);

    // Akun
    Route::resource('akun', AccountController::class)
        ->except(['show'])
        ->parameters([
            'akun' => 'account',
        ]);

    // Export transaksi
    Route::get('/transaksi/export', [TransactionController::class, 'export'])
        ->name('transaksi.export');

    // Transaksi
    Route::resource('transaksi', TransactionController::class)
        ->except(['show'])
        ->parameters([
            'transaksi' => 'transaction',
        ]);

    // Anggaran
    Route::resource('anggaran', BudgetController::class)
        ->except(['show'])
        ->parameters([
            'anggaran' => 'budget',
        ]);

    // Notifikasi
    Route::get('/notifikasi', [FinancialNotificationController::class, 'index'])
        ->name('notifikasi.index');

    Route::post('/notifikasi/baca-semua', [FinancialNotificationController::class, 'markAllAsRead'])
        ->name('notifikasi.read-all');

    Route::get('/notifikasi/{financialNotification}', [FinancialNotificationController::class, 'show'])
        ->name('notifikasi.show');

    Route::post('/notifikasi/{financialNotification}/baca', [FinancialNotificationController::class, 'markAsRead'])
        ->name('notifikasi.read');

    Route::delete('/notifikasi/{financialNotification}', [FinancialNotificationController::class, 'destroy'])
        ->name('notifikasi.destroy');

    // Laporan
    Route::get('/laporan', [ReportController::class, 'index'])
        ->name('laporan.index');
});
