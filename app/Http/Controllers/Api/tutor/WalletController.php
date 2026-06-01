<?php

namespace App\Http\Controllers\Api\tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Transaction;
use Carbon\Carbon;

class WalletController extends Controller
{
    /**
     * Mengambil saldo tutor yang sedang login.
     * Digunakan oleh aplikasi Flutter untuk menampilkan balance di dashboard/withdraw page.
     */
    public function getBalance(Request $request)
    {
        $user = $request->user();
        
        // Mengambil data wallet terkait user
        $wallet = $user->wallet;
        
        // Jika wallet belum ada, anggap saldo 0
        $balance = $wallet ? $wallet->balance : 0;

        // Hitung total pendapatan hari ini (transaksi berbayar sukses hari ini)
        $todayBalance = Transaction::where('tutor_id', $user->id)
            ->where('status', 'paid')
            ->whereDate('paid_at', Carbon::today())
            ->sum('amount');

        return response()->json([
            'status' => 'success',
            'message' => 'Data saldo tutor berhasil diambil',
            'data' => [
                'balance' => (int) $balance,
                'today_balance' => (int) $todayBalance
            ]
        ]);
    }

    /**
     * Mengambil riwayat transaksi saldo masuk (dari booking kelas).
     */
    public function getTransactions(Request $request)
    {
        $user = $request->user();
        
        $transactions = Transaction::with(['booking.student', 'booking.schedule'])
            ->where('tutor_id', $user->id)
            ->where('status', 'paid')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($trx) {
                return [
                    'id' => $trx->id,
                    'amount' => $trx->amount,
                    'status' => $trx->status,
                    'student_name' => $trx->booking && $trx->booking->student ? $trx->booking->student->name : 'Siswa',
                    'description' => $trx->booking && $trx->booking->schedule ? 'Kelas: ' . $trx->booking->schedule->title : 'Pembayaran Kelas',
                    'created_at' => $trx->created_at,
                    'paid_at' => $trx->paid_at,
                ];
            });

        return response()->json([
            'status' => 'success',
            'message' => 'Data transaksi berhasil diambil',
            'data' => $transactions
        ]);
    }
}
