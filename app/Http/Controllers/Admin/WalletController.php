<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Wallet;
use App\Models\Transaction;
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

        // Ambil data transaksi terbaru + relasi tutor
        $transactions = Transaction::with('tutor')
            ->when(request('search'), function ($q) {
                $q->whereHas('tutor', fn($t) =>
                    $t->where('name', 'like', '%' . request('search') . '%')
                );
            })
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.wallet', compact(
            'totalSaldo',
            'pending',
            'totalTransaksi',
            'transactions'
        ));
    }
}
