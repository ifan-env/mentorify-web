<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;

class WithdrawalController extends Controller
{
    public function show($id)
    {
        $withdrawal = Withdrawal::with('user')
            ->findOrFail($id);

        return view(
            'admin.withdrawal-detail',
            compact('withdrawal')
        );
    }

    public function approve($id)
    {
        $withdrawal = Withdrawal::findOrFail($id);

        $withdrawal->update([
            'status' => 'approved',
        ]);

        return redirect()
            ->route('admin.wallet')
            ->with('success', 'Withdrawal berhasil disetujui');
    }

    public function reject($id)
    {
        $withdrawal = Withdrawal::findOrFail($id);

        $withdrawal->update([
            'status' => 'rejected',
        ]);

        return redirect()
            ->route('admin.wallet')
            ->with('success', 'Withdrawal ditolak');
    }
}
