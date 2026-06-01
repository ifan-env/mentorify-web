<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Conversation;
use App\Notifications\NewBookingNotification;
use App\Services\TutorPushNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\GoogleMeetService;

class CheckoutController extends Controller
{
    /**
     * Membuat Transaksi Baru dan Mendapatkan Snap URL
     */
    public function process(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
        ]);

        $student = $request->user();
        $schedule = Schedule::with('tutor.tutorProfile')->findOrFail($request->schedule_id);

        $profile = $schedule->tutor?->tutorProfile;
        if (! $profile || $profile->status !== 'approved') {
            return response()->json([
                'message' => 'Mentor belum tersedia untuk dibooking.',
            ], 422);
        }

        $alreadyBooked = Booking::where('schedule_id', $schedule->id)
            ->whereIn('status', ['confirmed', 'pending'])
            ->exists();

        if ($alreadyBooked) {
            return response()->json([
                'message' => 'Jadwal ini sudah dipesan orang lain.',
            ], 422);
        }

        $amount = (int) ($profile->price_per_session ?? 0);
        if ($amount <= 0) {
            return response()->json([
                'message' => 'Harga sesi mentor belum diatur.',
            ], 422);
        }

        try {
            DB::beginTransaction();

            $booking = Booking::create([
                'schedule_id' => $schedule->id,
                'student_id' => $student->id,
                'status' => 'pending',
            ]);

            $transaction = Transaction::create([
                'booking_id' => $booking->id,
                'tutor_id' => $schedule->tutor_id,
                'amount' => $amount,
                'status' => 'pending',
                'type' => 'payment',
            ]);

            $midtransOrderId = 'TRX-' . $transaction->id . '-' . time();

            Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            Config::$isProduction = false;
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id' => $midtransOrderId,
                    'gross_amount' => $amount,
                ],
                'customer_details' => [
                    'first_name' => $student->name,
                    'email' => $student->email,
                ],
                'item_details' => [[
                    'id' => $schedule->id,
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => 'Sesi Mentor: ' . ($schedule->title ?? 'Bimbingan'),
                ]],
                'callbacks' => [
                    'finish' => env('MIDTRANS_FINISH_URL', url('/api/payment/redirect')),
                ],
            ];

            $paymentUrl = Snap::createTransaction($params)->redirect_url;

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Silakan lanjutkan pembayaran',
                'payment_url' => $paymentUrl,
                'transaction_id' => $transaction->id,
                'amount' => $amount,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Checkout Error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Webhook/Notification Handler dari Midtrans
     */
    public function notificationHandler(Request $request)
    {
        $payload = $request->all();
        $orderId = $payload['order_id'];
        $statusCode = $payload['status_code'];
        $grossAmount = $payload['gross_amount'];
        $signatureKey = $payload['signature_key'];
        $transactionStatus = $payload['transaction_status'];

        $serverKey = env('MIDTRANS_SERVER_KEY');

        $mySignatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signatureKey !== $mySignatureKey) {
            return response()->json(['status' => 'error', 'message' => 'Invalid signature!'], 403);
        }

        $parts = explode('-', $orderId);
        $transactionId = $parts[1] ?? str_replace('TRX-', '', $orderId); // Support old and new format
        $transaction = Transaction::find($transactionId);

        if (! $transaction) {
            return response()->json(['status' => 'error', 'message' => 'Transaction not found'], 404);
        }

        $booking = Booking::find($transaction->booking_id);

        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            if ($transaction->status !== 'paid') {
                $transaction->update(['status' => 'paid', 'paid_at' => now()]);
                if ($booking) {
                    if (!$booking->meeting_link) {
                        try {
                            $schedule = $booking->schedule;
                            $meetLink = app(GoogleMeetService::class)
                                ->createMeeting(
                                    $schedule->title,
                                    $schedule->date,
                                    $schedule->start_time,
                                    $schedule->end_time
                                );

                            $booking->update([
                                'status' => 'confirmed',
                                'meeting_link' => $meetLink,
                            ]);
                            Conversation::firstOrCreate(
                                ['booking_id' => $booking->id],
                                [
                                    'student_id' => $booking->student_id,
                                    'tutor_id' => $transaction->tutor_id,
                                    'last_message_at' => now(),
                                ]
                            );
                        } catch (\Exception $e) {
                            Log::error('Google Meet Creation Error in Webhook: ' . $e->getMessage());
                            $booking->update(['status' => 'confirmed']);

                            Conversation::firstOrCreate(
                                    ['booking_id' => $booking->id],
                                    [
                                        'student_id' => $booking->student_id,
                                        'tutor_id' => $transaction->tutor_id,
                                        'last_message_at' => now(),
                                    ]
                                );
                            }
                        }
                    } else {
                        $booking->update(['status' => 'confirmed']);

                        Conversation::firstOrCreate(
                                ['booking_id' => $booking->id],
                                [
                                    'student_id' => $booking->student_id,
                                    'tutor_id' => $transaction->tutor_id,
                                    'last_message_at' => now(),
                                ]
                            );
                        }
                }

                $wallet = Wallet::firstOrCreate(
                    ['user_id' => $transaction->tutor_id],
                    ['balance' => 0]
                );
                $wallet->increment('balance', $transaction->amount);

                $tutor = User::find($transaction->tutor_id);
                if ($tutor && $booking) {
                    $booking->load(['student', 'schedule']);
                    $tutor->notify(new NewBookingNotification($booking));
                    TutorPushNotificationService::notifyNewBooking($booking);
                }
            }
        } elseif ($transactionStatus == 'pending') {
            $transaction->update(['status' => 'pending']);
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $transaction->update(['status' => 'failed']);
            if ($booking) {
                $booking->update(['status' => 'canceled']);
            }
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Cek Status Transaksi untuk UI Flutter
     */
    public function getStatus($schedule_id)
    {
        $user = Auth::user();

        $transaction = Transaction::whereHas('booking', function ($query) use ($schedule_id, $user) {
            $query->where('schedule_id', $schedule_id)
                ->where('student_id', $user->id);
        })
            ->latest()
            ->first();

        if (! $transaction) {
            return response()->json(['status' => 'not_found'], 404);
        }

        return response()->json([
            'status' => $transaction->status,
            'transaction_id' => $transaction->id,
            'amount' => $transaction->amount,
        ]);
    }

}
