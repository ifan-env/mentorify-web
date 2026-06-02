<nav class="bg-gradient-to-b from-[#EDE6FA] to-[#FDF2FE] pt-[28px] pb-[28px] px-[20px] flex flex-col gap-[6px] h-full font-['Plus_Jakarta_Sans']">
    <div class="flex items-center gap-2 mb-[28px] pb-[20px] border-b border-purple-200/50">
        <img src="{{ asset('images/logo_mentorify.png') }}" alt="Mentorify" class="w-9 h-9 object-contain">
        <span class="text-purple-600 font-['Sora'] text-[18px] font-bold tracking-[-0.5px]">Mentorify</span>
    </div>

    <div class="text-[10px] font-semibold text-gray-600 tracking-[1px] uppercase pt-[16px] px-[14px] pb-[6px]">
        Main
    </div>

    <a href="{{ route('tutor.dashboard') }}" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('tutor.dashboard') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <!-- Icon Dashboard (Grid 4 Kotak) -->
         <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="currentColor">
            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
        </svg>
        Dashboard
    </a>

    <a href="{{ route('tutor.schedule') }}" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('tutor.schedule') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <!-- Icon Schedule (Calendar) -->
        <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
        Schedule
    </a>

    <a href="{{ route('tutor.reviews') }}" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('tutor.reviews') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <!-- Icon Rating (Star) -->
        <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
        </svg>
        Rating & Review
    </a>

    <div class="text-[10px] font-semibold text-gray-600 tracking-[1px] uppercase pt-[16px] px-[14px] pb-[6px]">
        General
    </div>

    <a href="{{ route('tutor.profile') }}" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('tutor.profile') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <!-- Icon Profile (User) -->
        <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
        </svg>
        Profile
    </a>

    <a href="{{ route('tutor.settings') }}" class="flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-[13px] font-medium cursor-pointer transition-all duration-150 {{ request()->routeIs('tutor.settings') ? 'bg-white text-purple-600' : 'text-gray-600 hover:bg-white hover:text-purple-600' }}">
        <!-- Icon Setting (Gear) -->
        <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="3"></circle>
            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
        </svg>
        Setting
    </a>

    <form method="POST" action="{{ route('logout') }}" class="mt-auto">
        @csrf
        <button type="submit" class="w-full flex items-center gap-[10px] px-[14px] py-[10px] rounded-[10px] text-gray-600 text-[13px] font-medium cursor-pointer transition-all duration-150 hover:bg-white/10 hover:text-purple-600">
            <!-- Icon Sign Out (Log out arrow) -->
            <svg class="w-[16px] h-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
            Sign out
        </button>
    </form>
</nav>