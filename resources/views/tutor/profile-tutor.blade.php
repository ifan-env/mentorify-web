<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - {{ config('app.name', 'Mentorify') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@400;600;700&display=swap');

        main::-webkit-scrollbar {
            width: 6px;
        }

        main::-webkit-scrollbar-track {
            background: transparent;
        }

        main::-webkit-scrollbar-thumb {
            background-color: #C4B5FD;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-[#F8F7FF] h-screen w-full overflow-hidden font-['Plus_Jakarta_Sans'] text-gray-900">

    <div class="grid grid-cols-[260px_1fr] h-full w-full">

        <x-sidebar-tutor />

        <main class="h-full overflow-y-auto p-[40px]">
            
            @if (session('status') === 'profile-updated')
                <div class="mb-[24px] bg-emerald-50 border border-emerald-100 text-emerald-700 px-[24px] py-[16px] rounded-[16px] flex items-center gap-[12px] shadow-sm animate-in fade-in slide-in-from-top-4 duration-500">
                    <svg class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M20 6L9 17l-5-5" />
                    </svg>
                    <span class="font-bold text-[14px]">Profile successfully updated!</span>
                </div>
            @endif

            {{-- Page Header --}}
            <div class="mb-[32px]">
                <h1 class="font-['Sora'] text-[36px] font-bold text-[#6D28D9] mb-[4px]">My Profile</h1>
                <p class="text-[16px] text-gray-500 font-medium">manage your best profile</p>
            </div>

            <div class="flex flex-col gap-[24px]">
                
                {{-- Top Section: Profile --}}
                <div class="w-full">
                    
                    {{-- Profile Card --}}
                    <div class="bg-white rounded-[24px] p-[32px] flex items-center gap-[32px] shadow-sm border border-gray-100 w-full">
                        <div class="relative">
                            <div class="w-[140px] h-[140px] rounded-full overflow-hidden border-4 border-[#F3E8FF] flex items-center justify-center shadow-inner {{ $tutorProfile?->avatar ? 'bg-gray-50' : 'bg-gradient-to-br from-[#7C3AED] to-[#4F46E5]' }}">
                                @if($tutorProfile?->avatar)
                                    <img src="{{ asset('storage/' . $tutorProfile->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="font-['Sora'] text-[48px] font-bold text-white uppercase select-none">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                @endif
                            </div>
                            <a href="{{ route('tutor.settings') }}" class="absolute bottom-[4px] right-[4px] w-[36px] h-[36px] bg-[#6D28D9] rounded-full flex items-center justify-center text-white border-4 border-white shadow-md hover:bg-[#5B21B6] hover:scale-105 transition-all">
                                <svg class="w-[16px] h-[16px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                </svg>
                            </a>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-[8px]">
                                <h2 class="font-['Sora'] text-[28px] font-bold text-gray-900">{{ $user->name }}</h2>
                                <div class="flex items-center gap-[6px]">
                                    <span class="text-yellow-400 text-[20px]">★</span>
                                    <span class="font-bold text-gray-900 text-[18px]">{{ number_format($rating ?? 0, 1) }}</span>
                                    <span class="text-gray-400 text-[14px] font-medium">({{ $reviewCount ?? 0 }} reviews)</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-[8px] text-gray-500 mb-[24px] font-medium">
                            </div>
                            <div class="flex gap-[12px]">
                                <a href="{{ route('tutor.settings') }}" class="bg-[#6D28D9] text-white px-[28px] py-[12px] rounded-[12px] font-bold text-[15px] shadow-lg shadow-purple-200 hover:bg-[#5B21B6] transition-all">Edit Profile</a>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Middle Section: About & Price --}}
                <div class="grid grid-cols-[1fr_320px] gap-[24px]">
                    
                    {{-- About Me Card --}}
                    <div class="bg-white rounded-[24px] p-[32px] shadow-sm border border-gray-100 relative overflow-hidden">
                        <a href="{{ route('tutor.settings') }}" class="absolute top-[32px] right-[32px] text-[#6D28D9] hover:scale-110 transition-transform">
                            <svg class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                        </a>
                        <h3 class="font-bold text-[20px] text-gray-900 mb-[16px]">About Me</h3>
                        
                        <p class="text-gray-600 leading-relaxed text-[15px] font-medium break-words whitespace-pre-wrap">
                            {{ $tutorProfile->bio ?? 'No description provided.' }}
                        </p>
                    </div>

                    {{-- Rate per lesson Card --}}
                    <div class="bg-white rounded-[24px] p-[32px] shadow-sm border border-gray-100 flex flex-col items-center justify-center">
                        <div class="text-[12px] font-bold text-gray-400 uppercase tracking-[1px] mb-[8px]">Price per lesson</div>
                        <div class="font-['Sora'] text-[42px] font-bold text-[#6D28D9] mb-[4px]">Rp{{ number_format($tutorProfile->price_per_session ?? 0, 0, ',', '.') }}</div>
                        <div class="text-[13px] text-gray-400 font-medium mb-[20px]">per lesson</div>
                    </div>

                </div>

                {{-- Bottom Section: Education, Experience, Contact --}}
                <div class="grid grid-cols-3 gap-[24px]">
                    {{-- Education --}}
                    <div class="bg-white rounded-[24px] p-[32px] shadow-sm border border-gray-100">
                        <div class="flex items-center gap-[12px] mb-[24px]">
                            <div class="w-[40px] h-[40px] bg-[#F5F3FF] rounded-[12px] flex items-center justify-center text-[#6D28D9]">
                                <svg class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                    <path d="M6 12v5c3 3 9 3 12 0v-5" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-[18px] text-gray-900">Education</h3>
                        </div>
                        <div class="flex flex-col gap-[8px]">
                            @forelse($tutorProfile->education ?? [] as $edu)
                                <p class="text-[13px] text-gray-600 font-medium">
                                    {{ $edu['institution'] ?? '-' }}
                                </p>
                            @empty
                                <p class="text-[13px] text-gray-600 font-medium">
                                    No education history added.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Experience --}}
                    <div class="bg-white rounded-[24px] p-[32px] shadow-sm border border-gray-100">
                        <div class="flex items-center gap-[12px] mb-[24px]">
                            <div class="w-[40px] h-[40px] bg-[#FFF7ED] rounded-[12px] flex items-center justify-center text-[#EA580C]">
                                <svg class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                                    <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-[18px] text-gray-900">Experience</h3>
                        </div>
                        <div class="flex flex-col gap-[8px]">
                            @forelse($tutorProfile->experience ?? [] as $exp)
                                <p class="text-[13px] text-gray-600 font-medium">
                                    {{ $exp['position'] ?? '' }}
                                    @if(!empty($exp['company']))
                                        - {{ $exp['company'] }}
                                    @endif
                                </p>
                            @empty
                                <p class="text-[13px] text-gray-600 font-medium">
                                    No experience history added.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Contact --}}
                    <div class="bg-white rounded-[24px] p-[32px] shadow-sm border border-gray-100">
                        <div class="flex items-center gap-[12px] mb-[24px]">
                            <div class="w-[40px] h-[40px] bg-[#FDF2F8] rounded-[12px] flex items-center justify-center text-[#DB2777]">
                                <svg class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-[18px] text-gray-900">Contact</h3>
                        </div>
                        <div class="flex flex-col gap-[16px]">
                            <div class="flex items-start gap-[12px]">
                                <div class="text-gray-400 mt-[4px]">
                                    <svg class="w-[16px] h-[16px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                        <polyline points="22,6 12,13 2,6" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.5px]">Email</div>
                                    <div class="text-[13px] font-bold text-gray-800">{{ $user->email ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="flex items-start gap-[12px]">
                                <div class="text-gray-400 mt-[4px]">
                                    <svg class="w-[16px] h-[16px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.5px]">Phone</div>
                                    <div class="text-[13px] font-bold text-gray-800">{{ $user->phone ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="flex items-start gap-[12px]">
                                <div class="text-gray-400 mt-[4px]">
                                    <svg class="w-[16px] h-[16px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.5px]">Address</div>
                                    <div class="text-[13px] font-bold text-gray-800">{{ $user->address ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </main>

    </div>

</body>

</html>
