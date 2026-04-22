@extends('layouts.admin')

@section('content')

<!-- Welcome -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Dashboard
    </h1>

    <p class="text-gray-600">
        Selamat datang, Admin Nufi 👋
    </p>
</div>

<!-- Main Dashboard -->
<div class="bg-purple-100 rounded-2xl p-6 space-y-6">

    <!-- Statistik Atas -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white rounded-xl p-5 shadow flex items-center gap-4">
            <i data-lucide="users" class="w-8 h-8 text-orange-400"></i>
            <div>
                <p class="text-sm text-gray-500">Total Mahasiswa</p>
                <h2 class="text-2xl font-bold">0</h2>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 shadow flex items-center gap-4">
            <i data-lucide="graduation-cap" class="w-8 h-8 text-cyan-400"></i>
            <div>
                <p class="text-sm text-gray-500">Total Tutor</p>
                <h2 class="text-2xl font-bold">0</h2>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 shadow flex items-center gap-4">
            <i data-lucide="calendar-check" class="w-8 h-8 text-amber-400"></i>
            <div>
                <p class="text-sm text-gray-500">Total Booking</p>
                <h2 class="text-2xl font-bold">0</h2>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 shadow flex items-center gap-4">
            <i data-lucide="wallet" class="w-8 h-8 text-pink-400"></i>
            <div>
                <p class="text-sm text-gray-500">Total Transaksi</p>
                <h2 class="text-2xl font-bold">0</h2>
            </div>
        </div>

    </div>

    <!-- Tengah -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow min-h-[260px]">
            <div class="border-b px-5 py-3 font-semibold text-gray-700">
                Statistik Booking
            </div>

            <div class="p-5 text-gray-400">
                Grafik booking akan tampil di sini
            </div>
        </div>

        <div class="bg-white rounded-xl shadow min-h-[260px]">
            <div class="border-b px-5 py-3 font-semibold text-gray-700">
                Persetujuan Tutor
            </div>

            <div class="p-5 text-gray-400">
                Daftar tutor pending akan tampil di sini
            </div>
        </div>

    </div>

    <!-- Bawah -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <div class="bg-white rounded-xl shadow xl:col-span-2 min-h-[260px]">
            <div class="border-b px-5 py-3 font-semibold text-gray-700">
                Riwayat Booking Terbaru
            </div>

            <div class="p-5 text-gray-400">
                Data booking terbaru akan tampil di sini
            </div>
        </div>

        <div class="bg-white rounded-xl shadow min-h-[260px]">
            <div class="border-b px-5 py-3 font-semibold text-gray-700">
                Top Ratings
            </div>

            <div class="p-5 text-gray-400">
                Tutor rating tertinggi akan tampil di sini
            </div>
        </div>

    </div>

</div>

@endsection
