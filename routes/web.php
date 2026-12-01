<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserController;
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

    // Kategori Barang (Menu Utama)
    Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Kelola User (Menu Utama)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle_status');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Peminjaman & Pengembalian (Konfirmasi hanya oleh Admin/Guru)
    Route::get('/peminjaman', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::post('/peminjaman', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::patch('/peminjaman/{borrowing}/kembali', [BorrowingController::class, 'returnItem'])->name('borrowings.return');
    Route::delete('/peminjaman/{borrowing}', [BorrowingController::class, 'destroy'])->name('borrowings.destroy');
});