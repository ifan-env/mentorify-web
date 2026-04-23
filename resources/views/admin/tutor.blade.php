@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Pengajar
    </h1>

    <p class="text-gray-500">
        Kelola data Pengajar Mentorify.
    </p>
</div>

<!-- Card -->
<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Title + Search + Button -->
    <div class="flex items-center justify-between mb-6">

        <h2 class="text-lg font-semibold text-purple-600">
            Daftar Pengajar
        </h2>

        <div class="flex gap-3 items-center">

            <!-- Button -->
            <button onclick="openModalTutor()"
                class="bg-purple-400 text-white px-4 py-2 rounded-xl shadow hover:bg-purple-500">
                + Tambah Pengajar
            </button>

            <!-- Search -->
            <div class="relative w-72">
                <input
                    type="text"
                    placeholder="Cari pengajar..."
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
                    <th class="p-4">Keahlian</th>
                    <th class="p-4">Email</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4">Penilaian</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>

                <tr class="border-b">
                    <td class="p-4">Andi</td>
                    <td class="p-4">Matematika</td>
                    <td class="p-4">andi@mail.com</td>

                    <td class="p-4 h-16">
                        <div class="flex justify-center items-center">
                            <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                        </div>
                    </td>

                    <td class="p-4">⭐ 4.8</td>

                    <td class="p-4 flex gap-2">
                        <button class="bg-cyan-400 text-white px-3 py-1 rounded-lg">Edit</button>
                        <button class="bg-pink-400 text-white px-3 py-1 rounded-lg">Hapus</button>
                    </td>
                </tr>

                <tr>
                    <td class="p-4">Siti</td>
                    <td class="p-4">Fisika</td>
                    <td class="p-4">siti@mail.com</td>

                    <td class="p-4 h-16">
                        <div class="flex justify-center items-center">
                            <span class="w-3 h-3 bg-yellow-400 rounded-full"></span>
                        </div>
                    </td>

                    <td class="p-4">⭐ 4.5</td>

                    <td class="p-4 flex gap-2">
                        <button class="bg-cyan-400 text-white px-3 py-1 rounded-lg">Edit</button>
                        <button class="bg-pink-400 text-white px-3 py-1 rounded-lg">Hapus</button>
                    </td>
                </tr>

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

<!-- Modal Tambah Tutor -->
<div id="modalTutor" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl w-[420px] p-6 shadow-xl relative">

        <button onclick="closeModalTutor()" 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl">
            ✕
        </button>

        <h2 class="text-2xl font-bold text-purple-500 mb-6">
            Tambah Pengajar
        </h2>

        <div class="space-y-4">

            <div>
                <label class="text-gray-600 font-medium">Nama</label>
                <input type="text" class="w-full mt-1 border rounded-xl px-4 py-2">
            </div>

            <div>
                <label class="text-gray-600 font-medium">Email</label>
                <input type="email" class="w-full mt-1 border rounded-xl px-4 py-2">
            </div>

            <div>
                <label class="text-gray-600 font-medium">Keahlian</label>
                <input type="text" class="w-full mt-1 border rounded-xl px-4 py-2">
            </div>

            <div>
                <label class="text-gray-600 font-medium">Status</label>
                <select class="w-full mt-1 border rounded-xl px-4 py-2">
                    <option>Aktif</option>
                    <option>Tertunda</option>
                    <option>Tidak Aktif</option>
                </select>
            </div>

        </div>

        <button
            class="w-full mt-6 py-3 rounded-xl text-white font-semibold bg-gradient-to-r from-purple-400 to-purple-600">
            Simpan Pengajar
        </button>

    </div>
</div>

<script>
function openModalTutor() {
    document.getElementById('modalTutor').classList.remove('hidden');
    document.getElementById('modalTutor').classList.add('flex');
}

function closeModalTutor() {
    document.getElementById('modalTutor').classList.add('hidden');
    document.getElementById('modalTutor').classList.remove('flex');
}
</script>

@endsection