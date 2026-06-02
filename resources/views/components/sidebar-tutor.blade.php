<nav class="bg-gradient-to-b from-[#EDE6FA] to-[#FDF2FE] pt-[28px] pb-[28px] px-[20px] flex flex-col gap-[6px] h-full font-['Plus_Jakarta_Sans']">
    <div class="flex items-center gap-2 mb-[28px] pb-[20px] border-b border-purple-200/50">
        <img src="{{ asset('images/logo_mentorify.png') }}" alt="Mentorify" class="w-9 h-9 object-contain">
        <span class="text-purple-600 font-['Sora'] text-[18px] font-bold tracking-[-0.5px]">Mentorify</span>
    </div>

    <div class="text-[10px] font-semibold text-gray-600 tracking-[1px] uppercase pt-[16px] px-[14px] pb-[6px]">
        Main
    </div>

    <a href="{{ route('tutor.dashboard') }}" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('tutor.dashboard') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
        </svg>
        Dashboard
    </a>

    <a href="{{ route('tutor.reviews') }}" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('tutor.reviews') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
        </svg>
        Rating & Review
    </a>

    <div class="text-[10px] font-semibold text-gray-600 tracking-[1px] uppercase pt-[16px] px-[14px] pb-[6px]">
        General
    </div>

    <a href="{{ route('profile.edit') }}" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('profile.edit') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
        </svg>
        Profil & Pengaturan
    </a>

    <form method="POST" action="{{ route('logout') }}" class="mt-auto">
        @csrf
        <button type="submit" class="w-full flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-gray-600 text-[13px] font-medium cursor-pointer transition-all duration-150 hover:bg-red-50 hover:text-red-600">
            <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            Sign out
        </button>
    </form>
</nav>
