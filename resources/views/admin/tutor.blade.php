@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Pengajar
    </h1>

    <p class="text-gray-600">
        Kelola data pengajar Mentorify.
    </p>
</div>

<!-- Panel -->
<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Header Tabel -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

        <!-- Judul -->
        <h2 class="text-2xl font-bold text-purple-600">
            Daftar Pengajar
        </h2>

        <!-- Action -->
        <div class="flex flex-col sm:flex-row gap-3">

<<<<<<< Updated upstream
            <!-- Tombol -->
            <button onclick="openModalTutor()"
                class="flex items-center justify-center gap-2 bg-purple-500 hover:bg-purple-600 text-white px-6 py-3 rounded-xl font-semibold shadow-sm hover:shadow-md transition">

                <i data-lucide="plus" class="w-5 h-5"></i>
                Tambah Pengajar
            </button>

            <!-- Search -->
            <div class="relative w-full sm:w-64">

=======
            <!-- Search -->
            <form method="GET" class="relative w-72">
>>>>>>> Stashed changes
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari pengajar..."
                    class="w-full pl-11 pr-4 py-3 rounded-xl bg-white border border-gray-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-300">

                <i data-lucide="search"
<<<<<<< Updated upstream
                    class="w-5 h-5 absolute left-4 top-3.5 text-gray-500"></i>

            </div>
=======
                    class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
            </form>

            <!-- Button -->
            <button onclick="openModalTutor()"
                class="bg-purple-500 text-white px-4 py-2 rounded-xl shadow hover:bg-purple-600">
                + Tambah Pengajar
            </button>
>>>>>>> Stashed changes

        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-purple-50 text-gray-700">
                <tr>
                    <th class="p-4">Nama</th>
                    <th class="p-4">Keahlian</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Penilaian</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @forelse($tutors as $tutor)
            <tr class="border-b">
                <td class="p-4">{{ $tutor->name }}</td>
                <td class="p-4">{{ $tutor->keahlian ?? '-' }}</td>
                <td class="p-4">{{ $tutor->email }}</td>

<<<<<<< Updated upstream
            @forelse($tutors as $tutor)

                <tr class="border-t hover:bg-gray-50 transition">

                    <td class="p-4 font-medium text-gray-700">
                        {{ $tutor->name }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $tutor->keahlian ?? '-' }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $tutor->email }}
                    </td>

                    <td class="p-4">

                        @if($tutor->status == 'active')
                            <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm font-semibold">
                                Aktif
                            </span>
                        @elseif($tutor->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm font-semibold">
                                Tertunda
                            </span>
                        @else
                            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm font-semibold">
                                Nonaktif
                            </span>
                        @endif

                    </td>

                    <td class="p-4 text-yellow-500 font-semibold">
                        ⭐ {{ $tutor->rating ?? '0' }}
                    </td>

                    <td class="p-4">
                        <div class="flex gap-2">

                            <button
                                class="bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-1 rounded-lg text-sm">
                                Edit
                            </button>

                            <button
                                class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1 rounded-lg text-sm">
                                Hapus
                            </button>

                        </div>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="p-10">

                        <div class="text-center">

                            <div class="flex justify-center mb-3">
                                <i data-lucide="graduation-cap"
                                   class="w-10 h-10 text-purple-300"></i>
                            </div>

                            <p class="text-gray-400 text-lg font-medium">
                                Belum ada data pengajar.
                            </p>

                            <p class="text-gray-300 text-sm mt-1">
                                Tambahkan pengajar baru untuk mulai mengelola data.
                            </p>

                        </div>

                    </td>
                </tr>

            @endforelse

=======
                <td class="p-4 text-center">
                    <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-600">
                        Aktif
                    </span>
                </td>

                <td class="p-4">⭐ {{ $tutor->rating ?? '0' }}</td>

                <td class="p-4 flex gap-2">
                    <button class="bg-cyan-400 text-white px-3 py-1 rounded-lg">Edit</button>
                    <button class="bg-pink-400 text-white px-3 py-1 rounded-lg">Hapus</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center p-6 text-gray-400">
                    Data tidak ditemukan
                </td>
            </tr>
            @endforelse
>>>>>>> Stashed changes
            </tbody>

        </table>

    </div>

<<<<<<< Updated upstream
    <!-- Pagination -->
    <div class="mt-6 flex justify-center">
        {{ $tutors->links() }}
=======
    <!-- Pagination Laravel -->
    <div class="mt-6 flex justify-center">
        {{ $tutors->appends(request()->query())->links() }}
>>>>>>> Stashed changes
    </div>

</div>


<!-- Modal Tambah Tutor -->
<div id="modalTutor"
class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl p-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-bold text-purple-500">
                Tambah Pengajar
            </h2>

<<<<<<< Updated upstream
            <button onclick="closeModalTutor()"
                class="text-gray-400 hover:text-red-400 text-2xl">
                ×
            </button>

        </div>

        <!-- Form -->
        <form>

            <div class="mb-4">
                <label class="block mb-2 font-semibold text-gray-700">
                    Nama Lengkap
                </label>

                <input type="text"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold text-gray-700">
                    Email
                </label>

                <input type="email"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold text-gray-700">
                    Keahlian
                </label>

                <input type="text"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold text-gray-700">
                    Status
                </label>

                <select
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
                    <option>Aktif</option>
                    <option>Tertunda</option>
                    <option>Nonaktif</option>
                </select>
            </div>

            <button type="submit"
                class="w-full bg-purple-500 hover:bg-purple-600 text-white py-3 rounded-xl font-semibold transition">

                Simpan Pengajar
            </button>

=======
        <form action="" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="text-gray-600 font-medium">Nama</label>
                <input type="text" name="name" class="w-full mt-1 border rounded-xl px-4 py-2">
            </div>

            <div>
                <label class="text-gray-600 font-medium">Email</label>
                <input type="email" name="email" class="w-full mt-1 border rounded-xl px-4 py-2">
            </div>

            <div>
                <label class="text-gray-600 font-medium">Keahlian</label>
                <input type="text" name="keahlian" class="w-full mt-1 border rounded-xl px-4 py-2">
            </div>

            <button
                class="w-full mt-6 py-3 rounded-xl text-white font-semibold bg-gradient-to-r from-purple-400 to-purple-600">
                Simpan Pengajar
            </button>
>>>>>>> Stashed changes
        </form>

    </div>

</div>


<script>
function openModalTutor() {
    document.getElementById('modalTutor').classList.remove('hidden');
}

function closeModalTutor() {
    document.getElementById('modalTutor').classList.add('hidden');
}
</script>

@endsection
