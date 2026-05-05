<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Transaction;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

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

    // Fungsi Webhook (Sama seperti versi Web, untuk dipanggil otomatis oleh Midtrans saat sukses bayar)
    public function callback(Request $request)
    {
        // Logika update status database transaksi menjadi 'paid' dan booking menjadi 'confirmed'
        // (Bisa kamu gunakan ulang kode Webhook yang sudah ada di project Web kamu!)
    }
}
