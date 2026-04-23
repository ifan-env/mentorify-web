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
    <aside class="w-64 bg-white shadow-md px-6 py-8">

        <!-- Logo -->
        <h1 class="text-3xl font-bold text-purple-400 mb-10">
            Mentorify
        </h1>

        <!-- Menu -->
        <nav class="space-y-3">

            <!-- Dashboard -->
            <a href="/admin"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-purple-100 text-purple-500 font-semibold">

                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                Dashboard
            </a>

            <!-- Pengguna -->
            <a href="{{ route('admin.pengguna') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-orange-400 font-semibold hover:bg-purple-100 transition duration-300">

                <i data-lucide="user" class="w-5 h-5"></i>
                Pengguna
            </a>

            <!-- Tutor -->
            <a href="{{ route('admin.tutor') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-cyan-400 font-semibold hover:bg-purple-100 transition duration-300">

                <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                Tutor
            </a>

            <!-- Pemesanan -->
            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-amber-400 font-semibold hover:bg-purple-100 transition duration-300">

                <i data-lucide="calendar-days" class="w-5 h-5"></i>
                Pemesanan
            </a>

            <!-- Dompet -->
            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-400 font-semibold hover:bg-purple-100 transition duration-300">

                <i data-lucide="wallet" class="w-5 h-5"></i>
                Dompet
            </a>

            <!-- Penilaian -->
            <a href="{{ route('admin.rating') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-pink-400 font-semibold hover:bg-purple-100 transition duration-300">

                <i data-lucide="star" class="w-5 h-5"></i>
                Penilaian
            </a>

            <!-- E-book -->
            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-violet-400 font-semibold hover:bg-purple-100 transition duration-300">

                <i data-lucide="book-open" class="w-5 h-5"></i>
                E-book
            </a>

        </nav>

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

</body>
</html>
