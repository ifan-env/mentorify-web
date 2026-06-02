<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\Withdrawal;

class WalletController extends Controller
{
    public function index()
    {
        // Total seluruh saldo user
        $totalSaldo = Wallet::sum('balance');

        // Jumlah penarikan yang masih pending
        $pending = Withdrawal::where('status', 'pending')->count();

        // Hanya transaksi sukses / paid
        $totalTransaksi = Transaction::where('status', 'paid')->count();

        // Data transaksi
        $transactions = Transaction::with('tutor')
            ->latest('created_at')
            ->paginate(10);

        // Data withdrawal
        $withdrawals = Withdrawal::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.wallet', compact(
            'totalSaldo',
            'pending',
            'totalTransaksi',
            'transactions',
            'withdrawals'
        ));
    }
}
