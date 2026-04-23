@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Penilaian
    </h1>

    <p class="text-gray-500">
        Kelola penilaian tutor dari mahasiswa.
    </p>
</div>

<!-- Card -->
<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Title + Search (SEJAJAR) -->
    <div class="flex items-center justify-between mb-6">

        <h2 class="text-lg font-semibold text-purple-600">
            Daftar Penilaian
        </h2>

        <!-- Search -->
        <div class="relative w-72">
            <input
                type="text"
                placeholder="Cari penilaian..."
                class="w-full pl-11 pr-4 py-3 rounded-xl bg-white border border-gray-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-300">

            <i data-lucide="search"
                class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
        </div>

    </div>

    <!-- Table (SUDAH DI BAWAH) -->
    <div class="bg-white rounded-xl overflow-hidden">
        <table class="w-full text-left">

            <thead class="border-b bg-gray-50 text-gray-700">
                <tr>
                    <th class="p-4">Nama Mahasiswa</th>
                    <th class="p-4">Pengajar</th>
                    <th class="p-4">Penilaian</th>
                    <th class="p-4">Komentar</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <tr class="border-b">
                    <td class="p-4">Nufi</td>
                    <td class="p-4">Andi</td>
                    <td class="p-4 text-yellow-500">⭐⭐⭐⭐⭐</td>
                    <td class="p-4">Penjelasan sangat jelas!</td>
                    <td class="p-4">20 Apr 2026</td>
                    <td class="p-4">
                        <button class="bg-pink-400 text-white px-3 py-1 rounded-lg">
                            Hapus
                        </button>
                    </td>
                </tr>

                <tr>
                    <td class="p-4">Budi</td>
                    <td class="p-4">Siti</td>
                    <td class="p-4 text-yellow-500">⭐⭐⭐⭐☆</td>
                    <td class="p-4">Lumayan membantu</td>
                    <td class="p-4">18 Apr 2026</td>
                    <td class="p-4">
                        <button class="bg-pink-400 text-white px-3 py-1 rounded-lg">
                            Hapus
                        </button>
                    </td>
                </tr>
            </tbody>

        </table>
    </div>
</div>

<!-- Pagination -->
<div class="flex justify-center flex-wrap gap-2 mt-6">

    <button
        class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-gray-400 hover:bg-purple-100 hover:text-purple-600 transition">
        Sebelumnya
    </button>

    <button
        class="px-4 py-2 bg-purple-500 text-white rounded-xl font-semibold">
        1
    </button>

    <button
        class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:bg-purple-100 hover:text-purple-600 transition">
        2
    </button>

    <button
        class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:bg-purple-100 hover:text-purple-600 transition">
        3
    </button>

    <button
        class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:bg-purple-100 hover:text-purple-600 transition">
        Berikutnya
    </button>

</div>

@endsection