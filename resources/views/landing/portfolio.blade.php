<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio & Website | Mentorify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Geist', system-ui, sans-serif;
            background: #f5f5f5;
            color: #1a1a1a;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            overflow: hidden; /* halaman tidak bisa di-scroll, seperti gambar */
        }

        /* ══════════════════════════════════════════════════════════
           BACKGROUND LAYER — bayangan halaman onboarding sebelumnya
           disimulasikan dengan elemen ghost yang di-blur
        ══════════════════════════════════════════════════════════ */
        .bg-ghost {
            position: fixed;
            inset: 0;
            z-index: 0;
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            filter: blur(6px);
            transform: scale(1.04); /* sedikit zoom agar blur di tepi tidak keliatan putus */
            pointer-events: none;
            user-select: none;
            opacity: 0.7;
        }

        /* Ghost: simulasi heading halaman sebelumnya */
        .ghost-heading {
            width: 280px; height: 22px;
            background: #d0d0d0;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .ghost-sub {
            width: 200px; height: 14px;
            background: #e0e0e0;
            border-radius: 4px;
            margin-bottom: 36px;
        }

        /* Ghost: simulasi kartu profil dari halaman sebelumnya */
        .ghost-card {
            width: min(680px, 90vw);
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }

        .ghost-profile-row {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
        }

        /* Ghost avatar — akan terlihat sebagai lingkaran blur */
        .ghost-avatar {
            width: 80px; height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #c0c0c0, #a0a0a0);
            flex-shrink: 0;
            overflow: hidden;
        }

        .ghost-avatar img {
            width: 100%; height: 100%;
            object-fit: cover;
        }

        .ghost-info { flex: 1; }

        .ghost-line {
            height: 12px;
            border-radius: 4px;
            background: #d8d8d8;
            margin-bottom: 8px;
        }

        .ghost-section {
            border-top: 1px solid #f0f0f0;
            padding: 20px 0;
            margin-top: 8px;
        }

        .ghost-section-title {
            width: 120px; height: 14px;
            background: #d0d0d0;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .ghost-text-line {
            height: 9px;
            border-radius: 3px;
            background: #e8e8e8;
            margin-bottom: 7px;
        }

        /* ══════════════════════════════════════════════════════════
           OVERLAY — redup di atas background ghost
        ══════════════════════════════════════════════════════════ */
        .bg-overlay {
            position: fixed;
            inset: 0;
            z-index: 1;
            background: rgba(255,255,255,0.35);
            pointer-events: none;
        }

        /* ══════════════════════════════════════════════════════════
           NAV
        ══════════════════════════════════════════════════════════ */
        .onb-nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            background: #fff;
            border-bottom: 1px solid #e8e8e8;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .onb-logo {
            font-weight: 700;
            font-size: 16px;
            color: #1a1a1a;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .onb-logo-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #1dbf73;
            display: inline-block;
            margin-left: 2px;
        }

        .onb-exit {
            font-size: 14px;
            font-weight: 500;
            color: #1a1a1a;
            text-decoration: none;
            transition: opacity 0.18s;
        }

        .onb-exit:hover { opacity: 0.55; }

        /* ══════════════════════════════════════════════════════════
           MAIN CONTENT — di atas blur layer
        ══════════════════════════════════════════════════════════ */
        .onb-wrap {
            position: fixed;
            inset: 60px 0 72px; /* top: tinggi nav, bottom: tinggi footer bar */
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0 24px;
        }

        /* ── HEADING ── */
        .onb-heading {
            font-size: clamp(20px, 3.5vw, 28px);
            font-weight: 700;
            letter-spacing: -0.03em;
            color: #1a1a1a;
            text-align: center;
            line-height: 1.2;
            margin-bottom: 6px;
        }

        .onb-sub {
            font-size: 14px;
            color: #9ca3af;
            text-align: center;
            margin-bottom: 32px;
        }

        /* ── CARD ── */
        .portfolio-card {
            width: 100%;
            max-width: 580px;
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 18px;
            padding: 28px 28px 24px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07), 0 1px 4px rgba(0,0,0,0.04);
        }

        /* ── LABEL ── */
        .card-label {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 14px;
            display: flex;
            align-items: baseline;
            gap: 6px;
        }

        .label-optional {
            font-size: 13px;
            font-weight: 400;
            color: #9ca3af;
        }

        /* ── INPUT ── */
        .link-input {
            width: 100%;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            padding: 13px 16px;
            font-size: 14px;
            font-family: inherit;
            color: #1a1a1a;
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
            background: #fff;
            margin-bottom: 24px;
        }

        .link-input:focus {
            border-color: #1a1a1a;
            box-shadow: 0 0 0 3px rgba(0,0,0,0.06);
        }

        .link-input::placeholder { color: #c0c0c0; }

        /* ── ADDED LINKS LIST ── */
        .links-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 16px;
        }

        .link-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            background: #f9f9f9;
            border: 1px solid #eeeeee;
            border-radius: 10px;
            animation: itemIn 0.22s cubic-bezier(0.22,1,0.36,1);
        }

        @keyframes itemIn {
            from { opacity: 0; transform: translateY(-6px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .link-item-icon { color: #9ca3af; flex-shrink: 0; }

        .link-item-url {
            flex: 1;
            font-size: 13px;
            color: #374151;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .link-item-remove {
            background: none;
            border: none;
            cursor: pointer;
            color: #d0d0d0;
            padding: 2px;
            display: flex;
            align-items: center;
            transition: color 0.15s;
            flex-shrink: 0;
            line-height: 1;
        }

        .link-item-remove:hover { color: #ef4444; }

        /* ── ADD BUTTON — sesuai gambar: outlined, bordered ── */
        .btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            border: 1.5px solid #1a1a1a;
            border-radius: 10px;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 600;
            color: #1a1a1a;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.15s, transform 0.12s, box-shadow 0.15s;
            letter-spacing: -0.01em;
        }

        .btn-add:hover {
            background: #f5f5f5;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transform: translateY(-1px);
        }

        .btn-add:active {
            transform: translateY(0);
            box-shadow: none;
        }

        /* ── ERROR STATE ── */
        .link-input.error {
            border-color: #fca5a5;
            animation: shake 0.35s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25%       { transform: translateX(-5px); }
            75%       { transform: translateX(5px); }
        }

        /* ══════════════════════════════════════════════════════════
           BOTTOM BAR
        ══════════════════════════════════════════════════════════ */
        .onb-bottom {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            z-index: 100;
        }

        .progress-bar-wrap {
            height: 5px;
            background: #f0f0f0;
        }

        .progress-bar-fill {
            height: 100%;
            background: #1a1a1a;
            width: 90%;
            transition: width 0.4s ease;
        }

        .onb-footer {
            background: #fff;
            border-top: 1px solid #e8e8e8;
            height: 68px;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: none;
            border: none;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            cursor: pointer;
            font-family: inherit;
            text-decoration: none;
            transition: color 0.15s;
            letter-spacing: -0.01em;
        }

        .btn-back:hover { color: #1a1a1a; }

        .btn-continue {
            background: #1a1a1a;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 11px 28px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.18s, transform 0.12s;
            letter-spacing: -0.01em;
        }

        .btn-continue:hover {
            background: #2d2d2d;
            transform: translateY(-1px);
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 640px) {
            body { overflow: auto; }
            .onb-wrap { position: relative; inset: auto; padding: 100px 16px 100px; min-height: 100vh; }
            .onb-footer { padding: 0 16px; }
            .portfolio-card { padding: 22px 18px; }
        }
    </style>
</head>
<body>

<!-- ══ BACKGROUND GHOST LAYER (blur simulasi halaman sebelumnya) ══ -->
<div class="bg-ghost" aria-hidden="true">
    <div class="ghost-heading"></div>
    <div class="ghost-sub"></div>

    <div class="ghost-card">
        <!-- Baris avatar + info -->
        <div class="ghost-profile-row">
            <div class="ghost-avatar">
                @if($profile && $profile->avatar)
                    <img src="{{ asset('storage/' . $profile->avatar) }}" alt="">
                @endif
            </div>
            <div class="ghost-info">
                <div class="ghost-line" style="width:55%;"></div>
                <div class="ghost-line" style="width:35%; height:9px; background:#e4e4e4;"></div>
                <div class="ghost-line" style="width:45%; height:9px; background:#e4e4e4; margin-bottom:0;"></div>
            </div>
        </div>

        <!-- Ghost section tentang -->
        <div class="ghost-section">
            <div class="ghost-section-title"></div>
            <div class="ghost-text-line" style="width:100%;"></div>
            <div class="ghost-text-line" style="width:88%;"></div>
            <div class="ghost-text-line" style="width:72%;"></div>
        </div>

        <!-- Ghost section keahlian -->
        <div class="ghost-section" style="border:none; padding-bottom:0;">
            <div class="ghost-section-title" style="width:90px;"></div>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <div style="height:28px; width:80px; border-radius:999px; background:#e8e8e8;"></div>
                <div style="height:28px; width:64px; border-radius:999px; background:#e8e8e8;"></div>
                <div style="height:28px; width:96px; border-radius:999px; background:#e8e8e8;"></div>
            </div>
        </div>
    </div>
</div>

<!-- ══ OVERLAY redup ══ -->
<div class="bg-overlay" aria-hidden="true"></div>

<!-- ══ NAV ══ -->
<nav class="onb-nav">
    <a href="{{ route('landing') }}" class="onb-logo">
        Mentorify<span class="onb-logo-dot"></span>
    </a>
    <a href="{{ route('landing') }}" class="onb-exit">Keluar</a>
</nav>

<!-- ══ MAIN CONTENT ══ -->
<div class="onb-wrap">

    <h1 class="onb-heading">Apakah kamu punya portfolio atau website?</h1>
    <p class="onb-sub">Ini tidak akan dibagikan secara publik.</p>

    <form method="POST" action="{{ route('tutor.onboarding.portfolio.store') }}" id="portfolio-form">
        @csrf
        <!-- Hidden inputs diisi JS -->
        <div id="hidden-links-container"></div>

        <div class="portfolio-card">

            <p class="card-label">
                Tambah link
                <span class="label-optional">(Opsional)</span>
            </p>

            <!-- Input URL -->
            <input
                type="text"
                id="link-input"
                class="link-input"
                placeholder="mypersonalwebsite.com"
                autocomplete="off"
                onkeydown="if(event.key==='Enter'){event.preventDefault();addLink();}"
            >

            <!-- Daftar link yang sudah ditambahkan -->
            <div class="links-list" id="links-list"></div>

            <!-- Tombol Tambah -->
            <button type="button" class="btn-add" onclick="addLink()">
                Tambah
            </button>

        </div>
    </form>
</div>

<!-- ══ BOTTOM BAR ══ -->
<div class="onb-bottom">
    <div class="progress-bar-wrap">
        <div class="progress-bar-fill"></div>
    </div>
    <div class="onb-footer">
        <a href="{{ route('tutor.onboarding.manual') }}" class="btn-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            Kembali
        </a>
        <button type="submit" form="portfolio-form" class="btn-continue">Lanjutkan</button>
    </div>
</div>

<script>
let links = [];

function addLink() {
    const input = document.getElementById('link-input');
    let val = input.value.trim();
    if (!val) return;

    // Auto prefix
    if (!/^https?:\/\//i.test(val)) val = 'https://' + val;

    // Cek duplikat
    if (links.includes(val)) {
        input.classList.add('error');
        setTimeout(() => input.classList.remove('error'), 700);
        input.value = '';
        return;
    }

    // Validasi URL
    try { new URL(val); } catch {
        input.classList.add('error');
        setTimeout(() => input.classList.remove('error'), 700);
        return;
    }

    links.push(val);
    input.value = '';
    input.focus();
    renderLinks();
}

function removeLink(idx) {
    links.splice(idx, 1);
    renderLinks();
}

function renderLinks() {
    const list      = document.getElementById('links-list');
    const container = document.getElementById('hidden-links-container');

    list.innerHTML = links.map((url, i) => `
        <div class="link-item">
            <span class="link-item-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                </svg>
            </span>
            <span class="link-item-url" title="${url}">${url}</span>
            <button type="button" class="link-item-remove" onclick="removeLink(${i})" title="Hapus">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
    `).join('');

    // Sync hidden inputs → kolom tutor_profiles.portfolio_links
    container.innerHTML = links.map(url =>
        `<input type="hidden" name="portfolio_links[]" value="${url}">`
    ).join('');
}
</script>

</body>
</html>