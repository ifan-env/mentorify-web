<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Transaction;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use App\Services\GoogleMeetService;

class CheckoutController extends Controller
{
    public function process(Request $request)
    {
        // 1. Validasi kiriman dari Flutter
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'amount' => 'required|numeric',
        ]);

        $student = $request->user(); // Ambil data murid yang sedang login (via Sanctum)
        $schedule = Schedule::findOrFail($request->schedule_id);

        // 2. Simpan ke tabel bookings (Status: pending)
        $booking = Booking::create([
            'schedule_id' => $schedule->id,
            'student_id' => $student->id,
            'status' => 'pending', // Sesuai enum di ERD kamu
        ]);

        // 3. Simpan ke tabel transactions (Status: pending)
        $transaction = Transaction::create([
            'booking_id' => $booking->id,
            'tutor_id' => $schedule->tutor_id,
            'amount' => $request->amount,
            'status' => 'pending',
            'type' => 'payment',
        ]);

        // 4. Konfigurasi Midtrans (Ambil dari .env yang sudah kamu buat untuk Web)
        Config::$serverKey = config('midtrans.server_key'); // Pastikan config/midtrans.php sudah ada
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // 5. Susun Parameter untuk Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => 'TRX-' . $transaction->id . '-' . time(),
                'gross_amount' => $transaction->amount,
            ],
            'customer_details' => [
                'first_name' => $student->name,
                'email' => $student->email,
                'phone' => $student->phone, // Jika ada di database
            ],
            'item_details' => [[
                'id' => $schedule->id,
                'price' => $transaction->amount,
                'quantity' => 1,
                'name' => 'Sesi Mentor: ' . $schedule->title,
            ]]
        ];

        try {
            // 6. Minta URL Pembayaran dari Midtrans
            $paymentUrl = Snap::createTransaction($params)->redirect_url;

            // 7. Kirim URL tersebut ke Flutter!
            return response()->json([
                'status' => 'success',
                'message' => 'Silakan lanjutkan pembayaran',
                'payment_url' => $paymentUrl
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Fungsi Webhook untuk dipanggil otomatis oleh Midtrans saat ada perubahan status pembayaran
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed === $request->signature_key) {
            // Ambil ID transaksi dari order_id (Format: TRX-{id}-{time})
            $parts = explode('-', $request->order_id);
            if (count($parts) >= 2) {
                $transactionId = $parts[1];
                $transaction = Transaction::find($transactionId);
                
                if ($transaction) {
                    $booking = Booking::find($transaction->booking_id);

                    if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {

                        $transaction->update([
                            'status' => 'paid',
                            'paid_at' => now()
                        ]);

                        if ($booking) {

                            if (!$booking->meeting_link) {

                                $schedule = $booking->schedule;

                                $meetLink = app(\App\Services\GoogleMeetService::class)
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

                            } else {

                                $booking->update([
                                    'status' => 'confirmed'
                                ]);
                            }
                        }

                    } elseif (in_array($request->transaction_status, ['cancel', 'deny', 'expire'])) {

                        $transaction->update([
                            'status' => 'failed'
                        ]);

                        if ($booking) {
                            $booking->update([
                                'status' => 'canceled'
                            ]);
                        }
                    }
                }
            }
        }

        return response()->json(['message' => 'Callback processed']);
    }
}
