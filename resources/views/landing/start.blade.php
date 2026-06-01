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
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            background: #fff; border-bottom: 1px solid #e8e8e8;
            height: 60px; display: flex; align-items: center;
            justify-content: space-between; padding: 0 28px;
        }
        .onb-logo {
            display: flex; align-items: center; gap: 8px;
            font-weight: 700; font-size: 16px; color: #1a1a1a; text-decoration: none;
        }
        .onb-exit {
            font-size: 14px; font-weight: 500; color: #1a1a1a;
            text-decoration: none; transition: opacity 0.18s;
        }
        .onb-exit:hover { opacity: 0.6; }

        /* ── BG ORB ── */
        .bg-orb {
            position: fixed; top: 0; right: 0;
            width: 420px; height: 420px; border-radius: 50%;
            background: radial-gradient(circle, rgba(29,191,115,0.12) 0%, rgba(29,191,115,0.04) 55%, transparent 80%);
            pointer-events: none; z-index: 0;
            transition: opacity 0.3s;
        }

        /* ════════════════════════════
           VIEW: START
        ════════════════════════════ */
        #view-start {
            min-height: 100vh;
            padding: 100px 24px 120px;
            display: flex; flex-direction: column; align-items: center;
            position: relative; z-index: 1;
        }
        .onb-center { width: 100%; max-width: 560px; }
        .onb-heading {
            font-size: clamp(24px, 4vw, 32px); font-weight: 700;
            letter-spacing: -0.03em; color: #1a1a1a; text-align: center;
            line-height: 1.2; margin-bottom: 10px;
        }
        .onb-subheading { font-size: 14px; color: #6b7280; text-align: center; margin-bottom: 32px; }

        .option-card {
            border: 1px solid #e0e0e0; border-radius: 14px; margin-bottom: 10px;
            overflow: hidden; transition: border-color 0.2s, box-shadow 0.2s; background: #fff;
            cursor: pointer;
        }
        .option-card:hover { border-color: #bdbdbd; }
        .option-card.selected {
            border-color: #B088DE;
            box-shadow: 0 0 0 2px rgba(29,191,115,0.15);
        }
        .option-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 18px 22px; user-select: none; gap: 12px;
        }
        .option-header-left { display: flex; align-items: center; gap: 12px; flex: 1; }
        .option-title { font-size: 15px; font-weight: 500; color: #1a1a1a; }
        .option-duration { font-size: 14px; color: #9ca3af; font-weight: 400; }
        .badge-recommended {
            background: #f3eefb; color: #B088DE; font-size: 11px; font-weight: 600;
            padding: 3px 10px; border-radius: 999px; white-space: nowrap;
        }
        .option-chevron {
            width: 28px; height: 28px; border-radius: 50%; border: 1px solid #e0e0e0;
            display: flex; align-items: center; justify-content: center; color: #6b7280;
            flex-shrink: 0; transition: transform 0.3s ease, background 0.2s;
        }
        .option-card.open .option-chevron { transform: rotate(180deg); background: #f5f5f5; }

        .option-radio {
            width: 20px; height: 20px; border-radius: 50%;
            border: 2px solid #e0e0e0; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            transition: border-color 0.2s;
        }
        .option-radio-inner {
            width: 10px; height: 10px; border-radius: 50%;
            background: #B088DE; transform: scale(0);
            transition: transform 0.2s cubic-bezier(0.22,1,0.36,1);
        }
        .option-card.selected .option-radio { border-color: #B088DE; }
        .option-card.selected .option-radio-inner { transform: scale(1); }

        .option-body { max-height: 0; overflow: hidden; transition: max-height 0.4s cubic-bezier(0.22, 1, 0.36, 1); }
        .option-card.open .option-body { max-height: 600px; }
        .option-body-inner { border-top: 1px solid #f0f0f0; padding: 22px; }

        /* CV Upload */
        .cv-section-title { font-size: 14px; font-weight: 600; color: #1a1a1a; margin-bottom: 16px; }
        .cv-content { display: grid; grid-template-columns: 1fr auto; gap: 20px; margin-bottom: 20px; }
        .cv-steps { display: flex; flex-direction: column; gap: 10px; }
        .cv-step { display: flex; align-items: flex-start; gap: 10px; font-size: 13.5px; color: #374151; }
        .cv-step-num { font-weight: 600; color: #6b7280; flex-shrink: 0; width: 16px; }
        .cv-step a { color: #1a1a1a; font-weight: 600; text-decoration: underline; text-underline-offset: 2px; }
        .browser-mock { width: 180px; border-radius: 10px; border: 1px solid #e0e0e0; overflow: hidden; background: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.08); flex-shrink: 0; }
        .browser-bar { background: #f5f5f5; border-bottom: 1px solid #e8e8e8; padding: 6px 8px; display: flex; align-items: center; gap: 6px; }
        .browser-dot { width: 5px; height: 5px; border-radius: 50%; background: #d0d0d0; }
        .browser-tabs { display: flex; align-items: center; gap: 4px; margin-left: 4px; }
        .browser-tab { font-size: 9px; color: #9ca3af; padding: 2px 6px; border-radius: 4px; background: #efefef; }
        .browser-tab.active { background: #fff; color: #374151; font-weight: 500; }
        .browser-body { padding: 10px; position: relative; min-height: 90px; }
        .browser-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, #B088DE, #9B6FCC); margin: 0 auto 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .browser-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .browser-actions { display: flex; justify-content: center; gap: 4px; flex-wrap: wrap; }
        .browser-action-btn { font-size: 8px; padding: 2px 6px; border-radius: 4px; border: 1px solid #e0e0e0; color: #374151; }
        .browser-action-btn.highlight { background: #B088DE; color: #fff; border-color: #B088DE; }
        .browser-arrow { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: #6b7280; }
        .drop-zone { border: 1.5px dashed #d0d0d0; border-radius: 10px; padding: 28px 20px; text-align: center; cursor: pointer; transition: border-color 0.2s, background 0.2s; margin-bottom: 10px; }
        .drop-zone:hover, .drop-zone.dragover { border-color: #B088DE; background: #f8f4fd; }
        .drop-zone-text { font-size: 14px; color: #6b7280; margin-bottom: 10px; }
        .btn-select-file { display: inline-flex; align-items: center; gap: 6px; border: 1.5px solid #1a1a1a; border-radius: 8px; padding: 8px 18px; font-size: 13px; font-weight: 500; color: #1a1a1a; background: #fff; cursor: pointer; font-family: inherit; transition: background 0.18s; }
        .btn-select-file:hover { background: #f5f5f5; }
        /* CV file card (after selection) */
        .cv-file-card { display: none; align-items: center; gap: 14px; padding: 14px 16px; background: #fff; border: 1px solid #e8e8e8; border-radius: 12px; margin-bottom: 10px; }
        .cv-file-card.visible { display: flex; }
        .cv-file-card-icon { width: 44px; height: 52px; background: #f3eefb; border-radius: 6px; display: flex; flex-direction: column; align-items: center; justify-content: center; flex-shrink: 0; gap: 2px; }
        .cv-file-card-ext { font-size: 9px; font-weight: 700; color: #B088DE; letter-spacing: 0.05em; }
        .cv-file-card-info { flex: 1; min-width: 0; }
        .cv-file-card-name { font-size: 14px; font-weight: 600; color: #1a1a1a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .cv-file-card-size { font-size: 12px; color: #9ca3af; margin-top: 2px; }
        .cv-file-card-remove { background: none; border: none; cursor: pointer; color: #c0c0c0; padding: 4px; display: flex; align-items: center; flex-shrink: 0; transition: color 0.15s; }
        .cv-file-card-remove:hover { color: #ef4444; }
        /* CV Processing Overlay */
        .cv-processing-overlay { display: none; position: fixed; inset: 0; z-index: 998; background: #f9fafb; }
        .cv-processing-overlay.active { display: flex; align-items: center; justify-content: center; animation: splashIn 0.25s ease; }
        .cv-processing-bg-blur { position: absolute; inset: 0; background: linear-gradient(135deg, #f5f0fd 0%, #ede9fb 100%); opacity: 0.5; }
        .cv-processing-card { position: relative; z-index: 2; width: 100%; max-width: 420px; background: #fff; border-radius: 20px; border: 1px solid #e8e8e8; box-shadow: 0 20px 60px rgba(0,0,0,0.08); padding: 36px 32px; margin: 16px; }
        .cv-processing-title { font-size: 22px; font-weight: 700; color: #1a1a1a; text-align: center; margin-bottom: 32px; letter-spacing: -0.025em; }
        .cv-step-row { display: flex; align-items: center; gap: 14px; padding: 14px 0; border-bottom: 1px solid #f5f5f5; opacity: 0.3; transition: opacity 0.35s; }
        .cv-step-row:last-child { border-bottom: none; }
        .cv-step-row.active, .cv-step-row.done { opacity: 1; }
        .cv-step-icon { width: 36px; height: 36px; border-radius: 8px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: #6b7280; }
        .cv-step-label { flex: 1; font-size: 14px; color: #374151; font-weight: 500; }
        .cv-step-status { width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .cv-step-spinner-el { width: 16px; height: 16px; border: 2px solid #e0e0e0; border-top-color: #B088DE; border-radius: 50%; animation: spin 0.75s linear infinite; }
        .cv-step-check-el { color: #B088DE; }
        .file-selected-info { display: none; }
        .file-remove { display: none; }
        .no-linkedin-box { border: 1px solid #e8e8e8; border-radius: 8px; padding: 12px 16px; font-size: 13px; color: #6b7280; cursor: pointer; transition: background 0.15s; }
        .no-linkedin-box:hover { background: #f9f9f9; }
        .no-linkedin-box strong { color: #1a1a1a; font-weight: 600; }

        /* Preview card */
        .preview-section { margin-top: 56px; width: 100%; max-width: 560px; display: flex; justify-content: center; }
        .preview-outer { width: 460px; background: #fff; border-radius: 16px; border: 1px solid #e8e8e8; box-shadow: 0 8px 32px rgba(0,0,0,0.08); overflow: hidden; opacity: 0.85; }
        .preview-bar { display: flex; gap: 5px; padding: 12px 14px; border-bottom: 1px solid #f0f0f0; }
        .preview-dot { width: 8px; height: 8px; border-radius: 50%; background: #e0e0e0; }
        .preview-profile-row { display: flex; align-items: center; gap: 14px; padding: 18px 20px 14px; }
        .preview-avatar { width: 54px; height: 54px; border-radius: 50%; background: linear-gradient(135deg, #B088DE, #9B6FCC); overflow: hidden; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .preview-avatar-initials { font-size: 22px; font-weight: 700; color: #fff; }
        .preview-name { font-size: 16px; font-weight: 700; color: #1a1a1a; }
        .preview-role { font-size: 13px; color: #6b7280; }
        .preview-location { font-size: 12px; color: #9ca3af; }
        .preview-about-label { font-size: 13px; font-weight: 500; color: #9ca3af; padding: 0 20px; margin-bottom: 10px; }
        .skeleton-line { height: 9px; border-radius: 999px; background: #efefef; margin: 0 20px 7px; }
        .preview-skills { display: flex; gap: 10px; padding: 14px 20px 18px; }
        .preview-skill-pill { display: flex; align-items: center; gap: 6px; }
        .skill-dot { width: 14px; height: 14px; border-radius: 50%; flex-shrink: 0; }
        .skill-skeleton { width: 70px; height: 9px; border-radius: 999px; background: #efefef; }

        /* ════════════════════════════
           VIEW: MANUAL  ← REDESIGNED
        ════════════════════════════ */
        #view-manual {
            display: none;
            padding: 80px 24px 120px;
            background: #fff;
            min-height: 100vh;
        }

        /* Page title area */
        .manual-page-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .manual-page-title {
            font-size: clamp(22px, 3.5vw, 30px);
            font-weight: 700;
            letter-spacing: -0.025em;
            color: #1a1a1a;
            margin-bottom: 6px;
        }
        .manual-page-sub {
            font-size: 14px;
            color: #6b7280;
        }

        /* Outer wrapper card — the big rounded border box */
        .manual-outer-card {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e4e4e4;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.10), 0 1px 4px rgba(0,0,0,0.06);
            padding: 20px 20px 24px;
        }

        /* ── Section block: each section is its own card ── */
        .section-block {
            background: #fff;
            border: 1px solid #e4e4e4;
            border-radius: 12px;
            overflow: visible;
            margin-bottom: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        }
        /* Clip first/last children to preserve rounded corners without overflow:hidden */
        .section-block > *:first-child { border-radius: 12px 12px 0 0; }
        .section-block > *:last-child  { border-radius: 0 0 12px 12px; }
        .section-block > *:only-child  { border-radius: 12px; }
        .section-block:last-child { margin-bottom: 0; }

        /* ── Profile header inside card ── */
        .profile-header-section {
            padding: 24px 28px 28px;
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 16px;
        }

        .avatar-upload-wrap {
            position: relative;
            flex-shrink: 0;
            cursor: pointer;
        }
        .avatar-circle {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: #e8e8e8;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-size: 34px;
            font-weight: 700;
            color: #6b7280;
        }
        .avatar-circle img { width: 100%; height: 100%; object-fit: cover; }
        .avatar-cam-btn {
            position: absolute;
            bottom: 2px; right: 2px;
            width: 28px; height: 28px;
            border-radius: 50%;
            background: #fff;
            border: 1.5px solid #e0e0e0;
            display: flex; align-items: center; justify-content: center;
            color: #6b7280;
            cursor: pointer;
            transition: background 0.15s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.10);
        }
        .avatar-cam-btn:hover { background: #f5f5f5; }
        #avatar-input { display: none; }

        /* Profile info right side */
        .profile-info { flex: 1; min-width: 0; }

        .editable-field {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            border-radius: 6px;
            padding: 2px 6px 2px 2px;
            transition: background 0.15s;
            max-width: 100%;
        }
        .editable-field:hover { background: #f5f5f5; }

        .field-display-name {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a1a;
            letter-spacing: -0.02em;
        }
        .field-display-name.placeholder { color: #1a1a1a; }

        .field-title-text {
            font-size: 14px;
            font-weight: 500;
            color: #1a1a1a;
        }
        .field-title-text.placeholder { color: #1a1a1a; }

        .edit-icon { color: #9ca3af; transition: color 0.15s; flex-shrink: 0; }
        .editable-field:hover .edit-icon { color: #6b7280; }

        .username-text {
            font-size: 13px;
            color: #6b7280;
            font-weight: 400;
            margin-left: 6px;
        }

        .profile-name-row {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 4px;
            flex-wrap: wrap;
        }
        .profile-title-row {
            margin-bottom: 10px;
        }

        .meta-row {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            color: #374151;
        }
        .lang-add-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
            color: #B088DE;
            font-weight: 500;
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
        .lang-tags { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .lang-tag { display: inline-flex; align-items: center; gap: 5px; font-size: 13px; color: #374151; background: #f3f4f6; border-radius: 999px; padding: 3px 10px 3px 12px; }
        .lang-tag-remove { background: none; border: none; cursor: pointer; color: #9ca3af; font-size: 15px; line-height: 1; padding: 0; transition: color 0.15s; }
        .lang-tag-remove:hover { color: #4b5563; }

        /* ── Section cards inside the outer card ── */
        .section-divider {
            height: 1px;
            background: #f0f0f0;
        }

        .section-card-new {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            padding: 28px 28px 28px;
            gap: 24px;
            background: #fff;
            position: relative;
        }

        /* Two separate blocks for Edu + Cert side by side */
        .section-two-blocks {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: start;
            gap: 12px;
            margin-bottom: 12px;
        }
        .section-two-blocks .section-block {
            margin-bottom: 0;
        }

        .section-card-left { flex: 1; min-width: 0; }

        .section-card-title {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #1a1a1a;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .section-optional-badge {
            font-size: 13px;
            font-weight: 400;
            color: #9ca3af;
        }
        .section-card-desc {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        /* Add button */
        .btn-add-section-new {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1.5px solid #d0d0d0;
            border-radius: 7px;
            padding: 8px 18px;
            font-size: 13.5px;
            font-weight: 500;
            color: #1a1a1a;
            background: #fff;
            cursor: pointer;
            font-family: inherit;
            transition: border-color 0.18s, background 0.18s, box-shadow 0.18s;
            white-space: nowrap;
        }
        .btn-add-section-new:hover {
            border-color: #1a1a1a;
            background: #fafafa;
            box-shadow: 0 1px 3px rgba(0,0,0,0.07);
        }

        /* Illustration box */
        .section-card-illustration {
            width: 108px;
            height: 90px;
            flex-shrink: 0;
            border: 1px solid #eaecf0;
            border-radius: 12px;
            background: #f5f6f8;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* expand panel inside section-block */
        .section-expand-panel-new {
            display: none;
            background: #fff;
        }
        .section-expand-panel-new.open {
            display: block;
            animation: slideDown 0.18s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── When a panel is open: clean up the header card ── */
        .section-block:has(> .section-expand-panel-new.open) .section-card-illustration {
            display: none;
        }
        .section-block:has(> .section-expand-panel-new.open) .section-card-desc {
            display: none;
        }
        /* For single-card sections (not two-col), condense the header */
        .section-block:has(> .section-expand-panel-new.open) > .section-card-new {
            padding: 20px 28px 16px;
        }
        .section-block:has(> .section-expand-panel-new.open) > .section-card-new .section-card-title {
            margin-bottom: 0;
        }
        .section-block:has(> .section-expand-panel-new.open) > .section-card-new .section-optional-badge {
            display: none;
        }

        /* ── Section preview cards ── */
        .section-preview-card {
            display: none;
            background: #fff;
            padding: 20px 28px 24px;
            border-top: 1px solid #f0f0f0;
            transition: background 0.15s;
        }
        .section-preview-card.visible { display: block; }
        .section-preview-card[onclick]:hover { background: #fafafa; }
        .section-preview-header {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            margin-bottom: 16px;
            gap: 12px;
            flex-wrap: wrap;
        }
        .section-preview-title {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a1a;
            letter-spacing: -0.02em;
        }
        .section-preview-text {
            font-size: 14px;
            color: #374151;
            line-height: 1.65;
            white-space: pre-wrap;
            word-break: break-word;
        }
        .section-preview-edit-btn {
            width: 32px; height: 32px;
            border-radius: 8px;
            border: 1.5px solid #e0e0e0;
            background: #fff;
            color: #6b7280;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: border-color 0.18s, color 0.18s;
        }
        .section-preview-edit-btn:hover { border-color: #1a1a1a; color: #1a1a1a; }

        /* ── Modals & popovers (unchanged) ── */
        .inline-modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.3); z-index: 200; align-items: center; justify-content: center; }
        .inline-modal-overlay.open { display: flex; }
        .inline-modal { background: #fff; border-radius: 14px; padding: 28px; width: 100%; max-width: 440px; box-shadow: 0 20px 60px rgba(0,0,0,0.18); margin: 16px; }
        .inline-modal-title { font-size: 17px; font-weight: 700; margin-bottom: 4px; }
        .inline-modal-sub { font-size: 13px; color: #6b7280; margin-bottom: 20px; }
        .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 4px; }
        .btn-modal-cancel { background: none; border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 9px 20px; font-size: 13px; font-weight: 500; color: #374151; cursor: pointer; font-family: inherit; transition: background 0.15s; }
        .btn-modal-cancel:hover { background: #f5f5f5; }
        .btn-modal-save { background: #1a1a1a; border: none; border-radius: 8px; padding: 9px 20px; font-size: 13px; font-weight: 600; color: #fff; cursor: pointer; font-family: inherit; transition: background 0.15s; }
        .btn-modal-save:hover { background: #2d2d2d; }

        /* Language popover */
        .lang-popover { display: none; position: absolute; top: calc(100% + 8px); left: 0; z-index: 150; background: #fff; border: 1px solid #e0e0e0; border-radius: 14px; box-shadow: 0 12px 40px rgba(0,0,0,0.14); width: 360px; overflow: visible; }
        .lang-popover.open { display: block; }
        .lang-popover-info { background: #f0f7ff; border: 1px solid #e0e0e0; border-bottom: 1px solid #dbeafe; border-radius: 14px 14px 0 0; padding: 12px 16px; display: flex; align-items: flex-start; gap: 8px; font-size: 13px; color: #374151; line-height: 1.5; }
        .lang-popover-info svg { color: #3b82f6; flex-shrink: 0; margin-top: 1px; }
        .lang-popover-body { padding: 16px; }
        .custom-select-wrap { position: relative; margin-bottom: 10px; }
        .custom-select { width: 100%; border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 10px 36px 10px 14px; font-size: 14px; font-family: inherit; color: #1a1a1a; outline: none; appearance: none; -webkit-appearance: none; background: #fff; cursor: pointer; transition: border-color 0.18s; }
        .custom-select:focus { border-color: #1a1a1a; }
        .custom-select-icon { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; pointer-events: none; }
        .level-dropdown-wrap { position: relative; }
        .level-dropdown-trigger { width: 100%; border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 10px 36px 10px 14px; font-size: 14px; font-family: inherit; color: #6b7280; background: #fff; cursor: pointer; text-align: left; display: flex; align-items: center; justify-content: space-between; transition: border-color 0.18s; }
        .level-dropdown-trigger.has-value { color: #1a1a1a; border-color: #1a1a1a; }
        .level-dropdown-menu { display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; background: #fff; border: 1px solid #e0e0e0; border-radius: 10px; box-shadow: 0 8px 28px rgba(0,0,0,0.1); overflow: hidden; z-index: 10; }
        .level-dropdown-menu.open { display: block; }
        .level-option { padding: 12px 16px; font-size: 14px; color: #374151; cursor: pointer; display: flex; align-items: center; justify-content: space-between; transition: background 0.12s; }
        .level-option:hover { background: #f5f5f5; }
        .level-option.selected { font-weight: 500; color: #1a1a1a; }
        .level-check { color: #1a1a1a; }
        .lang-popover-actions { padding: 0 16px 14px; display: flex; justify-content: flex-end; gap: 8px; }
        .btn-lang-cancel { background: none; border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 8px 16px; font-size: 13px; font-weight: 500; color: #374151; cursor: pointer; font-family: inherit; }
        .btn-lang-save { background: #1a1a1a; border: none; border-radius: 8px; padding: 8px 16px; font-size: 13px; font-weight: 600; color: #fff; cursor: pointer; font-family: inherit; }
        .btn-lang-save:disabled { background: #e0e0e0; color: #9ca3af; cursor: not-allowed; }

        /* Form elements */
        .form-label { display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; }
        .form-input { width: 100%; border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 10px 14px; font-size: 14px; font-family: inherit; color: #1a1a1a; transition: border-color 0.18s; outline: none; margin-bottom: 12px; background: #fff; }
        .form-input:focus { border-color: #1a1a1a; }
        .form-input::placeholder { color: #c0c0c0; }
        .form-select { width: 100%; border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 10px 36px 10px 14px; font-size: 14px; font-family: inherit; color: #6b7280; outline: none; appearance: none; -webkit-appearance: none; background: #fff; cursor: pointer; transition: border-color 0.18s; margin-bottom: 12px; }
        .form-select:focus { border-color: #1a1a1a; color: #1a1a1a; }
        .form-select-wrap { position: relative; }
        .form-select-icon { position: absolute; right: 12px; top: 50%; transform: translateY(-50%) translateY(-6px); color: #9ca3af; pointer-events: none; }
        .form-textarea { resize: vertical; min-height: 90px; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .form-checkbox-row { display: flex; align-items: center; gap: 8px; margin-bottom: 12px; }
        .form-checkbox-row input[type="checkbox"] { width: 16px; height: 16px; border: 1.5px solid #d0d0d0; border-radius: 4px; cursor: pointer; accent-color: #1a1a1a; }
        .form-checkbox-row label { font-size: 13px; color: #374151; cursor: pointer; }
        .char-counter { font-size: 12px; color: #9ca3af; text-align: right; margin-top: -8px; margin-bottom: 12px; }

        /* About textarea */
        .about-info-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 14px 16px; display: flex; align-items: flex-start; gap: 8px; font-size: 13.5px; color: #374151; line-height: 1.6; margin-top: 0; margin-bottom: 16px; }
        .about-info-box svg { color: #3b82f6; flex-shrink: 0; margin-top: 1px; }
        .about-textarea-wrap { position: relative; border: 2px solid #1a1a1a; border-radius: 10px; overflow: hidden; background: #fff; }
        .about-textarea-wrap textarea { width: 100%; min-height: 140px; border: none; outline: none; padding: 14px 16px 40px; font-size: 14px; font-family: inherit; color: #1a1a1a; resize: vertical; background: transparent; line-height: 1.6; }
        .about-textarea-wrap textarea::placeholder { color: #c0c0c0; }
        .about-textarea-footer { position: absolute; bottom: 0; left: 0; right: 0; padding: 8px 14px; display: flex; align-items: center; justify-content: space-between; background: #fff; border-top: 1px solid #f0f0f0; }
        .about-textarea-footer-icon { color: #d0d0d0; display: flex; align-items: center; }
        .about-char-count { font-size: 12px; color: #9ca3af; }

        /* Skill */
        .skill-add-box { margin: 16px 28px 24px; border: 2px solid #1a1a1a; border-radius: 12px; overflow: visible; padding: 0; background: #fff; }
        .section-preview-card .skill-add-box { margin: 0 0 16px; }
        .skill-add-box-header { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid #f0f0f0; }
        .skill-add-box-title { font-size: 15px; font-weight: 600; color: #1a1a1a; display: flex; align-items: center; gap: 6px; }
        .skill-add-box-close { background: none; border: none; cursor: pointer; color: #9ca3af; padding: 4px; transition: color 0.15s; display: flex; align-items: center; }
        .skill-add-box-close:hover { color: #1a1a1a; }
        .skill-info-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 12px 14px; font-size: 13px; color: #374151; margin: 14px 20px; display: flex; align-items: flex-start; gap: 7px; line-height: 1.55; }
        .skill-info-box svg { color: #3b82f6; flex-shrink: 0; margin-top: 1px; }
        .skill-form-grid { display: grid; grid-template-columns: 1fr; gap: 10px; padding: 0 20px; margin-bottom: 0; }
        .skill-select-wrap { position: relative; }
        .skill-select { width: 100%; border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 12px 36px 12px 14px; font-size: 14px; font-family: inherit; color: #6b7280; outline: none; appearance: none; -webkit-appearance: none; background: #fff; cursor: pointer; transition: border-color 0.18s; }
        .skill-select:focus { border-color: #1a1a1a; color: #1a1a1a; }
        .skill-input-text { cursor: text !important; }
        .skill-input-text::placeholder { color: #9ca3af; }
        .skill-select-icon { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; pointer-events: none; }
        .skill-chevron { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; pointer-events: none; }
        /* ── Modern skill combobox (skf = skill field) ── */
        .skf-wrap { position: relative; }
        .skf-input, .skf-display {
            width: 100%; border: 1.5px solid #e0e0e0; border-radius: 8px;
            padding: 11px 40px 11px 14px; font-size: 14px; font-family: inherit;
            color: #1a1a1a; background: #fff; outline: none; box-sizing: border-box;
            transition: border-color 0.15s, border-radius 0.15s;
        }
        .skf-input { cursor: text; }
        .skf-input::placeholder { color: #9ca3af; }
        .skf-display {
            display: flex; align-items: center; cursor: pointer; user-select: none;
            min-height: 44px;
        }
        .skf-display-placeholder { color: #9ca3af; }
        .skf-display-text { color: #1a1a1a; }
        .skf-wrap.open .skf-input,
        .skf-wrap.open .skf-display {
            border-color: #1a1a1a; border-radius: 8px;
        }
        .skf-chevron {
            position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
            pointer-events: none; color: #6b7280;
            transition: transform 0.2s;
        }
        .skf-wrap.open .skf-chevron { transform: translateY(-50%) rotate(180deg); }
        .skf-panel {
            display: none; position: absolute; top: calc(100% + 6px); left: 0; right: 0;
            background: #fff; border: none;
            border-radius: 10px; z-index: 9999;
            box-shadow: 0 4px 20px rgba(0,0,0,0.10);
        }
        .skf-wrap.open .skf-panel { display: block; }
        .skf-list { max-height: 224px; overflow-y: auto; }
        .skf-list::-webkit-scrollbar { width: 5px; }
        .skf-list::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
        .skf-hint { padding: 14px 16px; text-align: center; font-size: 14px; color: #9ca3af; }
        .skf-empty { padding: 12px 16px; font-size: 13px; color: #9ca3af; font-style: italic; }
        .skf-item {
            padding: 11px 16px; cursor: pointer; font-size: 14px; color: #1a1a1a;
            transition: background 0.1s; border-bottom: 1px solid #f5f5f5;
        }
        .skf-item:last-child { border-bottom: none; }
        .skf-item:hover, .skf-item.focused { background: #f5f5f5; }
        .skill-form-actions { display: flex; justify-content: flex-end; gap: 8px; padding: 14px 20px 16px; }
        .btn-cancel-sm { background: none; border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 8px 18px; font-size: 13px; font-weight: 500; color: #374151; cursor: pointer; font-family: inherit; transition: background 0.15s; }
        .btn-cancel-sm:hover { background: #f5f5f5; }
        .btn-save-sm { background: #1a1a1a; border: none; border-radius: 8px; padding: 8px 18px; font-size: 13px; font-weight: 600; color: #fff; cursor: pointer; font-family: inherit; transition: background 0.15s; }
        .btn-save-sm:hover { background: #2d2d2d; }
        .skill-cards-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 10px; align-items: start; margin-top: 12px; }
        .skill-card-item { background: #fff; border: 1px solid #e8e8e8; border-radius: 10px; padding: 14px 16px; display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; transition: border-color 0.18s; cursor: default; }
        .skill-card-item:not(.skill-card-edit):hover { border-color: #1a1a1a; }
        .skill-card-name { font-size: 14px; font-weight: 600; color: #1a1a1a; margin-bottom: 2px; }
        .skill-card-level { font-size: 12px; color: #9ca3af; }
        .skill-card-menu { background: none; border: none; cursor: pointer; color: #9ca3af; padding: 2px; display: flex; align-items: center; }
        .skill-card-menu:hover { color: #374151; }
        .skill-card-menu-wrap { position: relative; flex-shrink: 0; }
        .skill-card-dropdown { display: none; position: absolute; top: calc(100% + 6px); right: 0; background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.13); z-index: 300; min-width: 140px; overflow: hidden; }
        .skill-card-dropdown.open { display: block; }
        .skill-card-dropdown-item { display: flex; align-items: center; gap: 10px; padding: 12px 16px; font-size: 14px; color: #1a1a1a; cursor: pointer; transition: background 0.1s; }
        .skill-card-dropdown-item:hover { background: #f5f5f5; }
        .skill-card-dropdown-item.danger { color: #ef4444; }
        .skill-card-edit { display: block; border-color: #1a1a1a !important; }
        .skill-edit-actions { display: flex; align-items: center; justify-content: space-between; margin-top: 12px; }
        .skill-delete-link { background: none; border: none; cursor: pointer; font-size: 13px; font-weight: 400; color: #6b7280; padding: 0; font-family: inherit; transition: color 0.15s; }
        .skill-delete-link:hover { color: #ef4444; }
        .btn-update-sm { background: #1a1a1a; border: none; border-radius: 8px; padding: 7px 14px; font-size: 13px; font-weight: 600; color: #fff; cursor: pointer; font-family: inherit; transition: background 0.15s; }
        .btn-update-sm:hover { background: #2d2d2d; }
        .btn-update-sm:disabled { background: #e5e7eb; color: #9ca3af; cursor: not-allowed; }

        /* Work/Edu/Cert item */
        .section-items-list { display: flex; flex-direction: column; gap: 10px; }
        .section-item-card { background: #fff; border: 1px solid #e8e8e8; border-radius: 10px; padding: 14px 16px; display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
        .section-item-title { font-size: 14px; font-weight: 600; color: #1a1a1a; margin-bottom: 2px; }
        .section-item-sub { font-size: 12px; color: #6b7280; }
        .section-item-meta { font-size: 12px; color: #9ca3af; }
        .section-item-menu { background: none; border: none; cursor: pointer; color: #9ca3af; padding: 2px; display: flex; align-items: center; }
        .section-item-menu:hover { color: #374151; }

        /* Work add box */
        .work-add-box { margin: 16px 28px 24px; border: 2px solid #1a1a1a; border-radius: 12px; overflow: hidden; padding: 0; background: #fff; }
        .work-add-box-header { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid #f0f0f0; margin-bottom: 0; }
        .work-add-box-body { padding: 16px 20px 4px; }
        .work-add-box-title { font-size: 15px; font-weight: 600; color: #1a1a1a; display: flex; align-items: center; gap: 6px; }
        .work-add-box-close { background: none; border: none; cursor: pointer; color: #9ca3af; padding: 2px; display: flex; align-items: center; }
        .work-add-box-close:hover { color: #374151; }

        /* Portfolio overlay */
        .portfolio-overlay { display: none; position: fixed; inset: 60px 0 0 0; z-index: 85; }
        .portfolio-overlay.active { display: block; animation: fadeInOverlay 0.22s ease; }
        @keyframes fadeInOverlay { from { opacity: 0; } to { opacity: 1; } }

        /* Splash screen */
        .splash-screen { display: none; position: fixed; inset: 0; z-index: 999; background: rgba(255,255,255,0.30); backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px); flex-direction: column; align-items: center; justify-content: center; gap: 20px; }
        .splash-screen.active { display: flex; animation: splashIn 0.25s ease; }
        @keyframes splashIn { from { opacity: 0; } to { opacity: 1; } }
        .splash-logo { display: flex; align-items: center; gap: 10px; font-size: 22px; font-weight: 700; color: #1a1a1a; }
        .splash-spinner { width: 36px; height: 36px; border: 3px solid #e0e0e0; border-top-color: #B088DE; border-radius: 50%; animation: spin 0.75s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .portfolio-avatar-blur { position: absolute; border-radius: 50%; backdrop-filter: blur(5px) brightness(0.96); -webkit-backdrop-filter: blur(5px) brightness(0.96); z-index: 1; pointer-events: none; }
        .portfolio-blur-bg {
            position: absolute; inset: 0; z-index: 2;
            background:
                radial-gradient(circle at 88% 12%, rgba(176,136,222,0.22) 0%, rgba(176,136,222,0.08) 35%, transparent 60%),
                radial-gradient(circle at 10% 88%, rgba(176,136,222,0.15) 0%, rgba(176,136,222,0.05) 35%, transparent 55%),
                radial-gradient(circle at 50% 50%, rgba(176,136,222,0.04) 0%, transparent 70%),
                #fff;
        }
        .portfolio-content { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 24px 24px 80px; z-index: 3; }
        .portfolio-heading { font-size: clamp(20px, 3.5vw, 28px); font-weight: 700; letter-spacing: -0.03em; color: #1a1a1a; text-align: center; margin-bottom: 6px; }
        .portfolio-sub { font-size: 14px; color: #9ca3af; text-align: center; margin-bottom: 32px; }
        .portfolio-card { width: 100%; max-width: 580px; background: #fff; border: 1px solid #e0e0e0; border-radius: 18px; padding: 28px 28px 24px; box-shadow: 0 4px 24px rgba(0,0,0,0.07); }
        .portfolio-card-label { font-size: 15px; font-weight: 600; color: #1a1a1a; margin-bottom: 14px; display: flex; align-items: baseline; gap: 6px; }
        .portfolio-label-optional { font-size: 13px; font-weight: 400; color: #9ca3af; }
        .portfolio-link-input { width: 100%; border: 1.5px solid #e0e0e0; border-radius: 10px; padding: 13px 16px; font-size: 14px; font-family: inherit; color: #1a1a1a; outline: none; transition: border-color 0.18s, box-shadow 0.18s; background: #fff; margin-bottom: 24px; }
        .portfolio-link-input:focus { border-color: #1a1a1a; box-shadow: 0 0 0 3px rgba(0,0,0,0.06); }
        .portfolio-link-input::placeholder { color: #c0c0c0; }
        .portfolio-link-input.error { border-color: #fca5a5; animation: inputShake 0.35s ease; }
        @keyframes inputShake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-5px); } 75% { transform: translateX(5px); } }
        .portfolio-links-list { display: flex; flex-direction: column; gap: 8px; margin-bottom: 16px; }
        .portfolio-link-item { display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: #f9f9f9; border: 1px solid #eeeeee; border-radius: 10px; animation: itemIn 0.22s cubic-bezier(0.22,1,0.36,1); }
        @keyframes itemIn { from { opacity: 0; transform: translateY(-6px) scale(0.98); } to { opacity: 1; transform: none; } }
        .portfolio-link-item-icon { color: #9ca3af; flex-shrink: 0; }
        .portfolio-link-item-url { flex: 1; font-size: 13px; color: #374151; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .portfolio-link-item-remove { background: none; border: none; cursor: pointer; color: #d0d0d0; padding: 2px; display: flex; align-items: center; flex-shrink: 0; }
        .portfolio-link-item-remove:hover { color: #ef4444; }
        .btn-portfolio-add { display: inline-flex; align-items: center; justify-content: center; background: #fff; border: 1.5px solid #1a1a1a; border-radius: 10px; padding: 10px 24px; font-size: 14px; font-weight: 600; color: #1a1a1a; cursor: pointer; font-family: inherit; transition: background 0.15s, transform 0.12s; }
        .btn-portfolio-add:hover { background: #f5f5f5; transform: translateY(-1px); }

        /* hidden inputs */
        .hidden-fields { display: none; }

        /* ════════════════════════════
           SHARED BOTTOM BAR
        ════════════════════════════ */
        .onb-bottom { position: fixed; bottom: 0; left: 0; right: 0; z-index: 90; }
        .progress-bar-container { height: 5px; background: #f0f0f0; }
        .progress-bar-fill { height: 100%; background: #1a1a1a; width: 10%; transition: width 0.4s ease; }
        .onb-footer { background: #fff; border-top: 1px solid #e8e8e8; padding: 14px 28px; display: flex; align-items: center; justify-content: space-between; }

        .btn-back { display: inline-flex; align-items: center; gap: 6px; background: none; border: none; font-size: 14px; font-weight: 500; color: #374151; cursor: pointer; font-family: inherit; text-decoration: none; transition: color 0.15s; }
        .btn-back:hover { color: #1a1a1a; }

        .btn-continue {
            background: #e0e0e0; color: #9ca3af; border: none; border-radius: 8px;
            padding: 11px 24px; font-size: 14px; font-weight: 600;
            cursor: not-allowed; font-family: inherit;
            transition: background 0.2s, color 0.2s;
        }
        .btn-continue.active { background: #1a1a1a; color: #fff; cursor: pointer; }
        .btn-continue.active:hover { background: #2d2d2d; }

        /* ── Responsive ── */
        @media (max-width: 600px) {
            .manual-outer-card { padding: 12px 12px 16px; }
            .section-block { margin-bottom: 10px; }
            .section-two-blocks { grid-template-columns: 1fr; }
            .section-two-blocks .section-card-new:first-child { border-right: none; border-bottom: 1px solid #f0f0f0; }
            .lang-popover { width: calc(100vw - 32px); left: -50px; }
            .skill-form-grid { grid-template-columns: 1fr; }
            .onb-footer { padding: 12px 16px; }
            .cv-content { grid-template-columns: 1fr; }
            .browser-mock { display: none; }
            .section-card-illustration { display: none; }
        }
    </style>
</head>
<body>

<!-- NAV -->
<nav class="onb-nav">
    <a href="{{ route('landing') }}" class="onb-logo">
        Mentorify<span style="width:7px;height:7px;border-radius:50%;background:#B088DE;display:inline-block;margin-left:3px;"></span>
    </a>
    <a href="{{ route('landing') }}" class="onb-exit">Keluar</a>
</nav>

<div class="bg-orb" id="bg-orb"></div>


{{-- ══════════════════════════════════════
     VIEW: START
══════════════════════════════════════ --}}
<div id="view-start">
    <div class="onb-center">
        <h1 class="onb-heading">Kembangkan merekmu.<br>Ajar pelajar dari seluruh dunia.</h1>
        <p class="onb-subheading">Mulai dengan membuat profil yang membuatmu tampil beda.</p>

        <!-- OPTION 1: UPLOAD CV -->
        <div class="option-card" id="option-upload">
            <div class="option-header" onclick="toggleUpload()">
                <div class="option-header-left">
                    <span class="option-title">Upload pengalamanmu</span>
                    <span class="option-duration">(8 menit)</span>
                </div>
                <span class="badge-recommended">Direkomendasikan</span>
                <div class="option-chevron">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
            </div>
            <div class="option-body" id="body-upload">
                <div class="option-body-inner">
                    <p class="cv-section-title">Tambah pengalaman dari LinkedIn</p>
                    <div class="cv-content">
                        <div class="cv-steps">
                            <div class="cv-step"><span class="cv-step-num">1</span><span>Buka profilmu di <a href="https://linkedin.com" target="_blank">LinkedIn</a></span></div>
                            <div class="cv-step"><span class="cv-step-num">2</span><span>Klik <strong>Resources</strong></span></div>
                            <div class="cv-step"><span class="cv-step-num">3</span><span>Klik <strong>Save to PDF</strong></span></div>
                        </div>
                        <div class="browser-mock">
                            <div class="browser-bar">
                                <div class="browser-dot"></div><div class="browser-dot"></div><div class="browser-dot"></div>
                                <div class="browser-tabs">
                                    <span class="browser-tab">Fiverr.com</span>
                                    <span class="browser-tab active">LinkedIn.com</span>
                                </div>
                            </div>
                            <div class="browser-body">
                                <div class="browser-avatar"><img src="https://i.pravatar.cc/80?img=47" alt=""></div>
                                <div class="browser-actions">
                                    <span class="browser-action-btn">Open to</span>
                                    <span class="browser-action-btn">Add section</span>
                                    <span class="browser-action-btn highlight">Resources</span>
                                </div>
                                <div class="browser-arrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></div>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('tutor.onboarding.upload-cv') }}" enctype="multipart/form-data" id="cv-upload-form">
                        @csrf
                        <div class="cv-file-card" id="cv-file-card">
                            <div class="cv-file-card-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#B088DE" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                <span class="cv-file-card-ext">PDF</span>
                            </div>
                            <div class="cv-file-card-info">
                                <div class="cv-file-card-name" id="cv-file-card-name">file.pdf</div>
                                <div class="cv-file-card-size" id="cv-file-card-size">0 KB</div>
                            </div>
                            <button type="button" class="cv-file-card-remove" onclick="removeFile()">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </div>
                        <div style="position: relative; overflow: hidden; border-radius: 10px; margin-bottom: 10px; display: block; width: 100%;">
                            <div class="drop-zone" id="drop-zone" style="margin-bottom: 0;">
                                <p class="drop-zone-text">Seret dan jatuhkan file atau</p>
                                <span class="btn-select-file">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    Pilih file
                                </span>
                            </div>
                            <input type="file" id="cv-file-input" name="cv_file" accept=".pdf" style="display: block; position: absolute; top: 0; left: 0; right: 0; bottom: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 999; margin: 0; padding: 0;">
                        </div>
                        <div style="position: relative; overflow: hidden; border-radius: 8px; display: block; width: 100%;">
                            <div class="no-linkedin-box" id="no-linkedin-box">
                                <strong>Tidak punya LinkedIn?</strong> Upload CV kamu langsung.
                            </div>
                            <input type="file" id="cv-file-input-2" accept=".pdf" style="display: block; position: absolute; top: 0; left: 0; right: 0; bottom: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 999; margin: 0; padding: 0;">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- OPTION 2: MANUAL -->
        <div class="option-card" id="option-manual" onclick="selectManual()">
            <div class="option-header">
                <div class="option-header-left">
                    <span class="option-title">Isi profil secara manual</span>
                    <span class="option-duration">(15 menit)</span>
                </div>
                <div class="option-radio" id="manual-radio">
                    <div class="option-radio-inner"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- PROFILE PREVIEW CARD -->
    <div class="preview-section">
        <div class="preview-outer">
            <div class="preview-bar"><div class="preview-dot"></div><div class="preview-dot"></div><div class="preview-dot"></div></div>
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
                <div class="preview-skill-pill"><div class="skill-dot" style="background:#f87171;"></div><div class="skill-skeleton"></div></div>
                <div class="preview-skill-pill"><div class="skill-dot" style="background:#f472b6;"></div><div class="skill-skeleton" style="width:55px;"></div></div>
                <div class="preview-skill-pill"><div class="skill-dot" style="background:#a3e635;"></div><div class="skill-skeleton" style="width:80px;"></div></div>
            </div>
        </div>
    </div>
</div>{{-- #view-start --}}


{{-- ══════════════════════════════════════
     VIEW: MANUAL
══════════════════════════════════════ --}}
<div id="view-manual">

<form method="POST" action="{{ route('tutor.onboarding.manual.store') }}" enctype="multipart/form-data" id="main-form">
@csrf
<div class="hidden-fields">
    <input type="hidden" name="display_name" id="hidden-display-name">
    <input type="hidden" name="title"        id="hidden-title">
    <input type="hidden" name="about"        id="hidden-about">
    <input type="hidden" name="languages"    id="hidden-languages" value="[]">
    <input type="hidden" name="skills"       id="hidden-skills"    value="[]">
</div>

<!-- Page header -->
<div class="manual-page-header">
    <h1 class="manual-page-title">Tinjau profil barumu</h1>
    <p class="manual-page-sub">Tambahkan detail yang hilang untuk melengkapi profilmu. Kamu bisa memperbarui kapan saja.</p>
</div>

<!-- ══ BIG OUTER CARD ══ -->
<div class="manual-outer-card">

    <!-- ── Profile Header ── -->
    <div class="profile-header-section">
        <div class="avatar-upload-wrap" onclick="document.getElementById('avatar-input').click()">
            <div class="avatar-circle" id="avatar-circle">
                @auth {{ strtoupper(substr(Auth::user()->name, 0, 1)) }} @else ? @endauth
            </div>
            <input type="file" id="avatar-input" name="avatar" accept="image/*">
            <div class="avatar-cam-btn">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
            </div>
        </div>

        <div class="profile-info">
            <!-- Display name row -->
            <div class="profile-name-row">
                <div class="editable-field" onclick="openModal('name')">
                    <span class="field-display-name placeholder" id="display-name-text">Tambahkan nama tampilan</span>
                    <svg class="edit-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <span class="username-text">@auth {{ Auth::user()->email }} @else contoh@email.com @endauth</span>
            </div>
            <!-- Title row -->
            <div class="profile-title-row">
                <div class="editable-field" onclick="openModal('title')">
                    <span class="field-title-text placeholder" id="title-text">Tambahkan judul</span>
                    <svg class="edit-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
            </div>
            <!-- Meta row -->
            <div class="meta-row">
                <div class="meta-item">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    Indonesia
                </div>
                <div class="meta-item" style="position:relative;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    <div class="lang-tags" id="lang-tags"></div>
                    <button type="button" class="lang-add-btn" id="lang-add-btn" onclick="toggleLangPopover(event)">
                        Tambahkan bahasa
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                    <!-- LANGUAGE POPOVER -->
                    <div class="lang-popover" id="lang-popover">
                        <div class="lang-popover-info">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            <span>Tambahkan bahasa yang kamu gunakan saat mengajar beserta tingkat kefasihanmu.</span>
                        </div>
                        <div class="lang-popover-body">
                            <div class="skf-wrap" id="skf-lang-select" style="margin-bottom:10px;" tabindex="0"
                                onclick="skfToggle('skf-lang-select')"
                                onblur="setTimeout(()=>skfClose('skf-lang-select'),150)">
                                <div class="skf-display">
                                    <span id="skf-lang-select-txt" class="skf-display-placeholder">Pilih Bahasa</span>
                                </div>
                                <svg class="skf-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                <div class="skf-panel">
                                    <div class="skf-list">
                                        <div class="skf-item" onmousedown="selectLang('Bahasa Indonesia','Bahasa Indonesia')">Bahasa Indonesia</div>
                                        <div class="skf-item" onmousedown="selectLang('English','English')">English</div>
                                        <div class="skf-item" onmousedown="selectLang('Jawa','Jawa')">Jawa</div>
                                        <div class="skf-item" onmousedown="selectLang('Sunda','Sunda')">Sunda</div>
                                        <div class="skf-item" onmousedown="selectLang('Mandarin','Mandarin')">Mandarin</div>
                                        <div class="skf-item" onmousedown="selectLang('Arabic','Arab')">Arab</div>
                                        <div class="skf-item" onmousedown="selectLang('Japanese','Jepang')">Jepang</div>
                                        <div class="skf-item" onmousedown="selectLang('Korean','Korea')">Korea</div>
                                        <div class="skf-item" onmousedown="selectLang('French','Prancis')">Prancis</div>
                                        <div class="skf-item" onmousedown="selectLang('German','Jerman')">Jerman</div>
                                        <div class="skf-item" onmousedown="selectLang('Spanish','Spanyol')">Spanyol</div>
                                    </div>
                                </div>
                                <input type="hidden" id="lang-select" value="">
                            </div>
                            <div class="skf-wrap" id="skf-lang-level" tabindex="0"
                                onclick="skfToggle('skf-lang-level')"
                                onblur="setTimeout(()=>skfClose('skf-lang-level'),150)">
                                <div class="skf-display">
                                    <span id="skf-lang-level-txt" class="skf-display-placeholder">Level</span>
                                </div>
                                <svg class="skf-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                <div class="skf-panel">
                                    <div class="skf-list">
                                        <div class="skf-item" onmousedown="selectLevel('basic','Dasar')">Dasar</div>
                                        <div class="skf-item" onmousedown="selectLevel('conversational','Percakapan')">Percakapan</div>
                                        <div class="skf-item" onmousedown="selectLevel('fluent','Fasih')">Fasih</div>
                                        <div class="skf-item" onmousedown="selectLevel('native','Penutur Asli / Bilingual')">Penutur Asli / Bilingual</div>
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
    </div>{{-- .profile-header-section --}}

    <!-- ══════════════════════════════
         SECTION: ABOUT
    ══════════════════════════════ -->
    <div class="section-block">
    <div class="section-card-new" id="card-about">
        <div class="section-card-left">
            <h3 class="section-card-title">Tentang</h3>
            <p class="section-card-desc">Bagikan detail tentang dirimu, keahlian, dan apa yang kamu tawarkan.</p>
            <button type="button" class="btn-add-section-new" onclick="togglePanelNew('about', event)">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambahkan detail
            </button>
        </div>
        <!-- Illustration -->
        <div class="section-card-illustration">
            <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="8" y="6" width="38" height="50" rx="4" fill="#eef0f5" stroke="#dde0ea" stroke-width="1.2"/>
                <rect x="14" y="16" width="14" height="14" rx="7" fill="#c8ccd8"/>
                <rect x="14" y="34" width="26" height="3" rx="1.5" fill="#c8ccd8"/>
                <rect x="14" y="40" width="20" height="3" rx="1.5" fill="#dde0ea"/>
                <!-- Green accent block -->
                <rect x="32" y="10" width="20" height="14" rx="3" fill="#B088DE" opacity="0.2"/>
                <rect x="35" y="14" width="14" height="2.5" rx="1.2" fill="#B088DE" opacity="0.7"/>
                <rect x="35" y="18" width="10" height="2.5" rx="1.2" fill="#B088DE" opacity="0.5"/>
            </svg>
        </div>
    </div>
    <div class="section-expand-panel-new" id="panel-about">
        <div style="padding: 20px 28px 28px;">
            <div class="about-info-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>Tambahkan detail tentang keahlianmu dan layanan yang kamu tawarkan untuk membantu pelajar mengenal dirimu lebih baik.</span>
            </div>
            <div class="about-textarea-wrap">
                <textarea name="about" id="about-textarea" placeholder="Ceritakan tentang dirimu, latar belakang, dan apa yang membuatmu unik sebagai pengajar..." oninput="updateAboutCount(this.value); document.getElementById('hidden-about').value = this.value;" maxlength="3000"></textarea>
                <div class="about-textarea-footer">
                    <span class="about-textarea-footer-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg></span>
                    <span class="about-char-count" id="about-char-count">Minimum 150 karakter</span>
                </div>
            </div>
        </div>
    </div>
    <div class="section-preview-card" id="preview-about" onclick="editSectionPreview('about'); event.stopPropagation();" style="cursor:pointer;" title="Klik untuk edit">
        <h3 class="section-preview-title" style="margin-bottom:10px;">Tentang</h3>
        <p class="section-preview-text" id="preview-about-text"></p>
    </div>
    </div>{{-- .section-block about --}}

    <!-- ══════════════════════════════
         SECTION: SKILLS
    ══════════════════════════════ -->
    <div class="section-block">
    <div class="section-card-new" id="card-skills">
        <div class="section-card-left">
            <h3 class="section-card-title">Keahlian dan Kemampuan</h3>
            <p class="section-card-desc">Tarik pelajar yang tepat dengan membagikan kekuatan dan kemampuanmu.</p>
            <button type="button" class="btn-add-section-new" onclick="togglePanelNew('skills', event)">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambahkan keahlian
            </button>
        </div>
        <!-- Illustration -->
        <div class="section-card-illustration">
            <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="6" y="8" width="36" height="48" rx="4" fill="#eef0f5" stroke="#dde0ea" stroke-width="1.2"/>
                <rect x="12" y="16" width="22" height="3" rx="1.5" fill="#c8ccd8"/>
                <rect x="12" y="22" width="16" height="3" rx="1.5" fill="#dde0ea"/>
                <rect x="12" y="28" width="20" height="3" rx="1.5" fill="#dde0ea"/>
                <!-- Green skill block -->
                <rect x="28" y="20" width="22" height="14" rx="3" fill="#B088DE" opacity="0.18"/>
                <rect x="31" y="24" width="14" height="3" rx="1.5" fill="#B088DE" opacity="0.7"/>
                <rect x="31" y="29" width="10" height="2" rx="1" fill="#B088DE" opacity="0.4"/>
                <!-- lines below -->
                <rect x="12" y="36" width="24" height="2.5" rx="1.2" fill="#dde0ea"/>
                <rect x="12" y="41" width="18" height="2.5" rx="1.2" fill="#dde0ea"/>
            </svg>
        </div>
    </div>
    <div class="section-expand-panel-new" id="panel-skills">
        <div class="skill-add-box">
            <div class="skill-add-box-header">
                <span class="skill-add-box-title">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah baru
                </span>
                <button type="button" class="skill-add-box-close" onclick="closePanelNew('skills')">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="skill-info-box">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>Menambahkan keahlian spesifik membantu pelajar yang tepat menemukan kamu lebih mudah.</span>
            </div>
            <div class="skill-form-grid">
                {{-- Skill search combobox --}}
                <div class="skf-wrap" id="skf-skill-wrap">
                    <input type="text" id="skill-name-input" class="skf-input"
                        placeholder="Cari mata pelajaran yang diajarkan..."
                        autocomplete="off"
                        oninput="filterSkillSuggestions(this.value)"
                        onfocus="openSkfSkill()"
                        onblur="setTimeout(closeSkfSkill,150)"
                        onkeydown="handleSkillKey(event)">
                    <svg class="skf-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    <div class="skf-panel">
                        <div class="skf-list" id="skill-suggestions">
                            <div class="skf-hint">Mulai ketik untuk mencari mata pelajaran</div>
                        </div>
                    </div>
                </div>
                {{-- Level custom dropdown --}}
                <div class="skf-wrap" id="skf-level-wrap">
                    <div class="skf-display" id="skf-level-display" tabindex="0"
                        onclick="toggleSkfLevel()"
                        onblur="setTimeout(closeSkfLevel,150)"
                        onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();toggleSkfLevel();}">
                        <span id="skf-level-text" class="skf-display-placeholder">Tingkat keahlian</span>
                    </div>
                    <svg class="skf-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    <div class="skf-panel">
                        <div class="skf-list">
                            <div class="skf-item" onmousedown="selectSkfLevel('Pemula')">Pemula</div>
                            <div class="skf-item" onmousedown="selectSkfLevel('Menengah')">Menengah</div>
                            <div class="skf-item" onmousedown="selectSkfLevel('Mahir')">Mahir</div>
                            <div class="skf-item" onmousedown="selectSkfLevel('Ahli')">Ahli</div>
                        </div>
                    </div>
                    <input type="hidden" id="skill-level-select" value="">
                </div>
            </div>
            <div class="skill-form-actions">
                <button type="button" class="btn-cancel-sm" onclick="closePanelNew('skills')">Batal</button>
                <button type="button" class="btn-save-sm" onclick="addSkill()">Tambah</button>
            </div>
        </div>
    </div>
    <div class="section-preview-card" id="preview-skills">
        <div class="section-preview-header">
            <h3 class="section-preview-title">Keahlian dan Kemampuan</h3>
            <button type="button" class="btn-add-section-new" onclick="togglePanelNew('skills', event)">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah baru
            </button>
        </div>
        <div class="skill-cards-list" id="skill-cards-list"></div>
    </div>
    </div>{{-- .section-block skills --}}

    <!-- ══════════════════════════════
         SECTION: WORK EXPERIENCE
    ══════════════════════════════ -->
    <div class="section-block">
    <div class="section-card-new" id="card-work">
        <div class="section-card-left">
            <h3 class="section-card-title">
                Pengalaman Kerja
                <span class="section-optional-badge">(Opsional)</span>
            </h3>
            <p class="section-card-desc">Tambahkan riwayat pekerjaan dan pencapaianmu agar pelajar memahami keahlianmu.</p>
            <button type="button" class="btn-add-section-new" onclick="togglePanelNew('work', event)">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambahkan pengalaman kerja
            </button>
        </div>
        <!-- Illustration -->
        <div class="section-card-illustration">
            <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="6" y="8" width="38" height="48" rx="4" fill="#eef0f5" stroke="#dde0ea" stroke-width="1.2"/>
                <rect x="12" y="16" width="20" height="3" rx="1.5" fill="#c8ccd8"/>
                <rect x="12" y="22" width="26" height="2.5" rx="1.2" fill="#dde0ea"/>
                <rect x="12" y="27" width="22" height="2.5" rx="1.2" fill="#dde0ea"/>
                <rect x="12" y="34" width="20" height="3" rx="1.5" fill="#c8ccd8"/>
                <rect x="12" y="40" width="26" height="2.5" rx="1.2" fill="#dde0ea"/>
                <rect x="12" y="45" width="18" height="2.5" rx="1.2" fill="#dde0ea"/>
                <!-- Green + icon -->
                <circle cx="46" cy="46" r="10" fill="#B088DE" opacity="0.2"/>
                <line x1="46" y1="41" x2="46" y2="51" stroke="#B088DE" stroke-width="2" stroke-linecap="round"/>
                <line x1="41" y1="46" x2="51" y2="46" stroke="#B088DE" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>
    </div>
    <div class="section-expand-panel-new" id="panel-work">
        <div class="work-add-box">
            <div class="work-add-box-header">
                <span class="work-add-box-title">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah baru
                </span>
                <button type="button" class="work-add-box-close" onclick="closePanelNew('work')">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
        <div class="work-add-box-body">
            <input type="text" class="form-input" id="work-title-input" placeholder="Jabatan / Posisi">
            <div class="skf-wrap" id="skf-work-type" style="margin-bottom:12px;">
                <div class="skf-display" tabindex="0"
                    onclick="skfToggle('skf-work-type')"
                    onblur="setTimeout(()=>skfClose('skf-work-type'),150)"
                    onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();skfToggle('skf-work-type');}">
                    <span id="skf-work-type-txt" class="skf-display-placeholder">Tipe Pekerjaan (Opsional)</span>
                </div>
                <svg class="skf-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                <div class="skf-panel">
                    <div class="skf-list">
                        <div class="skf-item" onmousedown="skfSelect('skf-work-type','skf-work-type-txt','work-type-input','Full-time')">Full-time</div>
                        <div class="skf-item" onmousedown="skfSelect('skf-work-type','skf-work-type-txt','work-type-input','Part-time')">Part-time</div>
                        <div class="skf-item" onmousedown="skfSelect('skf-work-type','skf-work-type-txt','work-type-input','Freelance')">Freelance</div>
                        <div class="skf-item" onmousedown="skfSelect('skf-work-type','skf-work-type-txt','work-type-input','Internship')">Magang</div>
                        <div class="skf-item" onmousedown="skfSelect('skf-work-type','skf-work-type-txt','work-type-input','Contract')">Kontrak</div>
                    </div>
                </div>
                <input type="hidden" id="work-type-input" value="">
            </div>
            <div class="skill-select-wrap" style="margin-bottom:12px;">
                <input type="text" class="skill-select skill-input-text" id="work-company-input" placeholder="Nama Perusahaan / Institusi">
                <div class="skill-select-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="form-checkbox-row">
                <input type="checkbox" id="work-current-check" onchange="toggleWorkEnd(this)">
                <label for="work-current-check">Saya masih bekerja di sini</label>
            </div>
            <div class="form-grid-2" style="margin-bottom:12px;">
                <input type="text" class="form-input" id="work-start-input" placeholder="Tanggal Mulai" style="margin-bottom:0;">
                <div id="work-end-wrap"><input type="text" class="form-input" id="work-end-input" placeholder="Tanggal Selesai" style="margin-bottom:0;"></div>
            </div>
            <textarea class="form-input form-textarea" id="work-desc-input" placeholder="Tambahkan riwayat pekerjaan dan pencapaianmu..." maxlength="2000" oninput="updateWorkCount(this.value)"></textarea>
            <div class="char-counter" style="margin-top:-8px;"><span id="work-char-count">0</span>/2000 karakter</div>
            <div class="skill-form-actions" style="padding: 12px 0 12px;">
                <button type="button" class="btn-cancel-sm" onclick="closePanelNew('work')">Batal</button>
                <button type="button" class="btn-save-sm" onclick="saveWorkEntry()">Tambah</button>
            </div>
        </div>
        </div>
    </div>
    <div class="section-preview-card" id="preview-work">
        <div class="section-preview-header">
            <h3 class="section-preview-title">Pengalaman Kerja</h3>
            <button type="button" class="btn-add-section-new" onclick="togglePanelNew('work', event)">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah lagi
            </button>
        </div>
        <div class="section-items-list" id="work-items-list"></div>
        <div id="work-hidden-inputs"></div>
    </div>
    </div>{{-- .section-block work --}}

    <!-- ══════════════════════════════
         SECTION: EDUCATION + CERT (2 separate blocks)
    ══════════════════════════════ -->
    <div class="section-two-blocks">

        <!-- Education block -->
        <div class="section-block">
            <div class="section-card-new" id="card-edu">
                <div class="section-card-left" style="width:100%;">
                    <h3 class="section-card-title">
                        Pendidikan
                        <span class="section-optional-badge">(Opsional)</span>
                    </h3>
                    <p class="section-card-desc">Bagikan latar belakang akademis yang mendukung keahlianmu.</p>
                    <button type="button" class="btn-add-section-new" onclick="togglePanelNew('edu', event)">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Tambah baru
                    </button>
                    <div class="section-items-list" id="edu-items-list" style="margin-top:12px;"></div>
                    <div id="edu-hidden-inputs"></div>
                </div>
            </div>
            <div class="section-expand-panel-new" id="panel-edu">
                <div class="work-add-box">
                    <div class="work-add-box-header">
                        <span class="work-add-box-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            Tambah baru
                        </span>
                        <button type="button" class="work-add-box-close" onclick="closePanelNew('edu')">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                    </div>
                    <div class="work-add-box-body">
                        <div class="skf-wrap" id="skf-edu-country" style="margin-bottom:10px;">
                            <div class="skf-display" tabindex="0"
                                onclick="skfToggle('skf-edu-country')"
                                onblur="setTimeout(()=>skfClose('skf-edu-country'),150)"
                                onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();skfToggle('skf-edu-country');}">
                                <span id="skf-edu-country-txt" class="skf-display-placeholder">Negara</span>
                            </div>
                            <svg class="skf-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                            <div class="skf-panel">
                                <div class="skf-list">
                                    <div class="skf-item" onmousedown="skfSelect('skf-edu-country','skf-edu-country-txt','edu-country-input','Indonesia')">Indonesia</div>
                                    <div class="skf-item" onmousedown="skfSelect('skf-edu-country','skf-edu-country-txt','edu-country-input','Malaysia')">Malaysia</div>
                                    <div class="skf-item" onmousedown="skfSelect('skf-edu-country','skf-edu-country-txt','edu-country-input','Singapura')">Singapura</div>
                                    <div class="skf-item" onmousedown="skfSelect('skf-edu-country','skf-edu-country-txt','edu-country-input','Australia')">Australia</div>
                                    <div class="skf-item" onmousedown="skfSelect('skf-edu-country','skf-edu-country-txt','edu-country-input','Amerika Serikat')">Amerika Serikat</div>
                                    <div class="skf-item" onmousedown="skfSelect('skf-edu-country','skf-edu-country-txt','edu-country-input','Inggris')">Inggris</div>
                                    <div class="skf-item" onmousedown="skfSelect('skf-edu-country','skf-edu-country-txt','edu-country-input','Jepang')">Jepang</div>
                                    <div class="skf-item" onmousedown="skfSelect('skf-edu-country','skf-edu-country-txt','edu-country-input','Belanda')">Belanda</div>
                                    <div class="skf-item" onmousedown="skfSelect('skf-edu-country','skf-edu-country-txt','edu-country-input','Lainnya')">Lainnya</div>
                                </div>
                            </div>
                            <input type="hidden" id="edu-country-input" value="">
                        </div>
                        <input type="text" class="form-input" id="edu-institution-input"
                            placeholder="Sekolah / Universitas" style="margin-bottom:10px;">
                        <div style="display:grid;grid-template-columns:1fr 2fr;gap:10px;margin-bottom:10px;">
                            <div class="skf-wrap" id="skf-edu-degree" tabindex="0"
                                onclick="skfToggle('skf-edu-degree')"
                                onblur="setTimeout(()=>skfClose('skf-edu-degree'),150)">
                                <div class="skf-display">
                                    <span id="skf-edu-degree-txt" class="skf-display-placeholder">Gelar</span>
                                </div>
                                <svg class="skf-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                <div class="skf-panel">
                                    <div class="skf-list">
                                        <div class="skf-item" onmousedown="skfSelect('skf-edu-degree','skf-edu-degree-txt','edu-degree-input','SD')">SD</div>
                                        <div class="skf-item" onmousedown="skfSelect('skf-edu-degree','skf-edu-degree-txt','edu-degree-input','SMP')">SMP</div>
                                        <div class="skf-item" onmousedown="skfSelect('skf-edu-degree','skf-edu-degree-txt','edu-degree-input','SMA/SMK')">SMA/SMK</div>
                                        <div class="skf-item" onmousedown="skfSelect('skf-edu-degree','skf-edu-degree-txt','edu-degree-input','D1')">D1</div>
                                        <div class="skf-item" onmousedown="skfSelect('skf-edu-degree','skf-edu-degree-txt','edu-degree-input','D2')">D2</div>
                                        <div class="skf-item" onmousedown="skfSelect('skf-edu-degree','skf-edu-degree-txt','edu-degree-input','D3')">D3</div>
                                        <div class="skf-item" onmousedown="skfSelect('skf-edu-degree','skf-edu-degree-txt','edu-degree-input','D4')">D4</div>
                                        <div class="skf-item" onmousedown="skfSelect('skf-edu-degree','skf-edu-degree-txt','edu-degree-input','S1')">S1</div>
                                        <div class="skf-item" onmousedown="skfSelect('skf-edu-degree','skf-edu-degree-txt','edu-degree-input','S2')">S2</div>
                                        <div class="skf-item" onmousedown="skfSelect('skf-edu-degree','skf-edu-degree-txt','edu-degree-input','S3')">S3</div>
                                        <div class="skf-item" onmousedown="skfSelect('skf-edu-degree','skf-edu-degree-txt','edu-degree-input','Lainnya')">Lainnya</div>
                                    </div>
                                </div>
                                <input type="hidden" id="edu-degree-input" value="">
                            </div>
                            <input type="text" class="form-input" id="edu-field-input" placeholder="Program Studi">
                        </div>
                        <div class="skf-wrap" id="skf-edu-year" tabindex="0"
                            onclick="skfToggle('skf-edu-year')"
                            onblur="setTimeout(()=>skfClose('skf-edu-year'),150)">
                            <div class="skf-display">
                                <span id="skf-edu-year-txt" class="skf-display-placeholder">Tahun lulus</span>
                            </div>
                            <svg class="skf-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                            <div class="skf-panel">
                                <div class="skf-list">
                                    @for($y = date('Y'); $y >= 1970; $y--)
                                        <div class="skf-item" onmousedown="skfSelect('skf-edu-year','skf-edu-year-txt','edu-year-input','{{ $y }}')">{{ $y }}</div>
                                    @endfor
                                </div>
                            </div>
                            <input type="hidden" id="edu-year-input" value="">
                        </div>
                    </div>
                    <div class="skill-form-actions">
                        <button type="button" class="btn-cancel-sm" onclick="closePanelNew('edu')">Batal</button>
                        <button type="button" class="btn-save-sm" onclick="saveEduEntry()">Tambah</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Certifications block -->
        <div class="section-block">
            <div class="section-card-new" id="card-cert">
                <div class="section-card-left" style="width:100%;">
                    <h3 class="section-card-title">
                        Sertifikasi
                        <span class="section-optional-badge">(Opsional)</span>
                    </h3>
                    <p class="section-card-desc">Tunjukkan sertifikat atau penghargaan profesional yang kamu miliki.</p>
                    <button type="button" class="btn-add-section-new" onclick="togglePanelNew('cert', event)">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Tambah baru
                    </button>
                    <div class="section-items-list" id="cert-items-list" style="margin-top:12px;"></div>
                    <div id="cert-hidden-inputs"></div>
                </div>
            </div>
            <div class="section-expand-panel-new" id="panel-cert">
                <div class="work-add-box">
                    <div class="work-add-box-header">
                        <span class="work-add-box-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            Tambah baru
                        </span>
                        <button type="button" class="work-add-box-close" onclick="closePanelNew('cert')"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
                    </div>
                    <div class="work-add-box-body">
                        <input type="text" class="form-input" id="cert-name-input"
                            placeholder="Sertifikat atau penghargaan" style="margin-bottom:10px;">
                        <input type="text" class="form-input" id="cert-issuer-input"
                            placeholder="Diterima dari (Contoh: Adobe)" style="margin-bottom:10px;">
                        <div class="skf-wrap" id="skf-cert-year" tabindex="0"
                            onclick="skfToggle('skf-cert-year')"
                            onblur="setTimeout(()=>skfClose('skf-cert-year'),150)">
                            <div class="skf-display">
                                <span id="skf-cert-year-txt" class="skf-display-placeholder">Tahun diterima</span>
                            </div>
                            <svg class="skf-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                            <div class="skf-panel">
                                <div class="skf-list">
                                    @for($y = date('Y'); $y >= 1970; $y--)
                                        <div class="skf-item" onmousedown="skfSelect('skf-cert-year','skf-cert-year-txt','cert-year-input','{{ $y }}')">{{ $y }}</div>
                                    @endfor
                                </div>
                            </div>
                            <input type="hidden" id="cert-year-input" value="">
                        </div>
                    </div>
                    <div class="skill-form-actions">
                        <button type="button" class="btn-cancel-sm" onclick="closePanelNew('cert')">Batal</button>
                        <button type="button" class="btn-save-sm" onclick="saveCertEntry()">Tambah</button>
                    </div>
                </div>
            </div>
        </div>

    </div>{{-- .section-two-blocks --}}

</div>{{-- .manual-outer-card --}}

<!-- PORTFOLIO OVERLAY -->
<div class="portfolio-overlay" id="portfolio-overlay">
    <div class="portfolio-avatar-blur" id="portfolio-avatar-blur"></div>
    <div class="portfolio-blur-bg" id="portfolio-blur-bg"></div>
    <div class="portfolio-content">
        <h1 class="portfolio-heading">Apakah kamu punya portfolio atau website?</h1>
        <p class="portfolio-sub">Ini tidak akan dibagikan secara publik.</p>
        <div class="portfolio-card">
            <p class="portfolio-card-label">Tambah link <span class="portfolio-label-optional">(Opsional)</span></p>
            <input type="text" id="portfolio-link-input" class="portfolio-link-input" placeholder="mypersonalwebsite.com" autocomplete="off" onkeydown="if(event.key==='Enter'){event.preventDefault();addPortfolioLink();}">
            <div class="portfolio-links-list" id="portfolio-links-list"></div>
            <button type="button" class="btn-portfolio-add" onclick="addPortfolioLink()">Tambah</button>
        </div>
    </div>
</div>
<div id="hidden-portfolio-links"></div>

</form>
</div>{{-- #view-manual --}}


<!-- MODALS -->
<div class="inline-modal-overlay" id="modal-name" onclick="closeModalOutside(event,'modal-name')">
    <div class="inline-modal">
        <h3 class="inline-modal-title">Nama Tampilan</h3>
        <p class="inline-modal-sub">Ini adalah nama yang akan dilihat oleh pelajar di profilmu.</p>
        <label class="form-label">Nama Tampilan</label>
        <input type="text" class="form-input" id="input-display-name" placeholder="Masukkan nama tampilan" value="{{ Auth::user()->name ?? '' }}">
        <div class="modal-footer">
            <button type="button" class="btn-modal-cancel" onclick="closeModal('modal-name')">Batal</button>
            <button type="button" class="btn-modal-save" onclick="saveDisplayName()">Simpan</button>
        </div>
    </div>
</div>
<div class="inline-modal-overlay" id="modal-title" onclick="closeModalOutside(event,'modal-title')">
    <div class="inline-modal">
        <h3 class="inline-modal-title">Judul Profil</h3>
        <p class="inline-modal-sub">Deskripsikan dirimu dalam satu kalimat singkat.</p>
        <label class="form-label">Judul</label>
        <input type="text" class="form-input" id="input-title" placeholder="Contoh: Pengajar Python & Data Science berpengalaman 5 tahun">
        <div class="modal-footer">
            <button type="button" class="btn-modal-cancel" onclick="closeModal('modal-title')">Batal</button>
            <button type="button" class="btn-modal-save" onclick="saveTitle()">Simpan</button>
        </div>
    </div>
</div>


<!-- BOTTOM BAR -->
<div class="onb-bottom">
    <div class="progress-bar-container">
        <div class="progress-bar-fill" id="progress-bar-fill"></div>
    </div>
    <div class="onb-footer">
        <button type="button" class="btn-back" id="btn-back" style="visibility:hidden;" onclick="handleBack()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Kembali
        </button>
        <button type="button" class="btn-continue" id="btn-start-continue" onclick="handleStartContinue()">Lanjutkan</button>
        <button type="button" class="btn-continue" id="btn-manual-continue" style="display:none; opacity:0.45;" disabled onclick="showPortfolio()">Lanjutkan</button>
        <button type="button" class="btn-continue active" id="btn-portfolio-continue" style="display:none;" onclick="showSplashAndSubmit()">Lanjutkan</button>
    </div>
</div>


<script>
/* ════════════════════════════════════════
   VIEW SWITCHING
════════════════════════════════════════ */
let currentView = 'start';
let selectedOption = null;

function showView(view) {
    currentView = view;
    const isStart     = view === 'start';
    const isManual    = view === 'manual';
    const isPortfolio = view === 'portfolio';

    document.getElementById('view-start').style.display  = isStart ? '' : 'none';
    document.getElementById('view-manual').style.display = (isManual || isPortfolio) ? 'block' : 'none';
    document.getElementById('portfolio-overlay').classList.toggle('active', isPortfolio);
    document.getElementById('bg-orb').style.opacity = isStart ? '1' : '0';

    document.getElementById('btn-back').style.visibility = isStart ? 'hidden' : 'visible';
    document.getElementById('btn-start-continue').style.display     = isStart ? '' : 'none';
    document.getElementById('btn-manual-continue').style.display    = isManual ? '' : 'none';
    document.getElementById('btn-portfolio-continue').style.display = isPortfolio ? '' : 'none';

    const progress = { start: '10%', manual: '40%', portfolio: '90%' };
    document.getElementById('progress-bar-fill').style.width = progress[view];

    if (isPortfolio) {
        positionPortfolioAvatarWindow();
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = '';
    }

    if (!isStart) window.scrollTo(0, 0);
}

function handleBack() {
    if (currentView === 'portfolio') showView('manual');
    else if (currentView === 'manual') showView('start');
}

function positionPortfolioAvatarWindow() {
    const avatar = document.getElementById('avatar-circle');
    if (!avatar) return;
    const rect = avatar.getBoundingClientRect();
    const navH = 60; // tinggi navbar
    const pad = 24;  // padding ekstra di sekitar avatar

    // Posisi blur element tepat di atas avatar
    const blurEl = document.getElementById('portfolio-avatar-blur');
    blurEl.style.left   = (rect.left - pad) + 'px';
    blurEl.style.top    = (rect.top - navH - pad) + 'px';
    blurEl.style.width  = (rect.width  + pad * 2) + 'px';
    blurEl.style.height = (rect.height + pad * 2) + 'px';

    // Buat lubang transparan di background putih persis di area avatar
    const cx = rect.left + rect.width  / 2;
    const cy = (rect.top - navH) + rect.height / 2;
    const r  = rect.width / 2 + pad;
    const mask = `radial-gradient(circle ${r}px at ${cx}px ${cy}px, transparent ${r - 6}px, black ${r + 6}px)`;
    const bg = document.getElementById('portfolio-blur-bg');
    bg.style.webkitMaskImage = mask;
    bg.style.maskImage = mask;
}

/* ════════════════════════════════════════
   START VIEW
════════════════════════════════════════ */
function toggleUpload() {
    const card = document.getElementById('option-upload');
    const isOpen = card.classList.contains('open');
    document.getElementById('option-manual').classList.remove('selected');
    if (!isOpen) { card.classList.add('open', 'selected'); selectedOption = 'upload'; }
    else         { card.classList.remove('open', 'selected'); selectedOption = null; }
    updateStartContinue();
}
function selectManual() {
    document.getElementById('option-upload').classList.remove('open', 'selected');
    document.getElementById('option-manual').classList.add('selected');
    selectedOption = 'manual';
    updateStartContinue();
}
function updateStartContinue() {
    document.getElementById('btn-start-continue').classList.toggle('active', !!selectedOption);
}
function handleStartContinue() {
    if (!selectedOption) return;
    if (selectedOption === 'manual') { showView('manual'); return; }
    const fi = document.getElementById('cv-file-input');
    if (fi.files.length > 0) {
        startCvProcessing(fi.files[0]);
    } else {
        showView('manual');
    }
}

/* ════════════════════════════════════════
   PORTFOLIO
════════════════════════════════════════ */
let portfolioLinks = [];
function showPortfolio() { showView('portfolio'); }
function addPortfolioLink() {
    const input = document.getElementById('portfolio-link-input');
    let val = input.value.trim();
    if (!val) return;
    if (!/^https?:\/\//i.test(val)) val = 'https://' + val;
    if (portfolioLinks.includes(val)) { input.classList.add('error'); setTimeout(() => input.classList.remove('error'), 700); input.value=''; return; }
    try { new URL(val); } catch { input.classList.add('error'); setTimeout(() => input.classList.remove('error'), 700); return; }
    portfolioLinks.push(val); input.value=''; input.focus(); renderPortfolioLinks();
}
function removePortfolioLink(idx) { portfolioLinks.splice(idx,1); renderPortfolioLinks(); }
function renderPortfolioLinks() {
    document.getElementById('portfolio-links-list').innerHTML = portfolioLinks.map((url,i)=>`
        <div class="portfolio-link-item">
            <span class="portfolio-link-item-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg></span>
            <span class="portfolio-link-item-url">${url}</span>
            <button type="button" class="portfolio-link-item-remove" onclick="removePortfolioLink(${i})"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>`).join('');
    document.getElementById('hidden-portfolio-links').innerHTML = portfolioLinks.map(u=>`<input type="hidden" name="portfolio_links[]" value="${u}">`).join('');
}

/* ════════════════════════════════════════
   PANEL TOGGLE (new design)
════════════════════════════════════════ */
const allPanels = ['about','skills','work','edu','cert'];
function _restorePanelPosition(p) {
    const pPanel = document.getElementById('panel-' + p);
    if (pPanel && pPanel._origParent) {
        pPanel._origParent.insertBefore(pPanel, pPanel._origNext || null);
        pPanel._origParent = null; pPanel._origNext = null;
    }
}
function togglePanelNew(id, event) {
    if (event) event.stopPropagation();
    const panel = document.getElementById('panel-' + id);
    const isOpen = panel.classList.contains('open');
    allPanels.forEach(p => {
        document.getElementById('panel-' + p).classList.remove('open');
        _restorePanelPosition(p);
        const btn = document.querySelector('#card-' + p + ' .btn-add-section-new');
        if (btn) btn.style.display = '';
        const previewBtn = document.querySelector('#preview-' + p + ' .btn-add-section-new');
        if (previewBtn) previewBtn.style.display = '';
    });
    if (!isOpen) {
        if (id === 'skills') {
            const preview = document.getElementById('preview-skills');
            if (preview && preview.classList.contains('visible')) {
                panel._origParent = panel.parentElement;
                panel._origNext = panel.nextSibling;
                preview.insertBefore(panel, document.getElementById('skill-cards-list'));
                const previewBtn = preview.querySelector('.btn-add-section-new');
                if (previewBtn) previewBtn.style.display = 'none';
            }
        }
        panel.classList.add('open');
        const btn = document.querySelector('#card-' + id + ' .btn-add-section-new');
        if (btn) btn.style.display = 'none';
    }
}
function closePanelNew(id) {
    const panel = document.getElementById('panel-' + id);
    panel.classList.remove('open');
    _restorePanelPosition(id);
    const btn = document.querySelector('#card-' + id + ' .btn-add-section-new');
    if (btn) btn.style.display = '';
    const previewBtn = document.querySelector('#preview-' + id + ' .btn-add-section-new');
    if (previewBtn) previewBtn.style.display = '';
    updateSectionPreviews();
}

function updateSectionPreviews() {
    // About
    const aboutText = (document.getElementById('about-textarea').value || '').trim();
    const hasAbout = aboutText.length >= 150;
    document.getElementById('card-about').style.display = hasAbout ? 'none' : '';
    const previewAbout = document.getElementById('preview-about');
    previewAbout.classList.toggle('visible', hasAbout);
    if (hasAbout) document.getElementById('preview-about-text').textContent = aboutText;

    // Skills
    const hasSkills = skills.length > 0;
    document.getElementById('card-skills').style.display = hasSkills ? 'none' : '';
    document.getElementById('preview-skills').classList.toggle('visible', hasSkills);

    // Work
    const hasWork = workEntries.length > 0;
    document.getElementById('card-work').style.display = hasWork ? 'none' : '';
    document.getElementById('preview-work').classList.toggle('visible', hasWork);

}

function editSectionPreview(id) {
    document.getElementById('preview-' + id).classList.remove('visible');
    document.getElementById('card-' + id).style.display = '';
    togglePanelNew(id, null);
}

document.addEventListener('click', function(e) {
    if (!allPanels.some(id => document.getElementById('panel-' + id).classList.contains('open'))) return;
    if (!e.target.closest('.section-expand-panel-new') && !e.target.closest('.section-preview-card')) {
        allPanels.forEach(id => closePanelNew(id));
    }
});

/* ════════════════════════════════════════
   FORM VALIDATION
════════════════════════════════════════ */
const requiredFields = { display_name: false, title: false, about: false, skills: false };
function checkFormValid() {
    const allValid = Object.values(requiredFields).every(Boolean);
    const btn = document.getElementById('btn-manual-continue');
    btn.classList.toggle('active', allValid);
    btn.disabled = !allValid;
    btn.style.cursor = allValid ? 'pointer' : 'not-allowed';
    btn.style.opacity = allValid ? '1' : '0.45';
}

/* ════════════════════════════════════════
   MODAL
════════════════════════════════════════ */
function openModal(type) { document.getElementById('modal-'+type).classList.add('open'); }
function closeModal(id)  { document.getElementById(id).classList.remove('open'); }
function closeModalOutside(e,id) { if (e.target===e.currentTarget) closeModal(id); }
function saveDisplayName() {
    const val = document.getElementById('input-display-name').value.trim();
    if (val) {
        const el = document.getElementById('display-name-text');
        el.textContent = val; el.classList.remove('placeholder');
        document.getElementById('hidden-display-name').value = val;
        requiredFields.display_name = true; checkFormValid();
    }
    closeModal('modal-name');
}
function saveTitle() {
    const val = document.getElementById('input-title').value.trim();
    if (val) {
        const el = document.getElementById('title-text');
        el.textContent = val; el.classList.remove('placeholder');
        document.getElementById('hidden-title').value = val;
        requiredFields.title = true; checkFormValid();
    }
    closeModal('modal-title');
}

/* ════════════════════════════════════════
   AVATAR
════════════════════════════════════════ */
document.getElementById('avatar-input').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { document.getElementById('avatar-circle').innerHTML = `<img src="${e.target.result}" alt="avatar">`; };
        reader.readAsDataURL(this.files[0]);
    }
});

/* ════════════════════════════════════════
   LANGUAGE POPOVER
════════════════════════════════════════ */
let selectedLevel=null, selectedLevelLabel=null, languages=[];
function toggleLangPopover(e) { e.stopPropagation(); document.getElementById('lang-popover').classList.toggle('open'); }
function closeLangPopover() {
    document.getElementById('lang-popover').classList.remove('open');
    selectedLevel=null; selectedLevelLabel=null;
    skfReset('skf-lang-select','skf-lang-select-txt','lang-select','Pilih Bahasa');
    const lvlTxt=document.getElementById('skf-lang-level-txt');
    lvlTxt.textContent='Level'; lvlTxt.className='skf-display-placeholder';
    skfClose('skf-lang-level');
    document.getElementById('btn-lang-save').disabled=true;
}
function selectLang(val,label) {
    document.getElementById('lang-select').value=val;
    const txt=document.getElementById('skf-lang-select-txt');
    txt.textContent=label; txt.className='skf-display-text';
    skfClose('skf-lang-select');
    checkLangSaveBtn();
}
function selectLevel(val,label) {
    selectedLevel=val; selectedLevelLabel=label;
    const txt=document.getElementById('skf-lang-level-txt');
    txt.textContent=label; txt.className='skf-display-text';
    skfClose('skf-lang-level');
    checkLangSaveBtn();
}
function checkLangSaveBtn() {
    document.getElementById('btn-lang-save').disabled=!document.getElementById('lang-select').value||!selectedLevel;
}
function saveLang() {
    const langVal=document.getElementById('lang-select').value;
    const langText=document.getElementById('skf-lang-select-txt').textContent;
    if (!langVal||!selectedLevel) return;
    if (languages.find(l=>l.lang===langVal)) { alert('Bahasa ini sudah ditambahkan.'); return; }
    languages.push({lang:langVal,level:selectedLevel,label:langText,levelLabel:selectedLevelLabel});
    renderLangTags(); syncLangHidden(); closeLangPopover();
}
function removeLang(langVal) { languages=languages.filter(l=>l.lang!==langVal); renderLangTags(); syncLangHidden(); }
function renderLangTags() {
    document.getElementById('lang-tags').innerHTML=languages.map(l=>
        `<span class="lang-tag">${l.label} · ${l.levelLabel}<button type="button" class="lang-tag-remove" onclick="removeLang('${l.lang}')">×</button></span>`
    ).join('');
    const btn=document.getElementById('lang-add-btn');
    if(btn) btn.textContent = languages.length>0 ? '+ Tambah lagi' : 'Tambahkan bahasa';
}
function syncLangHidden() { document.getElementById('hidden-languages').value=JSON.stringify(languages.map(l=>({lang:l.lang,level:l.level}))); }

/* ════════════════════════════════════════
   ABOUT
════════════════════════════════════════ */
function updateAboutCount(val) {
    const count=val.length, el=document.getElementById('about-char-count');
    el.textContent = count<150 ? `Minimum 150 karakter (${count}/150)` : `${count}/3000 karakter`;
    el.style.color = count<150 ? '#ef4444' : '#9ca3af';
    requiredFields.about = count>=150; checkFormValid();
}

/* ════════════════════════════════════════
   SKILLS — predefined subject list + modern combobox
════════════════════════════════════════ */
const SKILL_LIST = [
    'Matematika','Fisika','Kimia','Biologi',
    'Bahasa Indonesia','Bahasa Inggris','Bahasa Arab','Bahasa Mandarin',
    'Bahasa Jepang','Bahasa Jerman','Bahasa Perancis','Bahasa Korea',
    'Sejarah','Geografi','Ekonomi','Akuntansi','Sosiologi',
    'Seni Rupa','Seni Musik',
    'Pendidikan Agama Islam','Pendidikan Agama Kristen',
    'Pendidikan Agama Hindu','Pendidikan Agama Budha',
    'Pendidikan Kewarganegaraan','Ilmu Pengetahuan Sosial (IPS)',
    'Ilmu Pengetahuan Alam (IPA)',
    'Kalkulus','Statistika','Aljabar Linear',
    'Microsoft Office','Komputer Dasar',
    'Pemrograman Python','Pemrograman JavaScript','Pemrograman Java',
    'Pemrograman C/C++','Pemrograman PHP',
    'Web Development','Mobile Development (Android/iOS)',
    'Data Science','Machine Learning','Desain Grafis',
    'Fotografi & Videografi','Persiapan UTBK/SBMPTN',
    'Persiapan TOEFL/IELTS','Manajemen Bisnis','Pemasaran Digital',
    'Psikologi Umum','Fisika Modern','Teknik Elektro Dasar',
    'Olahraga & Kesehatan'
];

let skills=[];
let skillSuggIdx=-1;

/* ── Skill search combobox ── */
function openSkfSkill() {
    document.getElementById('skf-skill-wrap').classList.add('open');
    const box=document.getElementById('skill-suggestions');
    if (!document.getElementById('skill-name-input').value.trim()) {
        box.innerHTML='<div class="skf-hint">Mulai ketik untuk mencari mata pelajaran</div>';
    }
}
function closeSkfSkill() {
    document.getElementById('skf-skill-wrap').classList.remove('open');
}

function filterSkillSuggestions(q) {
    const box=document.getElementById('skill-suggestions');
    const val=q.trim().toLowerCase();
    skillSuggIdx=-1;
    document.getElementById('skf-skill-wrap').classList.add('open');
    if (!val) {
        box.innerHTML='<div class="skf-hint">Mulai ketik untuk mencari mata pelajaran</div>';
        return;
    }
    const matches=SKILL_LIST.filter(s=>s.toLowerCase().includes(val));
    if (!matches.length) {
        box.innerHTML='<div class="skf-empty">Tidak ditemukan dalam daftar mata pelajaran</div>';
        return;
    }
    const esc=val.replace(/[.*+?^${}()|[\]\\]/g,'\\$&');
    box.innerHTML=matches.map(s=>{
        const idx=s.toLowerCase().indexOf(val);
        const pre=s.slice(0,idx), mid=s.slice(idx,idx+val.length), suf=s.slice(idx+val.length);
        const safe=s.replace(/'/g,"\\'");
        return `<div class="skf-item" data-value="${s}" onmousedown="selectSkillSugg('${safe}')">${pre}${mid}${suf?`<strong>${suf}</strong>`:''}</div>`;
    }).join('');
}

function selectSkillSugg(val) {
    document.getElementById('skill-name-input').value=val;
    document.getElementById('skill-suggestions').innerHTML='';
    document.getElementById('skf-skill-wrap').classList.remove('open');
    skillSuggIdx=-1;
}

function handleSkillKey(e) {
    const box=document.getElementById('skill-suggestions');
    const items=box.querySelectorAll('.skf-item');
    if (e.key==='ArrowDown') {
        e.preventDefault();
        skillSuggIdx=Math.min(skillSuggIdx+1,items.length-1);
        items.forEach((el,i)=>el.classList.toggle('focused',i===skillSuggIdx));
        if(items[skillSuggIdx]) items[skillSuggIdx].scrollIntoView({block:'nearest'});
    } else if (e.key==='ArrowUp') {
        e.preventDefault();
        skillSuggIdx=Math.max(skillSuggIdx-1,0);
        items.forEach((el,i)=>el.classList.toggle('focused',i===skillSuggIdx));
    } else if (e.key==='Enter') {
        e.preventDefault();
        if(skillSuggIdx>=0&&items[skillSuggIdx]) selectSkillSugg(items[skillSuggIdx].dataset.value);
        else addSkill();
    } else if (e.key==='Escape') {
        closeSkfSkill();
    }
}

/* ── Level custom dropdown ── */
function toggleSkfLevel() {
    document.getElementById('skf-level-wrap').classList.toggle('open');
}
function closeSkfLevel() {
    document.getElementById('skf-level-wrap').classList.remove('open');
}
function selectSkfLevel(val) {
    document.getElementById('skill-level-select').value=val;
    const txt=document.getElementById('skf-level-text');
    txt.textContent=val; txt.className='skf-display-text';
    closeSkfLevel();
}

/* ── addSkill ── */
function addSkill() {
    const rawName=document.getElementById('skill-name-input').value.trim();
    const level=document.getElementById('skill-level-select').value;
    if (!rawName) return;
    const exact=SKILL_LIST.find(s=>s.toLowerCase()===rawName.toLowerCase());
    if (!exact) {
        document.getElementById('skill-name-input').value='';
        closeSkfSkill();
        return;
    }
    if (skills.find(s=>s.name.toLowerCase()===exact.toLowerCase())) { alert('Mata pelajaran ini sudah ditambahkan.'); return; }
    skills.push({name:exact, level:level||'Pemula'});
    document.getElementById('skill-name-input').value='';
    closeSkfSkill();
    document.getElementById('skill-level-select').value='';
    const txt=document.getElementById('skf-level-text');
    txt.textContent='Tingkat keahlian'; txt.className='skf-display-placeholder';
    renderSkillCards(); syncSkillsHidden();
    requiredFields.skills=skills.length>0; checkFormValid(); updateSectionPreviews();
    closePanelNew('skills');
}
function removeSkill(i) { skills.splice(i,1); renderSkillCards(); syncSkillsHidden(); requiredFields.skills=skills.length>0; checkFormValid(); updateSectionPreviews(); }
function toggleSkillMenu(i,e) {
    e.stopPropagation();
    const menu=document.getElementById('skill-menu-'+i);
    const isOpen=menu.classList.contains('open');
    closeAllSkillMenus();
    if (!isOpen) menu.classList.add('open');
}
function closeAllSkillMenus() { document.querySelectorAll('.skill-card-dropdown').forEach(m=>m.classList.remove('open')); }
let editingSkillIndex=null, editSkillName='', editSkillLevel='', originalSkillName='', originalSkillLevel='';
function editSkill(i) {
    closeAllSkillMenus();
    editingSkillIndex=i;
    editSkillName=originalSkillName=skills[i].name;
    editSkillLevel=originalSkillLevel=skills[i].level;
    renderSkillCards();
}
function checkEditChanged() {
    const btn=document.getElementById('edit-update-btn');
    if (!btn) return;
    btn.disabled=(editSkillName===originalSkillName && editSkillLevel===originalSkillLevel);
}
function cancelEditSkill() { editingSkillIndex=null; renderSkillCards(); }
function deleteSkillFromEdit() {
    if (editingSkillIndex===null) return;
    skills.splice(editingSkillIndex,1);
    editingSkillIndex=null;
    renderSkillCards(); syncSkillsHidden();
    requiredFields.skills=skills.length>0; checkFormValid(); updateSectionPreviews();
}
function updateSkill() {
    if (editingSkillIndex===null||!editSkillName||!editSkillLevel) return;
    skills[editingSkillIndex]={name:editSkillName,level:editSkillLevel};
    editingSkillIndex=null;
    renderSkillCards(); syncSkillsHidden();
}
function setEditSkillName(val) {
    editSkillName=val;
    const txt=document.getElementById('edit-skill-name-txt');
    if (txt) { txt.textContent=val; txt.className='skf-display-text'; }
    skfClose('edit-skill-name-wrap');
    checkEditChanged();
}
function setEditSkillLevel(val) {
    editSkillLevel=val;
    const txt=document.getElementById('edit-skill-level-txt');
    if (txt) { txt.textContent=val; txt.className='skf-display-text'; }
    skfClose('edit-skill-level-wrap');
    checkEditChanged();
}
function getSkillListHTML(fn) {
    return SKILL_LIST.map(sk=>`<div class="skf-item" onmousedown="${fn}('${sk}')">${sk}</div>`).join('');
}
document.addEventListener('click', function(e) {
    closeAllSkillMenus();
    if (editingSkillIndex !== null) {
        const editCard = document.querySelector('.skill-card-edit');
        if (editCard && !editCard.contains(e.target)) cancelEditSkill();
    }
});
function renderSkillCards() {
    document.getElementById('skill-cards-list').innerHTML=skills.length===0?'':skills.map((s,i)=>{
        if (i===editingSkillIndex) {
            return `<div class="skill-card-item skill-card-edit">
                <div class="skf-wrap" id="edit-skill-name-wrap" style="margin-bottom:10px;" tabindex="0"
                    onclick="skfToggle('edit-skill-name-wrap')"
                    onblur="setTimeout(()=>skfClose('edit-skill-name-wrap'),150)">
                    <div class="skf-display"><span id="edit-skill-name-txt" class="skf-display-text">${s.name}</span></div>
                    <svg class="skf-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    <div class="skf-panel"><div class="skf-list">${getSkillListHTML('setEditSkillName')}</div></div>
                </div>
                <div class="skf-wrap" id="edit-skill-level-wrap" tabindex="0"
                    onclick="skfToggle('edit-skill-level-wrap')"
                    onblur="setTimeout(()=>skfClose('edit-skill-level-wrap'),150)">
                    <div class="skf-display"><span id="edit-skill-level-txt" class="skf-display-text">${s.level}</span></div>
                    <svg class="skf-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    <div class="skf-panel"><div class="skf-list">
                        <div class="skf-item" onmousedown="setEditSkillLevel('Pemula')">Pemula</div>
                        <div class="skf-item" onmousedown="setEditSkillLevel('Menengah')">Menengah</div>
                        <div class="skf-item" onmousedown="setEditSkillLevel('Mahir')">Mahir</div>
                        <div class="skf-item" onmousedown="setEditSkillLevel('Ahli')">Ahli</div>
                    </div></div>
                </div>
                <div class="skill-edit-actions">
                    <button type="button" class="skill-delete-link" onclick="deleteSkillFromEdit()">Hapus</button>
                    <div style="display:flex;gap:6px;">
                        <button type="button" class="btn-cancel-sm" style="padding:7px 14px;" onclick="cancelEditSkill()">Batal</button>
                        <button type="button" class="btn-update-sm" id="edit-update-btn" onclick="updateSkill()" disabled>Simpan</button>
                    </div>
                </div>
            </div>`;
        }
        return `<div class="skill-card-item">
            <div><div class="skill-card-name">${s.name}</div><div class="skill-card-level">${s.level}</div></div>
            <div class="skill-card-menu-wrap">
                <button type="button" class="skill-card-menu" onclick="toggleSkillMenu(${i},event)">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
                </button>
                <div class="skill-card-dropdown" id="skill-menu-${i}">
                    <div class="skill-card-dropdown-item" onmousedown="editSkill(${i})">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                    </div>
                    <div class="skill-card-dropdown-item danger" onmousedown="removeSkill(${i})">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                        Delete
                    </div>
                </div>
            </div>
        </div>`;
    }).join('');
}
function syncSkillsHidden() { document.getElementById('hidden-skills').value=JSON.stringify(skills); }

/* ════════════════════════════════════════
   GENERIC SKF DROPDOWN HELPERS
════════════════════════════════════════ */
function skfToggle(wrapId) { document.getElementById(wrapId).classList.toggle('open'); }
function skfClose(wrapId)  { document.getElementById(wrapId).classList.remove('open'); }
function skfSelect(wrapId, txtId, inputId, val) {
    document.getElementById(inputId).value = val;
    const t = document.getElementById(txtId);
    t.textContent = val; t.className = 'skf-display-text';
    skfClose(wrapId);
}
function skfReset(wrapId, txtId, inputId, placeholder) {
    document.getElementById(inputId).value = '';
    const t = document.getElementById(txtId);
    if (t) { t.textContent = placeholder; t.className = 'skf-display-placeholder'; }
    skfClose(wrapId);
}

/* ════════════════════════════════════════
   WORK
════════════════════════════════════════ */
let workEntries=[];
function toggleWorkEnd(cb) { const w=document.getElementById('work-end-wrap'); w.style.opacity=cb.checked?'0.4':'1'; document.getElementById('work-end-input').disabled=cb.checked; }
function updateWorkCount(val) { document.getElementById('work-char-count').textContent=val.length; }
function saveWorkEntry() {
    const title=document.getElementById('work-title-input').value.trim();
    if (!title) { alert('Jabatan / Posisi wajib diisi.'); return; }
    workEntries.push({ title, type:document.getElementById('work-type-input').value, company:document.getElementById('work-company-input').value.trim(), start:document.getElementById('work-start-input').value.trim(), end:document.getElementById('work-current-check').checked?'Sekarang':document.getElementById('work-end-input').value.trim(), desc:document.getElementById('work-desc-input').value.trim() });
    renderWorkItems(); syncWorkHidden(); closePanelNew('work');
    ['work-title-input','work-company-input','work-start-input','work-end-input','work-desc-input'].forEach(id=>{ const el=document.getElementById(id); if(el) el.value=''; });
    skfReset('skf-work-type','skf-work-type-txt','work-type-input','Tipe Pekerjaan (Opsional)');
    document.getElementById('work-current-check').checked=false;
    document.getElementById('work-char-count').textContent='0';
}
function removeWorkEntry(i) { workEntries.splice(i,1); renderWorkItems(); syncWorkHidden(); updateSectionPreviews(); }
function renderWorkItems() {
    document.getElementById('work-items-list').innerHTML=workEntries.length===0?'':workEntries.map((e,i)=>
        `<div class="section-item-card"><div><div class="section-item-title">${e.title}${e.type?` <span style="font-weight:400;color:#9ca3af;font-size:12px;">· ${e.type}</span>`:''}</div><div class="section-item-sub">${e.company||''}</div><div class="section-item-meta">${e.start?e.start+(e.end?' – '+e.end:''):''}</div></div><button type="button" class="section-item-menu" onclick="removeWorkEntry(${i})"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg></button></div>`
    ).join('');
}
function syncWorkHidden() {
    document.getElementById('work-hidden-inputs').innerHTML=workEntries.map(e=>
        `<input type="hidden" name="work_title[]" value="${e.title}"><input type="hidden" name="work_company[]" value="${e.company}"><input type="hidden" name="work_start[]" value="${e.start}"><input type="hidden" name="work_end[]" value="${e.end}"><input type="hidden" name="work_desc[]" value="${e.desc}">`
    ).join('');
}

/* ════════════════════════════════════════
   EDUCATION
════════════════════════════════════════ */
let eduEntries=[];
function saveEduEntry() {
    const inst=document.getElementById('edu-institution-input').value.trim();
    if (!inst) { alert('Nama institusi wajib diisi.'); return; }
    eduEntries.push({
        country: document.getElementById('edu-country-input').value.trim(),
        institution: inst,
        degree: document.getElementById('edu-degree-input').value.trim(),
        field: document.getElementById('edu-field-input').value.trim(),
        year: document.getElementById('edu-year-input').value.trim()
    });
    renderEduItems(); syncEduHidden();
    ['edu-institution-input','edu-field-input'].forEach(id=>{ const el=document.getElementById(id); if(el) el.value=''; });
    skfReset('skf-edu-country','skf-edu-country-txt','edu-country-input','Negara');
    skfReset('skf-edu-degree','skf-edu-degree-txt','edu-degree-input','Gelar');
    skfReset('skf-edu-year','skf-edu-year-txt','edu-year-input','Tahun lulus');
    closePanelNew('edu');
}
function removeEduEntry(i) { eduEntries.splice(i,1); renderEduItems(); syncEduHidden(); }
function renderEduItems() {
    document.getElementById('edu-items-list').innerHTML=eduEntries.length===0?'':eduEntries.map((e,i)=>
        `<div class="section-item-card"><div><div class="section-item-title">${e.institution}${e.country?' &mdash; '+e.country:''}</div><div class="section-item-sub">${[e.degree,e.field].filter(Boolean).join(', ')}</div><div class="section-item-meta">${e.year?'Lulus '+e.year:''}</div></div><button type="button" class="section-item-menu" onclick="removeEduEntry(${i})"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg></button></div>`
    ).join('');
}
function syncEduHidden() {
    document.getElementById('edu-hidden-inputs').innerHTML=eduEntries.map(e=>
        `<input type="hidden" name="edu_country[]" value="${e.country}"><input type="hidden" name="edu_institution[]" value="${e.institution}"><input type="hidden" name="edu_degree[]" value="${e.degree}"><input type="hidden" name="edu_field[]" value="${e.field}"><input type="hidden" name="edu_year[]" value="${e.year}">`
    ).join('');
}

/* ════════════════════════════════════════
   CERTIFICATIONS
════════════════════════════════════════ */
let certEntries=[];
function saveCertEntry() {
    const name=document.getElementById('cert-name-input').value.trim();
    if (!name) { alert('Nama sertifikasi wajib diisi.'); return; }
    certEntries.push({ name, issuer:document.getElementById('cert-issuer-input').value.trim(), year:document.getElementById('cert-year-input').value.trim() });
    renderCertItems(); syncCertHidden();
    ['cert-name-input','cert-issuer-input'].forEach(id=>document.getElementById(id).value='');
    skfReset('skf-cert-year','skf-cert-year-txt','cert-year-input','Tahun diterima');
    closePanelNew('cert');
}
function removeCertEntry(i) { certEntries.splice(i,1); renderCertItems(); syncCertHidden(); }
function renderCertItems() {
    document.getElementById('cert-items-list').innerHTML=certEntries.length===0?'':certEntries.map((e,i)=>
        `<div class="section-item-card"><div><div class="section-item-title">${e.name}</div><div class="section-item-sub">${e.issuer||''}</div><div class="section-item-meta">${e.year||''}</div></div><button type="button" class="section-item-menu" onclick="removeCertEntry(${i})"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg></button></div>`
    ).join('');
}
function syncCertHidden() {
    document.getElementById('cert-hidden-inputs').innerHTML=certEntries.map(e=>
        `<input type="hidden" name="cert_name[]" value="${e.name}"><input type="hidden" name="cert_issuer[]" value="${e.issuer}"><input type="hidden" name="cert_year[]" value="${e.year}">`
    ).join('');
}

/* ════════════════════════════════════════
   CV DRAG & DROP
════════════════════════════════════════ */
(function() {
    var dropZone    = document.getElementById('drop-zone');
    var fileInput   = document.getElementById('cv-file-input');
    var fileInput2  = document.getElementById('cv-file-input-2');

    // Stop bubbling so tapping the file inputs doesn't collapse the panel
    var bodyInner = dropZone ? dropZone.closest('.option-body-inner') : null;
    if (bodyInner) {
        ['click', 'touchend'].forEach(function(evt) {
            bodyInner.addEventListener(evt, function(e) {
                if (e.target.closest('#cv-file-input') || e.target.closest('#cv-file-input-2') || e.target.closest('#cv-file-card') || e.target.closest('.cv-file-card-remove')) {
                    e.stopPropagation();
                }
            }, { passive: false });
        });
    }

    function handleFileChange() {
        if (this.files.length > 0) showCvFile(this.files[0]);
    }

    if (fileInput) fileInput.addEventListener('change', handleFileChange);
    if (fileInput2) fileInput2.addEventListener('change', function() {
        if (this.files.length > 0) {
            // sync with the main form input
            if (fileInput) {
                var dt = new DataTransfer();
                dt.items.add(this.files[0]);
                fileInput.files = dt.files;
            }
            showCvFile(this.files[0]);
        }
    });

    if (dropZone) {
        dropZone.addEventListener('dragover',  function(e) { e.preventDefault(); dropZone.parentElement.classList.add('dragover'); });
        dropZone.addEventListener('dragleave', function()  { dropZone.parentElement.classList.remove('dragover'); });
        dropZone.addEventListener('drop', function(e) {
            e.preventDefault(); dropZone.parentElement.classList.remove('dragover');
            var files = e.dataTransfer.files;
            if (files.length > 0 && files[0].type === 'application/pdf') {
                var dt = new DataTransfer(); dt.items.add(files[0]);
                if (fileInput) fileInput.files = dt.files;
                showCvFile(files[0]);
            }
        });
    }
})();

function showCvFile(file) {
    const name     = file.name;
    const sizeKb   = Math.round(file.size / 1024);
    const sizeText = sizeKb >= 1024 ? (sizeKb / 1024).toFixed(1) + ' MB' : sizeKb + ' KB';
    document.getElementById('drop-zone').parentElement.style.display = 'none';
    document.getElementById('cv-file-card-name').textContent  = name;
    document.getElementById('cv-file-card-size').textContent  = sizeText;
    document.getElementById('cv-file-card').classList.add('visible');
    document.getElementById('option-upload').classList.add('selected');
    selectedOption = 'upload';
    updateStartContinue();
}

function removeFile() {
    var fileInput = document.getElementById('cv-file-input');
    var fileInput2 = document.getElementById('cv-file-input-2');
    if (fileInput) fileInput.value = '';
    if (fileInput2) fileInput2.value = '';
    
    document.getElementById('cv-file-card').classList.remove('visible');
    document.getElementById('drop-zone').parentElement.style.display = '';
    document.getElementById('option-upload').classList.remove('selected');
    selectedOption = null;
    updateStartContinue();
}

/* ════════════════════════════════════════
   CV PROCESSING OVERLAY
════════════════════════════════════════ */
const cvStepIds = ['reading','name','profession','languages','summary'];

function setCvStepActive(id) {
    document.getElementById('cv-step-' + id).classList.add('active');
    document.getElementById('status-' + id).innerHTML =
        '<div class="cv-step-spinner-el"></div>';
}
function setCvStepDone(id) {
    document.getElementById('cv-step-' + id).classList.remove('active');
    document.getElementById('cv-step-' + id).classList.add('done');
    document.getElementById('status-' + id).innerHTML =
        '<svg class="cv-step-check-el" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>';
}

function startCvProcessing(file) {
    document.getElementById('cv-processing-overlay').classList.add('active');
    document.body.style.overflow = 'hidden';

    // Reset all steps
    cvStepIds.forEach(id => {
        const row = document.getElementById('cv-step-' + id);
        row.classList.remove('active','done');
        document.getElementById('status-' + id).innerHTML =
            '<svg class="cv-step-pending-el" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/></svg>';
    });

    // Animate steps sequentially
    const delays = [0, 700, 1400, 2100, 2800];
    cvStepIds.forEach((id, i) => {
        setTimeout(() => setCvStepActive(id), delays[i]);
        if (i < cvStepIds.length - 1) {
            setTimeout(() => setCvStepDone(id), delays[i + 1] - 100);
        }
    });

    // AJAX: parse CV
    const formData = new FormData();
    formData.append('cv_file', file);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]') ?
        document.querySelector('meta[name="csrf-token"]').content :
        '{{ csrf_token() }}');

    const minDelay  = new Promise(r => setTimeout(r, 3400));
    const parseCall = fetch('{{ route("tutor.onboarding.parse-cv") }}', {
        method: 'POST',
        body: formData,
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
    }).then(r => r.json()).catch(() => ({}));

    Promise.all([minDelay, parseCall]).then(([, data]) => {
        setCvStepDone('summary');
        setTimeout(() => {
            document.getElementById('cv-processing-overlay').classList.remove('active');
            document.body.style.overflow = '';
            fillFormFromParsed(data || {});
            showView('manual');
        }, 400);
    });
}

/* ════════════════════════════════════════
   FILL FORM FROM PARSED CV DATA
════════════════════════════════════════ */
function getLevelLabel(level) {
    return {basic:'Dasar', conversational:'Percakapan', fluent:'Fasih', native:'Penutur Asli / Bilingual'}[level] || 'Percakapan';
}

function fillFormFromParsed(data) {
    if (!data) return;

    // Display name
    if (data.display_name) {
        const el = document.getElementById('display-name-text');
        el.textContent = data.display_name;
        el.classList.remove('placeholder');
        document.getElementById('hidden-display-name').value = data.display_name;
        document.getElementById('input-display-name').value  = data.display_name;
        requiredFields.display_name = true;
    }

    // Title
    if (data.title) {
        const el = document.getElementById('title-text');
        el.textContent = data.title;
        el.classList.remove('placeholder');
        document.getElementById('hidden-title').value = data.title;
        document.getElementById('input-title').value  = data.title;
        requiredFields.title = true;
    }

    // Bio / Summary
    if (data.bio && data.bio.length > 0) {
        const ta = document.getElementById('about-textarea');
        ta.value = data.bio;
        document.getElementById('hidden-about').value = data.bio;
        updateAboutCount(data.bio);
        // Open about panel to show content
        if (data.bio.length >= 150) {
            togglePanelNew('about', null);
        }
    }

    // Languages
    if (Array.isArray(data.languages) && data.languages.length > 0) {
        languages = data.languages.map(l => ({
            lang: l.lang, level: l.level,
            label: l.lang, levelLabel: getLevelLabel(l.level),
        }));
        renderLangTags();
        syncLangHidden();
    }

    // Skills (max 10)
    if (Array.isArray(data.skills) && data.skills.length > 0) {
        skills = data.skills.slice(0, 10).map(s => ({ name: s.name, level: s.level || 'Menengah' }));
        renderSkillCards();
        syncSkillsHidden();
        requiredFields.skills = true;
    }

    // Work experience
    if (Array.isArray(data.experience) && data.experience.length > 0) {
        workEntries = data.experience.map(e => ({
            title:   e.title   || '',
            type:    '',
            company: e.company || '',
            start:   e.start_year || '',
            end:     e.end_year   || '',
            desc:    e.description || '',
        }));
        renderWorkItems();
        syncWorkHidden();
    }

    // Education
    if (Array.isArray(data.education) && data.education.length > 0) {
        eduEntries = data.education.map(e => ({
            country:     e.country         || '',
            institution: e.institution     || '',
            degree:      e.degree          || '',
            field:       e.field           || '',
            year:        e.graduation_year || '',
        }));
        renderEduItems();
        syncEduHidden();
    }

    // Certifications
    if (Array.isArray(data.certifications) && data.certifications.length > 0) {
        certEntries = data.certifications.map(c => ({
            name:   c.name   || '',
            issuer: c.issuer || '',
            year:   c.year   || '',
        }));
        renderCertItems();
        syncCertHidden();
    }

    checkFormValid();
    updateSectionPreviews();
}

/* ESC key */
document.addEventListener('keydown',e=>{
    if(e.key==='Escape'){
        document.querySelectorAll('.inline-modal-overlay.open').forEach(m=>m.classList.remove('open'));
        document.getElementById('lang-popover').classList.remove('open');
        document.getElementById('level-menu').classList.remove('open');
        allPanels.forEach(id=>closePanelNew(id));
    }
});

/* ════════════════════════════════════════
   SPLASH SCREEN
════════════════════════════════════════ */
function showSplashAndSubmit() {
    document.getElementById('splash-screen').classList.add('active');
    document.body.style.overflow = 'hidden';
    setTimeout(function() {
        document.getElementById('main-form').submit();
    }, 1500);
}

/* Init */
checkFormValid();
showView('start');
</script>

<!-- CV Processing Overlay -->
<div class="cv-processing-overlay" id="cv-processing-overlay">
    <div class="cv-processing-bg-blur"></div>
    <div class="cv-processing-card">
        <h2 class="cv-processing-title">Sedang membaca profilmu...</h2>
        <div id="cv-step-reading" class="cv-step-row">
            <div class="cv-step-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
            <span class="cv-step-label">Membaca file Anda</span>
            <div class="cv-step-status" id="status-reading"><svg class="cv-step-pending-el" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/></svg></div>
        </div>
        <div id="cv-step-name" class="cv-step-row">
            <div class="cv-step-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
            <span class="cv-step-label">Mendapatkan nama Anda</span>
            <div class="cv-step-status" id="status-name"><svg class="cv-step-pending-el" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/></svg></div>
        </div>
        <div id="cv-step-profession" class="cv-step-row">
            <div class="cv-step-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg></div>
            <span class="cv-step-label">Mendeteksi profesi Anda</span>
            <div class="cv-step-status" id="status-profession"><svg class="cv-step-pending-el" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/></svg></div>
        </div>
        <div id="cv-step-languages" class="cv-step-row">
            <div class="cv-step-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></div>
            <span class="cv-step-label">Memindai bahasa</span>
            <div class="cv-step-status" id="status-languages"><svg class="cv-step-pending-el" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/></svg></div>
        </div>
        <div id="cv-step-summary" class="cv-step-row">
            <div class="cv-step-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></div>
            <span class="cv-step-label">Menulis ringkasan Anda</span>
            <div class="cv-step-status" id="status-summary"><svg class="cv-step-pending-el" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/></svg></div>
        </div>
    </div>
</div>

<!-- Splash Screen -->
<div class="splash-screen" id="splash-screen">
    <div class="splash-logo">
        <svg width="32" height="32" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="40" height="40" rx="10" fill="#B088DE"/>
            <path d="M12 28 L20 12 L28 28" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M15 22 H25" stroke="white" stroke-width="3" stroke-linecap="round"/>
        </svg>
        Mentorify
    </div>
    <div class="splash-spinner"></div>
</div>
</body>
</html>