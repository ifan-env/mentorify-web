<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        $totalSaldo     = Wallet::sum('balance');
        $pending        = Withdrawal::where('status', 'pending')->count();
        $totalTransaksi = Transaction::where('status', 'paid')->count();

        $transactions = Transaction::with('tutor')
            ->when($request->search, function ($q) use ($request) {
                $q->whereHas('tutor', fn($s) => $s->where('name', 'like', '%' . $request->search . '%'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.wallet', compact('totalSaldo', 'pending', 'totalTransaksi', 'transactions'));
    }
}
