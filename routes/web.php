<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::resource('items', ItemController::class);

    Route::get('/peminjaman', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::post('/peminjaman', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::patch('/peminjaman/{borrowing}/ajukan-kembali', [BorrowingController::class, 'requestReturn'])->name('borrowings.request_return');
    Route::patch('/peminjaman/{borrowing}/kembali', [BorrowingController::class, 'returnItem'])->name('borrowings.return');
    Route::delete('/peminjaman/{borrowing}', [BorrowingController::class, 'destroy'])->name('borrowings.destroy');
});