<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tutor - {{ config('app.name', 'Mentorify') }}</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @vite(['resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@400;600;700&display=swap');

        /* Membuat scrollbar di bagian main terlihat lebih tipis dan elegan */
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

        /* CSS untuk Efek Cutout (Notch) menyatu di dalam Card */
        .card-notch {
            background-color: #E4D1FB;
            /* Warna sama dengan background body */
            border-bottom-left-radius: 28px;
        }

        .notch-armpit {
            background: radial-gradient(circle at bottom left, transparent 28px, #E4D1FB 0);
        }
    </style>
</head>

<body class="bg-[#E4D1FB] h-screen w-full overflow-hidden font-['Plus_Jakarta_Sans'] text-gray-900">

    <div class="grid grid-cols-[220px_1fr_240px] h-full w-full">

        <x-sidebar-tutor />

        <main class="h-full overflow-y-auto p-[30px] flex flex-col gap-[20px]">



            <div class="bg-white rounded-[20px] grid grid-cols-[1fr_auto] items-center gap-[16px] relative overflow-hidden shadow-sm shrink-0 min-h-[160px]">

                <div class="absolute top-0 right-0 w-[74px] h-[74px] card-notch z-20">
                    <div class="absolute top-0 left-[-28px] w-[28px] h-[28px] notch-armpit"></div>
                    <div class="absolute bottom-[-28px] right-0 w-[28px] h-[28px] notch-armpit"></div>

                    <div class="absolute top-0 right-0 w-[74px] h-[74px] card-notch z-30" x-data="{ 
                        showNotif: false, 
                        showModal: false,
                        selectedNotif: null,
                        unreadCount: {{ auth()->user()->unreadNotifications->count() }},
                        openNotification(id, title, message, url, event) {
                            // Mengubah URL absolute menjadi relative agar tidak ter-logout saat pakai ngrok
                            let relativeUrl = url;
                            if (url && url !== '#') {
                                try {
                                    let urlObj = new URL(url);
                                    relativeUrl = urlObj.pathname + urlObj.search;
                                } catch(e) {
                                    // jika gagal parse, biarkan apa adanya
                                }
                            }
                            
                            this.selectedNotif = { title, message, url: relativeUrl };
                            this.showModal = true;
                            this.showNotif = false;
                            
                            let el = event.currentTarget;
                            if(el && el.dataset.read !== 'true') {
                                el.dataset.read = 'true';
                                el.classList.remove('bg-purple-50', 'bg-purple-50/30', 'animate-pulse');
                                el.classList.add('bg-white', 'opacity-75'); 
                                
                                fetch('/notifications/' + id + '/read', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json'
                                    }
                                }).then(res => res.json()).then(data => {
                                    if(data.success && this.unreadCount > 0) {
                                        this.unreadCount--;
                                    }
                                });
                            }
                        }
                    }">
                    <div class="absolute top-0 left-[-28px] w-[28px] h-[28px] notch-armpit"></div>
                    <div class="absolute bottom-[-28px] right-0 w-[28px] h-[28px] notch-armpit"></div>

                    <div @click="showNotif = !showNotif" class="absolute top-0 right-0 w-[54px] h-[54px] bg-purple-100 rounded-b-[16px] rounded-tl-[16px] rounded-tr-[20px] shadow-[0_4px_12px_rgb(0,0,0,0.06)] flex items-center justify-center cursor-pointer hover:bg-purple-50 transition-all duration-200 text-[#6B7280] hover:text-purple-600 hover:scale-105 active:scale-95">
                        <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0" />
                        </svg>
                        
                        <span x-show="unreadCount > 0" x-text="unreadCount" id="notif-badge" class="absolute top-[10px] right-[10px] min-w-[16px] h-[16px] bg-red-500 text-white text-[9px] font-bold flex items-center justify-center border-[2px] border-white rounded-full px-1" style="display: none;">
                        </span>
                    </div>

                    <div x-show="showNotif" @click.away="showNotif = false" class="absolute top-[64px] right-[10px] w-[400px] bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden z-50 transform origin-top-right transition-all" style="display: none;">
                        <div class="p-3 border-b border-gray-100 bg-gray-50 font-bold text-sm text-[#1E1B4B]">
                            Notifikasi Terbaru
                        </div>
                        <div id="notification-list" class="max-h-[300px] overflow-y-auto bg-white">
                            
                            @forelse(auth()->user()->notifications()->limit(20)->get() as $notification)
                                @php $isUnread = is_null($notification->read_at); @endphp
                                <a href="#" 
                                   data-read="{{ $isUnread ? 'false' : 'true' }}"
                                   @click.prevent="openNotification('{{ $notification->id }}', '{{ addslashes($notification->data['title']) }}', '{{ addslashes($notification->data['message']) }}', '{{ $notification->data['url'] ?? '#' }}', $event)" 
                                   class="block p-3 border-b border-gray-50 hover:bg-purple-50 transition {{ $isUnread ? 'bg-purple-50/30' : 'bg-white opacity-75' }}">
                                    <p class="text-xs font-semibold text-[#6D28D9]">{{ $notification->data['title'] }}</p>
                                    <p class="text-xs text-gray-600 mt-1">{{ $notification->data['message'] }}</p>
                                    <p class="text-[9px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                </a>
                            @empty
                                <p id="empty-notif" class="text-xs text-gray-400 text-center p-4">Belum ada notifikasi.</p>
                            @endforelse
                            
                        </div>
                    </div>

                    <!-- Notification Modal -->
                    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/40 backdrop-blur-sm transition-opacity">
                        <div @click.away="showModal = false" class="bg-white rounded-[20px] shadow-2xl p-[24px] max-w-[400px] w-full mx-[20px] transform transition-all relative">
                            <!-- Tombol Close (X) di pojok -->
                            <button @click="showModal = false" class="absolute top-[20px] right-[20px] text-gray-400 hover:text-gray-600 transition bg-gray-50 hover:bg-gray-100 rounded-full p-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                            
                            <div class="flex items-center gap-3 mb-[16px]">
                                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                </div>
                                <h3 class="font-['Sora'] text-[18px] font-bold text-[#1E1B4B]" x-text="selectedNotif?.title"></h3>
                            </div>
                            
                            <div class="bg-purple-50 rounded-xl p-4 mb-[24px]">
                                <p class="text-[14px] text-gray-700 leading-relaxed font-medium" x-text="selectedNotif?.message"></p>
                            </div>
                            
                            <!-- Hanya muncul jika ada link URL -->
                            <template x-if="selectedNotif?.url && selectedNotif?.url !== '#'">
                                <a :href="selectedNotif?.url" class="w-full flex items-center justify-center gap-2 px-[16px] py-[10px] text-[14px] font-semibold bg-[#6D28D9] text-white hover:bg-[#5b21b6] rounded-[12px] transition shadow-md">
                                    Lihat Jadwal Selengkapnya
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            </template>
                        </div>
                    </div>
                </div>
                </div>

                <div class="absolute -top-[40px] right-[0px] w-[180px] h-[180px] rounded-full bg-purple-700/5 z-0"></div>

                <div class="relative z-10 p-[24px_28px]">
                    <div class="inline-flex items-center gap-[6px] bg-[#EDE9FE] text-[#6D28D9] text-[11px] font-semibold rounded-[20px] px-[10px] py-[4px] mb-[12px]">
                        <span class="w-[6px] h-[6px] rounded-full bg-[#7C3AED]"></span>
                        Online — ready to teach
                    </div>
                    <h2 class="font-['Sora'] text-[22px] font-bold text-[#1E1B4B] mb-[4px] tracking-[-0.5px]">Welcome back, {{ explode(' ', $tutorName)[0] }}! 👋</h2>
                    <p class="text-[13px] text-[#8B8FA8] font-medium">You have {{ $todaySessionsCount }} sessions scheduled today. Let's go!</p>

                    <a href="{{ route('tutor.schedule', ['action' => 'add']) }}" class="mt-[16px] inline-flex items-center gap-[6px] bg-[#6D28D9] text-white text-[12px] font-semibold py-[9px] px-[16px] rounded-[10px] cursor-pointer hover:bg-[#5b21b6] transition shadow-md">
    <svg class="w-[14px] h-[14px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <line x1="12" y1="5" x2="12" y2="19" />
        <line x1="5" y1="12" x2="19" y2="12" />
    </svg>
    Add new schedule
