@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Pemesanan</h1>
        <p class="text-gray-400 text-sm mt-0.5">Kelola seluruh data pemesanan Mentorify</p>
    </div>
    <div class="bg-purple-50 rounded-2xl px-6 py-3 text-center">
        <p class="text-3xl font-bold text-purple-600">{{ $bookings->total() }}</p>
        <p class="text-xs text-purple-400 font-medium tracking-wide uppercase mt-0.5">Total Pemesanan</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <form method="GET" class="relative">
            <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                <i data-lucide="search" class="w-4 h-4"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama siswa..."
                class="pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg w-64
                       focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition">
        </form>

        <form method="GET" class="flex items-center gap-2">
            @if(request('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
            @endif
            <select name="status" onchange="this.form.submit()"
                class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-white
                       focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition text-gray-600">
                <option value="">Semua Status</option>
                <option value="pending"   {{ request('status') === 'pending'    ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ request('status') === 'confirmed'  ? 'selected' : '' }}>Dikonfirmasi</option>
                <option value="completed" {{ request('status') === 'completed'  ? 'selected' : '' }}>Selesai</option>
                <option value="cancelled" {{ request('status') === 'cancelled'  ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    <th class="px-6 py-3 text-left">ID</th>
                    <th class="px-6 py-3 text-left">Siswa</th>
                    <th class="px-6 py-3 text-left">Tutor</th>
                    <th class="px-6 py-3 text-left">Tanggal Sesi</th>
                    <th class="px-6 py-3 text-left">Dibuat</th>
                    <th class="px-6 py-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50/70 transition">
                    <td class="px-6 py-4 font-mono text-gray-400 text-xs">#{{ $booking->id }}</td>

                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 font-bold text-xs
                                        flex items-center justify-center flex-shrink-0">
                                {{ strtoupper(substr($booking->student->name ?? 'U', 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-800">{{ $booking->student->name ?? '-' }}</span>
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 font-bold text-xs flex items-center justify-center flex-shrink-0">
                                {{ strtoupper(substr($booking->schedule->tutor->name ?? 'T', 0, 1)) }}
                            </div>
                            <span class="text-gray-700">{{ $booking->schedule->tutor->name ?? '-' }}</span>
                        </div>
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        @if($booking->schedule?->date)
                            <div class="flex items-center gap-1.5">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 text-gray-400"></i>
                                {{ \Carbon\Carbon::parse($booking->schedule->date)->format('d M Y') }}
                            </div>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>

                    <td class="px-6 py-4 text-gray-400 text-xs">
                        {{ $booking->created_at->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4">
                        @php
                            $statusMap = [
                                'pending'   => ['bg-amber-50 text-amber-600 ring-amber-200',   'Pending'],
                                'confirmed' => ['bg-blue-50 text-blue-600 ring-blue-200',       'Dikonfirmasi'],
                                'completed' => ['bg-emerald-50 text-emerald-600 ring-emerald-200', 'Selesai'],
                            ];
                            [$cls, $label] = $statusMap[$booking->status] ?? ['bg-red-50 text-red-500 ring-red-200', 'Dibatalkan'];
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 {{ $cls }}">
                            {{ $label }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-20 text-center">
                        <div class="flex flex-col items-center gap-3 text-gray-300">
                            <i data-lucide="calendar-x-2" class="w-14 h-14"></i>
                            <p class="text-base font-semibold text-gray-400">Belum ada data pemesanan</p>
                            @if(request('search') || request('status'))
                                <p class="text-sm text-gray-400">Coba ubah filter pencarian</p>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
        <p class="text-xs text-gray-400">
            Menampilkan {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} dari {{ $bookings->total() }} pemesanan
        </p>
        {{ $bookings->links() }}
    </div>
    @endif

</div>

@endsection
