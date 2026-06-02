<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - {{ config('app.name') }}</title>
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

        /* Menghilangkan panah atas/bawah pada input number */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>

<body class="antialiased bg-gray-50 flex items-center justify-center min-h-screen relative overflow-hidden p-6">

    <div class="absolute w-full max-w-2xl pointer-events-none z-0">
        <div class="absolute top-0 -left-4 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-10 left-20 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000"></div>
    </div>

    <div class="relative z-10 w-full max-w-md bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/40 p-8 sm:p-10 transform transition-all duration-300 hover:scale-[1.01]">

        <div class="text-center mb-8">
            <div class="mx-auto bg-purple-100 text-purple-600 p-4 rounded-full w-16 h-16 flex items-center justify-center shadow-inner mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>

            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Cek Email Anda</h1>
            <p class="text-gray-500 mt-2 text-sm max-w-xs mx-auto">
                Kami telah mengirimkan 6 digit kode OTP. Silakan masukkan kode tersebut di bawah ini.
            </p>
        </div>

        <form id="otp-form" method="POST" action="{{ route('otp.check') }}" class="space-y-8">
            @csrf

            <input type="hidden" name="otp_code" id="hidden_otp_code">

            <div class="flex justify-between gap-2 sm:gap-3">
                @for ($i = 0; $i < 6; $i++)
                    <input type="text" maxlength="1" class="otp-box w-12 h-14 sm:w-14 sm:h-16 text-center text-2xl font-extrabold text-gray-900 bg-white/50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 transition" autocomplete="off">
                    @endfor
            </div>

            @error('otp_code')
            <p class="text-red-500 text-sm text-center font-medium mt-2">{{ $message }}</p>
            @enderror

            <button type="submit" id="submit-btn" disabled
                class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-md text-sm font-semibold text-white bg-gray-300 cursor-not-allowed transition duration-150">
                Verifikasi Akun
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-sm text-gray-500">
                Belum menerima kode?
                <a href="#" class="font-semibold text-purple-600 hover:text-purple-500 transition ml-1">Kirim Ulang</a>
            </p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('otp-form');
            const inputs = document.querySelectorAll('.otp-box');
            const hiddenInput = document.getElementById('hidden_otp_code');
            const submitBtn = document.getElementById('submit-btn');

            // Fungsi untuk mengecek apakah semua kotak sudah terisi
            const checkAllFilled = () => {
                let allFilled = true;
                let otpValue = '';

                inputs.forEach(input => {
                    if (input.value === '') allFilled = false;
                    otpValue += input.value;
                });

                if (allFilled) {
                    submitBtn.classList.remove('bg-gray-300', 'cursor-not-allowed');
                    submitBtn.classList.add('bg-purple-600', 'hover:bg-purple-700', 'active:scale-[0.98]');
                    submitBtn.disabled = false;
                    hiddenInput.value = otpValue; // Gabungkan angka ke input tersembunyi
                } else {
                    submitBtn.classList.add('bg-gray-300', 'cursor-not-allowed');
                    submitBtn.classList.remove('bg-purple-600', 'hover:bg-purple-700', 'active:scale-[0.98]');
                    submitBtn.disabled = true;
                }
            };

            inputs.forEach((input, index) => {
                // Event saat user mengetik
                input.addEventListener('input', (e) => {
                    // Pastikan yang diketik adalah angka
                    e.target.value = e.target.value.replace(/[^0-9]/g, '');

                    if (e.target.value !== '') {
                        // Lompat ke kotak berikutnya jika ada
                        if (index < inputs.length - 1) {
                            inputs[index + 1].focus();
                        }
                    }
                    checkAllFilled();
                });

                // Event saat user menekan tombol Backspace
                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && e.target.value === '') {
                        // Lompat ke kotak sebelumnya saat dihapus
                        if (index > 0) {
                            inputs[index - 1].focus();
                        }
                    }
                });

                // Event agar user bisa Paste (Tempel) 6 angka sekaligus
                input.addEventListener('paste', (e) => {
                    e.preventDefault();
                    const pastedData = e.clipboardData.getData('text').replace(/[^0-9]/g, '').slice(0, 6);

                    pastedData.split('').forEach((char, i) => {
                        if (inputs[i]) {
                            inputs[i].value = char;
                            if (i < inputs.length - 1) inputs[i + 1].focus();
                        }
                    });
                    checkAllFilled();
                });
            });

            // Fokus ke kotak pertama saat halaman dimuat
            inputs[0].focus();
        });
    </script>
</body>

</html>