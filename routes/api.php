<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\TutorController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\EbookController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\WithdrawalController;

// ══════════════════════════════════════════
// PUBLIC — tidak butuh login
// ══════════════════════════════════════════

// Mobile auth — dipakai Flutter app
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/bookings', [BookingController::class, 'store']);
Route::get('/my-schedules/{studentId}', [BookingController::class, 'mySchedules']);
Route::get('/tutors', [TutorController::class, 'index']);
Route::get('/tutors/{id}', [TutorController::class, 'show']);
Route::get('/ebooks', [EbookController::class, 'index']);

// Broadcasting channel auth (butuh Sanctum)
Broadcast::routes(['middleware' => ['auth:sanctum']]);

// ══════════════════════════════════════════
// PROTECTED — butuh Sanctum token
// ══════════════════════════════════════════
Route::middleware('auth:sanctum')->group(function () {

    // Mobile auth — dipakai Flutter app
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me',      [AuthController::class, 'me']);
    });

    // Auth (non-prefix, untuk kompatibilitas)
    Route::post('/logout',        [AuthController::class, 'logout']);
    Route::post('/update-avatar', [AuthController::class, 'updateAvatar']);

    // Profile & Tutor
    Route::get('/profile',         [\App\Http\Controllers\Api\tutor\ProfileController::class, 'show']);
    Route::post('/profile/update', [\App\Http\Controllers\Api\tutor\ProfileController::class, 'update']);
    Route::get('/tutor/balance',   [\App\Http\Controllers\Api\tutor\WalletController::class, 'getBalance']);
    Route::get('/tutor/schedule',    [\App\Http\Controllers\Api\tutor\ScheduleController::class, 'getSchedules']);
    Route::post('/tutor/schedule',   [\App\Http\Controllers\Api\tutor\ScheduleController::class, 'store']);
    Route::delete('/tutor/schedule/{id}', [\App\Http\Controllers\Api\tutor\ScheduleController::class, 'destroy']);

    // Checkout
    Route::get('/checkout/status/{schedule_id}', [CheckoutController::class, 'getStatus']);
    Route::post('/checkout',                     [CheckoutController::class, 'process']);

    // User
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Withdrawal
    Route::get('/withdrawals',  [\App\Http\Controllers\Api\WithdrawalController::class, 'index']);
    Route::post('/withdrawals', [\App\Http\Controllers\Api\WithdrawalController::class, 'store']);

    // Chat — dipakai Flutter app
    Route::prefix('conversations')->group(function () {
        Route::get('/',                         [ChatController::class, 'index']);
        Route::post('/',                        [ChatController::class, 'store']);
        Route::get('/{conversation}',           [ChatController::class, 'show']);
        Route::get('/{conversation}/messages',  [ChatController::class, 'messages']);
        Route::post('/{conversation}/messages', [ChatController::class, 'sendMessage']);
        Route::post('/{conversation}/read',     [ChatController::class, 'markAsRead']);
    });
    Route::get('/unread-count', [ChatController::class, 'unreadCount']);
});

// ══════════════════════════════════════════
// WEBHOOK — harus publik
// ══════════════════════════════════════════
Route::post('/payment/notification', [CheckoutController::class, 'notificationHandler']);

Route::get('/payment/redirect', function () {
    return response("
        <html>
            <head>
                <meta name='viewport' content='width=device-width, initial-scale=1'>
                <title>Mengembalikan ke Aplikasi...</title>
                <script>
                    window.onload = function() {
                        window.location.href = 'mentorify://app/payment-finish';
                    };
                </script>
            </head>
            <body style='text-align:center; padding-top:50px; font-family:sans-serif;'>
                <h3>Pembayaran Terkonfirmasi!</h3>
                <p>Sedang membuka kembali aplikasi Mentorify...</p>
                <p>Jika aplikasi tidak terbuka otomatis, <a href='mentorify://app/payment-finish'>klik di sini</a>.</p>
            </body>
        </html>
    ");
});
