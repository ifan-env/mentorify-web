@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Pengajar
    </h1>
    <p class="text-gray-600">
        Kelola data pengajar Mentorify.
    </p>
</div>

<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Header -->
    <div class="flex justify-between mb-6">
        <h2 class="text-2xl font-bold text-purple-600">
            Daftar Pengajar
        </h2>

        <div class="flex gap-3">

            <!-- Search -->
            <form method="GET" class="relative">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari pengajar..."
                    class="pl-10 pr-4 py-2 rounded-xl border">
            </form>

            <!-- Button -->
            <button onclick="openModalTutor()"
                class="bg-purple-500 text-white px-4 py-2 rounded-xl">
                + Tambah
            </button>

        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full text-left">
            <thead class="bg-purple-50">
                <tr>
                    <th class="p-4">Nama</th>
                    <th class="p-4">Keahlian</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">CV</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Rating</th>
                    <th class="p-4">CV</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>


            @forelse($tutors as $tutor)
            <tr class="border-b">

                <!-- Nama -->
                <td class="p-4">{{ $tutor->user->name }}</td>

                <!-- Email -->
                <td class="p-4">{{ $tutor->user->email }}</td>

                <!-- Status -->
                <td class="p-4">
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-sm">
                        Pending
                    </span>
                </td>

                <td class="p-4">
                    @if($tutor->cv)
                        <a href="{{ asset('storage/' . $tutor->cv) }}"
                        target="_blank"
                        class="text-purple-600 underline">
                            Lihat CV
                        </a>
                    @else
                        -
                    @endif
                </td>

                <!-- Aksi -->
                <td class="p-4">
                    <div class="flex justify-center gap-2">

                        <!-- TERIMA -->
                        <form action="{{ route('admin.tutor.approve', $tutor->id) }}" method="POST">
                            @csrf
                            <button class="bg-green-500 text-white px-3 py-1 rounded">
                                Terima
                            </button>
                        </form>

                        <!-- TOLAK -->
                        <form action="{{ route('admin.tutor.reject', $tutor->id) }}" method="POST">
                            @csrf
                            <button class="bg-red-500 text-white px-3 py-1 rounded">
                                Tolak
                            </button>
                        </form>

                    </div>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center p-6 text-gray-400">
                    Tidak ada pengajuan tutor
                </td>
            </tr>
            @endforelse
                @forelse($tutors as $tutor)
                <tr class="border-b">
                    <td class="p-4">{{ $tutor->name }}</td>
                    <td class="p-4">{{ $tutor->keahlian ?? '-' }}</td>
                    <td class="p-4">{{ $tutor->email }}</td>
            @forelse($tutors as $tutor)
            <tr class="border-b">

                <!-- Nama -->
                <td class="p-4">{{ $tutor->user->name }}</td>

                <!-- Email -->
                <td class="p-4">{{ $tutor->user->email }}</td>

                <!-- Status -->
                <td class="p-4">
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-sm">
                        Pending
                    </span>
                </td>

                <td class="p-4">
                    @if($tutor->cv)
                        <a href="{{ asset('storage/' . $tutor->cv) }}"
                        target="_blank"
                        class="text-purple-600 underline">
                            Lihat CV
                        </a>
                    @else
                        -
                    @endif
                </td>

                <!-- Aksi -->
                <td class="p-4">
                    <div class="flex justify-center gap-2">

                        <!-- TERIMA -->
                        <form action="{{ route('admin.tutor.approve', $tutor->id) }}" method="POST">
                            @csrf
                            <button class="bg-green-500 text-white px-3 py-1 rounded">
                                Terima
                            </button>
                        </form>

                        <!-- TOLAK -->
                        <form action="{{ route('admin.tutor.reject', $tutor->id) }}" method="POST">
                            @csrf
                            <button class="bg-red-500 text-white px-3 py-1 rounded">
                                Tolak
                            </button>
                        </form>

                    </div>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center p-6 text-gray-400">
                    Tidak ada pengajuan tutor
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>

    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-center">
        {{ $tutors->links() }}
    </div>

</div>

<!-- Modal -->

<div id="modalTutor"
     class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50">

    <div class="bg-white rounded-2xl w-[420px] p-6 shadow-xl relative">

        <button onclick="closeModalTutor()" 
            class="absolute top-4 right-4 text-gray-400 text-xl">
            ✕
        </button>

        <h2 class="text-2xl font-bold text-purple-500 mb-6">
            Tambah Pengajar
        </h2>

        <form method="POST" action="{{ route('admin.tutor.store') }}" enctype="multipart/form-data">

<div id="modalTutor" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
<div id="modalTutor"
     class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50">

    <div class="bg-white rounded-2xl w-[420px] p-6 shadow-xl relative">

        <button onclick="closeModalTutor()" 
            class="absolute top-4 right-4 text-gray-400 text-xl">
            ✕
        </button>

        <h2 class="text-2xl font-bold text-purple-500 mb-6">
            Tambah Pengajar
        </h2>

        <form method="POST" action="{{ route('admin.tutor.store') }}" enctype="multipart/form-data">
            @csrf

            <input type="text" name="name" placeholder="Nama" class="w-full border p-2 rounded">
            <input type="email" name="email" placeholder="Email" class="w-full border p-2 rounded">
            <input type="text" name="keahlian" placeholder="Keahlian" class="w-full border p-2 rounded">


            <input type="file" name="cv"
                class="w-full border p-2 rounded"
                accept=".pdf,.doc,.docx">
            


            <button class="w-full bg-purple-500 text-white py-2 rounded">
                Simpan
            </button>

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