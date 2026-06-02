<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jadi Pengajar | Mentorify</title>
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
            --accent: #B088DE;
            --accent-dark: #9B6FCC;
            --accent-light: rgba(176,136,222,0.12);
            --green: #B088DE;
            --radius: 12px;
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

        html:not(.dark) {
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
        }

        /* Hero: dark mode (default) → light mode overrides */
        html:not(.dark) .hero-section { background: linear-gradient(160deg,#f5f0fd 0%,#ffffff 45%,#f8f0ff 100%) !important; }
        html:not(.dark) .hero-bg-mesh { filter: none; opacity: 0.5; }
        html:not(.dark) .hero-orb-1 { background: radial-gradient(circle,rgba(176,136,222,0.18) 0%,transparent 70%); filter: blur(70px); }
        html:not(.dark) .hero-orb-2 { background: radial-gradient(circle,rgba(99,102,241,0.12) 0%,transparent 70%); }
        html:not(.dark) .hero-orb-3 { background: radial-gradient(circle,rgba(59,130,246,0.08) 0%,transparent 70%); }
        html:not(.dark) .hero-h1 { color: #0a0a0a; }
        html:not(.dark) .hero-gradient-text { background: linear-gradient(135deg,#7c3aed 0%,#9B6FCC 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; filter:drop-shadow(0 0 16px rgba(124,58,237,0.25)); }
        html:not(.dark) .hero-sub { color: rgba(0,0,0,0.55); }
        html:not(.dark) .hero-badge { background:rgba(176,136,222,0.1); border-color:rgba(176,136,222,0.25); color:#7c3aed; }
        html:not(.dark) .hero-stat-card { background:rgba(0,0,0,0.03); border-color:rgba(0,0,0,0.08); }
        html:not(.dark) .stat-number { background:linear-gradient(135deg,#7c3aed,#9B6FCC); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        html:not(.dark) .stat-label { color:rgba(0,0,0,0.45); }
        html:not(.dark) .hero-stat-divider { background:rgba(0,0,0,0.08); }
        html:not(.dark) .btn-outline { background:rgba(0,0,0,0.05); color:rgba(0,0,0,0.72); border-color:rgba(0,0,0,0.14); }
        html:not(.dark) .btn-outline:hover { background:rgba(0,0,0,0.09); color:#0a0a0a; }

        /* ── Light mode: dropdown & nav eksplisit ── */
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
        html:not(.dark) .dd-item-badge.gray { background: #f3f4f6 !important; color: #6b7280 !important; }
        html:not(.dark) .nav-lang-dropdown { background: #ffffff !important; border-color: rgba(0,0,0,0.08) !important; box-shadow: 0 8px 28px rgba(0,0,0,0.12); }
        html:not(.dark) .nav-lang-option { color: #0a0a0a !important; }
        html:not(.dark) .nav-lang-option:hover { background: rgba(0,0,0,0.04) !important; }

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
            box-shadow: 0 4px 28px rgba(0,0,0,0.3), inset 0 1px 0 rgba(255,255,255,0.06);
            transition: background 0.3s, box-shadow 0.3s, border-color 0.3s;
        }

        nav.scrolled {
            background: var(--nav-bg-scrolled);
            border-color: var(--nav-border-scrolled);
            box-shadow: 0 8px 40px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.07);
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

        .nav-cta-green {
            background: linear-gradient(135deg, #B088DE, #9166cc) !important;
            color: #fff !important;
            padding: 7px 18px !important;
            border-radius: 9px;
            font-size: 13px !important;
            font-weight: 600;
            transition: box-shadow 0.2s, transform 0.15s !important;
            border: none;
        }

        .nav-cta-green:hover {
            background: linear-gradient(135deg, #c49be8, #a87fd6) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 18px rgba(176,136,222,0.45) !important;
        }

        .nav-avatar {
            width: 32px; height: 32px;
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
        }

        .nav-avatar:hover {
            transform: scale(1.08);
            border-color: rgba(176,136,222,0.65);
            background: rgba(176,136,222,0.22);
        }

        /* â”€â”€ LAYOUT â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* â”€â”€ HERO â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .hero-section {
            position: relative;
            background: #09090b;
            padding: 140px 24px 100px;
            text-align: center;
            overflow: hidden;
            isolation: isolate;
        }

        /* Grid mesh */
        .hero-bg-mesh {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(176,136,222,0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(176,136,222,0.07) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, black 20%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, black 20%, transparent 100%);
            animation: meshDrift 18s ease-in-out infinite alternate;
            pointer-events: none;
        }

        @keyframes meshDrift {
            from { transform: translateY(0px); }
            to   { transform: translateY(-20px); }
        }

        /* Aurora orbs */
        .hero-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(90px);
            pointer-events: none;
        }

        .hero-orb-1 {
            width: 640px; height: 640px;
            background: radial-gradient(circle, rgba(176,136,222,0.32) 0%, transparent 70%);
            top: -260px; left: 50%;
            transform: translateX(-50%);
            animation: orbFloat1 9s ease-in-out infinite alternate;
        }

        .hero-orb-2 {
            width: 420px; height: 420px;
            background: radial-gradient(circle, rgba(99,102,241,0.22) 0%, transparent 70%);
            bottom: -120px; right: -80px;
            animation: orbFloat2 11s ease-in-out infinite alternate;
        }

        .hero-orb-3 {
            width: 320px; height: 320px;
            background: radial-gradient(circle, rgba(59,130,246,0.16) 0%, transparent 70%);
            top: 60%; left: -60px;
            animation: orbFloat3 13s ease-in-out infinite alternate;
        }

        @keyframes orbFloat1 {
            from { transform: translateX(-50%) translateY(0) scale(1); }
            to   { transform: translateX(-50%) translateY(-28px) scale(1.08); }
        }
        @keyframes orbFloat2 {
            from { transform: translate(0,0) scale(1); }
            to   { transform: translate(-18px,-24px) scale(1.1); }
        }
        @keyframes orbFloat3 {
            from { transform: translate(0,0); }
            to   { transform: translate(16px,-18px); }
        }

        /* Hero inner */
        .hero-inner {
            position: relative;
            z-index: 2;
            max-width: 820px;
            margin: 0 auto;
        }

        /* Glowing badge */
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(176,136,222,0.1);
            border: 1px solid rgba(176,136,222,0.28);
            border-radius: 999px;
            padding: 6px 18px 6px 10px;
            font-size: 13px;
            font-weight: 600;
            color: #c4a0f0;
            letter-spacing: 0.04em;
            margin-bottom: 28px;
            opacity: 0;
            animation: fadeUp 0.7s 0.1s ease forwards;
            backdrop-filter: blur(8px);
        }

        .hero-badge-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #B088DE;
            box-shadow: 0 0 8px #B088DE;
            animation: badgePulse 2s ease-in-out infinite;
            flex-shrink: 0;
        }

        @keyframes badgePulse {
            0%, 100% { box-shadow: 0 0 6px rgba(176,136,222,0.8); }
            50%       { box-shadow: 0 0 16px rgba(196,160,240,1), 0 0 32px rgba(176,136,222,0.4); }
        }

        .hero-h1 {
            font-size: clamp(42px, 7vw, 74px);
            font-weight: 800;
            letter-spacing: -0.04em;
            line-height: 1.05;
            color: #ffffff;
            margin-bottom: 24px;
            opacity: 0;
            animation: fadeUp 0.7s 0.22s ease forwards;
        }

        .hero-gradient-text {
            background: linear-gradient(135deg, #e9d5ff 0%, #c084fc 40%, #a78bfa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 0 24px rgba(167,139,250,0.45));
        }

        .hero-sub {
            font-size: 17px;
            color: rgba(255,255,255,0.5);
            max-width: 520px;
            margin: 0 auto 36px;
            line-height: 1.75;
            opacity: 0;
            animation: fadeUp 0.7s 0.34s ease forwards;
        }

        .hero-cta {
            opacity: 0;
            animation: fadeUp 0.7s 0.44s ease forwards;
            margin-bottom: 64px;
        }

        .btn-green {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #B088DE, #9B6FCC);
            color: #fff;
            padding: 14px 28px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.15s, box-shadow 0.25s;
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .btn-green::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.2s;
        }

        .btn-green:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(176,136,222,0.5), 0 0 0 1px rgba(176,136,222,0.3);
        }

        .btn-green:hover::before { opacity: 1; }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.06);
            color: rgba(255,255,255,0.72);
            padding: 14px 28px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.14);
            transition: background 0.2s, transform 0.15s, border-color 0.2s, color 0.2s;
            cursor: pointer;
            backdrop-filter: blur(8px);
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.28);
            transform: translateY(-2px);
            color: #fff;
        }

        /* Hero stats */
        .hero-stats {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            opacity: 0;
            animation: fadeUp 0.7s 0.56s ease forwards;
        }

        .hero-stat-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.09);
            border-radius: 16px;
            padding: 16px 24px;
            text-align: center;
            backdrop-filter: blur(12px);
            transition: border-color 0.3s, background 0.3s;
            animation: statFloat var(--dur, 5s) ease-in-out infinite var(--del, 0s) alternate;
        }

        .hero-stat-card:hover {
            border-color: rgba(176,136,222,0.35);
            background: rgba(176,136,222,0.07);
        }

        @keyframes statFloat {
            from { transform: translateY(0); }
            to   { transform: translateY(-7px); }
        }

        .stat-number {
            display: block;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #f3e8ff, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-label {
            display: block;
            font-size: 12px;
            color: rgba(255,255,255,0.38);
            font-weight: 500;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .hero-stat-divider {
            width: 1px;
            height: 40px;
            background: rgba(255,255,255,0.08);
            flex-shrink: 0;
        }

        @media (max-width: 600px) {
            .hero-stat-divider { display: none; }
            .hero-stats { gap: 10px; }
        }

        /* â”€â”€ FEATURES GRID â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .features-section {
            padding: 80px 0;
            background: var(--bg);
        }

        .features-heading {
            font-size: clamp(26px, 4vw, 40px);
            font-weight: 700;
            letter-spacing: -0.03em;
            color: var(--text);
            margin-bottom: 40px;
            line-height: 1.2;
        }

        /* Bento grid layout matching the image */
        .bento-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 0.9fr;
            grid-template-rows: auto auto;
            gap: 14px;
        }

        .bento-card {
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid var(--border);
            background: var(--surface);
            display: flex;
            flex-direction: column;
            transition: transform 0.22s, box-shadow 0.22s;
            cursor: default;
        }

        .bento-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.09);
        }

        /* Card 1 - EARN - col 1, spans 1 row */
        .bento-c1 { grid-column: 1; grid-row: 1; }
        /* Card 2 - CONNECT - col 2 */
        .bento-c2 { grid-column: 2; grid-row: 1; }
        /* Card 3 - CONTROL - col 3 */
        .bento-c3 { grid-column: 3; grid-row: 1; }
        /* Card 4 - OPTIMIZE - col 1, row 2 */
        .bento-c4 { grid-column: 1; grid-row: 2; }
        /* Card 5 - SECURE - col 2, row 2 */
        .bento-c5 { grid-column: 2; grid-row: 2; }
        /* Card 6 - SUPPORT - col 3, row 2, wider */
        .bento-c6 { grid-column: 3; grid-row: 2; }

        .bento-media {
            flex: 1;
            overflow: hidden;
            position: relative;
            min-height: 180px;
        }

        .bento-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }

        .bento-card:hover .bento-media img { transform: scale(1.04); }

        .bento-media-ui {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            min-height: 180px;
            background: var(--surface2);
        }

        .bento-body {
            padding: 18px 20px 20px;
        }

        .bento-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 6px;
        }

        .bento-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            line-height: 1.3;
            letter-spacing: -0.01em;
        }

        .bento-desc {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 6px;
            line-height: 1.55;
        }

        .features-cta {
            display: flex;
            justify-content: center;
            margin-top: 32px;
        }

        /* Inline UI illustrations */
        .ui-chat {
            background: var(--bg);
            border-radius: 12px;
            padding: 14px;
            width: 100%;
            max-width: 220px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid var(--border);
        }

        .ui-chat-row {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            margin-bottom: 10px;
        }

        .ui-chat-row:last-child { margin-bottom: 0; justify-content: flex-end; }

        .ui-avatar-sm {
            width: 24px; height: 24px;
            border-radius: 50%;
            background: linear-gradient(135deg, #B088DE, #9B6FCC);
            flex-shrink: 0;
        }

        .ui-bubble {
            padding: 8px 10px;
            border-radius: 10px;
            font-size: 11px;
            line-height: 1.4;
            max-width: 140px;
        }

        .ui-bubble.recv {
            background: var(--surface2);
            color: var(--text);
            border-bottom-left-radius: 2px;
        }

        .ui-bubble.sent {
            background: var(--accent);
            color: #fff;
            border-bottom-right-radius: 2px;
        }

        /* Toggle UI for CONTROL */
        .ui-toggle-card {
            background: var(--bg);
            border-radius: 14px;
            padding: 16px;
            width: 100%;
            max-width: 200px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid var(--border);
        }

        .ui-toggle-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .ui-toggle-row:last-child { margin-bottom: 0; }

        .ui-toggle-label {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .ui-toggle {
            width: 32px; height: 18px;
            border-radius: 999px;
            position: relative;
            cursor: pointer;
        }

        .ui-toggle.on { background: var(--accent); }
        .ui-toggle.off { background: var(--surface2); }

        .ui-toggle::after {
            content: '';
            position: absolute;
            top: 3px;
            width: 12px; height: 12px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,0.2);
            transition: left 0.2s;
        }

        .ui-toggle.on::after { left: 17px; }
        .ui-toggle.off::after { left: 3px; }

        /* Coin illustration */
        .ui-coin {
            width: 80px; height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f6d365, #fda085);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            box-shadow: 0 8px 32px rgba(253,160,133,0.4);
            animation: coinFloat 3s ease-in-out infinite;
        }

        @keyframes coinFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .ui-badge {
            width: 90px; height: 90px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 32px rgba(102,126,234,0.35);
            animation: badgeSpin 8s linear infinite;
        }

        @keyframes badgeSpin {
            0% { box-shadow: 0 8px 32px rgba(102,126,234,0.35); }
            50% { box-shadow: 0 12px 40px rgba(118,75,162,0.5); }
            100% { box-shadow: 0 8px 32px rgba(102,126,234,0.35); }
        }

        /* â”€â”€ OPPORTUNITIES â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .opps-section {
            padding: 80px 0;
            background: var(--surface);
            border-top: 1px solid var(--border);
        }

        .opps-heading {
            font-size: clamp(26px, 4vw, 40px);
            font-weight: 800;
            letter-spacing: -0.04em;
            line-height: 1.15;
            color: var(--text);
            margin-bottom: 32px;
        }

        /* Category tabs */
        .tabs-wrapper {
            position: relative;
            margin-bottom: 28px;
            border-bottom: 1.5px solid var(--border);
        }

        .tabs-row {
            display: flex;
            gap: 0;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .tabs-row::-webkit-scrollbar { display: none; }

        .tab-btn {
            flex-shrink: 0;
            padding: 10px 18px 12px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-muted);
            background: none;
            border: none;
            border-bottom: 2.5px solid transparent;
            cursor: pointer;
            font-family: inherit;
            margin-bottom: -1.5px;
            transition: color 0.18s, border-color 0.18s;
            white-space: nowrap;
        }

        .tab-btn:hover { color: var(--text); }

        .tab-btn.active {
            color: var(--text);
            font-weight: 700;
            border-bottom-color: var(--text);
        }

        /* Tab panels */
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        /* Opportunity cards */
        .opp-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .opp-card {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 20px;
            cursor: pointer;
            transition: box-shadow 0.2s, transform 0.2s, border-color 0.2s;
        }

        .opp-card:hover {
            box-shadow: 0 8px 28px rgba(0,0,0,0.09);
            transform: translateY(-3px);
            border-color: var(--border-strong);
        }

        .opp-card-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 10px;
            line-height: 1.35;
        }

        .opp-card-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .opp-avatars {
            display: flex;
        }

        .opp-avatars img {
            width: 22px; height: 22px;
            border-radius: 50%;
            border: 2px solid #fff;
            margin-left: -5px;
            object-fit: cover;
        }

        .opp-avatars img:first-child { margin-left: 0; }

        .opp-meta-text {
            font-size: 12px;
            color: var(--text-dim);
        }

        .opp-price {
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
        }

        .opp-desc {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.55;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .opps-discover {
            display: flex;
            justify-content: center;
            margin-top: 32px;
        }

        /* â”€â”€ TESTIMONIAL â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .testi-section {
            padding: 80px 0;
            background: var(--bg);
        }

        .testi-heading {
            font-size: clamp(22px, 3.5vw, 34px);
            font-weight: 700;
            letter-spacing: -0.03em;
            color: var(--text);
            margin-bottom: 36px;
        }

        .testi-slider {
            position: relative;
            overflow: hidden;
        }

        .testi-track {
            display: flex;
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .testi-card {
            min-width: 100%;
            display: grid;
            grid-template-columns: 300px 1fr;
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            background: var(--surface);
        }

        .testi-photo {
            position: relative;
            overflow: hidden;
        }

        .testi-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .testi-content {
            padding: 44px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .testi-profession {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 8px;
        }

        .testi-name {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text);
            margin-bottom: 16px;
        }

        .testi-quote {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .testi-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--accent-light);
            border: 1px solid rgba(29,191,115,0.2);
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 600;
            color: var(--accent-dark);
            margin-bottom: 16px;
            width: fit-content;
        }

        .testi-badge svg { color: var(--accent); }

        .testi-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .testi-stars { color: #f59e0b; letter-spacing: 1px; }

        .testi-nav {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 24px;
        }

        .testi-btn {
            width: 40px; height: 40px;
            border-radius: 50%;
            border: 1.5px solid var(--border-strong);
            background: var(--bg);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.18s, border-color 0.18s;
        }

        .testi-btn:hover {
            background: var(--text);
            border-color: var(--text);
            color: #fff;
        }

        .testi-dots {
            display: flex;
            gap: 6px;
        }

        .testi-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--border-strong);
            cursor: pointer;
            transition: background 0.2s, width 0.2s;
        }

        .testi-dot.active {
            background: var(--text);
            width: 20px;
            border-radius: 3px;
        }

        /* â”€â”€ COMMUNITY â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .community-section {
            padding: 80px 0;
            background: var(--surface);
            border-top: 1px solid var(--border);
        }

        .community-heading {
            font-size: clamp(26px, 4vw, 40px);
            font-weight: 800;
            letter-spacing: -0.04em;
            color: var(--text);
            margin-bottom: 32px;
        }

        .community-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .comm-card {
            border-radius: 18px;
            overflow: hidden;
            position: relative;
            min-height: 200px;
            cursor: pointer;
            transition: transform 0.22s, box-shadow 0.22s;
        }

        .comm-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.14);
        }

        .comm-card-bg {
            position: absolute;
            inset: 0;
        }

        .comm-card-bg img {
            width: 100%; height: 100%;
            object-fit: cover;
            display: block;
        }

        .comm-card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(160deg, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0.15) 100%);
        }

        .comm-card-body {
            position: relative;
            z-index: 2;
            padding: 24px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .comm-card-tag {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
            color: #fff;
            letter-spacing: 0.04em;
            margin-bottom: 10px;
            width: fit-content;
        }

        .comm-card-title {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
            letter-spacing: -0.01em;
        }

        .comm-card-sub {
            font-size: 12px;
            color: rgba(255,255,255,0.7);
            margin-top: 4px;
        }

        /* Colored background variants */
        .comm-bg-dark { background: #1a1a2e; }
        .comm-bg-gold { background: #2d1e0e; }
        .comm-bg-rose { background: #2d0e1e; }

        /* â”€â”€ BIG CTA â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .big-cta-section {
            background: #0a0a0a;
            padding: 100px 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .big-cta-section::before {
            content: '';
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 700px; height: 400px;
            background: radial-gradient(ellipse, rgba(176,136,222,0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .big-cta-h2 {
            font-size: clamp(32px, 5vw, 58px);
            font-weight: 800;
            letter-spacing: -0.04em;
            line-height: 1.1;
            color: #fff;
            max-width: 700px;
            margin: 0 auto 32px;
            position: relative;
        }

        .big-cta-h2 em {
            font-style: normal;
            color: var(--accent);
        }

        .big-cta-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            position: relative;
        }

        /* â”€â”€ FOOTER PROMO â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .footer-promo {
            border-top: 1px solid var(--border);
            padding: 48px 0;
            background: var(--surface);
        }

        .footer-promo-heading {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text);
            margin-bottom: 20px;
        }

        .promo-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .promo-card {
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px 24px;
            background: var(--bg);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .promo-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: var(--accent-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
        }

        .promo-card h4 {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.01em;
        }

        .promo-card p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.55;
        }

        .promo-card a {
            font-size: 13px;
            font-weight: 600;
            color: var(--accent);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: auto;
        }

        .promo-card a:hover { text-decoration: underline; }

        /* â”€â”€ FOOTER MAIN â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        footer {
            border-top: 1px solid var(--border);
            padding: 40px 0 24px;
            background: var(--bg);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 32px;
            margin-bottom: 36px;
        }

        .footer-brand .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 15px;
            color: var(--text);
            text-decoration: none;
            margin-bottom: 12px;
        }

        .footer-brand p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.6;
            max-width: 240px;
        }

        .footer-col h5 {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 14px;
            letter-spacing: -0.01em;
        }

        .footer-col ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer-col ul li a {
            font-size: 13px;
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-col ul li a:hover { color: var(--text); }

        .footer-bottom {
            border-top: 1px solid var(--border);
            padding-top: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .footer-bottom p {
            font-size: 12px;
            color: var(--text-dim);
        }

        .footer-social {
            display: flex;
            gap: 14px;
        }

        .footer-social a {
            font-size: 12px;
            color: var(--text-dim);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-social a:hover { color: var(--text); }

        /* â”€â”€ ANIMATIONS â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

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

        .reveal-stagger > * {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.55s cubic-bezier(0.22,1,0.36,1), transform 0.55s cubic-bezier(0.22,1,0.36,1);
        }

        .reveal-stagger.visible > *:nth-child(1) { opacity:1; transform:none; transition-delay:0s; }
        .reveal-stagger.visible > *:nth-child(2) { opacity:1; transform:none; transition-delay:0.08s; }
        .reveal-stagger.visible > *:nth-child(3) { opacity:1; transform:none; transition-delay:0.16s; }
        .reveal-stagger.visible > *:nth-child(4) { opacity:1; transform:none; transition-delay:0.24s; }
        .reveal-stagger.visible > *:nth-child(5) { opacity:1; transform:none; transition-delay:0.32s; }
        .reveal-stagger.visible > *:nth-child(6) { opacity:1; transform:none; transition-delay:0.40s; }

        /* â”€â”€ RESPONSIVE â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        @media (max-width: 900px) {
            .bento-grid {
                grid-template-columns: 1fr 1fr;
            }
            .bento-c1 { grid-column: 1 / -1; }
            .bento-c6 { grid-column: 1 / -1; }
            .opp-cards { grid-template-columns: 1fr 1fr; }
            .testi-card { grid-template-columns: 1fr; }
            .testi-photo { min-height: 250px; }
            .community-grid { grid-template-columns: 1fr 1fr; }
            .comm-card:last-child { grid-column: 1 / -1; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .promo-cards { grid-template-columns: 1fr; }
        }

        @media (max-width: 600px) {
            .bento-grid { grid-template-columns: 1fr; }
            .bento-c1, .bento-c6 { grid-column: 1; }
            .opp-cards { grid-template-columns: 1fr; }
            .community-grid { grid-template-columns: 1fr; }
            .comm-card:last-child { grid-column: 1; }
            .footer-grid { grid-template-columns: 1fr; }
            .nav-links .hide-mobile { display: none; }
        }

        /* ── Lang switcher (guest) ── */
        .nav-lang-btn { display: flex; align-items: center; gap: 5px; background: var(--lang-btn-bg); border: 1px solid var(--lang-btn-border); border-radius: 8px; padding: 5px 10px; font-size: 13px; font-weight: 600; color: var(--lang-btn-color); cursor: pointer; font-family: inherit; transition: border-color 0.18s, color 0.18s, background 0.18s; position: relative; }
        .nav-lang-btn:hover { color: var(--nav-link-hover); background: var(--nav-link-hover-bg); }
        .nav-lang-dropdown { position: absolute; top: calc(100% + 8px); right: 0; background: var(--lang-dropdown-bg); border: 1px solid var(--lang-dropdown-border); border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.3); padding: 6px; min-width: 170px; z-index: 300; display: none; }
        .nav-lang-dropdown.open { display: block; }
        .nav-lang-option { display: flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 8px; font-size: 13px; color: var(--lang-option-color); transition: background 0.13s; text-decoration: none; }
        .nav-lang-option:hover { background: var(--lang-option-hover); }
        .nav-lang-option .check { margin-left: auto; color: var(--accent); }

        /* ── Theme toggle ── */
        .theme-btn { width:34px; height:34px; border-radius:9px; background:var(--lang-btn-bg); border:1px solid var(--lang-btn-border); cursor:pointer; display:flex; align-items:center; justify-content:center; color:var(--lang-btn-color); transition:background 0.2s, color 0.2s; padding:0; flex-shrink:0; }
        .theme-btn:hover { background:var(--nav-link-hover-bg); color:var(--nav-link-hover); }
        .icon-sun { display:none; }
        .icon-moon { display:block; }
        html.dark .icon-sun { display:block; }
        html.dark .icon-moon { display:none; }

        /* ── Dark mode: section & card overrides ── */

        /* Bento cards */
        html.dark .bento-card { background: var(--surface); border-color: var(--border); }
        html.dark .bento-card:hover { box-shadow: 0 16px 40px rgba(0,0,0,0.4); }
        html.dark .bento-media-ui { background: var(--surface2); }
        html.dark .ui-chat { background: var(--surface2); border-color: var(--border-strong); box-shadow: 0 4px 20px rgba(0,0,0,0.3); }
        html.dark .ui-bubble.recv { background: var(--surface); color: var(--text); }
        html.dark .ui-toggle-card { background: var(--surface2); border-color: var(--border-strong); box-shadow: 0 4px 20px rgba(0,0,0,0.3); }
        html.dark .ui-toggle-label { color: var(--text-muted); }
        html.dark .bento-title { color: var(--text); }
        html.dark .bento-desc { color: var(--text-muted); }

        /* Peluang (Opportunities) */
        html.dark .opp-card { background: var(--surface); border-color: var(--border); }
        html.dark .opp-card:hover { box-shadow: 0 8px 28px rgba(0,0,0,0.35); border-color: var(--border-strong); }
        html.dark .opp-avatars img { border-color: var(--surface); }

        /* Testimonial */
        html.dark .testi-card { background: var(--surface); border-color: var(--border); }
        html.dark .testi-btn { background: var(--surface2); border-color: var(--border-strong); color: var(--text); }
        html.dark .testi-btn:hover { background: var(--text); border-color: var(--text); color: var(--bg); }
        html.dark .testi-dot { background: var(--border-strong); }
        html.dark .testi-dot.active { background: var(--text); }
        html.dark .testi-quote { color: var(--text-muted); }
        html.dark .testi-name { color: var(--text); }

        /* Tab peluang */
        html.dark .tab-btn { color: var(--text-muted); }
        html.dark .tab-btn:hover { color: var(--text); }
        html.dark .tab-btn.active { color: var(--text); border-bottom-color: var(--text); }
        html.dark .tabs-wrapper { border-color: var(--border); }

        /* Footer promo */
        html.dark .promo-card { background: var(--surface); border-color: var(--border); }
        html.dark .promo-icon { background: rgba(176,136,222,0.15); }
        html.dark .promo-card h4 { color: var(--text); }
        html.dark .promo-card p { color: var(--text-muted); }

        /* Footer utama */
        html.dark .footer-brand p { color: var(--text-muted); }
        html.dark .footer-col h5 { color: var(--text); }
        html.dark .footer-col ul li a { color: var(--text-muted); }
        html.dark .footer-col ul li a:hover { color: var(--text); }
        html.dark .footer-bottom p { color: var(--text-dim); }
        html.dark .footer-social a { color: var(--text-dim); }
        html.dark .footer-social a:hover { color: var(--text-muted); }

        /* Smooth transition antar section: sembunyikan separator yg terlalu kontras */
        html.dark .community-section { border-top-color: var(--border); }
        html.dark .footer-promo { border-top-color: var(--border); }

        /* â”€â”€ PROFILE DROPDOWN â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */

        /* Wrapper relatif agar dropdown bisa diposisikan */
        .nav-avatar-wrap {
            position: relative;
        }
        
        /* Tombol avatar (gantikan .nav-avatar yang sudah ada) */
        .nav-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 2px solid var(--border-strong);
            flex-shrink: 0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--surface2);
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            transition: transform 0.2s, border-color 0.2s;
            user-select: none;
            position: relative; /* untuk ring animasi */
        }
        
        .nav-avatar:hover {
            transform: scale(1.08);
            border-color: var(--text);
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
            background: #18181b;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 18px;
            box-shadow: 0 0 0 1px rgba(0,0,0,0.3), 0 12px 40px rgba(0,0,0,0.6);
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
            color: #f4f4f5;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }

        .dd-user-email {
            font-size: 12px;
            color: rgba(255,255,255,0.38);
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
            background: #27272a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            color: #e9d5ff;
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
            color: rgba(255,255,255,0.78);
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

        .dd-item:hover { background: rgba(255,255,255,0.07); color: #fff; }

        .dd-item.active { background: rgba(255,255,255,0.07); }
        
        .dd-item-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.55);
            flex-shrink: 0;
        }

        .dd-item-label { flex: 1; }

        /* Badge di kanan item */
        .dd-item-badge {
            font-size: 11px;
            font-weight: 600;
            padding: 3px 7px;
            border-radius: 999px;
            flex-shrink: 0;
            line-height: 1.4;
        }

        .dd-item-badge.green {
            background: rgba(176,136,222,0.25);
            color: #d8b4fe;
        }

        .dd-item-badge.gray {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.5);
        }

        /* Divider */
        .dd-divider {
            height: 1px;
            background: rgba(255,255,255,0.07);
            margin: 5px 4px;
        }

        /* Warna merah untuk logout */
        .dd-item.danger { color: #f87171; }
        .dd-item.danger .dd-item-icon { color: #f87171; }
        .dd-item.danger:hover { background: rgba(239,68,68,0.1); color: #fca5a5; }

        /* ── Auth Modal ── */
        .auth-modal-overlay {
            display: none; position: fixed; inset: 0; z-index: 9999;
            background: rgba(0,0,0,0.45);
            align-items: center; justify-content: center; padding: 16px;
        }
        .auth-modal-overlay.open { display: flex; }
        .auth-blob-wrap { position: fixed; inset: 0; pointer-events: none; overflow: hidden; z-index: 0; }
        .auth-blob { position: absolute; width: 380px; height: 380px; border-radius: 50%; filter: blur(80px); opacity: 0.55; }
        .auth-blob-1 { background: #d8b4fe; top: -60px; left: -60px; animation: authBlob 10s infinite alternate cubic-bezier(.45,.05,.55,.95); }
        .auth-blob-2 { background: #93c5fd; top: -60px; right: -60px; animation: authBlob 10s infinite alternate cubic-bezier(.45,.05,.55,.95) 2s; }
        .auth-blob-3 { background: #f9a8d4; bottom: -60px; left: 60px; animation: authBlob 10s infinite alternate cubic-bezier(.45,.05,.55,.95) 4s; }
        @keyframes authBlob {
            0%   { transform: translate(0,0) scale(1); }
            33%  { transform: translate(60px,-40px) scale(1.15); }
            66%  { transform: translate(-40px,50px) scale(0.9); }
            100% { transform: translate(0,0) scale(1); }
        }
        .auth-card {
            position: relative; z-index: 1; width: 100%; max-width: 440px;
            background: rgba(255,255,255,0.82); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.5); border-radius: 24px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.18); padding: 36px 40px 32px;
            transform: translateY(-8px) scale(0.97); opacity: 0;
            transition: transform 0.28s cubic-bezier(0.22,1,0.36,1), opacity 0.28s;
        }
        .auth-modal-overlay.open .auth-card { transform: translateY(0) scale(1); opacity: 1; }
        .auth-card.auth-card--wide { max-width: 620px; }
        .auth-close {
            position: absolute; top: 16px; right: 16px; width: 30px; height: 30px;
            border: none; background: rgba(0,0,0,0.06); border-radius: 50%; cursor: pointer;
            display: flex; align-items: center; justify-content: center; color: #6b7280;
            transition: background 0.18s;
        }
        .auth-close:hover { background: rgba(0,0,0,0.12); }
        .auth-icon-box {
            width: 52px; height: 52px; background: #111827; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px; box-shadow: 0 4px 14px rgba(0,0,0,0.2);
        }
        .auth-title { font-size: 26px; font-weight: 800; color: #111827; letter-spacing: -0.03em; text-align: center; margin-bottom: 6px; }
        .auth-subtitle { font-size: 13px; color: #6b7280; text-align: center; margin-bottom: 28px; line-height: 1.5; }
        .auth-field { margin-bottom: 14px; }
        .auth-fields-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }
        .auth-fields-grid .auth-field { margin-bottom: 14px; }
        .auth-field-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
        .auth-label { font-size: 11px; font-weight: 700; color: #374151; text-transform: uppercase; letter-spacing: 0.06em; }
        .auth-forgot { font-size: 12px; font-weight: 500; color: #7c3aed; text-decoration: none; }
        .auth-forgot:hover { color: #6d28d9; }
        .auth-input {
            width: 100%; padding: 12px 14px; background: rgba(255,255,255,0.6);
            border: 1.5px solid #e5e7eb; border-radius: 12px; font-size: 14px;
            font-family: inherit; color: #111827; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .auth-input:focus { border-color: #a78bfa; box-shadow: 0 0 0 3px rgba(167,139,250,0.18); background: #fff; }
        .auth-input.is-error { border-color: #f87171; }
        .auth-field-error { font-size: 12px; color: #ef4444; margin-top: 4px; }
        .auth-submit {
            width: 100%; padding: 13px; background: #7c3aed; color: #fff; border: none;
            border-radius: 12px; font-size: 14px; font-weight: 700; font-family: inherit;
            cursor: pointer; transition: background 0.18s, transform 0.12s; margin-top: 8px;
        }
        .auth-submit:hover { background: #6d28d9; }
        .auth-submit:active { transform: scale(0.98); }
        .auth-divider { display: flex; align-items: center; gap: 12px; margin: 22px 0; }
        .auth-divider-line { flex: 1; height: 1px; background: #e5e7eb; }
        .auth-divider-text { font-size: 13px; color: #9ca3af; font-weight: 500; }
        .auth-google {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 10px;
            padding: 12px; background: rgba(255,255,255,0.85); border: 1.5px solid #e5e7eb;
            border-radius: 12px; font-size: 13.5px; font-weight: 600; color: #374151;
            font-family: inherit; cursor: pointer; text-decoration: none; transition: background 0.18s;
        }
        .auth-google:hover { background: #fff; }
        .auth-footer { text-align: center; margin-top: 24px; font-size: 13px; color: #6b7280; }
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
        .auth-panel { display: none; }
        .auth-panel.active { display: block; }
    </style>
</head>
<body>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• NAV â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<nav id="main-nav">
    <div class="nav-inner">
        <a href="{{ route('landing') }}" class="nav-logo">
            <img src="{{ asset('images/logo_mentorify.png') }}" alt="Mentorify" style="height:30px; width:30px; object-fit:contain;">
            Mentorify
        </a>

        <div class="nav-links">
            <a href="{{ route('landing') }}" class="hide-mobile">{{ __('Home') }}</a>
            <a href="#cara-kerja" class="hide-mobile">{{ __('How It Works') }}</a>
            <a href="#komunitas" class="hide-mobile">{{ __('Community') }}</a>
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
                <a href="{{ route('register') }}" class="nav-cta-green" onclick="openAuthModal('register');return false;">{{ __('Join') }}</a>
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
                        <span class="dd-item-label">{{ __('Home') }}</span>
                    </a>
        
                    {{-- Pengaturan --}}
                    <a href="{{ route('profile.edit') }}" class="dd-item">
                        <span class="dd-item-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3"/>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                            </svg>
                        </span>
                        <span class="dd-item-label">{{ __('Settings') }}</span>
                    </a>

                    {{-- Status pendaftaran / Dashboard tutor --}}
                    @if(isset($tutorProfile) && $tutorProfile)
                        @if($tutorProfile->status === 'pending')
                            <a href="{{ route('tutor.waiting') }}" class="dd-item">
                                <span class="dd-item-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                </span>
                                <span class="dd-item-label">{{ __('Registration Status') }}</span>
                                <span style="margin-left:auto; font-size:11px; font-weight:600; color:#d97706; background:#fef3c7; border-radius:6px; padding:2px 7px;">Menunggu</span>
                            </a>
                        @elseif($tutorProfile->status === 'approved')
                            <a href="{{ route('tutor.dashboard') }}" class="dd-item">
                                <span class="dd-item-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                                        <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                                    </svg>
                                </span>
                                <span class="dd-item-label">{{ __('Tutor Dashboard') }}</span>
                            </a>
                        @endif
                    @endif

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
                        <span class="dd-item-label">{{ __('Language') }}</span>
                        <span id="current-lang-badge" class="dd-item-badge gray">{{ strtoupper(app()->getLocale()) }}</span>
                    </div>
        
                    {{-- Language sub-options (inline toggle) --}}
                    <div id="lang-submenu" style="display:none; padding: 0 8px 4px;">
                        <a href="{{ route('lang.switch', 'id') }}" class="dd-item" style="padding: 8px 10px; font-size:13px; border-radius:8px;">
                            <span style="font-size:16px; line-height:1;"></span>
                            <span class="dd-item-label">{{ __('Indonesian') }}</span>
                            @if(app()->getLocale() === 'id')
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#B088DE" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            @endif
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}" class="dd-item" style="padding: 8px 10px; font-size:13px; border-radius:8px;">
                            <span style="font-size:16px; line-height:1;"></span>
                            <span class="dd-item-label">{{ __('English') }}</span>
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
                        <span class="dd-item-label">{{ __('Help & Support') }}</span>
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
                            <span class="dd-item-label">{{ __('Sign Out') }}</span>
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
<section class="hero-section">
    <div class="hero-bg-mesh"></div>
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>
    <div class="hero-orb hero-orb-3"></div>

    <div class="hero-inner">
        <div class="hero-badge">
            <span class="hero-badge-dot"></span>
            Untuk Para Pengajar
        </div>

        <h1 class="hero-h1">
            Bagikan <span class="hero-gradient-text">bakat</span><br>dan keahlianmu
        </h1>

        <p class="hero-sub">
            Ribuan pelajar menunggu untuk belajar dari orang sepertimu. Mulai mengajar, tetapkan hargamu sendiri, dan raih penghasilan dari ilmu yang kamu miliki.
        </p>

        <div class="hero-cta">
            <div style="display:flex; align-items:center; justify-content:center; gap:12px; flex-wrap:wrap;">
            @auth
                @if(isset($tutorProfile) && $tutorProfile && $tutorProfile->status === 'approved')
                    <a href="{{ route('tutor.dashboard') }}" class="btn-green">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        Ke Dashboard Saya
                    </a>
                @else
                    <a href="{{ route('tutor.onboarding.start') }}" class="btn-green">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Buat Profil Pengajarmu
                    </a>
                @endif
            @else
                <a href="{{ route('tutor.onboarding.start') }}" class="btn-green">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Buat Profil Pengajarmu
                </a>
            @endauth
                <a href="#cara-kerja" class="btn-outline">Pelajari Cara Kerja</a>
            </div>
        </div>

        <div class="hero-stats">
            <div class="hero-stat-card" style="--dur:5s; --del:0s">
                <span class="stat-number">10K+</span>
                <span class="stat-label">Pelajar Aktif</span>
            </div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat-card" style="--dur:6s; --del:0.4s">
                <span class="stat-number">Rp 5jt</span>
                <span class="stat-label">Rata-rata/Bulan</span>
            </div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat-card" style="--dur:7s; --del:0.8s">
                <span class="stat-number">500+</span>
                <span class="stat-label">Pengajar Aktif</span>
            </div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat-card" style="--dur:5.5s; --del:1.2s">
                <span class="stat-number">4.9 ★</span>
                <span class="stat-label">Rating Rata-rata</span>
            </div>
        </div>
    </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• FEATURES / BENTO â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
{{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     GANTI SELURUH SECTION <section class="features-section" id="cara-kerja">
     SAMPAI </section> PENUTUPNYA DENGAN KODE DI BAWAH INI
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}

<style>
/* â”€â”€ FEATURES CARA KERJA â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.features-section {
    padding: 80px 0;
    background: var(--bg);
}

.features-heading {
    font-size: clamp(26px, 4vw, 40px);
    font-weight: 700;
    letter-spacing: -0.03em;
    color: var(--text);
    margin-bottom: 40px;
    line-height: 1.2;
}

/* Grid: 3 kolom Ã— 2 baris, semua card sama besar */
.bento-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    grid-template-rows: repeat(2, 340px);
    gap: 14px;
}

/* Card utama */
.bento-card {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    cursor: pointer;
    /* Hapus semua column/row span â€” semua sama */
    grid-column: auto;
    grid-row: auto;
}

/* Layer gambar/visual memenuhi seluruh card */
.bento-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: filter 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    will-change: filter, transform;
}

/* Versi non-img (div bg) */
.bento-bg-div {
    position: absolute;
    inset: 0;
    transition: filter 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    will-change: filter, transform;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Overlay gradien bawah â€” selalu ada untuk keterbacaan teks */
.bento-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to top,
        rgba(0,0,0,0.72) 0%,
        rgba(0,0,0,0.28) 40%,
        rgba(0,0,0,0.04) 75%,
        transparent 100%
    );
    transition: background 0.4s ease;
    z-index: 1;
}

/* Hover: overlay lebih gelap untuk keterbacaan deskripsi */
.bento-card:hover .bento-overlay {
    background: linear-gradient(
        to top,
        rgba(0,0,0,0.82) 0%,
        rgba(0,0,0,0.55) 50%,
        rgba(0,0,0,0.25) 85%,
        rgba(0,0,0,0.08) 100%
    );
}

/* Hover: gambar blur + sedikit zoom */
.bento-card:hover .bento-bg,
.bento-card:hover .bento-bg-div {
    filter: blur(4px);
    transform: scale(1.04);
}

/* Konten teks â€” selalu di atas */
.bento-body {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 24px 26px 26px;
    z-index: 2;
}

/* Label kecil (EARN, CONNECT, dll) */
.bento-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.65);
    margin-bottom: 7px;
    display: block;
}

/* Judul */
.bento-title {
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    line-height: 1.25;
    letter-spacing: -0.02em;
    margin: 0;
}

/* Deskripsi â€” tersembunyi, muncul saat hover */
.bento-desc {
    font-size: 13.5px;
    color: rgba(255,255,255,0.82);
    line-height: 1.6;
    margin-top: 10px;
    /* State awal: transparan dan sedikit ke bawah */
    opacity: 0;
    transform: translateY(10px);
    max-height: 0;
    overflow: hidden;
    transition:
        opacity 0.38s cubic-bezier(0.22, 1, 0.36, 1),
        transform 0.38s cubic-bezier(0.22, 1, 0.36, 1),
        max-height 0.38s cubic-bezier(0.22, 1, 0.36, 1),
        margin-top 0.38s ease;
}

/* Hover: deskripsi muncul */
.bento-card:hover .bento-desc {
    opacity: 1;
    transform: translateY(0);
    max-height: 120px;
    margin-top: 10px;
}

/* Warna background tiap card (saat gambar tidak ada / sebagai base) */
.bc-green  { background: #1a3d2b; }
.bc-silver { background: #e8e8ec; }
.bc-iris   { background: linear-gradient(135deg, #c8b8f8 0%, #f0c8f8 30%, #f8e8c8 60%, #c8f0f8 100%); }
.bc-black  { background: #0a0a0a; }
.bc-mint   { background: #d4ede4; }
.bc-blur   { background: linear-gradient(135deg, #f8c8b8 0%, #e8b8d8 40%, #b8c8e8 100%); }

/* â”€â”€ UI Illustrations (untuk card tanpa foto orang) â”€â”€â”€â”€â”€â”€â”€â”€â”€ */

/* Card 2: badge holografik */
.ui-holo-badge {
    width: 140px;
    height: 140px;
    position: relative;
}

.ui-holo-badge svg {
    width: 100%;
    height: 100%;
    filter: drop-shadow(0 8px 32px rgba(120,100,200,0.3));
    animation: holoPulse 4s ease-in-out infinite;
}

@keyframes holoPulse {
    0%, 100% { filter: drop-shadow(0 8px 32px rgba(120,100,200,0.3)); transform: translateY(0); }
    50% { filter: drop-shadow(0 16px 48px rgba(200,100,200,0.5)); transform: translateY(-8px); }
}

/* Card 3: toggle UI */
.ui-toggle-card {
    background: rgba(255,255,255,0.72);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 18px;
    padding: 22px 26px;
    width: 220px;
    border: 1px solid rgba(255,255,255,0.5);
    box-shadow: 0 8px 32px rgba(0,0,0,0.08);
}

.ui-toggle-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.ui-toggle-row:last-child { margin-bottom: 0; }

.ui-toggle-label {
    font-size: 14px;
    font-weight: 500;
    color: #1a1a1a;
    font-family: 'Geist', system-ui, sans-serif;
}

.ui-toggle {
    width: 44px;
    height: 26px;
    border-radius: 999px;
    position: relative;
    flex-shrink: 0;
    cursor: pointer;
    transition: background 0.2s;
}

.ui-toggle.on  { background: #B088DE; }
.ui-toggle.off { background: #d1d1d6; }

.ui-toggle::after {
    content: '';
    position: absolute;
    top: 3px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.18);
    transition: left 0.22s cubic-bezier(0.22, 1, 0.36, 1);
}

.ui-toggle.on::after  { left: 21px; }
.ui-toggle.off::after { left: 3px; }

/* Card 4: chat UI */
.ui-chat-box {
    background: #111;
    border-radius: 16px;
    padding: 18px 16px 14px;
    width: 240px;
    border: 1.5px solid transparent;
    background-clip: padding-box;
    position: relative;
    box-shadow: 0 0 0 1.5px transparent;
    /* gradient border via pseudo */
}

.ui-chat-box::before {
    content: '';
    position: absolute;
    inset: -1.5px;
    border-radius: 17.5px;
    background: linear-gradient(135deg, #6366f1, #ec4899, #f59e0b);
    z-index: -1;
}

.ui-chat-inner {
    background: #111;
    border-radius: 14.5px;
    padding: 16px;
    position: relative;
    z-index: 1;
}

.ui-chat-greeting {
    font-size: 14px;
    color: #fff;
    font-weight: 400;
    line-height: 1.5;
    margin-bottom: 20px;
}

.ui-chat-greeting strong { font-weight: 600; }

.ui-chat-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.ui-chat-icons {
    display: flex;
    gap: 14px;
    align-items: center;
}

.ui-chat-icon {
    color: rgba(255,255,255,0.45);
    display: flex;
    align-items: center;
}

.ui-chat-send {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: 1.5px solid rgba(255,255,255,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255,255,255,0.7);
}

/* Card 5: koin */
.ui-coin-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0;
}

.ui-coin {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    background: radial-gradient(circle at 35% 35%, #f5f5f5 0%, #c8c8c8 40%, #a0a0a0 70%, #808080 100%);
    box-shadow:
        inset -6px -6px 16px rgba(0,0,0,0.25),
        inset 4px 4px 12px rgba(255,255,255,0.6),
        0 16px 48px rgba(0,0,0,0.18),
        0 4px 12px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 56px;
    font-weight: 900;
    color: #a0a0a0;
    font-family: serif;
    animation: coinFloat 3.5s ease-in-out infinite;
    position: relative;
}

.ui-coin::after {
    content: '$';
    position: absolute;
    font-size: 56px;
    font-weight: 900;
    color: #888;
    text-shadow:
        1px 1px 0 rgba(255,255,255,0.6),
        -1px -1px 0 rgba(0,0,0,0.2);
    font-family: 'Georgia', serif;
    letter-spacing: -2px;
}

@keyframes coinFloat {
    0%, 100% { transform: translateY(0) rotate(-2deg); }
    50% { transform: translateY(-14px) rotate(2deg); }
}

/* Card 6: blurred support */
.ui-blur-overlay {
    position: absolute;
    inset: 0;
    backdrop-filter: blur(0px);
    -webkit-backdrop-filter: blur(0px);
}

/* â”€â”€ Mobile responsive â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
@media (max-width: 900px) {
    .bento-grid {
        grid-template-columns: repeat(2, 1fr);
        grid-template-rows: repeat(3, 300px);
    }
}

@media (max-width: 600px) {
    .bento-grid {
        grid-template-columns: 1fr;
        grid-template-rows: none;
    }

    .bento-card {
        height: 320px;
    }

    .bento-title { font-size: 18px; }
}
</style>

<section class="features-section" id="cara-kerja">
    <div class="container">
        <h2 class="features-heading reveal reveal-up">
            Cara lebih cerdas untuk berkembang,<br>mengajar, dan menghasilkan
        </h2>

        <div class="bento-grid reveal-stagger">

            {{-- Card 1 â€” EARN: foto orang, bg hijau gelap --}}
            <div class="bento-card bc-green">
                <img
                    class="bento-bg"
                    src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=700&q=80"
                    alt="Pengajar profesional">
                <div class="bento-overlay"></div>
                <div class="bento-body">
                    <span class="bento-label">Penghasilan</span>
                    <h3 class="bento-title">Aliran murid yang konsisten setiap saat</h3>
                    <p class="bento-desc">Platform kami menjangkau ratusan ribu pelajar aktif yang selalu mencari pengajar terbaik di bidangnya.</p>
                </div>
            </div>

            {{-- Card 2 â€” CONNECT: badge holografik, bg silver --}}
            <div class="bento-card bc-silver">
                <div class="bento-bg-div">
                    <div class="ui-holo-badge">
                        <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="holo1" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#e0d8f8"/>
                                    <stop offset="35%" stop-color="#f0e8f8"/>
                                    <stop offset="65%" stop-color="#d8f0f8"/>
                                    <stop offset="100%" stop-color="#f8f0d8"/>
                                </linearGradient>
                                <linearGradient id="holo2" x1="100%" y1="0%" x2="0%" y2="100%">
                                    <stop offset="0%" stop-color="rgba(255,255,255,0.9)"/>
                                    <stop offset="50%" stop-color="rgba(200,200,255,0.5)"/>
                                    <stop offset="100%" stop-color="rgba(255,255,255,0.7)"/>
                                </linearGradient>
                            </defs>
                            {{-- Badge shape (rounded star/seal) --}}
                            <path d="M60 8 L68 22 L84 18 L84 34 L98 40 L92 54 L102 66 L90 74 L90 90 L76 88 L68 102 L60 94 L52 102 L44 88 L30 90 L30 74 L18 66 L28 54 L22 40 L36 34 L36 18 L52 22 Z"
                                fill="url(#holo1)"
                                stroke="rgba(255,255,255,0.8)"
                                stroke-width="1.5"/>
                            <path d="M60 8 L68 22 L84 18 L84 34 L98 40 L92 54 L102 66 L90 74 L90 90 L76 88 L68 102 L60 94 L52 102 L44 88 L30 90 L30 74 L18 66 L28 54 L22 40 L36 34 L36 18 L52 22 Z"
                                fill="url(#holo2)"/>
                            {{-- Checkmark --}}
                            <path d="M40 62 L53 75 L80 46"
                                stroke="rgba(160,140,220,0.9)"
                                stroke-width="5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                fill="none"/>
                        </svg>
                    </div>
                </div>
                <div class="bento-overlay" style="background: linear-gradient(to top, rgba(0,0,0,0.65) 0%, rgba(0,0,0,0.2) 45%, transparent 75%);"></div>
                <div class="bento-body">
                    <span class="bento-label">Koneksi</span>
                    <h3 class="bento-title" style="color:#111;">Murid yang menghargai keahlianmu</h3>
                    <p class="bento-desc" style="color:rgba(0,0,0,0.7);">Terhubung dengan pelajar serius yang termotivasi untuk berkembang dan menghargai ilmu yang kamu berikan.</p>
                </div>
            </div>

            {{-- Card 3 â€” CONTROL: toggle UI, bg iridescent --}}
            <div class="bento-card bc-iris">
                <div class="bento-bg-div" style="background: linear-gradient(135deg, #c8b8f8 0%, #f0c8f8 30%, #f8e8c8 60%, #c8f0f8 100%);">
                </div>
                <div class="bento-overlay" style="background: linear-gradient(to top, rgba(0,0,0,0.55) 0%, rgba(0,0,0,0.1) 50%, transparent 80%);"></div>
                {{-- Toggle card di tengah --}}
                <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:flex-end; padding: 28px; z-index:1; pointer-events:none;">
                    <div class="ui-toggle-card" style="margin-top:-30px;">
                        <div class="ui-toggle-row">
                            <span class="ui-toggle-label">Per jam</span>
                            <div class="ui-toggle on"></div>
                        </div>
                        <div class="ui-toggle-row">
                            <span class="ui-toggle-label">Per sesi</span>
                            <div class="ui-toggle off"></div>
                        </div>
                        <div class="ui-toggle-row">
                            <span class="ui-toggle-label">Paket kursus</span>
                            <div class="ui-toggle off"></div>
                        </div>
                    </div>
                </div>
                <div class="bento-body">
                    <span class="bento-label">Kendali</span>
                    <h3 class="bento-title">Ajar dengan caramu sendiri</h3>
                    <p class="bento-desc">Tentukan harga, format, dan jadwal mengajarmu sepenuhnya. Kamu yang pegang kendali atas kelasmu.</p>
                </div>
            </div>

            {{-- Card 4 â€” OPTIMIZE: chat UI, bg hitam --}}
            <div class="bento-card bc-black">
                <div class="bento-bg-div" style="background:#0a0a0a;">
                </div>
                <div class="bento-overlay" style="background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.2) 55%, transparent 85%);"></div>
                {{-- Chat box --}}
                <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; z-index:1; padding:24px; pointer-events:none;">
                    <div style="width:240px;">
                        <div style="background:#111; border-radius:16px; padding:20px; position:relative;">
                            <div style="position:absolute; inset:-1.5px; border-radius:17.5px; background:linear-gradient(135deg,#6366f1,#ec4899,#f59e0b); z-index:-1; border-radius:17.5px;"></div>
                            <div style="background:#111; border-radius:14.5px; padding:16px; position:relative; z-index:1;">
                                <p style="font-size:14px; color:#fff; line-height:1.5; margin-bottom:18px;">
                                    Hi, how are you?<br>
                                    <span style="color:rgba(255,255,255,0.5);">I'm your Personal Assistant</span>
                                </p>
                                <div style="display:flex; align-items:center; justify-content:space-between;">
                                    <div style="display:flex; gap:14px; align-items:center; color:rgba(255,255,255,0.4);">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                                    </div>
                                    <div style="width:28px; height:28px; border-radius:50%; border:1.5px solid rgba(255,255,255,0.3); display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,0.6);">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bento-body">
                    <span class="bento-label">Produktivitas</span>
                    <h3 class="bento-title">Tools yang mempermudah aktivitas mengajarmu</h3>
                    <p class="bento-desc">Kelola kelas, materi, dan komunikasi dengan murid dalam satu dashboard yang terintegrasi.</p>
                </div>
            </div>

            {{-- Card 5 â€” SECURE: koin perak, bg mint --}}
            <div class="bento-card bc-mint">
                <div class="bento-bg-div" style="background:#d4ede4;">
                </div>
                <div class="bento-overlay" style="background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.1) 50%, transparent 80%);"></div>
                {{-- Koin --}}
                <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; z-index:1; pointer-events:none;">
                    <div class="ui-coin"></div>
                </div>
                <div class="bento-body">
                    <span class="bento-label">Pembayaran</span>
                    <h3 class="bento-title">Pencairan dana yang aman dan tepat waktu</h3>
                    <p class="bento-desc">Terima pembayaran langsung ke rekeningmu dengan sistem escrow yang aman dan terpercaya.</p>
                </div>
            </div>

            {{-- Card 6 â€” SUPPORT: bg blur warna-warni --}}
            <div class="bento-card" style="background: linear-gradient(135deg, #f8c8b8 0%, #e8b8d8 40%, #b8c8e8 100%);">
                <img
                    class="bento-bg"
                    src="https://images.unsplash.com/photo-1531482615713-2afd69097998?w=700&q=80"
                    alt="Support"
                    style="opacity:0.45; transform:scale(1.08);">
                <div class="bento-overlay"></div>
                <div class="bento-body">
                    <span class="bento-label">Dukungan</span>
                    <h3 class="bento-title">Mitra nyata dalam perjalanan kariermu</h3>
                    <p class="bento-desc">Tim support kami siap membantu mengembangkan profil dan meningkatkan kualitas pengajaranmu setiap saat.</p>
                </div>
            </div>

        </div>{{-- .bento-grid --}}

        <div class="features-cta reveal reveal-up" style="display:flex; justify-content:center; margin-top:32px;">
            @auth
                @if(isset($tutorProfile) && $tutorProfile && $tutorProfile->status === 'approved')
                    <a href="{{ route('tutor.dashboard') }}" class="btn-green">Ke Dashboard Saya</a>
                @else
                    <a href="{{ route('tutor.onboarding.start') }}" class="btn-green">Mulai Sekarang</a>
                @endif
            @else
                <a href="{{ route('tutor.onboarding.start') }}" class="btn-green">Mulai Sekarang</a>
            @endauth
        </div>
    </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• OPPORTUNITIES â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="opps-section">
    <div class="container">
        <h2 class="opps-heading reveal reveal-up">
            Peluang untuk setiap pakar.<br>Temukan milikmu.
        </h2>

        <!-- Tabs -->
        <div class="tabs-wrapper reveal reveal-up" style="transition-delay:0.07s;">
            <div class="tabs-row" id="tabs-row">
                <button class="tab-btn active" data-tab="teknologi">Teknologi & IT</button>
                <button class="tab-btn" data-tab="desain">Desain & Kreatif</button>
                <button class="tab-btn" data-tab="bisnis">Bisnis & Wirausaha</button>
                <button class="tab-btn" data-tab="bahasa">Bahasa & Penulisan</button>
                <button class="tab-btn" data-tab="musik">Musik & Audio</button>
                <button class="tab-btn" data-tab="pengembangan">Pengembangan Diri</button>
                <button class="tab-btn" data-tab="akademik">Akademik</button>
            </div>
        </div>

        <!-- Tab panels -->
        <div id="tab-teknologi" class="tab-panel active reveal-stagger">
            <div class="opp-cards">
                <div class="opp-card">
                    <p class="opp-card-title">Ajari cara membangun web app dari nol</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=3" alt="">
                            <img src="https://i.pravatar.cc/40?img=7" alt="">
                            <img src="https://i.pravatar.cc/40?img=9" alt="">
                        </div>
                        <span class="opp-meta-text">12 pelajar berminat</span>
                        <span class="opp-price">Rp 250k / sesi</span>
                    </div>
                    <p class="opp-desc">Mencari pengajar yang bisa mengajarkan cara membangun aplikasi web modern dengan React dan Node.js dari awal.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Bimbingan belajar Python untuk data science</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=12" alt="">
                            <img src="https://i.pravatar.cc/40?img=15" alt="">
                        </div>
                        <span class="opp-meta-text">8 pelajar berminat</span>
                        <span class="opp-price">Rp 200k / sesi</span>
                    </div>
                    <p class="opp-desc">Butuh pengajar dengan pengalaman riil di industri data untuk membimbing perjalanan belajar Python dan machine learning.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Kursus cybersecurity & ethical hacking</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=20" alt="">
                            <img src="https://i.pravatar.cc/40?img=22" alt="">
                            <img src="https://i.pravatar.cc/40?img=25" alt="">
                        </div>
                        <span class="opp-meta-text">18 pelajar berminat</span>
                        <span class="opp-price">Rp 350k / sesi</span>
                    </div>
                    <p class="opp-desc">Mencari ahli keamanan siber yang bisa mengajarkan teknik penetration testing dan konsep keamanan jaringan secara praktis.</p>
                </div>
            </div>
        </div>

        <div id="tab-desain" class="tab-panel reveal-stagger">
            <div class="opp-cards">
                <div class="opp-card">
                    <p class="opp-card-title">Kursus UI/UX design dari nol untuk pemula</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=30" alt="">
                            <img src="https://i.pravatar.cc/40?img=33" alt="">
                        </div>
                        <span class="opp-meta-text">15 pelajar berminat</span>
                        <span class="opp-price">Rp 300k / sesi</span>
                    </div>
                    <p class="opp-desc">Cari pengajar yang bisa mengajarkan prinsip desain UI/UX dengan tools seperti Figma secara praktis dan terstruktur.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Illustrasi digital & brand identity</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=35" alt="">
                        </div>
                        <span class="opp-meta-text">7 pelajar berminat</span>
                        <span class="opp-price">Rp 225k / sesi</span>
                    </div>
                    <p class="opp-desc">Butuh pengajar ilustrasi digital yang berpengalaman dalam branding untuk mengajarkan teknik dan proses kreatif.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Motion graphic & video editing profesional</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=40" alt="">
                            <img src="https://i.pravatar.cc/40?img=42" alt="">
                            <img src="https://i.pravatar.cc/40?img=45" alt="">
                        </div>
                        <span class="opp-meta-text">22 pelajar berminat</span>
                        <span class="opp-price">Rp 280k / sesi</span>
                    </div>
                    <p class="opp-desc">Mencari mentor motion graphic dengan pengalaman After Effects dan Premiere Pro untuk konten digital dan film pendek.</p>
                </div>
            </div>
        </div>

        <div id="tab-bisnis" class="tab-panel reveal-stagger">
            <div class="opp-cards">
                <div class="opp-card">
                    <p class="opp-card-title">Bimbingan strategi membangun startup</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=50" alt="">
                            <img src="https://i.pravatar.cc/40?img=52" alt="">
                        </div>
                        <span class="opp-meta-text">10 pelajar berminat</span>
                        <span class="opp-price">Rp 500k / sesi</span>
                    </div>
                    <p class="opp-desc">Butuh mentor berpengalaman yang bisa membimbing founder pemula tentang strategi bisnis, fundraising, dan product-market fit.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Kelas digital marketing & social media</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=55" alt="">
                            <img src="https://i.pravatar.cc/40?img=57" alt="">
                            <img src="https://i.pravatar.cc/40?img=60" alt="">
                        </div>
                        <span class="opp-meta-text">28 pelajar berminat</span>
                        <span class="opp-price">Rp 200k / sesi</span>
                    </div>
                    <p class="opp-desc">Cari pengajar digital marketing yang paham SEO, paid ads, dan strategi konten untuk bisnis skala kecil hingga menengah.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Coaching keuangan pribadi & investasi</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=63" alt="">
                        </div>
                        <span class="opp-meta-text">14 pelajar berminat</span>
                        <span class="opp-price">Rp 400k / sesi</span>
                    </div>
                    <p class="opp-desc">Mencari konsultan keuangan yang bisa mengajarkan perencanaan keuangan, investasi saham, dan reksa dana untuk pemula.</p>
                </div>
            </div>
        </div>

        <div id="tab-bahasa" class="tab-panel reveal-stagger">
            <div class="opp-cards">
                <div class="opp-card">
                    <p class="opp-card-title">Belajar Bahasa Inggris percakapan sehari-hari</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=5" alt="">
                            <img src="https://i.pravatar.cc/40?img=8" alt="">
                        </div>
                        <span class="opp-meta-text">35 pelajar berminat</span>
                        <span class="opp-price">Rp 150k / sesi</span>
                    </div>
                    <p class="opp-desc">Cari native speaker atau pengajar IELTS berpengalaman untuk kelas speaking dan listening intensif secara daring.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Kursus penulisan konten & copywriting</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=16" alt="">
                        </div>
                        <span class="opp-meta-text">9 pelajar berminat</span>
                        <span class="opp-price">Rp 175k / sesi</span>
                    </div>
                    <p class="opp-desc">Butuh pengajar copywriting yang berpengalaman di industri media digital untuk mengajarkan teknik penulisan persuasif.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Kelas Bahasa Jepang N4 & N3</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=26" alt="">
                            <img src="https://i.pravatar.cc/40?img=29" alt="">
                            <img src="https://i.pravatar.cc/40?img=31" alt="">
                        </div>
                        <span class="opp-meta-text">20 pelajar berminat</span>
                        <span class="opp-price">Rp 200k / sesi</span>
                    </div>
                    <p class="opp-desc">Mencari pengajar Bahasa Jepang bersertifikat JLPT untuk kelas persiapan ujian N4 dan N3 yang intensif.</p>
                </div>
            </div>
        </div>

        <div id="tab-musik" class="tab-panel reveal-stagger">
            <div class="opp-cards">
                <div class="opp-card">
                    <p class="opp-card-title">Les gitar akustik untuk pemula</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=36" alt="">
                        </div>
                        <span class="opp-meta-text">11 pelajar berminat</span>
                        <span class="opp-price">Rp 130k / sesi</span>
                    </div>
                    <p class="opp-desc">Mencari pengajar gitar sabar dan berpengalaman untuk mengajarkan chord dasar hingga fingerpicking kepada pemula.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Produksi musik elektronik & mixing</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=43" alt="">
                            <img src="https://i.pravatar.cc/40?img=47" alt="">
                        </div>
                        <span class="opp-meta-text">16 pelajar berminat</span>
                        <span class="opp-price">Rp 300k / sesi</span>
                    </div>
                    <p class="opp-desc">Butuh produser musik berpengalaman yang bisa mengajarkan produksi menggunakan FL Studio atau Ableton.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Olah vokal & teknik bernyanyi</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=48" alt="">
                        </div>
                        <span class="opp-meta-text">7 pelajar berminat</span>
                        <span class="opp-price">Rp 180k / sesi</span>
                    </div>
                    <p class="opp-desc">Mencari vocal coach berpengalaman untuk kelas olah vokal pop, chest voice, head voice, dan teknik pernapasan.</p>
                </div>
            </div>
        </div>

        <div id="tab-pengembangan" class="tab-panel reveal-stagger">
            <div class="opp-cards">
                <div class="opp-card">
                    <p class="opp-card-title">Coaching public speaking & presentasi</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=58" alt="">
                            <img src="https://i.pravatar.cc/40?img=61" alt="">
                        </div>
                        <span class="opp-meta-text">19 pelajar berminat</span>
                        <span class="opp-price">Rp 250k / sesi</span>
                    </div>
                    <p class="opp-desc">Cari coach public speaking yang bisa membantu meningkatkan kepercayaan diri dan kemampuan presentasi di depan umum.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Mindfulness & manajemen stres</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=64" alt="">
                        </div>
                        <span class="opp-meta-text">13 pelajar berminat</span>
                        <span class="opp-price">Rp 200k / sesi</span>
                    </div>
                    <p class="opp-desc">Butuh instruktur mindfulness bersertifikat untuk kelas meditasi, manajemen stres, dan keseimbangan hidup kerja.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Pelatihan kepemimpinan untuk anak muda</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=67" alt="">
                            <img src="https://i.pravatar.cc/40?img=70" alt="">
                            <img src="https://i.pravatar.cc/40?img=2" alt="">
                        </div>
                        <span class="opp-meta-text">24 pelajar berminat</span>
                        <span class="opp-price">Rp 300k / sesi</span>
                    </div>
                    <p class="opp-desc">Mencari pemimpin berpengalaman untuk membimbing anak muda tentang kepemimpinan, teamwork, dan problem solving.</p>
                </div>
            </div>
        </div>

        <div id="tab-akademik" class="tab-panel reveal-stagger">
            <div class="opp-cards">
                <div class="opp-card">
                    <p class="opp-card-title">Bimbingan skripsi & metodologi penelitian</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=10" alt="">
                            <img src="https://i.pravatar.cc/40?img=14" alt="">
                        </div>
                        <span class="opp-meta-text">32 pelajar berminat</span>
                        <span class="opp-price">Rp 350k / sesi</span>
                    </div>
                    <p class="opp-desc">Butuh dosen atau peneliti berpengalaman untuk membimbing penulisan skripsi, tesis, dan metodologi penelitian ilmiah.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Les matematika & statistika untuk kuliah</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=17" alt="">
                        </div>
                        <span class="opp-meta-text">18 pelajar berminat</span>
                        <span class="opp-price">Rp 175k / sesi</span>
                    </div>
                    <p class="opp-desc">Mencari tutor matematika dan statistika untuk mahasiswa S1 yang mengalami kesulitan dalam mata kuliah kalkulus dan probabilitas.</p>
                </div>
                <div class="opp-card">
                    <p class="opp-card-title">Persiapan ujian UTBK & masuk PTN</p>
                    <div class="opp-card-meta">
                        <div class="opp-avatars">
                            <img src="https://i.pravatar.cc/40?img=21" alt="">
                            <img src="https://i.pravatar.cc/40?img=24" alt="">
                            <img src="https://i.pravatar.cc/40?img=28" alt="">
                        </div>
                        <span class="opp-meta-text">40 pelajar berminat</span>
                        <span class="opp-price">Rp 225k / sesi</span>
                    </div>
                    <p class="opp-desc">Cari pengajar berpengalaman di bidang persiapan UTBK untuk mata pelajaran TPS, TKA Sains, dan TKA Sosial Humaniora.</p>
                </div>
            </div>
        </div>

        <div class="opps-discover reveal reveal-up">
            <a href="{{ route('register') }}" class="btn-green" onclick="openAuthModal('register');return false;">Temukan Lebih Banyak</a>
        </div>
    </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• TESTIMONIAL / SLIDER â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="testi-section">
    <div class="container">
        <h2 class="testi-heading reveal reveal-up">Lihat bagaimana pengajar terbaik berkembang bersama Mentorify</h2>

        <div class="testi-slider reveal reveal-scale" style="transition-delay:0.08s;">
            <div class="testi-track" id="testi-track">

                <!-- Slide 1 -->
                <div class="testi-card">
                    <div class="testi-photo">
                        <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=600&q=80" alt="Rini Andriani">
                    </div>
                    <div class="testi-content">
                        <p class="testi-profession">Pengajaran Pemrograman</p>
                        <h3 class="testi-name">Rini Andriani</h3>
                        <p class="testi-quote">
                            Bergabung dengan Mentorify mengubah karier saya sepenuhnya. Dalam 6 bulan, saya sudah punya 80+ murid aktif dari seluruh Indonesia. Platform ini memberikan saya kebebasan untuk mengajar dari rumah sambil tetap menghasilkan pendapatan yang jauh lebih baik dari pekerjaan kantoran saya sebelumnya.
                        </p>
                        <span class="testi-badge">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            Pengajar Terverifikasi
                        </span>
                        <div class="testi-rating">
                            <span class="testi-stars"></span>
                            <span>Rating 4.9 dari 120+ ulasan murid</span>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="testi-card">
                    <div class="testi-photo">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=600&q=80" alt="Budi Santoso">
                    </div>
                    <div class="testi-content">
                        <p class="testi-profession">Bisnis & Wirausaha</p>
                        <h3 class="testi-name">Budi Santoso</h3>
                        <p class="testi-quote">
                            Saya ex-konsultan bisnis yang mulai mengajar di Mentorify untuk berbagi pengalaman. Ternyata respons dari murid luar biasa. Sekarang saya sudah memiliki program mentoring intensif 3 bulan yang selalu penuh dalam hitungan jam setelah dibuka.
                        </p>
                        <span class="testi-badge">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            Pengajar Terverifikasi
                        </span>
                        <div class="testi-rating">
                            <span class="testi-stars"></span>
                            <span>Rating 4.8 dari 90+ ulasan murid</span>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="testi-card">
                    <div class="testi-photo">
                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=600&q=80" alt="Sari Dewi">
                    </div>
                    <div class="testi-content">
                        <p class="testi-profession">Desain & Seni Digital</p>
                        <h3 class="testi-name">Sari Dewi</h3>
                        <p class="testi-quote">
                            Dulu saya hanya freelancer desain biasa. Setelah membuka kelas di Mentorify, penghasilan saya dari mengajar sudah melampaui penghasilan dari proyek desain. Yang terbaik adalah saya bisa melihat murid-murid saya berkembang dan itu sangat memuaskan.
                        </p>
                        <span class="testi-badge">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            Pengajar Terverifikasi
                        </span>
                        <div class="testi-rating">
                            <span class="testi-stars"></span>
                            <span>Rating 5.0 dari 55+ ulasan murid</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Nav controls -->
            <div style="display:flex; align-items:center; gap:14px; margin-top:20px;">
                <button class="testi-btn" id="testi-prev" aria-label="Previous">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <button class="testi-btn" id="testi-next" aria-label="Next">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
                <div class="testi-dots" id="testi-dots">
                    <div class="testi-dot active" data-index="0"></div>
                    <div class="testi-dot" data-index="1"></div>
                    <div class="testi-dot" data-index="2"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• COMMUNITY â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="community-section" id="komunitas">
    <div class="container">
        <h2 class="community-heading reveal reveal-up">Kita tumbuh bersama</h2>

        <div class="community-grid reveal-stagger">

            <div class="comm-card" style="min-height:240px;">
                <div class="comm-card-bg comm-bg-gold">
                    <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=80" alt="Milestone" style="opacity:0.4;">
                </div>
                <div class="comm-card-overlay"></div>
                <div class="comm-card-body">
                    <span class="comm-card-tag">Pencapaian</span>
                    <p class="comm-card-title">Klub Pengajar Jutawan</p>
                    <p class="comm-card-sub">100+ pengajar meraih Rp 100 juta pertama mereka</p>
                </div>
            </div>

            <div class="comm-card" style="min-height:240px;">
                <div class="comm-card-bg comm-bg-dark">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&q=80" alt="Webinar" style="opacity:0.35;">
                </div>
                <div class="comm-card-overlay"></div>
                <div class="comm-card-body">
                    <span class="comm-card-tag">Belajar</span>
                    <p class="comm-card-title">Webinar & Workshop Eksklusif</p>
                    <p class="comm-card-sub">Tiap bulan: strategi mengajar, pemasaran diri, dan lainnya</p>
                </div>
            </div>

            <div class="comm-card" style="min-height:240px;">
                <div class="comm-card-bg comm-bg-rose">
                    <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=600&q=80" alt="Peer support" style="opacity:0.35;">
                </div>
                <div class="comm-card-overlay"></div>
                <div class="comm-card-body">
                    <span class="comm-card-tag">Komunitas</span>
                    <p class="comm-card-title">Dukungan Sesama Pengajar</p>
                    <p class="comm-card-sub">Forum, grup diskusi, dan saling berbagi pengalaman mengajar</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• BIG CTA â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="big-cta-section">
    <h2 class="big-cta-h2 reveal reveal-up">
        Tunjukkan pada dunia<br>apa yang bisa <em>kamu ajarkan</em>
    </h2>
    <div class="big-cta-actions reveal reveal-up" style="transition-delay:0.1s;">
        @auth
            @if(isset($tutorProfile) && $tutorProfile && $tutorProfile->status === 'approved')
                <a href="{{ route('tutor.dashboard') }}" class="btn-green">Ke Dashboard Saya</a>
            @else
                <a href="{{ route('tutor.onboarding.start') }}" class="btn-green">Mulai Mengajar Sekarang</a>
            @endif
        @else
            <a href="{{ route('tutor.onboarding.start') }}" class="btn-green">Mulai Mengajar Sekarang</a>
        @endauth
    </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• FOOTER PROMO â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="footer-promo">
    <div class="container">
        <h3 class="footer-promo-heading reveal reveal-up">Temukan cara mengajar terbaikmu</h3>
        <div class="promo-cards reveal-stagger">

            <div class="promo-card">
                <div class="promo-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h4>Buat kelas perdanamu</h4>
                <p>Siapkan profil, deskripsi keahlian, dan buka sesi pertamamu. Tim kami siap membantu proses onboarding.</p>
                <a href="{{ route('register') }}" onclick="openAuthModal('register');return false;">Buat profil</a>
            </div>

            <div class="promo-card">
                <div class="promo-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <h4>Bantu kami temukan pengajarmu</h4>
                <p>Ceritakan bidang keahlianmu dan kami akan mencocokkanmu dengan pelajar yang tepat secara otomatis.</p>
                <a href="{{ route('register') }}" onclick="openAuthModal('register');return false;">Mulai sekarang</a>
            </div>

            <div class="promo-card">
                <div class="promo-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                </div>
                <h4>Dapatkan tim pengajar untuk institusimu</h4>
                <p>Punya lembaga atau organisasi? Rekrut tim pengajar terbaik untuk program pelatihanmu.</p>
                <a href="{{ route('register') }}" onclick="openAuthModal('register');return false;">Konsultasi gratis</a>
            </div>

        </div>
    </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â• FOOTER â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('landing') }}" class="logo">
                    <img src="{{ asset('images/logo_mentorify.png') }}" alt="Mentorify" style="height:30px; width:30px; object-fit:contain;">
                    Mentorify
                </a>
                <p>Platform belajar online yang menghubungkan para ahli dengan pelajar dari seluruh Indonesia.</p>
            </div>

            <div class="footer-col">
                <h5>Untuk Pengajar</h5>
                <ul>
                    <li><a href="#">Cara Mendaftar</a></li>
                    <li><a href="#">Panduan Pengajar</a></li>
                    <li><a href="#">Kebijakan Pembayaran</a></li>
                    <li><a href="#">Pusat Bantuan</a></li>
                    <li><a href="#">Komunitas</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h5>Untuk Pelajar</h5>
                <ul>
                    <li><a href="{{ route('landing') }}">Cari Pengajar</a></li>
                    <li><a href="#">Kategori Kelas</a></li>
                    <li><a href="#">Cara Kerja</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Ulasan Pelajar</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h5>Perusahaan</h5>
                <ul>
                    <li><a href="{{ route('tentang-kami') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('karier') }}">Karier</a></li>
                    <li><a href="{{ route('blog') }}">Blog</a></li>
                    <li><a href="{{ route('kebijakan-privasi') }}">Kebijakan Privasi</a></li>
                    <li><a href="{{ route('syarat-ketentuan') }}">Syarat & Ketentuan</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>Â© {{ date('Y') }} Mentorify. Hak cipta dilindungi undang-undang.</p>
            <div class="footer-social">
                <a href="#">Instagram</a>
                <a href="#">Twitter / X</a>
                <a href="#">LinkedIn</a>
                <a href="#">YouTube</a>
                <a href="#">TikTok</a>
            </div>
        </div>
    </div>
</footer>

<script>
/* â”€â”€ NAV SCROLL SHADOW â”€â”€ */
const nav = document.getElementById('main-nav');
window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 20);
}, { passive: true });

/* â”€â”€ SCROLL REVEAL â”€â”€ */
const revealEls = document.querySelectorAll('.reveal, .reveal-stagger');
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
revealEls.forEach(el => revealObserver.observe(el));

/* â”€â”€ TABS â”€â”€ */
const tabBtns = document.querySelectorAll('.tab-btn');
const tabPanels = document.querySelectorAll('.tab-panel');

tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        const target = btn.dataset.tab;

        tabBtns.forEach(b => b.classList.remove('active'));
        tabPanels.forEach(p => p.classList.remove('active'));

        btn.classList.add('active');
        const panel = document.getElementById('tab-' + target);
        panel.classList.add('active');

        // Re-trigger stagger animation
        panel.classList.remove('visible');
        void panel.offsetWidth; // reflow
        revealObserver.observe(panel);
    });
});

/* â”€â”€ TESTIMONIAL SLIDER â”€â”€ */
(function () {
    const track  = document.getElementById('testi-track');
    const dots   = document.querySelectorAll('.testi-dot');
    const btnPrev = document.getElementById('testi-prev');
    const btnNext = document.getElementById('testi-next');
    const total   = 3;
    let current   = 0;
    let autoTimer;

    function goTo(idx) {
        current = (idx + total) % total;
        track.style.transform = `translateX(-${current * 100}%)`;
        dots.forEach((d, i) => d.classList.toggle('active', i === current));
    }

    function startAuto() {
        autoTimer = setInterval(() => goTo(current + 1), 5000);
    }

    function resetAuto() {
        clearInterval(autoTimer);
        startAuto();
    }

    btnPrev.addEventListener('click', () => { goTo(current - 1); resetAuto(); });
    btnNext.addEventListener('click', () => { goTo(current + 1); resetAuto(); });

    dots.forEach(d => {
        d.addEventListener('click', () => {
            goTo(parseInt(d.dataset.index));
            resetAuto();
        });
    });

    // Touch/swipe support
    let touchStartX = 0;
    track.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) {
            goTo(diff > 0 ? current + 1 : current - 1);
            resetAuto();
        }
    }, { passive: true });

    startAuto();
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
    <div class="auth-blob-wrap">
        <div class="auth-blob auth-blob-1"></div>
        <div class="auth-blob auth-blob-2"></div>
        <div class="auth-blob auth-blob-3"></div>
    </div>
    <div class="auth-card">
        <button class="auth-close" onclick="closeAuthModal()" aria-label="Tutup">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        {{-- ── PANEL LOGIN ── --}}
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
                        id="login_email" name="email" type="email" value="{{ old('email') }}" required autofocus>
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

        {{-- ── PANEL REGISTER ── --}}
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
                            id="reg_name" name="name" type="text" value="{{ old('name') }}" required placeholder="Nama lengkap">
                        @error('name')<p class="auth-field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="auth-field">
                        <label class="auth-label" for="reg_email">{{ __('Email Address') }}</label>
                        <input class="auth-input {{ $errors->has('email') && old('name') ? 'is-error' : '' }}"
                            id="reg_email" name="email" type="email" value="{{ old('email') }}" required placeholder="email@contoh.com">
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
    function switchAuthPanel(panel) {
        document.querySelectorAll('.auth-panel').forEach(p => p.classList.remove('active'));
        document.getElementById('panel-' + panel).classList.add('active');
        authCard.classList.toggle('auth-card--wide', panel === 'register');
    }

    /* ── Register via AJAX ── */
    document.getElementById('panel-register').querySelector('form')
        .addEventListener('submit', async function(e) {
            e.preventDefault();
            const form    = e.target;
            const btn     = form.querySelector('button[type=submit]');
            const errBox  = form.querySelector('[data-reg-error]');
            btn.disabled  = true;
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
        const code = Array.from(document.querySelectorAll('.otp-digit')).map(i => i.value).join('');
        const errEl = document.getElementById('otp-error');
        const btn   = document.getElementById('btn-verify-otp');
        errEl.textContent = '';
        document.querySelectorAll('.otp-digit').forEach(i => i.classList.remove('is-error'));

        if (code.length < 6) {
            errEl.textContent = 'Masukkan semua 6 digit kode.';
            return;
        }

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
                /* Tampilkan pesan sukses di panel login */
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
                setTimeout(() => {
                    document.getElementById('otp-error').textContent = '';
                    document.getElementById('otp-error').style.color = '';
                }, 3000);
                /* cooldown 30 detik */
                let secs = 30;
                const interval = setInterval(() => {
                    btn.textContent = 'Kirim ulang (' + secs + 's)';
                    if (--secs < 0) { clearInterval(interval); btn.textContent = 'Kirim ulang'; btn.disabled = false; }
                }, 1000);
            } else {
                document.getElementById('otp-error').textContent = data.message || 'Gagal mengirim ulang kode.';
            }
        } catch {
            document.getElementById('otp-error').textContent = 'Gagal terhubung ke server.';
            btn.disabled = false;
        }
    }

    (function () {
        @if($errors->any())
            @if(old('name'))
                openAuthModal('register');
            @else
                openAuthModal('login');
            @endif
        @endif
    })();
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeAuthModal();
    });
</script>

<script>
function toggleTheme() {
    var isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('mentorify-theme', isDark ? 'dark' : 'light');
}
</script>

</body>
</html>