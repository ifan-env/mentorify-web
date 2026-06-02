<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Management - {{ config('app.name', 'Mentorify') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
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

        /* Modern DataTables Styling */
        table.dataTable {
            border-collapse: collapse !important;
            margin-top: 20px !important;
            margin-bottom: 20px !important;
        }
        table.dataTable thead th {
            border-bottom: 1px solid #E5E7EB !important;
            padding: 16px 24px !important;
            color: #1F2937 !important;
            font-weight: 700 !important;
            font-size: 14px !important;
        }
        table.dataTable tbody td {
            padding: 16px 24px !important;
            color: #4B5563 !important;
            font-size: 14px !important;
            border-bottom: 1px solid #F3F4F6 !important;
            transition: background-color 0.2s;
        }
        table.dataTable tbody tr:hover td {
            background-color: #F9FAFB !important;
        }
        table.dataTable.no-footer {
            border-bottom: 1px solid #E5E7EB !important;
        }
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #E5E7EB !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
            outline: none !important;
            background-color: white !important;
            color: #4B5563 !important;
        }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #E5E7EB !important;
            border-radius: 12px !important;
            padding: 8px 16px !important;
            outline: none !important;
            background-color: white !important;
            color: #4B5563 !important;
            margin-left: 8px !important;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #3B4AD0 !important;
            box-shadow: 0 0 0 2px rgba(59, 74, 208, 0.1) !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 8px !important;
            padding: 6px 14px !important;
            margin: 0 4px !important;
            border: 1px solid transparent !important;
            font-weight: 500 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #3B4AD0 !important;
            color: white !important;
            border: 1px solid #3B4AD0 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #F3E8FF !important;
            color: #3B4AD0 !important;
            border: 1px solid #C4B5FD !important;
        }
        .dataTables_wrapper .dataTables_info {
            color: #6B7280 !important;
            font-size: 14px !important;
            padding-top: 10px !important;
        }
    </style>
</head>

