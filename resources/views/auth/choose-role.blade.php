<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Peran - {{ config('app.name') }}</title>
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

<body class="antialiased bg-gray-50 flex items-center justify-center min-h-screen relative overflow-hidden p-6">

    <div class="absolute w-full max-w-2xl pointer-events-none z-0">
        <div class="absolute top-0 -left-4 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-10 left-20 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000"></div>
    </div>

    <div class="relative z-10 w-full max-w-lg bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/40 p-8 sm:p-10 transform transition-all duration-300 hover:scale-[1.005]">

        <div class="text-center mb-8">
            <div class="mx-auto bg-gray-900 p-3 rounded-xl w-14 h-14 flex items-center justify-center shadow-lg mb-6">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>

            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Selamat Datang di Mentorify!</h1>
            <p class="text-gray-500 mt-2 text-sm mx-auto leading-relaxed">
                Pilih peranmu untuk menyesuaikan pengalaman dasbor.
            </p>
        </div>

        <form method="POST" action="#" class="space-y-8">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <label class="cursor-pointer relative">
                    <input type="radio" name="role_id" value="3" class="peer sr-only" required>

                    <div class="h-full rounded-2xl border-2 border-gray-100 bg-white/50 p-6 transition-all duration-200 hover:bg-white hover:border-purple-200 peer-checked:border-purple-600 peer-checked:bg-purple-50 peer-checked:shadow-md">

                        <div class="mx-auto w-14 h-14 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-4 transition-transform peer-checked:scale-110">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>

                        <div class="text-center">
                            <h3 class="font-bold text-gray-900 text-sm mb-1">Student</h3>
                            <p class="text-xs text-gray-500 font-medium">Saya ingin mencari tutor dan belajar hal baru.</p>
                        </div>

                        <div class="absolute top-4 right-4 text-purple-600 opacity-0 transition-opacity peer-checked:opacity-100">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                </label>

                <label class="cursor-pointer relative">
                    <input type="radio" name="role_id" value="2" class="peer sr-only" required>

                    <div class="h-full rounded-2xl border-2 border-gray-100 bg-white/50 p-6 transition-all duration-200 hover:bg-white hover:border-purple-200 peer-checked:border-purple-600 peer-checked:bg-purple-50 peer-checked:shadow-md">

                        <div class="mx-auto w-14 h-14 bg-pink-100 text-pink-600 rounded-full flex items-center justify-center mb-4 transition-transform peer-checked:scale-110">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>

                        <div class="text-center">
                            <h3 class="font-bold text-gray-900 text-sm mb-1">Tutor</h3>
                            <p class="text-xs text-gray-500 font-medium">Saya ingin mengajar dan membagikan keahlian.</p>
                        </div>

                        <div class="absolute top-4 right-4 text-purple-600 opacity-0 transition-opacity peer-checked:opacity-100">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                </label>

            </div>

            @error('role_id')
            <p class="text-red-500 text-xs text-center mt-2">{{ $message }}</p>
            @enderror

            <div class="pt-2">
                <button type="submit"
                    class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-md text-sm font-semibold text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 transition duration-150 active:scale-[0.98]">
                    Lanjutkan
                </button>
            </div>
        </form>

    </div>
</body>

</html>