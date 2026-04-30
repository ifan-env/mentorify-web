<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Pengajar | Mentorify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Geist', system-ui, sans-serif;
            background: #f7f7f7;
            color: #1a1a1a;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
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

        .onb-exit {
            font-size: 14px;
            font-weight: 500;
            color: #1a1a1a;
            text-decoration: none;
            transition: opacity 0.18s;
        }

        .onb-exit:hover { opacity: 0.6; }

        /* ── LAYOUT ── */
        .onb-wrap {
            padding: 90px 24px 120px;
            max-width: 780px;
            margin: 0 auto;
        }

        .onb-page-title {
            font-size: clamp(22px, 3.5vw, 28px);
            font-weight: 700;
            letter-spacing: -0.025em;
            color: #1a1a1a;
            text-align: center;
            margin-bottom: 8px;
        }

        .onb-page-sub {
            font-size: 14px;
            color: #6b7280;
            text-align: center;
            margin-bottom: 28px;
        }

        /* ── MAIN CARD ── */
        .profile-card {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 16px;
            overflow: visible;
            position: relative;
        }

        /* ── PROFILE HEADER ── */
        .profile-header {
            padding: 28px 28px 24px;
            display: flex;
            align-items: flex-start;
            gap: 20px;
            position: relative;
        }

        /* Avatar upload */
        .avatar-upload-wrap {
            position: relative;
            flex-shrink: 0;
            cursor: pointer;
        }

        .avatar-circle {
            width: 80px; height: 80px;
            border-radius: 50%;
            background: #e8e8e8;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-size: 28px;
            font-weight: 700;
            color: #9ca3af;
        }

        .avatar-circle img { width: 100%; height: 100%; object-fit: cover; }

        .avatar-cam-btn {
            position: absolute;
            bottom: 2px; right: 2px;
            width: 24px; height: 24px;
            border-radius: 50%;
            background: #fff;
            border: 1.5px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            cursor: pointer;
            transition: background 0.15s;
        }

        .avatar-cam-btn:hover { background: #f5f5f5; }
        #avatar-input { display: none; }

        /* Profile info */
        .profile-info { flex: 1; }

        .profile-field-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 5px;
            position: relative;
        }

        /* Editable field */
        .editable-field {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            border-radius: 6px;
            padding: 2px 6px 2px 2px;
            transition: background 0.15s;
        }

        .editable-field:hover { background: #f5f5f5; }

        .field-text {
            font-size: 22px;
            font-weight: 700;
            color: #6b7280;
            letter-spacing: -0.02em;
        }

        .field-text.filled { color: #1a1a1a; }
        .field-text.sm { font-size: 14px; font-weight: 500; }

        .username-text {
            font-size: 14px;
            color: #9ca3af;
            font-weight: 400;
        }

        .edit-icon {
            color: #9ca3af;
            transition: color 0.15s;
            flex-shrink: 0;
        }

        .editable-field:hover .edit-icon { color: #6b7280; }

        /* Location + Language row */
        .meta-row {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 6px;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            color: #6b7280;
        }

        .lang-add-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
            color: #1dbf73;
            font-weight: 600;
            cursor: pointer;
            text-decoration: underline;
            text-underline-offset: 2px;
            background: none;
            border: none;
            font-family: inherit;
            padding: 0;
            position: relative;
        }

        .lang-add-btn:hover { color: #19a463; }

        /* Added language tags */
        .lang-tags {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .lang-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            color: #374151;
            background: #f3f4f6;
            border-radius: 999px;
            padding: 3px 10px 3px 12px;
        }

        .lang-tag-remove {
            background: none;
            border: none;
            cursor: pointer;
            color: #9ca3af;
            font-size: 15px;
            line-height: 1;
            padding: 0;
            transition: color 0.15s;
        }

        .lang-tag-remove:hover { color: #4b5563; }

        /* ── SECTION DIVIDER ── */
        .section-divider {
            height: 1px;
            background: #f0f0f0;
            margin: 0 28px;
        }

        /* ── PROFILE SECTION ── */
        .profile-section {
            padding: 24px 28px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 20px;
            align-items: start;
        }

        .section-left {}

        .section-title {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.015em;
            color: #1a1a1a;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-optional {
            font-size: 13px;
            font-weight: 400;
            color: #9ca3af;
        }

        .section-desc {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 16px;
            line-height: 1.55;
        }

        .btn-add-section {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            cursor: pointer;
            font-family: inherit;
            transition: border-color 0.18s, background 0.18s;
        }

        .btn-add-section:hover {
            border-color: #1a1a1a;
            background: #f9f9f9;
        }

        /* Illustrations */
        .section-illustration {
            width: 90px; height: 80px;
            border-radius: 10px;
            background: #f5f5f5;
            border: 1px solid #eeeeee;
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Bottom two-col section */
        .two-col-sections {
            padding: 0 28px 28px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .two-col-item {
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            padding: 18px 20px;
        }

        .two-col-title {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #1a1a1a;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .two-col-desc {
            font-size: 12px;
            color: #9ca3af;
            margin-bottom: 14px;
            line-height: 1.5;
        }

        /* ── INLINE EDIT MODAL (for display name, title) ── */
        .inline-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.3);
            z-index: 200;
            align-items: center;
            justify-content: center;
        }

        .inline-modal-overlay.open { display: flex; }

        .inline-modal {
            background: #fff;
            border-radius: 14px;
            padding: 28px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.18);
            margin: 16px;
        }

        .inline-modal-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .inline-modal-sub {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .form-input {
            width: 100%;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            font-family: inherit;
            color: #1a1a1a;
            transition: border-color 0.18s;
            outline: none;
            margin-bottom: 16px;
            background: #fff;
        }

        .form-input:focus { border-color: #1a1a1a; }
        .form-input::placeholder { color: #d0d0d0; }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 4px;
        }

        .btn-modal-cancel {
            background: none;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            padding: 9px 20px;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.15s;
        }

        .btn-modal-cancel:hover { background: #f5f5f5; }

        .btn-modal-save {
            background: #1a1a1a;
            border: none;
            border-radius: 8px;
            padding: 9px 20px;
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.15s;
        }

        .btn-modal-save:hover { background: #2d2d2d; }

        /* ── LANGUAGE POPOVER ── */
        .lang-popover {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            z-index: 150;
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 14px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.14);
            width: 360px;
            padding: 0;
            overflow: hidden;
        }

        .lang-popover.open { display: block; }

        .lang-popover-info {
            background: #f0f7ff;
            border-bottom: 1px solid #dbeafe;
            padding: 12px 16px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 13px;
            color: #374151;
            line-height: 1.5;
        }

        .lang-popover-info-icon { color: #3b82f6; flex-shrink: 0; margin-top: 1px; }

        .lang-popover-body { padding: 16px; }

        .custom-select-wrap {
            position: relative;
            margin-bottom: 10px;
        }

        .custom-select {
            width: 100%;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px 36px 10px 14px;
            font-size: 14px;
            font-family: inherit;
            color: #1a1a1a;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
            background: #fff;
            cursor: pointer;
            transition: border-color 0.18s;
        }

        .custom-select:focus { border-color: #1a1a1a; }

        .custom-select-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            pointer-events: none;
        }

        /* Custom level dropdown */
        .level-dropdown-wrap {
            position: relative;
        }

        .level-dropdown-trigger {
            width: 100%;
            border: 1.5px solid #1a1a1a;
            border-radius: 8px;
            padding: 10px 36px 10px 14px;
            font-size: 14px;
            font-family: inherit;
            color: #6b7280;
            background: #fff;
            cursor: pointer;
            text-align: left;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: border-color 0.18s;
        }

        .level-dropdown-trigger.has-value { color: #1a1a1a; }

        .level-dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0; right: 0;
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            box-shadow: 0 8px 28px rgba(0,0,0,0.1);
            overflow: hidden;
            z-index: 10;
        }

        .level-dropdown-menu.open { display: block; }

        .level-option {
            padding: 12px 16px;
            font-size: 14px;
            color: #374151;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.12s;
        }

        .level-option:hover { background: #f5f5f5; }
        .level-option.selected { font-weight: 500; color: #1a1a1a; }

        .level-check { color: #1a1a1a; }

        .lang-popover-actions {
            padding: 0 16px 14px;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .btn-lang-cancel {
            background: none;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-lang-save {
            background: #1a1a1a;
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-lang-save:disabled { background: #e0e0e0; color: #9ca3af; cursor: not-allowed; }

        /* ── EXPANDABLE SECTION FORMS ── */
        .section-form {
            display: none;
            margin-top: 16px;
            padding: 16px;
            background: #f9f9f9;
            border-radius: 10px;
            border: 1px solid #e8e8e8;
        }

        .section-form.open { display: block; }

        .skills-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }

        .skill-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 13px;
            color: #374151;
        }

        .skill-tag button {
            background: none;
            border: none;
            cursor: pointer;
            color: #9ca3af;
            font-size: 14px;
            padding: 0;
            line-height: 1;
        }

        .skill-input-row {
            display: flex;
            gap: 8px;
        }

        .skill-input {
            flex: 1;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            padding: 9px 13px;
            font-size: 13px;
            font-family: inherit;
            color: #1a1a1a;
            outline: none;
        }

        .skill-input:focus { border-color: #1a1a1a; }

        .btn-skill-add {
            background: #1a1a1a;
            border: none;
            border-radius: 8px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            font-family: inherit;
            white-space: nowrap;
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
            width: 40%;
        }

        .onb-footer {
            background: #fff;
            border-top: 1px solid #e8e8e8;
            padding: 14px 28px;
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
        }

        .btn-back:hover { color: #1a1a1a; }

        .btn-continue {
            background: #1a1a1a;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 11px 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.2s;
        }

        .btn-continue:hover { background: #2d2d2d; }

        /* ── HIDDEN FORM FIELDS ── */
        .hidden-fields { display: none; }

        /* ── RESPONSIVE ── */
        @media (max-width: 600px) {
            .profile-section { grid-template-columns: 1fr; }
            .section-illustration { display: none; }
            .two-col-sections { grid-template-columns: 1fr; }
            .lang-popover { width: calc(100vw - 32px); left: -50px; }
            .onb-footer { padding: 12px 16px; }
        }
    </style>
</head>
<body>

<!-- NAV -->
<nav class="onb-nav">
    <a href="{{ route('landing') }}" class="onb-logo">
        Mentorify<span style="width:7px;height:7px;border-radius:50%;background:#1dbf73;display:inline-block;margin-left:3px;"></span>
    </a>
    <a href="{{ route('landing') }}" class="onb-exit">Keluar</a>
</nav>

<!-- MAIN FORM -->
<form method="POST" action="{{ route('tutor.onboarding.manual.store') }}" enctype="multipart/form-data" id="main-form">
@csrf

<!-- Hidden dynamic fields (populated by JS) -->
<div class="hidden-fields">
    {{-- TODO: Sesuaikan name attribute dengan kolom di tabel kamu --}}
    {{-- Contoh: name="display_name" → kolom: tutor_profiles.display_name --}}
    <input type="hidden" name="display_name"    id="hidden-display-name">
    {{-- Kolom: tutor_profiles.title --}}
    <input type="hidden" name="title"           id="hidden-title">
    {{-- Kolom: tutor_profiles.about --}}
    <input type="hidden" name="about"           id="hidden-about">
    {{-- Kolom: tutor_profiles.languages (JSON array) --}}
    <input type="hidden" name="languages"       id="hidden-languages" value="[]">
    {{-- Kolom: tutor_profiles.skills (JSON array) --}}
    <input type="hidden" name="skills"          id="hidden-skills" value="[]">
</div>

<div class="onb-wrap">
    <h1 class="onb-page-title">Edit profil pengajarmu</h1>
    <p class="onb-page-sub">Kamu bisa kembali dan memperbarui profilmu kapan saja.</p>

    <div class="profile-card">

        <!-- ══ PROFILE HEADER ══ -->
        <div class="profile-header">

            <!-- Avatar -->
            <div class="avatar-upload-wrap" onclick="document.getElementById('avatar-input').click()">
                <div class="avatar-circle" id="avatar-circle">
                    @auth
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    @else
                        ?
                    @endauth
                </div>
                {{-- TODO: Field foto profil — name="avatar" → kolom: tutor_profiles.avatar atau users.avatar --}}
                <input type="file" id="avatar-input" name="avatar" accept="image/*">
                <div class="avatar-cam-btn">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                        <circle cx="12" cy="13" r="4"/>
                    </svg>
                </div>
            </div>

            <!-- Profile fields -->
            <div class="profile-info">

                <!-- Display name row -->
                <div class="profile-field-row">
                    <div class="editable-field" onclick="openModal('name')">
                        <span class="field-text" id="display-name-text">Tambah nama tampilan</span>
                        <svg class="edit-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </div>
                    <span class="username-text">
                        @auth @{{ Auth::user()->email }} @else @username @endauth
                    </span>
                </div>

                <!-- Title row -->
                <div class="profile-field-row">
                    <div class="editable-field" onclick="openModal('title')">
                        <span class="field-text sm" id="title-text">Tambah judul profil</span>
                        <svg class="edit-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </div>
                </div>

                <!-- Location + Language -->
                <div class="meta-row">
                    <div class="meta-item">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        Indonesia
                    </div>

                    <div class="meta-item" style="position:relative;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>

                        <div class="lang-tags" id="lang-tags"></div>

                        <button type="button" class="lang-add-btn" id="lang-add-btn" onclick="toggleLangPopover(event)">
                            Tambah bahasa
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </button>

                        <!-- ── LANGUAGE POPOVER ── -->
                        <div class="lang-popover" id="lang-popover">
                            <!-- Info box -->
                            <div class="lang-popover-info">
                                <svg class="lang-popover-info-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                <span>Tambahkan bahasa yang kamu gunakan saat mengajar beserta tingkat kefasihanmu agar pelajar bisa menemukan pengajar yang tepat.</span>
                            </div>

                            <div class="lang-popover-body">
                                <!-- Language select -->
                                <div class="custom-select-wrap">
                                    <select class="custom-select" id="lang-select">
                                        <option value="">Pilih Bahasa</option>
                                        <option value="Bahasa Indonesia" selected>Bahasa Indonesia</option>
                                        <option value="English">English</option>
                                        <option value="Jawa">Jawa</option>
                                        <option value="Sunda">Sunda</option>
                                        <option value="Mandarin">Mandarin</option>
                                        <option value="Arabic">Arab</option>
                                        <option value="Japanese">Jepang</option>
                                        <option value="Korean">Korea</option>
                                        <option value="French">Prancis</option>
                                        <option value="German">Jerman</option>
                                        <option value="Spanish">Spanyol</option>
                                    </select>
                                    <div class="custom-select-icon">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                    </div>
                                </div>

                                <!-- Level dropdown (custom) -->
                                <div class="level-dropdown-wrap">
                                    <button type="button" class="level-dropdown-trigger" id="level-trigger" onclick="toggleLevelMenu()">
                                        <span id="level-trigger-text">Level</span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                    </button>
                                    <div class="level-dropdown-menu" id="level-menu">
                                        <div class="level-option" onclick="selectLevel('basic', 'Dasar')">
                                            <span>Dasar</span>
                                        </div>
                                        <div class="level-option" onclick="selectLevel('conversational', 'Percakapan')">
                                            <span>Percakapan</span>
                                        </div>
                                        <div class="level-option" onclick="selectLevel('fluent', 'Fasih')">
                                            <span>Fasih</span>
                                        </div>
                                        <div class="level-option" onclick="selectLevel('native', 'Penutur Asli / Bilingual')">
                                            <span>Penutur Asli / Bilingual</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="lang-popover-actions">
                                <button type="button" class="btn-lang-cancel" onclick="closeLangPopover()">Batal</button>
                                <button type="button" class="btn-lang-save" id="btn-lang-save" onclick="saveLang()" disabled>Tambah</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- ══ ABOUT ══ -->
        <div class="section-divider"></div>
        <div class="profile-section">
            <div class="section-left">
                <h3 class="section-title">Tentang Saya</h3>
                <p class="section-desc">Bagikan detail tentang dirimu, keahlianmu, dan apa yang kamu tawarkan.</p>
                <button type="button" class="btn-add-section" onclick="toggleSectionForm('about-form')">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah detail
                </button>
                <div class="section-form" id="about-form">
                    {{-- TODO: Isi textarea → kolom: tutor_profiles.about --}}
                    <textarea class="form-input form-textarea" name="about" id="about-textarea"
                        placeholder="Ceritakan tentang dirimu, latar belakang, dan apa yang membuatmu unik sebagai pengajar..."
                        oninput="document.getElementById('hidden-about').value = this.value"></textarea>
                    <div style="display:flex; justify-content:flex-end;">
                        <button type="button" class="btn-modal-save" onclick="toggleSectionForm('about-form')">Simpan</button>
                    </div>
                </div>
            </div>
            <div class="section-illustration">
                <!-- Illustration: profile/about -->
                <svg width="60" height="56" viewBox="0 0 60 56" fill="none">
                    <rect x="4" y="4" width="52" height="48" rx="6" fill="#f0f0f0"/>
                    <circle cx="18" cy="20" r="8" fill="#d0d0d0"/>
                    <rect x="28" y="14" width="20" height="4" rx="2" fill="#1dbf73" opacity="0.5"/>
                    <rect x="28" y="22" width="14" height="3" rx="1.5" fill="#d0d0d0"/>
                    <rect x="8" y="36" width="44" height="3" rx="1.5" fill="#e0e0e0"/>
                    <rect x="8" y="43" width="36" height="3" rx="1.5" fill="#e0e0e0"/>
                </svg>
            </div>
        </div>

        <!-- ══ SKILLS ══ -->
        <div class="section-divider"></div>
        <div class="profile-section">
            <div class="section-left">
                <h3 class="section-title">Keahlian &amp; Kemampuan</h3>
                <p class="section-desc">Tarik pelajar yang relevan dengan berbagi kekuatan dan kemampuanmu.</p>
                <button type="button" class="btn-add-section" onclick="toggleSectionForm('skills-form')">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah keahlian
                </button>
                <div class="section-form" id="skills-form">
                    <div class="skills-tags" id="skills-tags-display"></div>
                    <div class="skill-input-row">
                        {{-- TODO: Skills disimpan sebagai JSON → kolom: tutor_profiles.skills --}}
                        <input type="text" class="skill-input" id="skill-input" placeholder="Contoh: Python, Laravel, Desain UI..." onkeydown="if(event.key==='Enter'){event.preventDefault();addSkill();}">
                        <button type="button" class="btn-skill-add" onclick="addSkill()">Tambah</button>
                    </div>
                </div>
            </div>
            <div class="section-illustration">
                <svg width="60" height="56" viewBox="0 0 60 56" fill="none">
                    <rect x="4" y="4" width="52" height="48" rx="6" fill="#f0f0f0"/>
                    <rect x="8" y="10" width="22" height="16" rx="3" fill="#1dbf73" opacity="0.7"/>
                    <rect x="34" y="10" width="18" height="8" rx="3" fill="#d0e8d0"/>
                    <rect x="8" y="32" width="44" height="3" rx="1.5" fill="#e0e0e0"/>
                    <rect x="8" y="39" width="32" height="3" rx="1.5" fill="#e0e0e0"/>
                    <rect x="8" y="46" width="20" height="3" rx="1.5" fill="#e0e0e0"/>
                </svg>
            </div>
        </div>

        <!-- ══ WORK EXPERIENCE ══ -->
        <div class="section-divider"></div>
        <div class="profile-section">
            <div class="section-left">
                <h3 class="section-title">
                    Pengalaman Kerja
                    <span class="section-optional">(Opsional)</span>
                </h3>
                <p class="section-desc">Tambahkan riwayat pekerjaanmu agar pelajar mengenal keahlianmu lebih dalam.</p>
                <button type="button" class="btn-add-section" onclick="toggleSectionForm('work-form')">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah pengalaman
                </button>
                <div class="section-form" id="work-form">
                    {{-- TODO: Kolom: tutor_profiles.work_experience (JSON) --}}
                    <label class="form-label">Jabatan / Posisi</label>
                    <input type="text" class="form-input" name="work_title[]" placeholder="Contoh: Senior Frontend Developer">

                    <label class="form-label">Nama Perusahaan / Institusi</label>
                    <input type="text" class="form-input" name="work_company[]" placeholder="Contoh: PT. Teknologi Maju">

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <div>
                            <label class="form-label">Tahun Mulai</label>
                            {{-- TODO: Kolom: tutor_profiles.work_experience[].start_year --}}
                            <input type="number" class="form-input" name="work_start[]" placeholder="2020" min="1990" max="2030">
                        </div>
                        <div>
                            <label class="form-label">Tahun Selesai</label>
                            {{-- TODO: Kolom: tutor_profiles.work_experience[].end_year --}}
                            <input type="number" class="form-input" name="work_end[]" placeholder="2024" min="1990" max="2030">
                        </div>
                    </div>

                    <label class="form-label">Deskripsi (opsional)</label>
                    {{-- TODO: Kolom: tutor_profiles.work_experience[].description --}}
                    <textarea class="form-input form-textarea" name="work_desc[]" placeholder="Jelaskan tanggung jawab dan pencapaianmu..." style="min-height:70px;"></textarea>

                    <div style="display:flex; justify-content:flex-end; gap:8px;">
                        <button type="button" class="btn-modal-cancel" onclick="toggleSectionForm('work-form')">Tutup</button>
                        <button type="button" class="btn-modal-save">Simpan</button>
                    </div>
                </div>
            </div>
            <div class="section-illustration">
                <svg width="60" height="56" viewBox="0 0 60 56" fill="none">
                    <rect x="4" y="4" width="52" height="48" rx="6" fill="#f0f0f0"/>
                    <rect x="8" y="8" width="18" height="14" rx="3" fill="#d0e8d0"/>
                    <rect x="30" y="8" width="22" height="5" rx="2" fill="#e0e0e0"/>
                    <rect x="30" y="16" width="16" height="4" rx="2" fill="#1dbf73" opacity="0.4"/>
                    <rect x="8" y="28" width="44" height="3" rx="1.5" fill="#e0e0e0"/>
                    <rect x="8" y="35" width="36" height="3" rx="1.5" fill="#e0e0e0"/>
                    <circle cx="52" cy="46" r="6" fill="#1dbf73" opacity="0.8"/>
                    <line x1="52" y1="43" x2="52" y2="49" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
                    <line x1="49" y1="46" x2="55" y2="46" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </div>

        <!-- ══ EDUCATION + CERTIFICATIONS (2 col) ══ -->
        <div class="section-divider"></div>
        <div class="two-col-sections">

            <div class="two-col-item">
                <h3 class="two-col-title">
                    Pendidikan
                    <span class="section-optional">(Opsional)</span>
                </h3>
                <p class="two-col-desc">Dukung keahlianmu dengan menambahkan gelar atau program pendidikan.</p>
                <button type="button" class="btn-add-section" onclick="toggleSectionForm('edu-form')" style="width:100%;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah pendidikan
                </button>
                <div class="section-form" id="edu-form">
                    {{-- TODO: Kolom: tutor_profiles.education (JSON array) --}}
                    <label class="form-label">Nama Institusi</label>
                    <input type="text" class="form-input" name="edu_institution[]" placeholder="Universitas Indonesia">

                    <label class="form-label">Jurusan / Program Studi</label>
                    {{-- TODO: Kolom: tutor_profiles.education[].field --}}
                    <input type="text" class="form-input" name="edu_field[]" placeholder="Ilmu Komputer">

                    <label class="form-label">Tahun Lulus</label>
                    {{-- TODO: Kolom: tutor_profiles.education[].graduation_year --}}
                    <input type="number" class="form-input" name="edu_year[]" placeholder="2022">

                    <button type="button" class="btn-modal-save" style="width:100%;">Simpan</button>
                </div>
            </div>

            <div class="two-col-item">
                <h3 class="two-col-title">
                    Sertifikasi
                    <span class="section-optional">(Opsional)</span>
                </h3>
                <p class="two-col-desc">Tunjukkan penguasaanmu dengan sertifikat yang kamu miliki di bidangnya.</p>
                <button type="button" class="btn-add-section" onclick="toggleSectionForm('cert-form')" style="width:100%;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah sertifikasi
                </button>
                <div class="section-form" id="cert-form">
                    {{-- TODO: Kolom: tutor_profiles.certifications (JSON array) --}}
                    <label class="form-label">Nama Sertifikasi</label>
                    <input type="text" class="form-input" name="cert_name[]" placeholder="Google Data Analytics Certificate">

                    <label class="form-label">Lembaga Penerbit</label>
                    {{-- TODO: Kolom: tutor_profiles.certifications[].issuer --}}
                    <input type="text" class="form-input" name="cert_issuer[]" placeholder="Google / Coursera">

                    <label class="form-label">Tahun</label>
                    {{-- TODO: Kolom: tutor_profiles.certifications[].year --}}
                    <input type="number" class="form-input" name="cert_year[]" placeholder="2023">

                    <button type="button" class="btn-modal-save" style="width:100%;">Simpan</button>
                </div>
            </div>

        </div>
    </div>{{-- .profile-card --}}
</div>

<!-- ── INLINE MODAL: Display Name ── -->
<div class="inline-modal-overlay" id="modal-name" onclick="closeModalOutside(event, 'modal-name')">
    <div class="inline-modal">
        <h3 class="inline-modal-title">Nama Tampilan</h3>
        <p class="inline-modal-sub">Ini adalah nama yang akan dilihat oleh pelajar di profilmu.</p>
        {{-- TODO: Kolom: tutor_profiles.display_name atau users.name --}}
        <label class="form-label">Nama Tampilan</label>
        <input type="text" class="form-input" id="input-display-name" placeholder="Masukkan nama tampilan"
               value="{{ Auth::user()->name ?? '' }}">
        <div class="modal-footer">
            <button type="button" class="btn-modal-cancel" onclick="closeModal('modal-name')">Batal</button>
            <button type="button" class="btn-modal-save" onclick="saveDisplayName()">Simpan</button>
        </div>
    </div>
</div>

<!-- ── INLINE MODAL: Title ── -->
<div class="inline-modal-overlay" id="modal-title" onclick="closeModalOutside(event, 'modal-title')">
    <div class="inline-modal">
        <h3 class="inline-modal-title">Judul Profil</h3>
        <p class="inline-modal-sub">Deskripsikan dirimu dalam satu kalimat singkat.</p>
        {{-- TODO: Kolom: tutor_profiles.title --}}
        <label class="form-label">Judul</label>
        <input type="text" class="form-input" id="input-title" placeholder="Contoh: Pengajar Python & Data Science berpengalaman 5 tahun">
        <div class="modal-footer">
            <button type="button" class="btn-modal-cancel" onclick="closeModal('modal-title')">Batal</button>
            <button type="button" class="btn-modal-save" onclick="saveTitle()">Simpan</button>
        </div>
    </div>
</div>

</form>

<!-- BOTTOM BAR -->
<div class="onb-bottom">
    <div class="progress-bar-container">
        <div class="progress-bar-fill"></div>
    </div>
    <div class="onb-footer">
        <a href="{{ route('tutor.onboarding.start') }}" class="btn-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Kembali
        </a>
        <button type="submit" form="main-form" class="btn-continue">Lanjutkan</button>
    </div>
</div>

<script>
/* ════════════════════════════════════════
   MODAL: Display Name & Title
════════════════════════════════════════ */
function openModal(type) {
    document.getElementById('modal-' + type).classList.add('open');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}

function closeModalOutside(e, id) {
    if (e.target === e.currentTarget) closeModal(id);
}

function saveDisplayName() {
    const val = document.getElementById('input-display-name').value.trim();
    const el = document.getElementById('display-name-text');
    if (val) {
        el.textContent = val;
        el.classList.add('filled');
        document.getElementById('hidden-display-name').value = val;
    }
    closeModal('modal-name');
}

function saveTitle() {
    const val = document.getElementById('input-title').value.trim();
    const el = document.getElementById('title-text');
    if (val) {
        el.textContent = val;
        el.classList.add('filled');
        document.getElementById('hidden-title').value = val;
    }
    closeModal('modal-title');
}

/* ════════════════════════════════════════
   AVATAR PREVIEW
════════════════════════════════════════ */
document.getElementById('avatar-input').addEventListener('change', function () {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const circle = document.getElementById('avatar-circle');
            circle.innerHTML = `<img src="${e.target.result}" alt="avatar">`;
        };
        reader.readAsDataURL(this.files[0]);
    }
});

/* ════════════════════════════════════════
   LANGUAGE POPOVER
════════════════════════════════════════ */
let selectedLevel = null;
let selectedLevelLabel = null;
let languages = [];

function toggleLangPopover(e) {
    e.stopPropagation();
    const pop = document.getElementById('lang-popover');
    pop.classList.toggle('open');
}

function closeLangPopover() {
    document.getElementById('lang-popover').classList.remove('open');
    // Reset level selection state
    selectedLevel = null;
    selectedLevelLabel = null;
    document.getElementById('level-trigger-text').textContent = 'Level';
    document.getElementById('level-trigger').classList.remove('has-value');
    document.querySelectorAll('.level-option').forEach(o => o.classList.remove('selected'));
    document.querySelectorAll('.level-check').forEach(c => c.remove());
    document.getElementById('btn-lang-save').disabled = true;
}

function toggleLevelMenu() {
    document.getElementById('level-menu').classList.toggle('open');
}

function selectLevel(val, label) {
    selectedLevel = val;
    selectedLevelLabel = label;
    document.getElementById('level-trigger-text').textContent = label;
    document.getElementById('level-trigger').classList.add('has-value');
    document.getElementById('level-menu').classList.remove('open');

    // Update options UI
    document.querySelectorAll('.level-option').forEach(opt => {
        opt.classList.remove('selected');
        const existing = opt.querySelector('.level-check');
        if (existing) existing.remove();
    });

    // Find and mark selected
    document.querySelectorAll('.level-option').forEach(opt => {
        if (opt.getAttribute('onclick').includes(`'${val}'`)) {
            opt.classList.add('selected');
            const check = document.createElement('span');
            check.className = 'level-check';
            check.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>`;
            opt.appendChild(check);
        }
    });

    document.getElementById('btn-lang-save').disabled = false;
}

function saveLang() {
    const langSelect = document.getElementById('lang-select');
    const langVal = langSelect.value;
    const langText = langSelect.options[langSelect.selectedIndex].text;

    if (!langVal || !selectedLevel) return;

    // Check duplicate
    if (languages.find(l => l.lang === langVal)) {
        alert('Bahasa ini sudah ditambahkan.');
        return;
    }

    languages.push({ lang: langVal, level: selectedLevel, label: langText, levelLabel: selectedLevelLabel });
    renderLangTags();
    syncLangHidden();
    closeLangPopover();
}

function removeLang(langVal) {
    languages = languages.filter(l => l.lang !== langVal);
    renderLangTags();
    syncLangHidden();
}

function renderLangTags() {
    const container = document.getElementById('lang-tags');
    container.innerHTML = languages.map(l =>
        `<span class="lang-tag">
            ${l.label} · ${l.levelLabel}
            <button type="button" class="lang-tag-remove" onclick="removeLang('${l.lang}')">×</button>
        </span>`
    ).join('');

    // Toggle "Tambah bahasa" label
    const btn = document.getElementById('lang-add-btn');
    btn.textContent = languages.length > 0 ? '+ Tambah lagi' : 'Tambah bahasa';
}

function syncLangHidden() {
    document.getElementById('hidden-languages').value = JSON.stringify(
        languages.map(l => ({ lang: l.lang, level: l.level }))
    );
}

/* ════════════════════════════════════════
   SECTION FORMS (TOGGLE)
════════════════════════════════════════ */
function toggleSectionForm(id) {
    const form = document.getElementById(id);
    form.classList.toggle('open');
}

/* ════════════════════════════════════════
   SKILLS
════════════════════════════════════════ */
let skills = [];

function addSkill() {
    const input = document.getElementById('skill-input');
    const val = input.value.trim();
    if (!val || skills.includes(val)) return;
    skills.push(val);
    input.value = '';
    renderSkillTags();
    syncSkillsHidden();
}

function removeSkill(val) {
    skills = skills.filter(s => s !== val);
    renderSkillTags();
    syncSkillsHidden();
}

function renderSkillTags() {
    const container = document.getElementById('skills-tags-display');
    container.innerHTML = skills.map(s =>
        `<span class="skill-tag">
            ${s}
            <button type="button" onclick="removeSkill('${s}')">×</button>
        </span>`
    ).join('');
}

function syncSkillsHidden() {
    document.getElementById('hidden-skills').value = JSON.stringify(skills);
}

/* ════════════════════════════════════════
   CLOSE POPOVER WHEN CLICKING OUTSIDE
════════════════════════════════════════ */
document.addEventListener('click', function (e) {
    const popover = document.getElementById('lang-popover');
    const btn = document.getElementById('lang-add-btn');
    const levelMenu = document.getElementById('level-menu');

    if (!popover.contains(e.target) && !btn.contains(e.target)) {
        popover.classList.remove('open');
    }

    if (!levelMenu.contains(e.target) && !document.getElementById('level-trigger').contains(e.target)) {
        levelMenu.classList.remove('open');
    }
});

/* Keyboard: close modals on ESC */
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.inline-modal-overlay.open').forEach(m => m.classList.remove('open'));
        document.getElementById('lang-popover').classList.remove('open');
        document.getElementById('level-menu').classList.remove('open');
    }
});
</script>
</body>
</html>