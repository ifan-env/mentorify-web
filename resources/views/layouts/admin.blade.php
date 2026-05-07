<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mentorify Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-purple-50 font-[Poppins]">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-md px-6 py-8 flex flex-col min-h-screen">

        <!-- Logo -->
        <h1 class="text-3xl font-bold text-purple-400 mb-10">
            Mentorify
        </h1>

        <!-- Menu -->
        <nav class="space-y-3 flex-1">

            <!-- Beranda -->
            <a href="/admin"
            class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition duration-300
            {{ request()->is('admin') ? 'bg-purple-100 text-purple-600' : 'text-gray-400 hover:text-purple-600 hover:bg-purple-100' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                Beranda
            </a>

            <!-- Pengguna -->
            <a href="{{ route('admin.pengguna') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition duration-300
            {{ request()->is('admin/pengguna') ? 'bg-purple-100 text-purple-600' : 'text-gray-400 hover:text-purple-600 hover:bg-purple-100' }}">
                <i data-lucide="user" class="w-5 h-5"></i>
                Pengguna
            </a>

            <!-- Pengajar -->
            <a href="{{ route('admin.tutor') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition duration-300
            {{ request()->is('admin/tutor') ? 'bg-purple-100 text-purple-600' : 'text-gray-400 hover:text-purple-600 hover:bg-purple-100' }}">
                <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                Pengajar
            </a>

            <!-- Pemesanan -->
            <a href="/admin/pemesanan"
            class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition duration-300
            {{ request()->is('admin/pemesanan') ? 'bg-purple-100 text-purple-600' : 'text-gray-400 hover:text-purple-600 hover:bg-purple-100' }}">
                <i data-lucide="calendar-days" class="w-5 h-5"></i>
                Pemesanan
            </a>

            <!-- Dompet Digital -->
            <a href="/admin/dompet"
            class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition duration-300
            {{ request()->is('admin/dompet') ? 'bg-purple-100 text-purple-600' : 'text-gray-400 hover:text-purple-600 hover:bg-purple-100' }}">
                <i data-lucide="wallet" class="w-5 h-5"></i>
                Keuangan
            </a>

            <!-- Penilaian -->
            <a href="{{ route('admin.rating') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition duration-300
            {{ request()->is('admin/rating') ? 'bg-purple-100 text-purple-600' : 'text-gray-400 hover:text-purple-600 hover:bg-purple-100' }}">
                <i data-lucide="star" class="w-5 h-5"></i>
                Penilaian Pengajar
            </a>

            <!-- Buku Digital -->
            <a href="/admin/ebook"
            class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition duration-300
            {{ request()->is('admin/ebook') ? 'bg-purple-100 text-purple-600' : 'text-gray-400 hover:text-purple-600 hover:bg-purple-100' }}">
                <i data-lucide="book-open" class="w-5 h-5"></i>
                Buku Digital
            </a>

        </nav>

        <!-- Logout -->
        <div class="pt-6">
            <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="button"
                    onclick="confirmLogout()"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-red-500 font-semibold hover:bg-red-50 transition duration-300 w-full">

                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    <!-- Content -->
    <main class="flex-1 p-8">
        @yield('content')
    </main>

</div>

<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
function confirmLogout() {
    Swal.fire({
        title: 'Yakin ingin logout?',
        text: 'Sesi kamu akan berakhir.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#9ca3af',
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logoutForm').submit();
        }
    });
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus buku ini?',
        text: 'Data tidak bisa dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ec4899',
        cancelButtonColor: '#9ca3af',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteForm' + id).submit();
        }
    });
}
</script>

<script>

const ctx = document.getElementById('bookingChart').getContext('2d');

const gradient = ctx.createLinearGradient(0, 0, 0, 400);

gradient.addColorStop(0, 'rgba(168, 85, 247, 1)');
gradient.addColorStop(1, 'rgba(192, 132, 252, 0.7)');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [
            @foreach($bookingChart as $data)
                'Bulan {{ $data->month }}',
            @endforeach
        ],

        datasets: [{

            label: 'Pemesanan',

            data: [
                @foreach($bookingChart as $data)
                    {{ $data->total }},
                @endforeach
            ],

            backgroundColor: gradient,

            borderRadius: 12,

            borderSkipped: false,

            maxBarThickness: 40,

            hoverBackgroundColor: '#9333ea'
        }]
    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {
                display: false
            }

        },

        scales: {

            y: {

                beginAtZero: true,

                ticks: {
                    stepSize: 1
                },

                grid: {
                    color: 'rgba(0,0,0,0.05)'
                }

            },

            x: {

                grid: {
                    display: false
                }

            }

        }

    }

});

</script>

</body>
</html>
