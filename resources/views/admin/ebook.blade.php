@extends('layouts.admin')

@section('content')

<!-- Header Halaman -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Buku Digital
    </h1>

    <p class="text-gray-600">
        Kelola data buku digital Mentorify.
    </p>
</div>

<!-- Panel Utama -->
<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Header Tabel -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

        <!-- Judul -->
        <h2 class="text-2xl font-bold text-purple-600">
            Daftar Buku Digital
        </h2>

        <!-- Action -->
        <div class="flex flex-col sm:flex-row gap-3">

            <!-- Tombol Tambah -->
            <button onclick="openModal()"
                class="flex items-center justify-center gap-2 bg-purple-500 hover:bg-purple-600 text-white px-6 py-3 rounded-xl font-semibold shadow-sm hover:shadow-md transition duration-300">

                <i data-lucide="plus" class="w-5 h-5"></i>
                Tambah Buku
            </button>

            <!-- Search -->
            <div class="relative w-full sm:w-64">

                <input
                    type="text"
                    placeholder="Cari e-book..."
                    class="w-full pl-11 pr-4 py-2.5 rounded-xl bg-white border border-gray-200 shadow-sm hover:shadow-md transition focus:outline-none focus:ring-2 focus:ring-purple-300">

                <i data-lucide="search"
                    class="w-5 h-5 absolute left-4 top-3.5 text-gray-500"></i>

            </div>

        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden mb-6">

        <table class="w-full text-left">

            <!-- Header Kolom -->
            <thead class="bg-purple-50 text-gray-700">
                <tr>
                    <th class="p-4">Judul Buku</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">File</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <!-- Empty State -->
            <tbody>
                <tr>
                    <td colspan="4" class="p-10">

                        <div class="text-center">

                            <div class="flex justify-center mb-3">
                                <i data-lucide="book-open"
                                   class="w-10 h-10 text-purple-300"></i>
                            </div>

                            <p class="text-gray-400 text-lg font-medium">
                                Belum ada data buku digital.
                            </p>

                            <p class="text-gray-300 text-sm mt-1">
                                Tambahkan buku baru untuk mulai mengelola data.
                            </p>

                        </div>

                    </td>
                </tr>
            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="flex justify-center flex-wrap gap-2">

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

</div>

<!-- Modal Tambah Buku -->
<div id="modalBuku"
class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl p-6">

        <!-- Header Modal -->
        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-bold text-purple-500">
                Tambah Buku Digital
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
                    Judul Buku
                </label>

                <input type="text"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold text-gray-700">
                    Kategori
                </label>

                <input type="text"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold text-gray-700">
                    Unggah PDF
                </label>

                <input type="file"
                    class="w-full border rounded-xl px-4 py-3">
            </div>

            <button type="submit"
                class="w-full bg-purple-500 hover:bg-purple-600 text-white py-3 rounded-xl font-semibold transition">

                Simpan Buku
            </button>

        </form>

    </div>

</div>

<script>
function openModal() {
    document.getElementById('modalBuku').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('modalBuku').classList.add('hidden');
}
</script>

@endsection
