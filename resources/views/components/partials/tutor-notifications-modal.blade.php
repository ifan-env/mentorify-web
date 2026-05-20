<div
    x-show="showModal"
    x-transition.opacity
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity pointer-events-auto w-screen h-screen"
    style="display: none;"
>
    <div
        @click.outside="showModal = false"
        class="bg-white rounded-[24px] shadow-2xl p-[30px] max-w-[420px] w-full mx-[20px] transform transition-all relative"
    >
        <button
            type="button"
            @click="showModal = false"
            class="absolute top-[20px] right-[20px] text-gray-400 hover:text-gray-600 transition bg-gray-50 hover:bg-gray-100 rounded-full p-2"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <div class="flex items-center gap-3 mb-[20px]">
            <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </div>
            <h3 class="font-['Sora'] text-[20px] font-bold text-[#1E1B4B]" x-text="selectedNotif?.title"></h3>
        </div>

        <div class="bg-gray-50 border border-gray-100 rounded-xl p-[20px] mb-[24px] space-y-[16px]">
            <div>
                <p class="text-[12px] font-bold text-gray-400 uppercase tracking-wide mb-1">Pesan Utama</p>
                <p class="text-[14px] text-gray-800 leading-relaxed font-medium" x-text="selectedNotif?.message"></p>
            </div>

            <template x-if="selectedNotif?.schedule_title">
                <div class="pt-[16px] border-t border-gray-200">
                    <p class="text-[12px] font-bold text-gray-400 uppercase tracking-wide mb-2">Detail Pemesanan Kelas</p>
                    <div class="bg-white rounded-lg p-3 border border-gray-100 shadow-sm">
                        <div class="flex justify-between items-start mb-2">
                            <p class="text-[14px] font-bold text-purple-700" x-text="selectedNotif?.schedule_title"></p>
                            <span class="px-2 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded uppercase tracking-wide" x-text="selectedNotif?.date"></span>
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-[13px] font-medium">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span x-text="selectedNotif?.time"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <template x-if="selectedNotif?.url && selectedNotif?.url !== '#'">
            <a
                :href="selectedNotif?.url"
                class="w-full flex items-center justify-center gap-2 px-[16px] py-[12px] text-[14px] font-bold bg-[#6D28D9] text-white hover:bg-[#5b21b6] rounded-[14px] transition shadow-lg shadow-purple-500/30"
            >
                Lihat Jadwal Saya
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </template>
    </div>
</div>
