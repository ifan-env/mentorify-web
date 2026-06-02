<nav class="bg-gradient-to-b from-[#EDE6FA] to-[#FDF2FE] pt-[28px] pb-[28px] px-[20px] flex flex-col gap-[6px] h-full font-['Plus_Jakarta_Sans']">
    <div class="flex items-center gap-2 mb-[28px] pb-[20px] border-b border-purple-200/50">
        <img src="{{ asset('images/logo_mentorify.png') }}" alt="Mentorify" class="w-9 h-9 object-contain">
        <span class="text-purple-600 font-['Sora'] text-[18px] font-bold tracking-[-0.5px]">Mentorify</span>
    </div>

    <div class="text-[10px] font-semibold text-gray-600 tracking-[1px] uppercase pt-[16px] px-[14px] pb-[6px]">
        Main
    </div>

    <a href="{{ route('tutor.dashboard') }}" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('tutor.dashboard') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="currentColor">
            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
        </svg>
        Dashboard
    </a>

    <a href="#" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('tutor.schedule') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2" />
            <line x1="16" y1="2" x2="16" y2="6" />
            <line x1="8" y1="2" x2="8" y2="6" />
            <line x1="3" y1="10" x2="21" y2="10" />
        </svg>
        Schedule
    </a>

    <a href="{{ route('tutor.reviews') }}" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('tutor.reviews') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
        </svg>
        Rating & Review
    </a>

    <div class="text-[10px] font-semibold text-gray-600 tracking-[1px] uppercase pt-[16px] px-[14px] pb-[6px]">
        General
    </div>

    <a href="{{ route('profile.edit') }}" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('profile.edit') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M4 19.5A2.5 2.5 0 016.5 17H20" />
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z" />
        </svg>
        Profile
    </a>

    <a href="#" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('settings') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
        </svg>
        Setting
    </a>

    <form method="POST" action="{{ route('logout') }}" class="mt-auto">
        @csrf
        <button type="submit" class="w-full flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-purple-600 text-[13px] font-medium cursor-pointer transition-all duration-150 hover:bg-white/10 hover:text-white">
            <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4" />
                <polyline points="16 17 21 12 16 7" />
                <line x1="21" y1="12" x2="9" y2="12" />
            </svg>
            Sign out
        </button>
    </form>
</nav>