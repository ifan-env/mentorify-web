<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard admin
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

// Halaman pengguna
Route::view('/admin/pengguna', 'admin.pengguna')->name('admin.pengguna');

// Halaman Tutor
Route::view('/admin/tutor', 'admin.tutor')->name('admin.tutor');

// Halaman Rating
Route::view('/admin/rating', 'admin.rating')->name('admin.rating');