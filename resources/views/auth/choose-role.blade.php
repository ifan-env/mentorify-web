<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-[#2D50B5]">Selamat Datang di Mentorify!</h2>
        <p class="text-gray-500 mt-2 text-sm">Pilih peranmu untuk menyesuaikan pengalaman dasbor.</p>
    </div>

    <form method="POST" action="{{ route('role.store') }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

            <label class="cursor-pointer">
                <input type="radio" name="role_id" value="3" class="peer sr-only" required>
                <div class="rounded-xl border-2 border-gray-100 p-6 text-center hover:bg-gray-50 peer-checked:border-[#7890D6] peer-checked:bg-[#FDF4FD] transition-all">
                    <div class="bg-blue-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4">
                        📚
                    </div>
                    <h3 class="font-bold text-gray-800">Sebagai Student</h3>
                    <p class="text-xs text-gray-500 mt-1">Saya ingin mencari tutor dan belajar hal baru.</p>
                </div>
            </label>

            <label class="cursor-pointer">
                <input type="radio" name="role_id" value="2" class="peer sr-only">
                <div class="rounded-xl border-2 border-gray-100 p-6 text-center hover:bg-gray-50 peer-checked:border-[#7890D6] peer-checked:bg-[#FDF4FD] transition-all">
                    <div class="bg-purple-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4">
                        💡
                    </div>
                    <h3 class="font-bold text-gray-800">Sebagai Tutor</h3>
                    <p class="text-xs text-gray-500 mt-1">Saya ingin mengajar dan membagikan keahlian.</p>
                </div>
            </label>

        </div>

        <div class="flex items-center justify-center">
            <x-primary-button class="w-full justify-center py-3">
                {{ __('Lanjutkan ke Dashboard') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>