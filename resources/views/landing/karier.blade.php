@extends('layouts.company')

@section('title', 'Karier | Mentorify')

@section('styles')
<style>
    /* ── HERO ── */
    .career-hero {
        background: #0a0a0a; color: #fff;
        padding: 100px 0 80px; text-align: center;
        position: relative; overflow: hidden;
    }
    .career-hero::before {
        content: ''; position: absolute; inset: 0;
        background: radial-gradient(ellipse 70% 50% at 50% 0%, rgba(176,136,222,0.2), transparent);
        pointer-events: none;
    }
    .hero-badge {
        display: inline-block; font-size: 12px; font-weight: 700;
        letter-spacing: 0.1em; text-transform: uppercase;
        color: var(--accent); margin-bottom: 20px;
        background: rgba(176,136,222,0.12); padding: 6px 14px;
        border-radius: 100px; border: 1px solid rgba(176,136,222,0.25);
    }
    .career-hero h1 {
        font-size: clamp(36px, 6vw, 60px);
        font-weight: 800; letter-spacing: -0.035em;
        line-height: 1.08; max-width: 700px; margin: 0 auto 20px;
    }
    .career-hero h1 em { font-style: normal; color: var(--accent); }
    .career-hero p {
        font-size: 18px; color: rgba(255,255,255,0.55);
        max-width: 520px; margin: 0 auto;
    }

    /* ── SECTION ── */
    .section { padding: 80px 0; }
    .section-eyebrow { font-size: 12px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--accent); margin-bottom: 12px; }
    .section-title { font-size: clamp(26px, 4vw, 38px); font-weight: 800; letter-spacing: -0.03em; line-height: 1.15; margin-bottom: 12px; }
    .section-sub { font-size: 16px; color: var(--text-muted); line-height: 1.75; }

    /* ── PERKS ── */
    .perks-grid {
        display: grid; grid-template-columns: repeat(3, 1fr);
        gap: 24px; margin-top: 48px;
    }
    .perk-card {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 16px; padding: 28px 24px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .perk-card:hover { transform: translateY(-3px); box-shadow: 0 10px 28px rgba(0,0,0,0.07); }
    .perk-icon {
        width: 48px; height: 48px; border-radius: 12px;
        background: var(--accent-light); display: flex;
        align-items: center; justify-content: center;
        color: var(--accent); margin-bottom: 16px;
    }
    .perk-card h3 { font-size: 16px; font-weight: 700; margin-bottom: 8px; }
    .perk-card p { font-size: 14px; color: var(--text-muted); line-height: 1.65; }

    /* ── POSITIONS ── */
    .positions-section { background: var(--surface); }
    .positions-wrap { margin-top: 48px; display: flex; flex-direction: column; gap: 16px; }
    .dept-label {
        font-size: 12px; font-weight: 700; letter-spacing: 0.08em;
        text-transform: uppercase; color: var(--text-dim);
        margin-top: 24px; margin-bottom: 8px;
        padding-bottom: 8px; border-bottom: 1px solid var(--border);
    }
    .dept-label:first-child { margin-top: 0; }
    .job-card {
        background: #fff; border: 1px solid var(--border);
        border-radius: 12px; padding: 20px 24px;
        display: flex; align-items: center; gap: 16px;
        transition: border-color 0.2s, box-shadow 0.2s;
        cursor: pointer;
    }
    .job-card:hover { border-color: var(--accent); box-shadow: 0 4px 16px rgba(176,136,222,0.12); }
    .job-info { flex: 1; }
    .job-title { font-size: 16px; font-weight: 700; margin-bottom: 4px; }
    .job-meta { display: flex; gap: 12px; flex-wrap: wrap; }
    .job-tag {
        font-size: 12px; font-weight: 600; padding: 3px 10px;
        border-radius: 100px; border: 1px solid var(--border);
        color: var(--text-muted); background: var(--surface);
    }
    .job-tag.remote { background: rgba(52,211,153,0.1); border-color: rgba(52,211,153,0.3); color: #059669; }
    .job-tag.fulltime { background: var(--accent-light); border-color: rgba(176,136,222,0.3); color: var(--accent-dark); }
    .job-arrow { color: var(--text-dim); flex-shrink: 0; transition: color 0.2s, transform 0.2s; }
    .job-card:hover .job-arrow { color: var(--accent); transform: translateX(4px); }

    /* ── NO MATCH ── */
    .no-match {
        text-align: center; padding: 48px 24px;
        background: #fff; border: 1px dashed var(--border);
        border-radius: 16px; margin-top: 24px;
    }
    .no-match p { font-size: 15px; color: var(--text-muted); margin-bottom: 16px; }
    .btn-accent {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--accent); color: #fff;
        padding: 12px 28px; border-radius: 10px;
        font-size: 14px; font-weight: 700;
        transition: background 0.2s, transform 0.15s;
    }
    .btn-accent:hover { background: var(--accent-dark); transform: translateY(-2px); }

    @media (max-width: 768px) {
        .perks-grid { grid-template-columns: repeat(2, 1fr); }
        .job-card { flex-direction: column; align-items: flex-start; }
    }
    @media (max-width: 480px) {
        .perks-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

{{-- HERO --}}
<section class="career-hero">
    <div class="container" style="position:relative; z-index:1;">
        <span class="hero-badge">Karier di Mentorify</span>
        <h1>Bantu kami ubah cara<br><em>Indonesia belajar</em></h1>
        <p>Kami mencari orang-orang yang bersemangat membangun produk yang benar-benar memberi dampak.</p>
    </div>
</section>

{{-- PERKS --}}
<section class="section">
    <div class="container">
        <div style="text-align:center; max-width:560px; margin:0 auto;">
            <p class="section-eyebrow">Mengapa Mentorify</p>
            <h2 class="section-title">Tempat terbaik untuk bertumbuh bersama</h2>
        </div>
        <div class="perks-grid">
            <div class="perk-card">
                <div class="perk-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                </div>
                <h3>Remote-First</h3>
                <p>Kerja dari mana saja di Indonesia. Kami percaya produktivitas tidak tergantung pada lokasi.</p>
            </div>
            <div class="perk-card">
                <div class="perk-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
                <h3>Pertumbuhan Karier</h3>
                <p>Budget learning & development tahunan untuk setiap tim. Kami investasi pada pertumbuhan kamu.</p>
            </div>
            <div class="perk-card">
                <div class="perk-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
                </div>
                <h3>Tim yang Solid</h3>
                <p>Bekerja bersama orang-orang berbakat yang saling mendukung dan menghargai perbedaan.</p>
            </div>
            <div class="perk-card">
                <div class="perk-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                </div>
                <h3>Setup Kerja Lengkap</h3>
                <p>Laptop pilihan, monitor, dan semua peralatan yang kamu butuhkan untuk bekerja optimal.</p>
            </div>
            <div class="perk-card">
                <div class="perk-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                </div>
                <h3>Asuransi Kesehatan</h3>
                <p>Fasilitas BPJS Kesehatan dan asuransi tambahan untuk kamu dan keluarga.</p>
            </div>
            <div class="perk-card">
                <div class="perk-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <h3>Gaji Kompetitif</h3>
                <p>Kompensasi setara dengan standar industri teknologi, ditinjau secara berkala sesuai kontribusi.</p>
            </div>
        </div>
    </div>
</section>

{{-- OPEN POSITIONS --}}
<section class="section positions-section">
    <div class="container">
        <p class="section-eyebrow">Lowongan Terbuka</p>
        <h2 class="section-title">Temukan peran yang tepat untukmu</h2>
        <p class="section-sub">Semua posisi saat ini bersifat full-time dan remote.</p>

        <div class="positions-wrap">
            <p class="dept-label">Engineering</p>
            <div class="job-card">
                <div class="job-info">
                    <p class="job-title">Backend Engineer (Laravel)</p>
                    <div class="job-meta">
                        <span class="job-tag fulltime">Full-time</span>
                        <span class="job-tag remote">Remote</span>
                        <span class="job-tag">Jakarta / Remote</span>
                    </div>
                </div>
                <div class="job-arrow"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
            </div>
            <div class="job-card">
                <div class="job-info">
                    <p class="job-title">Frontend Engineer (Vue / React)</p>
                    <div class="job-meta">
                        <span class="job-tag fulltime">Full-time</span>
                        <span class="job-tag remote">Remote</span>
                        <span class="job-tag">Jakarta / Remote</span>
                    </div>
                </div>
                <div class="job-arrow"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
            </div>
            <div class="job-card">
                <div class="job-info">
                    <p class="job-title">Mobile Engineer (Flutter)</p>
                    <div class="job-meta">
                        <span class="job-tag fulltime">Full-time</span>
                        <span class="job-tag remote">Remote</span>
                        <span class="job-tag">Bandung / Remote</span>
                    </div>
                </div>
                <div class="job-arrow"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
            </div>

            <p class="dept-label">Product & Design</p>
            <div class="job-card">
                <div class="job-info">
                    <p class="job-title">Product Manager</p>
                    <div class="job-meta">
                        <span class="job-tag fulltime">Full-time</span>
                        <span class="job-tag remote">Remote</span>
                        <span class="job-tag">Jakarta / Remote</span>
                    </div>
                </div>
                <div class="job-arrow"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
            </div>
            <div class="job-card">
                <div class="job-info">
                    <p class="job-title">UI/UX Designer</p>
                    <div class="job-meta">
                        <span class="job-tag fulltime">Full-time</span>
                        <span class="job-tag remote">Remote</span>
                        <span class="job-tag">Remote</span>
                    </div>
                </div>
                <div class="job-arrow"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
            </div>

            <p class="dept-label">Marketing & Growth</p>
            <div class="job-card">
                <div class="job-info">
                    <p class="job-title">Content & SEO Specialist</p>
                    <div class="job-meta">
                        <span class="job-tag fulltime">Full-time</span>
                        <span class="job-tag remote">Remote</span>
                        <span class="job-tag">Remote</span>
                    </div>
                </div>
                <div class="job-arrow"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
            </div>
            <div class="job-card">
                <div class="job-info">
                    <p class="job-title">Growth Marketing Manager</p>
                    <div class="job-meta">
                        <span class="job-tag fulltime">Full-time</span>
                        <span class="job-tag remote">Remote</span>
                        <span class="job-tag">Jakarta / Remote</span>
                    </div>
                </div>
                <div class="job-arrow"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
            </div>

            <div class="no-match">
                <p>Tidak menemukan posisi yang cocok? Kirimkan CV kamu dan kami akan hubungi jika ada peluang yang sesuai.</p>
                <a href="mailto:karier@mentorify.id" class="btn-accent">Kirim CV Spontan</a>
            </div>
        </div>
    </div>
</section>

@endsection
