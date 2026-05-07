<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Ditolak | Mentorify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center justify-center px-4">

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
        <div class="flex items-center justify-center mb-8">
            <div class="w-20 h-20 rounded-full bg-red-50 flex items-center justify-center">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="15" y1="9" x2="9" y2="15"/>
                    <line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
            </div>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-3">Pendaftaran tidak disetujui</h1>
        <p class="text-gray-500 text-sm leading-relaxed mb-8">
            Maaf, pendaftaranmu sebagai pengajar tidak dapat kami setujui saat ini.
            Kamu bisa mencoba mendaftar kembali dengan melengkapi informasi profilmu.
        </p>

        <a href="{{ route('tutor.onboarding.start') }}"
           class="block w-full py-3 px-4 rounded-xl bg-gray-900 text-white text-sm font-semibold hover:bg-gray-700 transition-colors mb-3">
            Coba daftar kembali
        </a>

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

</body>
</html>
