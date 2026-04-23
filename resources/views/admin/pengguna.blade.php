@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Pengguna
    </h1>

    <p class="text-gray-500">
        Kelola data pengguna Mentorify.
    </p>
</div>

<!-- Card -->
<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Title + Search + Button -->
    <div class="flex items-center justify-between mb-6">

        <h2 class="text-lg font-semibold text-purple-600">
            Daftar Pengguna
        </h2>

        <div class="flex gap-3 items-center">

            <!-- Button -->
            <button onclick="openModal()"
                class="bg-purple-400 text-white px-4 py-2 rounded-xl shadow hover:bg-purple-500">
                + Tambah Pengguna
            </button>

            <!-- Search -->
            <div class="relative w-72">
                <input
                    type="text"
                    placeholder="Cari pengguna..."
                    class="w-full pl-11 pr-4 py-3 rounded-xl bg-white border border-gray-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-300">

                <i data-lucide="search"
                    class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
            </div>

        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl overflow-hidden">
        <table class="w-full text-left">

            <thead class="border-b bg-gray-50 text-gray-700">
                <tr>
                    <th class="p-4">Nama</th>
                    <th class="p-4">Username</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Peran</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @foreach($users as $user)
            <tr class="border-b">
                <td class="p-4">{{ $user->name }}</td>
                <td class="p-4">{{ $user->email }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="flex justify-center flex-wrap gap-2 mt-6">

        <button class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-gray-400">
            Sebelumnya
        </button>

        <button class="px-4 py-2 bg-purple-500 text-white rounded-xl font-semibold">
            1
        </button>

        <button class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:bg-purple-100 hover:text-purple-600">
            2
        </button>

        <button class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:bg-purple-100 hover:text-purple-600">
            3
        </button>

        <button class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:bg-purple-100 hover:text-purple-600">
            Berikutnya
        </button>

    </div>

</div>

<!-- Modal Tambah User -->
<div id="modalUser" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl w-[420px] p-6 shadow-xl relative">

        <button onclick="closeModal()" 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl">
            ✕
        </button>

        <h2 class="text-2xl font-bold text-purple-500 mb-6">
            Tambah Pengguna
        </h2>

    </div>
</div>

<script>
function openModal() {
    document.getElementById('modalUser').classList.remove('hidden');
    document.getElementById('modalUser').classList.add('flex');
}

function closeModal() {
    document.getElementById('modalUser').classList.add('hidden');
    document.getElementById('modalUser').classList.remove('flex');
}
</script>

@endsection