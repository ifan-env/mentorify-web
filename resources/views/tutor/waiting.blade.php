<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Persetujuan | Mentorify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes pulse-ring {
            0%   { transform: scale(0.95); opacity: 0.8; }
            50%  { transform: scale(1.05); opacity: 0.4; }
            100% { transform: scale(0.95); opacity: 0.8; }
        }
        .pulse-ring { animation: pulse-ring 2.4s ease-in-out infinite; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center justify-center px-4">

    <!-- Back button -->
    <a href="{{ route('pengajar') }}" class="absolute top-5 left-5 flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Kembali
    </a>

    <!-- Logo -->
    <a href="{{ route('landing') }}" class="mb-10 flex items-center gap-2 text-xl font-bold text-gray-900">
        <svg width="28" height="28" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="40" height="40" rx="10" fill="#1dbf73"/>
            <path d="M12 28 L20 12 L28 28" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M15 22 H25" stroke="white" stroke-width="3" stroke-linecap="round"/>
        </svg>
        Mentorify
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10 max-w-md w-full text-center">

        <!-- Ilustrasi -->
        <div class="relative flex items-center justify-center mb-8">
            <div class="pulse-ring absolute w-24 h-24 rounded-full bg-green-100"></div>
            <div class="relative w-20 h-20 rounded-full bg-green-50 flex items-center justify-center">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1dbf73" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-3">Profil sedang ditinjau</h1>
        <p class="text-gray-500 text-sm leading-relaxed mb-8">
            Profil pengajarmu telah berhasil dibuat dan sedang dalam proses peninjauan oleh tim Mentorify.
            Kamu akan mendapatkan notifikasi setelah profil disetujui.
        </p>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        <!-- Info langkah -->
        <div class="text-left space-y-3 mb-8">
            <div class="flex items-start gap-3">
                <div class="w-6 h-6 rounded-full bg-green-500 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-800">Profil dibuat</p>
                    <p class="text-xs text-gray-400">Data profilmu telah tersimpan</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-6 h-6 rounded-full bg-yellow-400 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <div class="w-2 h-2 rounded-full bg-white"></div>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-800">Sedang ditinjau</p>
                    <p class="text-xs text-gray-400">Tim kami sedang memverifikasi profilmu</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <div class="w-2 h-2 rounded-full bg-gray-400"></div>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-400">Siap mengajar</p>
                    <p class="text-xs text-gray-400">Akses penuh ke dashboard pengajar</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-gray-200 text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                Keluar dari akun
            </button>
        </form>
    </div>

    <p class="mt-6 text-xs text-gray-400">
        Butuh bantuan? Hubungi <a href="mailto:support@mentorify.id" class="text-green-600 hover:underline">support@mentorify.id</a>
    </p>

<script>
const checkStatus = () => {
    fetch('{{ route("tutor.status") }}')
        .then(r => r.json())
        .then(d => {
            if (d.status === 'approved') window.location.href = '{{ route("tutor.dashboard") }}';
            else if (d.status === 'rejected') window.location.href = '{{ route("tutor.rejected") }}';
        });
};
setInterval(checkStatus, 10000);
checkStatus();
</script>
</body>
</html>
