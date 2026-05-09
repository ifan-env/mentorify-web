@extends('layouts.company')

@section('title', 'Blog | Mentorify')

@section('styles')
<style>
    /* ── HEADER ── */
    .blog-header {
        padding: 72px 0 48px;
        border-bottom: 1px solid var(--border);
    }
    .blog-header h1 {
        font-size: clamp(32px, 5vw, 52px);
        font-weight: 800; letter-spacing: -0.035em; margin-bottom: 12px;
    }
    .blog-header p { font-size: 17px; color: var(--text-muted); }

    /* ── CATEGORIES ── */
    .category-bar {
        display: flex; gap: 8px; flex-wrap: wrap;
        padding: 24px 0; border-bottom: 1px solid var(--border);
        margin-bottom: 48px;
    }
    .cat-btn {
        font-size: 13px; font-weight: 600;
        padding: 7px 16px; border-radius: 100px;
        border: 1px solid var(--border);
        background: none; cursor: pointer;
        color: var(--text-muted); transition: all 0.15s;
        font-family: inherit;
    }
    .cat-btn:hover, .cat-btn.active {
        background: var(--accent); border-color: var(--accent);
        color: #fff;
    }

    /* ── FEATURED ── */
    .featured-post {
        display: grid; grid-template-columns: 1fr 1fr;
        gap: 48px; align-items: center;
        padding: 48px 0 56px;
        border-bottom: 1px solid var(--border);
        margin-bottom: 56px;
    }
    .featured-img {
        aspect-ratio: 16/10;
        border-radius: 20px; overflow: hidden;
        background: linear-gradient(135deg, var(--accent-light), rgba(176,136,222,0.06));
        display: flex; align-items: center; justify-content: center;
        border: 1px solid rgba(176,136,222,0.2);
        position: relative;
    }
    .featured-img-inner {
        text-align: center;
    }
    .featured-img-inner span { font-size: 13px; color: var(--text-muted); display: block; margin-top: 12px; }
    .featured-cat {
        display: inline-block; font-size: 11px; font-weight: 700;
        letter-spacing: 0.07em; text-transform: uppercase;
        color: var(--accent); background: var(--accent-light);
        padding: 4px 12px; border-radius: 100px; margin-bottom: 14px;
    }
    .featured-title {
        font-size: clamp(22px, 3vw, 30px);
        font-weight: 800; letter-spacing: -0.025em;
        line-height: 1.25; margin-bottom: 14px;
        transition: color 0.2s;
    }
    .featured-title:hover { color: var(--accent); }
    .featured-desc { font-size: 15px; color: var(--text-muted); line-height: 1.7; margin-bottom: 20px; }
    .post-meta { display: flex; align-items: center; gap: 12px; font-size: 13px; color: var(--text-dim); }
    .post-meta-avatar {
        width: 28px; height: 28px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700; color: #fff;
        flex-shrink: 0;
    }
    .read-more {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 14px; font-weight: 600; color: var(--accent);
        transition: gap 0.15s;
    }
    .read-more:hover { gap: 10px; }

    /* ── ARTICLES GRID ── */
    .articles-grid {
        display: grid; grid-template-columns: repeat(3, 1fr);
        gap: 28px;
    }
    .article-card {
        border: 1px solid var(--border); border-radius: 16px;
        overflow: hidden; transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
    }
    .article-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,0.08); }
    .article-thumb {
        aspect-ratio: 16/9;
        display: flex; align-items: center; justify-content: center;
        position: relative; overflow: hidden;
    }
    .article-thumb span { font-size: 12px; color: var(--text-muted); }
    .article-body { padding: 20px 20px 24px; }
    .article-cat {
        display: inline-block; font-size: 11px; font-weight: 700;
        letter-spacing: 0.07em; text-transform: uppercase;
        padding: 3px 10px; border-radius: 100px; margin-bottom: 10px;
    }
    .article-title {
        font-size: 16px; font-weight: 700; line-height: 1.4;
        margin-bottom: 8px; letter-spacing: -0.01em;
        transition: color 0.2s;
    }
    .article-card:hover .article-title { color: var(--accent); }
    .article-desc { font-size: 13px; color: var(--text-muted); line-height: 1.65; margin-bottom: 16px; }
    .article-footer { display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: var(--text-dim); }
    .article-author { display: flex; align-items: center; gap: 8px; }
    .author-dot { width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700; color: #fff; }

    /* cat colors */
    .cat-tips { background: rgba(59,130,246,0.1); color: #2563eb; }
    .cat-tutor { background: var(--accent-light); color: var(--accent-dark); }
    .cat-karir { background: rgba(245,158,11,0.1); color: #d97706; }
    .cat-update { background: rgba(52,211,153,0.1); color: #059669; }
    .thumb-tips { background: linear-gradient(135deg, rgba(59,130,246,0.12), rgba(59,130,246,0.04)); }
    .thumb-tutor { background: linear-gradient(135deg, var(--accent-light), rgba(176,136,222,0.03)); }
    .thumb-karir { background: linear-gradient(135deg, rgba(245,158,11,0.12), rgba(245,158,11,0.04)); }
    .thumb-update { background: linear-gradient(135deg, rgba(52,211,153,0.12), rgba(52,211,153,0.04)); }

    @media (max-width: 900px) {
        .featured-post { grid-template-columns: 1fr; }
        .articles-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 480px) {
        .articles-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

<div class="container">

    {{-- HEADER --}}
    <div class="blog-header">
        <h1>Blog Mentorify</h1>
        <p>Tips belajar, panduan pengajar, dan cerita di balik platform.</p>
    </div>

    {{-- CATEGORIES --}}
    <div class="category-bar">
        <button class="cat-btn active">Semua</button>
        <button class="cat-btn">Tips Belajar</button>
        <button class="cat-btn">Panduan Pengajar</button>
        <button class="cat-btn">Karir & Skill</button>
        <button class="cat-btn">Update Platform</button>
    </div>

    {{-- FEATURED --}}
    <div class="featured-post">
        <div class="featured-img">
            <div class="featured-img-inner">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="rgba(176,136,222,0.6)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                <span>Artikel Pilihan</span>
            </div>
        </div>
        <div>
            <span class="featured-cat">Tips Belajar</span>
            <a href="#" class="featured-title" style="display:block;">5 Cara Efektif Belajar dengan Mentor Online Agar Hasilnya Maksimal</a>
            <p class="featured-desc">Belajar dengan mentor online memberikan fleksibilitas luar biasa, tapi banyak pelajar yang belum memanfaatkannya dengan optimal. Berikut strategi yang terbukti meningkatkan hasil belajar.</p>
            <div class="post-meta">
                <div class="post-meta-avatar" style="background: linear-gradient(135deg, #B088DE, #9B6FCC);">A</div>
                <span>Anisa Pratiwi</span>
                <span>·</span>
                <span>5 Mei 2026</span>
                <span>·</span>
                <span>6 menit baca</span>
            </div>
            <br>
            <a href="#" class="read-more">
                Baca selengkapnya
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
    </div>

    {{-- ARTICLES GRID --}}
    <div class="articles-grid" style="padding-bottom: 80px;">

        <div class="article-card">
            <div class="article-thumb thumb-tutor">
                <span>Panduan Pengajar</span>
            </div>
            <div class="article-body">
                <span class="article-cat cat-tutor">Panduan Pengajar</span>
                <h3 class="article-title">Bagaimana Menetapkan Harga Sesi Mengajar yang Tepat?</h3>
                <p class="article-desc">Menetapkan harga yang terlalu rendah merusak nilai keahlianmu, terlalu tinggi dan pelajar akan ragu. Temukan titik keseimbangannya.</p>
                <div class="article-footer">
                    <div class="article-author">
                        <div class="author-dot" style="background:#B088DE;">R</div>
                        <span>Rizky A.</span>
                    </div>
                    <span>28 Apr 2026</span>
                </div>
            </div>
        </div>

        <div class="article-card">
            <div class="article-thumb thumb-karir">
                <span>Karir & Skill</span>
            </div>
            <div class="article-body">
                <span class="article-cat cat-karir">Karir & Skill</span>
                <h3 class="article-title">10 Skill Teknis yang Paling Banyak Dicari Pelajar di 2026</h3>
                <p class="article-desc">Data dari platform kami menunjukkan skill apa saja yang paling banyak dicari. Apakah keahlianmu ada di daftar ini?</p>
                <div class="article-footer">
                    <div class="article-author">
                        <div class="author-dot" style="background:#f59e0b;">S</div>
                        <span>Sari D.</span>
                    </div>
                    <span>20 Apr 2026</span>
                </div>
            </div>
        </div>

        <div class="article-card">
            <div class="article-thumb thumb-tips">
                <span>Tips Belajar</span>
            </div>
            <div class="article-body">
                <span class="article-cat cat-tips">Tips Belajar</span>
                <h3 class="article-title">Cara Memilih Pengajar yang Tepat untuk Tujuan Belajarmu</h3>
                <p class="article-desc">Rating bukan satu-satunya faktor. Panduan ini membantu kamu memilih pengajar yang benar-benar cocok dengan gaya belajarmu.</p>
                <div class="article-footer">
                    <div class="article-author">
                        <div class="author-dot" style="background:#3b82f6;">M</div>
                        <span>M. Fajar</span>
                    </div>
                    <span>12 Apr 2026</span>
                </div>
            </div>
        </div>

        <div class="article-card">
            <div class="article-thumb thumb-update">
                <span>Update Platform</span>
            </div>
            <div class="article-body">
                <span class="article-cat cat-update">Update Platform</span>
                <h3 class="article-title">Mentorify v2.0: Fitur Baru yang Kami Bangun Berdasarkan Masukan Kamu</h3>
                <p class="article-desc">Kami mendengar ribuan masukan dari pelajar dan pengajar. Inilah pembaruan besar pertama Mentorify di 2026.</p>
                <div class="article-footer">
                    <div class="article-author">
                        <div class="author-dot" style="background:#10b981;">A</div>
                        <span>Anisa P.</span>
                    </div>
                    <span>5 Apr 2026</span>
                </div>
            </div>
        </div>

        <div class="article-card">
            <div class="article-thumb thumb-tutor">
                <span>Panduan Pengajar</span>
            </div>
            <div class="article-body">
                <span class="article-cat cat-tutor">Panduan Pengajar</span>
                <h3 class="article-title">Profil Pengajar yang Mendapatkan 5x Lebih Banyak Booking</h3>
                <p class="article-desc">Kami menganalisis ratusan profil pengajar terbaik dan menemukan pola yang konsisten. Begini cara membuat profilmu menonjol.</p>
                <div class="article-footer">
                    <div class="article-author">
                        <div class="author-dot" style="background:#B088DE;">R</div>
                        <span>Rizky A.</span>
                    </div>
                    <span>29 Mar 2026</span>
                </div>
            </div>
        </div>

        <div class="article-card">
            <div class="article-thumb thumb-tips">
                <span>Tips Belajar</span>
            </div>
            <div class="article-body">
                <span class="article-cat cat-tips">Tips Belajar</span>
                <h3 class="article-title">Spaced Repetition: Teknik Belajar yang Dipakai Juara Olimpiade</h3>
                <p class="article-desc">Ilmu kognitif sudah membuktikannya selama puluhan tahun. Tapi hanya sedikit pelajar yang benar-benar menerapkannya dengan tepat.</p>
                <div class="article-footer">
                    <div class="article-author">
                        <div class="author-dot" style="background:#ec4899;">S</div>
                        <span>Sari D.</span>
                    </div>
                    <span>18 Mar 2026</span>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@section('scripts')
<script>
document.querySelectorAll('.cat-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    });
});
</script>
@endsection
