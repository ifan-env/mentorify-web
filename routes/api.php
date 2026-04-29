<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// Route ini terbuka (tidak perlu token)
Route::post('/login', [AuthController::class, 'login']);

// Route ini tertutup (hanya bisa diakses kalau punya token / sudah login)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Contoh untuk mengambil data profil user yang sedang login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
