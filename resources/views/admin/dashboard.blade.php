@extends('layouts.admin')

@section('content')

<!-- Welcome -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Beranda
    </h1>

    <p class="text-gray-600">
        Selamat datang, {{ $namaAdmin }} 👋
    </p>
</div>

<!-- Main Dashboard -->
<div class="bg-purple-100 rounded-2xl p-6 space-y-6">

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

        <!-- Mahasiswa -->
        <div class="bg-white rounded-xl p-5 shadow flex items-center gap-4">
            <i data-lucide="users" class="w-8 h-8 text-orange-400"></i>

            <div>
                <p class="text-sm text-gray-500">Total Mahasiswa</p>
                <h2 class="text-2xl font-bold">
                    {{ $totalMahasiswa }}
                </h2>
            </div>
        </div>

        <!-- Pengajar -->
        <div class="bg-white rounded-xl p-5 shadow flex items-center gap-4">
            <i data-lucide="graduation-cap" class="w-8 h-8 text-cyan-400"></i>

            <div>
                <p class="text-sm text-gray-500">Total Pengajar</p>
                <h2 class="text-2xl font-bold">
                    {{ $totalPengajar }}
                </h2>
            </div>
        </div>

        <!-- Pemesanan -->
        <div class="bg-white rounded-xl p-5 shadow flex items-center gap-4">
            <i data-lucide="calendar-check" class="w-8 h-8 text-amber-400"></i>

            <div>
                <p class="text-sm text-gray-500">Total Pemesanan</p>
                <h2 class="text-2xl font-bold">
                    {{ $totalPemesanan }}
                </h2>
            </div>
        </div>

        <!-- Transaksi -->
        <div class="bg-white rounded-xl p-5 shadow flex items-center gap-4">
            <i data-lucide="wallet" class="w-8 h-8 text-pink-400"></i>

            <div>
                <p class="text-sm text-gray-500">Total Transaksi</p>
                <h2 class="text-2xl font-bold">
                    {{ $totalTransaksi }}
                </h2>
            </div>
        </div>

    </div>

    <!-- Tengah -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <!-- Statistik Pemesanan -->
        <div class="bg-white rounded-xl shadow min-h-[320px] flex flex-col">

            <div class="border-b px-5 py-3 font-semibold text-gray-700">
                Statistik Pemesanan
            </div>

            <div class="p-5 flex-1">
                <canvas id="bookingChart" class="w-full h-full"></canvas>
            </div>

        </div>

        <!-- Persetujuan Pengajar -->
        <div class="bg-white rounded-xl shadow min-h-[320px]">

            <div class="border-b px-5 py-3 font-semibold text-gray-700">
                Persetujuan Pengajar
            </div>

            <div class="space-y-3 p-5">

                @forelse($pendingTutors as $tutor)

                <div class="flex items-center justify-between bg-gray-50 border rounded-xl p-4">

                    <div>
                        <h4 class="font-semibold text-gray-800">
                            {{ $tutor->user->name ?? '-' }}
                        </h4>

                        <p class="text-sm text-gray-400">
                            Menunggu persetujuan
                        </p>
                    </div>

                    <div class="flex gap-2">

                        <!-- Approve -->
                        <form action="/admin/tutor/{{ $tutor->id }}/approve"
                              method="POST">

                            @csrf

                            <button
                                class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg text-sm">

                                Approve
                            </button>

                        </form>

                        <!-- Reject -->
                        <form action="/admin/tutor/{{ $tutor->id }}/reject"
                              method="POST">

                            @csrf

                            <button
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm">

                                Reject
                            </button>

                        </form>

                    </div>

                </div>

                @empty

                <p class="text-gray-400">
                    Tidak ada pengajar yang menunggu persetujuan.
                </p>

                @endforelse

            </div>

        </div>

    </div>

    <!-- Bawah -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- Riwayat Pemesanan -->
        <div class="bg-white rounded-xl shadow xl:col-span-2 min-h-[260px]">

            <div class="border-b px-5 py-3 font-semibold text-gray-700">
                Riwayat Pemesanan Terbaru
            </div>

            <div class="space-y-3 p-5">

                @forelse($recentBookings as $booking)

                <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 border">

                    <div>

                        <h4 class="font-semibold text-gray-800">
                            {{ $booking->student->name ?? '-' }}
                        </h4>

                        <p class="text-sm text-gray-400">
                            Tutor:
                            {{ $booking->schedule->tutor->name ?? '-' }}
                        </p>

                    </div>

                    <div class="text-right">

                        <p class="text-sm text-gray-500">
                            {{ $booking->created_at->format('d M Y') }}
                        </p>

                        @if($booking->status == 'pending')

                            <span class="text-yellow-500 font-semibold text-sm">
                                Pending
                            </span>

                        @elseif($booking->status == 'confirmed')

                            <span class="text-blue-500 font-semibold text-sm">
                                Dikonfirmasi
                            </span>

                        @elseif($booking->status == 'completed')

                            <span class="text-green-500 font-semibold text-sm">
                                Selesai
                            </span>

                        @else

                            <span class="text-red-500 font-semibold text-sm">
                                Dibatalkan
                            </span>

                        @endif

                    </div>

                </div>

                @empty

                <p class="text-gray-400">
                    Belum ada pemesanan terbaru.
                </p>

                @endforelse

            </div>

        </div>

        <!-- Penilaian -->
        <div class="bg-white rounded-xl shadow min-h-[320px] flex flex-col">

            <div class="border-b px-5 py-3 font-semibold text-gray-700">
                Penilaian Terbaik
            </div>

            <div class="space-y-3 p-5 flex-1">

@forelse($bestReviews as $review)

<div class="bg-gray-50 border rounded-xl p-4">

    <div class="flex items-center justify-between mb-2">

        <h4 class="font-semibold text-gray-800">
            {{ $review->booking->schedule->tutor->name ?? '-' }}
        </h4>

        <span class="text-yellow-500 font-bold">
            ⭐ {{ $review->rating }}
        </span>

    </div>

    <p class="text-sm text-gray-500">
        "{{ $review->comment }}"
    </p>

</div>

@empty

<p class="text-gray-400">
    Belum ada penilaian.
</p>

@endforelse

</div>

        </div>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('bookingChart');

    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    const gradient = ctx.createLinearGradient(0, 0, 0, 400);

    gradient.addColorStop(0, 'rgba(168, 85, 247, 1)');
    gradient.addColorStop(1, 'rgba(192, 132, 252, 0.7)');

    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: [
                @foreach($bookingChart as $data)
                    'Bulan {{ $data->month }}',
                @endforeach
            ],

            datasets: [{

                label: 'Pemesanan',

                data: [
                    @foreach($bookingChart as $data)
                        {{ $data->total }},
                    @endforeach
                ],

                backgroundColor: gradient,

                borderRadius: 12,

                borderSkipped: false,

                maxBarThickness: 40,

                hoverBackgroundColor: '#9333ea'
            }]
        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {
                        stepSize: 1
                    },

                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }

                },

                x: {

                    grid: {
                        display: false
                    }

                }

            }

        }

    });

});

</script>

@endsection
