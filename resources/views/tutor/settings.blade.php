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

<body class="bg-[#E4D1FB] h-screen w-full overflow-hidden font-['Plus_Jakarta_Sans'] text-gray-900">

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

                    <form action="{{ route('tutor.settings.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-[32px]">
                        @csrf
                        @method('PUT')
                        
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

                            {{-- Avatar Upload Section --}}
                            <div class="flex items-center gap-[24px] mb-[32px] pb-[32px] border-b border-gray-100">
                                <div class="relative group">
                                    <div id="avatar-container" class="w-[100px] h-[100px] rounded-full overflow-hidden border-4 border-[#F3E8FF] flex items-center justify-center shadow-inner relative {{ $tutorProfile?->avatar ? 'bg-gray-50' : 'bg-gradient-to-br from-[#7C3AED] to-[#4F46E5]' }}">
                                        @if($tutorProfile?->avatar)
                                            <img id="avatar-preview" src="{{ asset('storage/' . $tutorProfile->avatar) }}" alt="Avatar Preview" class="w-full h-full object-cover">
                                        @else
                                            <span id="avatar-initials" class="font-['Sora'] text-[36px] font-bold text-white uppercase select-none">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                            <img id="avatar-preview" src="" alt="Avatar Preview" class="w-full h-full object-cover absolute inset-0 hidden">
                                        @endif
                                    </div>
                                    <label for="avatar-input" class="absolute bottom-0 right-0 w-[32px] h-[32px] bg-[#6D28D9] rounded-full flex items-center justify-center text-white border-2 border-white shadow-md cursor-pointer hover:bg-[#5B21B6] hover:scale-105 transition-all">
                                        <svg class="w-[14px] h-[14px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                                        </svg>
                                    </label>
                                    <input type="file" id="avatar-input" name="avatar" accept="image/*" class="hidden">
                                </div>
                                <div>
                                    <h4 class="font-['Sora'] text-[15px] font-bold text-gray-900 mb-[4px]">Profile Picture</h4>
                                    <p class="text-[12px] text-gray-500 font-medium mb-[8px]">Upload a clear photo. Formats: JPG, PNG, WEBP. Max 2MB.</p>
                                    @error('avatar') <p class="text-red-500 text-[12px] font-medium mt-[4px]">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-x-[32px] gap-y-[24px]">
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Full Name</label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Enter full name" class="w-full bg-[#F8F9FA] border-2 @error('name') border-red-500 @else border-transparent @enderror rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                    @error('name') <p class="text-red-500 text-[12px] mt-[4px] font-medium">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Email Address</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Enter email address" class="w-full bg-[#F8F9FA] border-2 @error('email') border-red-500 @else border-transparent @enderror rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                    @error('email') <p class="text-red-500 text-[12px] mt-[4px] font-medium">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Phone Number</label>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Enter phone number" class="w-full bg-[#F8F9FA] border-2 @error('phone') border-red-500 @else border-transparent @enderror rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                    @error('phone') <p class="text-red-500 text-[12px] mt-[4px] font-medium">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Address</label>
                                    <input type="text" name="address" value="{{ old('address', $user->address) }}" placeholder="Enter address" class="w-full bg-[#F8F9FA] border-2 @error('address') border-red-500 @else border-transparent @enderror rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                    @error('address') <p class="text-red-500 text-[12px] mt-[4px] font-medium">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Tutor Profile Card --}}
                        <div class="border border-gray-100 rounded-[24px] p-[32px] shadow-sm">
                            <div class="flex items-center gap-[16px] mb-[32px]">
                                <div class="w-[48px] h-[48px] bg-[#ECFDF5] rounded-[14px] flex items-center justify-center text-[#10B981]">
                                    <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                                    </svg>
                                </div>
                                <h2 class="font-['Sora'] text-[22px] font-bold text-gray-900">Tutor Profile</h2>
                            </div>

                            <div class="flex flex-col gap-[24px]">
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">About Me (Bio)</label>
                                    <textarea name="bio" rows="4" placeholder="Tell students about yourself..." class="w-full bg-[#F8F9FA] border-2 @error('bio') border-red-500 @else border-transparent @enderror rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all resize-none">{{ old('bio', $tutorProfile->bio ?? '') }}</textarea>
                                    @error('bio') <p class="text-red-500 text-[12px] mt-[4px] font-medium">{{ $message }}</p> @enderror
                                </div>
                                
                                <div class="grid grid-cols-2 gap-[32px]">
                                    <div>
                                        <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Price per Lesson (Rp)</label>
                                        <input type="number" name="price_per_session" value="{{ old('price_per_session', $tutorProfile->price_per_session ?? 0) }}" placeholder="e.g. 150000" class="w-full bg-[#F8F9FA] border-2 @error('price_per_session') border-red-500 @else border-transparent @enderror rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                        @error('price_per_session') <p class="text-red-500 text-[12px] mt-[4px] font-medium">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Education</label>
                                        <input type="text" name="education" value="{{ old('education', is_array($tutorProfile->education) ? collect($tutorProfile->education)->map(fn($e) => ($e['institution'] ?? '') . ($e['field'] ? ' - ' . $e['field'] : '') . ($e['graduation_year'] ? ' (' . $e['graduation_year'] . ')' : ''))->implode('; ') : ($tutorProfile->education ?? '')) }}" placeholder="e.g. Bachelor of Computer Science" class="w-full bg-[#F8F9FA] border-2 @error('education') border-red-500 @else border-transparent @enderror rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                        @error('education') <p class="text-red-500 text-[12px] mt-[4px] font-medium">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Experience</label>
                                    <textarea name="experience" rows="3" placeholder="Describe your teaching experience..." class="w-full bg-[#F8F9FA] border-2 @error('experience') border-red-500 @else border-transparent @enderror rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all resize-none">{{ old('experience', is_array($tutorProfile->experience) ? collect($tutorProfile->experience)->map(fn($e) => ($e['title'] ?? '') . ($e['company'] ? ' at ' . $e['company'] : '') . ($e['start_year'] || $e['end_year'] ? ' (' . ($e['start_year'] ?? '') . '-' . ($e['end_year'] ?? '') . ')' : '') . ($e['description'] ? ': ' . $e['description'] : ''))->implode("\n") : ($tutorProfile->experience ?? '')) }}</textarea>
                                    @error('experience') <p class="text-red-500 text-[12px] mt-[4px] font-medium">{{ $message }}</p> @enderror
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

                            <div class="grid grid-cols-3 gap-x-[24px] gap-y-[24px]">
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Current Password</label>
                                    <input type="password" name="current_password" placeholder="Enter current password" class="w-full bg-[#F8F9FA] border-2 @error('current_password') border-red-500 @else border-transparent @enderror rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                    @error('current_password') <p class="text-red-500 text-[12px] mt-[4px] font-medium">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">New Password</label>
                                    <input type="password" name="password" placeholder="Enter new password" class="w-full bg-[#F8F9FA] border-2 @error('password') border-red-500 @else border-transparent @enderror rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                    @error('password') <p class="text-red-500 text-[12px] mt-[4px] font-medium">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-gray-700 mb-[8px]">Confirm Password</label>
                                    <input type="password" name="password_confirmation" placeholder="Confirm new password" class="w-full bg-[#F8F9FA] border-0 rounded-[12px] px-[16px] py-[14px] text-[14px] font-medium text-gray-900 focus:ring-2 focus:ring-[#6D28D9] outline-none transition-all">
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex justify-end gap-[16px] mt-[16px]">
                            <a href="{{ route('tutor.profile') }}" class="px-[32px] py-[14px] text-[15px] font-bold text-gray-700 hover:text-gray-900 transition-all flex items-center">
                                Cancel
                            </a>
                            <button type="submit" class="bg-[#6D28D9] text-white px-[32px] py-[14px] rounded-[12px] font-bold text-[15px] shadow-lg shadow-purple-200 hover:bg-[#5B21B6] transition-all">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </div>

    </div>

    <script>
        document.getElementById('avatar-input').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('avatar-preview');
                    const initials = document.getElementById('avatar-initials');
                    const container = document.getElementById('avatar-container');

                    preview.src = event.target.result;
                    preview.classList.remove('hidden');

                    if (initials) {
                        initials.classList.add('hidden');
                    }

                    // Switch background from gradient to neutral
                    container.classList.remove('from-[#7C3AED]', 'to-[#4F46E5]', 'bg-gradient-to-br');
                    container.classList.add('bg-gray-50');
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
