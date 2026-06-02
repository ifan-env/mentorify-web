<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WithdrawalController extends Controller
{
    public function index(Request $request)
    {
        $withdrawals = $request->user()->withdrawals()->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar penarikan berhasil diambil',
            'data' => $withdrawals,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'account_name' => 'nullable|string',
            'recipient_name' => 'nullable|string',
            'account_number' => 'nullable|string',
            'account' => 'nullable|string',
            'method' => 'required|string',
            'amount' => 'required|numeric|min:10000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $accountName = $request->account_name ?? $request->recipient_name;
        $accountNumber = $request->account_number ?? $request->account;

        if (empty($accountName) || empty($accountNumber)) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: Nama akun dan nomor rekening wajib diisi.'
            ], 422);
        }

        $user = $request->user();
        $amount = $request->amount;
        $fee = 2500.00; // Biaya admin penarikan flat Rp 2.500 sesuai Gambar 2
        $finalAmount = $amount - $fee;

        // Cek saldo
        $wallet = $user->wallet;
        if (! $wallet || $wallet->balance < $amount) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo tidak mencukupi',
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Buat record withdrawal
            $withdrawal = Withdrawal::create([
                'user_id' => $user->id,
                'account_name' => $accountName,
                'account_number' => $accountNumber,
                'method' => $request->method,
                'amount' => $amount,
                'fee' => $fee,
                'final_amount' => $finalAmount,
                'status' => 'pending',
            ]);

            // Potong saldo wallet
            $wallet->balance -= $amount;
            $wallet->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permintaan penarikan berhasil diajukan',
                'data' => $withdrawal,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses penarikan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
