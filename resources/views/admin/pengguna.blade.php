@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Pengguna
    </h1>

    <p class="text-gray-600">
        Kelola data pengguna Mentorify.
    </p>
</div>

<!-- Panel -->
<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Header Tabel -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

        <!-- Judul -->
        <h2 class="text-2xl font-bold text-purple-600">
            Daftar Pengguna
        </h2>

        <!-- Action -->
        <div class="flex flex-col sm:flex-row gap-3">

            <!-- Tombol -->
            <button onclick="openModal()"
                class="flex items-center justify-center gap-2 bg-purple-500 hover:bg-purple-600 text-white px-6 py-3 rounded-xl font-semibold shadow-sm hover:shadow-md transition">

                <i data-lucide="plus" class="w-5 h-5"></i>
                Tambah Pengguna
            </button>

            <!-- Search -->
            <div class="relative w-full sm:w-64">

                <input
                    type="text"
                    placeholder="Cari pengguna..."
                    class="w-full pl-11 pr-4 py-3 rounded-xl bg-white border border-gray-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-300">

                <i data-lucide="search"
                    class="w-5 h-5 absolute left-4 top-3.5 text-gray-500"></i>

            </div>

        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-purple-50 text-gray-700">
                <tr>
                    <th class="p-4">Nama</th>
                    <th class="p-4">Username</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Peran</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($users as $user)

                <tr class="border-t hover:bg-gray-50 transition">

                    <td class="p-4 font-medium text-gray-700">
                        {{ $user->name }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $user->username }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $user->email }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $user->role->name ?? '-' }}
                    </td>

                    <td class="p-4">

                        @if($user->status == 'active')
                            <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm font-semibold">
                                Aktif
                            </span>
                        @else
                            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm font-semibold">
                                Nonaktif
                            </span>
                        @endif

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
                                <i data-lucide="users"
                                   class="w-10 h-10 text-purple-300"></i>
                            </div>

                            <p class="text-gray-400 text-lg font-medium">
                                Belum ada data pengguna.
                            </p>

                            <p class="text-gray-300 text-sm mt-1">
                                Tambahkan pengguna baru untuk mulai mengelola data.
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
        {{ $users->links() }}
    </div>

</div>


<!-- Modal -->
<div id="modalUser"
class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl p-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-bold text-purple-500">
                Tambah Pengguna
            </h2>

            <button onclick="closeModal()"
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
                    Username
                </label>

                <input type="text"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold text-gray-700">
                    Email
                </label>

                <input type="email"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
            </div>

            <button type="submit"
                class="w-full bg-purple-500 hover:bg-purple-600 text-white py-3 rounded-xl font-semibold transition">

                Simpan Pengguna
            </button>

        </form>

    </div>

</div>


<script>
function openModal() {
    document.getElementById('modalUser').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('modalUser').classList.add('hidden');
}
</script>

@endsection
