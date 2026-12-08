<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TenantController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/kamar', [RoomController::class, 'index'])->name('kamar.index');
    Route::get('/kamar/tambah', [RoomController::class, 'create'])->name('kamar.create');
    Route::post('/kamar', [RoomController::class, 'store'])->name('kamar.store');
    Route::get('/kamar/{room}/ubah', [RoomController::class, 'edit'])->name('kamar.edit');
    Route::put('/kamar/{room}', [RoomController::class, 'update'])->name('kamar.update');
    Route::patch('/kamar/{room}/status', [RoomController::class, 'updateStatus'])->name('kamar.status');
    Route::delete('/kamar/{room}', [RoomController::class, 'destroy'])->name('kamar.destroy');

    Route::get('/penghuni', [TenantController::class, 'index'])->name('penghuni.index');
    Route::get('/pembayaran', [PaymentController::class, 'index'])->name('pembayaran.index');
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');

    Route::get('/pengaturan', [SettingsController::class, 'edit'])->name('pengaturan.edit');
    Route::put('/pengaturan', [SettingsController::class, 'update'])->name('pengaturan.update');
});

Route::get('/', [CatalogController::class, 'index'])->name('katalog');
Route::get('/kamar/{room}', [CatalogController::class, 'show'])
    ->whereNumber('room')
    ->name('katalog.show');
