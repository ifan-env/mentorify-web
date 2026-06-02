<nav class="w-[260px] shrink-0 bg-gradient-to-b from-[#EDE6FA] to-[#FDF2FE] pt-[28px] pb-[28px] px-[20px] flex flex-col gap-[6px] min-h-screen font-['Plus_Jakarta_Sans'] border-r border-purple-100/50 shadow-[4px_0_24px_rgba(109,40,217,0.04)]">
    
    <!-- Logo -->
    <div class="flex items-center gap-2 mb-[28px] pb-[20px] border-b border-purple-200/50">
        <img src="{{ asset('images/logo_mentorify.png') }}" alt="Mentorify" class="w-9 h-9 object-contain">
        <div>
            <span class="text-purple-600 font-['Sora'] text-[18px] font-bold tracking-[-0.5px]">Mentorify</span>
            <span class="block text-purple-400 text-[10px] font-semibold tracking-widest uppercase">Admin</span>
        </div>
    </div>

    <div class="text-[10px] font-semibold text-gray-400 tracking-[1px] uppercase pt-[8px] px-[14px] pb-[6px]">
        Menu Utama
    </div>

    <!-- Beranda -->
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-[12px] px-[14px] py-[12px] rounded-[12px] text-[13px] font-medium transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 hover:bg-white/60 hover:text-purple-600' }}">
        <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect>
        </svg>
        Beranda
    </a>

    <!-- Pengguna -->
    <a href="{{ route('admin.pengguna.index') }}" class="flex items-center gap-[12px] px-[14px] py-[12px] rounded-[12px] text-[13px] font-medium transition-all duration-200 {{ request()->routeIs('admin.pengguna.*') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 hover:bg-white/60 hover:text-purple-600' }}">
        <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
        </svg>
        Pengguna
    </a>

    <!-- Pengajar -->
    <a href="{{ route('admin.tutor.index') }}" class="flex items-center gap-[12px] px-[14px] py-[12px] rounded-[12px] text-[13px] font-medium transition-all duration-200 {{ request()->routeIs('admin.tutor.*') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 hover:bg-white/60 hover:text-purple-600' }}">
        <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path>
        </svg>
        Pengajar
    </a>

    <!-- Pemesanan -->
    <a href="{{ route('admin.booking') }}" class="flex items-center gap-[12px] px-[14px] py-[12px] rounded-[12px] text-[13px] font-medium transition-all duration-200 {{ request()->routeIs('admin.booking') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 hover:bg-white/60 hover:text-purple-600' }}">
        <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
        Pemesanan
    </a>

    <!-- Keuangan -->
    <a href="{{ route('admin.wallet') }}" class="flex items-center gap-[12px] px-[14px] py-[12px] rounded-[12px] text-[13px] font-medium transition-all duration-200 {{ request()->routeIs('admin.wallet') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 hover:bg-white/60 hover:text-purple-600' }}">
        <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line>
        </svg>
        Keuangan
    </a>

    <!-- Penilaian -->
    <a href="{{ route('admin.rating') }}" class="flex items-center gap-[12px] px-[14px] py-[12px] rounded-[12px] text-[13px] font-medium transition-all duration-200 {{ request()->routeIs('admin.rating') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 hover:bg-white/60 hover:text-purple-600' }}">
        <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
        </svg>
        Penilaian
    </a>

    <!-- Buku Digital -->
    <a href="{{ route('admin.ebook.index') }}" class="flex items-center gap-[12px] px-[14px] py-[12px] rounded-[12px] text-[13px] font-medium transition-all duration-200 {{ request()->routeIs('admin.ebook.*') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 hover:bg-white/60 hover:text-purple-600' }}">
        <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
        </svg>
        Buku Digital
    </a>

    <!-- Logout -->
    <div class="mt-auto pt-6">
        <form id="logoutForm" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="button" onclick="confirmLogout()" class="w-full flex items-center gap-[12px] px-[14px] py-[12px] rounded-[12px] text-red-500 text-[13px] font-semibold cursor-pointer transition-all duration-200 hover:bg-red-50 hover:shadow-sm">
                <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                Keluar
            </button>
        </form>
    </div>
</nav>