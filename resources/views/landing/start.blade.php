<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Profil Pengajar | Mentorify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Geist', system-ui, sans-serif;
            background: #fff;
            color: #1a1a1a;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── NAV ── */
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
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 16px;
            color: #1a1a1a;
            text-decoration: none;
        }

        .onb-logo-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #1dbf73;
            display: inline-block;
        }

        .onb-exit {
            font-size: 14px;
            font-weight: 500;
            color: #1a1a1a;
            text-decoration: none;
            transition: opacity 0.18s;
        }

        .onb-exit:hover { opacity: 0.6; }

        /* ── BACKGROUND ORB ── */
        .bg-orb {
            position: fixed;
            top: 0; right: 0;
            width: 420px; height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(29,191,115,0.12) 0%, rgba(29,191,115,0.04) 55%, transparent 80%);
            pointer-events: none;
            z-index: 0;
        }

        /* ── LAYOUT ── */
        .onb-wrap {
            min-height: 100vh;
            padding: 100px 24px 120px;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .onb-center {
            width: 100%;
            max-width: 560px;
        }

        /* ── HEADER ── */
        .onb-heading {
            font-size: clamp(24px, 4vw, 32px);
            font-weight: 700;
            letter-spacing: -0.03em;
            color: #1a1a1a;
            text-align: center;
            line-height: 1.2;
            margin-bottom: 10px;
        }

        .onb-subheading {
            font-size: 14px;
            color: #6b7280;
            text-align: center;
            margin-bottom: 32px;
        }

        /* ── OPTION CARDS ── */
        .option-card {
            border: 1px solid #e0e0e0;
            border-radius: 14px;
            margin-bottom: 10px;
            overflow: hidden;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #fff;
        }

        .option-card:hover {
            border-color: #bdbdbd;
        }

        .option-card.selected {
            border-color: #1dbf73;
            box-shadow: 0 0 0 2px rgba(29,191,115,0.15);
        }

        .option-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            cursor: pointer;
            user-select: none;
            gap: 12px;
        }

        .option-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
        }

        .option-title {
            font-size: 15px;
            font-weight: 500;
            color: #1a1a1a;
        }

        .option-duration {
            font-size: 14px;
            color: #9ca3af;
            font-weight: 400;
        }

        .badge-recommended {
            background: #e6f9f1;
            color: #1dbf73;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 999px;
            letter-spacing: 0.01em;
            white-space: nowrap;
        }

        .option-chevron {
            width: 28px; height: 28px;
            border-radius: 50%;
            border: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            flex-shrink: 0;
            transition: transform 0.3s ease, background 0.2s;
        }

        .option-card.open .option-chevron {
            transform: rotate(180deg);
            background: #f5f5f5;
        }

        .option-icon-pen {
            color: #9ca3af;
            flex-shrink: 0;
        }

        /* ── ACCORDION BODY ── */
        .option-body {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .option-card.open .option-body {
            max-height: 600px;
        }

        .option-body-inner {
            border-top: 1px solid #f0f0f0;
            padding: 22px;
        }

        /* ── CV UPLOAD SECTION ── */
        .cv-section-title {
            font-size: 14px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 16px;
        }

        .cv-content {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 20px;
            margin-bottom: 20px;
        }

        .cv-steps {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .cv-step {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13.5px;
            color: #374151;
        }

        .cv-step-num {
            font-weight: 600;
            color: #6b7280;
            flex-shrink: 0;
            width: 16px;
        }

        .cv-step a {
            color: #1a1a1a;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        /* Browser mockup for LinkedIn illustration */
        .browser-mock {
            width: 180px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            flex-shrink: 0;
        }

        .browser-bar {
            background: #f5f5f5;
            border-bottom: 1px solid #e8e8e8;
            padding: 6px 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .browser-dot { width: 5px; height: 5px; border-radius: 50%; background: #d0d0d0; }

        .browser-tabs {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-left: 4px;
        }

        .browser-tab {
            font-size: 9px;
            color: #9ca3af;
            padding: 2px 6px;
            border-radius: 4px;
            background: #efefef;
        }

        .browser-tab.active { background: #fff; color: #374151; font-weight: 500; }

        .browser-body {
            padding: 10px;
            position: relative;
            min-height: 90px;
        }

        .browser-avatar {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0 auto 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .browser-avatar img { width: 100%; height: 100%; object-fit: cover; }

        .browser-actions {
            display: flex;
            justify-content: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .browser-action-btn {
            font-size: 8px;
            padding: 2px 6px;
            border-radius: 4px;
            border: 1px solid #e0e0e0;
            color: #374151;
        }

        .browser-action-btn.highlight {
            background: #1dbf73;
            color: #fff;
            border-color: #1dbf73;
        }

        .browser-arrow {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
        }

        /* ── DROP ZONE ── */
        .drop-zone {
            border: 1.5px dashed #d0d0d0;
            border-radius: 10px;
            padding: 28px 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
            margin-bottom: 10px;
        }

        .drop-zone:hover, .drop-zone.dragover {
            border-color: #1dbf73;
            background: #f0fdf8;
        }

        .drop-zone-text {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 10px;
        }

        .drop-zone-text span { color: #1a1a1a; }

        .btn-select-file {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1.5px solid #1a1a1a;
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 500;
            color: #1a1a1a;
            background: #fff;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.18s;
        }

        .btn-select-file:hover { background: #f5f5f5; }

        /* Hidden file input */
        #cv-file-input { display: none; }

        .file-selected-info {
            display: none;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            background: #f0fdf8;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 13px;
            color: #065f46;
        }

        .file-selected-info.visible { display: flex; }

        .file-remove {
            margin-left: auto;
            color: #6b7280;
            cursor: pointer;
            font-size: 16px;
            line-height: 1;
            background: none;
            border: none;
            padding: 0;
        }

        /* ── NO LINKEDIN ── */
        .no-linkedin-box {
            border: 1px solid #e8e8e8;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 13px;
            color: #6b7280;
            cursor: pointer;
            transition: background 0.15s;
        }

        .no-linkedin-box:hover { background: #f9f9f9; }
        .no-linkedin-box strong { color: #1a1a1a; font-weight: 600; }

        /* ── PROFILE PREVIEW CARD ── */
        .preview-section {
            margin-top: 56px;
            width: 100%;
            max-width: 560px;
            display: flex;
            justify-content: center;
        }

        .preview-outer {
            width: 460px;
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e8e8e8;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            overflow: hidden;
            opacity: 0.85;
        }

        .preview-bar {
            display: flex;
            gap: 5px;
            padding: 12px 14px;
            border-bottom: 1px solid #f0f0f0;
        }

        .preview-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #e0e0e0;
        }

        .preview-profile-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px 20px 14px;
        }

        .preview-avatar {
            width: 54px; height: 54px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1dbf73, #0ea05b);
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .preview-avatar img { width: 100%; height: 100%; object-fit: cover; }

        .preview-avatar-initials {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
        }

        .preview-name {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a1a;
        }

        .preview-role {
            font-size: 13px;
            color: #6b7280;
        }

        .preview-location {
            font-size: 12px;
            color: #9ca3af;
        }

        .preview-about-label {
            font-size: 13px;
            font-weight: 500;
            color: #9ca3af;
            padding: 0 20px;
            margin-bottom: 10px;
        }

        .skeleton-line {
            height: 9px;
            border-radius: 999px;
            background: #efefef;
            margin: 0 20px 7px;
        }

        .preview-skills {
            display: flex;
            gap: 10px;
            padding: 14px 20px 18px;
        }

        .preview-skill-pill {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .skill-dot {
            width: 14px; height: 14px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .skill-skeleton {
            width: 70px;
            height: 9px;
            border-radius: 999px;
            background: #efefef;
        }

        /* ── BOTTOM BAR ── */
        .onb-bottom {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            z-index: 90;
        }

        .progress-bar-container {
            height: 5px;
            background: #f0f0f0;
        }

        .progress-bar-fill {
            height: 100%;
            background: #1a1a1a;
            width: 10%;
            transition: width 0.4s ease;
        }

        .onb-footer {
            background: #fff;
            border-top: 1px solid #e8e8e8;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .btn-continue {
            background: #e0e0e0;
            color: #9ca3af;
            border: none;
            border-radius: 8px;
            padding: 11px 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: not-allowed;
            font-family: inherit;
            transition: background 0.2s, color 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-continue.active {
            background: #1a1a1a;
            color: #fff;
            cursor: pointer;
        }

        .btn-continue.active:hover { background: #2d2d2d; }

        /* ── UPLOAD FORM ── */
        .cv-upload-form { display: none; }

        @media (max-width: 600px) {
            .cv-content { grid-template-columns: 1fr; }
            .browser-mock { display: none; }
            .onb-bottom .onb-footer { padding: 12px 16px; }
            .preview-outer { width: 100%; }
        }
    </style>
</head>
<body>

<!-- NAV -->
<nav class="onb-nav">
    <a href="{{ route('landing') }}" class="onb-logo">
        Mentorify<span class="onb-logo-dot" style="margin-left:2px;"></span>
    </a>
    <a href="{{ route('landing') }}" class="onb-exit">Keluar</a>
</nav>

<div class="bg-orb"></div>

<!-- MAIN CONTENT -->
<div class="onb-wrap">
    <div class="onb-center">

        <!-- HEADING -->
        <h1 class="onb-heading">
            Kembangkan merekmu.<br>
            Ajar pelajar dari seluruh dunia.
        </h1>
        <p class="onb-subheading">Mulai dengan membuat profil yang membuatmu tampil beda.</p>

        <!-- ── OPTION 1: UPLOAD CV ── -->
        <div class="option-card" id="option-upload">
            <div class="option-header" onclick="toggleOption('upload')">
                <div class="option-header-left">
                    <span class="option-title">Upload pengalamanmu</span>
                    <span class="option-duration">(8 menit)</span>
                </div>
                <span class="badge-recommended">Direkomendasikan</span>
                <div class="option-chevron">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </div>
            </div>

            <div class="option-body" id="body-upload">
                <div class="option-body-inner">
                    <p class="cv-section-title">Tambah pengalaman dari LinkedIn</p>

                    <div class="cv-content">
                        <!-- Steps -->
                        <div class="cv-steps">
                            <div class="cv-step">
                                <span class="cv-step-num">1</span>
                                <span>Buka profilmu di <a href="https://linkedin.com" target="_blank">LinkedIn</a></span>
                            </div>
                            <div class="cv-step">
                                <span class="cv-step-num">2</span>
                                <span>Klik <strong>Resources</strong></span>
                            </div>
                            <div class="cv-step">
                                <span class="cv-step-num">3</span>
                                <span>Klik <strong>Save to PDF</strong></span>
                            </div>
                        </div>

                        <!-- Browser mockup -->
                        <div class="browser-mock">
                            <div class="browser-bar">
                                <div class="browser-dot"></div>
                                <div class="browser-dot"></div>
                                <div class="browser-dot"></div>
                                <div class="browser-tabs">
                                    <span class="browser-tab">Fiverr.com</span>
                                    <span class="browser-tab active">LinkedIn.com</span>
                                </div>
                            </div>
                            <div class="browser-body">
                                <div class="browser-avatar">
                                    <img src="https://i.pravatar.cc/80?img=47" alt="">
                                </div>
                                <div class="browser-actions">
                                    <span class="browser-action-btn">Open to</span>
                                    <span class="browser-action-btn">Add section</span>
                                    <span class="browser-action-btn highlight">Resources</span>
                                </div>
                                <div class="browser-arrow">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="9 18 15 12 9 6"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upload form -->
                    <form method="POST" action="{{ route('tutor.onboarding.upload-cv') }}" enctype="multipart/form-data" id="cv-upload-form">
                        @csrf

                        <input type="file" id="cv-file-input" name="cv_file" accept=".pdf">

                        <!-- File selected state -->
                        <div class="file-selected-info" id="file-selected-info">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1dbf73" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span id="file-selected-name">file.pdf</span>
                            <button type="button" class="file-remove" onclick="removeFile()">×</button>
                        </div>

                        <!-- Drop zone -->
                        <div class="drop-zone" id="drop-zone" onclick="document.getElementById('cv-file-input').click()">
                            <p class="drop-zone-text">Seret dan jatuhkan file atau</p>
                            <button type="button" class="btn-select-file">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                Pilih file
                            </button>
                        </div>

                        <!-- No LinkedIn -->
                        <div class="no-linkedin-box" onclick="document.getElementById('cv-file-input').click()">
                            <strong>Tidak punya LinkedIn?</strong> Upload CV kamu langsung.
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ── OPTION 2: MANUAL ── -->
        <div class="option-card" id="option-manual" onclick="selectManual()" style="cursor:pointer;">
            <div class="option-header">
                <div class="option-header-left">
                    <span class="option-title">Isi profil secara manual</span>
                    <span class="option-duration">(15 menit)</span>
                </div>
                <div class="option-icon-pen">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    <!-- PROFILE PREVIEW CARD (decorative, partially visible) -->
    <div class="preview-section">
        <div class="preview-outer">
            <div class="preview-bar">
                <div class="preview-dot"></div>
                <div class="preview-dot"></div>
                <div class="preview-dot"></div>
            </div>

            <div class="preview-profile-row">
                <div class="preview-avatar">
                    @auth
                        <span class="preview-avatar-initials">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    @else
                        <span class="preview-avatar-initials">A</span>
                    @endauth
                </div>
                <div>
                    <p class="preview-name">@auth {{ Auth::user()->name }} @else Nama Pengajar @endauth</p>
                    <p class="preview-role">Bidang Keahlian</p>
                    <p class="preview-location">Indonesia • Bahasa Indonesia</p>
                </div>
            </div>

            <p class="preview-about-label">Tentang saya</p>
            <div class="skeleton-line" style="width: calc(100% - 40px);"></div>
            <div class="skeleton-line" style="width: 82%;"></div>
            <div class="skeleton-line" style="width: 65%;"></div>

            <div class="preview-skills">
                <div class="preview-skill-pill">
                    <div class="skill-dot" style="background:#f87171;"></div>
                    <div class="skill-skeleton"></div>
                </div>
                <div class="preview-skill-pill">
                    <div class="skill-dot" style="background:#f472b6;"></div>
                    <div class="skill-skeleton" style="width:55px;"></div>
                </div>
                <div class="preview-skill-pill">
                    <div class="skill-dot" style="background:#a3e635;"></div>
                    <div class="skill-skeleton" style="width:80px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BOTTOM BAR -->
<div class="onb-bottom">
    <div class="progress-bar-container">
        <div class="progress-bar-fill" id="progress-fill"></div>
    </div>
    <div class="onb-footer">
        <a href="{{ route('tutor.onboarding.manual') }}" class="btn-continue" id="btn-continue">Lanjutkan</a>
    </div>
</div>

<script>
let selectedOption = null; // 'upload' | 'manual'

function toggleOption(key) {
    const card = document.getElementById('option-' + key);
    const isOpen = card.classList.contains('open');

    // Close all first
    document.querySelectorAll('.option-card').forEach(c => c.classList.remove('open', 'selected'));

    if (!isOpen) {
        card.classList.add('open', 'selected');
        selectedOption = key;
    } else {
        selectedOption = null;
    }
    updateContinue();
}

function selectManual() {
    document.querySelectorAll('.option-card').forEach(c => c.classList.remove('open', 'selected'));
    document.getElementById('option-manual').classList.add('selected');
    selectedOption = 'manual';
    updateContinue();

    // Navigate directly to manual form
    window.location.href = '{{ route("tutor.onboarding.manual") }}';
}

function updateContinue() {
    const btn = document.getElementById('btn-continue');
    const fill = document.getElementById('progress-fill');

    if (selectedOption) {
        btn.classList.add('active');
        fill.style.width = '20%';

        if (selectedOption === 'manual') {
            btn.href = '{{ route("tutor.onboarding.manual") }}';
        } else {
            // CV upload - form submit via button
            btn.onclick = function(e) {
                e.preventDefault();
                const fileInput = document.getElementById('cv-file-input');
                if (fileInput.files.length > 0) {
                    document.getElementById('cv-upload-form').submit();
                } else {
                    // If no file selected yet, just go to manual
                    window.location.href = '{{ route("tutor.onboarding.manual") }}';
                }
            };
        }
    } else {
        btn.classList.remove('active');
        btn.href = '#';
        btn.onclick = null;
        fill.style.width = '10%';
    }
}

/* ── FILE DRAG & DROP ── */
(function () {
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('cv-file-input');
    const fileInfo = document.getElementById('file-selected-info');
    const fileName = document.getElementById('file-selected-name');

    fileInput.addEventListener('change', function () {
        if (this.files.length > 0) {
            showFile(this.files[0].name);
        }
    });

    dropZone.addEventListener('dragover', function (e) {
        e.preventDefault();
        this.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', function () {
        this.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', function (e) {
        e.preventDefault();
        this.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length > 0 && files[0].type === 'application/pdf') {
            // Transfer to file input
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            fileInput.files = dt.files;
            showFile(files[0].name);
        }
    });

    function showFile(name) {
        dropZone.style.display = 'none';
        fileName.textContent = name;
        fileInfo.classList.add('visible');
    }
})();

function removeFile() {
    document.getElementById('cv-file-input').value = '';
    document.getElementById('file-selected-info').classList.remove('visible');
    document.getElementById('drop-zone').style.display = '';
}

// Init
updateContinue();
</script>
</body>
</html>