<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EbookController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\WalletController;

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
Route::view('/admin/pengguna', 'admin.pengguna')->name('admin.pengguna');

// Halaman Tutor
Route::view('/admin/tutor', 'admin.tutor')->name('admin.tutor');

// Halaman Rating
Route::view('/admin/rating', 'admin.rating')->name('admin.rating');