<body class="bg-[#E4D1FB] h-screen w-full overflow-hidden font-['Plus_Jakarta_Sans'] text-gray-900"
    x-data="{ showAddModal: {{ request('action') == 'add' ? 'true' : 'false' }}, showEditModal: false, showDeleteModal: false, showDetailModal: false, editData: {}, detailData: {}, deleteUrl: '' }"
    @open-detail.window="detailData = $event.detail; showDetailModal = true"
    @open-edit.window="editData = $event.detail; showEditModal = true"
    @open-delete.window="deleteUrl = $event.detail; showDeleteModal = true">

    <div class="grid grid-cols-[260px_1fr] h-full w-full">

        <x-sidebar-tutor />

        <main class="h-full overflow-y-auto p-[40px]">

            <div class="bg-white rounded-[32px] min-h-full p-[40px] flex flex-col gap-[30px] shadow-sm">
                
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                {{-- Header with Add Button --}}
                {{-- <div class="flex items-center justify-end gap-[20px]">
                    <button @click="showAddModal = true" class="bg-[#3B4AD0] border border-transparent rounded-[12px] px-[24px] py-[12px] text-[14px] font-medium text-white shadow-sm hover:bg-[#2e3ba3] transition-colors">
                        Add Schedule
                    </button>
                </div> --}}

                {{-- Title Section --}}
                <div>
                    <div class="flex justify-between">
                        <h1 class="font-['Sora'] text-[32px] font-bold text-[#3B4AD0] mb-[8px]">Schedule Management</h1>
                    <div class="flex items-center justify-end gap-[20px]">
                    <button @click="showAddModal = true" class="bg-[#3B4AD0] border border-transparent rounded-[12px] px-[24px] py-[12px] text-[14px] font-medium text-white shadow-sm hover:bg-[#2e3ba3] transition-colors">
                        Add Schedule
                    </button>
                </div>
                    </div>
                    <p class="text-[16px] text-[#3B4AD0]/70 font-medium">manage your teaching schedule with ease</p>
                </div>

                {{-- Filters --}}
                <form action="{{ route('tutor.schedule') }}" method="GET" class="flex gap-[12px] items-center">
                    <select name="month" class="bg-white border border-gray-300 rounded-full px-[20px] py-[10px] text-[14px] font-medium text-gray-600 shadow-sm outline-none hover:bg-gray-50 cursor-pointer" onchange="this.form.submit()">
                        <option value="">All Months</option>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ sprintf('%02d', $i) }}" {{ request('month') == sprintf('%02d', $i) ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
                    </select>
                    <input type="date" name="date" value="{{ request('date') }}" class="bg-white border border-gray-300 rounded-full px-[20px] py-[10px] text-[14px] font-medium text-gray-600 shadow-sm outline-none hover:bg-gray-50 cursor-pointer" onchange="this.form.submit()">
                    @if(request('month') || request('date'))
                        <a href="{{ route('tutor.schedule') }}" class="text-sm text-red-500 hover:text-red-700 font-medium underline">Clear Filter</a>
                    @endif
                </form>

                {{-- Table Section --}}
                <div class="flex-1 w-full overflow-x-auto mt-[10px]">
                    <table id="scheduleTable" class="w-full text-left" style="width:100%">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Date</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($schedules as $schedule)
                            <tr>
                                <td>{{ $schedule->title }}</td>
                                <td>{{ $schedule->description }}</td>
                                <td>{{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</td>
                                <td>{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</td>
                                <td>
                                    <div class="flex gap-4">
                                        <button type="button" data-schedule='@json($schedule)' onclick="window.dispatchEvent(new CustomEvent('open-detail', {detail: JSON.parse(this.dataset.schedule)}))" class="text-blue-500 hover:text-blue-700 text-[14px] font-semibold transition-colors">Detail</button>
                                        <button type="button" data-schedule='@json($schedule)' onclick="window.dispatchEvent(new CustomEvent('open-edit', {detail: JSON.parse(this.dataset.schedule)}))" class="text-[#3B4AD0] hover:text-[#2e3ba3] text-[14px] font-semibold transition-colors">Edit</button>
                                        <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-delete', {detail: '{{ route('tutor.schedule.destroy', $schedule->id) }}'}))" class="text-red-500 hover:text-red-700 text-[14px] font-semibold transition-colors">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </main>

    </div>

    {{-- Add Schedule Modal --}}
    <div x-show="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" style="display: none;">
        <div class="bg-white rounded-[24px] w-full max-w-lg p-[30px] shadow-lg" @click.away="showAddModal = false">
            <h2 class="text-[24px] font-bold text-[#3B4AD0] mb-[20px]">Add Schedule</h2>
            <form action="{{ route('tutor.schedule.store') }}" method="POST" class="flex flex-col gap-[15px]">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="title" required class="w-full border border-gray-300 rounded-[12px] px-[16px] py-[10px] outline-none focus:border-[#3B4AD0]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" required class="w-full border border-gray-300 rounded-[12px] px-[16px] py-[10px] outline-none focus:border-[#3B4AD0] h-[80px]"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input type="date" name="date" required class="w-full border border-gray-300 rounded-[12px] px-[16px] py-[10px] outline-none focus:border-[#3B4AD0]">
                </div>

                <div class="flex gap-[15px]">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Time</label>
                        <input type="time" name="start_time" required class="w-full border border-gray-300 rounded-[12px] px-[16px] py-[10px] outline-none focus:border-[#3B4AD0]">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Time</label>
                        <input type="time" name="end_time" required class="w-full border border-gray-300 rounded-[12px] px-[16px] py-[10px] outline-none focus:border-[#3B4AD0]">
                    </div>
                </div>
                <div class="flex justify-end gap-[10px] mt-[10px]">
                    <button type="button" @click="showAddModal = false" class="px-[20px] py-[10px] border border-gray-300 rounded-[12px] text-gray-700 font-medium hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-[20px] py-[10px] bg-[#3B4AD0] rounded-[12px] text-white font-medium hover:bg-[#2e3ba3]">Save</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Schedule Modal --}}
    <div x-show="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" style="display: none;">
        <div class="bg-white rounded-[24px] w-full max-w-lg p-[30px] shadow-lg" @click.away="showEditModal = false">
            <h2 class="text-[24px] font-bold text-[#3B4AD0] mb-[20px]">Edit Schedule</h2>
            <form :action="'{{ route('tutor.schedule.update', '') }}/' + editData.id" method="POST" class="flex flex-col gap-[15px]">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="title" x-model="editData.title" required class="w-full border border-gray-300 rounded-[12px] px-[16px] py-[10px] outline-none focus:border-[#3B4AD0]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" x-model="editData.description" required class="w-full border border-gray-300 rounded-[12px] px-[16px] py-[10px] outline-none focus:border-[#3B4AD0] h-[80px]"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input type="date" name="date" x-model="editData.date" required class="w-full border border-gray-300 rounded-[12px] px-[16px] py-[10px] outline-none focus:border-[#3B4AD0]">
                </div>

                <div class="flex gap-[15px]">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Time</label>
                        <input type="time" name="start_time" :value="editData.start_time ? editData.start_time.substring(0,5) : ''" required class="w-full border border-gray-300 rounded-[12px] px-[16px] py-[10px] outline-none focus:border-[#3B4AD0]">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Time</label>
                        <input type="time" name="end_time" :value="editData.end_time ? editData.end_time.substring(0,5) : ''" required class="w-full border border-gray-300 rounded-[12px] px-[16px] py-[10px] outline-none focus:border-[#3B4AD0]">
                    </div>
                </div>
                <div class="flex justify-end gap-[10px] mt-[10px]">
                    <button type="button" @click="showEditModal = false" class="px-[20px] py-[10px] border border-gray-300 rounded-[12px] text-gray-700 font-medium hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-[20px] py-[10px] bg-[#3B4AD0] rounded-[12px] text-white font-medium hover:bg-[#2e3ba3]">Update</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div x-show="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="bg-white rounded-[24px] w-full max-w-sm p-[30px] shadow-2xl transform transition-all text-center" @click.away="showDeleteModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-6">
                <svg class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h2 class="text-[20px] font-bold text-gray-900 mb-[8px]">Delete Schedule?</h2>
            <p class="text-sm text-gray-500 mb-[24px]">Are you sure you want to delete this schedule? This action cannot be undone.</p>
            <div class="flex justify-center gap-[12px]">
                <button type="button" @click="showDeleteModal = false" class="px-[20px] py-[10px] w-full border border-gray-300 rounded-[12px] text-gray-700 font-medium hover:bg-gray-50 transition-colors">Cancel</button>
                <form :action="deleteUrl" method="POST" class="w-full">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-[20px] py-[10px] w-full bg-red-500 rounded-[12px] text-white font-medium hover:bg-red-600 transition-colors shadow-sm shadow-red-500/30">Delete</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Detail Schedule Modal --}}
    <div x-show="showDetailModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" style="display: none;">
        <div class="bg-white rounded-[24px] w-full max-w-lg p-[30px] shadow-lg" @click.away="showDetailModal = false">
            <h2 class="text-[24px] font-bold text-[#3B4AD0] mb-[20px]">Schedule Detail</h2>
            <div class="flex flex-col gap-[15px]">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Title</label>
                    <p class="text-[16px] font-semibold text-gray-900" x-text="detailData.title"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Description</label>
                    <p class="text-[16px] text-gray-900" x-text="detailData.description"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Date</label>
                    <p class="text-[16px] text-gray-900" x-text="detailData.date"></p>
                </div>
                <div class="flex gap-[15px]">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-500 mb-1">Start Time</label>
                        <p class="text-[16px] text-gray-900" x-text="detailData.start_time ? detailData.start_time.substring(0,5) : ''"></p>
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-500 mb-1">End Time</label>
                        <p class="text-[16px] text-gray-900" x-text="detailData.end_time ? detailData.end_time.substring(0,5) : ''"></p>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Meeting URL</label>
                    <template x-if="detailData.booking && detailData.booking.meeting_link">
                        <a :href="detailData.booking.meeting_link" target="_blank" class="text-[#3B4AD0] hover:underline text-[16px]" x-text="detailData.booking.meeting_link"></a>
                    </template>
                    <template x-if="!(detailData.booking && detailData.booking.meeting_link)">
                        <p class="text-[16px] text-gray-400 italic">No booking / meeting link available yet</p>
                    </template>
                </div>
                <div class="flex justify-end mt-[10px]">
                    <button type="button" @click="showDetailModal = false" class="px-[20px] py-[10px] border border-gray-300 rounded-[12px] text-gray-700 font-medium hover:bg-gray-50">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts for DataTables --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#scheduleTable').DataTable();
        });
    </script>
</body>

</html>
