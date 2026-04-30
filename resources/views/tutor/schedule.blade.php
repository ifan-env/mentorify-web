<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Management - {{ config('app.name', 'Mentorify') }}</title>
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

<body class="bg-[#F3E8FF] h-screen w-full overflow-hidden font-['Plus_Jakarta_Sans'] text-gray-900">

    <div class="grid grid-cols-[260px_1fr] h-full w-full">

        <x-sidebar-tutor />

        <main class="h-full overflow-y-auto p-[40px]">

            <div class="bg-white rounded-[32px] min-h-full p-[40px] flex flex-col gap-[30px] shadow-sm">
                
                {{-- Header with Search and Add --}}
                <div class="flex items-center justify-between gap-[20px]">
                    <div class="flex-1 max-w-[500px] flex items-center gap-[12px] bg-[#F8F7FF] rounded-[16px] py-[14px] px-[20px]">
                        <input class="border-none outline-none bg-transparent text-[15px] text-gray-500 w-full placeholder:text-gray-300" placeholder="Search" />
                    </div>
                    <button class="bg-white border border-gray-100 rounded-[12px] px-[24px] py-[12px] text-[14px] font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition-colors">
                        add schedule
                    </button>
                </div>

                {{-- Title Section --}}
                <div>
                    <h1 class="font-['Sora'] text-[32px] font-bold text-[#3B4AD0] mb-[8px]">Schedule Management</h1>
                    <p class="text-[16px] text-[#3B4AD0]/70 font-medium">manage your teaching schedule with ease</p>
                </div>

                {{-- Filters --}}
                <div class="flex gap-[12px]">
                    <div class="bg-white border border-gray-100 rounded-full px-[30px] py-[10px] text-[14px] font-medium text-gray-600 shadow-sm cursor-pointer hover:bg-gray-50">
                        Week 1
                    </div>
                    <div class="bg-white border border-gray-100 rounded-full px-[30px] py-[10px] text-[14px] font-medium text-gray-600 shadow-sm cursor-pointer hover:bg-gray-50">
                        April
                    </div>
                </div>

                {{-- Table Section --}}
                <div class="flex-1 border border-gray-100 rounded-[20px] overflow-hidden">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="py-[20px] px-[24px] text-left text-[14px] font-bold text-gray-800 border-r border-gray-100">Nama Lengkap</th>
                                <th class="py-[20px] px-[24px] text-left text-[14px] font-bold text-gray-800 border-r border-gray-100">Mata Pelajaran</th>
                                <th class="py-[20px] px-[24px] text-left text-[14px] font-bold text-gray-800 border-r border-gray-100">Tanggal</th>
                                <th class="py-[20px] px-[24px] text-left text-[14px] font-bold text-gray-800 border-r border-gray-100">Waktu</th>
                                <th class="py-[20px] px-[24px] text-left text-[14px] font-bold text-gray-800 border-r border-gray-100">Durasi</th>
                                <th class="py-[20px] px-[24px] text-left text-[14px] font-bold text-gray-800">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 0; $i < 6; $i++)
                            <tr class="border-b border-gray-50 last:border-0">
                                <td class="py-[30px] px-[24px] border-r border-gray-100"></td>
                                <td class="py-[30px] px-[24px] border-r border-gray-100"></td>
                                <td class="py-[30px] px-[24px] border-r border-gray-100"></td>
                                <td class="py-[30px] px-[24px] border-r border-gray-100"></td>
                                <td class="py-[30px] px-[24px] border-r border-gray-100"></td>
                                <td class="py-[30px] px-[24px]"></td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>

            </div>
        </main>

    </div>

</body>

</html>
