{{-- @include('admin.partials.pagination', ['paginator' => $variable, 'label' => 'data']) --}}
<div class="flex items-center justify-between px-6 py-4 border-t border-gray-100">

    {{-- Info teks --}}
    <p class="text-sm text-gray-400">
        @if($paginator->total() > 0)
            Menampilkan
            <span class="font-semibold text-gray-600">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-gray-600">{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-gray-600">{{ $paginator->total() }}</span> {{ $label ?? 'data' }}
        @else
            Tidak ada data
        @endif
    </p>

    {{-- Kontrol halaman --}}
    @if($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last    = $paginator->lastPage();
        $pages   = [];
        for ($i = 1; $i <= $last; $i++) {
            if ($i === 1 || $i === $last || abs($i - $current) <= 1) {
                $pages[] = $i;
            }
        }
        sort($pages);
    @endphp

    <div class="flex items-center gap-1">

        {{-- Prev --}}
        @if($paginator->onFirstPage())
            <span class="w-9 h-9 flex items-center justify-center rounded-lg text-gray-300 cursor-not-allowed">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               class="w-9 h-9 flex items-center justify-center rounded-lg text-gray-500 hover:bg-purple-50 hover:text-purple-600 transition">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
            </a>
        @endif

        {{-- Nomor halaman --}}
        @php $prev = null; @endphp
        @foreach($pages as $page)
            @if($prev !== null && $page - $prev > 1)
                <span class="w-9 h-9 flex items-center justify-center text-sm text-gray-400 select-none">…</span>
            @endif

            @if($page === $current)
                <span class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-bold bg-purple-600 text-white shadow-sm shadow-purple-300">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $paginator->url($page) }}"
                   class="w-9 h-9 flex items-center justify-center rounded-lg text-sm text-gray-600 hover:bg-purple-50 hover:text-purple-600 transition">
                    {{ $page }}
                </a>
            @endif

            @php $prev = $page; @endphp
        @endforeach

        {{-- Next --}}
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               class="w-9 h-9 flex items-center justify-center rounded-lg text-gray-500 hover:bg-purple-50 hover:text-purple-600 transition">
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        @else
            <span class="w-9 h-9 flex items-center justify-center rounded-lg text-gray-300 cursor-not-allowed">
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </span>
        @endif

    </div>
    @else
        <span></span>
    @endif

</div>
