<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $materi->name }} | Mentorify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800;900&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Geist', system-ui, sans-serif; background: #f8f7fc; color: #111; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        a { text-decoration: none; color: inherit; }

        /* ── Animations ── */
        @keyframes fadeUp   { from { opacity:0; transform:translateY(28px); } to { opacity:1; transform:translateY(0); } }
        @keyframes fadeIn   { from { opacity:0; } to { opacity:1; } }
        @keyframes float    { 0%,100%{transform:translateY(0)rotate(0deg)} 50%{transform:translateY(-18px)rotate(3deg)} }
        @keyframes float2   { 0%,100%{transform:translateY(0)rotate(0deg)} 50%{transform:translateY(-12px)rotate(-4deg)} }
        @keyframes pulse-ring { 0%{transform:scale(.9);opacity:.7} 70%{transform:scale(1.6);opacity:0} 100%{transform:scale(.9);opacity:0} }
        @keyframes shimmer  { 0%{background-position:-600px 0} 100%{background-position:600px 0} }
        @keyframes countUp  { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }
        @keyframes slideLine{ from{width:0} to{width:100%} }
        @keyframes spin-slow { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }

        .animate-fade-up  { animation: fadeUp .7s ease forwards; }
        .animate-fade-in  { animation: fadeIn .6s ease forwards; }

        /* Intersection Observer triggered */
        .reveal { opacity:0; transform:translateY(30px); transition:opacity .65s ease, transform .65s ease; }
        .reveal.visible { opacity:1; transform:translateY(0); }
        .reveal-left  { opacity:0; transform:translateX(-30px); transition:opacity .65s ease, transform .65s ease; }
        .reveal-left.visible { opacity:1; transform:translateX(0); }
        .reveal-right { opacity:0; transform:translateX(30px); transition:opacity .65s ease, transform .65s ease; }
        .reveal-right.visible { opacity:1; transform:translateX(0); }

        /* ── Navbar ── */
        .navbar {
            background:rgba(255,255,255,.9);
            backdrop-filter:blur(12px);
            border-bottom:1px solid rgba(0,0,0,.06);
            position:sticky; top:0; z-index:100;
        }
        .navbar-inner {
            max-width:1100px; margin:0 auto; padding:0 24px;
            height:60px; display:flex; align-items:center; justify-content:space-between;
        }
        .nav-logo { font-size:18px; font-weight:800; letter-spacing:-.03em; }
        .nav-links { display:flex; gap:8px; align-items:center; }
        .nav-link { font-size:13px; color:#555; padding:7px 14px; border-radius:8px; transition:background .15s; font-weight:500; }
        .nav-link:hover { background:#f3f4f6; color:#111; }
        .nav-btn { font-size:13px; background:#111; color:#fff; padding:8px 18px; border-radius:8px; font-weight:600; transition:background .15s; }
        .nav-btn:hover { background:#333; }

        /* ── Hero ── */
        .hero {
            position:relative; overflow:hidden;
            background: linear-gradient(135deg, {{ $materi->color_from ?? '#7c3aed' }}, {{ $materi->color_to ?? '#a855f7' }});
            padding: 80px 24px 100px;
            color:#fff;
        }
        .hero::before {
            content:'';
            position:absolute; inset:0;
            background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        /* floating circles */
        .hero-circle {
            position:absolute; border-radius:50%;
            background:rgba(255,255,255,.08);
            pointer-events:none;
        }
        .hero-circle-1 { width:300px; height:300px; top:-80px; right:-60px; animation:float 7s ease-in-out infinite; }
        .hero-circle-2 { width:180px; height:180px; bottom:-40px; left:5%; animation:float2 9s ease-in-out infinite; }
        .hero-circle-3 { width:80px;  height:80px;  top:40%;  right:18%; animation:float 5s ease-in-out infinite 1s; }

        /* emoji glow ring */
        .emoji-ring { position:relative; display:inline-block; margin-bottom:20px; }
        .emoji-ring::before {
            content:'';
            position:absolute; inset:-12px; border-radius:50%;
            background:rgba(255,255,255,.15);
            animation: pulse-ring 2.5s ease-out infinite;
        }
        .hero-emoji { font-size:72px; line-height:1; display:block; filter:drop-shadow(0 8px 24px rgba(0,0,0,.3)); }

        .hero-inner { max-width:800px; margin:0 auto; position:relative; }
        .breadcrumb { display:flex; align-items:center; gap:6px; margin-bottom:20px; opacity:.8; }
        .breadcrumb a { font-size:13px; }
        .breadcrumb span { font-size:13px; opacity:.6; }

        .hero-badge {
            display:inline-block; background:rgba(255,255,255,.2);
            color:#fff; font-size:11px; font-weight:700; letter-spacing:.1em;
            text-transform:uppercase; padding:5px 14px; border-radius:20px;
            margin-bottom:18px; backdrop-filter:blur(4px);
            border:1px solid rgba(255,255,255,.25);
        }
        .hero-title {
            font-size:clamp(36px,5.5vw,54px); font-weight:900;
            letter-spacing:-.04em; line-height:1.08; margin-bottom:20px;
            animation: fadeUp .7s .1s ease both;
        }
        .hero-intro {
            font-size:17px; line-height:1.75; opacity:.92; max-width:620px;
            animation: fadeUp .7s .25s ease both;
        }

        /* ── Stats bar ── */
        .stats-bar {
            background:#fff; border-radius:20px;
            box-shadow:0 4px 32px rgba(0,0,0,.08);
            padding:0; max-width:800px; margin:-44px auto 0;
            display:grid; grid-template-columns:repeat(3,1fr);
            position:relative; z-index:10;
            overflow:hidden; border:1px solid #f0eaff;
        }
        .stat-item { padding:22px 24px; text-align:center; }
        .stat-item:not(:last-child) { border-right:1px solid #f3f4f6; }
        .stat-num { font-size:26px; font-weight:800; letter-spacing:-.02em; }
        .stat-label { font-size:12px; color:#888; margin-top:3px; font-weight:500; }

        /* ── Main layout ── */
        .main-wrap { max-width:1100px; margin:0 auto; padding:56px 24px 80px; display:grid; grid-template-columns:1fr 300px; gap:40px; align-items:start; }
        @media(max-width:768px){ .main-wrap{ grid-template-columns:1fr; } }

        /* ── Cards ── */
        .card { background:#fff; border-radius:20px; padding:36px; border:1px solid #f0eaff; box-shadow:0 2px 16px rgba(124,58,237,.04); margin-bottom:28px; }
        .card-title { font-size:21px; font-weight:800; letter-spacing:-.03em; margin-bottom:20px; display:flex; align-items:center; gap:10px; }
        .card-title-icon { width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0; }
        .desc-text { font-size:15px; line-height:1.85; color:#444; }
        .desc-text strong { color:#111; font-weight:700; }

        /* ── Topics grid ── */
        .topics-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:10px; }
        .topic-chip {
            display:flex; align-items:center; gap:10px;
            background:#faf5ff; border:1px solid #e9d5ff;
            border-radius:12px; padding:12px 16px;
            font-size:13px; font-weight:600; color:#5b21b6;
            transition:all .2s;
        }
        .topic-chip:hover { background:#f3e8ff; transform:translateY(-2px); box-shadow:0 4px 12px rgba(124,58,237,.1); }
        .topic-check { width:20px; height:20px; border-radius:6px; background:linear-gradient(135deg, {{ $materi->color_from ?? '#7c3aed' }}, {{ $materi->color_to ?? '#a855f7' }}); display:flex; align-items:center; justify-content:center; flex-shrink:0; }

        /* ── Fun facts ── */
        .fact-card {
            border:1px solid #e9d5ff; border-radius:16px; overflow:hidden;
            margin-bottom:12px; cursor:pointer;
            transition:box-shadow .2s, border-color .2s;
        }
        .fact-card:hover { box-shadow:0 4px 20px rgba(124,58,237,.1); border-color:#c4b5fd; }
        .fact-header {
            display:flex; align-items:center; gap:14px;
            padding:16px 20px; background:#fff;
            user-select:none;
        }
        .fact-num {
            width:32px; height:32px; border-radius:10px; flex-shrink:0;
            display:flex; align-items:center; justify-content:center;
            font-size:13px; font-weight:800; color:#fff;
            background:linear-gradient(135deg, {{ $materi->color_from ?? '#7c3aed' }}, {{ $materi->color_to ?? '#a855f7' }});
        }
        .fact-preview { font-size:14px; font-weight:600; color:#111; flex:1; }
        .fact-chevron { color:#a78bfa; transition:transform .25s; font-size:12px; }
        .fact-card.open .fact-chevron { transform:rotate(180deg); }
        .fact-body {
            background:#faf5ff; padding:0 20px; max-height:0; overflow:hidden;
            transition:max-height .35s ease, padding .35s ease;
            font-size:14px; line-height:1.75; color:#4b5563;
        }
        .fact-card.open .fact-body { max-height:200px; padding:16px 20px; }

        /* ── Tutor cards ── */
        .tutors-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:16px; }
        .tutor-card {
            background:#fff; border-radius:18px; padding:20px;
            border:1px solid #f0eaff;
            transition:all .25s;
            cursor:pointer;
        }
        .tutor-card:hover {
            transform:translateY(-5px);
            box-shadow:0 16px 40px rgba(124,58,237,.12);
            border-color:#c4b5fd;
        }
        .tutor-avatar {
            width:56px; height:56px; border-radius:14px;
            object-fit:cover; flex-shrink:0;
            border:2px solid #f3e8ff;
        }
        .tutor-avatar-placeholder {
            width:56px; height:56px; border-radius:14px; flex-shrink:0;
            display:flex; align-items:center; justify-content:center;
            font-size:22px; font-weight:800; color:#fff;
            background:linear-gradient(135deg, {{ $materi->color_from ?? '#7c3aed' }}, {{ $materi->color_to ?? '#a855f7' }});
        }
        .tutor-name { font-size:15px; font-weight:700; margin-bottom:2px; }
        .tutor-title { font-size:12px; font-weight:500; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .tutor-stat { display:flex; align-items:center; gap:4px; font-size:12px; color:#6b7280; }
        .skill-tag { background:#f5f3ff; color:#6d28d9; font-size:11px; font-weight:600; padding:3px 8px; border-radius:6px; }
        .tutor-cta {
            margin-top:16px; background:linear-gradient(135deg, {{ $materi->color_from ?? '#7c3aed' }}, {{ $materi->color_to ?? '#a855f7' }});
            color:#fff; text-align:center; padding:10px; border-radius:10px;
            font-size:13px; font-weight:700; transition:opacity .15s;
        }
        .tutor-cta:hover { opacity:.9; }

        /* ── Sidebar ── */
        .sidebar-card { background:#fff; border-radius:16px; padding:20px; border:1px solid #f0eaff; margin-bottom:16px; }
        .sidebar-title { font-size:13px; font-weight:700; color:#374151; margin-bottom:14px; text-transform:uppercase; letter-spacing:.06em; }
        .sidebar-search input {
            width:100%; padding:10px 14px; border:1.5px solid #e5e7eb;
            border-radius:10px; font-size:13px; outline:none; font-family:inherit;
            transition:border .2s, box-shadow .2s;
        }
        .sidebar-search input:focus { border-color: {{ $materi->color_from ?? '#7c3aed' }}; box-shadow:0 0 0 3px rgba(124,58,237,.1); }
        .related-item {
            display:flex; align-items:center; gap:10px;
            padding:9px 10px; border-radius:10px; transition:background .15s;
        }
        .related-item:hover { background:#f5f3ff; }
        .related-emoji { font-size:20px; line-height:1; }
        .related-name { font-size:13px; font-weight:600; color:#111; }
        .related-cat  { font-size:11px; color:#9ca3af; }

        /* ── Empty state ── */
        .empty-state { background:#fff; border-radius:20px; padding:60px; text-align:center; border:1px solid #f0eaff; }
    </style>
</head>
<body>

{{-- ── NAVBAR ─────────────────────────────────── --}}
<nav class="navbar">
    <div class="navbar-inner">
        <a href="{{ route('landing') }}" class="nav-logo" style="display:flex; align-items:center; gap:8px;">
            <img src="{{ asset('images/logo_mentorify.png') }}" alt="Mentorify" style="height:30px; width:30px; object-fit:contain;">
            Mentorify
        </a>
        <div class="nav-links">
            <a href="{{ route('landing') }}" class="nav-link">Beranda</a>
            @auth
                <a href="{{ route('dashboard') }}" class="nav-btn">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                <a href="{{ route('register') }}" class="nav-btn">Daftar Gratis</a>
            @endauth
        </div>
    </div>
</nav>

{{-- ── HERO ─────────────────────────────────────── --}}
<section class="hero">
    {{-- Decorative circles --}}
    <div class="hero-circle hero-circle-1"></div>
    <div class="hero-circle hero-circle-2"></div>
    <div class="hero-circle hero-circle-3"></div>

    {{-- Extra SVG decor --}}
    <svg style="position:absolute;right:8%;top:50%;transform:translateY(-50%);opacity:.07;animation:spin-slow 30s linear infinite" width="260" height="260" viewBox="0 0 260 260" fill="none">
        <circle cx="130" cy="130" r="120" stroke="white" stroke-width="2" stroke-dasharray="8 6"/>
        <circle cx="130" cy="130" r="80"  stroke="white" stroke-width="2" stroke-dasharray="4 8"/>
        <circle cx="130" cy="130" r="40"  stroke="white" stroke-width="1.5" stroke-dasharray="3 6"/>
    </svg>

    <div class="hero-inner animate-fade-up">
        <div class="breadcrumb">
            <a href="{{ route('landing') }}">Beranda</a>
            <span>›</span>
            <span>{{ $materi->name }}</span>
        </div>

        <div class="emoji-ring">
            <span class="hero-emoji">{{ $materi->emoji }}</span>
        </div>

        @if(isset($materi->category) && $materi->category)
        <div class="hero-badge">{{ $materi->category }}</div>
        @endif

        <h1 class="hero-title">{{ $materi->name }}</h1>
        <p class="hero-intro">{{ $materi->intro }}</p>
    </div>
</section>

{{-- ── STATS BAR ──────────────────────────────────── --}}
<div style="max-width:800px; margin:0 auto; padding:0 24px;">
    <div class="stats-bar reveal">
        <div class="stat-item">
            <div class="stat-num" style="color:{{ $materi->color_from ?? '#7c3aed' }}">{{ $tutors->count() }}</div>
            <div class="stat-label">Tutor Tersedia</div>
        </div>
        <div class="stat-item">
            @php $avgRating = $tutors->avg(fn($t) => $t['profile']->rating ?? 0); @endphp
            <div class="stat-num" style="color:{{ $materi->color_from ?? '#7c3aed' }}">{{ $avgRating ? number_format($avgRating, 1) : '—' }}</div>
            <div class="stat-label">Rata-rata Rating</div>
        </div>
        <div class="stat-item">
            @php $totalSesi = $tutors->sum(fn($t) => $t['booking_count']); @endphp
            <div class="stat-num" style="color:{{ $materi->color_from ?? '#7c3aed' }}">{{ $totalSesi }}</div>
            <div class="stat-label">Total Sesi Terlaksana</div>
        </div>
    </div>
</div>

{{-- ── MAIN CONTENT ─────────────────────────────── --}}
<div class="main-wrap">

    {{-- ── LEFT COLUMN ── --}}
    <div>

        {{-- Description --}}
        <div class="card reveal">
            <div class="card-title">
                <div class="card-title-icon" style="background:linear-gradient(135deg,{{ $materi->color_from ?? '#7c3aed' }},{{ $materi->color_to ?? '#a855f7' }})">📖</div>
                Tentang {{ $materi->name }}
            </div>
            <div class="desc-text">{!! nl2br(e($materi->description)) !!}</div>
        </div>

        {{-- Topics --}}
        @if(!empty($materi->topics) && count($materi->topics) > 0)
        <div class="card reveal" style="transition-delay:.1s">
            <div class="card-title">
                <div class="card-title-icon" style="background:linear-gradient(135deg,{{ $materi->color_from ?? '#7c3aed' }},{{ $materi->color_to ?? '#a855f7' }})">🗺️</div>
                Topik yang Dipelajari
            </div>
            <div class="topics-grid">
                @foreach($materi->topics as $i => $topic)
                <div class="topic-chip reveal" style="transition-delay:{{ $i * 0.05 }}s">
                    <div class="topic-check">
                        <svg width="10" height="10" viewBox="0 0 12 12" fill="none"><path d="M2 6l3 3 5-5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    {{ $topic }}
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Fun Facts Accordion --}}
        @if(!empty($materi->fun_facts) && count($materi->fun_facts) > 0)
        <div class="card reveal" style="transition-delay:.15s">
            <div class="card-title">
                <div class="card-title-icon" style="background:linear-gradient(135deg,#f59e0b,#fbbf24)">💡</div>
                Fakta Menarik tentang {{ $materi->name }}
            </div>
            @foreach($materi->fun_facts as $i => $fact)
            <div class="fact-card" onclick="toggleFact(this)">
                <div class="fact-header">
                    <div class="fact-num">{{ $i + 1 }}</div>
                    <div class="fact-preview">{{ Str::limit($fact, 72) }}</div>
                    <div class="fact-chevron">▼</div>
                </div>
                <div class="fact-body">{{ $fact }}</div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Tutors --}}
        <div class="reveal" style="transition-delay:.2s">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
                <h2 style="font-size:21px; font-weight:800; letter-spacing:-.03em;">
                    Tutor Terpopuler
                </h2>
                <span style="font-size:13px; font-weight:600; padding:5px 12px; border-radius:20px; background:#f5f3ff; color:{{ $materi->color_from ?? '#7c3aed' }}">
                    {{ $tutors->count() }} tutor
                </span>
            </div>

            @if($tutors->isEmpty())
            <div class="empty-state">
                <div style="font-size:48px; margin-bottom:14px;">🔍</div>
                <p style="font-size:16px; font-weight:700; color:#374151;">Belum ada tutor untuk materi ini</p>
                <p style="font-size:13px; color:#9ca3af; margin-top:6px;">Daftarkan dirimu sebagai tutor dan jadilah yang pertama!</p>
                <a href="{{ route('pengajar') }}" style="display:inline-block; margin-top:20px; padding:10px 24px; background:{{ $materi->color_from ?? '#7c3aed' }}; color:#fff; border-radius:10px; font-weight:700; font-size:14px;">Jadi Tutor</a>
            </div>
            @else
            <div class="tutors-grid">
                @foreach($tutors as $item)
                @php $profile = $item['profile']; $bookings = $item['booking_count']; @endphp
                <div class="tutor-card reveal" style="transition-delay:{{ $loop->index * 0.07 }}s">
                    <div style="display:flex; gap:14px; align-items:flex-start; margin-bottom:14px;">
                        @if($profile->avatar)
                            <img src="{{ asset('storage/' . $profile->avatar) }}" alt="{{ $profile->user->name }}" class="tutor-avatar">
                        @else
                            <div class="tutor-avatar-placeholder">{{ strtoupper(substr($profile->user->name ?? 'T', 0, 1)) }}</div>
                        @endif
                        <div style="flex:1; min-width:0;">
                            <div class="tutor-name">{{ $profile->display_name ?? $profile->user->name }}</div>
                            <div class="tutor-title" style="color:{{ $materi->color_from ?? '#7c3aed' }}">{{ $profile->title ?? 'Tutor' }}</div>
                        </div>
                    </div>

                    <div style="display:flex; gap:14px; align-items:center; margin-bottom:14px; flex-wrap:wrap;">
                        <div class="tutor-stat">
                            <span style="color:#f59e0b; font-size:14px;">★</span>
                            <span style="font-weight:700; color:#111;">{{ number_format($profile->rating ?? 0, 1) }}</span>
                        </div>
                        <div class="tutor-stat">
                            <span>📚</span>
                            <span>{{ $bookings }} sesi</span>
                        </div>
                        @if($profile->price_per_session)
                        <div style="margin-left:auto; font-size:13px; font-weight:800; color:{{ $materi->color_from ?? '#7c3aed' }}">
                            Rp {{ number_format($profile->price_per_session, 0, ',', '.') }}/sesi
                        </div>
                        @endif
                    </div>

                    @if(!empty($profile->skills))
                    <div style="display:flex; flex-wrap:wrap; gap:5px; margin-bottom:14px;">
                        @foreach(array_slice($profile->skills, 0, 3) as $skill)
                        <span class="skill-tag">{{ $skill['name'] ?? $skill }}</span>
                        @endforeach
                    </div>
                    @endif

                    <a href="#" class="tutor-cta">Lihat Profil →</a>
                </div>
                @endforeach
            </div>
            @endif
        </div>

    </div>

    {{-- ── SIDEBAR ── --}}
    <div style="position:sticky; top:76px;">

        {{-- Cari materi lain --}}
        <div class="sidebar-card">
            <div class="sidebar-title">Cari Materi</div>
            <div class="sidebar-search" style="position:relative;">
                <input type="text" id="sidebar-search-input" placeholder="Matematika, Python..."
                       autocomplete="off" onkeydown="if(event.key==='Enter'){sidebarSearch(this.value)}">
            </div>
            <div id="sidebar-dropdown" style="display:none; margin-top:8px; border:1px solid #e9d5ff; border-radius:10px; overflow:hidden;"></div>
        </div>

        {{-- Related materis --}}
        <div class="sidebar-card">
            <div class="sidebar-title">Materi Lainnya</div>
            @foreach($popularMateris as $m)
            @if($m->slug !== $materi->slug)
            <a href="{{ route('materi.show', $m->slug) }}" class="related-item" style="display:flex; align-items:center; gap:10px; padding:9px 10px; border-radius:10px;">
                <span class="related-emoji">{{ $m->emoji }}</span>
                <div>
                    <div class="related-name">{{ $m->name }}</div>
                    @if($m->category)<div class="related-cat">{{ $m->category }}</div>@endif
                </div>
            </a>
            @endif
            @endforeach
        </div>

        {{-- CTA Card --}}
        <div style="background:linear-gradient(135deg, {{ $materi->color_from ?? '#7c3aed' }}, {{ $materi->color_to ?? '#a855f7' }}); border-radius:20px; padding:24px; color:#fff; text-align:center; position:relative; overflow:hidden;">
            <div style="position:absolute; top:-20px; right:-20px; width:100px; height:100px; border-radius:50%; background:rgba(255,255,255,.1);"></div>
            <div style="font-size:32px; margin-bottom:10px;">🎯</div>
            <p style="font-weight:800; font-size:15px; margin-bottom:6px;">Mulai Belajar {{ $materi->name }}</p>
            <p style="font-size:12px; opacity:.85; margin-bottom:16px;">Temukan tutor terbaik dan capai targetmu</p>
            @auth
            <a href="{{ route('dashboard') }}" style="display:block; background:#fff; color:{{ $materi->color_from ?? '#7c3aed' }}; padding:10px; border-radius:10px; font-weight:800; font-size:13px;">Cari Tutor →</a>
            @else
            <a href="{{ route('register') }}" style="display:block; background:#fff; color:{{ $materi->color_from ?? '#7c3aed' }}; padding:10px; border-radius:10px; font-weight:800; font-size:13px;">Daftar Gratis →</a>
            @endauth
        </div>

    </div>
</div>

{{-- ── FOOTER ──────────────────────────────────── --}}
<footer style="background:#111; color:#9ca3af; text-align:center; padding:28px 24px; font-size:13px;">
    © {{ date('Y') }} <strong style="color:#fff;">Mentorify</strong>. Semua hak dilindungi.
</footer>

<script>
// Accordion
function toggleFact(card) {
    const isOpen = card.classList.contains('open');
    document.querySelectorAll('.fact-card.open').forEach(c => c.classList.remove('open'));
    if (!isOpen) card.classList.add('open');
}

// Intersection Observer for reveal animations
const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => observer.observe(el));

// Sidebar search with keyboard navigation
(function () {
    const inp = document.getElementById('sidebar-search-input');
    const dd  = document.getElementById('sidebar-dropdown');
    let debounce, activeIdx = -1;

    function navigate(slug) { window.location.href = '/materi/' + slug; }
    function getItems() { return dd.querySelectorAll('.sd-item'); }

    function setActive(idx) {
        const items = getItems();
        items.forEach(el => el.style.background = 'transparent');
        if (idx < 0 || idx >= items.length) { activeIdx = -1; return; }
        activeIdx = idx;
        items[idx].style.background = '#faf5ff';
        items[idx].scrollIntoView({ block: 'nearest' });
    }

    function renderItems(items) {
        activeIdx = -1;
        if (!items.length) { dd.style.display = 'none'; return; }
        dd.innerHTML = items.map(i => `
            <div class="sd-item" data-slug="${i.slug}"
                 style="display:flex;align-items:center;gap:10px;padding:10px 14px;font-size:13px;cursor:pointer;transition:background .12s;">
                <span>${i.emoji}</span><span style="font-weight:600;">${i.name}</span>
            </div>`).join('');
        dd.style.display = 'block';
        getItems().forEach(el => {
            el.addEventListener('click', () => navigate(el.dataset.slug));
            el.addEventListener('mouseenter', () => { activeIdx = Array.from(getItems()).indexOf(el); setActive(activeIdx); });
        });
    }

    inp.addEventListener('input', function () {
        clearTimeout(debounce);
        activeIdx = -1;
        const q = this.value.trim();
        if (!q) { dd.style.display = 'none'; return; }
        debounce = setTimeout(() => {
            fetch('/materi/search?q=' + encodeURIComponent(q))
                .then(r => r.json()).then(renderItems);
        }, 250);
    });

    inp.addEventListener('keydown', function (e) {
        const items = getItems();
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            setActive(activeIdx < items.length - 1 ? activeIdx + 1 : 0);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            setActive(activeIdx > 0 ? activeIdx - 1 : items.length - 1);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (activeIdx >= 0 && items[activeIdx]) navigate(items[activeIdx].dataset.slug);
            else if (items.length) navigate(items[0].dataset.slug);
        } else if (e.key === 'Escape') {
            dd.style.display = 'none'; activeIdx = -1;
        }
    });

    document.addEventListener('click', e => {
        if (!e.target.closest('.sidebar-card')) { dd.style.display = 'none'; activeIdx = -1; }
    });
})();
</script>
</body>
</html>
