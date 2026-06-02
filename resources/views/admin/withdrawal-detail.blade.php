@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-2xl shadow p-6">

    <a href="{{ route('admin.wallet') }}"
       class="inline-flex items-center bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg mb-6">
        ← Kembali
    </a>

    <h1 class="text-2xl font-bold text-purple-600 mb-6">
        Detail Penarikan Dana
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            <p class="text-sm text-gray-500">Nama Pengajar</p>
            <p class="font-semibold text-lg">
                {{ $withdrawal->user->name ?? '-' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Metode</p>
            <p class="font-semibold text-lg">
                {{ $withdrawal->method }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Nama Rekening</p>
            <p class="font-semibold text-lg">
                {{ $withdrawal->account_name }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Nomor Rekening</p>
            <p class="font-semibold text-lg">
                {{ $withdrawal->account_number }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Jumlah Penarikan</p>
            <p class="font-semibold text-lg">
                Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Biaya Admin</p>
            <p class="font-semibold text-lg">
                Rp {{ number_format($withdrawal->fee, 0, ',', '.') }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Jumlah Transfer</p>
            <p class="font-semibold text-lg text-green-600">
                Rp {{ number_format($withdrawal->final_amount, 0, ',', '.') }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Status</p>

            @if($withdrawal->status == 'pending')
                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm font-semibold">
                    Menunggu
                </span>
            @elseif($withdrawal->status == 'approved')
                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm font-semibold">
                    Sudah Dibayar
                </span>
            @else
                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm font-semibold">
                    Ditolak
                </span>
            @endif

        </div>

    </div>

    @if($withdrawal->status == 'pending')

    <div class="flex gap-3 mt-8">

        <form action="{{ route('admin.withdrawals.approve', $withdrawal->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin penarikan dana ini sudah dibayar?')">
            @csrf
            <button
                type="submit"
                class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-lg">
                Setujui Penarikan
            </button>
        </form>

        <form action="{{ route('admin.withdrawals.reject', $withdrawal->id) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menolak penarikan dana ini?')">
            @csrf
            <button
                type="submit"
                class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg">
                Tolak Penarikan
            </button>
        </form>

    </div>

    @endif

</div>

@endsection
