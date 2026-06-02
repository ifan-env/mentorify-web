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
                    <th class="p-4">Jam</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Meet</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($bookings as $booking)

            <tr class="border-t">

                <td class="p-4">
                    #{{ $booking->id }}
                </td>

                <td class="p-4">
                    {{ $booking->student->name ?? '-' }}
                </td>

                <td class="p-4">
                    {{ $booking->schedule->tutor->name ?? '-' }}
                </td>

                <td class="p-4">
                    {{ $booking->schedule->date ?? '-' }}
                </td>

                <td class="p-4">
                    {{ $booking->schedule->start_time ?? '-' }}
                    -
                    {{ $booking->schedule->end_time ?? '-' }}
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

                <td class="p-4">

                    @if($booking->meeting_link)

                        <a href="{{ $booking->meeting_link }}"
                        target="_blank"
                        class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-lg text-sm">

                            Join Meet

                        </a>

                    @else

                        -

                    @endif

                </td>

                <td class="p-4">

                    <button
                        onclick="showBookingDetail({{ $booking->id }})"
                        class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg">

                        Detail

                    </button>

                </td>

            </tr>

            <div id="bookingModal{{ $booking->id }}"
                class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">

                <div class="bg-white rounded-2xl p-6 w-[500px]">

                    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-3xl p-8 relative">

                        <!-- Tombol Close -->
                        <button
                            onclick="closeBookingDetail({{ $booking->id }})"
                            class="absolute top-5 right-5 text-gray-400 hover:text-gray-600">

                            <i data-lucide="x" class="w-7 h-7"></i>

                        </button>

                        <!-- Judul -->
                        <h2 class="text-4xl font-bold text-purple-500 mb-8">
                            Detail Pemesanan
                        </h2>

                        <!-- Header -->
                        <div class="flex items-center gap-5 mb-8">

                            <div class="w-20 h-20 rounded-3xl bg-purple-100 flex items-center justify-center">

                                <i data-lucide="calendar-days"
                                class="w-10 h-10 text-purple-500"></i>

                            </div>

                            <div>

                                <h3 class="text-2xl font-bold">
                                    {{ $booking->student->name ?? '-' }}
                                </h3>

                                <p class="text-purple-500 font-medium">
                                    Sesi Mentoring
                                </p>

                                <p class="text-gray-500 text-sm">
                                    Booking #{{ $booking->id }}
                                </p>

                            </div>

                        </div>

                        <hr class="mb-8">

                        <!-- Grid -->
                        <div class="grid md:grid-cols-2 gap-8">

                            <div>

                                <h4 class="font-bold mb-3 text-lg">
                                    Informasi Siswa
                                </h4>

                                <div class="bg-gray-50 rounded-2xl p-4">

                                    <p>
                                        {{ $booking->student->name ?? '-' }}
                                    </p>

                                </div>

                                <h4 class="font-bold mt-6 mb-3 text-lg">
                                    Jadwal
                                </h4>

                                <div class="bg-gray-50 rounded-2xl p-4">

                                    <p>
                                        {{ $booking->schedule?->date ?? '-' }}
                                    </p>

                                    <p class="text-gray-500 mt-1">
                                        {{ $booking->schedule?->start_time ?? '-' }}
                                        -
                                        {{ $booking->schedule?->end_time ?? '-' }}
                                    </p>

                                </div>

                            </div>

                            <div>

                                <h4 class="font-bold mb-3 text-lg">
                                    Pengajar
                                </h4>

                                <div class="bg-gray-50 rounded-2xl p-4">

                                    <p>
                                        {{ $booking->schedule?->tutor?->name ?? '-' }}
                                    </p>

                                </div>

                                <h4 class="font-bold mt-6 mb-3 text-lg">
                                    Status
                                </h4>

                                <div class="bg-gray-50 rounded-2xl p-4">

                                    @if($booking->status == 'confirmed')

                                        <span class="bg-blue-100 text-blue-600 px-4 py-2 rounded-full font-semibold">
                                            Dikonfirmasi
                                        </span>

                                    @elseif($booking->status == 'completed')

                                        <span class="bg-green-100 text-green-600 px-4 py-2 rounded-full font-semibold">
                                            Selesai
                                        </span>

                                    @else

                                        <span class="bg-yellow-100 text-yellow-600 px-4 py-2 rounded-full font-semibold">
                                            Pending
                                        </span>

                                    @endif

                                </div>

                                <h4 class="font-bold mt-6 mb-3 text-lg">
                                    Google Meet
                                </h4>

                                <div class="bg-gray-50 rounded-2xl p-4">

                                    <a
                                        href="{{ $booking->meeting_link }}"
                                        target="_blank"
                                        class="text-green-600 font-semibold">

                                        Buka Google Meet

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                    </div>

                </div>

            </div>

            @empty

            <tr>
            <td colspan="8" class="p-10">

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

<script>
function showBookingDetail(id)
{
    document
        .getElementById('bookingModal' + id)
        .classList.remove('hidden');
}

function closeBookingDetail(id)
{
    document
        .getElementById('bookingModal' + id)
        .classList.add('hidden');
}
</script>

@endsection
