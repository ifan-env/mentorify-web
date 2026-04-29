@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Penilaian
    </h1>

    <p class="text-gray-600">
        Kelola penilaian tutor dari mahasiswa.
    </p>
</div>

<!-- Panel -->
<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Header Tabel -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

        <!-- Judul -->
        <h2 class="text-2xl font-bold text-purple-600">
            Daftar Penilaian
        </h2>

        <!-- Search -->
        <div class="relative w-full sm:w-64">

            <input
                type="text"
                placeholder="Cari penilaian..."
                class="w-full pl-11 pr-4 py-3 rounded-xl bg-white border border-gray-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-300">

            <i data-lucide="search"
                class="w-5 h-5 absolute left-4 top-3.5 text-gray-500"></i>

        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-purple-50 text-gray-700">
                <tr>
                    <th class="p-4">Mahasiswa</th>
                    <th class="p-4">Pengajar</th>
                    <th class="p-4">Rating</th>
                    <th class="p-4">Komentar</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($reviews as $review)

                <tr class="border-t hover:bg-gray-50 transition">

                    <td class="p-4 font-medium text-gray-700">
                        {{ $review->user->name ?? '-' }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $review->tutor->name ?? '-' }}
                    </td>

                    <td class="p-4 text-yellow-500 font-semibold">
                        {{ str_repeat('⭐', $review->rating) }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $review->comment }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ \Carbon\Carbon::parse($review->created_at)->format('d M Y') }}
                    </td>

                    <td class="p-4">

                        <button
                            class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1 rounded-lg text-sm">
                            Hapus
                        </button>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="p-10">

                        <div class="text-center">

                            <div class="flex justify-center mb-3">
                                <i data-lucide="star"
                                   class="w-10 h-10 text-purple-300"></i>
                            </div>

                            <p class="text-gray-400 text-lg font-medium">
                                Belum ada data penilaian.
                            </p>

                            <p class="text-gray-300 text-sm mt-1">
                                Penilaian dari mahasiswa akan tampil di sini.
                            </p>

                        </div>

                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-center">
        {{ $reviews->links() }}
    </div>

</div>

@endsection
