@extends('layouts.company')

@section('title', 'Tentang Kami | Mentorify')

@section('styles')
<style>
    /* ── HERO ── */
    .about-hero {
        background: #0a0a0a;
        color: #fff;
        padding: 100px 0 80px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .about-hero::before {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(ellipse 80% 60% at 50% 0%, rgba(176,136,222,0.25), transparent);
        pointer-events: none;
    }
    .about-hero-eyebrow {
        display: inline-block;
        font-size: 12px; font-weight: 700;
        letter-spacing: 0.1em; text-transform: uppercase;
        color: var(--accent); margin-bottom: 20px;
        background: rgba(176,136,222,0.12);
        padding: 6px 14px; border-radius: 100px;
        border: 1px solid rgba(176,136,222,0.25);
    }
    .about-hero h1 {
        font-size: clamp(36px, 6vw, 62px);
        font-weight: 800; letter-spacing: -0.035em;
        line-height: 1.08; max-width: 760px;
        margin: 0 auto 24px;
    }
    .about-hero h1 em { font-style: normal; color: var(--accent); }
    .about-hero p {
        font-size: 18px; color: rgba(255,255,255,0.6);
        max-width: 560px; margin: 0 auto;
        line-height: 1.7;
    }

    /* ── STATS ── */
    .stats-bar {
        background: #fff;
        border-bottom: 1px solid var(--border);
    }
    .stats-inner {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        padding: 40px 0;
        gap: 0;
    }
    .stat-item {
        text-align: center;
        padding: 0 24px;
        border-right: 1px solid var(--border);
    }
    .stat-item:last-child { border-right: none; }
    .stat-number {
        font-size: 38px; font-weight: 800;
        letter-spacing: -0.04em; color: var(--text);
        display: block;
    }
    .stat-label {
        font-size: 14px; color: var(--text-muted);
        margin-top: 4px;
    }

    /* ── SECTION BASE ── */
    .section { padding: 80px 0; }
    .section-eyebrow {
        font-size: 12px; font-weight: 700;
        letter-spacing: 0.1em; text-transform: uppercase;
        color: var(--accent); margin-bottom: 12px;
    }
    .section-title {
        font-size: clamp(28px, 4vw, 42px);
        font-weight: 800; letter-spacing: -0.03em;
        line-height: 1.15; margin-bottom: 20px;
    }
    .section-sub {
        font-size: 17px; color: var(--text-muted);
        line-height: 1.75; max-width: 560px;
    }

    /* ── STORY ── */
    .story-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
    }
    .story-visual {
        border-radius: 24px;
        aspect-ratio: 4/3;
        overflow: hidden;
        position: relative;
        box-shadow: 0 24px 64px rgba(0,0,0,0.14);
    }
    .story-visual img {
        width: 100%; height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.6s cubic-bezier(0.22,1,0.36,1);
    }
    .story-visual:hover img { transform: scale(1.04); }
    .story-visual-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(26,10,46,0.55) 0%, transparent 55%);
        pointer-events: none;
    }
    .story-visual-caption {
        position: absolute;
        bottom: 20px; left: 20px;
        display: flex; align-items: center; gap: 10px;
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 12px;
        padding: 10px 16px;
    }
    .story-visual-caption-icon {
        width: 32px; height: 32px;
        background: var(--accent); border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .story-visual-caption span {
        font-size: 13px; font-weight: 600; color: #fff;
    }
    .story-text p {
        font-size: 16px; color: var(--text-muted);
        line-height: 1.8; margin-bottom: 20px;
    }
    .story-text p:last-child { margin-bottom: 0; }

    /* ── VALUES ── */
    .values-section { background: var(--surface); }
    .values-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-top: 48px;
    }
    .value-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 28px 24px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .value-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,0.07); }
    .value-icon {
        width: 48px; height: 48px;
        background: var(--accent-light); border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 16px;
        color: var(--accent);
    }
    .value-card h3 { font-size: 16px; font-weight: 700; margin-bottom: 8px; }
    .value-card p { font-size: 14px; color: var(--text-muted); line-height: 1.65; }

    /* ── TEAM ── */
    .team-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 28px;
        margin-top: 48px;
    }
    .team-card { text-align: center; }
    .team-avatar {
        width: 80px; height: 80px; border-radius: 50%;
        margin: 0 auto 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 28px; font-weight: 800; color: #fff;
    }
    .team-card h4 { font-size: 16px; font-weight: 700; margin-bottom: 4px; }
    .team-card p { font-size: 13px; color: var(--text-muted); }

    /* ── JOIN CTA ── */
    .cta-section {
        background: #0a0a0a; color: #fff;
        padding: 80px 0; text-align: center;
        position: relative; overflow: hidden;
    }
    .cta-section::before {
        content: ''; position: absolute; inset: 0;
        background: radial-gradient(ellipse 60% 80% at 50% 100%, rgba(176,136,222,0.2), transparent);
        pointer-events: none;
    }
    .cta-section h2 {
        font-size: clamp(28px, 4vw, 42px);
        font-weight: 800; letter-spacing: -0.03em;
        margin-bottom: 16px;
    }
    .cta-section p { font-size: 17px; color: rgba(255,255,255,0.55); margin-bottom: 36px; }
    .btn-accent {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--accent); color: #fff;
        padding: 14px 32px; border-radius: 12px;
        font-size: 15px; font-weight: 700;
        transition: background 0.2s, transform 0.15s;
        margin: 0 8px;
    }
    .btn-accent:hover { background: var(--accent-dark); transform: translateY(-2px); }
    .btn-outline {
        display: inline-flex; align-items: center; gap: 8px;
        background: transparent; color: rgba(255,255,255,0.8);
        padding: 14px 32px; border-radius: 12px;
        font-size: 15px; font-weight: 600;
        border: 1px solid rgba(255,255,255,0.2);
        transition: border-color 0.2s, color 0.2s, transform 0.15s;
        margin: 0 8px;
    }
    .btn-outline:hover { border-color: rgba(255,255,255,0.5); color: #fff; transform: translateY(-2px); }

    @media (max-width: 900px) {
        .stats-inner { grid-template-columns: repeat(2, 1fr); }
        .stat-item:nth-child(2) { border-right: none; }
        .stat-item:nth-child(3) { border-top: 1px solid var(--border); }
        .stat-item:nth-child(4) { border-top: 1px solid var(--border); border-right: none; }
        .story-grid { grid-template-columns: 1fr; gap: 40px; }
        .story-visual { aspect-ratio: 16/7; }
        .values-grid { grid-template-columns: repeat(2, 1fr); }
        .team-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 480px) {
        .values-grid { grid-template-columns: 1fr; }
        .team-grid { grid-template-columns: repeat(2, 1fr); }
        .stats-inner { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endsection

@section('content')

{{-- HERO --}}
<section class="about-hero">
    <div class="container">
        <span class="about-hero-eyebrow">Tentang Mentorify</span>
        <h1>Kami percaya setiap orang berhak<br>mendapat <em>pengajar terbaik</em></h1>
        <p>Mentorify hadir untuk menghapus jarak antara pelajar yang bersemangat dengan para ahli yang siap berbagi.</p>
    </div>
</section>

{{-- STATS --}}
<div class="stats-bar">
    <div class="container">
        <div class="stats-inner">
            <div class="stat-item">
                <span class="stat-number">500+</span>
                <span class="stat-label">Pengajar Terverifikasi</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">12.000+</span>
                <span class="stat-label">Pelajar Aktif</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">48.000+</span>
                <span class="stat-label">Sesi Selesai</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">4.9 ★</span>
                <span class="stat-label">Rating Rata-rata</span>
            </div>
        </div>
    </div>
</div>

{{-- STORY --}}
<section class="section">
    <div class="container">
        <div class="story-grid">
            <div class="story-visual">
                <img
                    src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=720&q=80"
                    alt="Tim Mentorify belajar bersama"
                    loading="lazy"
                >
                <div class="story-visual-overlay"></div>
                <div class="story-visual-caption">
                    <div class="story-visual-caption-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                        </svg>
                    </div>
                    <span>Lahir dari semangat belajar</span>
                </div>
            </div>
            <div class="story-text">
                <p class="section-eyebrow">Cerita Kami</p>
                <h2 class="section-title">Dari keresahan mahasiswa, lahir sebuah platform</h2>
                <p>Mentorify dimulai pada 2024 dari sebuah pertanyaan sederhana: mengapa susah sekali menemukan pengajar yang tepat, terjangkau, dan terpercaya? Para pendirinya — sekelompok mahasiswa yang pernah berjuang menemukan mentor — memutuskan untuk membangun solusinya sendiri.</p>
                <p>Kami bukan sekadar marketplace. Setiap pengajar di Mentorify melalui proses seleksi dan verifikasi keahlian, sehingga pelajar bisa belajar dengan percaya diri. Setiap sesi dirancang untuk memberikan dampak nyata, bukan sekadar menghabiskan waktu.</p>
                <p>Hari ini, Mentorify telah mempertemukan ribuan pelajar dengan pengajar berkualitas di seluruh Indonesia — dan ini baru permulaan.</p>
            </div>
        </div>
    </div>
</section>

{{-- VALUES --}}
<section class="section values-section">
    <div class="container">
        <div style="text-align:center; max-width:560px; margin:0 auto;">
            <p class="section-eyebrow">Nilai-Nilai Kami</p>
            <h2 class="section-title">Prinsip yang memandu setiap langkah kami</h2>
        </div>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <h3>Kualitas Tanpa Kompromi</h3>
                <p>Setiap pengajar diverifikasi dan dinilai secara berkala. Kami tidak membiarkan standar turun demi kuantitas.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <h3>Akses yang Merata</h3>
                <p>Belajar dari pengajar terbaik seharusnya tidak jadi hak istimewa. Kami menjaga harga tetap terjangkau dan transparan.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3>Kepercayaan & Transparansi</h3>
                <p>Ulasan nyata dari pelajar nyata. Tidak ada manipulasi rating, tidak ada iklan tersembunyi.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
                </div>
                <h3>Dampak yang Terukur</h3>
                <p>Kami mengukur keberhasilan dari pertumbuhan nyata pelajar, bukan hanya dari jumlah sesi yang terjual.</p>
            </div>
        </div>
    </div>
</section>

{{-- TEAM --}}
<section class="section">
    <div class="container">
        <div style="text-align:center; max-width:560px; margin:0 auto;">
            <p class="section-eyebrow">Tim Pendiri</p>
            <h2 class="section-title">Orang-orang di balik Mentorify</h2>
        </div>
        <div class="team-grid">
            <div class="team-card">
                <div class="team-avatar" style="background: linear-gradient(135deg, #B088DE, #9B6FCC);">N</div>
                <h4>Nurul Hidayah</h4>
                <p>Co-Founder & CEO</p>
            </div>
            <div class="team-card">
                <div class="team-avatar" style="background: linear-gradient(135deg, #60a5fa, #3b82f6);">N</div>
                <h4>Nur Romadhani</h4>
                <p>Co-Founder & CTO</p>
            </div>
            <div class="team-card">
                <div class="team-avatar" style="background: linear-gradient(135deg, #f472b6, #ec4899);">A</div>
                <h4>Achmad Ivan</h4>
                <p>Head of Product</p>
            </div>
            <div class="team-card">
                <div class="team-avatar" style="background: linear-gradient(135deg, #34d399, #10b981);">I</div>
                <h4>Iqdabil Gynasti</h4>
                <p>Head of Engineering</p>
            </div>
            <div class="team-card">
                <div class="team-avatar" style="background: linear-gradient(135deg, #fb923c, #f97316);">H</div>
                <h4>Hafiz Fikri</h4>
                <p>Head of Tutor Quality</p>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="cta-section" style="margin-top:0;">
    <div class="container" style="position:relative; z-index:1;">
        <h2>Bergabunglah dalam perjalanan ini</h2>
        <p>Jadilah bagian dari komunitas yang mengubah cara Indonesia belajar.</p>
        <a href="{{ route('register') }}" class="btn-accent">Mulai Belajar</a>
        <a href="{{ route('pengajar') }}" class="btn-outline">Jadi Pengajar</a>
    </div>
</section>

@endsection
