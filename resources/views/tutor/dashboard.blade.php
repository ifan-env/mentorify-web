<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tutor - {{ config('app.name', 'Mentorify') }}</title>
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
    </style>
</head>

<body class="bg-[#EDE6FA] h-screen w-full overflow-hidden font-['Plus_Jakarta_Sans'] text-gray-900">

    <div class="grid grid-cols-[220px_1fr_240px] h-full w-full">

        <x-sidebar-tutor />

        <main class="h-full overflow-y-auto p-[30px] flex flex-col gap-[20px]">

            <div class="flex items-center gap-[12px]">
                <div class="flex-1 flex items-center gap-[8px] bg-white rounded-[12px] py-[10px] px-[14px] border border-black/5 shadow-sm">
                    <svg class="w-[15px] h-[15px] text-[#9CA3AF] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input class="border-none outline-none bg-transparent text-[13px] text-gray-800 w-full placeholder:text-[#9CA3AF]" placeholder="Search students, subjects, schedules…" />
                </div>
                <div class="w-[40px] h-[40px] bg-white border border-black/5 rounded-[12px] flex items-center justify-center cursor-pointer relative shrink-0 text-[#6B7280] shadow-sm">
                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0" />
                    </svg>
                    <span class="w-[8px] h-[8px] bg-red-500 rounded-full absolute top-[9px] right-[9px] border-2 border-white"></span>
                </div>
            </div>

            <div class="bg-white rounded-[20px]  grid grid-cols-[1fr_auto] items-center gap-[16px] relative overflow-hidden shadow-sm shrink-0">
                <div class="relative z-10 p-[24px_28px]">
                    <div class="inline-flex items-center gap-[6px] bg-[#EDE9FE] text-[#6D28D9] text-[11px] font-semibold rounded-[20px] px-[10px] py-[4px] mb-[12px]">
                        <span class="w-[6px] h-[6px] rounded-full bg-[#7C3AED]"></span>
                        Online — ready to teach
                    </div>
                    <h2 class="font-['Sora'] text-[22px] font-bold text-[#1E1B4B] mb-[4px] tracking-[-0.5px]">Welcome back, Ivan! 👋</h2>
                    <p class="text-[13px] text-[#8B8FA8] font-medium">You have 3 sessions scheduled today. Let's go!</p>
                    <div class="mt-[16px] inline-flex items-center gap-[6px] bg-[#6D28D9] text-white text-[12px] font-semibold py-[9px] px-[16px] rounded-[10px] cursor-pointer hover:bg-[#5b21b6] transition shadow-md">
                        <svg class="w-[14px] h-[14px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        Add new schedule
                    </div>
                </div>

                <img src="{{ asset('images/foto-kucing.png') }}" alt="Foto Kucing">
                <div class="absolute -top-[40px] right-[0px] w-[180px] h-[180px] rounded-full bg-purple-700/5"></div>
            </div>

            <div class="grid grid-cols-3 gap-[12px] shrink-0">
                <div class="bg-white rounded-[16px] p-[16px_18px] shadow-sm">
                    <div class="text-[11px] font-semibold text-[#9CA3AF] uppercase tracking-[0.8px] mb-[8px]">Total students</div>
                    <div class="font-['Sora'] text-[26px] font-bold text-[#1E1B4B] tracking-[-1px]">24</div>
                    <div class="text-[12px] text-[#8B8FA8] mt-[3px]">Active this week</div>
                    <div class="inline-flex items-center gap-[3px] text-[11px] font-semibold px-[8px] py-[2px] rounded-[20px] mt-[6px] bg-[#D1FAE5] text-[#065F46]">▲ 12% this month</div>
                </div>
                <div class="bg-white rounded-[16px] p-[16px_18px] shadow-sm">
                    <div class="text-[11px] font-semibold text-[#9CA3AF] uppercase tracking-[0.8px] mb-[8px]">Sessions done</div>
                    <div class="font-['Sora'] text-[26px] font-bold text-[#1E1B4B] tracking-[-1px]">87</div>
                    <div class="text-[12px] text-[#8B8FA8] mt-[3px]">Since Jan 2025</div>
                    <div class="inline-flex items-center gap-[3px] text-[11px] font-semibold px-[8px] py-[2px] rounded-[20px] mt-[6px] bg-[#D1FAE5] text-[#065F46]">▲ 8 new this week</div>
                </div>
                <div class="bg-white rounded-[16px] p-[16px_18px] shadow-sm">
                    <div class="text-[11px] font-semibold text-[#9CA3AF] uppercase tracking-[0.8px] mb-[8px]">Avg. rating</div>
                    <div class="font-['Sora'] text-[26px] font-bold text-[#1E1B4B] tracking-[-1px]">4.9</div>
                    <div class="text-[12px] text-[#8B8FA8] mt-[3px]">From 24 reviews</div>
                    <div class="inline-flex items-center gap-[3px] text-[11px] font-semibold px-[8px] py-[2px] rounded-[20px] mt-[6px] bg-[#D1FAE5] text-[#065F46]">▲ Excellent</div>
                </div>
            </div>

            <div class="flex items-center justify-between mt-2 shrink-0">
                <h3 class="font-['Sora'] text-[14px] font-bold text-[#1E1B4B]">Today's schedule</h3>
                <span class="text-[12px] text-[#7C3AED] font-semibold cursor-pointer hover:underline">See all →</span>
            </div>

            <div class="grid grid-cols-[repeat(3,1fr)_auto] gap-[10px] shrink-0">
                <div class="rounded-[16px] p-[16px] cursor-pointer transition-transform duration-150 hover:-translate-y-[2px] bg-gradient-to-br from-[#FED7AA] to-[#FDE68A] shadow-sm">
                    <div class="w-[34px] h-[34px] bg-white/70 rounded-[10px] flex items-center justify-center text-[16px] mb-[12px]">➕</div>
                    <div class="text-[13px] font-bold text-[#1E1B4B] mb-[2px]">Mathematics</div>
                    <div class="text-[11px] text-[#1E1B4B]/55 font-medium">Andi Pratama</div>
                    <div class="text-[12px] font-semibold text-[#1E1B4B]/70 mt-[10px]">08.00 – 09.30</div>
                </div>
                <div class="rounded-[16px] p-[16px] cursor-pointer transition-transform duration-150 hover:-translate-y-[2px] bg-gradient-to-br from-[#FBCFE8] to-[#FCA5A5] shadow-sm">
                    <div class="w-[34px] h-[34px] bg-white/70 rounded-[10px] flex items-center justify-center text-[16px] mb-[12px]">🧪</div>
                    <div class="text-[13px] font-bold text-[#1E1B4B] mb-[2px]">Physics</div>
                    <div class="text-[11px] text-[#1E1B4B]/55 font-medium">Siti Rahma</div>
                    <div class="text-[12px] font-semibold text-[#1E1B4B]/70 mt-[10px]">10.00 – 11.30</div>
                </div>
                <div class="rounded-[16px] p-[16px] cursor-pointer transition-transform duration-150 hover:-translate-y-[2px] bg-gradient-to-br from-[#99F6E4] to-[#A5F3FC] shadow-sm">
                    <div class="w-[34px] h-[34px] bg-white/70 rounded-[10px] flex items-center justify-center text-[16px] mb-[12px]">📖</div>
                    <div class="text-[13px] font-bold text-[#1E1B4B] mb-[2px]">English</div>
                    <div class="text-[11px] text-[#1E1B4B]/55 font-medium">Budi Santoso</div>
                    <div class="text-[12px] font-semibold text-[#1E1B4B]/70 mt-[10px]">13.00 – 14.30</div>
                </div>
                <div class="bg-[#F5F3FF] border-2 border-dashed border-[#C4B5FD] rounded-[16px] p-[16px] flex flex-col items-center justify-center gap-[4px] cursor-pointer min-w-[80px] transition-colors duration-150 hover:bg-[#EDE9FE]">
                    <svg class="w-[20px] h-[20px] text-[#7C3AED] mb-[2px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="16" />
                        <line x1="8" y1="12" x2="16" y2="12" />
                    </svg>
                    <span class="text-[11px] font-semibold text-[#7C3AED] text-center">View<br>more</span>
                </div>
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
                    <tbody>
                        <tr class="border-b border-[#F3F4F6] last:border-0">
                            <td class="p-[10px_12px] text-[13px] text-[#374151] font-semibold">Andi Pratama</td>
                            <td class="p-[10px_12px]"><span class="inline-flex items-center gap-[5px] text-[12px] font-semibold px-[10px] py-[4px] rounded-[20px] bg-[#EDE9FE] text-[#6D28D9]">Mathematics</span></td>
                            <td class="p-[10px_12px] text-[13px] text-[#9CA3AF]">Apr 22, 2026</td>
                            <td class="p-[10px_12px] text-[13px] text-[#374151]">90 min</td>
                            <td class="p-[10px_12px] text-[13px] text-[#374151]"><span class="w-[7px] h-[7px] rounded-full inline-block mr-[5px] bg-[#10B981]"></span>Completed</td>
                        </tr>
                        <tr class="border-b border-[#F3F4F6] last:border-0">
                            <td class="p-[10px_12px] text-[13px] text-[#374151] font-semibold">Siti Rahma</td>
                            <td class="p-[10px_12px]"><span class="inline-flex items-center gap-[5px] text-[12px] font-semibold px-[10px] py-[4px] rounded-[20px] bg-[#DCFCE7] text-[#166534]">Physics</span></td>
                            <td class="p-[10px_12px] text-[13px] text-[#9CA3AF]">Apr 21, 2026</td>
                            <td class="p-[10px_12px] text-[13px] text-[#374151]">90 min</td>
                            <td class="p-[10px_12px] text-[13px] text-[#374151]"><span class="w-[7px] h-[7px] rounded-full inline-block mr-[5px] bg-[#10B981]"></span>Completed</td>
                        </tr>
                        <tr class="border-b border-[#F3F4F6] last:border-0">
                            <td class="p-[10px_12px] text-[13px] text-[#374151] font-semibold">Budi Santoso</td>
                            <td class="p-[10px_12px]"><span class="inline-flex items-center gap-[5px] text-[12px] font-semibold px-[10px] py-[4px] rounded-[20px] bg-[#FEF3C7] text-[#92400E]">English</span></td>
                            <td class="p-[10px_12px] text-[13px] text-[#9CA3AF]">Apr 20, 2026</td>
                            <td class="p-[10px_12px] text-[13px] text-[#374151]">60 min</td>
                            <td class="p-[10px_12px] text-[13px] text-[#374151]"><span class="w-[7px] h-[7px] rounded-full inline-block mr-[5px] bg-[#F59E0B]"></span>Rescheduled</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>

        <aside class="h-full overflow-hidden bg-white py-[24px] px-[20px] flex flex-col items-center border-l border-black/5 shadow-[-4px_0_15px_rgba(0,0,0,0.02)]">

            <div class="w-[72px] h-[72px] bg-gradient-to-br from-[#7C3AED] to-[#4F46E5] rounded-full flex items-center justify-center font-['Sora'] text-[28px] font-bold text-white mb-[12px] relative shadow-md">
                <div class="absolute -inset-[3px] rounded-full border-2 border-[#DDD6FE]"></div>
                I
            </div>

            <h4 class="font-['Sora'] text-[15px] font-bold text-[#1E1B4B] mb-[3px]">Ivan Setiawan</h4>
            <p class="text-[12px] text-[#8B8FA8] mb-[20px] font-medium text-center">Informatics Engineering</p>

            <button class="w-full bg-[#EDE9FE] text-[#6D28D9] rounded-[10px] p-[10px] text-[13px] font-semibold cursor-pointer mb-[24px] transition-colors hover:bg-[#DDD6FE]">
                ✏ Edit Profile
            </button>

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

            <div class="w-full mt-[20px]">
                <div class="text-[10px] font-bold text-[#9CA3AF] tracking-[1px] uppercase self-start mb-[10px]">Upcoming</div>

                <div class="flex items-center gap-[10px] py-[10px] border-t border-[#F3F4F6]">
                    <div class="w-[8px] h-[8px] rounded-full shrink-0 bg-[#7C3AED]"></div>
                    <div class="flex-1">
                        <div class="text-[12px] font-semibold text-[#1E1B4B]">Mathematics – Andi</div>
                        <div class="text-[11px] text-[#9CA3AF]">Today, 08.00</div>
                    </div>
                </div>

                <div class="flex items-center gap-[10px] py-[10px] border-t border-[#F3F4F6]">
                    <div class="w-[8px] h-[8px] rounded-full shrink-0 bg-[#EC4899]"></div>
                    <div class="flex-1">
                        <div class="text-[12px] font-semibold text-[#1E1B4B]">Physics – Siti</div>
                        <div class="text-[11px] text-[#9CA3AF]">Today, 10.00</div>
                    </div>
                </div>

                <div class="flex items-center gap-[10px] py-[10px] border-t border-[#F3F4F6]">
                    <div class="w-[8px] h-[8px] rounded-full shrink-0 bg-[#14B8A6]"></div>
                    <div class="flex-1">
                        <div class="text-[12px] font-semibold text-[#1E1B4B]">English – Budi</div>
                        <div class="text-[11px] text-[#9CA3AF]">Today, 13.00</div>
                    </div>
                </div>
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
</body>

</html>