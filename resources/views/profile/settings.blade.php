<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan | Mentorify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #dfe3e8;
            color: #2d3748;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            font-size: 14px;
        }

        /* ══ NAVBAR ══════════════════════════════════════════════ */
        .top-nav {
            background: #fff;
            border-bottom: 1px solid #e8ecf0;
            height: 56px;
            display: flex;
            align-items: center;
        }
        .nav-inner {
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .nav-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 700;
            color: #1a202c;
            text-decoration: none;
            letter-spacing: -0.01em;
        }
        .nav-logo-box {
            width: 28px; height: 28px;
            background: #1a202c;
            border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
        }
        .nav-links-center {
            display: flex;
            align-items: center;
            gap: 28px;
        }
        .nav-links-center a {
            font-size: 12px;
            font-weight: 600;
            color: #4a5568;
            text-decoration: none;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            transition: color 0.18s;
        }
        .nav-links-center a:hover { color: #1a202c; }
        .nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .nav-btn {
            padding: 7px 16px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.18s, border-color 0.18s;
            letter-spacing: 0.02em;
        }
        .nav-btn-outline {
            background: none;
            color: #4a5568;
            border: 1.5px solid #cbd5e0;
        }
        .nav-btn-outline:hover { border-color: #a0aec0; color: #1a202c; }
        .nav-btn-fill {
            background: #B088DE;
            color: #fff;
            border: 1.5px solid #B088DE;
        }
        .nav-btn-fill:hover { background: #9B6FCC; border-color: #9B6FCC; }

        /* ══ PAGE WRAPPER ════════════════════════════════════════ */
        .page {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px 24px 80px;
        }

        /* ══ BREADCRUMB ══════════════════════════════════════════ */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            color: #718096;
            margin-bottom: 16px;
            cursor: pointer;
        }
        .breadcrumb a {
            display: flex;
            align-items: center;
            gap: 4px;
            color: #718096;
            text-decoration: none;
            transition: color 0.18s;
        }
        .breadcrumb a:hover { color: #2d3748; }

        /* ══ PROFILE HEADER CARD ═════════════════════════════════ */
        .profile-header-card {
            background: #fff;
            border: 1px solid #e8ecf0;
            border-radius: 6px;
            padding: 24px 28px 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }
        .profile-header-top {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #edf2f7;
        }

        /* Photo */
        .ph-avatar {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            background: linear-gradient(135deg, #B088DE, #9B6FCC);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
            border: 3px solid #fff;
            box-shadow: 0 0 0 2px #e9d5ff;
        }

        /* Middle info */
        .ph-info { flex: 1; }
        .ph-name {
            font-size: 22px;
            font-weight: 700;
            color: #1a202c;
            letter-spacing: -0.02em;
            margin-bottom: 3px;
        }
        .ph-role {
            font-size: 13.5px;
            color: #718096;
            margin-bottom: 8px;
        }
        .ph-company {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12.5px;
            color: #B088DE;
            font-weight: 500;
            text-decoration: none;
            margin-bottom: 14px;
        }
        .ph-company:hover { text-decoration: underline; }
        .ph-actions {
            display: flex;
            gap: 10px;
        }
        .btn-contact {
            padding: 8px 22px;
            background: #B088DE;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.18s;
        }
        .btn-contact:hover { background: #9B6FCC; }
        .btn-resume {
            padding: 8px 22px;
            background: none;
            color: #4a5568;
            border: 1.5px solid #cbd5e0;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: border-color 0.18s, color 0.18s;
        }
        .btn-resume:hover { border-color: #a0aec0; color: #1a202c; }

        /* Right stats */
        .ph-stats {
            flex-shrink: 0;
            width: 300px;
            padding-left: 24px;
            border-left: 1px solid #edf2f7;
        }
        .ph-price {
            font-size: 22px;
            font-weight: 700;
            color: #1a202c;
            letter-spacing: -0.02em;
            margin-bottom: 12px;
        }
        .ph-stat-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px 0;
        }
        .ph-stat-label {
            font-size: 12.5px;
            color: #718096;
            font-weight: 400;
        }
        .ph-stat-value {
            font-size: 12.5px;
            color: #2d3748;
            font-weight: 500;
            text-align: right;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .badge-available {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            background: #c6f6d5;
            color: #276749;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-available::before {
            content: '';
            width: 6px; height: 6px;
            border-radius: 50%;
            background: #38a169;
        }

        /* Social icons row */
        .ph-social {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 0 0;
            margin-top: 4px;
        }
        .ph-social a {
            color: #a0aec0;
            transition: color 0.18s;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        .ph-social a:hover { color: #4a5568; }

        /* ══ TABS ════════════════════════════════════════════════ */
        .profile-tabs {
            display: flex;
            gap: 4px;
            padding: 0 4px;
            margin-top: 4px;
        }
        .tab-link {
            padding: 12px 16px;
            font-size: 13.5px;
            font-weight: 500;
            color: #718096;
            cursor: pointer;
            border: none;
            background: none;
            font-family: inherit;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
            transition: color 0.18s, border-color 0.18s;
        }
        .tab-link:hover { color: #2d3748; }
        .tab-link.active { color: #B088DE; border-bottom-color: #B088DE; font-weight: 600; }

        /* ══ THREE-COLUMN LAYOUT ═════════════════════════════════ */
        .content-area {
            margin-top: 16px;
            display: grid;
            grid-template-columns: 180px 1fr 240px;
            gap: 16px;
            align-items: start;
        }

        /* ── Tab panels ── */
        .tab-panel { display: none; }
        .tab-panel.active { display: contents; }

        /* ══ LEFT COLUMN ═════════════════════════════════════════ */
        .left-col { display: flex; flex-direction: column; gap: 12px; }
        .left-card {
            background: #fff;
            border: 1px solid #e8ecf0;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .left-card-title {
            padding: 12px 16px 8px;
            font-size: 10px;
            font-weight: 700;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            border-bottom: 1px solid #f7fafc;
        }
        .left-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            font-size: 13px;
            color: #4a5568;
            border-bottom: 1px solid #f7fafc;
            cursor: pointer;
            transition: background 0.15s;
            text-decoration: none;
        }
        .left-item:last-child { border-bottom: none; }
        .left-item:hover { background: #f7fafc; }
        .left-item svg { flex-shrink: 0; color: #a0aec0; }

        /* ══ MIDDLE COLUMN ═══════════════════════════════════════ */
        .middle-col { display: flex; flex-direction: column; gap: 12px; }
        .mid-card {
            background: #fff;
            border: 1px solid #e8ecf0;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .mid-card-title {
            padding: 14px 20px 10px;
            font-size: 10px;
            font-weight: 700;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            border-bottom: 1px solid #f7fafc;
        }
        .mid-card-body { padding: 16px 20px 20px; }

        /* ══ RIGHT COLUMN ════════════════════════════════════════ */
        .right-col { display: flex; flex-direction: column; gap: 12px; }
        .right-card {
            background: #fff;
            border: 1px solid #e8ecf0;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .right-card-title {
            padding: 12px 16px 8px;
            font-size: 10px;
            font-weight: 700;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            border-bottom: 1px solid #f7fafc;
        }
        .right-card-body { padding: 16px; }

        /* ══ FORM ELEMENTS ═══════════════════════════════════════ */
        .form-row { margin-bottom: 16px; }
        .form-row:last-of-type { margin-bottom: 0; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 5px;
        }
        .form-input {
            width: 100%;
            padding: 8px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 5px;
            font-size: 13.5px;
            font-family: inherit;
            color: #2d3748;
            background: #fff;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input:focus {
            border-color: #B088DE;
            box-shadow: 0 0 0 3px rgba(176,136,222,0.12);
        }
        .form-input::placeholder { color: #cbd5e0; }
        .form-hint  { font-size: 11.5px; color: #a0aec0; margin-top: 4px; }
        .form-error { font-size: 11.5px; color: #e53e3e; margin-top: 4px; }
        .form-footer {
            padding: 12px 20px;
            border-top: 1px solid #f7fafc;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }
        .btn-save {
            padding: 7px 18px;
            background: #B088DE;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 12.5px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.18s;
        }
        .btn-save:hover { background: #9B6FCC; }
        .btn-cancel {
            padding: 7px 14px;
            background: none;
            color: #718096;
            border: 1.5px solid #e2e8f0;
            border-radius: 4px;
            font-size: 12.5px;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            transition: border-color 0.18s;
        }
        .btn-cancel:hover { border-color: #a0aec0; }

        /* ══ ALERT ═══════════════════════════════════════════════ */
        .alert {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border-radius: 5px;
            font-size: 12.5px;
            font-weight: 500;
            margin-bottom: 14px;
        }
        .alert-ok  { background: #f0fff4; border: 1px solid #9ae6b4; color: #276749; }
        .alert-err { background: #fff5f5; border: 1px solid #fed7d7; color: #c53030; }
        .alert-inf { background: #faf5ff; border: 1px solid #e9d5ff; color: #6b46c1; }

        /* ══ STRENGTH BARS ═══════════════════════════════════════ */
        .strength-wrap { display: flex; gap: 4px; margin-top: 6px; }
        .s-bar {
            height: 3px;
            flex: 1;
            border-radius: 999px;
            background: #e2e8f0;
            transition: background 0.3s;
        }

        /* ══ INFO ROWS (right sidebar) ═══════════════════════════ */
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 7px 0;
            border-bottom: 1px solid #f7fafc;
            font-size: 12.5px;
        }
        .info-row:last-child { border-bottom: none; }
        .info-lbl { color: #718096; }
        .info-val { color: #2d3748; font-weight: 500; text-align: right; }

        /* ══ TIPS LIST ═══════════════════════════════════════════ */
        .tip-item {
            display: flex;
            gap: 9px;
            align-items: flex-start;
            padding: 7px 0;
            border-bottom: 1px solid #f7fafc;
            font-size: 12.5px;
            color: #4a5568;
        }
        .tip-item:last-child { border-bottom: none; }
        .tip-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: #B088DE;
            flex-shrink: 0;
            margin-top: 5px;
        }

        /* ══ DANGER CARD ═════════════════════════════════════════ */
        .danger-mid-card { border-color: #feb2b2 !important; }
        .danger-mid-card .mid-card-title { background: #fff5f5; color: #c53030 !important; border-bottom-color: #fed7d7; }
        .btn-delete {
            padding: 7px 18px;
            background: none;
            color: #e53e3e;
            border: 1.5px solid #feb2b2;
            border-radius: 4px;
            font-size: 12.5px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.18s, border-color 0.18s;
        }
        .btn-delete:hover { background: #fff5f5; border-color: #e53e3e; }

        /* ══ MODAL ═══════════════════════════════════════════════ */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.48);
            z-index: 999;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.open { display: flex; }
        .modal {
            background: #fff;
            border-radius: 8px;
            width: 100%;
            max-width: 400px;
            margin: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.20);
            overflow: hidden;
        }
        .modal-head { padding: 20px 22px 16px; border-bottom: 1px solid #f0f0f0; }
        .modal-head h3 { font-size: 16px; font-weight: 700; color: #1a202c; }
        .modal-head p  { font-size: 13px; color: #718096; margin-top: 4px; line-height: 1.6; }
        .modal-body { padding: 18px 22px; }
        .modal-foot { padding: 12px 22px; border-top: 1px solid #f0f0f0; display: flex; gap: 8px; justify-content: flex-end; }
        .btn-m-cancel { padding: 7px 16px; background: none; color: #718096; border: 1.5px solid #e2e8f0; border-radius: 4px; font-size: 12.5px; font-weight: 500; font-family: inherit; cursor: pointer; }
        .btn-m-del    { padding: 7px 16px; background: #e53e3e; color: #fff; border: none; border-radius: 4px; font-size: 12.5px; font-weight: 600; font-family: inherit; cursor: pointer; }

        /* ══ RESPONSIVE ══════════════════════════════════════════ */
        @media (max-width: 860px) {
            .content-area { grid-template-columns: 1fr; }
            .tab-panel.active { display: flex; flex-direction: column; gap: 12px; }
            .ph-stats { display: none; }
            .nav-links-center { display: none; }
        }
    </style>
</head>
<body>

{{-- ══ NAVBAR ══════════════════════════════════════════════════════════════ --}}
<nav class="top-nav">
    <div class="nav-inner">
        <a href="/" class="nav-logo">
            <div class="nav-logo-box">
                <svg width="14" height="14" viewBox="0 0 22 22" fill="none">
                    <circle cx="11" cy="11" r="5" stroke="#fff" stroke-width="1.8"/>
                    <circle cx="11" cy="11" r="2" fill="#fff"/>
                </svg>
            </div>
            Mentorify
        </a>
        <div class="nav-links-center">
            <a href="{{ route('landing') }}">BERANDA</a>
            <a href="{{ route('pengajar') }}">JADI PENGAJAR</a>
            <a href="#">CARI TUTOR</a>
        </div>
        <div class="nav-right">
            <a href="{{ route('landing') }}" class="nav-btn nav-btn-outline">Kembali</a>
            <a href="{{ route('tutor.onboarding.start') }}" class="nav-btn nav-btn-fill">Mulai Mengajar</a>
        </div>
    </div>
</nav>

{{-- ══ PAGE ═════════════════════════════════════════════════════════════════ --}}
<div class="page">

    {{-- BREADCRUMB --}}
    <div class="breadcrumb">
        <a href="{{ url()->previous() }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Kembali ke halaman sebelumnya
        </a>
    </div>

    {{-- ══ PROFILE HEADER CARD ══════════════════════════════════════════════ --}}
    <div class="profile-header-card">
        <div class="profile-header-top">

            {{-- Avatar --}}
            <div class="ph-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>

            {{-- Info --}}
            <div class="ph-info">
                <div class="ph-name">{{ Auth::user()->name }}</div>
                <div class="ph-role">{{ Auth::user()->email }}</div>
                <a href="#" class="ph-company">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                    {{ Auth::user()->role?->name ?? 'Member' }} · Mentorify
                </a>
                <div class="ph-actions">
                    <button class="btn-contact" onclick="switchTab('profil',0)">Edit Profil</button>
                    <button class="btn-resume" onclick="switchTab('keamanan',1)">Ubah Kata Sandi</button>
                </div>
            </div>

            {{-- Stats --}}
            <div class="ph-stats">
                <div class="ph-price">{{ Auth::user()->wallet?->balance ? 'Rp '.number_format(Auth::user()->wallet->balance,0,',','.') : 'Rp 0' }}</div>
                <div class="ph-stat-row">
                    <span class="ph-stat-label">Status</span>
                    <span class="ph-stat-value"><span class="badge-available">aktif</span></span>
                </div>
                <div class="ph-stat-row">
                    <span class="ph-stat-label">Email</span>
                    <span class="ph-stat-value">
                        @if(Auth::user()->email_verified_at)
                            <span style="color:#38a169;font-weight:600;">✓ Terverifikasi</span>
                        @else
                            <span style="color:#d69e2e;">Belum diverifikasi</span>
                        @endif
                    </span>
                </div>
                <div class="ph-stat-row">
                    <span class="ph-stat-label">Bergabung</span>
                    <span class="ph-stat-value">{{ Auth::user()->created_at?->translatedFormat('d M Y') ?? '-' }}</span>
                </div>
                <div class="ph-stat-row">
                    <span class="ph-stat-label">Login via</span>
                    <span class="ph-stat-value">{{ Auth::user()->google_id ? 'Google' : 'Email' }}</span>
                </div>

                {{-- Social icons --}}
                <div class="ph-social">
                    <a href="#" title="GitHub">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0 1 12 6.844a9.59 9.59 0 0 1 2.504.337c1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0 0 22 12.017C22 6.484 17.522 2 12 2z"/></svg>
                    </a>
                    <a href="#" title="Twitter/X">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="#" title="LinkedIn">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="#" title="Instagram">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
                    </a>
                </div>
            </div>

        </div>

        {{-- TABS inside the card --}}
        <div class="profile-tabs">
            <button class="tab-link active" id="tab-profil"    onclick="switchTab('profil',0)">Profil</button>
            <button class="tab-link"         id="tab-keamanan" onclick="switchTab('keamanan',1)">Keamanan</button>
            <button class="tab-link"         id="tab-hapus"    onclick="switchTab('hapus',2)" style="color:#e53e3e;">Hapus Akun</button>
        </div>
    </div>{{-- /.profile-header-card --}}

    {{-- ══ THREE-COLUMN CONTENT ══════════════════════════════════════════════ --}}
    <div class="content-area">

        {{-- ── TAB: PROFIL ──────────────────────────────────────────────────── --}}
        <div class="tab-panel active" id="panel-profil">

            {{-- LEFT --}}
            <div class="left-col">
                <div class="left-card">
                    <div class="left-card-title">Navigasi</div>
                    <a href="{{ route('landing') }}" class="left-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        Beranda
                    </a>
                    @if(Auth::user()->role?->name === 'tutor')
                    <a href="{{ route('tutor.dashboard') }}" class="left-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        Dashboard
                    </a>
                    @endif
                    <a href="{{ route('tutor.onboarding.start') }}" class="left-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Jadi Tutor
                    </a>
                    <a href="#" onclick="switchTab('keamanan',1);return false;" class="left-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Keamanan
                    </a>
                </div>
            </div>

            {{-- MIDDLE --}}
            <div class="middle-col">
                <div class="mid-card">
                    <div class="mid-card-title">Informasi Akun</div>
                    <div class="mid-card-body">

                        @if(session('status') === 'profile-updated')
                            <div class="alert alert-ok">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                Profil berhasil diperbarui.
                            </div>
                        @endif
                        @if($errors->any() && !$errors->updatePassword->any() && !$errors->userDeletion->any())
                            <div class="alert alert-err">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('profile.update') }}" id="form-profil">
                            @csrf
                            @method('PATCH')
                            <div class="form-row">
                                <label class="form-label" for="name">Nama Lengkap</label>
                                <input class="form-input" type="text" id="name" name="name"
                                    value="{{ old('name', Auth::user()->name) }}" required autocomplete="name">
                                @error('name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-row">
                                <label class="form-label" for="email">Alamat Email</label>
                                <input class="form-input" type="email" id="email" name="email"
                                    value="{{ old('email', Auth::user()->email) }}" required autocomplete="email">
                                @if(Auth::user()->email_verified_at)
                                    <p class="form-hint">✓ Email terverifikasi</p>
                                @else
                                    <p class="form-hint" style="color:#d69e2e;">Email belum terverifikasi</p>
                                @endif
                                @error('email')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </form>
                    </div>
                    <div class="form-footer">
                        <button type="reset" form="form-profil" class="btn-cancel">Batal</button>
                        <button type="submit" form="form-profil" class="btn-save">Simpan</button>
                    </div>
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="right-col">
                <div class="right-card">
                    <div class="right-card-title">Ringkasan Akun</div>
                    <div class="right-card-body">
                        <div class="info-row"><span class="info-lbl">Peran</span><span class="info-val">{{ Auth::user()->role?->name ?? 'Member' }}</span></div>
                        <div class="info-row"><span class="info-lbl">Bergabung</span><span class="info-val">{{ Auth::user()->created_at?->format('d M Y') ?? '-' }}</span></div>
                        <div class="info-row"><span class="info-lbl">Login via</span><span class="info-val">{{ Auth::user()->google_id ? 'Google' : 'Email' }}</span></div>
                        <div class="info-row"><span class="info-lbl">Saldo</span><span class="info-val">{{ Auth::user()->wallet ? 'Rp '.number_format(Auth::user()->wallet->balance,0,',','.') : 'Rp 0' }}</span></div>
                    </div>
                </div>
            </div>

        </div>{{-- /#panel-profil --}}

        {{-- ── TAB: KEAMANAN ─────────────────────────────────────────────────── --}}
        <div class="tab-panel" id="panel-keamanan">

            {{-- LEFT --}}
            <div class="left-col">
                <div class="left-card">
                    <div class="left-card-title">Tips</div>
                    @foreach(['Min. 8 karakter', 'Huruf besar & kecil', 'Sertakan angka', 'Tambah simbol'] as $t)
                    <div class="left-item" style="cursor:default;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#B088DE" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        {{ $t }}
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- MIDDLE --}}
            <div class="middle-col">
                <div class="mid-card">
                    <div class="mid-card-title">Ubah Kata Sandi</div>
                    <div class="mid-card-body">

                        @if(session('status') === 'password-updated')
                            <div class="alert alert-ok">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                Kata sandi berhasil diperbarui.
                            </div>
                        @endif
                        @if($errors->updatePassword->any())
                            <div class="alert alert-err">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $errors->updatePassword->first() }}
                            </div>
                        @endif
                        @if(Auth::user()->google_id && !Auth::user()->password)
                            <div class="alert alert-inf">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                Akun Anda terdaftar via Google. Buat kata sandi untuk login dengan email.
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.update') }}" id="form-password">
                            @csrf
                            @method('PUT')
                            @unless(Auth::user()->google_id && !Auth::user()->password)
                            <div class="form-row">
                                <label class="form-label" for="current_password">Kata Sandi Saat Ini</label>
                                <input class="form-input" type="password" id="current_password" name="current_password" autocomplete="current-password">
                                @error('current_password', 'updatePassword')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            @endunless
                            <div class="form-row">
                                <label class="form-label" for="password">Kata Sandi Baru</label>
                                <input class="form-input" type="password" id="password" name="password"
                                    autocomplete="new-password" oninput="calcStrength(this.value)">
                                <div class="strength-wrap">
                                    <div class="s-bar" id="sb1"></div><div class="s-bar" id="sb2"></div>
                                    <div class="s-bar" id="sb3"></div><div class="s-bar" id="sb4"></div>
                                </div>
                                @error('password', 'updatePassword')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-row">
                                <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                                <input class="form-input" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                                @error('password_confirmation', 'updatePassword')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </form>
                    </div>
                    <div class="form-footer">
                        <button type="reset" form="form-password" class="btn-cancel">Batal</button>
                        <button type="submit" form="form-password" class="btn-save">Perbarui</button>
                    </div>
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="right-col">
                <div class="right-card">
                    <div class="right-card-title">Keamanan Akun</div>
                    <div class="right-card-body">
                        <div class="tip-item"><div class="tip-dot"></div><span>Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol.</span></div>
                        <div class="tip-item"><div class="tip-dot"></div><span>Jangan gunakan kata sandi yang sama di situs lain.</span></div>
                        <div class="tip-item"><div class="tip-dot"></div><span>Hindari informasi pribadi seperti nama atau tanggal lahir.</span></div>
                    </div>
                </div>
            </div>

        </div>{{-- /#panel-keamanan --}}

        {{-- ── TAB: HAPUS AKUN ──────────────────────────────────────────────── --}}
        <div class="tab-panel" id="panel-hapus">

            {{-- LEFT --}}
            <div class="left-col">
                <div class="left-card">
                    <div class="left-card-title">Perlu diketahui</div>
                    @foreach(['Data tidak bisa dipulihkan', 'Saldo akan hangus', 'Sesi aktif berakhir'] as $item)
                    <div class="left-item" style="cursor:default;color:#e53e3e;font-size:12px;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        {{ $item }}
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- MIDDLE --}}
            <div class="middle-col">
                <div class="mid-card danger-mid-card">
                    <div class="mid-card-title">Hapus Akun</div>
                    <div class="mid-card-body">
                        @if($errors->userDeletion->any())
                            <div class="alert alert-err">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $errors->userDeletion->first() }}
                            </div>
                        @endif
                        <p style="font-size:13.5px;color:#4a5568;line-height:1.7;margin-bottom:18px;">
                            Setelah akun dihapus, semua data termasuk profil dan riwayat akan
                            <strong style="color:#1a202c;">dihapus secara permanen</strong>.
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                        <button type="button" class="btn-delete"
                            onclick="document.getElementById('modal-delete').classList.add('open')">
                            Hapus Akun Saya
                        </button>
                    </div>
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="right-col">
                <div class="right-card">
                    <div class="right-card-title">Sebelum Menghapus</div>
                    <div class="right-card-body">
                        <div class="tip-item"><div class="tip-dot" style="background:#e53e3e;"></div><span>Unduh riwayat sesi Anda terlebih dahulu.</span></div>
                        <div class="tip-item"><div class="tip-dot" style="background:#e53e3e;"></div><span>Pastikan tidak ada saldo tersisa di akun.</span></div>
                        <div class="tip-item"><div class="tip-dot" style="background:#e53e3e;"></div><span>Batalkan semua janji sesi yang masih aktif.</span></div>
                    </div>
                </div>
            </div>

        </div>{{-- /#panel-hapus --}}

    </div>{{-- /.content-area --}}

</div>{{-- /.page --}}

{{-- ══ MODAL HAPUS AKUN ════════════════════════════════════════════════════ --}}
<div class="modal-overlay" id="modal-delete">
    <div class="modal">
        <div class="modal-head">
            <h3>Hapus Akun?</h3>
            <p>Masukkan kata sandi untuk mengonfirmasi. Tindakan ini tidak dapat dibatalkan.</p>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ route('profile.destroy') }}" id="form-delete">
                @csrf
                @method('DELETE')
                <div class="form-row">
                    <label class="form-label" for="delete_password">Kata Sandi</label>
                    <input class="form-input" type="password" id="delete_password" name="password" placeholder="Masukkan kata sandi Anda">
                    @error('password', 'userDeletion')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </form>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn-m-cancel"
                onclick="document.getElementById('modal-delete').classList.remove('open')">Batal</button>
            <button type="submit" form="form-delete" class="btn-m-del">Ya, Hapus Akun</button>
        </div>
    </div>
</div>

<script>
    const TAB_IDS = ['profil', 'keamanan', 'hapus'];
    const tabBtns = [
        document.getElementById('tab-profil'),
        document.getElementById('tab-keamanan'),
        document.getElementById('tab-hapus'),
    ];

    function switchTab(id, idx) {
        TAB_IDS.forEach(t => document.getElementById('panel-' + t).classList.remove('active'));
        tabBtns.forEach(b => b.classList.remove('active'));
        document.getElementById('panel-' + id).classList.add('active');
        tabBtns[idx].classList.add('active');
    }

    (function () {
        @if($errors->updatePassword->any() || session('status') === 'password-updated')
            switchTab('keamanan', 1);
        @elseif($errors->userDeletion->any())
            switchTab('hapus', 2);
            document.getElementById('modal-delete').classList.add('open');
        @endif
    })();

    function calcStrength(v) {
        let s = 0;
        if (v.length >= 8) s++;
        if (/[A-Z]/.test(v)) s++;
        if (/[0-9]/.test(v)) s++;
        if (/[^A-Za-z0-9]/.test(v)) s++;
        const c = ['#e53e3e','#d69e2e','#B088DE','#38a169'];
        for (let i = 1; i <= 4; i++)
            document.getElementById('sb'+i).style.background = i <= s ? c[s-1] : '#e2e8f0';
    }

    document.getElementById('modal-delete').addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('open');
    });
</script>
</body>
</html>
