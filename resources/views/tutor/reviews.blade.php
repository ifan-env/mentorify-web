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

        /* Scrollbar tipis elegan untuk area tertentu */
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

            <!-- Header Title -->
            <div class="flex items-center justify-between shrink-0">
                <h1 class="font-['Sora'] text-[24px] font-extrabold text-[#1E1B4B]">Rating & Reviews</h1>
                <div class="text-[13px] font-semibold text-[#8B8FA8]">
                    Overview of your teaching performance
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-[300px_1fr] gap-[24px] items-start flex-1 overflow-hidden pb-[10px]">

                <!-- ================= KOLOM KIRI: STATISTIK ================= -->
                {{-- SESUDAH --}}
<div class="bg-white rounded-[24px] p-[20px] shadow-sm flex flex-col items-center h-full overflow-hidden">

                    <div class="w-[56px] h-[56px] bg-[#EDE9FE] rounded-full flex items-center justify-center mb-[10px]">
                        <svg class="w-[32px] h-[32px] text-[#7C3AED]" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>

                    <h3 class="text-[14px] font-bold text-[#1E1B4B] mb-[4px]">Student reviews</h3>
                    <div class="font-['Sora'] text-[26px] font-extrabold text-[#1E1B4B] leading-none mb-[4px]">{{ $stats['average'] }}</div>
                    <div class="text-[12px] text-[#8B8FA8] font-medium mb-[10px]">From {{ $stats['total'] }} Reviews</div>

                    <!-- Bintang Rata-rata Dinamis -->
                    <div class="flex gap-[4px] mb-[12px]">
                        @php $roundedAvg = round($stats['average']); @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-[18px] h-[18px] {{ $i <= $roundedAvg ? 'text-[#F59E0B]' : 'text-[#E5E7EB]' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            @endfor
                    </div>

                    <!-- Progress Bars -->
                    <div class="w-full space-y-[8px] mb-[16px]">
                        @for($i = 5; $i >= 1; $i--)
                        <div class="flex items-center gap-[12px]">
                            <div class="flex items-center gap-[4px] w-[24px] shrink-0 text-[12px] font-semibold text-[#8B8FA8]">
                                {{ $i }} <svg class="w-[12px] h-[12px] text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                            <div class="flex-1 h-[8px] bg-[#F3F4F6] rounded-full overflow-hidden">
                                <div class="h-full bg-[#7C3AED] rounded-full opacity-{{ $i == 5 ? '100' : ($i == 4 ? '80' : ($i == 3 ? '60' : ($i == 2 ? '40' : '20'))) }}" style="width: {{ $stats['percentages'][$i] }}%"></div>
                            </div>
                            <div class="w-[28px] text-right text-[11px] font-bold text-[#1E1B4B]">{{ $stats['percentages'][$i] }}%</div>
                        </div>
                        @endfor
                    </div>

                    <!-- Filter by Subject Dinamis -->
                    <!-- Filter by Subject -->
<div class="w-full flex-1 overflow-y-auto scroll-area min-h-0">
    <h4 class="font-['Sora'] text-[13px] font-bold text-[#1E1B4B] mb-[10px]">Filter by Subject</h4>
    <div class="space-y-[8px]">

        <!-- Tombol "All Subjects" -->
        <a href="{{ route('tutor.reviews') }}"
           class="w-full flex items-center justify-between p-[10px_14px]
                  {{ !$selectedSubject ? 'bg-[#EDE9FE] border-[#7C3AED]' : 'bg-[#F9FAFB] border-black/5 hover:bg-[#F3F4F6]' }}
                  border rounded-[12px] transition cursor-pointer">
            <span class="text-[13px] font-bold {{ !$selectedSubject ? 'text-[#6D28D9]' : 'text-[#374151]' }}">
                All Subjects
            </span>
        </a>

        <!-- TOP 3 SUBJECTS -->
        @foreach($subjects['top'] as $subject)
            @php
                $isActive = $selectedSubject == $subject->title;
                $initial  = strtoupper(substr($subject->title, 0, 1));
            @endphp
            <a href="{{ route('tutor.reviews', ['subject' => $isActive ? null : $subject->title]) }}"
               class="w-full flex items-center justify-between p-[10px_14px]
                      {{ $isActive ? 'bg-[#EDE9FE] border-[#7C3AED]' : 'bg-[#F9FAFB] border-black/5 hover:bg-[#F3F4F6]' }}
                      border rounded-[12px] transition cursor-pointer group">
                <div class="flex items-center gap-[10px]">
                    <div class="w-[28px] h-[28px] rounded-[8px]
                                {{ $isActive ? 'bg-[#7C3AED] text-white' : 'bg-[#E5E7EB] text-[#6B7280] group-hover:bg-white group-hover:shadow-sm' }}
                                flex items-center justify-center font-bold text-[12px] transition shadow-sm">
                        {{ $initial }}
                    </div>
                    <span class="text-[13px] {{ $isActive ? 'font-bold text-[#6D28D9]' : 'font-semibold text-[#374151]' }}">
                        {{ $subject->title }}
                    </span>
                </div>
                <span class="text-[11px] {{ $isActive ? 'font-bold text-[#6D28D9]' : 'font-semibold text-[#6B7280]' }}
                             bg-white px-[8px] py-[4px] rounded-[6px] {{ $isActive ? 'shadow-sm' : 'border border-black/5' }}">
                    {{ $subject->review_count }} reviews
                </span>
            </a>
        @endforeach

        <!-- TOMBOL "Other Subjects" — hanya muncul kalau ada subject selain top 3 -->
        @if($subjects['others']->isNotEmpty())
            <button onclick="document.getElementById('otherSubjectsModal').classList.remove('hidden')"
                    class="w-full flex items-center justify-center gap-[8px] p-[10px_14px]
                           bg-[#F9FAFB] border border-dashed border-[#C4B5FD] hover:bg-[#EDE9FE]
                           rounded-[12px] transition cursor-pointer group">
                <svg class="w-[14px] h-[14px] text-[#7C3AED]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <span class="text-[13px] font-semibold text-[#7C3AED]">
                    Other Subjects ({{ $subjects['others']->count() }})
                </span>
            </button>
        @endif

    </div>
</div>

<!-- ===== MODAL OTHER SUBJECTS ===== -->
@if($subjects['others']->isNotEmpty())
<div id="otherSubjectsModal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center"
     onclick="if(event.target === this) this.classList.add('hidden')">

    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/30 backdrop-blur-sm"></div>

    <!-- Modal Box -->
    <div class="relative bg-white rounded-[24px] shadow-xl w-[320px] max-h-[480px] flex flex-col overflow-hidden z-10">

        <!-- Header Modal -->
        <div class="flex items-center justify-between px-[24px] py-[20px] border-b border-gray-100 shrink-0">
            <div>
                <h3 class="font-['Sora'] text-[16px] font-bold text-[#1E1B4B]">Other Subjects</h3>
                <p class="text-[12px] text-[#8B8FA8] mt-[2px]">{{ $subjects['others']->count() }} subjects available</p>
            </div>
            <button onclick="document.getElementById('otherSubjectsModal').classList.add('hidden')"
                    class="w-[32px] h-[32px] rounded-full bg-[#F3F4F6] hover:bg-[#EDE9FE] flex items-center justify-center transition">
                <svg class="w-[14px] h-[14px] text-[#6B7280]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- List Subject di Modal -->
        <div class="overflow-y-auto scroll-area flex-1 p-[16px] space-y-[8px]">
            @foreach($subjects['others'] as $subject)
                @php
                    $isActive = $selectedSubject == $subject->title;
                    $initial  = strtoupper(substr($subject->title, 0, 1));
                @endphp
                <a href="{{ route('tutor.reviews', ['subject' => $isActive ? null : $subject->title]) }}"
                   class="w-full flex items-center justify-between p-[10px_14px]
                          {{ $isActive ? 'bg-[#EDE9FE] border-[#7C3AED]' : 'bg-[#F9FAFB] border-black/5 hover:bg-[#F3F4F6]' }}
                          border rounded-[12px] transition cursor-pointer group">
                    <div class="flex items-center gap-[10px]">
                        <div class="w-[28px] h-[28px] rounded-[8px]
                                    {{ $isActive ? 'bg-[#7C3AED] text-white' : 'bg-[#E5E7EB] text-[#6B7280] group-hover:bg-white' }}
                                    flex items-center justify-center font-bold text-[12px] transition shadow-sm">
                            {{ $initial }}
                        </div>
                        <span class="text-[13px] {{ $isActive ? 'font-bold text-[#6D28D9]' : 'font-semibold text-[#374151]' }}">
                            {{ $subject->title }}
                        </span>
                    </div>
                    <span class="text-[11px] {{ $isActive ? 'font-bold text-[#6D28D9]' : 'font-semibold text-[#6B7280]' }}
                                 bg-white px-[8px] py-[4px] rounded-[6px] {{ $isActive ? 'shadow-sm' : 'border border-black/5' }}">
                        {{ $subject->review_count }} reviews
                    </span>
                </a>
            @endforeach
        </div>

    </div>
</div>
@endif
                </div>

                <!-- ================= KOLOM KANAN: BUNGKUS UTAMA ================= -->
                <!-- Wrapper ini yang mengunci Banner di atas dan memberi ruang scroll di bawah -->
                <div class="flex flex-col h-full overflow-hidden">

                    <!-- Banner Atas -->
                    <div class="bg-gradient-to-r from-[#7C3AED] to-[#4F46E5] rounded-[24px] p-[32px] relative overflow-hidden shadow-md shrink-0">
                        <div class="absolute top-[-40px] right-[-20px] w-[150px] h-[150px] border-[1px] border-white/20 rounded-full"></div>
                        <div class="absolute top-[-20px] right-[20px] w-[150px] h-[150px] border-[1px] border-white/10 rounded-full"></div>

                        <div class="relative z-10">
                            <h2 class="font-['Sora'] text-[24px] font-bold text-white mb-[4px]">Tutor Performance 🌟</h2>
                            <p class="text-[14px] text-white/80 font-medium">({{ $stats['total'] }}+) {{ $stats['average'] }} Average Ratings</p>
                        </div>
                    </div>

                    <!-- AREA SCROLL KHUSUS KOMENTAR -->
                    <div class="flex-1 overflow-y-auto scroll-area pr-[10px] pb-[40px] flex flex-col gap-[16px] mt-[16px]">

                        <!-- Looping Review dari Database -->
                        @forelse($reviews as $review)
                        <div class="bg-white rounded-[20px] p-[24px] shadow-sm shrink-0">
                            <div class="flex items-start justify-between mb-[16px]">
                                <div class="flex items-center gap-[12px]">
                                    <!-- Inisial Nama Murid -->
                                    <div class="w-[44px] h-[44px] bg-gradient-to-br from-[#FED7AA] to-[#F97316] text-white rounded-full flex items-center justify-center font-['Sora'] font-bold text-[16px]">
                                        {{ strtoupper(substr($review->student_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-[#1E1B4B] text-[14px]">{{ $review->student_name }}</h4>
                                        <div class="flex items-center gap-2">
                                            <p class="text-[12px] text-[#8B8FA8]">{{ \Carbon\Carbon::parse($review->created_at)->format('d M, Y') }}</p>
                                            <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                            <p class="text-[11px] font-semibold text-[#7C3AED] bg-purple-50 px-2 py-0.5 rounded-md">{{ $review->subject }}</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Jumlah Bintang Dinamis Sesuai Rating -->
                                <div class="flex gap-[2px]">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-[16px] h-[16px] {{ $i <= $review->rating ? 'text-[#F59E0B]' : 'text-[#E5E7EB]' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        @endfor
                                </div>
                            </div>
                            <!-- Isi Komentar -->
                            <p class="text-[14px] text-[#4B5563] leading-[1.6] mb-[16px]">
                                {{ $review->comment }}
                            </p>
                            <!-- Tombol Aksi Bawah -->

                        </div>
                        @empty
                        <!-- Jika Belum Ada Review -->
                        <div class="bg-white rounded-[20px] p-[40px] text-center border border-dashed border-gray-300">
                            <p class="text-gray-500 font-medium">Belum ada ulasan untuk mata pelajaran ini.</p>
                        </div>
                        @endforelse

                    </div>
                </div>

            </div>
        </main>
    </div>
</body>

</html>