</a>
                </div>

                <div class="relative z-10 pr-[32px] pt-[32px] self-end">
                    <img src="{{ asset('images/foto-kucing.png') }}" alt="Foto Kucing" class="h-[200px] w-auto object-contain">
                </div>



            </div>

            <div class="grid grid-cols-3 gap-[12px] shrink-0">
                <div class="bg-white rounded-[16px] p-[16px_18px] shadow-sm">
                    <div class="text-[11px] font-semibold text-[#9CA3AF] uppercase tracking-[0.8px] mb-[8px] flex items-center justify-between">
                        Wallet Balance

                    </div>
                    <div class="font-['Sora'] text-[24px] font-bold text-[#1E1B4B] tracking-[-1px]">Rp {{ number_format($walletBalance, 0, ',', '.') }}</div>
                    <div class="text-[12px] text-[#8B8FA8] mt-[3px]">Available to withdraw</div>
                    <div class="inline-flex items-center gap-[3px] text-[11px] font-semibold px-[8px] py-[2px] rounded-[20px] mt-[6px] bg-[#D1FAE5] text-[#065F46]">
                        {{$sighIncome}} &nbsp Rp {{ number_format(abs($weeklyIncome), 0, ',', '.') }}
                    </div>
                </div>
                <div class="bg-white rounded-[16px] p-[16px_18px] shadow-sm">
                    <div class="text-[11px] font-semibold text-[#9CA3AF] uppercase tracking-[0.8px] mb-[8px]">Sessions done</div>
                    <div class="font-['Sora'] text-[26px] font-bold text-[#1E1B4B] tracking-[-1px]">{{ $sessionsDone }}</div>
                    <div class="text-[12px] text-[#8B8FA8] mt-[3px]">Since Jan 2025</div>
                    <div class="inline-flex items-center gap-[3px] text-[11px] font-semibold px-[8px] py-[2px] rounded-[20px] mt-[6px] bg-[#D1FAE5] text-[#065F46]">{{$sighStudent}} &nbsp {{ number_format ($weeklyStudent) }} new this week</div>
                </div>
                <div class="bg-white rounded-[16px] p-[16px_18px] shadow-sm">
                    <div class="text-[11px] font-semibold text-[#9CA3AF] uppercase tracking-[0.8px] mb-[8px]">Avg. rating</div>
                    <div class="font-['Sora'] text-[26px] font-bold text-[#1E1B4B] tracking-[-1px]">{{ $avgRating }}</div>
                    <div class="text-[12px] text-[#8B8FA8] mt-[3px]">From 24 reviews</div>
                    <div class="inline-flex items-center gap-[3px] text-[11px] font-semibold px-[8px] py-[2px] rounded-[20px] mt-[6px] bg-[#D1FAE5] text-[#065F46]"> {{$statusAvgRating}}</div>
                </div>
            </div>

            <div class="flex items-center justify-between mt-2 shrink-0">
                <h3 class="font-['Sora'] text-[14px] font-bold text-[#1E1B4B]">Today's schedule</h3>
                <span class="text-[12px] text-[#7C3AED] font-semibold cursor-pointer hover:underline">See all →</span>
            </div>

            <div class="grid grid-cols-4 gap-[16px] shrink-0 mb-[6px]">

                @forelse($upcomingSchedules as $index => $schedule)
                @php
                // Array warna dinamis agar tiap kartu beda warna sesuai urutan
                $colors = [
                ['bg' => 'bg-[#FDE68A]', 'text' => 'text-[#92400E]', 'icon' => 'bg-white/50 text-[#D97706]'], // Kuning
                ['bg' => 'bg-[#FECACA]', 'text' => 'text-[#991B1B]', 'icon' => 'bg-white/50 text-[#DC2626]'], // Merah
                ['bg' => 'bg-[#A7F3D0]', 'text' => 'text-[#065F46]', 'icon' => 'bg-white/50 text-[#059669]'], // Hijau
                ];
                $color = $colors[$index % count($colors)];

                // Format jam (misal: 08:00:00 jadi 08.00)
                $startTime = \Carbon\Carbon::parse($schedule->start_time)->format('H.i');
                $endTime = \Carbon\Carbon::parse($schedule->end_time)->format('H.i');
                @endphp

                <div class="{{ $color['bg'] }} rounded-[20px] p-[20px] shadow-sm relative overflow-hidden flex flex-col justify-between min-h-[140px] group cursor-pointer transition hover:-translate-y-1 hover:shadow-md">
                    <div class="w-[36px] h-[36px] rounded-[12px] {{ $color['icon'] }} flex items-center justify-center mb-[12px]">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-[#1E1B4B] text-[15px] mb-[2px]">{{ $schedule->title ?? 'Session' }}</h3>
                        <p class="{{ $color['text'] }} text-[12px] font-medium">{{ $schedule->student_name }}</p>
                        <div class="mt-[12px] {{ $color['text'] }} text-[13px] font-bold opacity-80">
                            {{ $startTime }} - {{ $endTime }}
                        </div>
                    </div>
                </div>
                @empty
                <!-- Tampilan jika belum ada jadwal sama sekali. Dibuat span 4 agar memenuhi grid. -->
                <div class="col-span-4 bg-white rounded-[20px] p-[20px] flex items-center justify-center border border-dashed border-gray-300 min-h-[140px]">
                    <p class="text-gray-500 text-sm font-medium">Belum ada jadwal kelas mendatang.</p>
                </div>
                @endforelse

            </div>

            <div class="flex items-center justify-between mt-2 shrink-0">
                <h3 class="font-['Sora'] text-[14px] font-bold text-[#1E1B4B]">Session history</h3>
                <span class="text-[12px] text-[#7C3AED] font-semibold cursor-pointer hover:underline">Export →</span>
            </div>

            <div class="flex-1 bg-white rounded-[16px] p-[18px] shadow-sm shrink-0 pb-10 mb-8">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr>
                            <th class="text-[10px] font-bold text-[#9CA3AF] uppercase tracking-[0.8px] px-[12px] pb-[12px]">Student</th>
                            <th class="text-[10px] font-bold text-[#9CA3AF] uppercase tracking-[0.8px] px-[12px] pb-[12px]">Subject</th>
                            <th class="text-[10px] font-bold text-[#9CA3AF] uppercase tracking-[0.8px] px-[12px] pb-[12px]">Date</th>
                            <th class="text-[10px] font-bold text-[#9CA3AF] uppercase tracking-[0.8px] px-[12px] pb-[12px]">Duration</th>
                            <th class="text-[10px] font-bold text-[#9CA3AF] uppercase tracking-[0.8px] px-[12px] pb-[12px]">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($sessionHistories as $history)
                        @php
                        $date = \Carbon\Carbon::parse($history->date)->format('M d, Y');

                        // Hitung durasi (selisih end_time dan start_time)
                        $start = \Carbon\Carbon::parse($history->start_time);
                        $end = \Carbon\Carbon::parse($history->end_time);
                        $durationMins = $start->diffInMinutes($end);
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-[20px] py-[16px] whitespace-nowrap">
                                <div class="font-bold text-[#1E1B4B] text-[13px]">{{ $history->student_name }}</div>
                            </td>
                            <td class="px-[20px] py-[16px] whitespace-nowrap">
                                <span class="px-3 py-1 bg-purple-50 text-purple-600 font-semibold text-[11px] rounded-full">{{ $history->title ?? 'Session' }}</span>
                            </td>
                            <td class="px-[20px] py-[16px] whitespace-nowrap text-[13px] text-[#6B7280] font-medium">
                                {{ $date }}
                            </td>
                            <td class="px-[20px] py-[16px] whitespace-nowrap text-[13px] text-[#6B7280] font-medium">
                                {{ $durationMins }} min
                            </td>
                            <td class="px-[20px] py-[16px] whitespace-nowrap">
                                @if($history->booking_status == 'completed')
                                <div class="flex items-center gap-[6px] text-[12px] font-bold text-[#059669]">
                                    <span class="w-[6px] h-[6px] rounded-full bg-[#10B981]"></span> Completed
                                </div>
                                @else
                                <div class="flex items-center gap-[6px] text-[12px] font-bold text-[#DC2626]">
                                    <span class="w-[6px] h-[6px] rounded-full bg-[#EF4444]"></span> Canceled
                                </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-[20px] py-[32px] text-center text-gray-500 text-[13px]">
                                Belum ada riwayat kelas yang diselesaikan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>

        <aside class="h-full overflow-hidden bg-white py-[24px] px-[20px] flex flex-col items-center border-l border-black/5 shadow-[-4px_0_15px_rgba(0,0,0,0.02)]">

            <div class="w-[72px] h-[72px] bg-gradient-to-br from-[#7C3AED] to-[#4F46E5] rounded-full flex items-center justify-center font-['Sora'] text-[28px] font-bold text-white mb-[12px] relative shadow-md">
                <div class="absolute -inset-[3px] rounded-full border-2 border-[#DDD6FE]"></div>
                {{ strtoupper(substr($tutorName, 0, 1)) }}
            </div>

            <h4 class="font-['Sora'] text-[15px] font-bold text-[#1E1B4B] mb-[3px]">{{ $tutorName }}</h4>
            <p class="text-[12px] text-[#8B8FA8] mb-[20px] font-medium text-center">{{ $tutorEducation }}</p>

            <a href="{{ route('tutor.settings') }}" class="w-full text-center block bg-[#EDE9FE] text-[#6D28D9] rounded-[10px] p-[10px] text-[13px] font-semibold cursor-pointer mb-[24px] transition-colors hover:bg-[#DDD6FE]">
                ✏ Edit Profile
            </a>

            <div class="text-[10px] font-bold text-[#9CA3AF] tracking-[1px] uppercase self-start mb-[10px]" id="cal-month-year-label">Month Year</div>
            <div class="w-full">
                <div class="flex items-center justify-between mb-[12px]">
                    <span class="text-[13px] font-bold text-[#1E1B4B]" id="cal-current-month">Month Year</span>
                    <div>
                        <button id="prev-month" class="text-[#7C3AED] text-[16px] px-[4px] hover:text-purple-900">‹</button>
                        <button id="next-month" class="text-[#7C3AED] text-[16px] px-[4px] hover:text-purple-900">›</button>
                    </div>
                </div>
                <div id="mini-calendar-grid" class="grid grid-cols-7 gap-[2px] text-center"></div>
            </div>

            <div class="w-full mt-[20px] flex-1 overflow-y-auto pr-1">
                <div class="text-[10px] font-bold text-[#9CA3AF] tracking-[1px] uppercase self-start mb-[10px] sticky top-0 bg-white">Upcoming</div>

                @forelse($upcomingSchedules as $index => $schedule)
                @php
                // Rotasi warna titik untuk estetik (Ungu, Pink, Teal)
                $dotColors = ['bg-[#7C3AED]', 'bg-[#EC4899]', 'bg-[#14B8A6]'];
                $dotColor = $dotColors[$index % count($dotColors)];

                // Format Tanggal & Jam
                $scheduleDate = \Carbon\Carbon::parse($schedule->date);
                $dateText = $scheduleDate->isToday() ? 'Today' : $scheduleDate->format('d M');
                $startTime = \Carbon\Carbon::parse($schedule->start_time)->format('H.i');

                // Ambil nama depan siswa saja biar tidak kepanjangan
                $studentFirstName = explode(' ', $schedule->student_name)[0];
                @endphp

                <div class="flex items-center gap-[10px] py-[10px] border-t border-[#F3F4F6] hover:bg-gray-50 transition cursor-default px-1 rounded-lg">
                    <div class="w-[8px] h-[8px] rounded-full shrink-0 {{ $dotColor }}"></div>
                    <div class="flex-1">
                        <div class="text-[12px] font-semibold text-[#1E1B4B]">{{ $schedule->title ?? 'Session' }} – {{ $studentFirstName }}</div>
                        <div class="text-[11px] text-[#9CA3AF]">{{ $dateText }}, {{ $startTime }}</div>
                    </div>
                </div>
                @empty
                <div class="py-[15px] border-t border-[#F3F4F6] text-center">
                    <div class="text-[11px] text-[#9CA3AF] font-medium">No upcoming sessions</div>
                </div>
                @endforelse

            </div>
        </aside>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const grid = document.getElementById('mini-calendar-grid');
            const monthLabel1 = document.getElementById('cal-month-year-label');
            const monthLabel2 = document.getElementById('cal-current-month');

            let currentDate = new Date();

            // Tanggal yang ada titik ungunya (event)
            const eventDates = [9, 15, 24];

            function renderCalendar(date) {
                const year = date.getFullYear();
                const month = date.getMonth();
                const today = new Date();

                const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
                const title = `${monthNames[month]} ${year}`;
                monthLabel1.textContent = title;
                monthLabel2.textContent = title;

                const firstDayIndex = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const prevMonthDays = new Date(year, month, 0).getDate();

                const daysOfWeek = ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'];
                let html = daysOfWeek.map(d => `<div class="text-[9px] font-bold text-[#9CA3AF] pb-[4px]">${d}</div>`).join('');

                for (let x = firstDayIndex; x > 0; x--) {
                    html += `<div class="text-[12px] text-[#D1D5DB] py-[5px] rounded-[6px] font-medium">${prevMonthDays - x + 1}</div>`;
                }

                for (let i = 1; i <= daysInMonth; i++) {
                    let isToday = i === today.getDate() && month === today.getMonth() && year === today.getFullYear();
                    let hasEvent = eventDates.includes(i);

                    let classes = "text-[12px] py-[5px] rounded-[6px] cursor-pointer font-medium hover:bg-[#F5F3FF] ";

                    if (isToday) {
                        classes += "bg-[#6D28D9] text-white font-bold relative ";
                        if (hasEvent) classes += "after:content-[''] after:absolute after:bottom-[1px] after:left-1/2 after:-translate-x-1/2 after:w-[4px] after:h-[4px] after:rounded-full after:bg-white";
                    } else {
                        classes += "text-[#374151] ";
                        if (hasEvent) classes += "relative after:content-[''] after:absolute after:bottom-[1px] after:left-1/2 after:-translate-x-1/2 after:w-[4px] after:h-[4px] after:rounded-full after:bg-[#7C3AED]";
                    }

                    html += `<div class="${classes}">${i}</div>`;
                }

                const totalCells = firstDayIndex + daysInMonth;
                const nextDays = 42 - totalCells;
                for (let j = 1; j <= nextDays; j++) {
                    html += `<div class="text-[12px] text-[#D1D5DB] py-[5px] rounded-[6px] font-medium">${j}</div>`;
                }

                grid.innerHTML = html;
            }

            document.getElementById('prev-month').addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar(currentDate);
            });

            document.getElementById('next-month').addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar(currentDate);
            });

            renderCalendar(currentDate);
        });
    </script>
    <script type="module">
        // Ambil ID tutor yang sedang login
        const userId = {{ auth()->id() }};

        // Dengarkan channel private milik tutor ini
        window.Echo.private(`App.Models.User.${userId}`)
            .notification((notification) => {
                console.log('Notifikasi Live Masuk!', notification);

                // 1. Update Angka di Titik Merah (Badge)
                let badge = document.getElementById('notif-badge');
                let currentCount = parseInt(badge.innerText || 0);
                badge.innerText = currentCount + 1;
                badge.style.display = 'flex'; // Paksa tampil

                // 2. Hilangkan teks "Belum ada notifikasi baru" jika ada
                let emptyMsg = document.getElementById('empty-notif');
                if(emptyMsg) emptyMsg.style.display = 'none';

                // 3. Masukkan pesan baru ke posisi paling atas di dalam Dropdown
                let list = document.getElementById('notification-list');
                let newElement = `
                    <a href="#" data-read="false" @click.prevent="openNotification('${notification.id || ''}', '${(notification.title || '').replace(/'/g, "\\'")}', '${(notification.message || '').replace(/'/g, "\\'")}', '${notification.url || '#'}', $event)" class="block p-3 border-b border-purple-100 bg-purple-50 hover:bg-purple-100 transition animate-pulse">
                        <p class="text-xs font-semibold text-[#6D28D9]">${notification.title}</p>
                        <p class="text-xs text-gray-800 mt-1">${notification.message}</p>
                        <p class="text-[9px] text-purple-400 mt-1">Baru saja</p>
                    </a>
                `;
                list.insertAdjacentHTML('afterbegin', newElement);
            });
    </script>
</body>

</html>