@extends('layouts.admin')

@section('content')

<!-- Header Halaman -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">

    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Pengguna
    </h1>

    <p class="text-gray-600">
        Kelola data pengguna Mentorify.
    </p>

</div>

<!-- Panel Utama -->
<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Header Tabel -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

        <!-- Judul -->
        <h2 class="text-2xl font-bold text-purple-600">
            Daftar Pengguna
        </h2>

        <!-- Action -->
        <div class="flex flex-col sm:flex-row gap-3">

            <!-- Tombol Tambah -->
            <button onclick="openModal()"
                class="flex items-center justify-center gap-2
                       bg-purple-500 hover:bg-purple-600
                       text-white px-6 py-3 rounded-xl
                       font-semibold shadow-sm hover:shadow-md
                       transition duration-300">

                <i data-lucide="plus" class="w-5 h-5"></i>
                Tambah Pengguna
            </button>

            <!-- Search -->
            <form method="GET">

                <div class="relative w-72">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari pengguna..."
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
                        Email
                    </th>

                    <th class="p-4">
                        Role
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

                @forelse($users as $user)

                <tr class="border-t">

                    <!-- Nama -->
                    <td class="p-4">
                        {{ $user->name }}
                    </td>

                    <!-- Email -->
                    <td class="p-4">
                        {{ $user->email }}
                    </td>

                    <!-- Role -->
                    <td class="p-4">
                        {{ $user->role->name ?? '-' }}
                    </td>

                    <!-- Status -->
                    <td class="p-4">

                        <span class="px-3 py-1 bg-green-100
                                     text-green-600 rounded-full text-sm">

                            Aktif
                        </span>

                    </td>

                    <!-- Aksi -->
                    <td class="p-4">

                        <form
                            action="{{ route('admin.pengguna.destroy', $user->id) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                onclick="return confirm('Yakin ingin menghapus pengguna ini?')"
                                class="bg-pink-500 hover:bg-pink-600
                                    text-white px-3 py-1 rounded-lg">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <!-- Empty State -->
                <tr>

                    <td colspan="5" class="p-10 text-center">

                        <div class="flex justify-center mb-3">

                            <i data-lucide="users"
                               class="w-10 h-10 text-purple-300">
                            </i>

                        </div>

                        <p class="text-gray-400 text-lg font-medium">
                            Belum ada data pengguna.
                        </p>

                        <p class="text-gray-300 text-sm mt-1">
                            Tambahkan pengguna baru untuk mulai mengelola data.
                        </p>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="flex justify-center flex-wrap gap-2">

        <div class="mt-6">
            {{ $users->appends(request()->query())->links() }}
        </div>

    </div>

</div>

<!-- Modal Tambah -->
<div id="modalUser"
class="hidden fixed inset-0 bg-black/40
       flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-lg
                rounded-2xl shadow-xl p-6">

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
        <form action="{{ route('admin.pengguna.store') }}"
            method="POST">

            @csrf

            <!-- Nama -->
            <div class="mb-4">

                <label class="block mb-2 font-semibold text-gray-700">
                    Nama
                </label>

                <input
                    type="text"
                    name="name"
                    required
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            <!-- Email -->
            <div class="mb-4">

                <label class="block mb-2 font-semibold text-gray-700">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    required
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            <!-- Password -->
            <div class="mb-4">

                <label class="block mb-2 font-semibold text-gray-700">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            <!-- Role -->
            <div class="mb-6">

                <label class="block mb-2 font-semibold text-gray-700">
                    Role
                </label>

                <select
                    name="role_id"
                    class="w-full border rounded-xl px-4 py-3">

                    <option value="admin">
                        Admin
                    </option>

                    <option value="user">
                        User
                    </option>

                </select>

            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-purple-500 hover:bg-purple-600
                       text-white py-3 rounded-xl
                       font-semibold transition">

                Simpan Pengguna
            </button>

        </form>

    </div>

</div>

<script>

function openModal(){
    document.getElementById('modalUser')
        .classList.remove('hidden');
}

function closeModal(){
    document.getElementById('modalUser')
        .classList.add('hidden');
}

</script>

@endsection