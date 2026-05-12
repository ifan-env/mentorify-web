<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mentorify')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #ffffff; --surface: #f9f9f9; --surface2: #f2f2f2;
            --border: rgba(0,0,0,0.08); --border-strong: rgba(0,0,0,0.14);
            --text: #0a0a0a; --text-muted: #555; --text-dim: #999;
            --accent: #B088DE; --accent-dark: #9B6FCC; --accent-light: rgba(176,136,222,0.12);
            --radius: 12px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); line-height: 1.6; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; }

        /* ── NAV ── */
        nav { position: fixed; top: 0; left: 0; right: 0; z-index: 100; background: rgba(255,255,255,0.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border); height: 60px; transition: box-shadow 0.2s; }
        nav.scrolled { box-shadow: 0 1px 24px rgba(0,0,0,0.07); }
        .nav-inner { max-width: 1200px; margin: 0 auto; padding: 0 24px; height: 60px; display: flex; align-items: center; gap: 32px; }
        .nav-logo { display: flex; align-items: center; gap: 8px; font-size: 16px; font-weight: 700; letter-spacing: -0.02em; color: var(--text); flex-shrink: 0; }
        .nav-links { display: flex; align-items: center; gap: 4px; margin-left: auto; }
        .nav-links a { font-size: 14px; font-weight: 500; color: var(--text-muted); padding: 6px 12px; border-radius: 8px; transition: color 0.2s, background 0.2s; }
        .nav-links a:hover { color: var(--text); background: var(--surface2); }
        .nav-cta { background: var(--accent) !important; color: #fff !important; padding: 8px 18px !important; border-radius: 9px !important; font-weight: 600 !important; }
        .nav-cta:hover { background: var(--accent-dark) !important; }
        .nav-avatar-wrap { position: relative; }
        .nav-avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--accent-light); border: 2px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; color: var(--accent); cursor: pointer; transition: border-color 0.2s, transform 0.2s; user-select: none; }
        .nav-avatar:hover { transform: scale(1.08); border-color: var(--text); }
        .profile-dropdown { position: fixed; top: 60px; right: 24px; width: 260px; background: #fff; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 16px 40px rgba(0,0,0,0.12); padding: 8px; z-index: 200; opacity: 0; pointer-events: none; transform: translateY(-8px); transition: opacity 0.18s, transform 0.18s; }
        .profile-dropdown.open { opacity: 1; pointer-events: all; transform: translateY(0); }
        .dd-user-header { display: flex; align-items: center; gap: 12px; padding: 10px 12px 12px; border-bottom: 1px solid var(--border); margin-bottom: 6px; }
        .dd-user-info { flex: 1; min-width: 0; }
        .dd-user-name { font-size: 15px; font-weight: 700; color: #1a1a1a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .dd-user-email { font-size: 12px; color: #9ca3af; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 1px; }
        .dd-avatar { width: 42px; height: 42px; border-radius: 50%; background: linear-gradient(135deg, #a78bfa, #ec4899, #f59e0b); padding: 2px; flex-shrink: 0; }
        .dd-avatar-inner { width: 100%; height: 100%; border-radius: 50%; background: #e8e8e8; display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 700; color: #555; }
        .dd-menu { display: flex; flex-direction: column; gap: 1px; }
        .dd-item { display: flex; align-items: center; gap: 11px; padding: 10px 12px; border-radius: 10px; font-size: 14px; font-weight: 500; color: #1a1a1a; cursor: pointer; transition: background 0.13s; background: none; border: none; font-family: inherit; width: 100%; text-align: left; }
        .dd-item:hover { background: var(--surface2); }
        .dd-item.danger { color: #ef4444; }
        .dd-item.danger:hover { background: #fef2f2; }
        .dd-item-icon { width: 32px; height: 32px; border-radius: 8px; background: var(--surface2); display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: var(--text-muted); }
        .dd-item-label { flex: 1; }
        .dd-divider { height: 1px; background: var(--border); margin: 4px 0; }
        .dd-item-badge { font-size: 11px; font-weight: 700; padding: 2px 7px; border-radius: 999px; letter-spacing: 0.04em; }
        .dd-item-badge.gray { background: var(--surface2); color: var(--text-muted); }

        /* ── Lang switcher (guest) ── */
        .nav-lang-btn { display: flex; align-items: center; gap: 5px; background: none; border: 1.5px solid var(--border-strong); border-radius: 8px; padding: 5px 10px; font-size: 13px; font-weight: 600; color: var(--text-muted); cursor: pointer; font-family: inherit; transition: border-color 0.18s, color 0.18s; position: relative; }
        .nav-lang-btn:hover { border-color: var(--text); color: var(--text); }
        .nav-lang-dropdown { position: absolute; top: calc(100% + 8px); right: 0; background: #fff; border: 1px solid var(--border); border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.10); padding: 6px; min-width: 170px; z-index: 300; display: none; }
        .nav-lang-dropdown.open { display: block; }
        .nav-lang-option { display: flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 8px; font-size: 13px; color: var(--text); transition: background 0.13s; text-decoration: none; }
        .nav-lang-option:hover { background: var(--surface2); }
        .nav-lang-option .check { margin-left: auto; color: var(--accent); }

        /* ── FOOTER ── */
        footer { background: var(--surface); border-top: 1px solid var(--border); padding: 64px 0 0; margin-top: 80px; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 48px; padding-bottom: 48px; }
        .footer-brand .logo { display: flex; align-items: center; gap: 8px; font-size: 16px; font-weight: 700; color: var(--text); margin-bottom: 12px; }
        .footer-brand p { font-size: 13px; color: var(--text-muted); line-height: 1.7; max-width: 240px; }
        .footer-col h5 { font-size: 12px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--text-dim); margin-bottom: 14px; }
        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .footer-col ul li a { font-size: 14px; color: var(--text-muted); transition: color 0.2s; }
        .footer-col ul li a:hover { color: var(--text); }
        .footer-bottom { border-top: 1px solid var(--border); padding: 20px 0; display: flex; justify-content: space-between; align-items: center; }
        .footer-bottom p { font-size: 13px; color: var(--text-dim); }
        .footer-social { display: flex; gap: 20px; }
        .footer-social a { font-size: 13px; color: var(--text-dim); transition: color 0.2s; }
        .footer-social a:hover { color: var(--text); }

        @media (max-width: 900px) { .footer-grid { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 480px) { .footer-grid { grid-template-columns: 1fr; } .footer-bottom { flex-direction: column; gap: 12px; text-align: center; } .nav-links a:not(.nav-cta):not(:last-child) { display: none; } }
    </style>
    @yield('styles')
</head>
<body>

<nav id="main-nav">
    <div class="nav-inner">
        <a href="{{ route('landing') }}" class="nav-logo">
            <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><rect width="22" height="22" rx="6" fill="#0a0a0a"/><circle cx="11" cy="11" r="5" stroke="#fff" stroke-width="1.8"/><circle cx="11" cy="11" r="2" fill="#fff"/></svg>
            Mentorify
        </a>
        <div class="nav-links">
            <a href="{{ route('landing') }}">{{ __('Home') }}</a>
            <a href="{{ route('pengajar') }}">{{ __('Become a Tutor') }}</a>

            {{-- Language Switcher (visible to all) --}}
            <div style="position:relative;" id="nav-lang-wrap">
                <button class="nav-lang-btn" onclick="toggleLangMenu(event)">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    {{ strtoupper(app()->getLocale()) }}
                </button>
                <div class="nav-lang-dropdown" id="nav-lang-dropdown">
                    <a href="{{ route('lang.switch', 'id') }}" class="nav-lang-option">
                        <span>🇮🇩</span> {{ __('Indonesian') }}
                        @if(app()->getLocale() === 'id') <svg class="check" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> @endif
                    </a>
                    <a href="{{ route('lang.switch', 'en') }}" class="nav-lang-option">
                        <span>🇬🇧</span> {{ __('English') }}
                        @if(app()->getLocale() === 'en') <svg class="check" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> @endif
                    </a>
                </div>
            </div>

            @guest
                <a href="{{ route('login') }}">{{ __('Sign In') }}</a>
                <a href="{{ route('register') }}" class="nav-cta">{{ __('Join') }}</a>
            @endguest
            @auth
                <div class="nav-avatar-wrap">
                    <div class="nav-avatar" id="nav-avatar-btn" onclick="toggleDropdown(event)" title="{{ Auth::user()->name }}">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="profile-dropdown" id="profile-dropdown">
                        <div class="dd-user-header">
                            <div class="dd-user-info">
                                <p class="dd-user-name">{{ Auth::user()->name }}</p>
                                <p class="dd-user-email">{{ Auth::user()->email }}</p>
                            </div>
                            <div class="dd-avatar"><div class="dd-avatar-inner">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div></div>
                        </div>
                        <div class="dd-menu">
                            <a href="{{ route('landing') }}" class="dd-item">
                                <span class="dd-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></span>
                                <span class="dd-item-label">{{ __('Home') }}</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="dd-item">
                                <span class="dd-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l-.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span>
                                <span class="dd-item-label">{{ __('Settings') }}</span>
                            </a>
                            <div class="dd-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dd-item danger">
                                    <span class="dd-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></span>
                                    <span class="dd-item-label">{{ __('Sign Out') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</nav>

<div style="padding-top: 60px;">
    @yield('content')
</div>

<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('landing') }}" class="logo">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><rect width="22" height="22" rx="6" fill="#0a0a0a"/><circle cx="11" cy="11" r="5" stroke="#fff" stroke-width="1.8"/><circle cx="11" cy="11" r="2" fill="#fff"/></svg>
                    Mentorify
                </a>
                <p>{{ __('Online learning platform connecting experts with learners across Indonesia.') }}</p>
            </div>
            <div class="footer-col">
                <h5>{{ __('For Tutors') }}</h5>
                <ul>
                    <li><a href="{{ route('pengajar') }}">{{ __('How to Register') }}</a></li>
                    <li><a href="#">{{ __('Tutor Guide') }}</a></li>
                    <li><a href="#">{{ __('Payment Policy') }}</a></li>
                    <li><a href="#">{{ __('Help Center') }}</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>{{ __('For Students') }}</h5>
                <ul>
                    <li><a href="{{ route('landing') }}">{{ __('Find a Tutor') }}</a></li>
                    <li><a href="#">{{ __('Class Categories') }}</a></li>
                    <li><a href="#">{{ __('FAQ') }}</a></li>
                    <li><a href="#">{{ __('Student Reviews') }}</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>{{ __('Company') }}</h5>
                <ul>
                    <li><a href="{{ route('tentang-kami') }}">{{ __('About Us') }}</a></li>
                    <li><a href="{{ route('karier') }}">{{ __('Career') }}</a></li>
                    <li><a href="{{ route('blog') }}">{{ __('Blog') }}</a></li>
                    <li><a href="{{ route('kebijakan-privasi') }}">{{ __('Privacy Policy') }}</a></li>
                    <li><a href="{{ route('syarat-ketentuan') }}">{{ __('Terms & Conditions') }}</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Mentorify. {{ __('All rights reserved.') }}</p>
            <div class="footer-social">
                <a href="#">Instagram</a>
                <a href="#">Twitter / X</a>
                <a href="#">LinkedIn</a>
                <a href="#">YouTube</a>
            </div>
        </div>
    </div>
</footer>

<script>
const nav = document.getElementById('main-nav');
window.addEventListener('scroll', () => nav.classList.toggle('scrolled', window.scrollY > 10));
function toggleDropdown(e) {
    e.stopPropagation();
    document.getElementById('profile-dropdown')?.classList.toggle('open');
}
function toggleLangMenu(e) {
    e.stopPropagation();
    document.getElementById('nav-lang-dropdown')?.classList.toggle('open');
}
document.addEventListener('click', () => {
    document.getElementById('profile-dropdown')?.classList.remove('open');
    document.getElementById('nav-lang-dropdown')?.classList.remove('open');
});
</script>
@yield('scripts')
</body>
</html>
