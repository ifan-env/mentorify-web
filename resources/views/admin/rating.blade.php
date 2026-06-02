@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Penilaian
    </h1>
    <p class="text-gray-600">
        Kelola penilaian tutor dari mahasiswa.
    </p>
</div>

<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Header -->
    <div class="flex justify-between mb-6">
        <h2 class="text-2xl font-bold text-purple-600">
            Daftar Penilaian
        </h2>

        <input type="text" placeholder="Cari penilaian..."
            class="px-4 py-2 rounded-xl border">
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full text-left">
            <thead class="bg-purple-50 text-gray-700">
                <tr>
                    <th class="p-4">Mahasiswa</th>
                    <th class="p-4">Tutor</th>
                    <th class="p-4">Rating</th>
                    <th class="p-4">Komentar</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($reviews as $review)
                <tr class="border-b">
                    <td class="p-4">{{ $review->booking->student->name ?? '-' }}</td>
                    <td class="p-4">{{ $review->booking->schedule->tutor->name ?? '-' }}</td>
                    <td class="p-4 text-yellow-500">
                        {{ str_repeat('⭐', $review->rating) }}
                    </td>
                    <td class="p-4">{{ $review->comment }}</td>
                    <td class="p-4">
                        {{ \Carbon\Carbon::parse($review->created_at)->format('d M Y') }}
                    </td>
                    <td class="p-4">
                        <form
                            action="{{ route('admin.rating.delete', $review->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus review ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"
                            >
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center p-6 text-gray-400">
                        Data tidak ditemukan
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