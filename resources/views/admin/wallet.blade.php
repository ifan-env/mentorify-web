@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Keuangan
    </h1>

    <p class="text-gray-600">
        Kelola saldo dan transaksi pengguna Mentorify.
    </p>
</div>

<!-- Statistik -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    <!-- Total Saldo -->
    <div class="bg-white rounded-2xl shadow p-5 flex items-center gap-4">

        <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
            <i data-lucide="wallet" class="w-6 h-6 text-green-500"></i>
        </div>

        <div>
            <p class="text-gray-400 text-sm">Total Saldo</p>

            <h3 class="text-3xl font-bold text-green-500">
                Rp {{ number_format($totalSaldo, 0, ',', '.') }}
            </h3>
        </div>

    </div>

    <!-- Penarikan Pending -->
    <div class="bg-white rounded-2xl shadow p-5 flex items-center gap-4">

        <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center">
            <i data-lucide="clock-3" class="w-6 h-6 text-yellow-500"></i>
        </div>

        <div>
            <p class="text-gray-400 text-sm">Penarikan Tertunda</p>

            <h3 class="text-3xl font-bold text-yellow-500">
                {{ $pending }}
            </h3>
        </div>

    </div>

    <!-- Total Transaksi -->
    <div class="bg-white rounded-2xl shadow p-5 flex items-center gap-4">

        <div class="w-12 h-12 rounded-xl bg-cyan-100 flex items-center justify-center">
            <i data-lucide="bar-chart-3" class="w-6 h-6 text-cyan-500"></i>
        </div>

        <div>
            <p class="text-gray-400 text-sm">Total Transaksi</p>

            <h3 class="text-3xl font-bold text-cyan-500">
                {{ $totalTransaksi }}
            </h3>
        </div>

    </div>

</div>

<!-- Panel -->
<div class="bg-purple-100 rounded-2xl p-6">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-2xl font-bold text-purple-600">
            Daftar Transaksi
        </h2>

        <div class="relative w-64">

            <input
                type="text"
                placeholder="Cari transaksi..."
                class="w-full pl-11 pr-4 py-2.5 rounded-xl bg-white border border-gray-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-300">

            <i data-lucide="search"
               class="w-5 h-5 absolute left-4 top-3.5 text-gray-500"></i>

        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden mb-6">

        <table class="w-full text-left">

            <thead class="bg-purple-50 text-gray-700">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Pengguna</th>
                    <th class="p-4">Jenis</th>
                    <th class="p-4">Nominal</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>

            <tbody>

            @forelse($transactions as $trx)

            <tr class="border-t">

                <td class="p-4">#{{ $trx->id }}</td>

                <td class="p-4">
                    {{ $trx->tutor->name ?? '-' }}
                </td>

                <td class="p-4">
                    {{ ucfirst($trx->type) }}
                </td>

                <td class="p-4">
                    Rp {{ number_format($trx->amount,0,',','.') }}
                </td>

                <td class="p-4">
                    {{ $trx->created_at->format('d M Y') }}
                </td>

                <td class="p-4">

                    @if($trx->status == 'paid')
                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm font-semibold">
                            Dibayar
                        </span>
                    @elseif($trx->status == 'pending')
                        <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm font-semibold">
                            Pending
                        </span>
                    @else
                        <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm font-semibold">
                            Gagal
                        </span>
                    @endif

                </td>

            </tr>

            @empty

        <tr>
        <td colspan="6" class="p-10">

            <div class="text-center">

                <div class="flex justify-center mb-3">
                    <i data-lucide="wallet"
                    class="w-10 h-10 text-purple-300"></i>
                </div>

                <p class="text-gray-400 text-lg font-medium">
                    Belum ada transaksi.
                </p>

                <p class="text-gray-300 text-sm mt-1">
                    Data transaksi akan tampil di sini.
                </p>

            </div>

        </td>
        </tr>

        @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="flex justify-center gap-2 flex-wrap">
        {{ $transactions->links() }}
    </div>

    <!-- Daftar Withdrawal -->
    <div class="mt-8">

        <h2 class="text-2xl font-bold text-purple-600 mb-4">
            Daftar Penarikan Dana
        </h2>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full text-left">

                <thead class="bg-purple-50 text-gray-700">
                    <tr>
                        <th class="p-4">Pengajar</th>
                        <th class="p-4">Rekening</th>
                        <th class="p-4">Metode</th>
                        <th class="p-4">Nominal</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($withdrawals as $withdrawal)

                    <tr class="border-t">

                        <td class="p-4">
                            {{ $withdrawal->user->name ?? '-' }}
                        </td>

                        <td class="p-4">
                            {{ $withdrawal->account_number }}
                        </td>

                        <td class="p-4">
                            {{ $withdrawal->method }}
                        </td>

                        <td class="p-4">
                            Rp {{ number_format($withdrawal->final_amount,0,',','.') }}
                        </td>

                        <td class="p-4">

                            @if($withdrawal->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm font-semibold">
                                    Menunggu
                                </span>

                                @elseif($withdrawal->status == 'approved')
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm font-semibold">
                                    Dibayar
                                </span>

                            @else
                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm font-semibold">
                                    Ditolak
                                </span>
                            @endif

                        </td>

                        <td class="p-4">

                            <a href="{{ route('admin.withdrawals.show', $withdrawal->id) }}"
                            class="bg-purple-500 text-white px-3 py-2 rounded-lg text-sm">
                                Detail
                            </a>

                        </td>

                    </tr>

                @empty

                <tr>
                <td colspan="7" class="p-10">

                    <div class="text-center">

                        <div class="flex justify-center mb-3">
                            <i data-lucide="wallet"
                            class="w-10 h-10 text-purple-300"></i>
                        </div>

                        <p class="text-gray-400 text-lg font-medium">
                            Belum ada penarikan dana.
                        </p>

                        <p class="text-gray-300 text-sm mt-1">
                            Data penarikan dana akan tampil di sini.
                        </p>

                    </div>

                </td>
                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>

@endsection
