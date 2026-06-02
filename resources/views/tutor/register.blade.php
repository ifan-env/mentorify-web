<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tutor - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(250px, -150px) scale(1.2);
            }

            66% {
                transform: translate(-150px, 200px) scale(0.8);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 10s infinite alternate cubic-bezier(0.45, 0.05, 0.55, 0.95);
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
</head>

<body class="antialiased bg-gray-50 relative min-h-screen">

    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-0 -left-4 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-10 left-20 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000"></div>
    </div>

    <div class="relative z-10 min-h-screen grid place-items-center py-12 px-4 sm:px-6">

        <div class="w-full max-w-2xl bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/40 p-8 sm:p-10 transform transition-all duration-300 hover:scale-[1.005]">

            @if(session('success'))
            <div class="bg-green-100/80 border border-green-200 text-green-700 p-4 rounded-xl mb-8 text-center font-medium">
                ✅ {{ session('success') }}
            </div>
            @endif

            @if($registration && $registration->status === 'pending')
            <div class="text-center py-10">
                <div class="text-6xl mb-6">⏳</div>
                <h2 class="text-2xl font-bold text-gray-900">Pendaftaran Diproses</h2>
                <p class="text-gray-500 mt-2 max-w-sm mx-auto">Admin Mentorify sedang meninjau profilmu. Kami akan segera memberi kabar!</p>
            </div>

            @elseif($registration && $registration->status === 'rejected')
            <div class="text-center py-10">
                <div class="text-6xl mb-6">❌</div>
                <h2 class="text-2xl font-bold text-gray-900">Maaf, Kamu Belum Lolos</h2>
                <p class="text-red-500 mt-2 bg-red-50 p-3 rounded-lg inline-block border border-red-100">
                    Alasan: {{ $registration->rejection_reason }}
                </p>
                <div class="mt-8">
                    <a href="{{ route('tutor.register') }}" class="text-purple-600 font-semibold hover:underline">Coba Daftar Lagi?</a>
                </div>
            </div>

            @elseif($registration && $registration->status === 'approved')
            <div class="text-center py-10">
                <div class="text-6xl mb-6">🎉</div>
                <h2 class="text-2xl font-bold text-gray-900">Selamat, Tutor Mentorify!</h2>
                <p class="text-gray-500 mt-2 mb-8">Profilmu sudah aktif. Mari mulai berbagi ilmu!</p>
                <a href="{{ route('tutor.dashboard') }}" class="bg-purple-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-purple-700 transition">Ke Dashboard</a>
            </div>

            @else
            <div class="text-center mb-10">
                <div class="mx-auto bg-gray-900 p-3 rounded-xl w-14 h-14 flex items-center justify-center shadow-lg mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                    </svg>
                </div>

                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Lengkapi Profil Tutormu</h1>
                <p class="text-gray-500 mt-2 text-sm max-w-sm mx-auto">Tunjukkan keahlianmu agar Admin bisa segera menyetujui akunmu.</p>
            </div>

            <form method="POST" action="{{ route('tutor.register.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="phone" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Nomor WhatsApp / Telepon</label>
                    <input id="phone" name="phone" type="text" value="{{ auth()->user()->phone }}" required
                        placeholder="Contoh: 08123456789"
                        class="w-full px-4 py-3 bg-white/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-purple-400 focus:bg-white transition shadow-sm">
                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="education" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Pendidikan Terakhir / Saat Ini</label>
                    <input id="education" name="education" type="text" required
                        placeholder="Contoh: S1 Teknik Informatika"
                        class="w-full px-4 py-3 bg-white/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-purple-400 focus:bg-white transition shadow-sm">
                    @error('education') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="bio" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Bio Singkat</label>
                    <textarea id="bio" name="bio" rows="3" required
                        placeholder="Ceritakan dirimu secara singkat..."
                        class="w-full px-4 py-3 bg-white/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-purple-400 focus:bg-white transition shadow-sm"></textarea>
                    @error('bio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="experience" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Pengalaman Mengajar / Bekerja</label>
                    <textarea id="experience" name="experience" rows="4" required
                        placeholder="Ceritakan pengalamanmu yang relevan..."
                        class="w-full px-4 py-3 bg-white/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-purple-400 focus:bg-white transition shadow-sm"></textarea>
                    @error('experience') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-lg text-sm font-bold text-white bg-purple-600 hover:bg-purple-700 transition duration-150 active:scale-[0.98]">
                        Kirim Pengajuan Tutor
                    </button>
                </div>
            </form>
            @endif

        </div>
    </div>
</body>

</html>