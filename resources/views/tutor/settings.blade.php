<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - {{ config('app.name', 'Mentorify') }}</title>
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

        {{-- Sidebar Component --}}
        <x-sidebar-tutor />

        {{-- Main Content Area --}}
        <div class="flex flex-col h-full overflow-hidden">

            <main class="flex-1 overflow-y-auto p-[32px]">
                <div class="bg-white rounded-[32px] p-[48px] shadow-sm min-h-full max-w-[1200px] mx-auto">
                    {{-- Page Header --}}
                    <div class="mb-[40px]">
                        <h1 class="font-['Sora'] text-[32px] font-bold text-gray-900 mb-[4px]">Settings</h1>
                        <p class="text-[15px] text-gray-500 font-medium">Manage your account</p>    
                    </div>

                    <div class="flex flex-col gap-[32px]">
                        
                        {{-- Account Settings Card --}}
                        <div class="border border-gray-100 rounded-[24px] p-[32px] shadow-sm">
                            <div class="flex items-center gap-[16px] mb-[32px]">
                                <div class="w-[48px] h-[48px] bg-[#F3E8FF] rounded-[14px] flex items-center justify-center text-[#6D28D9]">
                                    <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                    </svg>
                                </div>
                                <h2 class="font-['Sora'] text-[22px] font-bold text-gray-900">Account Settings</h2>
                            </div>

                            <div class="grid grid-cols-2 gap-x-[32px] gap-y-[24px]">
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Full Name</label>
                                    <input type="text" placeholder="Enter full name" class="w-full bg-[#F8F9FA] border-0 rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Email Address</label>
                                    <input type="email" placeholder="Enter email address" class="w-full bg-[#F8F9FA] border-0 rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Phone Number</label>
                                    <input type="text" placeholder="Enter phone number" class="w-full bg-[#F8F9FA] border-0 rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Address</label>
                                    <input type="text" placeholder="Enter address" class="w-full bg-[#F8F9FA] border-0 rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                </div>
                            </div>
                        </div>

                        {{-- Security Card --}}
                        <div class="border border-gray-100 rounded-[24px] p-[32px] shadow-sm">
                            <div class="flex items-center gap-[16px] mb-[32px]">
                                <div class="w-[48px] h-[48px] bg-[#FEE2E2] rounded-[14px] flex items-center justify-center text-[#EF4444]">
                                    <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
                                    </svg>
                                </div>
                                <h2 class="font-['Sora'] text-[22px] font-bold text-gray-900">Security</h2>
                            </div>

                            <div class="grid grid-cols-2 gap-x-[32px] gap-y-[24px]">
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Current Password</label>
                                    <input type="password" placeholder="Enter current password" class="w-full bg-[#F8F9FA] border-0 rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">New Password</label>
                                    <input type="password" placeholder="Enter new password" class="w-full bg-[#F8F9FA] border-0 rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex justify-end gap-[16px] mt-[16px]">
                            <button class="px-[32px] py-[14px] text-[15px] font-bold text-gray-700 hover:text-gray-900 transition-all">
                                Cancel
                            </button>
                            <button class="bg-[#6D28D9] text-white px-[32px] py-[14px] rounded-[12px] font-bold text-[15px] shadow-lg shadow-purple-200 hover:bg-[#5B21B6] transition-all">
                                Save Changes
                            </button>
                        </div>

                    </div>
                </div>
            </main>
        </div>

    </div>

</body>
</html>
