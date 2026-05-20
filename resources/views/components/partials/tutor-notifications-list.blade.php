<div class="p-4 border-b border-gray-100 bg-gray-50/80 backdrop-blur-sm font-bold text-[14px] text-[#1E1B4B] flex justify-between items-center">
    <span>Notifikasi Terbaru</span>
</div>

<div class="max-h-[320px] overflow-y-auto bg-white pb-4">
    <template x-for="item in items" :key="item.id">
        <a
            href="#"
            @click.prevent="openNotification(item)"
            class="block p-4 border-b border-gray-50 hover:bg-purple-50 transition"
            :class="item.read ? 'bg-white opacity-75' : 'bg-purple-50/30'"
        >
            <p class="text-[13px] font-bold text-[#6D28D9]" x-text="item.data?.title ?? 'Notifikasi'"></p>
            <p class="text-[12px] text-gray-700 mt-1 leading-relaxed" x-text="item.data?.message ?? ''"></p>
            <p class="text-[10px] font-semibold text-gray-400 mt-2 uppercase tracking-wide" x-text="item.timeLabel"></p>
        </a>
    </template>
    <p x-show="items.length === 0" class="text-[12px] text-gray-400 text-center p-6">Belum ada notifikasi.</p>
</div>
