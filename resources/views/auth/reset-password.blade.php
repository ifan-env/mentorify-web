<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - {{ config('app.name') }}</title>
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

    <div class="relative z-10 w-full max-w-md bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/40 p-10 transform transition-all duration-300 hover:scale-[1.01]">

        <div class="text-center mb-8">
            <div class="mx-auto bg-gray-900 p-3 rounded-xl w-14 h-14 flex items-center justify-center shadow-lg mb-6">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>

            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Set New Password</h1>
            <p class="text-gray-500 mt-2 text-sm max-w-xs mx-auto leading-relaxed">
                Almost done! Enter your new password below to regain access to your account.
            </p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label for="email" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required readonly
                    class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-500 cursor-not-allowed focus:outline-none transition">

                @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">New Password</label>
                <input id="password" name="password" type="password" required autofocus autocomplete="new-password"
                    placeholder="••••••••"
                    class="w-full px-4 py-3 bg-white/50 border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-200' }} rounded-xl text-sm focus:ring-2 focus:ring-purple-400 focus:bg-white transition">

                @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                    placeholder="••••••••"
                    class="w-full px-4 py-3 bg-white/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-purple-400 focus:bg-white transition">

                @error('password_confirmation')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-md text-sm font-semibold text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 transition duration-150 active:scale-[0.98]">
                    Reset Password
                </button>
            </div>
        </form>

    </div>
</body>

</html>