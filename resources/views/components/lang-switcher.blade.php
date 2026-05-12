@props([
    'variant' => 'nav',
])

@php
    $supported = config('localization.supported', ['id', 'en']);
    $flags = ['id' => '🇮🇩', 'en' => '🇬🇧'];
@endphp

@if ($variant === 'nav')
    <div class="relative" id="nav-lang-wrap">
        <button type="button" class="nav-lang-btn" onclick="window.toggleLangMenu(event)" aria-haspopup="true" aria-expanded="false" aria-label="{{ __('Language') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            {{ strtoupper(app()->getLocale()) }}
        </button>
        <div class="nav-lang-dropdown" id="nav-lang-dropdown" role="menu">
            @foreach ($supported as $loc)
                <a href="{{ route('lang.switch', $loc) }}" class="nav-lang-option" role="menuitem">
                    <span aria-hidden="true">{{ $flags[$loc] ?? strtoupper($loc) }}</span>
                    {{ $loc === 'id' ? __('Indonesian') : __('English') }}
                    @if (app()->getLocale() === $loc)
                        <svg class="check" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
@elseif ($variant === 'submenu')
    @foreach ($supported as $loc)
        <a href="{{ route('lang.switch', $loc) }}" class="dd-item" style="padding: 8px 10px; font-size:13px; border-radius:8px;">
            <span style="font-size:16px; line-height:1;" aria-hidden="true">{{ $flags[$loc] ?? strtoupper($loc) }}</span>
            <span class="dd-item-label">{{ $loc === 'id' ? __('Indonesian') : __('English') }}</span>
            @if (app()->getLocale() === $loc)
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#B088DE" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            @endif
        </a>
    @endforeach
@elseif ($variant === 'sidebar')
    <div class="px-[14px] pb-[12px] pt-3 border-t border-purple-200/40 mt-2">
        <p class="text-[10px] font-semibold text-gray-500 tracking-[0.08em] uppercase mb-2 px-[2px]">{{ __('Language') }}</p>
        <div class="flex rounded-[10px] bg-white/50 p-1 gap-1 border border-purple-100/60">
            @foreach ($supported as $loc)
                <a
                    href="{{ route('lang.switch', $loc) }}"
                    class="flex-1 text-center text-xs font-bold py-2 rounded-[8px] transition-all {{ app()->getLocale() === $loc ? 'bg-white text-purple-700 shadow-sm' : 'text-gray-600 hover:bg-white/70' }}"
                >{{ strtoupper($loc) }}</a>
            @endforeach
        </div>
    </div>
@elseif ($variant === 'inline')
    <div {{ $attributes->merge(['class' => 'flex items-center gap-1 text-sm font-medium text-gray-600']) }}>
        @foreach ($supported as $loc)
            <a
                href="{{ route('lang.switch', $loc) }}"
                class="px-2 py-1 rounded-md transition-colors {{ app()->getLocale() === $loc ? 'bg-gray-200 text-gray-900' : 'hover:bg-gray-100 text-gray-600' }}"
            >{{ strtoupper($loc) }}</a>
            @if (! $loop->last)
                <span class="text-gray-300 select-none" aria-hidden="true">|</span>
            @endif
        @endforeach
    </div>
@endif

@once
    <script>
        window.toggleLangMenu = window.toggleLangMenu || function (e) {
            e.stopPropagation();
            document.getElementById('nav-lang-dropdown')?.classList.toggle('open');
        };
    </script>
@endonce
