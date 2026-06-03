<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mentorify | Temukan Pengajar Terbaikmu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (function(){
            var t = localStorage.getItem('mentorify-theme');
            if(t==='dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)){
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800;900&display=swap');

        :root {
            --bg: #ffffff;
            --surface: #f9f9f9;
            --surface2: #f2f2f2;
            --border: rgba(0,0,0,0.08);
            --border-strong: rgba(0,0,0,0.14);
            --text: #0a0a0a;
            --text-muted: #555;
            --text-dim: #999;
            --accent: #0a0a0a;
            --accent-warm: #e05a1e;
            --green: #B088DE;
            --radius: 12px;
            --nav-bg: rgba(255,255,255,0.85);
            --nav-bg-scrolled: rgba(255,255,255,0.95);
            --nav-border: rgba(0,0,0,0.09);
            --nav-border-scrolled: rgba(0,0,0,0.13);
            --nav-logo-color: #0a0a0a;
            --nav-link: rgba(0,0,0,0.52);
            --nav-link-hover: #0a0a0a;
            --nav-link-hover-bg: rgba(0,0,0,0.05);
            --lang-btn-bg: rgba(0,0,0,0.04);
            --lang-btn-border: rgba(0,0,0,0.1);
            --lang-btn-color: rgba(0,0,0,0.55);
            --lang-dropdown-bg: #ffffff;
            --lang-dropdown-border: rgba(0,0,0,0.08);
            --lang-option-color: #0a0a0a;
            --lang-option-hover: rgba(0,0,0,0.04);
            --dd-bg: #ffffff;
            --dd-border: rgba(0,0,0,0.06);
            --dd-name: #1a1a1a;
            --dd-email: #9ca3af;
            --dd-avatar-inner: #e8e8e8;
            --dd-item-color: #1a1a1a;
            --dd-item-hover: #f3f4f6;
            --dd-divider: #f0f0f0;
        }

        html.dark {
            --bg: #09090b;
            --surface: #18181b;
            --surface2: #27272a;
            --border: rgba(255,255,255,0.08);
            --border-strong: rgba(255,255,255,0.13);
            --text: #f4f4f5;
            --text-muted: rgba(255,255,255,0.55);
            --text-dim: rgba(255,255,255,0.35);
            --nav-bg: rgba(9,9,11,0.78);
            --nav-bg-scrolled: rgba(9,9,11,0.92);
            --nav-border: rgba(255,255,255,0.09);
            --nav-border-scrolled: rgba(176,136,222,0.12);
            --nav-logo-color: #ffffff;
            --nav-link: rgba(255,255,255,0.52);
            --nav-link-hover: rgba(255,255,255,0.9);
            --nav-link-hover-bg: rgba(255,255,255,0.07);
            --lang-btn-bg: rgba(255,255,255,0.06);
            --lang-btn-border: rgba(255,255,255,0.12);
            --lang-btn-color: rgba(255,255,255,0.6);
            --lang-dropdown-bg: #18181b;
            --lang-dropdown-border: rgba(255,255,255,0.1);
            --lang-option-color: rgba(255,255,255,0.72);
            --lang-option-hover: rgba(255,255,255,0.08);
            --dd-bg: #18181b;
            --dd-border: rgba(255,255,255,0.1);
            --dd-name: #f4f4f5;
            --dd-email: rgba(255,255,255,0.38);
            --dd-avatar-inner: #27272a;
            --dd-item-color: rgba(255,255,255,0.78);
            --dd-item-hover: rgba(255,255,255,0.07);
            --dd-divider: rgba(255,255,255,0.07);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Geist', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* â”€â”€ PAGE LOADER â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        #page-loader {
            position: fixed;
            inset: 0;
            background: #fff;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        #page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            animation: loaderPulse 1s ease infinite;
        }

        .loader-logo span {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text);
        }

        @keyframes loaderPulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.5; transform: scale(0.97); }
        }

        /* â”€â”€ LAYOUT â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* â”€â”€ NAV â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        nav {
            position: fixed;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 100;
            width: calc(100% - 48px);
            max-width: 1080px;
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            background: var(--nav-bg);
            border: 1px solid var(--nav-border);
            border-radius: 16px;
            box-shadow: 0 4px 28px rgba(0,0,0,0.25), inset 0 1px 0 rgba(255,255,255,0.06);
            transition: background 0.3s, box-shadow 0.3s, border-color 0.3s;
        }

        nav.scrolled {
            background: var(--nav-bg-scrolled);
            border-color: var(--nav-border-scrolled);
            box-shadow: 0 8px 40px rgba(0,0,0,0.3), inset 0 1px 0 rgba(255,255,255,0.07);
        }

        .nav-inner {
            max-width: 100%;
            margin: 0;
            padding: 0 20px;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 15px;
            color: var(--nav-logo-color);
            text-decoration: none;
            letter-spacing: -0.01em;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .nav-links a {
            font-size: 13.5px;
            color: var(--nav-link);
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 9px;
            transition: color 0.18s, background 0.18s;
        }

        .nav-links a:hover {
            color: var(--nav-link-hover);
            background: var(--nav-link-hover-bg);
        }

        .nav-cta {
            background: linear-gradient(135deg, #B088DE, #9166cc) !important;
            color: #fff !important;
            padding: 7px 18px !important;
            border-radius: 9px;
            font-size: 13px !important;
            font-weight: 600;
            transition: box-shadow 0.2s, transform 0.15s !important;
            border: none;
        }

        .nav-cta:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 18px rgba(176,136,222,0.45) !important;
        }

        .nav-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1.5px solid rgba(176,136,222,0.35);
            flex-shrink: 0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(176,136,222,0.14);
            font-size: 13px;
            font-weight: 700;
            color: #e9d5ff;
            transition: transform 0.2s, border-color 0.2s;
        }

        .nav-avatar:hover {
            transform: scale(1.08);
            border-color: rgba(176,136,222,0.65);
        }

        .theme-btn { width:34px; height:34px; border-radius:9px; background:var(--lang-btn-bg); border:1px solid var(--lang-btn-border); cursor:pointer; display:flex; align-items:center; justify-content:center; color:var(--lang-btn-color); transition:background 0.2s, color 0.2s; padding:0; flex-shrink:0; }
        .theme-btn:hover { background:var(--nav-link-hover-bg); color:var(--nav-link-hover); }
        .icon-sun { display:none; }
        .icon-moon { display:block; }
        html.dark .icon-sun { display:block; }
        html.dark .icon-moon { display:none; }

        /* ── Dark mode overrides ── */
        html.dark body { background: var(--bg); color: var(--text); }
        html.dark #page-loader { background: #09090b; }
        html.dark .loader-logo span { color: #f4f4f5; }
        html.dark .hero-wrapper { background: #09090b; }
        html.dark .hero-section { background: #09090b !important; }
        html.dark .hero-heading { color: #ffffff !important; }
        html.dark .hero-sub { color: rgba(255,255,255,0.5) !important; }
        html.dark .hero-tag { background: rgba(176,136,222,0.1) !important; border-color: rgba(176,136,222,0.25) !important; color: #c4a0f0 !important; }

        /* Wave SVG: fill ikut tema */
        .hero-wave path { fill: var(--bg); }

        /* Teks kurang kontras di dark */
        html.dark .section-label { color: rgba(255,255,255,0.38); }
        html.dark .trusted-label { color: rgba(255,255,255,0.38); }
        html.dark .trusted-logo { color: rgba(255,255,255,0.45); }
        html.dark .hero-badge { background: rgba(176,136,222,0.12); border-color: rgba(176,136,222,0.25); color: #c4a0f0; }
        html.dark .hero-badge .dot { background: #B088DE; box-shadow: 0 0 8px rgba(176,136,222,0.5); }
        html.dark .hero-popular-label { color: rgba(255,255,255,0.38); }
        html.dark .hero-popular-tag { background: var(--surface2); color: rgba(255,255,255,0.7); border-color: var(--border); }
        html.dark .hero-stat-label { color: rgba(255,255,255,0.4); }
        html.dark .hero-note { color: rgba(255,255,255,0.35); }
        #search-dropdown { background: #ffffff; }
        html.dark #search-dropdown { background: var(--surface) !important; box-shadow: 0 20px 60px rgba(0,0,0,.6), 0 0 0 1px rgba(176,136,222,.2) !important; }
        .search-item-name { font-size:14px; font-weight:600; color: var(--text); }
        .search-item-cat { font-size:11px; color: rgba(0,0,0,0.45); }
        html.dark .search-item-cat { color: rgba(255,255,255,0.4); }
        html.dark .search-no-result { color: rgba(255,255,255,0.4); }

        /* Carousel */
        html.dark .carousel-btn { background: var(--surface); border-color: var(--border-strong); color: var(--text); }
        html.dark .carousel-btn:hover { background: rgba(176,136,222,0.18); border-color: rgba(176,136,222,0.35); color: #e9d5ff; }

        /* How section */
        html.dark .how-step { background: var(--surface); border-color: var(--border); }
        html.dark .how-step:hover { box-shadow: 0 24px 60px rgba(176,136,222,0.12); border-color: rgba(176,136,222,0.3); }
        html.dark .how-step-icon { background: linear-gradient(135deg, rgba(176,136,222,0.2), rgba(176,136,222,0.08)); border-color: rgba(176,136,222,0.2); }
        html.dark .how-step-link { color: #c084fc; }

        /* Why section */
        html.dark .why-card { background: var(--surface); border-color: var(--border); }
        html.dark .why-card:hover { box-shadow: 0 16px 48px rgba(0,0,0,0.35); }
        html.dark .why-card:nth-child(1) { --why-icon-bg: rgba(176,136,222,0.15); }
        html.dark .why-card:nth-child(2) { --why-icon-bg: rgba(96,165,250,0.15); }
        html.dark .why-card:nth-child(3) { --why-icon-bg: rgba(52,211,153,0.15); }
        html.dark .why-card:nth-child(4) { --why-icon-bg: rgba(245,158,11,0.15); }
        html.dark .why-header-desc { color: var(--text-muted); }

        /* Tutor CTA */
        html.dark .tutor-cta-note { color: rgba(255,255,255,0.28); }

        /* FAQ & Pricing (jika ada) */
        html.dark .faq-item { background: var(--surface); border-color: var(--border); }
        html.dark .pricing-card { background: var(--surface); border-color: var(--border); }

        /* ── Light mode: dropdown eksplisit ── */
        html:not(.dark) .nav-avatar { color: #7c3aed; background: rgba(176,136,222,0.12); border-color: rgba(176,136,222,0.3); }
        html:not(.dark) .profile-dropdown { background: #ffffff !important; border-color: rgba(0,0,0,0.08) !important; box-shadow: 0 0 0 1px rgba(0,0,0,0.06), 0 12px 40px rgba(0,0,0,0.12); }
        html:not(.dark) .dd-user-name { color: #1a1a1a !important; }
        html:not(.dark) .dd-user-email { color: #9ca3af !important; }
        html:not(.dark) .dd-avatar-inner { background: #e8e8e8 !important; color: #555 !important; }
        html:not(.dark) .dd-item { color: #1a1a1a !important; }
        html:not(.dark) .dd-item:hover { background: #f3f4f6 !important; }
        html:not(.dark) .dd-item-icon { color: #374151 !important; }
        html:not(.dark) .dd-item.danger { color: #dc2626 !important; }
        html:not(.dark) .dd-item.danger:hover { background: #fef2f2 !important; }
        html:not(.dark) .dd-item.danger .dd-item-icon { color: #dc2626 !important; }
        html:not(.dark) .dd-divider { background: #f0f0f0 !important; }
        html:not(.dark) .dd-item-badge.gray { background: #f3f4f6 !important; color: #6b7280 !important; border-color: #e5e7eb !important; }
        html:not(.dark) .dd-item-badge.green { background: rgba(176,136,222,0.15) !important; color: #9B6FCC !important; }
        html:not(.dark) .nav-lang-dropdown { background: #ffffff !important; border-color: rgba(0,0,0,0.08) !important; box-shadow: 0 8px 28px rgba(0,0,0,0.12); }
        html:not(.dark) .nav-lang-option { color: #0a0a0a !important; }
        html:not(.dark) .nav-lang-option:hover { background: rgba(0,0,0,0.04) !important; }

        /* â”€â”€ HERO â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .hero-wrapper {
            position: relative;
            overflow: hidden;
        }

        /* Enhanced ambient bubbles */
        .hero-orbs {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(70px);
        }

        .orb-1 {
            width: 480px; height: 480px;
            background: radial-gradient(circle at center, rgba(139, 92, 246, 0.55), rgba(109, 40, 217, 0.2) 50%, transparent 75%);
            top: -80px; left: -120px;
            animation: orbFloat1 14s ease-in-out infinite;
        }

        .orb-2 {
            width: 420px; height: 420px;
            background: radial-gradient(circle at center, rgba(56, 189, 248, 0.50), rgba(14, 165, 233, 0.18) 50%, transparent 75%);
            top: 20px; right: -80px;
            animation: orbFloat2 16s ease-in-out infinite;
        }

        .orb-3 {
            width: 320px; height: 320px;
            background: radial-gradient(circle at center, rgba(167, 139, 250, 0.40), transparent 70%);
            bottom: 0px; left: 25%;
            animation: orbFloat3 11s ease-in-out infinite;
        }

        .orb-4 {
            width: 200px; height: 200px;
            background: radial-gradient(circle at center, rgba(96, 165, 250, 0.35), transparent 70%);
            top: 60%; right: 15%;
            animation: orbFloat1 9s ease-in-out infinite reverse;
        }

        @keyframes orbFloat1 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%       { transform: translate(30px, 20px) scale(1.04); }
            66%       { transform: translate(-15px, 35px) scale(0.97); }
        }
        @keyframes orbFloat2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%       { transform: translate(-25px, 15px) scale(1.06); }
            66%       { transform: translate(20px, -20px) scale(0.96); }
        }
        @keyframes orbFloat3 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50%       { transform: translate(15px, -25px) scale(1.08); }
        }

        .hero {
            padding: 120px 24px 60px;
            text-align: center;
            max-width: 1100px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(0,0,0,0.04);
            border: 1px solid var(--border-strong);
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 24px;
            letter-spacing: 0.01em;
            opacity: 0;
            animation: fadeUp 0.7s 0.1s ease forwards;
        }

        .hero-badge .dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 6px var(--green);
        }

        .hero h1 {
            font-size: clamp(44px, 7vw, 72px);
            font-weight: 800;
            letter-spacing: -0.035em;
            line-height: 1.05;
            color: var(--text);
            margin-bottom: 18px;
            opacity: 0;
            animation: fadeUp 0.7s 0.22s ease forwards;
        }

        .hero h1 span.shimmer {
            background: linear-gradient(90deg, #0a0a0a 0%, #555 40%, #0a0a0a 80%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmerText 3s linear 1s infinite;
        }

        @keyframes shimmerText {
            0%   { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        .hero-sub {
            font-size: 18px;
            color: var(--text-muted);
            max-width: 480px;
            margin: 0 auto 28px;
            line-height: 1.6;
            font-weight: 400;
            opacity: 0;
            animation: fadeUp 0.7s 0.34s ease forwards;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 12px;
            opacity: 0;
            animation: fadeUp 0.7s 0.44s ease forwards;
        }

        .hero-note {
            font-size: 12px;
            color: var(--text-dim);
            margin-bottom: 10px;
            opacity: 0;
            animation: fadeUp 0.7s 0.52s ease forwards;
        }

        .hero-meta {
            font-size: 12px;
            color: var(--text-dim);
            margin-bottom: 40px;
            opacity: 0;
            animation: fadeUp 0.7s 0.58s ease forwards;
        }

        .avatar-row {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            opacity: 0;
            animation: fadeUp 0.7s 0.66s ease forwards;
        }

        .avatar-row a {
            display: block;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid var(--bg);
            overflow: hidden;
            margin-left: -8px;
            transition: transform 0.2s;
        }

        .avatar-row a:first-child { margin-left: 0; }
        .avatar-row a:hover { transform: translateY(-4px) scale(1.12); z-index: 2; }

        .avatar-row a img {
            width: 100%; height: 100%;
            object-fit: cover;
            background: var(--surface2);
        }

        .avatar-label {
            font-size: 12px;
            color: var(--text-dim);
            text-align: center;
            margin-bottom: 40px;
            opacity: 0;
            animation: fadeUp 0.7s 0.72s ease forwards;
        }

        /* â”€â”€ BUTTONS â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--text);
            color: #fff;
            padding: 12px 22px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
        }

        .btn-primary:hover {
            opacity: 0.85;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.18);
        }

        .btn-price {
            background: rgba(0,0,0,0.05);
            color: var(--text);
            border: 1px solid var(--border-strong);
            padding: 12px 22px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s, transform 0.15s;
        }

        .btn-price:hover {
            background: rgba(0,0,0,0.09);
            transform: translateY(-2px);
        }

        /* â”€â”€ SECTION BASE â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        section { padding: 64px 0; }

        .section-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-dim);
            margin-bottom: 10px;
        }

        .section-title {
            font-size: clamp(22px, 3.5vw, 32px);
            font-weight: 700;
            letter-spacing: -0.025em;
            line-height: 1.2;
            color: var(--text);
            margin-bottom: 12px;
        }

        .section-desc {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.65;
            max-width: 380px;
        }

        /* â”€â”€ POPULAR SERVICES CAROUSEL â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .services-section {
            padding: 56px 0;
            overflow: hidden;
        }

        .services-header {
            max-width: 1100px;
            margin: 0 auto 28px;
            padding: 0 24px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }

        .services-header h2 {
            font-size: clamp(22px, 3.5vw, 30px);
            font-weight: 700;
            letter-spacing: -0.025em;
            color: var(--text);
        }

        .carousel-arrows {
            display: flex;
            gap: 8px;
            flex-shrink: 0;
        }

        .carousel-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid var(--border-strong);
            background: var(--surface);
            color: var(--text);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.18s, border-color 0.18s, transform 0.15s;
            flex-shrink: 0;
        }

        .carousel-btn:hover {
            background: var(--text);
            border-color: var(--text);
            color: #fff;
            transform: scale(1.06);
        }

        .carousel-btn:disabled {
            opacity: 0.35;
            cursor: not-allowed;
            transform: none;
        }

        .carousel-track-wrapper {
            padding: 0 24px;
            max-width: 1100px;
            margin: 0 auto;
            position: relative;
        }

        .carousel-track {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            scroll-behavior: smooth;
            scrollbar-width: none;
            -ms-overflow-style: none;
            cursor: grab;
            user-select: none;
        }

        .carousel-track::-webkit-scrollbar { display: none; }
        .carousel-track.dragging { cursor: grabbing; scroll-behavior: auto; }

        .service-card {
            flex-shrink: 0;
            width: 180px;
            border-radius: 16px;
            overflow: hidden;
            background: #2d1f47;
            border: 1px solid rgba(255,255,255,0.06);
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .service-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.14);
        }

        .service-card-top {
            padding: 18px 16px 12px;
        }

        .service-card-title {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            line-height: 1.35;
            letter-spacing: -0.01em;
        }

        .service-card-img {
            height: 140px;
            margin: 0 10px 10px;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .service-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Each card with its own accent bg */
        .sc-green  { background: #2d1f47; }
        .sc-peach  { background: #3d2a1e; }
        .sc-olive  { background: #2d3018; }
        .sc-teal   { background: #1a3230; }
        .sc-rose   { background: #3d1e2a; }
        .sc-sky    { background: #1a2a3d; }

        .sc-img-green  { background: #c8f0d8; }
        .sc-img-peach  { background: #fcd9c4; }
        .sc-img-olive  { background: #d9d48a; }
        .sc-img-teal   { background: #b8ddd8; }
        .sc-img-rose   { background: #e8b8c8; }
        .sc-img-sky    { background: #b8cce8; }

        /* â”€â”€ AI DIRECTOR SECTION â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .ai-director-section {
            padding: 0 24px 56px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .ai-director-card {
            background: #0a0a0a;
            border-radius: 20px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 260px;
            position: relative;
        }

        .ai-director-content {
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            z-index: 2;
        }

        .ai-director-content h2 {
            font-size: clamp(22px, 3vw, 32px);
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
            letter-spacing: -0.03em;
            margin-bottom: 14px;
        }

        .ai-director-content p {
            font-size: 13px;
            color: rgba(255,255,255,0.55);
            line-height: 1.65;
            margin-bottom: 24px;
            max-width: 320px;
        }

        .ai-director-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: #0a0a0a;
            padding: 10px 20px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            width: fit-content;
            transition: background 0.18s, transform 0.15s;
        }

        .ai-director-btn:hover {
            background: #f0f0f0;
            transform: translateY(-1px);
        }

        .ai-director-visuals {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        /* Auto-scrolling cards strip */
        .director-cards-track {
            display: flex;
            gap: 10px;
            animation: directorScroll 20s linear infinite;
            width: max-content;
        }

        .director-cards-track:hover {
            animation-play-state: paused;
        }

        @keyframes directorScroll {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .director-card {
            width: 130px;
            height: 190px;
            border-radius: 14px;
            overflow: hidden;
            flex-shrink: 0;
            position: relative;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .director-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            filter: brightness(0.85);
        }

        .director-card-name {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 24px 10px 10px;
            background: linear-gradient(transparent, rgba(0,0,0,0.75));
            font-size: 11px;
            font-weight: 600;
            color: #fff;
            letter-spacing: -0.01em;
        }

        /* Fade edges on the visual side */
        .ai-director-visuals::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 40px;
            background: linear-gradient(to right, #0a0a0a, transparent);
            z-index: 3;
        }

        .ai-director-visuals::after {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 40px;
            background: linear-gradient(to left, #0a0a0a, transparent);
            z-index: 3;
        }

        /* â”€â”€ FEATURE CARDS â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .feature-block {
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            background: var(--surface);
            margin-bottom: 12px;
        }

        .feature-block-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .feature-block-inner.reverse { direction: rtl; }
        .feature-block-inner.reverse > * { direction: ltr; }

        .feature-text {
            padding: 36px 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .feature-img {
            background: var(--surface2);
            border-left: 1px solid var(--border);
            overflow: hidden;
            min-height: 260px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .feature-block-inner.reverse .feature-img {
            border-left: none;
            border-right: 1px solid var(--border);
        }

        .feature-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .feature-wide {
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            background: var(--surface);
            margin-bottom: 12px;
        }

        .feature-wide-text { padding: 36px 36px 0; }

        .feature-wide-img {
            margin-top: 24px;
            background: var(--surface2);
            border-top: 1px solid var(--border);
            min-height: 160px;
            overflow: hidden;
        }

        .feature-wide-img img { width: 100%; display: block; }

        /* â”€â”€ MORE FEATURES â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .more-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: var(--border);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            margin-top: 36px;
        }

        .more-item {
            background: var(--surface);
            padding: 22px 22px;
        }

        .more-item h4 {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
            letter-spacing: -0.01em;
        }

        .more-item p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .more-section-title {
            font-size: clamp(22px, 3.5vw, 30px);
            font-weight: 700;
            letter-spacing: -0.025em;
            text-align: center;
            color: var(--text);
            margin-bottom: 4px;
        }

        .more-section-sub {
            font-size: 14px;
            color: var(--text-muted);
            text-align: center;
        }

        /* â”€â”€ TESTIMONIAL â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .testimonial-section { padding: 56px 0; }

        .testimonial-card {
            border: 1px solid var(--border);
            border-radius: 16px;
            background: var(--surface);
            padding: 44px;
            text-align: center;
        }

        .testimonial-quote {
            font-size: clamp(18px, 2.5vw, 22px);
            font-weight: 500;
            color: var(--text);
            line-height: 1.5;
            margin-bottom: 24px;
            letter-spacing: -0.01em;
        }

        .testimonial-quote::before { content: '"'; }
        .testimonial-quote::after  { content: '"'; }

        .testimonial-author {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .testimonial-author img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .testimonial-author-name { font-size: 14px; font-weight: 600; color: var(--text); }
        .testimonial-author-handle { font-size: 12px; color: var(--text-dim); }

        /* â”€â”€ FAQ â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .faq-section { padding: 56px 0; }

        .faq-title {
            font-size: clamp(22px, 3.5vw, 30px);
            font-weight: 700;
            letter-spacing: -0.025em;
            text-align: center;
            color: var(--text);
            margin-bottom: 32px;
        }

        .faq-list {
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .faq-item {
            border-bottom: 1px solid var(--border);
            background: var(--surface);
        }

        .faq-item:last-child { border-bottom: none; }

        .faq-question {
            width: 100%;
            background: none;
            border: none;
            padding: 16px 22px;
            text-align: left;
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            color: var(--text);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            transition: background 0.15s;
        }

        .faq-question:hover { background: rgba(0,0,0,0.025); }

        .faq-icon {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 1px solid var(--border-strong);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.25s, background 0.2s;
            color: var(--text-muted);
            font-size: 14px;
        }

        .faq-item.open .faq-icon {
            transform: rotate(45deg);
            background: rgba(0,0,0,0.06);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            padding: 0 22px;
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.7;
            transition: max-height 0.35s ease, padding 0.3s ease;
        }

        .faq-item.open .faq-answer {
            max-height: 200px;
            padding: 0 22px 16px;
        }

        /* â”€â”€ PRICING â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .pricing-section { padding: 56px 0; }

        .pricing-title {
            font-size: clamp(22px, 3.5vw, 30px);
            font-weight: 700;
            letter-spacing: -0.025em;
            text-align: center;
            color: var(--text);
            margin-bottom: 8px;
        }

        .pricing-sub {
            font-size: 14px;
            color: var(--text-muted);
            text-align: center;
            margin-bottom: 32px;
        }

        .price-timeline {
            display: flex;
            align-items: stretch;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            background: var(--surface);
            margin-bottom: 24px;
        }

        .price-step {
            flex: 1;
            padding: 20px 14px;
            text-align: center;
            border-right: 1px solid var(--border);
            position: relative;
        }

        .price-step:last-child { border-right: none; }
        .price-step.current { background: rgba(0,0,0,0.03); }

        .price-step .date {
            font-size: 11px;
            color: var(--text-dim);
            margin-bottom: 6px;
            font-weight: 500;
        }

        .price-step .amount {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.03em;
            color: var(--text-dim);
        }

        .price-step.current .amount {
            color: var(--text);
            font-size: 28px;
        }

        .price-step .tag {
            display: inline-block;
            margin-top: 6px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 3px 8px;
            border-radius: 999px;
        }

        .price-step.current .tag { background: rgba(0,0,0,0.07); color: var(--text); }
        .price-step.next .tag { background: rgba(224,90,30,0.1); color: var(--accent-warm); }

        .pricing-note {
            font-size: 13px;
            color: var(--text-muted);
            text-align: center;
            margin-bottom: 20px;
        }

        .pricing-features {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 400px;
            margin: 0 auto 12px;
        }

        .pricing-feat {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 14px;
            color: var(--text-muted);
        }

        .pricing-feat .check {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: rgba(22,163,74,0.12);
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .pricing-cta { text-align: center; }

        /* â”€â”€ CTA FOOTER â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .cta-section {
            padding: 56px 0 48px;
            text-align: center;
        }

        .cta-card {
            border: 1px solid var(--border);
            border-radius: 20px;
            background: var(--surface);
            padding: 52px 36px;
        }

        .cta-title {
            font-size: clamp(22px, 3.5vw, 32px);
            font-weight: 700;
            letter-spacing: -0.03em;
            color: var(--text);
            margin-bottom: 10px;
        }

        .cta-sub {
            font-size: 15px;
            color: var(--text-muted);
            margin-bottom: 28px;
        }

        .cta-note {
            font-size: 12px;
            color: var(--text-dim);
            margin-top: 14px;
        }

        /* â”€â”€ FOOTER â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        footer {
            border-top: 1px solid var(--border);
            padding: 24px 0;
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 14px;
            color: var(--text);
            text-decoration: none;
        }

        .footer-links {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        .footer-links a {
            font-size: 13px;
            color: var(--text-dim);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-links a:hover { color: var(--text-muted); }

        /* â”€â”€ BASE FADE UP â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* â”€â”€ SCROLL REVEAL STATES â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .reveal {
            opacity: 0;
            transition-property: opacity, transform;
            transition-duration: 0.65s;
            transition-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.visible { opacity: 1 !important; transform: none !important; }

        .reveal-up    { transform: translateY(40px); }
        .reveal-left  { transform: translateX(-40px); }
        .reveal-right { transform: translateX(40px); }
        .reveal-scale { transform: scale(0.94); }
        .reveal-fade  {}
        .reveal-flip  { transform: perspective(600px) rotateX(10deg) translateY(30px); }

        .reveal-stagger > * {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.55s cubic-bezier(0.22,1,0.36,1), transform 0.55s cubic-bezier(0.22,1,0.36,1);
        }

        .reveal-stagger.visible > *:nth-child(1) { opacity:1; transform:none; transition-delay:0s; }
        .reveal-stagger.visible > *:nth-child(2) { opacity:1; transform:none; transition-delay:0.08s; }
        .reveal-stagger.visible > *:nth-child(3) { opacity:1; transform:none; transition-delay:0.16s; }
        .reveal-stagger.visible > *:nth-child(4) { opacity:1; transform:none; transition-delay:0.24s; }
        .reveal-stagger.visible > *:nth-child(5) { opacity:1; transform:none; transition-delay:0.32s; }
        .reveal-stagger.visible > *:nth-child(6) { opacity:1; transform:none; transition-delay:0.40s; }

        /* â”€â”€ RESPONSIVE â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        @media (max-width: 680px) {
            .feature-block-inner,
            .feature-block-inner.reverse {
                grid-template-columns: 1fr;
                direction: ltr;
            }

            .feature-img {
                min-height: 190px;
                border-left: none !important;
                border-right: none !important;
                border-top: 1px solid var(--border);
            }

            .more-grid { grid-template-columns: 1fr 1fr; }
            .price-timeline { flex-wrap: wrap; }
            .price-step { min-width: 30%; }
            .footer-inner { flex-direction: column; align-items: flex-start; }
            .ai-director-card { grid-template-columns: 1fr; }
            .ai-director-content { padding: 36px 28px 24px; }
            .ai-director-visuals { min-height: 180px; }
        }

        @media (max-width: 480px) {
            .more-grid { grid-template-columns: 1fr; }
            .nav-links .hide-mobile { display: none; }
            .services-header { flex-direction: column; align-items: flex-start; gap: 12px; }
        }

        /* ── Download App Modal ── */
        #download-modal .auth-card {
            transform: translateY(-8px) scale(0.97);
            opacity: 0;
            transition: transform 0.28s cubic-bezier(0.22,1,0.36,1), opacity 0.28s;
        }
        #download-modal.open .auth-card {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        /* ── Auth Modal ── */
        .auth-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0,0,0,0.45);
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .auth-modal-overlay.open { display: flex; }

        /* animated blobs */
        .auth-blob-wrap {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }
        .auth-blob {
            position: absolute;
            width: 380px; height: 380px;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.55;
        }
        .auth-blob-1 { background: #d8b4fe; top: -60px; left: -60px; animation: authBlob 10s infinite alternate cubic-bezier(.45,.05,.55,.95); }
        .auth-blob-2 { background: #93c5fd; top: -60px; right: -60px; animation: authBlob 10s infinite alternate cubic-bezier(.45,.05,.55,.95) 2s; }
        .auth-blob-3 { background: #f9a8d4; bottom: -60px; left: 60px; animation: authBlob 10s infinite alternate cubic-bezier(.45,.05,.55,.95) 4s; }
        @keyframes authBlob {
            0%   { transform: translate(0,0) scale(1); }
            33%  { transform: translate(60px,-40px) scale(1.15); }
            66%  { transform: translate(-40px,50px) scale(0.9); }
            100% { transform: translate(0,0) scale(1); }
        }

        /* card */
        .auth-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 24px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.18);
            padding: 36px 40px 32px;
            transform: translateY(-8px) scale(0.97);
            opacity: 0;
            transition: transform 0.28s cubic-bezier(0.22,1,0.36,1), opacity 0.28s;
        }
        .auth-card.auth-card--wide {
            max-width: 620px;
        }
        .auth-modal-overlay.open .auth-card {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        /* close btn */
        .auth-close {
            position: absolute;
            top: 16px; right: 16px;
            width: 30px; height: 30px;
            border: none; background: rgba(0,0,0,0.06);
            border-radius: 50%; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: #6b7280;
            transition: background 0.18s;
        }
        .auth-close:hover { background: rgba(0,0,0,0.12); }

        /* icon box */
        .auth-icon-box {
            width: 52px; height: 52px;
            background: #111827;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.2);
        }

        /* typography */
        .auth-title {
            font-size: 26px; font-weight: 800;
            color: #111827; letter-spacing: -0.03em;
            text-align: center; margin-bottom: 6px;
        }
        .auth-subtitle {
            font-size: 13px; color: #6b7280;
            text-align: center; margin-bottom: 28px;
            line-height: 1.5;
        }

        /* form */
        .auth-field { margin-bottom: 14px; }
        .auth-fields-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 16px;
        }
        .auth-fields-grid .auth-field { margin-bottom: 14px; }
        .auth-fields-grid .auth-field--full { grid-column: 1 / -1; }
        .auth-field-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
        .auth-label {
            font-size: 11px; font-weight: 700;
            color: #374151; text-transform: uppercase; letter-spacing: 0.06em;
        }
        .auth-forgot { font-size: 12px; font-weight: 500; color: #7c3aed; text-decoration: none; }
        .auth-forgot:hover { color: #6d28d9; }
        .auth-input {
            width: 100%;
            padding: 12px 14px;
            background: rgba(255,255,255,0.6);
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            color: #111827;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .auth-input:focus {
            border-color: #a78bfa;
            box-shadow: 0 0 0 3px rgba(167,139,250,0.18);
            background: #fff;
        }
        .auth-input.is-error { border-color: #f87171; }
        .auth-field-error { font-size: 12px; color: #ef4444; margin-top: 4px; }

        /* submit */
        .auth-submit {
            width: 100%;
            padding: 13px;
            background: #7c3aed;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 14px; font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.18s, transform 0.12s;
            margin-top: 8px;
        }
        .auth-submit:hover { background: #6d28d9; }
        .auth-submit:active { transform: scale(0.98); }

        /* divider */
        .auth-divider {
            display: flex; align-items: center; gap: 12px;
            margin: 22px 0;
        }
        .auth-divider-line { flex: 1; height: 1px; background: #e5e7eb; }
        .auth-divider-text { font-size: 13px; color: #9ca3af; font-weight: 500; }

        /* google */
        .auth-google {
            width: 100%;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            padding: 12px;
            background: rgba(255,255,255,0.85);
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            font-size: 13.5px; font-weight: 600;
            color: #374151;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.18s;
        }
        .auth-google:hover { background: #fff; }

        /* footer link */
        .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 13px; color: #6b7280;
        }
        .auth-footer a { font-weight: 700; color: #7c3aed; text-decoration: none; }
        .auth-footer a:hover { color: #6d28d9; }
        /* OTP panel */
        .otp-email-hint { font-size: 13px; color: #6b7280; text-align: center; margin-bottom: 24px; }
        .otp-email-hint strong { color: #1a1a1a; }
        .otp-digits { display: flex; gap: 10px; justify-content: center; margin-bottom: 8px; }
        .otp-digit { width: 48px; height: 56px; border: 1.5px solid #e0e0e0; border-radius: 12px; text-align: center; font-size: 22px; font-weight: 700; font-family: inherit; color: #1a1a1a; outline: none; transition: border-color 0.18s; background: #fff; }
        .otp-digit:focus { border-color: #7c3aed; }
        .otp-digit.is-error { border-color: #ef4444; }
        .otp-error { font-size: 13px; color: #ef4444; text-align: center; margin-bottom: 12px; min-height: 20px; }
        .otp-resend { text-align: center; font-size: 13px; color: #6b7280; margin-top: 16px; }
        .otp-resend button { background: none; border: none; cursor: pointer; font-weight: 600; color: #7c3aed; font-family: inherit; font-size: 13px; padding: 0; }
        .otp-resend button:disabled { color: #9ca3af; cursor: default; }
        /* panel switch */
        .auth-panel { display: none; }
        .auth-panel.active { display: block; }

        /* ── Lang switcher (guest) ── */
        .nav-lang-btn { display: flex; align-items: center; gap: 5px; background: var(--lang-btn-bg); border: 1px solid var(--lang-btn-border); border-radius: 8px; padding: 5px 10px; font-size: 13px; font-weight: 600; color: var(--lang-btn-color); cursor: pointer; font-family: inherit; transition: border-color 0.18s, color 0.18s, background 0.18s; position: relative; }
        .nav-lang-btn:hover { color: var(--nav-link-hover); background: var(--nav-link-hover-bg); }
        .nav-lang-dropdown { position: absolute; top: calc(100% + 8px); right: 0; background: var(--lang-dropdown-bg); border: 1px solid var(--lang-dropdown-border); border-radius: 12px; box-shadow: 0 8px 28px rgba(0,0,0,0.2); padding: 6px; min-width: 170px; z-index: 300; display: none; }
        .nav-lang-dropdown.open { display: block; }
        .nav-lang-option { display: flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 8px; font-size: 13px; color: var(--lang-option-color); transition: background 0.13s; text-decoration: none; }
        .nav-lang-option:hover { background: var(--lang-option-hover); }
        .nav-lang-option .check { margin-left: auto; color: #B088DE; }

        /* â”€â”€ PROFILE DROPDOWN â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */

        /* Wrapper relatif agar dropdown bisa diposisikan */
        .nav-avatar-wrap {
            position: relative;
        }
        
        /* Tombol avatar */
        .nav-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1.5px solid rgba(176,136,222,0.35);
            flex-shrink: 0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(176,136,222,0.14);
            font-size: 13px;
            font-weight: 700;
            color: #e9d5ff;
            transition: transform 0.2s, border-color 0.2s, background 0.2s;
            user-select: none;
            position: relative;
        }

        .nav-avatar:hover {
            transform: scale(1.08);
            border-color: rgba(176,136,222,0.65);
            background: rgba(176,136,222,0.22);
        }
        
        /* Ring animasi saat dropdown terbuka (seperti gambar) */
        .nav-avatar.open {
            border-color: transparent;
            box-shadow:
                0 0 0 2px #a78bfa,
                0 0 0 4px #ec4899,
                0 0 0 6px #f59e0b;
            animation: avatarRing 2s linear infinite;
        }
        
        @keyframes avatarRing {
            0%   { box-shadow: 0 0 0 2px #a78bfa, 0 0 0 4px #ec4899, 0 0 0 6px #f59e0b; }
            33%  { box-shadow: 0 0 0 2px #60a5fa, 0 0 0 4px #a78bfa, 0 0 0 6px #ec4899; }
            66%  { box-shadow: 0 0 0 2px #34d399, 0 0 0 4px #60a5fa, 0 0 0 6px #a78bfa; }
            100% { box-shadow: 0 0 0 2px #a78bfa, 0 0 0 4px #ec4899, 0 0 0 6px #f59e0b; }
        }
        
        /* â”€â”€ DROPDOWN CARD â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .profile-dropdown {
            position: fixed;
            top: 82px;
            right: max(16px, calc((100% - min(1080px, 100% - 48px)) / 2 + 8px));
            z-index: 99;
            width: 260px;
            background: var(--dd-bg);
            border: 1px solid var(--dd-border);
            border-radius: 18px;
            box-shadow: 0 0 0 1px rgba(0,0,0,0.08), 0 12px 40px rgba(0,0,0,0.18);
            padding: 8px;
            overflow: hidden;
            opacity: 0;
            transform: translateY(-6px) scale(0.97);
            pointer-events: none;
            transition:
                opacity 0.2s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
            transform-origin: top right;
        }

        .profile-dropdown.open {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: all;
        }
        
        /* â”€â”€ HEADER USER â”€â”€ */
        .dd-user-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px 12px;
            margin-bottom: 2px;
        }
        
        .dd-user-info { flex: 1; min-width: 0; }
        
        .dd-user-name {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: var(--dd-name);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }

        .dd-user-email {
            font-size: 12px;
            color: var(--dd-email);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-top: 1px;
        }
        
        /* Avatar kecil di header (dengan ring pelangi) */
        .dd-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, #a78bfa, #ec4899, #f59e0b);
            padding: 2px;
            flex-shrink: 0;
            cursor: default;
        }
        
        .dd-avatar-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: var(--dd-avatar-inner);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            color: var(--dd-item-color);
            overflow: hidden;
        }
        
        .dd-avatar-inner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* â”€â”€ MENU ITEMS â”€â”€ */
        .dd-menu {
            display: flex;
            flex-direction: column;
            gap: 1px;
        }
        
        .dd-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            color: var(--dd-item-color);
            text-decoration: none;
            cursor: pointer;
            transition: background 0.13s, color 0.13s;
            background: none;
            border: none;
            font-family: inherit;
            width: 100%;
            text-align: left;
            line-height: 1;
            position: relative;
        }

        .dd-item:hover { background: var(--dd-item-hover); }
        .dd-item.active { background: var(--dd-item-hover); }

        .dd-item-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .dd-item-label { flex: 1; }

        .dd-item-badge {
            font-size: 11px;
            font-weight: 600;
            padding: 3px 7px;
            border-radius: 999px;
            flex-shrink: 0;
            line-height: 1.4;
        }

        .dd-item-badge.green { background: rgba(176,136,222,0.2); color: #9B6FCC; }
        .dd-item-badge.gray { background: var(--surface2); border: 1px solid var(--border); color: var(--text-muted); }

        .dd-divider {
            height: 1px;
            background: var(--dd-divider);
            margin: 5px 4px;
        }

        .dd-item.danger { color: #ef4444; }
        .dd-item.danger .dd-item-icon { color: #ef4444; }
        .dd-item.danger:hover { background: rgba(239,68,68,0.08); }

        /* â”€â”€ HERO REDESIGN â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        /* ── Hero wrapper ── */
        .hero-wrapper {
            background: linear-gradient(150deg, #160d2e 0%, #1a0e38 40%, #0f0920 100%);
            position: relative;
            overflow: hidden;
            padding-top: 56px;
        }

        /* Dot grid */
        .hero-dot-pattern {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(176,136,222,0.07) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
        }

        /* Aurora beams */
        .hero-aurora {
            position: absolute; inset: 0; pointer-events: none; overflow: hidden;
        }
        .hero-aurora::before {
            content: '';
            position: absolute;
            width: 140%; height: 3px;
            background: linear-gradient(90deg, transparent, rgba(176,136,222,0.5), rgba(100,60,200,0.8), rgba(176,136,222,0.5), transparent);
            top: 30%; left: -20%;
            animation: aurora-sweep 8s ease-in-out infinite;
            filter: blur(2px);
        }
        .hero-aurora::after {
            content: '';
            position: absolute;
            width: 140%; height: 2px;
            background: linear-gradient(90deg, transparent, rgba(120,80,255,0.3), rgba(200,140,255,0.6), rgba(120,80,255,0.3), transparent);
            top: 60%; left: -20%;
            animation: aurora-sweep 11s ease-in-out infinite 3s reverse;
            filter: blur(1px);
        }
        @keyframes aurora-sweep {
            0%   { transform: translateX(-10%) skewY(-1deg); opacity: 0; }
            20%  { opacity: 1; }
            80%  { opacity: 1; }
            100% { transform: translateX(20%) skewY(1deg); opacity: 0; }
        }

        /* Blobs */
        .hero-blob { position: absolute; border-radius: 50%; filter: blur(80px); pointer-events: none; }
        .hero-blob-1 {
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(124,58,237,0.3) 0%, transparent 70%);
            top: -180px; left: -150px;
            animation: blob-drift 14s ease-in-out infinite;
        }
        .hero-blob-2 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(176,136,222,0.2) 0%, transparent 70%);
            bottom: -120px; right: -100px;
            animation: blob-drift 18s ease-in-out infinite reverse 2s;
        }
        .hero-blob-3 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(99,102,241,0.2) 0%, transparent 70%);
            top: 40%; left: 60%;
            animation: blob-drift 10s ease-in-out infinite 4s;
        }
        @keyframes blob-drift {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%  { transform: translate(30px, -20px) scale(1.05); }
            66%  { transform: translate(-20px, 15px) scale(0.95); }
        }

        /* Particles */
        .hero-particles { position: absolute; inset: 0; pointer-events: none; }
        .particle {
            position: absolute; border-radius: 50%;
            background: rgba(176,136,222,0.6);
            animation: particle-float linear infinite;
        }
        @keyframes particle-float {
            0%   { transform: translateY(100vh) scale(0); opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 0.6; }
            100% { transform: translateY(-100px) scale(1); opacity: 0; }
        }

        /* Main hero content */
        .hero {
            padding: 90px 24px 80px;
            text-align: center;
            max-width: 760px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        /* Badge above title */
        .hero-badge-top {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(176,136,222,0.12);
            border: 1px solid rgba(176,136,222,0.3);
            border-radius: 999px;
            padding: 6px 16px;
            font-size: 12.5px; font-weight: 600;
            color: rgba(255,255,255,0.85);
            margin-bottom: 24px;
            opacity: 0;
            animation: fadeUp 0.6s 0s ease forwards;
            backdrop-filter: blur(8px);
        }
        .hero-badge-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: #a78bfa;
            box-shadow: 0 0 8px rgba(167,139,250,0.8);
            animation: pulse-dot 2s ease infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { transform: scale(1); box-shadow: 0 0 8px rgba(167,139,250,0.8); }
            50% { transform: scale(1.3); box-shadow: 0 0 16px rgba(167,139,250,1); }
        }

        .hero h1 {
            font-size: clamp(40px, 6.5vw, 68px);
            font-weight: 900;
            letter-spacing: -0.04em;
            line-height: 1.05;
            color: #fff;
            margin-bottom: 20px;
            opacity: 0;
            animation: fadeUp 0.7s 0.15s ease forwards;
        }

        .hero h1 em {
            font-style: normal;
            background: linear-gradient(135deg, #c084fc, #a78bfa, #818cf8, #c084fc);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer-text 3s linear infinite;
        }
        @keyframes shimmer-text {
            0%   { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        /* Typewriter line */
        .hero-typewriter {
            font-size: 15px;
            color: rgba(255,255,255,0.5);
            margin-bottom: 6px;
            height: 20px;
            opacity: 0;
            animation: fadeIn 0.5s 0.3s ease forwards;
        }
        .typewriter-word {
            color: #c084fc;
            font-weight: 700;
            border-right: 2px solid #c084fc;
            animation: blink-cursor 0.8s step-end infinite;
        }
        @keyframes blink-cursor { 0%, 100% { border-color: #c084fc; } 50% { border-color: transparent; } }

        .hero-sub {
            font-size: 17px;
            color: rgba(255,255,255,0.65);
            max-width: 500px;
            margin: 0 auto 36px;
            line-height: 1.7;
            opacity: 0;
            animation: fadeUp 0.7s 0.28s ease forwards;
        }

        /* Search bar */
        .hero-search {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.97);
            border-radius: 14px;
            max-width: 600px;
            margin: 0 auto 0;
            box-shadow: 0 0 0 1px rgba(176,136,222,0.3), 0 20px 60px rgba(0,0,0,0.4), 0 0 40px rgba(124,58,237,0.2);
            overflow: hidden;
            opacity: 0;
            animation: fadeUp 0.7s 0.38s ease forwards;
            transition: box-shadow 0.3s;
        }
        .hero-search:focus-within {
            box-shadow: 0 0 0 2px rgba(167,139,250,0.8), 0 20px 60px rgba(0,0,0,0.4), 0 0 60px rgba(124,58,237,0.35);
        }

        .hero-search-icon {
            padding: 0 4px 0 20px;
            color: #9ca3af;
            flex-shrink: 0;
            display: flex;
            align-items: center;
        }

        .hero-search input {
            flex: 1;
            border: none;
            outline: none;
            padding: 18px 14px;
            font-size: 15px;
            font-family: inherit;
            color: #1a1a1a;
            background: transparent;
        }

        .hero-search input::placeholder { color: #c0c0c0; }

        .hero-search-btn {
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            border: none;
            height: 58px;
            padding: 0 28px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            font-family: inherit;
            transition: all 0.22s;
            flex-shrink: 0;
            white-space: nowrap;
            position: relative;
            overflow: hidden;
        }
        .hero-search-btn::before {
            content: '';
            position: absolute; inset: 0;
            background: rgba(255,255,255,0.15);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        .hero-search-btn:hover::before { transform: translateX(0); }
        .hero-search-btn:hover { transform: none; box-shadow: none; }

        /* Popular tags */
        .hero-popular {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
            margin: 20px 0 48px;
            opacity: 0;
            animation: fadeUp 0.7s 0.48s ease forwards;
        }

        .hero-popular-label {
            font-size: 13px;
            color: rgba(255,255,255,0.4);
            font-weight: 500;
        }

        .hero-popular-tag {
            display: inline-flex;
            padding: 5px 14px;
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 999px;
            font-size: 13px;
            color: rgba(255,255,255,0.72);
            text-decoration: none;
            background: rgba(255,255,255,0.04);
            transition: all 0.22s;
            backdrop-filter: blur(4px);
        }

        .hero-popular-tag:hover {
            border-color: rgba(167,139,250,0.7);
            background: rgba(167,139,250,0.12);
            color: #e9d5ff;
            transform: translateY(-1px);
        }

        /* Stats */
        .hero-stats {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            flex-wrap: wrap;
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 32px;
            opacity: 0;
            animation: fadeUp 0.7s 0.58s ease forwards;
        }
        .hero-stat {
            flex: 1;
            min-width: 120px;
            text-align: center;
            padding: 0 20px;
            position: relative;
        }
        .hero-stat:not(:last-child)::after {
            content: '';
            position: absolute; right: 0; top: 10%; height: 80%;
            width: 1px; background: rgba(255,255,255,0.1);
        }

        .hero-stat-num {
            display: block;
            font-size: 28px;
            font-weight: 900;
            color: #fff;
            letter-spacing: -0.04em;
            line-height: 1;
        }
        .hero-stat-num-purple { color: #c084fc; }

        .hero-stat-label {
            font-size: 12px;
            color: rgba(255,255,255,0.4);
            margin-top: 5px;
            display: block;
            font-weight: 500;
        }

        /* Floating cards */
        .hero-float-card {
            position: absolute;
            background: rgba(255,255,255,0.07);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 16px;
            padding: 14px 18px;
            z-index: 3;
            pointer-events: none;
        }
        .hero-float-left  { left: 3%;  top: 22%; animation: float-card 7s ease-in-out infinite; }
        .hero-float-right { right: 3%; top: 30%; animation: float-card 9s ease-in-out infinite 1.5s; }
        @keyframes float-card {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-14px); }
        }
        .float-card-inner { display: flex; align-items: center; gap: 10px; }
        .float-avatar {
            width: 38px; height: 38px; border-radius: 10px;
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; color: #fff; font-size: 15px; flex-shrink: 0;
        }
        .float-name  { font-size: 13px; font-weight: 700; color: #fff; }
        .float-sub   { font-size: 11px; color: rgba(255,255,255,0.55); margin-top: 2px; }
        .float-stars { color: #fbbf24; font-size: 11px; letter-spacing: 1px; }
        .float-badge {
            display: inline-flex; align-items: center; gap: 5px;
            background: rgba(167,139,250,0.2); border-radius: 8px;
            padding: 4px 10px; margin-top: 6px;
            font-size: 11px; font-weight: 600; color: #e9d5ff;
        }

        /* Wave divider */
        .hero-wave { display: block; width: 100%; height: 80px; margin-top: -2px; }

        @media (max-width: 900px) {
            .hero-float-left, .hero-float-right { display: none; }
        }

        /* â”€â”€ TRUSTED / WAVE DIVIDER â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .trusted-section {
            padding: 36px 0 32px;
            border-bottom: 1px solid var(--border);
            background: var(--bg);
        }

        .trusted-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
            text-align: center;
        }

        .trusted-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--text-dim);
            margin-bottom: 20px;
        }

        .trusted-logos {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }

        .trusted-logo {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: var(--text-dim);
            opacity: 0.5;
            text-decoration: none;
            transition: opacity 0.2s;
        }

        .trusted-logo:hover { opacity: 0.9; }

        /* â”€â”€ HOW IT WORKS â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        /* ── CARA KERJA ── */
        .how-section {
            padding: 96px 0;
            background: var(--bg);
            position: relative;
            overflow: hidden;
        }

        .how-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 1;
        }

        .how-header {
            text-align: center;
            margin-bottom: 64px;
        }

        .how-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #B088DE;
            margin-bottom: 14px;
        }

        .how-eyebrow::before, .how-eyebrow::after {
            content: '';
            width: 24px;
            height: 1px;
            background: rgba(176,136,222,0.5);
        }

        .how-title {
            font-size: clamp(28px, 4vw, 40px);
            font-weight: 800;
            letter-spacing: -0.035em;
            color: var(--text);
            line-height: 1.1;
        }

        .how-steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            position: relative;
        }

        .how-steps::before {
            content: '';
            position: absolute;
            top: 50px;
            left: calc(33.33% - 28px);
            right: calc(33.33% - 28px);
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(176,136,222,0.4) 20%, rgba(176,136,222,0.4) 80%, transparent);
            z-index: 0;
            pointer-events: none;
        }

        .how-step {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 36px 28px 32px;
            position: relative;
            z-index: 1;
            overflow: hidden;
            transition: transform 0.3s cubic-bezier(0.22,1,0.36,1),
                        box-shadow 0.3s, border-color 0.3s;
        }

        .how-step::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 22px;
            opacity: 0;
            background: linear-gradient(135deg, rgba(176,136,222,0.06) 0%, transparent 60%);
            transition: opacity 0.3s;
        }

        .how-step:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 60px rgba(176,136,222,0.18);
            border-color: rgba(176,136,222,0.35);
        }

        .how-step:hover::after { opacity: 1; }

        .how-step-bg-num {
            position: absolute;
            top: -12px;
            right: 18px;
            font-size: 96px;
            font-weight: 900;
            letter-spacing: -0.05em;
            line-height: 1;
            background: linear-gradient(135deg, rgba(176,136,222,0.14), rgba(176,136,222,0.03));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            pointer-events: none;
            user-select: none;
            transition: opacity 0.3s;
        }

        .how-step:hover .how-step-bg-num { opacity: 0.6; }

        .how-step-icon {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            background: linear-gradient(135deg, rgba(176,136,222,0.2), rgba(176,136,222,0.08));
            border: 1px solid rgba(176,136,222,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #B088DE;
            margin-bottom: 22px;
            position: relative;
            z-index: 1;
            transition: background 0.3s, transform 0.3s;
        }

        .how-step:hover .how-step-icon {
            background: linear-gradient(135deg, rgba(176,136,222,0.35), rgba(176,136,222,0.15));
            transform: scale(1.08);
        }

        .how-step h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 10px;
            letter-spacing: -0.02em;
            position: relative; z-index: 1;
        }

        .how-step p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.7;
            position: relative; z-index: 1;
        }

        .how-step-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 18px;
            font-size: 13px;
            font-weight: 600;
            color: #B088DE;
            opacity: 0;
            transform: translateY(6px);
            transition: opacity 0.3s, transform 0.3s;
            position: relative; z-index: 1;
        }

        .how-step:hover .how-step-link { opacity: 1; transform: none; }

        /* ── MENGAPA MENTORIFY ── */
        .why-section {
            padding: 96px 0;
            background: var(--surface);
            position: relative;
        }

        .why-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .why-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 48px;
            flex-wrap: wrap;
        }

        .why-header-left {}

        .why-header-desc {
            font-size: 15px;
            color: var(--text-muted);
            max-width: 320px;
            line-height: 1.6;
        }

        .why-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .why-card {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 28px 28px;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s cubic-bezier(0.22,1,0.36,1),
                        box-shadow 0.3s, border-color 0.3s;
        }

        .why-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            border-radius: 20px 20px 0 0;
            background: var(--why-accent, rgba(176,136,222,0.5));
            opacity: 0;
            transition: opacity 0.3s;
        }

        .why-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 48px rgba(0,0,0,0.09);
            border-color: var(--why-accent-border, rgba(176,136,222,0.3));
        }

        .why-card:hover::before { opacity: 1; }

        .why-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .why-card-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: var(--why-icon-bg, rgba(176,136,222,0.12));
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--why-icon-color, #B088DE);
            transition: transform 0.3s;
        }

        .why-card:hover .why-card-icon { transform: scale(1.1) rotate(-3deg); }

        .why-card-num {
            font-size: 13px;
            font-weight: 700;
            color: var(--why-accent-border, rgba(176,136,222,0.6));
            letter-spacing: 0.04em;
        }

        .why-card h3 {
            font-size: 17px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }

        .why-card p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.65;
        }

        /* Card accent colors */
        .why-card:nth-child(1) {
            --why-accent: linear-gradient(90deg, #B088DE, #9B6FCC);
            --why-accent-border: rgba(176,136,222,0.4);
            --why-icon-bg: rgba(176,136,222,0.12);
            --why-icon-color: #B088DE;
        }
        .why-card:nth-child(2) {
            --why-accent: linear-gradient(90deg, #60a5fa, #3b82f6);
            --why-accent-border: rgba(96,165,250,0.4);
            --why-icon-bg: rgba(96,165,250,0.12);
            --why-icon-color: #60a5fa;
        }
        .why-card:nth-child(3) {
            --why-accent: linear-gradient(90deg, #34d399, #10b981);
            --why-accent-border: rgba(52,211,153,0.4);
            --why-icon-bg: rgba(52,211,153,0.12);
            --why-icon-color: #34d399;
        }
        .why-card:nth-child(4) {
            --why-accent: linear-gradient(90deg, #f59e0b, #d97706);
            --why-accent-border: rgba(245,158,11,0.4);
            --why-icon-bg: rgba(245,158,11,0.12);
            --why-icon-color: #f59e0b;
        }

        /* ── TUTOR CTA ── */
        .tutor-cta-section {
            padding: 80px 0;
            background: var(--bg);
        }

        .tutor-cta-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .tutor-cta-card {
            background: linear-gradient(135deg, #1a0f2e 0%, #2d1f47 50%, #1a0f2e 100%);
            border-radius: 28px;
            padding: 60px 56px;
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 48px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(176,136,222,0.15);
            box-shadow: 0 0 0 1px rgba(176,136,222,0.08), 0 32px 80px rgba(0,0,0,0.3);
        }

        /* Dot grid */
        .tutor-cta-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 24px 24px;
            pointer-events: none;
        }

        /* Aurora orbs inside card */
        .tutor-cta-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            pointer-events: none;
        }

        .tutor-cta-orb-1 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(176,136,222,0.28) 0%, transparent 70%);
            top: -80px; left: -60px;
            animation: ctaOrb1 8s ease-in-out infinite alternate;
        }

        .tutor-cta-orb-2 {
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(99,102,241,0.22) 0%, transparent 70%);
            bottom: -60px; right: 200px;
            animation: ctaOrb2 10s ease-in-out infinite alternate;
        }

        @keyframes ctaOrb1 {
            from { transform: translate(0,0) scale(1); }
            to   { transform: translate(30px,20px) scale(1.1); }
        }
        @keyframes ctaOrb2 {
            from { transform: translate(0,0); }
            to   { transform: translate(-20px,-15px); }
        }

        .tutor-cta-content { position: relative; z-index: 1; }

        .tutor-cta-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(176,136,222,0.9);
            margin-bottom: 16px;
        }

        .tutor-cta-eyebrow-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: #B088DE;
            box-shadow: 0 0 8px rgba(176,136,222,0.7);
            animation: badgePulse 2s ease-in-out infinite;
        }

        .tutor-cta-content h2 {
            font-size: clamp(24px, 3.5vw, 38px);
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.04em;
            line-height: 1.1;
            margin-bottom: 14px;
        }

        .tutor-cta-content p {
            font-size: 15px;
            color: rgba(255,255,255,0.52);
            max-width: 420px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .tutor-cta-stats {
            display: flex;
            gap: 28px;
            flex-wrap: wrap;
        }

        .tutor-cta-stat {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .tutor-cta-stat-num {
            font-size: 22px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.03em;
            line-height: 1;
        }

        .tutor-cta-stat-label {
            font-size: 12px;
            color: rgba(255,255,255,0.45);
            font-weight: 500;
        }

        .tutor-cta-stat-divider {
            width: 1px;
            height: 36px;
            background: rgba(255,255,255,0.1);
            align-self: center;
        }

        .tutor-cta-right {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            flex-shrink: 0;
        }

        .tutor-cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #B088DE, #9166cc);
            color: #fff;
            padding: 16px 32px;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
            white-space: nowrap;
            position: relative;
            overflow: hidden;
        }

        .tutor-cta-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.2s;
        }

        .tutor-cta-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 36px rgba(176,136,222,0.5);
        }

        .tutor-cta-btn:hover::before { opacity: 1; }

        .tutor-cta-note {
            font-size: 12px;
            color: rgba(255,255,255,0.32);
            text-align: center;
        }

        /* ── RESPONSIVE ADDITIONS ── */
        @media (max-width: 900px) {
            .how-steps::before { display: none; }
            .tutor-cta-card { grid-template-columns: 1fr; gap: 32px; padding: 44px 36px; }
            .why-header { flex-direction: column; align-items: flex-start; }
        }
        @media (max-width: 680px) {
            .how-steps { grid-template-columns: 1fr; }
            .why-grid  { grid-template-columns: 1fr; }
            .tutor-cta-card { padding: 36px 26px; }
            .tutor-cta-stats { gap: 20px; }
            .hero-stats { gap: 24px; }
        }
    </style>
</head>
<body>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• PAGE LOADER â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<div id="page-loader">
    <div class="loader-logo">
        <img src="{{ asset('images/logo_mentorify.png') }}" alt="Mentorify" style="width:24px; height:24px; object-fit:contain;">
        <span>Mentorify</span>
    </div>
</div>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• NAV â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<nav id="main-nav">
    <div class="nav-inner">
        <a href="/" class="nav-logo">
            <img src="{{ asset('images/logo_mentorify.png') }}" alt="Mentorify" style="height:30px; width:30px; object-fit:contain;">
            Mentorify
        </a>

        <div class="nav-links">
            <a href="#features" class="hide-mobile">{{ __('Content') }}</a>
            <a href="{{ route('pengajar') }}" class="hide-mobile">{{ __('Become a Tutor') }}</a>
            <a href="#" onclick="openDownloadModal();return false;" class="hide-mobile">{{ __('Download App') }}</a>
            <button id="theme-toggle" onclick="toggleTheme()" class="theme-btn" title="Ganti Tema">
                <svg class="icon-moon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                <svg class="icon-sun" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
            </button>
            @guest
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
                <a href="{{ route('login') }}" class="hide-mobile" onclick="openAuthModal('login');return false;">{{ __('Sign In') }}</a>
                <a href="{{ route('register') }}" class="nav-cta" onclick="openAuthModal('register');return false;">{{ __('Join') }}</a>
            @endguest

        @auth
        <div style="position:relative;" id="nav-lang-wrap-auth">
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
        <div class="nav-avatar-wrap">
            {{-- Tombol avatar --}}
            <div class="nav-avatar"
                id="nav-avatar-btn"
                onclick="toggleDropdown(event)"
                title="{{ Auth::user()->name }}">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
        
            {{-- Dropdown card --}}
            <div class="profile-dropdown" id="profile-dropdown">
        
                {{-- Header: nama + email + avatar --}}
                <div class="dd-user-header">
                    <div class="dd-user-info">
                        <p class="dd-user-name">{{ Auth::user()->name }}</p>
                        <p class="dd-user-email">{{ Auth::user()->email }}</p>
                    </div>
                    <div class="dd-avatar">
                        <div class="dd-avatar-inner">
                            {{-- TODO: Ganti dengan foto profil jika kolom sudah ada --}}
                            {{-- @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="">
                            @else --}}
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            {{-- @endif --}}
                        </div>
                    </div>
                </div>
        
                {{-- Menu utama --}}
                <div class="dd-menu">
        
                    {{-- Beranda --}}
                    <a href="{{ route('landing') }}" class="dd-item">
                        <span class="dd-item-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                        </span>
                        <span class="dd-item-label">Beranda</span>
                    </a>
        
                    {{-- Pengaturan --}}
                    <a href="{{ route('profile.edit') }}" class="dd-item">
                        <span class="dd-item-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3"/>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                            </svg>
                        </span>
                        <span class="dd-item-label">Pengaturan</span>
                    </a>
        
                    <div class="dd-divider"></div>
        
                    {{-- Bahasa --}}
                    <div class="dd-item" onclick="toggleLangSubmenu(event)">
                        <span class="dd-item-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="2" y1="12" x2="22" y2="12"/>
                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                            </svg>
                        </span>
                        <span class="dd-item-label">Bahasa</span>
                        <span id="current-lang-badge" class="dd-item-badge gray">ID</span>
                    </div>
        
                    {{-- Language sub-options (inline toggle) --}}
                    <div id="lang-submenu" style="display:none; padding: 0 8px 4px;">
                        <a href="{{ route('lang.switch', 'id') }}" class="dd-item" style="padding: 8px 10px; font-size:13px; border-radius:8px;">
                            <span style="font-size:16px; line-height:1;"></span>
                            <span class="dd-item-label">Bahasa Indonesia</span>
                            @if(app()->getLocale() === 'id')
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#B088DE" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            @endif
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}" class="dd-item" style="padding: 8px 10px; font-size:13px; border-radius:8px;">
                            <span style="font-size:16px; line-height:1;"></span>
                            <span class="dd-item-label">English</span>
                            @if(app()->getLocale() === 'en')
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#B088DE" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            @endif
                        </a>
                    </div>
        
                    {{-- Bantuan & Dukungan --}}
                    <a href="#" class="dd-item">
                        <span class="dd-item-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                                <line x1="12" y1="17" x2="12.01" y2="17"/>
                            </svg>
                        </span>
                        <span class="dd-item-label">Bantuan &amp; Dukungan</span>
                    </a>
        
                    <div class="dd-divider"></div>
        
                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                        @csrf
                        <button type="submit" class="dd-item danger">
                            <span class="dd-item-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/>
                                    <line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                            </span>
                            <span class="dd-item-label">Keluar</span>
                        </button>
                    </form>
        
                </div>{{-- .dd-menu --}}
            </div>{{-- .profile-dropdown --}}
        </div>{{-- .nav-avatar-wrap --}}
        @endauth
        </div>
    </div>
</nav>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• HERO â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<div class="hero-wrapper">
    <div class="hero-dot-pattern"></div>
    <div class="hero-aurora"></div>
    <div class="hero-blob hero-blob-1"></div>
    <div class="hero-blob hero-blob-2"></div>
    <div class="hero-blob hero-blob-3"></div>
    <div class="hero-particles" id="hero-particles"></div>

    {{-- Floating card kiri --}}
    <div class="hero-float-card hero-float-left">
        <div class="float-card-inner">
            <div class="float-avatar">A</div>
            <div>
                <div class="float-name">Ahmad R.</div>
                <div class="float-stars">★★★★★</div>
                <div class="float-sub">Matematika · 320 sesi</div>
            </div>
        </div>
        <div class="float-badge">
            <svg width="10" height="10" fill="#a78bfa" viewBox="0 0 20 20"><path d="M10 18l-1.45-1.32C4.4 12.36 2 10.28 2 7.5A5.5 5.5 0 0 1 10 3.09 5.5 5.5 0 0 1 18 7.5c0 2.78-2.4 4.86-6.55 9.18L10 18z"/></svg>
            Tutor Terpilih
        </div>
    </div>

    {{-- Floating card kanan --}}
    <div class="hero-float-card hero-float-right">
        <div class="float-card-inner">
            <div class="float-avatar" style="background:linear-gradient(135deg,#0891b2,#06b6d4);">S</div>
            <div>
                <div class="float-name">Sesi baru dimulai</div>
                <div class="float-sub" style="margin-top:3px;">Fisika Modern · Online</div>
            </div>
        </div>
        <div class="float-badge" style="background:rgba(16,185,129,0.2); color:#6ee7b7;">
            <span style="width:6px;height:6px;border-radius:50%;background:#10b981;display:inline-block;animation:pulse-dot 1.5s infinite;"></span>
            Live sekarang
        </div>
    </div>

    <div class="hero">
        <div class="hero-badge-top">
            <span class="hero-badge-dot"></span>
            Platform Belajar #1 di Indonesia
        </div>

        <h1>Temukan <em>Pengajar</em><br>Terbaikmu</h1>

        <div class="hero-typewriter">
            Mulai belajar <span class="typewriter-word" id="typewriter-el">Matematika</span>
        </div>

        <p class="hero-sub">Lebih dari 1.000 pengajar berpengalaman siap membantumu berkembang dan mencapai tujuanmu.</p>

        <div style="position:relative; max-width:600px; margin:0 auto;" class="hero-search-wrapper">
            <div class="hero-search">
                <span class="hero-search-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </span>
                <input id="hero-search-input" type="text" placeholder="Cari materi, misal: Matematika, Fisika..." autocomplete="off">
                <button id="hero-search-btn" class="hero-search-btn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Cari Sekarang
                </button>
            </div>
            <div id="search-dropdown" style="display:none; position:absolute; top:calc(100% + 8px); left:0; right:0; border-radius:14px; box-shadow:0 20px 60px rgba(0,0,0,.25), 0 0 0 1px rgba(124,58,237,.15); overflow:hidden; z-index:100;"></div>
        </div>

        <div class="hero-popular">
            <span class="hero-popular-label">Populer:</span>
            @foreach($popularMateris as $pm)
            <a href="{{ route('materi.show', $pm->slug) }}" class="hero-popular-tag">{{ $pm->name }}</a>
            @endforeach
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <span class="hero-stat-num" data-target="1000" data-suffix="+">0</span>
                <span class="hero-stat-label">Pengajar Aktif</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-num" data-target="23" data-suffix="+">0</span>
                <span class="hero-stat-label">Kategori Materi</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-num hero-stat-num-purple" data-target="49" data-decimal="true">0</span>
                <span class="hero-stat-label">Rating Rata-rata</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-num" data-target="10" data-suffix="K+">0</span>
                <span class="hero-stat-label">Sesi Terlaksana</span>
            </div>
        </div>
    </div>

    <svg class="hero-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none">
        <path fill="#ffffff" d="M0,40 C240,80 480,0 720,40 C960,80 1200,0 1440,40 L1440,80 L0,80 Z"/>
    </svg>
</div>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• TRUSTED â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<div class="trusted-section reveal reveal-fade">
    <div class="trusted-inner">
        <p class="trusted-label">Dipercaya oleh pengajar dari institusi terkemuka</p>
        <div class="trusted-logos">
            <span class="trusted-logo">Universitas Indonesia</span>
            <span class="trusted-logo">ITB</span>
            <span class="trusted-logo">UGM</span>
            <span class="trusted-logo">ITS</span>
            <span class="trusted-logo">Unpad</span>
            <span class="trusted-logo">Binus</span>
        </div>
    </div>
</div>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• POPULAR SERVICES â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<div class="services-section reveal reveal-up">
    <div class="services-header">
        <h2>Materi terpopuler</h2>
        <div class="carousel-arrows">
            <button class="carousel-btn" id="carousel-prev" aria-label="Previous">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <button class="carousel-btn" id="carousel-next" aria-label="Next">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        </div>
    </div>

    <div class="carousel-track-wrapper">
        <div class="carousel-track" id="carousel-track">

            <div class="service-card sc-green">
                <div class="service-card-top">
                    <p class="service-card-title">Website<br>Development</p>
                </div>
                <div class="service-card-img sc-img-green">
                    <img src="https://images.unsplash.com/photo-1547658719-da2b51169166?w=360&q=80" alt="Website Development">
                </div>
            </div>

            <div class="service-card sc-peach">
                <div class="service-card-top">
                    <p class="service-card-title">Video<br>Editing</p>
                </div>
                <div class="service-card-img sc-img-peach">
                    <img src="https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?w=360&q=80" alt="Video Editing">
                </div>
            </div>

            <div class="service-card sc-olive">
                <div class="service-card-top">
                    <p class="service-card-title">Software<br>Development</p>
                </div>
                <div class="service-card-img sc-img-olive">
                    <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=360&q=80" alt="Software Development">
                </div>
            </div>

            <div class="service-card sc-teal">
                <div class="service-card-top">
                    <p class="service-card-title">Book<br>Publishing</p>
                </div>
                <div class="service-card-img sc-img-teal">
                    <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=360&q=80" alt="Book Publishing">
                </div>
            </div>

            <div class="service-card sc-rose">
                <div class="service-card-top">
                    <p class="service-card-title">Architecture &<br>Interior Design</p>
                </div>
                <div class="service-card-img sc-img-rose">
                    <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=360&q=80" alt="Interior Design">
                </div>
            </div>

            <div class="service-card sc-sky">
                <div class="service-card-top">
                    <p class="service-card-title">UI/UX<br>Design</p>
                </div>
                <div class="service-card-img sc-img-sky">
                    <img src="https://images.unsplash.com/photo-1561070791-2526d30994b5?w=360&q=80" alt="UI/UX Design">
                </div>
            </div>

            <div class="service-card sc-green" style="background:#2a1f3d;">
                <div class="service-card-top">
                    <p class="service-card-title">AI<br>Automation</p>
                </div>
                <div class="service-card-img" style="background:#d8c8f0;">
                    <img src="https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=360&q=80" alt="AI Automation">
                </div>
            </div>

            <div class="service-card sc-peach" style="background:#1a2a1a;">
                <div class="service-card-top">
                    <p class="service-card-title">Photo<br>Retouching</p>
                </div>
                <div class="service-card-img" style="background:#c8e8c8;">
                    <img src="https://images.unsplash.com/photo-1542038784456-1ea8e935640e?w=360&q=80" alt="Photo Retouching">
                </div>
            </div>

        </div>
    </div>
</div>

<!-- AI DIRECTOR SECTION -->
<div class="ai-director-section reveal reveal-up" style="transition-delay:0.05s;">
    <div class="ai-director-card">
        <div class="ai-director-content">
            <h2>Era kemajuan AI telah tiba</h2>
            <p>Dari visi hingga bingkai akhir, bekerja samalah dengan para pakar AI paling terkenal untuk menciptakan terobosan yang menarik perhatian dan memberikan dampak nyata.</p>
            <a href="#features" class="ai-director-btn">
                Temukan pengajar AI -mu
            </a>
        </div>

        <div class="ai-director-visuals">
            <div class="director-cards-track" id="director-track">
                <!-- Original set -->
                <div class="director-card">
                    <img src="https://i.pravatar.cc/260?img=47" alt="Haggar Shoval">
                    <div class="director-card-name">Haggar Shoval</div>
                </div>
                <div class="director-card">
                    <img src="https://i.pravatar.cc/260?img=53" alt="Julien Nicaud">
                    <div class="director-card-name">Julien Nicaud</div>
                </div>
                <div class="director-card">
                    <img src="https://i.pravatar.cc/260?img=60" alt="Blackstars Studio">
                    <div class="director-card-name">Blackstars Studio</div>
                </div>
                <div class="director-card">
                    <img src="https://i.pravatar.cc/260?img=45" alt="Mara Lenz">
                    <div class="director-card-name">Mara Lenz</div>
                </div>
                <div class="director-card">
                    <img src="https://i.pravatar.cc/260?img=57" alt="Nova Collective">
                    <div class="director-card-name">Nova Collective</div>
                </div>
                <!-- Duplicate for seamless loop -->
                <div class="director-card">
                    <img src="https://i.pravatar.cc/260?img=47" alt="Haggar Shoval">
                    <div class="director-card-name">Haggar Shoval</div>
                </div>
                <div class="director-card">
                    <img src="https://i.pravatar.cc/260?img=53" alt="Julien Nicaud">
                    <div class="director-card-name">Julien Nicaud</div>
                </div>
                <div class="director-card">
                    <img src="https://i.pravatar.cc/260?img=60" alt="Blackstars Studio">
                    <div class="director-card-name">Blackstars Studio</div>
                </div>
                <div class="director-card">
                    <img src="https://i.pravatar.cc/260?img=45" alt="Mara Lenz">
                    <div class="director-card-name">Mara Lenz</div>
                </div>
                <div class="director-card">
                    <img src="https://i.pravatar.cc/260?img=57" alt="Nova Collective">
                    <div class="director-card-name">Nova Collective</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- HOW IT WORKS -->
<div class="how-section" id="features">
    <div class="how-inner">
        <div class="how-header reveal reveal-up">
            <p class="how-eyebrow">Cara Kerja</p>
            <h2 class="how-title">Mulai belajar dalam 3 langkah mudah</h2>
        </div>
        <div class="how-steps reveal-stagger">

            <div class="how-step">
                <span class="how-step-bg-num">01</span>
                <div class="how-step-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </div>
                <h3>Temukan Pengajar</h3>
                <p>Cari pengajar berdasarkan keahlian, harga, dan ulasan dari pelajar lainnya yang telah berpengalaman.</p>
                <span class="how-step-link">
                    Lihat pengajar
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </span>
            </div>

            <div class="how-step">
                <span class="how-step-bg-num">02</span>
                <div class="how-step-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <h3>Booking Sesi</h3>
                <p>Pilih waktu yang sesuai dengan jadwalmu dan lakukan pembayaran dengan aman dan terpercaya.</p>
                <span class="how-step-link">
                    Cara booking
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </span>
            </div>

            <div class="how-step">
                <span class="how-step-bg-num">03</span>
                <div class="how-step-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="5 3 19 12 5 21 5 3"/>
                    </svg>
                </div>
                <h3>Mulai Belajar</h3>
                <p>Ikuti sesi belajar langsung bersama pengajar pilihanmu dan raih target belajarmu lebih cepat.</p>
                <span class="how-step-link">
                    Mulai sekarang
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </span>
            </div>

        </div>
    </div>
</div>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• WHY MENTORIFY â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<div class="why-section">
    <div class="why-inner">
        <div class="why-header reveal reveal-up">
            <div class="why-header-left">
                <p class="how-eyebrow">Mengapa Mentorify</p>
                <h2 class="how-title">Kenapa harus memilih kami</h2>
            </div>
            <p class="why-header-desc">Platform belajar modern dengan pengajar terbaik, proses aman, dan fleksibel sesuai hidupmu.</p>
        </div>
        <div class="why-grid reveal-stagger">

            <div class="why-card">
                <div class="why-card-top">
                    <div class="why-card-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                    </div>
                    <span class="why-card-num">500+</span>
                </div>
                <h3>Pengajar Terverifikasi</h3>
                <p>Setiap pengajar melewati proses seleksi ketat untuk memastikan kualitas pembelajaran terbaik bagimu.</p>
            </div>

            <div class="why-card">
                <div class="why-card-top">
                    <div class="why-card-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </div>
                    <span class="why-card-num">100%</span>
                </div>
                <h3>Pembayaran Aman</h3>
                <p>Uangmu terlindungi sepenuhnya. Dana baru diteruskan ke pengajar setelah sesi belajar selesai.</p>
            </div>

            <div class="why-card">
                <div class="why-card-top">
                    <div class="why-card-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <span class="why-card-num">24/7</span>
                </div>
                <h3>Jadwal Fleksibel</h3>
                <p>Belajar kapan saja sesuai jadwalmu. Pengajar kami tersedia di berbagai waktu dan zona.</p>
            </div>

            <div class="why-card">
                <div class="why-card-top">
                    <div class="why-card-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <span class="why-card-num">10K+</span>
                </div>
                <h3>Komunitas Aktif</h3>
                <p>Bergabung dengan ribuan pelajar aktif dan bangun koneksi bersama sesama pebelajar Indonesia.</p>
            </div>

        </div>
    </div>
</div>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• TUTOR CTA â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<div class="tutor-cta-section reveal reveal-up">
    <div class="tutor-cta-inner">
        <div class="tutor-cta-card">
            <div class="tutor-cta-orb tutor-cta-orb-1"></div>
            <div class="tutor-cta-orb tutor-cta-orb-2"></div>

            <div class="tutor-cta-content">
                <div class="tutor-cta-eyebrow">
                    <span class="tutor-cta-eyebrow-dot"></span>
                    Untuk Para Pengajar
                </div>
                <h2>Punya keahlian yang ingin kamu bagikan?</h2>
                <p>Bergabunglah sebagai pengajar di Mentorify dan mulai hasilkan pendapatan dari ilmu yang kamu miliki.</p>
                <div class="tutor-cta-stats">
                    <div class="tutor-cta-stat">
                        <span class="tutor-cta-stat-num">Rp 5jt+</span>
                        <span class="tutor-cta-stat-label">Rata-rata/Bulan</span>
                    </div>
                    <div class="tutor-cta-stat-divider"></div>
                    <div class="tutor-cta-stat">
                        <span class="tutor-cta-stat-num">500+</span>
                        <span class="tutor-cta-stat-label">Pengajar Aktif</span>
                    </div>
                    <div class="tutor-cta-stat-divider"></div>
                    <div class="tutor-cta-stat">
                        <span class="tutor-cta-stat-num">4.9 ★</span>
                        <span class="tutor-cta-stat-label">Rating Rata-rata</span>
                    </div>
                </div>
            </div>

            <div class="tutor-cta-right">
                <a href="{{ route('pengajar') }}" class="tutor-cta-btn">
                    Mulai Mengajar
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
                <p class="tutor-cta-note">Gratis bergabung · Tanpa biaya awal</p>
            </div>
        </div>
    </div>
</div>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• FOOTER â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<footer>
    <div class="container">
        <div class="footer-inner">
            <a href="{{ route('landing') }}" class="footer-logo">
                <img src="{{ asset('images/logo_mentorify.png') }}" alt="Mentorify" style="height:32px; width:32px; object-fit:contain;">
                Mentorify
            </a>
            <div class="footer-links">
                <a href="{{ route('tentang-kami') }}">Tentang Kami</a>
                <a href="{{ route('karier') }}">Karier</a>
                <a href="{{ route('pengajar') }}">Jadi Pengajar</a>
                <a href="#" onclick="openDownloadModal();return false;">Download App</a>
                <a href="{{ route('kebijakan-privasi') }}">Privasi</a>
                <a href="{{ route('syarat-ketentuan') }}">Syarat & Ketentuan</a>
            </div>
            <p class="footer-copy" style="font-size:12px; color:var(--text-dim); width:100%; padding-top:16px; border-top:1px solid var(--border); text-align:center; margin-top:8px;">
                &copy; 2026 Mentorify. Hak cipta dilindungi undang-undang.
            </p>
        </div>
    </div>
</footer>



<script>
    /* â”€â”€ PAGE LOADER â”€â”€ */
    window.addEventListener('load', () => {
        setTimeout(() => {
            document.getElementById('page-loader').classList.add('hidden');
        }, 700);
    });

    /* â”€â”€ NAV SCROLL SHADOW â”€â”€ */
    const nav = document.getElementById('main-nav');
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });

    /* â”€â”€ FAQ TOGGLE â”€â”€ */
    function toggleFaq(btn) {
        const item = btn.closest('.faq-item');
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item.open').forEach(el => el.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
    }

    /* â”€â”€ SCROLL REVEAL â”€â”€ */
    const revealEls = document.querySelectorAll('.reveal, .reveal-stagger');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    revealEls.forEach(el => observer.observe(el));

    /* â”€â”€ SERVICES CAROUSEL â”€â”€ */
    (function () {
        const track   = document.getElementById('carousel-track');
        const btnPrev = document.getElementById('carousel-prev');
        const btnNext = document.getElementById('carousel-next');
        const STEP    = 200; // px per arrow click

        function updateButtons() {
            btnPrev.disabled = track.scrollLeft <= 4;
            btnNext.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
        }

        btnPrev.addEventListener('click', () => {
            track.scrollBy({ left: -STEP, behavior: 'smooth' });
        });

        btnNext.addEventListener('click', () => {
            track.scrollBy({ left: STEP, behavior: 'smooth' });
        });

        track.addEventListener('scroll', updateButtons, { passive: true });
        updateButtons();

        /* Trackpad / touch swipe (native scroll already works, this is for mouse drag) */
        let isDown = false, startX = 0, scrollLeft = 0;

        track.addEventListener('mousedown', (e) => {
            isDown = true;
            track.classList.add('dragging');
            startX = e.pageX - track.offsetLeft;
            scrollLeft = track.scrollLeft;
        });

        document.addEventListener('mouseup', () => {
            isDown = false;
            track.classList.remove('dragging');
        });

        track.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x    = e.pageX - track.offsetLeft;
            const walk = (x - startX) * 1.5;
            track.scrollLeft = scrollLeft - walk;
        });
    })();

    /* â”€â”€ PROFILE DROPDOWN â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    (function () {
        const avatarBtn = document.getElementById('nav-avatar-btn');
        const dropdown  = document.getElementById('profile-dropdown');
    
        if (!avatarBtn || !dropdown) return;
    
        function openDropdown() {
            dropdown.classList.add('open');
            avatarBtn.classList.add('open');
        }
    
        function closeDropdown() {
            dropdown.classList.remove('open');
            avatarBtn.classList.remove('open');
            // Juga tutup submenu bahasa
            const sub = document.getElementById('lang-submenu');
            if (sub) sub.style.display = 'none';
        }
    
        window.toggleDropdown = function (e) {
            e.stopPropagation();
            dropdown.classList.contains('open') ? closeDropdown() : openDropdown();
        };
    
        // Tutup saat klik di luar
        document.addEventListener('click', function (e) {
            if (!dropdown.contains(e.target) && !avatarBtn.contains(e.target)) {
                closeDropdown();
            }
            document.getElementById('nav-lang-dropdown')?.classList.remove('open');
        });
    
        // Tutup saat tekan Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeDropdown();
        });
    
        // Tutup saat scroll lebih dari 10px
        let lastScroll = window.scrollY;
        window.addEventListener('scroll', function () {
            if (Math.abs(window.scrollY - lastScroll) > 10) {
                closeDropdown();
                lastScroll = window.scrollY;
            }
        }, { passive: true });
    })();
    
    /* â”€â”€ LANGUAGE SUBMENU â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    window.toggleLangSubmenu = function (e) {
        e.stopPropagation();
        const sub = document.getElementById('lang-submenu');
        if (!sub) return;
        const isOpen = sub.style.display === 'block';
        sub.style.display = isOpen ? 'none' : 'block';
    };

    window.toggleLangMenu = function (e) {
        e.stopPropagation();
        document.getElementById('nav-lang-dropdown')?.classList.toggle('open');
    };

    document.addEventListener('click', function () {
        document.getElementById('nav-lang-dropdown')?.classList.remove('open');
    });

    // Sync badge bahasa dengan sesi aktif
    (function () {
        const badge = document.getElementById('current-lang-badge');
        if (!badge) return;
        // Ambil dari cookie/session via data attribute jika perlu
        // Untuk sekarang kita deteksi dari URL yang aktif
        const locale = document.documentElement.lang || 'id';
        badge.textContent = locale.toUpperCase();
    })();
</script>

{{-- ══ AUTH MODAL ══════════════════════════════════════════════════════════ --}}
<div class="auth-modal-overlay" id="auth-modal" onclick="if(event.target===this)closeAuthModal()">

    {{-- blobs --}}
    <div class="auth-blob-wrap">
        <div class="auth-blob auth-blob-1"></div>
        <div class="auth-blob auth-blob-2"></div>
        <div class="auth-blob auth-blob-3"></div>
    </div>

    <div class="auth-card">
        <button class="auth-close" onclick="closeAuthModal()" aria-label="Tutup">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        {{-- ── PANEL LOGIN ──────────────────────────────────────────────── --}}
        <div class="auth-panel" id="panel-login">
            <div class="auth-icon-box">
                <svg width="26" height="26" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h2 class="auth-title">{{ __('Welcome') }}</h2>
            <p class="auth-subtitle">{{ __('Enter your credentials to access your account') }}</p>

            @if($errors->any() && !old('name'))
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;font-size:13px;color:#dc2626;margin-bottom:16px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="auth-field">
                    <div class="auth-field-header">
                        <label class="auth-label" for="login_email">{{ __('Email Address') }}</label>
                    </div>
                    <input class="auth-input {{ $errors->has('email') && !old('name') ? 'is-error' : '' }}"
                        id="login_email" name="email" type="email"
                        value="{{ old('email') }}" required autofocus>
                </div>
                <div class="auth-field">
                    <div class="auth-field-header">
                        <label class="auth-label" for="login_password">{{ __('Password') }}</label>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="auth-forgot">{{ __('Forget Password') }}?</a>
                        @endif
                    </div>
                    <input class="auth-input {{ $errors->has('password') && !old('name') ? 'is-error' : '' }}"
                        id="login_password" name="password" type="password" required>
                </div>
                <button type="submit" class="auth-submit">{{ __('Sign In') }}</button>
            </form>

            <div class="auth-divider">
                <div class="auth-divider-line"></div>
                <span class="auth-divider-text">{{ __('Or Continue With') }}</span>
                <div class="auth-divider-line"></div>
            </div>

            <a href="{{ route('auth.google') }}" class="auth-google">
                <svg width="18" height="18" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                Google
            </a>

            <p class="auth-footer">
                {{ __("Don't have an account?") }}
                <a href="#" onclick="switchAuthPanel('register');return false;">{{ __('Create an account') }}</a>
            </p>
        </div>

        {{-- ── PANEL REGISTER ───────────────────────────────────────────── --}}
        <div class="auth-panel" id="panel-register">
            <div class="auth-icon-box">
                <svg width="26" height="26" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </div>
            <h2 class="auth-title">{{ __('Create an account') }}</h2>
            <p class="auth-subtitle">{{ __('Join Mentorify to start your learning journey') }}</p>

            @if($errors->any() && old('name'))
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;font-size:13px;color:#dc2626;margin-bottom:16px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="auth-fields-grid">
                    <div class="auth-field">
                        <label class="auth-label" for="reg_name">{{ __('Full Name') }}</label>
                        <input class="auth-input {{ $errors->has('name') ? 'is-error' : '' }}"
                            id="reg_name" name="name" type="text"
                            value="{{ old('name') }}" required placeholder="Nama lengkap">
                        @error('name')<p class="auth-field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="auth-field">
                        <label class="auth-label" for="reg_email">{{ __('Email Address') }}</label>
                        <input class="auth-input {{ $errors->has('email') && old('name') ? 'is-error' : '' }}"
                            id="reg_email" name="email" type="email"
                            value="{{ old('email') }}" required placeholder="email@contoh.com">
                        @error('email')<p class="auth-field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="auth-field">
                        <label class="auth-label" for="reg_password">{{ __('Password') }}</label>
                        <input class="auth-input {{ $errors->has('password') && old('name') ? 'is-error' : '' }}"
                            id="reg_password" name="password" type="password" required placeholder="••••••••">
                        @error('password')<p class="auth-field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="auth-field">
                        <label class="auth-label" for="reg_password_confirmation">{{ __('Confirm Password') }}</label>
                        <input class="auth-input"
                            id="reg_password_confirmation" name="password_confirmation" type="password" required placeholder="••••••••">
                    </div>
                </div>
                <button type="submit" class="auth-submit">{{ __('Sign Up') }}</button>
            </form>

            <div class="auth-divider">
                <div class="auth-divider-line"></div>
                <span class="auth-divider-text">{{ __('Or Continue With') }}</span>
                <div class="auth-divider-line"></div>
            </div>

            <a href="{{ route('auth.google') }}" class="auth-google">
                <svg width="18" height="18" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                Google
            </a>

            <p class="auth-footer">
                {{ __('Already have an account') }}?
                <a href="#" onclick="switchAuthPanel('login');return false;">{{ __('Sign In') }}</a>
            </p>
        </div>

        {{-- ── PANEL OTP ── --}}
        <div class="auth-panel" id="panel-otp">
            <div class="auth-icon-box">
                <svg width="26" height="26" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8 19.79 19.79 0 0118.1 16.42 2 2 0 0122 16.92z"/><path d="M14.05 2a9 9 0 018 7.94"/><path d="M14.05 6A5 5 0 0118 10"/></svg>
            </div>
            <h2 class="auth-title">Verifikasi Email</h2>
            <p class="auth-subtitle">Masukkan kode 6 digit yang dikirim ke</p>
            <p class="otp-email-hint"><strong id="otp-target-email"></strong></p>

            <div class="otp-digits" id="otp-digits">
                <input class="otp-digit" type="text" inputmode="numeric" maxlength="1" data-index="0">
                <input class="otp-digit" type="text" inputmode="numeric" maxlength="1" data-index="1">
                <input class="otp-digit" type="text" inputmode="numeric" maxlength="1" data-index="2">
                <input class="otp-digit" type="text" inputmode="numeric" maxlength="1" data-index="3">
                <input class="otp-digit" type="text" inputmode="numeric" maxlength="1" data-index="4">
                <input class="otp-digit" type="text" inputmode="numeric" maxlength="1" data-index="5">
            </div>
            <p class="otp-error" id="otp-error"></p>

            <button type="button" class="auth-submit" id="btn-verify-otp" onclick="submitOtp()">Verifikasi</button>

            <div class="otp-resend">
                Tidak menerima kode?
                <button type="button" id="btn-resend-otp" onclick="resendOtp()">Kirim ulang</button>
            </div>
        </div>

    </div>
</div>

{{-- ══ DOWNLOAD APP MODAL ═══════════════════════════════════════════════════ --}}
<div class="auth-modal-overlay" id="download-modal" onclick="if(event.target===this)closeDownloadModal()">
    <div class="auth-blob-wrap">
        <div class="auth-blob auth-blob-1"></div>
        <div class="auth-blob auth-blob-2"></div>
        <div class="auth-blob auth-blob-3"></div>
    </div>
    <div class="auth-card" style="max-width:400px;">
        <button class="auth-close" onclick="closeDownloadModal()" aria-label="Tutup">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="auth-icon-box" style="background:#7C3AED;">
            <svg width="26" height="26" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        </div>
        <h2 class="auth-title">Download App</h2>
        <p class="auth-subtitle">Download aplikasi Mentorify sekarang dan akses semua fitur di mana saja.</p>

        <div style="display:flex;justify-content:center;margin-bottom:20px;">
            <img src="{{ asset('images/qr-app.png') }}" alt="QR Code" style="width:180px;height:180px;border-radius:16px;border:2px solid #f3f0ff;box-shadow:0 4px 16px rgba(0,0,0,0.08);">
        </div>

        <a href="https://bit.ly/4vvwCE9" target="_blank" rel="noopener noreferrer" class="auth-submit" style="display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;">
            <svg width="18" height="18" fill="#fff" viewBox="0 0 24 24"><path d="M3 20.5v-17c0-.8.7-1.5 1.5-1.5h8.5v20H4.5c-.8 0-1.5-.7-1.5-1.5z"/><path d="M13 2h6.5c.8 0 1.5.7 1.5 1.5v17c0 .8-.7 1.5-1.5 1.5H13V2z"/><circle cx="7.5" cy="17.5" r="1.5" fill="#fff"/></svg>
            Download APK
        </a>
        <p class="auth-footer" style="margin-top:10px;font-size:12px;">
            Scan QR atau klik tombol di atas
        </p>
    </div>
</div>

<script>
    const authCard = document.querySelector('.auth-card');

    function openAuthModal(panel) {
        switchAuthPanel(panel || 'login');
        document.getElementById('auth-modal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeAuthModal() {
        document.getElementById('auth-modal').classList.remove('open');
        document.body.style.overflow = '';
    }

    function openDownloadModal() {
        document.getElementById('download-modal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeDownloadModal() {
        document.getElementById('download-modal').classList.remove('open');
        document.body.style.overflow = '';
    }
    function switchAuthPanel(panel) {
        document.querySelectorAll('.auth-panel').forEach(p => p.classList.remove('active'));
        document.getElementById('panel-' + panel).classList.add('active');
        authCard.classList.toggle('auth-card--wide', panel === 'register');
    }

    /* ── Register via AJAX ── */
    document.getElementById('panel-register').querySelector('form')
        .addEventListener('submit', async function(e) {
            e.preventDefault();
            const form   = e.target;
            const btn    = form.querySelector('button[type=submit]');
            const errBox = form.querySelector('[data-reg-error]');
            btn.disabled = true;
            btn.textContent = 'Memproses...';
            if (errBox) errBox.style.display = 'none';

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                    body: new FormData(form),
                });
                const data = await res.json();
                if (res.ok && data.status === 'otp_sent') {
                    document.getElementById('otp-target-email').textContent = data.email;
                    document.querySelectorAll('.otp-digit').forEach(i => { i.value=''; i.classList.remove('is-error'); });
                    document.getElementById('otp-error').textContent = '';
                    switchAuthPanel('otp');
                    document.querySelectorAll('.otp-digit')[0].focus();
                } else {
                    showRegisterError(data.message || Object.values(data.errors || {})[0]?.[0] || 'Terjadi kesalahan.');
                }
            } catch {
                showRegisterError('Gagal terhubung ke server.');
            } finally {
                btn.disabled = false;
                btn.textContent = '{{ __("Sign Up") }}';
            }
        });

    function showRegisterError(msg) {
        let box = document.querySelector('#panel-register [data-reg-error]');
        if (!box) {
            box = document.createElement('div');
            box.setAttribute('data-reg-error','');
            box.style.cssText = 'background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;font-size:13px;color:#dc2626;margin-bottom:16px;';
            document.querySelector('#panel-register form').prepend(box);
        }
        box.textContent = msg;
        box.style.display = '';
    }

    /* ── OTP digit inputs auto-advance ── */
    document.querySelectorAll('.otp-digit').forEach(function(input, idx, inputs) {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/\D/, '');
            if (this.value && idx < inputs.length - 1) inputs[idx + 1].focus();
        });
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && !this.value && idx > 0) inputs[idx - 1].focus();
        });
        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const digits = (e.clipboardData.getData('text').replace(/\D/g, '')).slice(0, 6);
            digits.split('').forEach(function(d, i) { if (inputs[i]) inputs[i].value = d; });
            if (inputs[Math.min(digits.length, 5)]) inputs[Math.min(digits.length, 5)].focus();
        });
    });

    async function submitOtp() {
        const code  = Array.from(document.querySelectorAll('.otp-digit')).map(i => i.value).join('');
        const errEl = document.getElementById('otp-error');
        const btn   = document.getElementById('btn-verify-otp');
        errEl.textContent = '';
        document.querySelectorAll('.otp-digit').forEach(i => i.classList.remove('is-error'));

        if (code.length < 6) { errEl.textContent = 'Masukkan semua 6 digit kode.'; return; }

        btn.disabled = true;
        btn.textContent = 'Memverifikasi...';

        try {
            const res = await fetch('{{ route("otp.check") }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({ otp_code: code }),
            });
            const data = await res.json();
            if (res.ok && data.status === 'verified') {
                switchAuthPanel('login');
                let successBox = document.getElementById('login-success-msg');
                if (!successBox) {
                    successBox = document.createElement('div');
                    successBox.id = 'login-success-msg';
                    successBox.style.cssText = 'background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:10px 14px;font-size:13px;color:#16a34a;margin-bottom:16px;';
                    document.querySelector('#panel-login form').prepend(successBox);
                }
                successBox.textContent = 'Akun berhasil dibuat! Silakan masuk.';
                successBox.style.display = '';
            } else {
                errEl.textContent = data.message || 'Kode OTP salah.';
                document.querySelectorAll('.otp-digit').forEach(i => i.classList.add('is-error'));
            }
        } catch {
            errEl.textContent = 'Gagal terhubung ke server.';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Verifikasi';
        }
    }

    async function resendOtp() {
        const btn = document.getElementById('btn-resend-otp');
        btn.disabled = true;
        document.getElementById('otp-error').textContent = '';
        try {
            const res = await fetch('{{ route("otp.resend") }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: '{}',
            });
            const data = await res.json();
            if (res.ok) {
                document.getElementById('otp-error').style.color = '#16a34a';
                document.getElementById('otp-error').textContent = 'Kode baru telah dikirim.';
                setTimeout(() => { document.getElementById('otp-error').textContent = ''; document.getElementById('otp-error').style.color = ''; }, 3000);
                let secs = 30;
                const interval = setInterval(() => {
                    btn.textContent = 'Kirim ulang (' + secs + 's)';
                    if (--secs < 0) { clearInterval(interval); btn.textContent = 'Kirim ulang'; btn.disabled = false; }
                }, 1000);
            } else {
                document.getElementById('otp-error').textContent = data.message || 'Gagal mengirim ulang kode.';
                btn.disabled = false;
            }
        } catch {
            document.getElementById('otp-error').textContent = 'Gagal terhubung ke server.';
            btn.disabled = false;
        }
    }

    // Auto-open jika ada error validasi setelah submit
    (function () {
        @if($errors->any())
            @if(old('name'))
                openAuthModal('register');
            @else
                openAuthModal('login');
            @endif
        @endif
    })();

    // Tutup dengan Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeAuthModal();
    });
</script>

<script>
(function () {
    const input    = document.getElementById('hero-search-input');
    const dropdown = document.getElementById('search-dropdown');
    const btn      = document.getElementById('hero-search-btn');
    let debounce, activeIdx = -1;

    function navigate(slug) { window.location.href = '/materi/' + slug; }

    function getItems() { return dropdown.querySelectorAll('.search-item'); }

    function setActive(idx) {
        const items = getItems();
        const isDark = document.documentElement.classList.contains('dark');
        items.forEach(el => {
            el.style.background = 'transparent';
            el.removeAttribute('aria-selected');
        });
        if (idx < 0 || idx >= items.length) { activeIdx = -1; return; }
        activeIdx = idx;
        items[idx].style.background = isDark ? 'rgba(176,136,222,0.12)' : '#f5f3ff';
        items[idx].setAttribute('aria-selected', 'true');
        items[idx].scrollIntoView({ block: 'nearest' });
    }

    function renderDropdown(items) {
        activeIdx = -1;
        if (!items.length) {
            dropdown.innerHTML = '<div class="search-no-result" style="padding:16px 18px; color:#9ca3af; font-size:13px;">Tidak ada hasil ditemukan</div>';
            dropdown.style.display = 'block';
            return;
        }
        dropdown.innerHTML = items.map(item => `
            <div class="search-item" data-slug="${item.slug}" role="option"
                 style="display:flex; align-items:center; gap:12px; padding:12px 18px; cursor:pointer; transition:background .12s;">
                <span style="font-size:22px; line-height:1;">${item.emoji}</span>
                <div>
                    <div class="search-item-name">${item.name}</div>
                    ${item.category ? `<div class="search-item-cat">${item.category}</div>` : ''}
                </div>
                <svg style="margin-left:auto; color:#c4b5fd;" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
        `).join('');
        dropdown.style.display = 'block';

        getItems().forEach(el => {
            el.addEventListener('click', () => navigate(el.dataset.slug));
            el.addEventListener('mouseenter', () => {
                activeIdx = Array.from(getItems()).indexOf(el);
                setActive(activeIdx);
            });
        });
    }

    function doSearch(q) {
        if (!q.trim()) { dropdown.style.display = 'none'; activeIdx = -1; return; }
        fetch('/materi/search?q=' + encodeURIComponent(q))
            .then(r => r.json())
            .then(renderDropdown)
            .catch(() => { dropdown.style.display = 'none'; });
    }

    input.addEventListener('input', function () {
        clearTimeout(debounce);
        activeIdx = -1;
        debounce = setTimeout(() => doSearch(this.value), 250);
    });

    input.addEventListener('keydown', function (e) {
        const items = getItems();
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            setActive(activeIdx < items.length - 1 ? activeIdx + 1 : 0);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            setActive(activeIdx > 0 ? activeIdx - 1 : items.length - 1);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (activeIdx >= 0 && items[activeIdx]) {
                navigate(items[activeIdx].dataset.slug);
            } else if (items.length) {
                navigate(items[0].dataset.slug);
            } else if (this.value.trim()) {
                doSearch(this.value);
            }
        } else if (e.key === 'Escape') {
            dropdown.style.display = 'none';
            activeIdx = -1;
        }
    });

    btn.addEventListener('click', function () {
        const items = getItems();
        if (activeIdx >= 0 && items[activeIdx]) { navigate(items[activeIdx].dataset.slug); return; }
        if (items.length) { navigate(items[0].dataset.slug); return; }
        if (input.value.trim()) doSearch(input.value);
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.hero-search-wrapper')) { dropdown.style.display = 'none'; activeIdx = -1; }
    });
})();
</script>

<script>
// ── Floating particles ──────────────────────────────────
(function () {
    const container = document.getElementById('hero-particles');
    if (!container) return;
    for (let i = 0; i < 28; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        const size = Math.random() * 3 + 1.5;
        p.style.cssText = `
            width:${size}px; height:${size}px;
            left:${Math.random() * 100}%;
            animation-duration:${Math.random() * 15 + 10}s;
            animation-delay:${Math.random() * 12}s;
            opacity:${Math.random() * 0.5 + 0.2};
        `;
        container.appendChild(p);
    }
})();

// ── Typewriter effect ───────────────────────────────────
(function () {
    const el = document.getElementById('typewriter-el');
    if (!el) return;
    const words = ['Matematika', 'Fisika', 'Python', 'Bahasa Inggris', 'Kalkulus', 'Flutter', 'Kimia', 'Biologi', 'UI/UX Design', 'Akuntansi'];
    let wi = 0, ci = 0, deleting = false;

    function tick() {
        const word = words[wi];
        if (!deleting) {
            el.textContent = word.slice(0, ++ci);
            if (ci === word.length) { deleting = true; setTimeout(tick, 1800); return; }
        } else {
            el.textContent = word.slice(0, --ci);
            if (ci === 0) { deleting = false; wi = (wi + 1) % words.length; setTimeout(tick, 400); return; }
        }
        setTimeout(tick, deleting ? 60 : 90);
    }
    setTimeout(tick, 1200);
})();

// ── Counter animation ───────────────────────────────────
(function () {
    const els = document.querySelectorAll('.hero-stat-num[data-target]');
    if (!els.length) return;

    const run = (el) => {
        const target   = parseInt(el.dataset.target);
        const suffix   = el.dataset.suffix || '';
        const decimal  = el.dataset.decimal === 'true';
        const dur      = 1800;
        const start    = performance.now();

        function step(now) {
            const t   = Math.min((now - start) / dur, 1);
            const ease = 1 - Math.pow(1 - t, 3);
            const val  = target * ease;
            el.textContent = decimal
                ? (val / 10).toFixed(1) + suffix
                : Math.floor(val).toLocaleString('id') + suffix;
            if (t < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    };

    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) { run(e.target); obs.unobserve(e.target); } });
    }, { threshold: 0.5 });

    els.forEach(el => obs.observe(el));
})();
</script>

<script>
function toggleTheme() {
    var isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('mentorify-theme', isDark ? 'dark' : 'light');
}
</script>

</body>
</html>