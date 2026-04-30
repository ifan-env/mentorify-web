<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TinyShots | Capture. Polish. Done.</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
            --green: #16a34a;
            --radius: 12px;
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

        /* ── PAGE LOADER ─────────────────────────── */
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

        /* ── LAYOUT ─────────────────────────────── */
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ── NAV ─────────────────────────────────── */
        nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            background: rgba(255,255,255,0.88);
            border-bottom: 1px solid var(--border);
            transition: box-shadow 0.3s;
        }

        nav.scrolled {
            box-shadow: 0 1px 24px rgba(0,0,0,0.07);
        }

        .nav-inner {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 24px;
            height: 56px;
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
            color: var(--text);
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .nav-links a {
            font-size: 14px;
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .nav-links a:hover { color: var(--text); }

        .nav-cta {
            background: var(--text) !important;
            color: #fff !important;
            padding: 7px 16px;
            border-radius: 8px;
            font-size: 13px !important;
            font-weight: 600;
            transition: opacity 0.2s !important;
        }

        .nav-cta:hover { opacity: 0.80 !important; }

        .nav-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid var(--border-strong);
            flex-shrink: 0;
            cursor: pointer;
            transition: transform 0.2s, border-color 0.2s;
            background: var(--surface2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-avatar:hover {
            transform: scale(1.08);
            border-color: var(--text);
        }

        .nav-avatar svg { color: var(--text-dim); }
        .nav-avatar img { width: 100%; height: 100%; object-fit: cover; }

        /* ── HERO ────────────────────────────────── */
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
            max-width: 900px;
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

        /* ── BUTTONS ─────────────────────────────── */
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

        /* ── SECTION BASE ────────────────────────── */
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

        /* ── POPULAR SERVICES CAROUSEL ───────────── */
        .services-section {
            padding: 56px 0;
            overflow: hidden;
        }

        .services-header {
            max-width: 900px;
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
            max-width: 900px;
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
            background: #1a3d2b;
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
        .sc-green  { background: #1a3d2b; }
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

        /* ── AI DIRECTOR SECTION ─────────────────── */
        .ai-director-section {
            padding: 0 24px 56px;
            max-width: 900px;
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

        /* ── FEATURE CARDS ───────────────────────── */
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

        /* ── MORE FEATURES ───────────────────────── */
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

        /* ── TESTIMONIAL ─────────────────────────── */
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

        /* ── FAQ ─────────────────────────────────── */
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

        /* ── PRICING ─────────────────────────────── */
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

        /* ── CTA FOOTER ──────────────────────────── */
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

        /* ── FOOTER ──────────────────────────────── */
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

        /* ── BASE FADE UP ────────────────────────── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── SCROLL REVEAL STATES ────────────────── */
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

        /* ── RESPONSIVE ──────────────────────────── */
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
    </style>
</head>
<body>

<!-- ══════════════ PAGE LOADER ══════════════ -->
<div id="page-loader">
    <div class="loader-logo">
        <svg width="24" height="24" viewBox="0 0 22 22" fill="none">
            <rect width="22" height="22" rx="6" fill="#0a0a0a"/>
            <circle cx="11" cy="11" r="5" stroke="#fff" stroke-width="1.8"/>
            <circle cx="11" cy="11" r="2" fill="#fff"/>
        </svg>
        <span>Mentorify</span>
    </div>
</div>

<!-- ══════════════ NAV ══════════════ -->
<nav id="main-nav">
    <div class="nav-inner">
        <a href="/" class="nav-logo">
            <svg width="22" height="22" viewBox="0 0 22 22" fill="none">
                <rect width="22" height="22" rx="6" fill="#0a0a0a"/>
                <circle cx="11" cy="11" r="5" stroke="#fff" stroke-width="1.8"/>
                <circle cx="11" cy="11" r="2" fill="#fff"/>
            </svg>
            Mentorify
        </a>

        <div class="nav-links">
            <a href="#features" class="hide-mobile">Materi</a>
            <a href="{{ route('pengajar') }}" class="hide-mobile">Jadi Pengajar</a>
            @guest
                <a href="{{ route('login') }}" class="hide-mobile">Masuk</a>
                <a href="{{ route('register') }}" class="nav-cta">Bergabung</a>

                {{-- Avatar hidden untuk guest, tidak ditampilkan --}}
            @endguest

            @auth
                {{-- Tombol Masuk & Bergabung disembunyikan saat sudah login --}}

                {{-- Avatar dengan inisial nama user --}}
                <div class="nav-avatar" title="{{ Auth::user()->name }}" style="background: #0a0a0a; color: #fff; font-size: 13px; font-weight: 700; letter-spacing: -0.01em;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            @endauth
        </div>
    </div>
</nav>

<!-- ══════════════ HERO ══════════════ -->
<div class="hero-wrapper">
    <div class="hero-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        <div class="orb orb-4"></div>
    </div>

    <div class="hero">
        <div class="hero-badge">
            <span class="dot"></span>
            Pengajar — 1K Pengguna Aktif
        </div>

        <h1><span class="shimmer">Membuka Jendela Ilmu</span></h1>

        <p class="hero-sub">
            Cara belajar yang lebih efisien dengan pengajar berpengalaman di bidang mereka.
        </p>

        <div class="hero-actions">
            <a href="#download" class="btn-primary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Unduh Aplikasi Android
            </a>
            <!-- <a href="#pricing" class="btn-price">$39</a> -->
            <!-- <a href="#features" class="btn-price" style="background:transparent; border-color:transparent; color:var(--text-muted); font-size:13px; padding:12px 8px;">See features</a> -->
        </div>

        <p class="hero-note">Dapatkan diskon hingga 50% untuk pengguna baru</p>
        <p class="hero-meta">Rasakan pengalaman pengalaman belajar dengan pengajar yang kamu inginkan</p>

        <div class="avatar-row">
            <a href="#"><img src="https://i.pravatar.cc/40?img=1"  alt="Nico"></a>
            <a href="#"><img src="https://i.pravatar.cc/40?img=5"  alt="Martin"></a>
            <a href="#"><img src="https://i.pravatar.cc/40?img=8"  alt="Woocassh"></a>
            <a href="#"><img src="https://i.pravatar.cc/40?img=11" alt="Asaf"></a>
            <a href="#"><img src="https://i.pravatar.cc/40?img=15" alt="Yeonji"></a>
            <a href="#"><img src="https://i.pravatar.cc/40?img=20" alt="Lucas"></a>
            <a href="#"><img src="https://i.pravatar.cc/40?img=25" alt="Pio"></a>
            <a href="#"><img src="https://i.pravatar.cc/40?img=30" alt="Andi"></a>
            <a href="#"><img src="https://i.pravatar.cc/40?img=33" alt="Stemonte"></a>
        </div>
        <p class="avatar-label">Dipercaya oleh para dosen universitas ternama di Indonesia</p>
    </div>
</div>

<!-- ══════════════ POPULAR SERVICES ══════════════ -->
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

<!-- ══════════════ AI DIRECTOR SECTION ══════════════ -->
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

<!-- ══════════════ FEATURES ══════════════ -->
<div class="container" id="features" style="padding-top: 16px;">

    <div class="feature-block reveal reveal-up">
        <div class="feature-block-inner">
            <div class="feature-text">
                <p class="section-label">Quick access</p>
                <h2 class="section-title">Always one shortcut away</h2>
                <p class="section-desc">TinyShots lives in your menu bar with customizable global shortcuts. Take screenshots from anywhere.</p>
            </div>
            <div class="feature-img">
                <img src="https://images.unsplash.com/photo-1517430816045-df4b7de11d1d?w=600&q=80" alt="Menu bar quick access" style="opacity:0.85;">
            </div>
        </div>
    </div>

    <div class="feature-block reveal reveal-up" style="transition-delay:0.06s;">
        <div class="feature-block-inner reverse">
            <div class="feature-text">
                <p class="section-label">Compositions</p>
                <h2 class="section-title">Combine multiple images</h2>
                <p class="section-desc">Drag and drop multiple screenshots onto the canvas. Auto fan-layout arranges them for you. Scale, rotate, and position freely with snap guides.</p>
            </div>
            <div class="feature-img">
                <img src="https://images.unsplash.com/photo-1561736778-92e52a7769ef?w=600&q=80" alt="Multiple screenshots on canvas" style="opacity:0.85;">
            </div>
        </div>
    </div>

    <div class="feature-wide reveal reveal-scale">
        <div class="feature-wide-text">
            <p class="section-label">Backgrounds</p>
            <h2 class="section-title">180+ wallpapers. Gradients. Your own.</h2>
            <p class="section-desc">Seven themed packs with 180+ wallpapers, plus gradient presets. Add your own backgrounds. Add blur and grain for extra texture.</p>
        </div>
        <div class="feature-wide-img" style="background: linear-gradient(135deg, #f0e6ff 0%, #e6f0ff 25%, #e6fff0 50%, #fffff0 75%, #ffe6e6 100%); min-height: 140px; display:flex; align-items:center; justify-content:center; gap:12px; padding:24px;">
            <div style="width:68px;height:68px;border-radius:10px;background:linear-gradient(135deg,#667eea,#764ba2);box-shadow:0 4px 16px rgba(102,126,234,0.3);"></div>
            <div style="width:68px;height:68px;border-radius:10px;background:linear-gradient(135deg,#f093fb,#f5576c);box-shadow:0 4px 16px rgba(240,147,251,0.3);"></div>
            <div style="width:68px;height:68px;border-radius:10px;background:linear-gradient(135deg,#4facfe,#00f2fe);box-shadow:0 4px 16px rgba(79,172,254,0.3);"></div>
            <div style="width:68px;height:68px;border-radius:10px;background:linear-gradient(135deg,#43e97b,#38f9d7);box-shadow:0 4px 16px rgba(67,233,123,0.3);"></div>
            <div style="width:68px;height:68px;border-radius:10px;background:linear-gradient(135deg,#fa709a,#fee140);box-shadow:0 4px 16px rgba(250,112,154,0.3);"></div>
        </div>
    </div>

    <div class="feature-block reveal reveal-left">
        <div class="feature-block-inner">
            <div class="feature-text">
                <p class="section-label">Annotate</p>
                <h2 class="section-title">Arrows, shapes, text, emojis</h2>
                <p class="section-desc">Three arrow styles with curvature and thickness controls. Rectangles and ellipses with fill, stroke, and corner radius. Text in four fonts with shadow and outline. Drop emojis as stickers.</p>
            </div>
            <div class="feature-img" style="background:#f5f5fa; display:flex; align-items:center; justify-content:center; padding:32px;">
                <div style="position:relative; width:100%; max-width:240px;">
                    <div style="background:#fff; border-radius:12px; padding:20px; border:1px solid rgba(0,0,0,0.08); box-shadow:0 4px 20px rgba(0,0,0,0.06);">
                        <div style="height:10px; background:rgba(0,0,0,0.06); border-radius:4px; margin-bottom:8px; width:80%;"></div>
                        <div style="height:10px; background:rgba(0,0,0,0.06); border-radius:4px; margin-bottom:8px; width:60%;"></div>
                        <div style="height:10px; background:rgba(0,0,0,0.06); border-radius:4px; width:70%;"></div>
                    </div>
                    <svg style="position:absolute;top:-20px;right:-10px;" width="80" height="60" viewBox="0 0 80 60">
                        <path d="M10 50 Q40 10 70 20" stroke="#e05a1e" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        <polygon points="70,20 60,16 68,28" fill="#e05a1e"/>
                    </svg>
                    <div style="position:absolute;top:8px;left:8px;border:2px solid #16a34a;border-radius:4px;width:55px;height:22px;"></div>
                    <div style="position:absolute;bottom:-16px;right:16px;font-size:20px;">🎯</div>
                </div>
            </div>
        </div>
    </div>

    <div class="feature-block reveal reveal-right" style="transition-delay:0.05s;">
        <div class="feature-block-inner reverse">
            <div class="feature-text">
                <p class="section-label">On-device AI</p>
                <h2 class="section-title">Remove backgrounds privately</h2>
                <p class="section-desc">Powered by Apple's Vision framework. Runs entirely on your Mac, nothing leaves your machine. One click and the background is gone.</p>
            </div>
            <div class="feature-img" style="background: repeating-conic-gradient(#ebebeb 0% 25%, #f5f5f5 0% 50%) 0 0 / 20px 20px; display:flex; align-items:center; justify-content:center; padding:32px;">
                <div style="width:110px;height:110px;border-radius:50%;background:linear-gradient(135deg,#a78bfa,#7c3aed);box-shadow:0 0 40px rgba(124,58,237,0.25);"></div>
            </div>
        </div>
    </div>

    <div class="feature-block reveal reveal-left" style="transition-delay:0.05s;">
        <div class="feature-block-inner">
            <div class="feature-text">
                <p class="section-label">Privacy & precision</p>
                <h2 class="section-title">Censor, crop, and flip</h2>
                <p class="section-desc">Blur or pixelate sensitive regions on any layer with adjustable intensity. Crop with an interactive overlay. Flip images horizontal or vertical. All non-destructive.</p>
            </div>
            <div class="feature-img" style="background:#f8f8f8; display:flex; align-items:center; justify-content:center; padding:32px;">
                <div style="background:#fff; border-radius:12px; padding:20px; width:210px; border:1px solid rgba(0,0,0,0.08); box-shadow:0 4px 20px rgba(0,0,0,0.06);">
                    <div style="height:12px; background:rgba(0,0,0,0.06); border-radius:4px; margin-bottom:10px;"></div>
                    <div style="height:36px; background: repeating-conic-gradient(#e5e5e5 0% 25%, #f0f0f0 0% 50%) 0 0 / 8px 8px; border-radius:6px; margin-bottom:10px;"></div>
                    <div style="height:12px; background:rgba(0,0,0,0.06); border-radius:4px; width:70%;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="feature-wide reveal reveal-flip">
        <div class="feature-wide-text">
            <p class="section-label">Automation</p>
            <h2 class="section-title">CLI for agents and scripts</h2>
            <p class="section-desc">A full command-line interface for batch processing with preset support. Run it from scripts, or let an AI agent like Claude Code generate polished visuals for you automatically.</p>
        </div>
        <div class="feature-wide-img" style="background:#0d0d0d; min-height:130px; padding:22px 26px; font-family:'SF Mono','Fira Code',monospace; font-size:13px; line-height:1.9;">
            <span style="color:#555;">$</span> <span style="color:#a78bfa;">tinyshots</span> <span style="color:#22c55e;">capture</span> <span style="color:#f5f5f5;">--preset minimal --output ./shots/hero.png</span><br>
            <span style="color:#555;">$</span> <span style="color:#a78bfa;">tinyshots</span> <span style="color:#22c55e;">batch</span> <span style="color:#f5f5f5;">./raw/*.png --bg gradient-ocean --shadow lg</span><br>
            <span style="color:#22c55e;">✔</span> <span style="color:#888;">Processed 12 images in 1.4s</span>
        </div>
    </div>

    <!-- AND MORE -->
    <div style="padding: 56px 0 0;">
        <p class="more-section-title reveal reveal-up">And a whole lot more</p>
        <p class="more-section-sub reveal reveal-up" style="transition-delay:0.07s;">Everything you need to go from raw screenshot to polished visual.</p>

        <div class="more-grid reveal-stagger">
            <div class="more-item">
                <h4>Shadows</h4>
                <p>Add shadows to any element. Choose between even or directed with full control over angle and intensity.</p>
            </div>
            <div class="more-item">
                <h4>Inset borders</h4>
                <p>Automatic color-matched borders pulled from the edges of your images.</p>
            </div>
            <div class="more-item">
                <h4>Direct Edit mode</h4>
                <p>Crop, censor, remove backgrounds, or annotate without any canvas styling. Exports with transparency.</p>
            </div>
            <div class="more-item">
                <h4>Flexible export</h4>
                <p>PNG, JPEG, or HEIF. Set quality, scale resolution, or copy straight to clipboard.</p>
            </div>
            <div class="more-item">
                <h4>Reusable presets</h4>
                <p>Save your favorite canvas setup and apply it to any new screenshot in one click.</p>
            </div>
            <div class="more-item">
                <h4>Keyboard-first</h4>
                <p>Full shortcut support. Nudge, duplicate, select all, undo/redo, cut/copy/paste.</p>
            </div>
        </div>
    </div>

</div>

<!-- ══════════════ TESTIMONIAL ══════════════ -->
<div class="container testimonial-section">
    <div class="testimonial-card reveal reveal-scale">
        <p class="testimonial-quote">TinyShots is ScreenStudio for screenshots.</p>
        <div class="testimonial-author">
            <img src="https://i.pravatar.cc/80?img=1" alt="Nico Jeannen">
            <div>
                <p class="testimonial-author-name">Nico Jeannen</p>
                <p class="testimonial-author-handle">53K+ followers on 𝕏</p>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════ FAQ ══════════════ -->
<div class="container faq-section">
    <h2 class="faq-title reveal reveal-up">Frequently asked questions</h2>
    <div class="faq-list reveal reveal-up" style="transition-delay:0.1s;">
        <div class="faq-item open">
            <button class="faq-question" onclick="toggleFaq(this)">
                Is this a subscription?
                <span class="faq-icon">+</span>
            </button>
            <p class="faq-answer">No. TinyShots is a one-time purchase. You own it and get free updates. If we ever add cloud-based features, those may be priced separately.</p>
        </div>
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                Does it work offline?
                <span class="faq-icon">+</span>
            </button>
            <p class="faq-answer">Yes, completely. TinyShots runs entirely on your Mac. No internet connection required, no data leaves your machine.</p>
        </div>
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                What macOS version do I need?
                <span class="faq-icon">+</span>
            </button>
            <p class="faq-answer">macOS Sonoma (14) or later. TinyShots is a universal binary that runs natively on both Intel and Apple Silicon Macs.</p>
        </div>
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                What export formats are supported?
                <span class="faq-icon">+</span>
            </button>
            <p class="faq-answer">PNG, JPEG, and HEIF. You can set quality, scale resolution, and copy directly to your clipboard.</p>
        </div>
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                Can I get a refund?
                <span class="faq-icon">+</span>
            </button>
            <p class="faq-answer">Yes. 30-day money-back guarantee, no questions asked.</p>
        </div>
    </div>
</div>

<!-- ══════════════ PRICING ══════════════ -->
<div class="container pricing-section" id="pricing">
    <h2 class="pricing-title reveal reveal-up">Early bird pricing</h2>
    <p class="pricing-sub reveal reveal-up" style="transition-delay:0.07s;">The price goes up with every batch sold. Early supporters pay less.</p>

    <div class="price-timeline reveal reveal-scale" style="transition-delay:0.1s;">
        <div class="price-step">
            <p class="date">Mar 22</p>
            <p class="amount" style="color:var(--text-dim);">$9</p>
        </div>
        <div class="price-step">
            <p class="date">Mar 23</p>
            <p class="amount" style="color:var(--text-dim);">$19</p>
        </div>
        <div class="price-step">
            <p class="date">Mar 24</p>
            <p class="amount" style="color:var(--text-dim);">$29</p>
        </div>
        <div class="price-step current">
            <p class="date">Now</p>
            <p class="amount">$39</p>
            <span class="tag">Current</span>
        </div>
        <div class="price-step next">
            <p class="date">Next</p>
            <p class="amount">$49</p>
            <span class="tag">↑ Next</span>
        </div>
    </div>

    <p class="pricing-note reveal reveal-fade" style="transition-delay:0.15s;">97 spots left before price increases to $49</p>

    <div class="pricing-features reveal reveal-up" style="transition-delay:0.18s;">
        <div class="pricing-feat">
            <span class="check">✓</span>
            <span><strong style="color:var(--text);">Lifetime updates included</strong> — Early bird buyers get free updates forever. Later, updates will be included for 1 year only. Lock in lifetime updates now.</span>
        </div>
        <div class="pricing-feat">
            <span class="check">✓</span>
            One-time purchase, no subscription
        </div>
        <div class="pricing-feat">
            <span class="check">✓</span>
            30-day money-back guarantee
        </div>
        <div class="pricing-feat">
            <span class="check">✓</span>
            Fully offline, no data leaves your Mac
        </div>
    </div>

    <p style="font-size:12px; color:var(--text-dim); text-align:center; margin-bottom:24px;">
        Cloud-based features, if ever added, may be priced separately.
    </p>

    <div class="pricing-cta reveal reveal-up" style="transition-delay:0.2s;">
        <a href="#download" class="btn-primary" style="font-size:15px; padding:13px 26px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Download for Mac — $39
        </a>
    </div>
</div>

<!-- ══════════════ CTA ══════════════ -->
<div class="container cta-section" id="download">
    <div class="cta-card reveal reveal-scale">
        <div style="width:44px;height:44px;border-radius:12px;margin:0 auto 18px;overflow:hidden;">
            <svg width="44" height="44" viewBox="0 0 44 44" fill="none">
                <rect width="44" height="44" rx="12" fill="#0a0a0a"/>
                <circle cx="22" cy="22" r="9" stroke="#fff" stroke-width="2.5"/>
                <circle cx="22" cy="22" r="3.5" fill="#fff"/>
            </svg>
        </div>
        <h2 class="cta-title">Ready to try TinyShots?</h2>
        <p class="cta-sub">Start making beautiful screenshots in seconds.</p>
        <div style="display:flex; align-items:center; justify-content:center; gap:12px; flex-wrap:wrap;">
            <a href="#" class="btn-primary" style="font-size:15px; padding:13px 26px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Download for Mac
            </a>
            <a href="#pricing" class="btn-price" style="font-size:15px; padding:13px 26px;">$39</a>
        </div>
        <p class="cta-note">One-time purchase. Fully offline. 30-day money-back guarantee.</p>
    </div>
</div>

<!-- ══════════════ FOOTER ══════════════ -->
<footer>
    <div class="container">
        <div class="footer-inner">
            <a href="/" class="footer-logo">
                <svg width="20" height="20" viewBox="0 0 22 22" fill="none">
                    <rect width="22" height="22" rx="6" fill="#0a0a0a"/>
                    <circle cx="11" cy="11" r="5" stroke="#fff" stroke-width="1.8"/>
                    <circle cx="11" cy="11" r="2" fill="#fff"/>
                </svg>
                TinyShots
            </a>
            <div class="footer-links">
                <a href="#features">Features</a>
                <a href="#download">Download</a>
                <a href="#">Legal Notice</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<script>
    /* ── PAGE LOADER ── */
    window.addEventListener('load', () => {
        setTimeout(() => {
            document.getElementById('page-loader').classList.add('hidden');
        }, 700);
    });

    /* ── NAV SCROLL SHADOW ── */
    const nav = document.getElementById('main-nav');
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });

    /* ── FAQ TOGGLE ── */
    function toggleFaq(btn) {
        const item = btn.closest('.faq-item');
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item.open').forEach(el => el.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
    }

    /* ── SCROLL REVEAL ── */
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

    /* ── SERVICES CAROUSEL ── */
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
</script>

</body>
</html>