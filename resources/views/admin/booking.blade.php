@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Pemesanan
    </h1>

    <p class="text-gray-600">
        Kelola seluruh data pemesanan Mentorify.
    </p>
</div>

<!-- Panel -->
<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Top -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

        <h2 class="text-2xl font-bold text-purple-600">
            Daftar Pemesanan
        </h2>

        <div class="relative w-full sm:w-72">

        <input
        type="text"
        placeholder="Cari pemesanan..."
        class="w-full pl-11 pr-4 py-3 rounded-xl bg-white border border-gray-200 shadow-sm hover:shadow-md transition focus:outline-none focus:ring-2 focus:ring-purple-300">

            <i data-lucide="search"
            class="w-5 h-5 absolute left-4 top-3.5 text-gray-500"></i>

        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-purple-50 text-gray-700">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Siswa</th>
                    <th class="p-4">Pengajar</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($bookings as $booking)

            <tr class="border-t">

                <td class="p-4">#{{ $booking->id }}</td>

                <td class="p-4">
                    {{ $booking->student->name ?? '-' }}
                </td>

                <td class="p-4">
                    {{ $booking->schedule->date ?? '-' }}
                </td>

                <td class="p-4">

                    @if($booking->status == 'pending')
                        <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm font-semibold">
                            Pending
                        </span>

                    @elseif($booking->status == 'confirmed')
                        <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm font-semibold">
                            Dikonfirmasi
                        </span>

                    @elseif($booking->status == 'completed')
                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm font-semibold">
                            Selesai
                        </span>

                    @else
                        <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm font-semibold">
                            Dibatalkan
                        </span>
                    @endif

                </td>

            </tr>

            @empty

            <tr>
            <td colspan="6" class="p-10">

                <div class="text-center">

                    <div class="flex justify-center mb-3">
                        <i data-lucide="calendar-x-2"
                        class="w-10 h-10 text-purple-300"></i>
                    </div>

                    <p class="text-gray-400 text-lg font-medium">
                        Belum ada data pemesanan.
                    </p>

                    <p class="text-gray-300 text-sm mt-1">
                        Data booking pengguna akan tampil di sini.
                    </p>

                </div>

            </td>
            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="mt-6">
    {{ $bookings->links() }}
</div>

</div>

@endsection
