@auth
    @php
        $tutorNotificationItems = auth()->user()->notifications()->limit(20)->get()->map(function ($notification) {
            return [
                'id' => $notification->id,
                'read' => ! is_null($notification->read_at),
                'data' => $notification->data,
                'timeLabel' => $notification->created_at->diffForHumans(),
            ];
        })->values()->all();
    @endphp

    <div
        x-data="tutorNotifications({
            unreadCount: {{ auth()->user()->unreadNotifications()->count() }},
            items: @js($tutorNotificationItems),
            csrfToken: @js(csrf_token()),
            userId: {{ auth()->id() }},
        })"
        class="absolute top-0 right-0 w-[74px] h-[74px] card-notch z-[60]"
        @click.outside="showNotif = false"
    >
        <div class="absolute top-0 left-[-28px] w-[28px] h-[28px] notch-armpit"></div>
        <div class="absolute bottom-[-28px] right-0 w-[28px] h-[28px] notch-armpit"></div>

        <button
            type="button"
            @click="showNotif = !showNotif"
            class="absolute top-0 right-0 w-[54px] h-[54px] bg-purple-100 rounded-b-[16px] rounded-tl-[16px] rounded-tr-[20px] shadow-[0_4px_12px_rgb(0,0,0,0.06)] flex items-center justify-center cursor-pointer hover:bg-purple-50 transition-all duration-200 text-[#6B7280] hover:text-purple-600 hover:scale-105 active:scale-95 pointer-events-auto"
            aria-label="Notifikasi"
        >
            <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0" />
            </svg>
            <span
                x-show="unreadCount > 0"
                x-text="unreadCount"
                class="absolute top-[10px] right-[10px] min-w-[16px] h-[16px] bg-red-500 text-white text-[9px] font-bold flex items-center justify-center border-[2px] border-white rounded-full px-1"
            ></span>
        </button>

        <div
            x-show="showNotif"
            x-transition
            class="absolute top-[64px] right-[10px] w-[360px] bg-white rounded-2xl shadow-xl border border-gray-100 z-50 transform origin-top-right transition-all overflow-hidden pointer-events-auto"
            style="display: none;"
        >
            @include('components.partials.tutor-notifications-list')
        </div>

        @include('components.partials.tutor-notifications-modal')
    </div>
@endauth
