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

        $required = ['order_id', 'status_code', 'gross_amount', 'signature_key', 'transaction_status'];
        foreach ($required as $key) {
            if (! array_key_exists($key, $payload) || $payload[$key] === null || $payload[$key] === '') {
                return response()->json(['status' => 'error', 'message' => 'Invalid notification payload'], 400);
            }
        }

        $orderId = $payload['order_id'];
        $statusCode = $payload['status_code'];
        $grossAmount = $payload['gross_amount'];
        $signatureKey = $payload['signature_key'];
        $transactionStatus = $payload['transaction_status'];

        $serverKey = env('MIDTRANS_SERVER_KEY');
        if (! $serverKey) {
            Log::error('Midtrans notification: MIDTRANS_SERVER_KEY tidak di-set');

            return response()->json(['status' => 'error', 'message' => 'Server misconfigured'], 500);
        }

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
        $user = auth()->user();

        // Cari transaksi terbaru yang berhubungan dengan jadwal ini
        $transaction = Transaction::whereHas('booking', function ($query) use ($schedule_id, $user) {
            $query->where('schedule_id', $schedule_id)
                ->where('student_id', $user->id);
        })
            ->latest()
            ->first();

        if (!$transaction) {
            return response()->json(['status' => 'not_found'], 404);
        }

        return response()->json([
            'status' => $transaction->status, // Mengembalikan 'paid', 'pending', atau 'failed'
            'transaction_id' => $transaction->id
        ]);
    }
}
