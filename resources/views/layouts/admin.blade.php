<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mentorify Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Import Font seragam desain Tutor -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-[#F8F7FC] font-['Plus_Jakarta_Sans'] text-gray-800">

<div class="flex min-h-screen">

    <!-- Sidebar Component -->
    <x-sidebar-admin />

    <!-- Content Area -->
    <main class="flex-1 p-[30px] overflow-y-auto h-screen">
        @yield('content')
    </main>

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<!-- 🔥 Penting: Script Lucide untuk merender ikon di halaman konten 🔥 -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    // Inisialisasi Ikon Lucide
    lucide.createIcons();

    function confirmLogout() {
        Swal.fire({
            title: 'Yakin ingin logout?',
            text: 'Sesi kamu akan berakhir.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#7C3AED',
            cancelButtonColor: '#9CA3AF',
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
            title: 'Hapus data ini?',
            text: 'Data yang dihapus tidak bisa dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#9CA3AF',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm' + id).submit();
            }
        });
    }
</script>

</body>
</html>
