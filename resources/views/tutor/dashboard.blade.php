<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    @vite('resources/css/app.css')
</head>

<body class="flex h-screen w-full bg-[#E4D1FB] font-sans text-gray-900 overflow-hidden">

    <x-sidebar />

    <main class="flex-1 p-6 overflow-y-auto flex flex-col rounded-l-[60px]">
        <header class="flex items-center gap-4 mb-4 w-full">
            <div class="flex-1">
                <x-search-input placeholder="Cari data statistik..." />
            </div>
            <button class="relative p-2.5 text-gray-500 hover:bg-blue-50 hover:text-blue-700 rounded-xl transition-all duration-200 shadow-sm bg-white border border-gray-100">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                </svg>

                <span class="absolute top-2 right-2.5 block h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white"></span>
            </button>
        </header>
        <!-- card pertama -->
        <div class="relative w-full bg-[#FDF4FD] rounded-xl  border-[#E3CDFA] p-8 mb-4  overflow-hidden shadow-sm flex items-center">

            <div class="flex flex-col relative z-10 w-3/5">

                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-[#2D50B5] mb-1">
                        Welcome back, Ivan!
                    </h2>
                    <p class="text-[#7890D6] text-[15px] font-medium">
                        ready to teach today?
                    </p>
                </div>

                <div class="mb-6 flex flex-col gap-1">
                    <p class="text-[#D3B4B2] text-[15px] font-medium">
                        You have 3 sessions today
                    </p>
                    <p class="text-[#A0CFCB] text-[15px] font-medium">
                        1 new review received
                    </p>
                </div>

                <div class="pl-4">
                    <a href="#" class="inline-block text-[#2D50B5] font-semibold text-sm hover:text-blue-800 transition-colors">
                        add schedule
                    </a>
                </div>

            </div>

            <div class="absolute bottom-0 right-4 w-[45%] pointer-events-none flex justify-end">
                <img src="{{ asset('images/foto-kucing.png') }}"
                    alt="Mascots"
                    class="w-full h-auto object-contain object-bottom">
            </div>
            <!-- sub judul -->
        </div>
        <div class="flex items-center justify-between mb-2">
            <div>
                <h2 class="">Shcedule today's</h2>
            </div>
            <div>
                <button class="w-full h-fit text-[#2D50B5] bg-white hover:bg-[#2D50B5] hover:text-white font-normal py-3 px-4 rounded-lg transition duration-300">
                    View All
                </button>
            </div>
        </div>

        <!-- 3 card -->

        <div class=" flex gap-6 mb-6 ">
            <div class="flex-1 flex  items-center gap-4 bg-gradient-to-r from-[#FDD3B7] to-[#FCE8B6] p-6 rounded-xl shadow-sm ">
                <div>
                    <img src="{{ asset('images/mtk-logo.png') }}">
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-center">
                        <h3 class="text-[16px] font-bold">Mathematic Class</h3>
                        <p class="text-gray-500 text-sm font-medium">00:00</p>
                    </div>
                    <p class="text-gray-500 text-sm font-medium">Studnet Name</p>
                </div>
            </div>
            <div class="flex-1 bg-gradient-to-r from-[#FF91B8] to-[#FFB6E1] p-6 rounded-xl shadow-sm ">
                <p class="text-gray-500 text-sm font-medium">Active Tasks</p>
                <h3 class="text-2xl font-bold">48</h3>
            </div>
            <div class="flex-1 bg-gradient-to-r from-[#3BDFDA] to-[#B4DFDD] p-6 rounded-xl shadow-sm  ">
                <p class="text-gray-500 text-sm font-medium">Active Tasks</p>
                <h3 class="text-2xl font-bold">48</h3>
            </div>
            <!-- sub judul -->
        </div>
        <div class="flex items-center justify-between mb-2">
            <div>
                <h2 class="">Shcedule today's</h2>
            </div>
            <div>
                <button class="w-full h-fit text-[#2D50B5] bg-white hover:bg-[#2D50B5] hover:text-white font-normal py-3 px-4 rounded-lg transition duration-300">
                    View All
                </button>
            </div>
        </div>
        </div>

        <div class="flex-1 bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        </div>


    </main>

    <aside class="w-80 bg-white border-l border-gray-200 p-8 rounded-l-[60px] flex flex-col items-center">
        <div class="w-24 h-24 bg-blue-100 text-blue-900 rounded-full flex items-center justify-center text-3xl font-bold mb-6">I</div>
        <h2 class="text-xl font-bold text-gray-800">Ifan</h2>
        <p class="text-sm text-gray-500 mb-6 font-medium">Informatics Engineering</p>

        <button class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 px-4 rounded-lg transition duration-300">
            Edit Profil
        </button>
    </aside>

</body>

</html>