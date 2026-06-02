<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews - {{ config('app.name', 'Mentorify') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@400;600;700;800&display=swap');

        /* Scrollbar tipis elegan untuk area tertentu (Bukan main lagi) */
        .scroll-area::-webkit-scrollbar {
            width: 6px;
        }

        .scroll-area::-webkit-scrollbar-track {
            background: transparent;
        }

        .scroll-area::-webkit-scrollbar-thumb {
            background-color: #C4B5FD;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-[#E4D1FB] h-screen w-full overflow-hidden font-['Plus_Jakarta_Sans'] text-gray-900">

    <div class="grid grid-cols-[220px_1fr] h-full w-full">

        <x-sidebar-tutor />

        <main class="h-full overflow-hidden p-[30px] flex flex-col gap-[24px]">

            <div class="flex items-center justify-between shrink-0">
                <h1 class="font-['Sora'] text-[24px] font-extrabold text-[#1E1B4B]">Rating & Reviews</h1>
                <div class="text-[13px] font-semibold text-[#8B8FA8]">
                    Overview of your teaching performance
                </div>
            </div>

            <div class="grid grid-cols-[300px_1fr] gap-[24px] items-start flex-1 overflow-hidden pb-[10px]">

                <div class="bg-white rounded-[24px] p-[28px] shadow-sm flex flex-col items-center h-fit max-h-full overflow-y-auto scroll-area">

                    <div class="w-[72px] h-[72px] bg-[#EDE9FE] rounded-full flex items-center justify-center mb-[16px]">
                        <svg class="w-[32px] h-[32px] text-[#7C3AED]" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>

                    <h3 class="text-[14px] font-bold text-[#1E1B4B] mb-[4px]">Student reviews</h3>
                    <div class="font-['Sora'] text-[42px] font-extrabold text-[#1E1B4B] leading-none mb-[8px]">4.9</div>
                    <div class="text-[12px] text-[#8B8FA8] font-medium mb-[16px]">From 87 Reviews</div>

                    <div class="flex gap-[4px] mb-[32px]">
                        <svg class="w-[18px] h-[18px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-[18px] h-[18px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-[18px] h-[18px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-[18px] h-[18px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-[18px] h-[18px] text-[#E5E7EB]" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>

                    <div class="w-full space-y-[12px] mb-[32px]">
                        <div class="flex items-center gap-[12px]">
                            <div class="flex items-center gap-[4px] w-[24px] shrink-0 text-[12px] font-semibold text-[#8B8FA8]">
                                5 <svg class="w-[12px] h-[12px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                            <div class="flex-1 h-[8px] bg-[#F3F4F6] rounded-full overflow-hidden">
                                <div class="h-full bg-[#7C3AED] rounded-full" style="width: 87%"></div>
                            </div>
                            <div class="w-[28px] text-right text-[11px] font-bold text-[#1E1B4B]">87%</div>
                        </div>
                        <div class="flex items-center gap-[12px]">
                            <div class="flex items-center gap-[4px] w-[24px] shrink-0 text-[12px] font-semibold text-[#8B8FA8]">
                                4 <svg class="w-[12px] h-[12px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                            <div class="flex-1 h-[8px] bg-[#F3F4F6] rounded-full overflow-hidden">
                                <div class="h-full bg-[#7C3AED] rounded-full opacity-80" style="width: 10%"></div>
                            </div>
                            <div class="w-[28px] text-right text-[11px] font-bold text-[#1E1B4B]">10%</div>
                        </div>
                        <div class="flex items-center gap-[12px]">
                            <div class="flex items-center gap-[4px] w-[24px] shrink-0 text-[12px] font-semibold text-[#8B8FA8]">
                                3 <svg class="w-[12px] h-[12px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                            <div class="flex-1 h-[8px] bg-[#F3F4F6] rounded-full overflow-hidden">
                                <div class="h-full bg-[#7C3AED] rounded-full opacity-60" style="width: 2%"></div>
                            </div>
                            <div class="w-[28px] text-right text-[11px] font-bold text-[#1E1B4B]">2%</div>
                        </div>
                        <div class="flex items-center gap-[12px]">
                            <div class="flex items-center gap-[4px] w-[24px] shrink-0 text-[12px] font-semibold text-[#8B8FA8]">
                                2 <svg class="w-[12px] h-[12px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                            <div class="flex-1 h-[8px] bg-[#F3F4F6] rounded-full overflow-hidden">
                                <div class="h-full bg-[#7C3AED] rounded-full opacity-40" style="width: 1%"></div>
                            </div>
                            <div class="w-[28px] text-right text-[11px] font-bold text-[#1E1B4B]">1%</div>
                        </div>
                    </div>

                    <div class="w-full mt-[12px]">
                        <h4 class="font-['Sora'] text-[14px] font-bold text-[#1E1B4B] mb-[12px]">Filter by Subject</h4>
                        <div class="space-y-[8px]">

                            <button class="w-full flex items-center justify-between p-[10px_14px] bg-[#EDE9FE] border border-[#7C3AED] rounded-[12px] transition hover:shadow-sm cursor-pointer group">
                                <div class="flex items-center gap-[10px]">
                                    <div class="w-[28px] h-[28px] rounded-[8px] bg-[#7C3AED] text-white flex items-center justify-center font-bold text-[12px] shadow-sm">
                                        M
                                    </div>
                                    <span class="text-[13px] font-bold text-[#6D28D9]">Mathematics</span>
                                </div>
                                <span class="text-[11px] font-bold text-[#6D28D9] bg-white px-[8px] py-[4px] rounded-[6px] shadow-sm">42 reviews</span>
                            </button>

                            <button class="w-full flex items-center justify-between p-[10px_14px] bg-[#F9FAFB] border border-black/5 rounded-[12px] transition hover:bg-[#F3F4F6] hover:border-black/10 cursor-pointer group">
                                <div class="flex items-center gap-[10px]">
                                    <div class="w-[28px] h-[28px] rounded-[8px] bg-[#E5E7EB] text-[#6B7280] flex items-center justify-center font-bold text-[12px] transition group-hover:bg-white group-hover:shadow-sm">
                                        P
                                    </div>
                                    <span class="text-[13px] font-semibold text-[#374151]">Physics</span>
                                </div>
                                <span class="text-[11px] font-semibold text-[#6B7280] bg-white px-[8px] py-[4px] rounded-[6px] border border-black/5">28 reviews</span>
                            </button>

                            <button class="w-full flex items-center justify-between p-[10px_14px] bg-[#F9FAFB] border border-black/5 rounded-[12px] transition hover:bg-[#F3F4F6] hover:border-black/10 cursor-pointer group">
                                <div class="flex items-center gap-[10px]">
                                    <div class="w-[28px] h-[28px] rounded-[8px] bg-[#E5E7EB] text-[#6B7280] flex items-center justify-center font-bold text-[12px] transition group-hover:bg-white group-hover:shadow-sm">
                                        E
                                    </div>
                                    <span class="text-[13px] font-semibold text-[#374151]">English</span>
                                </div>
                                <span class="text-[11px] font-semibold text-[#6B7280] bg-white px-[8px] py-[4px] rounded-[6px] border border-black/5">17 reviews</span>
                            </button>

                        </div>
                    </div>

                </div>

                <div class="flex flex-col gap-[16px] h-full overflow-y-auto scroll-area pr-[10px] pb-[40px]">

                    <div class="flex flex-col h-full overflow-hidden">

                        <div class="bg-gradient-to-r from-[#7C3AED] to-[#4F46E5] rounded-[24px] p-[32px] relative overflow-hidden shadow-md shrink-0">
                            <div class="absolute top-[-40px] right-[-20px] w-[150px] h-[150px] border-[1px] border-white/20 rounded-full"></div>
                            <div class="absolute top-[-20px] right-[20px] w-[150px] h-[150px] border-[1px] border-white/10 rounded-full"></div>

                            <div class="relative z-10">
                                <h2 class="font-['Sora'] text-[24px] font-bold text-white mb-[4px]">Tutor Performance 🌟</h2>
                                <p class="text-[14px] text-white/80 font-medium">(87+) 4.9 Average Ratings</p>
                            </div>
                        </div>

                        <div class="flex-1 overflow-y-auto scroll-area pr-[10px] pb-[40px] flex flex-col gap-[16px] mt-[16px]">

                            <div class="bg-white rounded-[20px] p-[24px] shadow-sm shrink-0">
                                <div class="flex items-start justify-between mb-[16px]">
                                    <div class="flex items-center gap-[12px]">
                                        <div class="w-[44px] h-[44px] bg-gradient-to-br from-[#FED7AA] to-[#F97316] text-white rounded-full flex items-center justify-center font-['Sora'] font-bold text-[16px]">
                                            A
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-[#1E1B4B] text-[14px]">Andi Pratama</h4>
                                            <p class="text-[12px] text-[#8B8FA8]">22 Apr, 2026</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-[2px]">
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-[14px] text-[#4B5563] leading-[1.6] mb-[16px]">
                                    Kak Ivan mengajarnya sangat jelas dan mudah dipahami, terutama untuk materi fundamental pemrograman PHP. Saya yang awalnya kesulitan dengan konsep OOP sekarang jadi lebih paham dan bisa mempraktekkannya langsung di project. Terima kasih!
                                </p>
                                <div class="flex items-center gap-[16px] pt-[12px] border-t border-gray-100">
                                    <button class="flex items-center gap-[6px] text-[12px] font-semibold text-[#8B8FA8] hover:text-[#7C3AED] transition">
                                        <svg class="w-[14px] h-[14px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                        </svg>
                                        Reply
                                    </button>
                                    <button class="flex items-center gap-[6px] text-[12px] font-semibold text-[#8B8FA8] hover:text-[#7C3AED] transition">
                                        <svg class="w-[14px] h-[14px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                                        </svg>
                                        Share
                                    </button>
                                    <div class="ml-auto flex items-center gap-[4px] text-[12px] font-medium text-[#8B8FA8]">
                                        12 <svg class="w-[14px] h-[14px] text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white rounded-[20px] p-[24px] shadow-sm shrink-0">
                                <div class="flex items-start justify-between mb-[16px]">
                                    <div class="flex items-center gap-[12px]">
                                        <div class="w-[44px] h-[44px] bg-gradient-to-br from-[#FBCFE8] to-[#EC4899] text-white rounded-full flex items-center justify-center font-['Sora'] font-bold text-[16px]">
                                            S
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-[#1E1B4B] text-[14px]">Siti Rahma</h4>
                                            <p class="text-[12px] text-[#8B8FA8]">20 Apr, 2026</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-[2px]">
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <svg class="w-[16px] h-[16px] text-[#E5E7EB]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-[14px] text-[#4B5563] leading-[1.6] mb-[16px]">
                                    Materinya bagus, tapi menurut saya penjelasannya kadang agak terlalu cepat. Tapi saya sangat suka gaya mengajarnya yang santai dan tidak membosankan.
                                </p>
                                <div class="flex items-center gap-[16px] pt-[12px] border-t border-gray-100">
                                    <button class="flex items-center gap-[6px] text-[12px] font-semibold text-[#8B8FA8] hover:text-[#7C3AED] transition">
                                        <svg class="w-[14px] h-[14px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                        </svg>
                                        Reply
                                    </button>
                                    <button class="flex items-center gap-[6px] text-[12px] font-semibold text-[#8B8FA8] hover:text-[#7C3AED] transition">
                                        <svg class="w-[14px] h-[14px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                                        </svg>
                                        Share
                                    </button>
                                    <div class="ml-auto flex items-center gap-[4px] text-[12px] font-medium text-[#8B8FA8]">
                                        5 <svg class="w-[14px] h-[14px] text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-white rounded-[20px] p-[24px] shadow-sm shrink-0">
                                <div class="flex items-start justify-between mb-[16px]">
                                    <div class="flex items-center gap-[12px]">
                                        <div class="w-[44px] h-[44px] bg-gradient-to-br from-[#FBCFE8] to-[#EC4899] text-white rounded-full flex items-center justify-center font-['Sora'] font-bold text-[16px]">
                                            S
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-[#1E1B4B] text-[14px]">Siti Rahma</h4>
                                            <p class="text-[12px] text-[#8B8FA8]">20 Apr, 2026</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-[2px]">
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <svg class="w-[16px] h-[16px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <svg class="w-[16px] h-[16px] text-[#E5E7EB]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-[14px] text-[#4B5563] leading-[1.6] mb-[16px]">
                                    Materinya bagus, tapi menurut saya penjelasannya kadang agak terlalu cepat. Tapi saya sangat suka gaya mengajarnya yang santai dan tidak membosankan.
                                </p>
                                <div class="flex items-center gap-[16px] pt-[12px] border-t border-gray-100">
                                    <button class="flex items-center gap-[6px] text-[12px] font-semibold text-[#8B8FA8] hover:text-[#7C3AED] transition">
                                        <svg class="w-[14px] h-[14px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                        </svg>
                                        Reply
                                    </button>
                                    <button class="flex items-center gap-[6px] text-[12px] font-semibold text-[#8B8FA8] hover:text-[#7C3AED] transition">
                                        <svg class="w-[14px] h-[14px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                                        </svg>
                                        Share
                                    </button>
                                    <div class="ml-auto flex items-center gap-[4px] text-[12px] font-medium text-[#8B8FA8]">
                                        5 <svg class="w-[14px] h-[14px] text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z" />
                                        </svg>
                                    </div>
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