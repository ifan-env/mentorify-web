@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Manajemen Keuangan</h1>
    <p class="text-gray-400 text-sm mt-0.5">Pantau saldo dan transaksi pengguna Mentorify</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
            <i data-lucide="wallet" class="w-6 h-6 text-emerald-500"></i>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Total Saldo</p>
            <p class="text-2xl font-bold text-emerald-600 mt-0.5">
                Rp {{ number_format($totalSaldo, 0, ',', '.') }}
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-amber-100 flex items-center justify-center flex-shrink-0">
            <i data-lucide="clock" class="w-6 h-6 text-amber-500"></i>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Penarikan Tertunda</p>
            <p class="text-2xl font-bold text-amber-600 mt-0.5">{{ $pending }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-cyan-100 flex items-center justify-center flex-shrink-0">
            <i data-lucide="bar-chart-3" class="w-6 h-6 text-cyan-500"></i>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Transaksi Sukses</p>
            <p class="text-2xl font-bold text-cyan-600 mt-0.5">{{ $totalTransaksi }}</p>
        </div>
    </div>

</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <div>
            <h2 class="text-base font-bold text-gray-700">Daftar Transaksi</h2>
            <p class="text-xs text-gray-400 mt-0.5">{{ $transactions->total() }} total transaksi</p>
        </div>

        <form method="GET" class="relative">
            <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                <i data-lucide="search" class="w-4 h-4"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama tutor..."
                class="pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg w-56
                       focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition">
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    <th class="px-6 py-3 text-left">ID</th>
                    <th class="px-6 py-3 text-left">Tutor</th>
                    <th class="px-6 py-3 text-left">Jenis</th>
                    <th class="px-6 py-3 text-right">Nominal</th>
                    <th class="px-6 py-3 text-left">Tanggal</th>
                    <th class="px-6 py-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($transactions as $trx)
                <tr class="hover:bg-gray-50/70 transition">
                    <td class="px-6 py-4 font-mono text-gray-400 text-xs">#{{ $trx->id }}</td>

                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-cyan-100 text-cyan-600 font-bold text-xs
                                        flex items-center justify-center flex-shrink-0">
                                {{ strtoupper(substr($trx->tutor->name ?? 'U', 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-800">{{ $trx->tutor->name ?? '-' }}</span>
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        @php
                            $typeClass = match(strtolower($trx->type ?? '')) {
                                'credit', 'income' => 'bg-emerald-50 text-emerald-600',
                                'debit', 'withdrawal' => 'bg-red-50 text-red-500',
                                default => 'bg-gray-100 text-gray-500',
                            };
                        @endphp
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $typeClass }}">
                            {{ ucfirst($trx->type ?? '-') }}
                        </span>
                    </td>

                    <td class="px-6 py-4 text-right font-semibold text-gray-700">
                        Rp {{ number_format($trx->amount, 0, ',', '.') }}
                    </td>

                    <td class="px-6 py-4 text-gray-400 text-xs">
                        {{ $trx->created_at->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4">
                        @php
                            $statusMap = [
                                'paid'    => 'bg-emerald-50 text-emerald-600 ring-emerald-200',
                                'pending' => 'bg-amber-50 text-amber-600 ring-amber-200',
                            ];
                            $cls = $statusMap[$trx->status] ?? 'bg-red-50 text-red-500 ring-red-200';
                            $lbl = ['paid' => 'Dibayar', 'pending' => 'Pending'][$trx->status] ?? 'Gagal';
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 {{ $cls }}">
                            {{ $lbl }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-20 text-center">
                        <div class="flex flex-col items-center gap-3 text-gray-300">
                            <i data-lucide="wallet" class="w-14 h-14"></i>
                            <p class="text-base font-semibold text-gray-400">Belum ada transaksi</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transactions->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
        <p class="text-xs text-gray-400">
            Menampilkan {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }} dari {{ $transactions->total() }} transaksi
        </p>
        {{ $transactions->links() }}
    </div>
    @endif

</div>

@endsection
