<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Transaction;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\Log;
use App\Models\User; // 🔥 Wajib import Model User untuk memanggil Tutor
use App\Notifications\NewBookingNotification;

class CheckoutController extends Controller
{
    /**
     * Membuat Transaksi Baru dan Mendapatkan Snap URL
     */
    public function process(Request $request)
    {
        // 1. Validasi kiriman dari Flutter
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'amount' => 'required|numeric',
        ]);

        $student = $request->user();
        $schedule = Schedule::findOrFail($request->schedule_id);

        try {
            // 2. Simpan ke tabel bookings (Status: pending)
            $booking = Booking::create([
                'schedule_id' => $schedule->id,
                'student_id' => $student->id,
                'status' => 'pending',
            ]);

            // 3. Simpan ke tabel transactions
            // Kita tidak menyimpan order_id di sini karena kolomnya tidak ada di DB
            $transaction = Transaction::create([
                'booking_id' => $booking->id,
                'tutor_id' => $schedule->tutor_id,
                'amount' => $request->amount,
                'status' => 'pending',
                'type' => 'payment',
            ]);

            // 4. Buat Order ID khusus untuk Midtrans menggunakan ID Transaksi
            // Contoh: Jika ID transaksi adalah 10, maka order_id di Midtrans adalah TRX-10
            $midtransOrderId = 'TRX-' . $transaction->id;

            // 5. Konfigurasi Midtrans (Ambil Server Key dari .env)
            Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            Config::$isProduction = false;
            Config::$isSanitized = true;
            Config::$is3ds = true;

            // 6. Susun Parameter untuk Midtrans
            $params = [
                'transaction_details' => [
                    'order_id' => $midtransOrderId,
                    'gross_amount' => (int) $transaction->amount,
                ],
                'customer_details' => [
                    'first_name' => $student->name,
                    'email' => $student->email,
                ],
                'item_details' => [[
                    'id' => $schedule->id,
                    'price' => (int) $transaction->amount,
                    'quantity' => 1,
                    'name' => 'Sesi Mentor: ' . ($schedule->title ?? 'Bimbingan'),
                ]],
                'callbacks' => [
                    'finish' => env('MIDTRANS_FINISH_URL', 'https://brenna-nonimbricate-randall.ngrok-free.dev/api/payment/redirect')
                ]
            ];

            // 7. Dapatkan URL Pembayaran
            $paymentUrl = Snap::createTransaction($params)->redirect_url;

            return response()->json([
                'status' => 'success',
                'message' => 'Silakan lanjutkan pembayaran',
                'payment_url' => $paymentUrl,
                'transaction_id' => $transaction->id // Mengirim ID asli untuk pengecekan di Flutter
            ]);
        } catch (\Exception $e) {
            Log::error('Checkout Error: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal memproses transaksi: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Webhook/Notification Handler dari Midtrans
     */
    public function notificationHandler(Request $request)
    {
        $payload = $request->all();
        $orderId = $payload['order_id']; // Contoh: TRX-10
        $statusCode = $payload['status_code'];
        $grossAmount = $payload['gross_amount'];
        $signatureKey = $payload['signature_key'];
        $transactionStatus = $payload['transaction_status'];

        $serverKey = env('MIDTRANS_SERVER_KEY');

        // 1. Verifikasi Signature Key
        $mySignatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signatureKey !== $mySignatureKey) {
            return response()->json(['status' => 'error', 'message' => 'Invalid signature!'], 403);
        }

        // 2. Ambil ID Transaksi asli dengan membuang "TRX-"
        $transactionId = str_replace('TRX-', '', $orderId);

        // Cari Transaksi di database berdasarkan Primary Key (id)
        $transaction = Transaction::find($transactionId);

        if (!$transaction) {
            return response()->json(['status' => 'error', 'message' => 'Transaction not found'], 404);
        }

        // 3. Update Status Transaksi & Booking
        $booking = Booking::find($transaction->booking_id);

        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            $transaction->update(['status' => 'paid', 'paid_at' => now()]);
            if ($booking) $booking->update(['status' => 'confirmed']);

            $tutor = User::find($transaction->tutor_id);

            if ($tutor) {
                // Panggil relasi 'student' agar nama murid bisa dibaca oleh Notifikasi
                $booking->load('student');

                // Tembakkan notifikasi ke sistem (Masuk Database & Broadcast Reverb)
                $tutor->notify(new NewBookingNotification($booking));
            }
        } else if ($transactionStatus == 'pending') {
            $transaction->update(['status' => 'pending']);
        } else if (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $transaction->update(['status' => 'failed']);
            if ($booking) $booking->update(['status' => 'canceled']);
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Cek Status Transaksi untuk UI Flutter
     */
    public function getStatus($schedule_id)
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
                        // Pembayaran Sukses
                        if ($transaction->status !== 'paid') {
                            $transaction->update(['status' => 'paid', 'paid_at' => now()]);
                            if ($booking) {
                                $booking->update(['status' => 'confirmed']);
                            }

                            // Tambah saldo wallet tutor
                            $wallet = \App\Models\Wallet::firstOrCreate(
                                ['user_id' => $transaction->tutor_id],
                                ['balance' => 0]
                            );
                            $wallet->increment('balance', $transaction->amount);
                        }
                    } elseif (in_array($request->transaction_status, ['cancel', 'deny', 'expire'])) {
                        // Pembayaran Gagal atau Kadaluarsa
                        $transaction->update(['status' => 'failed']);
                        if ($booking) {
                            $booking->update(['status' => 'canceled']);
                        }
                    }
                }
            }
        }

        return response()->json([
            'status' => $transaction->status, // Mengembalikan 'paid', 'pending', atau 'failed'
            'transaction_id' => $transaction->id
        ]);
    }
}
