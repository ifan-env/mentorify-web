@extends('layouts.admin')

@section('content')

<!-- Header Halaman -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">

    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Pengajar
    </h1>

    <p class="text-gray-600">
        Kelola data pengajar Mentorify.
    </p>

</div>

<!-- Panel Utama -->
<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Header Tabel -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

        <!-- Judul -->
        <h2 class="text-2xl font-bold text-purple-600">
            Daftar Pengajar
        </h2>

        <!-- Action -->
        <div class="flex flex-col sm:flex-row gap-3">

            <!-- Tombol Tambah -->
            <button onclick="openModalTutor()"
                class="flex items-center justify-center gap-2
                       bg-purple-500 hover:bg-purple-600
                       text-white px-6 py-3 rounded-xl
                       font-semibold shadow-sm hover:shadow-md
                       transition duration-300">

                <i data-lucide="plus" class="w-5 h-5"></i>
                Tambah Pengajar
            </button>

            <!-- Search -->
            <form method="GET">

                <div class="relative w-72">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari pengajar..."
                        class="w-full pl-11 pr-4 py-3 rounded-xl
                               bg-white border border-gray-200
                               shadow-sm focus:outline-none
                               focus:ring-2 focus:ring-purple-300">

                    <i data-lucide="search"
                       class="w-5 h-5 absolute left-4 top-3.5 text-gray-500">
                    </i>

                </div>

            </form>

        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden mb-6">

        <table class="w-full text-left">

            <!-- Header -->
            <thead class="bg-purple-50 text-gray-700">

                <tr>

                    <th class="p-4">
                        Nama
                    </th>

                    <th class="p-4">
                        Keahlian
                    </th>

                    <th class="p-4">
                        Email
                    </th>

                    <th class="p-4">
                        CV
                    </th>

                    <th class="p-4">
                        Status
                    </th>

                    <th class="p-4">
                        Aksi
                    </th>

                </tr>

            </thead>

            <!-- Body -->
            <tbody>

                @forelse($tutors as $tutor)

                <tr class="border-t">

                    <!-- Nama -->
                    <td class="p-4">
                        {{ $tutor->user->name ?? '-' }}
                    </td>

                    <!-- Keahlian -->
                    <td class="p-4">
                        {{ $tutor->keahlian ?? '-' }}
                    </td>

                    <!-- Email -->
                    <td class="p-4">
                        {{ $tutor->user->email ?? '-' }}
                    </td>

                    <!-- CV -->
                    <td class="p-4">

                        @if($tutor->cv)

                            <a href="{{ asset('storage/' . $tutor->cv) }}"
                               target="_blank"
                               class="text-purple-500 hover:underline">

                                Lihat File
                            </a>

                        @else

                            -

                        @endif

                    </td>

                    <!-- Status -->
                    <td class="p-4">

                        <span class="px-3 py-1 bg-yellow-100
                                     text-yellow-600 rounded-full text-sm">

                            Pending
                        </span>

                    </td>

                    <!-- Aksi -->
                    <td class="p-4">

                        <div class="flex gap-2">

                            <!-- Terima -->
                            <form
                                action="{{ route('admin.tutor.approve', $tutor->id) }}"
                                method="POST">

                                @csrf

                                <button
                                    class="bg-cyan-500 hover:bg-cyan-600
                                        text-white px-3 py-1 rounded-lg">

                                    Terima
                                </button>

                            </form>

                            <!-- Tolak -->
                            <form
                                action="{{ route('admin.tutor.reject', $tutor->id) }}"
                                method="POST">

                                @csrf

                                <button
                                    class="bg-pink-500 hover:bg-pink-600
                                        text-white px-3 py-1 rounded-lg">

                                    Tolak
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <!-- Empty State -->
                <tr>

                    <td colspan="6" class="p-10 text-center">

                        <div class="flex justify-center mb-3">

                            <i data-lucide="graduation-cap"
                               class="w-10 h-10 text-purple-300">
                            </i>

                        </div>

                        <p class="text-gray-400 text-lg font-medium">
                            Belum ada pengajuan tutor.
                        </p>

                        <p class="text-gray-300 text-sm mt-1">
                            Pengajuan pengajar akan muncul di sini.
                        </p>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- Modal -->
<div id="modalTutor"
class="hidden fixed inset-0 bg-black/40
       flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-lg
                rounded-2xl shadow-xl p-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-bold text-purple-500">
                Tambah Pengajar
            </h2>

            <button onclick="closeModalTutor()"
                class="text-gray-400 hover:text-red-400 text-2xl">

                ×
            </button>

        </div>

        <!-- Form -->
        <form
            method="POST"
            action="{{ route('admin.tutor.store') }}"
            enctype="multipart/form-data">

            @csrf

            <!-- Nama -->
            <div class="mb-4">

                <label class="block mb-2 font-semibold text-gray-700">
                    Nama
                </label>

                <input
                    type="text"
                    name="name"
                    class="w-full border rounded-xl px-4 py-3
                           focus:outline-none focus:ring-2
                           focus:ring-purple-300">

            </div>

            <!-- Email -->
            <div class="mb-4">

                <label class="block mb-2 font-semibold text-gray-700">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="w-full border rounded-xl px-4 py-3
                           focus:outline-none focus:ring-2
                           focus:ring-purple-300">

            </div>

            <!-- Keahlian -->
            <div class="mb-4">

                <label class="block mb-2 font-semibold text-gray-700">
                    Keahlian
                </label>

                <input
                    type="text"
                    name="keahlian"
                    class="w-full border rounded-xl px-4 py-3
                           focus:outline-none focus:ring-2
                           focus:ring-purple-300">

            </div>

            <!-- Upload CV -->
            <div class="mb-6">

                <label class="block mb-2 font-semibold text-gray-700">
                    Upload CV
                </label>

                <input
                    type="file"
                    name="cv"
                    accept=".pdf,.doc,.docx"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-purple-500 hover:bg-purple-600
                       text-white py-3 rounded-xl
                       font-semibold transition">

                Simpan Pengajar
            </button>

        </form>

    </div>

</div>

<script>

function openModalTutor(){
    document.getElementById('modalTutor')
        .classList.remove('hidden');
}

function closeModalTutor(){
    document.getElementById('modalTutor')
        .classList.add('hidden');
}

</script>

@endsection