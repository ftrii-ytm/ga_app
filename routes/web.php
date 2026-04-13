<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BelanjaController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\BiayaController;
use App\Http\Controllers\PerbaikanController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ArsipController;

// 🔒 Redirect root ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// ✅ Halaman dashboard utama setelah login
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ✅ Grup route yang butuh autentikasi
Route::middleware(['auth'])->group(function () {

    // 🧭 Dashboard berdasarkan role
    Route::get('/dashboard/pengaju', [DashboardController::class, 'pengaju'])
        ->name('dashboard.pengaju');
    Route::get('/dashboard/keuangan', [DashboardController::class, 'keuangan'])
        ->name('dashboard.keuangan');
    Route::get('/dashboard/payment', [DashboardController::class, 'payment'])
        ->name('dashboard.payment');

    // 👤 Profile (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

Route::prefix('keuangan')->group(function () {
    Route::get('/', [App\Http\Controllers\KeuanganController::class, 'index'])->name('keuangan.index');
    Route::get('/approve/{id}', [App\Http\Controllers\KeuanganController::class, 'approve'])->name('keuangan.approve');
    Route::get('/reject/{id}', [App\Http\Controllers\KeuanganController::class, 'reject'])->name('keuangan.reject');
});

Route::prefix('payment')->group(function () {
    Route::get('/', [App\Http\Controllers\PaymentController::class, 'index'])->name('payment.index');
    Route::get('/paid/{id}', [App\Http\Controllers\PaymentController::class, 'markPaid'])->name('payment.paid');
});

    // 📦 Modul GA (CRUD)
    Route::resources([
        'belanja'    => BelanjaController::class,
        'asset'      => AssetController::class,
        'biaya'      => BiayaController::class,
        'perbaikan'  => PerbaikanController::class,
        'inventory'  => InventoryController::class,
        'arsip'      => ArsipController::class,
    ]);
});

// ✅ Route bawaan Breeze (login, register, dll)
require __DIR__ . '/auth.php';
