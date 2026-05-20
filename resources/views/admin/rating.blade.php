@extends('layouts.admin')

@section('content')

{{-- Header --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Penilaian</h1>
        <p class="text-gray-400 text-sm mt-0.5">Kelola penilaian dan ulasan tutor dari siswa</p>
    </div>
    <div class="bg-amber-50 rounded-2xl px-6 py-3 text-center">
        <p class="text-3xl font-bold text-amber-500">{{ $reviews->total() }}</p>
        <p class="text-xs text-amber-400 font-medium tracking-wide uppercase mt-0.5">Total Ulasan</p>
    </div>
</div>

{{-- Main Card --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    {{-- Toolbar --}}
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <form method="GET" class="relative">
            <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                <i data-lucide="search" class="w-4 h-4"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama siswa atau tutor..."
                class="pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg w-72
                       focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition">
        </form>

        {{-- Filter rating --}}
        <form method="GET" class="flex items-center gap-2">
            @if(request('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
            @endif
            <select name="rating" onchange="this.form.submit()"
                class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-white
                       focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition text-gray-600">
                <option value="">Semua Rating</option>
                @for($r = 5; $r >= 1; $r--)
                    <option value="{{ $r }}" {{ request('rating') == $r ? 'selected' : '' }}>
                        {{ $r }} Bintang
                    </option>
                @endfor
            </select>
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    <th class="px-6 py-3 text-left">Siswa</th>
                    <th class="px-6 py-3 text-left">Tutor</th>
                    <th class="px-6 py-3 text-left">Rating</th>
                    <th class="px-6 py-3 text-left">Komentar</th>
                    <th class="px-6 py-3 text-left">Tanggal</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($reviews as $review)
                <tr class="hover:bg-gray-50/70 transition">

                    {{-- Siswa --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 font-bold text-xs
                                        flex items-center justify-center flex-shrink-0">
                                {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-800">{{ $review->user->name ?? '-' }}</span>
                        </div>
                    </td>

                    {{-- Tutor --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 font-bold text-xs
                                        flex items-center justify-center flex-shrink-0">
                                {{ strtoupper(substr($review->tutor->name ?? 'T', 0, 1)) }}
                            </div>
                            <span class="text-gray-700">{{ $review->tutor->name ?? '-' }}</span>
                        </div>
                    </td>

                    {{-- Rating bintang --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    <svg class="w-4 h-4 text-amber-400 fill-amber-400" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @else
                                    <svg class="w-4 h-4 text-gray-200 fill-gray-200" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endif
                            @endfor
                            <span class="ml-1.5 text-xs font-semibold text-gray-500">{{ $review->rating }}/5</span>
                        </div>
                    </td>

                    {{-- Komentar --}}
                    <td class="px-6 py-4 text-gray-500 max-w-xs">
                        <p class="truncate">{{ $review->comment ?? '-' }}</p>
                    </td>

                    {{-- Tanggal --}}
                    <td class="px-6 py-4 text-gray-400 text-xs whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($review->created_at)->format('d M Y') }}
                    </td>

                    {{-- Aksi --}}
                    <td class="px-6 py-4">
                        <div class="flex justify-center">
                            <button onclick="confirmDelete({{ $review->id }})"
                                class="p-1.5 rounded-lg text-red-500 bg-red-50 hover:bg-red-100 transition" title="Hapus">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <form id="deleteForm{{ $review->id }}"
                              action="{{ route('admin.rating.delete', $review->id) }}"
                              method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-20 text-center">
                        <div class="flex flex-col items-center gap-3 text-gray-300">
                            <i data-lucide="star" class="w-14 h-14"></i>
                            <p class="text-base font-semibold text-gray-400">Belum ada penilaian</p>
                            @if(request('search') || request('rating'))
                                <p class="text-sm text-gray-400">Coba ubah filter pencarian</p>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('admin.partials.pagination', ['paginator' => $reviews, 'label' => 'penilaian'])

</div>

@endsection
