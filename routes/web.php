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
