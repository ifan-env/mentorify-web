<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\ReviewController;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin/ebook', [EbookController::class, 'index']);
Route::get('/admin/pemesanan', [BookingController::class, 'index']);
Route::get('/admin/dompet', [WalletController::class, 'index']);
// Dashboard admin
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

// Halaman pengguna
Route::get('/admin/pengguna', [UserController::class, 'index'])->name('admin.pengguna');

// Halaman Tutor
Route::get('/admin/tutor', [TutorController::class, 'index'])->name('admin.tutor');

// Halaman Rating
Route::get('/admin/rating', [ReviewController::class, 'index'])->name('admin.rating');
