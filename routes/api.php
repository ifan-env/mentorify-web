<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\EbookController;
use App\Http\Controllers\Api\tutor\ProfileController;
use App\Http\Controllers\Api\tutor\ScheduleController;
use App\Http\Controllers\Api\tutor\WalletController;
use App\Http\Controllers\Api\TutorController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\WithdrawalController;
use App\Http\Controllers\Api\NotificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// PUBLIC â€” tidak butuh login
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// Backward compatibility (old non-prefixed routes)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);

Route::get('/tutors', [TutorController::class, 'index']);
Route::get('/tutors/{id}', [TutorController::class, 'show']);
Route::get('/ebooks', [EbookController::class, 'index']);
// Notifikasi

// Jembatan (Bridge) untuk Redirect Midtrans ke Deep Link Aplikasi Mobile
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

// RUTE WEBHOOK MIDTRANS (Harus publik!)
Route::post('/payment/notification', [CheckoutController::class, 'notificationHandler']);

// Broadcasting channel auth (butuh Sanctum)
Broadcast::routes(['middleware' => ['auth:sanctum']]);

// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// PROTECTED â€” butuh Sanctum token
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/notifications', [NotificationController::class, 'index']);



    // Auth (Prefixed)
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // Backward compatibility (old non-prefixed routes)
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/update-avatar', [AuthController::class, 'updateAvatar']);

    // User
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/user/fcm-token', [App\Http\Controllers\Api\AuthController::class, 'updateFcmToken']);

    // Profile & Tutor
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile/update', [ProfileController::class, 'update']);
    Route::get('/tutor/balance', [WalletController::class, 'getBalance']);
    Route::get('/tutor/transactions', [WalletController::class, 'getTransactions']);
    Route::get('/tutor/dashboard', [\App\Http\Controllers\Api\tutor\DashboardController::class, 'getStats']);
    Route::get('/tutor/schedule', [\App\Http\Controllers\Api\tutor\ScheduleController::class, 'getSchedules']);
    Route::post('/tutor/schedule', [\App\Http\Controllers\Api\tutor\ScheduleController::class, 'store']);
    Route::put('/tutor/schedule/{id}', [\App\Http\Controllers\Api\tutor\ScheduleController::class, 'update']);
    Route::delete('/tutor/schedule/{id}', [\App\Http\Controllers\Api\tutor\ScheduleController::class, 'destroy']);

    // Checkout
    Route::get('/checkout/status/{schedule_id}', [CheckoutController::class, 'getStatus']);
    Route::post('/checkout', [CheckoutController::class, 'process']);
    Route::get('/bookings/{booking}', [BookingController::class, 'show']);
    Route::post('/bookings/{booking}/complete', [BookingController::class, 'complete']);
    Route::post('/bookings/{booking}/review', [BookingController::class, 'review']);

    // Schedules
    Route::get('/my-schedules/{studentId}', [BookingController::class, 'mySchedules']);

    // Withdrawal Routes
    Route::get('/withdrawals', [\App\Http\Controllers\Api\WithdrawalController::class, 'index']);
    Route::post('/withdrawals', [\App\Http\Controllers\Api\WithdrawalController::class, 'store']);
    Route::post('/tutor/withdraw', [\App\Http\Controllers\Api\WithdrawalController::class, 'store']);

    // Chat
    Route::prefix('conversations')->group(function () {
        Route::get('/', [ChatController::class, 'index']);
        Route::post('/', [ChatController::class, 'store']);
        Route::get('/{conversation}', [ChatController::class, 'show']);
        Route::get('/{conversation}/messages', [ChatController::class, 'messages']);
        Route::post('/{conversation}/messages', [ChatController::class, 'sendMessage']);
        Route::post('/{conversation}/read', [ChatController::class, 'markAsRead']);
    });

    Route::get('/unread-count', [ChatController::class, 'unreadCount']);
});

