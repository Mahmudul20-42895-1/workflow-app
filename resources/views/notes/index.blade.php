<x-layouts.app>
    <x-slot:title>Notes</x-slot:title>
    <x-slot:header>Notes</x-slot:header>

    @push('styles')
    <style>
        :root {
            --note-amber: #e8bb6e;
            --note-coral: #e58c72;
            --note-lime: #d3e48a;
            --note-violet: #a98be8;
            --note-cyan: #34d8ea;
            --note-ink: #1b1b1f;
            --card-bulb: url('{{ asset("images/notes/bulb-card.jpg") }}');
            --card-typo: url('{{ asset("images/notes/typo-card.jpg") }}');
            --card-modern: url('{{ asset("images/notes/modern-card.jpg") }}');
        }

        .notes-page {
            width: 100%;
        }
        .notes-mob-lang { display: none; }
        @media (max-width: 767px), (max-height: 500px) and (pointer: coarse) {
            .notes-desk-head { display: none !important; }
            .notes-toolbar { margin-top: 0 !important; margin-bottom: 14px !important; gap: 8px !important; }
            .notes-mob-lang {
                display: grid !important; place-items: center;
                width: 38px; height: 38px; border-radius: 50%;
                border: 1px solid rgba(255,255,255,.16);
                background: rgba(255,255,255,.06); color: #e2e8f0; cursor: pointer;
            }
            .notes-mob-lang svg { width: 17px; height: 17px; }
            .notes-grid {
                display: grid !important;
                grid-template-columns: 1fr !important;
                gap: 12px !important;
                margin-top: 12px !important;
                padding-bottom: 110px !important;
            }
            .note-card {
                border-radius: 20px !important;
                padding: 16px 18px !important;
                min-height: auto !important;
                gap: 10px !important;
                transform: none !important;
            }
            .note-card:hover { transform: none !important; }
            .note-card-top { gap: 8px !important; margin-bottom: 0 !important; }
            .note-type-badge { font-size: 10px !important; padding: 4px 9px !important; letter-spacing: .04em !important; }
            .note-pin-btn { width: 30px !important; height: 30px !important; }
            .note-pin-btn svg { width: 14px !important; height: 14px !important; }
            .note-title, .note-card.t-typo .note-title {
                font-size: 16.5px !important;
                line-height: 1.35 !important;
                word-break: break-word !important;
            }
            .note-body {
                font-size: 13px !important;
                line-height: 1.45 !important;
                word-break: break-word !important;
            }
            .note-card-footer {
                padding-top: 10px !important;
                margin-top: 4px !important;
                gap: 8px !important;
            }
            .note-date { font-size: 11.5px !important; }
            .note-card-actions { gap: 6px !important; }
            .note-card-actions button { width: 30px !important; height: 30px !important; border-radius: 9px !important; }
            .note-card-actions svg { width: 14px !important; height: 14px !important; }
        }

        /* Search & Filter Toolbar */
        .notes-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .search-box-wrap {
            position: relative;
            flex: 1;
            max-width: 380px;
            min-width: 240px;
        }

        .search-box-wrap svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #64748b;
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            background: #101b30;
            border: 1px solid rgba(255, 255, 255, 0.09);
            color: #f1f5f9;
            border-radius: 999px;
            padding: 10px 18px 10px 40px;
            font-size: 13.5px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .search-input:focus {
            border-color: #14b8a6;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.18);
        }

        .filter-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: #101b30;
            color: #94a3b8;
            transition: all 0.2s;
            user-select: none;
        }

        .filter-pill:hover, .filter-pill.active {
            background: #14233e;
            color: #f1f5f9;
            border-color: rgba(20, 184, 166, 0.4);
        }

        .filter-pill.active {
            background: rgba(20, 184, 166, 0.15);
            color: #2dd4bf;
            border-color: #14b8a6;
        }

        .btn-add-note {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 0;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
            font-size: 13.5px;
            border-radius: 999px;
            padding: 10px 22px;
            background: #14b8a6;
            color: #04211e;
            transition: all 0.25s;
            box-shadow: 0 4px 14px rgba(20, 184, 166, 0.25);
        }

        .btn-add-note:hover {
            filter: brightness(1.15);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(20, 184, 166, 0.35);
        }

        .btn-quick-note {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            cursor: pointer;
            font-family: inherit;
            font-weight: 500;
            font-size: 13px;
            border-radius: 999px;
            padding: 9px 18px;
            background: #101b30;
            color: #cbd5e1;
            transition: all 0.2s;
        }

        .btn-quick-note:hover {
            background: #152238;
            color: #ffffff;
            border-color: rgba(20, 184, 166, 0.4);
        }

        /* Note Cards Grid */
        .notes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .note-card {
            position: relative;
            min-height: 220px;
            border-radius: 64px 14px 64px 14px;
            padding: 24px 24px 20px;
            color: var(--note-ink);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            cursor: pointer;
            transition: transform 0.2s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.2s;
            user-select: none;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
            border: 2px solid rgba(255, 255, 255, 0.18);
        }

        .note-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
        }

        .note-card.amber { background: var(--note-amber); }
        .note-card.coral { background: var(--note-coral); }
        .note-card.lime { background: var(--note-lime); }
        .note-card.violet { background: var(--note-violet); }
        .note-card.cyan { background: var(--note-cyan); }

        /* Card Top / Badge */
        .card-header-line {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }

        .note-type-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            background: rgba(27, 27, 31, 0.12);
            color: rgba(27, 27, 31, 0.85);
            border-radius: 999px;
            padding: 3px 10px;
        }

        .pin-toggle-btn {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            border: 0;
            background: rgba(27, 27, 31, 0.14);
            color: rgba(27, 27, 31, 0.65);
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: transform 0.2s, background 0.2s;
            flex-shrink: 0;
        }

        .pin-toggle-btn:hover {
            background: rgba(27, 27, 31, 0.25);
            transform: scale(1.08);
        }

        .pin-toggle-btn.pinned {
            background: #1b1b1f;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        /* Title & Content */
        .note-title {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            line-height: 1.35;
            color: var(--note-ink);
        }

        .note-card.t-typo .note-title {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.25;
        }

        .note-body {
            margin: 10px 0 0;
            font-size: 13.5px;
            line-height: 1.5;
            color: rgba(27, 27, 31, 0.85);
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .note-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 12px;
            border-top: 1px solid rgba(27, 27, 31, 0.1);
            font-size: 12px;
            color: rgba(27, 27, 31, 0.7);
            font-weight: 500;
        }

        .note-card-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .card-action-btn {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            border: 0;
            background: rgba(27, 27, 31, 0.1);
            color: var(--note-ink);
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: background 0.15s, transform 0.15s;
        }

        .card-action-btn:hover {
            background: rgba(27, 27, 31, 0.25);
            transform: scale(1.08);
        }

        .card-action-btn.del-btn:hover {
            background: #ef4444;
            color: #ffffff;
        }

        /* Empty State */
        .notes-empty {
            text-align: center;
            padding: 80px 20px;
            background: #101b30;
            border: 1px dashed rgba(255, 255, 255, 0.12);
            border-radius: 24px;
            color: #94a3b8;
        }

        /* ============================================================
           CHOOSE NOTE TYPE PICKER DIALOG (Full-Screen 3D Carousel)
           ============================================================ */
        dialog#picker {
            width: 100vw;
            max-width: 100vw;
            height: 100dvh;
            max-height: 100dvh;
            margin: 0;
            border: 0;
            border-radius: 0;
            background: #0b1220;
            color: #e2e8f0;
            padding: 0;
            overflow: hidden;
            z-index: 9999;
        }

        dialog#picker[open] {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        dialog#picker h2 {
            margin: 0 0 4px;
            color: #f1f5f9;
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .pk-sub {
            margin: 0;
            font-size: 13.5px;
            color: #94a3b8;
            text-align: center;
        }

        .pk-close {
            position: absolute;
            top: 20px;
            right: 24px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: #141f33;
            color: #e2e8f0;
            font-size: 18px;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: all 0.2s;
            z-index: 10;
        }

        .pk-close:hover {
            background: #1e2d48;
            color: #ffffff;
            transform: scale(1.08);
        }

        .pk-view {
            width: 100%;
            overflow: hidden;
            padding: 40px 0 32px;
            touch-action: pan-y;
            cursor: grab;
        }

        .pk-track {
            display: flex;
            gap: 28px;
            transition: transform .45s cubic-bezier(.2,.8,.2,1);
            will-change: transform;
        }

        .pk-track.drag {
            transition: none;
        }

        .pk-card {
            flex: 0 0 min(310px, 75vw);
            height: min(470px, 66dvh);
            border: 4px solid #e6dcc3;
            border-radius: 84px 10px 84px 10px;
            padding: 0;
            display: block;
            position: relative;
            overflow: hidden;
            text-align: left;
            font-family: inherit;
            color: inherit;
            cursor: pointer;
            user-select: none;
            filter: grayscale(1);
            opacity: .6;
            transform: scale(.88);
            transition: transform .45s, filter .45s, opacity .45s, box-shadow .45s;
            box-shadow: 0 12px 30px rgba(0,0,0,0.4);
        }

        .pk-card.active {
            filter: none;
            opacity: 1;
            transform: scale(1.06);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6), 0 0 0 3px rgba(20, 184, 166, 0.5);
        }

        /* Specific PK Card Styles from notes-php artwork */
        .pk-card.pk-bulb {
            background: #000 var(--card-bulb) center top / cover no-repeat !important;
            border-color: #f59e0b;
        }

        .pk-card.pk-bulb .pk-glass {
            background: #130d04 !important;
            box-shadow: 0 -10px 30px rgba(255, 190, 70, 0.22);
        }

        .pk-card.pk-bulb .pk-name {
            color: #ffdc8a !important;
        }

        .pk-card.pk-bulb .pk-name span {
            color: #ff9d3a !important;
        }

        .pk-card.pk-bulb .pk-meta {
            color: #c9a15a !important;
        }

        .pk-card.pk-typo {
            background: #fbf8ef var(--card-typo) center top / cover no-repeat !important;
            border-color: #d4af37;
        }

        .pk-card.pk-typo .pk-glass {
            background: #ffffff !important;
            box-shadow: 0 -10px 30px rgba(40, 70, 60, 0.15);
        }

        .pk-card.pk-typo .pk-name {
            color: #1f1d18 !important;
        }

        .pk-card.pk-typo .pk-name span {
            color: #c9a63a !important;
        }

        .pk-card.pk-typo .pk-meta {
            color: #5a5445 !important;
        }

        .pk-card.pk-modern {
            background: #fbf8ef var(--card-modern) center top / cover no-repeat !important;
            border-color: #14b8a6;
        }

        .pk-card.pk-modern .pk-glass {
            background: #fbf8ef !important;
            box-shadow: 0 -10px 30px rgba(40, 70, 60, 0.15);
        }

        .pk-card.pk-modern .pk-name {
            color: #1d4a38 !important;
        }

        .pk-card.pk-modern .pk-name span {
            color: #c8452f !important;
        }

        .pk-card.pk-modern .pk-meta {
            color: #4f6b5c !important;
        }

        .pk-glass {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 30px 26px 40px;
            border-radius: 64px 0 0 0;
            border: 0;
            box-shadow: 0 -8px 24px rgba(0, 0, 0, 0.25);
        }

        .pk-glass .pk-name {
            margin: 0 0 10px;
            line-height: 1;
            font-size: 26px;
            font-weight: 700;
        }

        .pk-glass .pk-name b {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .pk-glass .pk-name span {
            margin-left: 6px;
            font-size: 26px;
            font-weight: 400;
        }

        .pk-glass .pk-meta {
            font-size: 11px;
            line-height: 1.6;
            opacity: 0.95;
        }

        .pk-dots {
            display: flex;
            gap: 10px;
            margin: 0 0 24px;
        }

        .pk-dots span {
            width: 9px;
            height: 9px;
            border-radius: 9px;
            background: #334155;
            transition: width .3s, background .3s;
            cursor: pointer;
        }

        .pk-dots span.on {
            width: 26px;
            background: #14b8a6;
        }

        .btn-pk-start {
            border: 0;
            border-radius: 999px;
            padding: 13px 34px;
            font-family: inherit;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            background: #14b8a6;
            color: #04211e;
            transition: all 0.25s;
            box-shadow: 0 6px 20px rgba(20, 184, 166, 0.35);
        }

        .btn-pk-start:hover {
            filter: brightness(1.15);
            transform: scale(1.03);
        }

        /* ============================================================
           FULL SCREEN IMMERSIVE WRITING PAGE DIALOG (IFRAME)
           ============================================================ */
        dialog#bulbPage {
            width: 100vw;
            max-width: 100vw;
            height: 100dvh;
            max-height: 100dvh;
            margin: 0;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: #000;
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px) scale(.98);
            transition: opacity .25s ease-out, transform .3s cubic-bezier(.2,.8,.2,1);
            z-index: 10000;
        }

        dialog#bulbPage.on {
            opacity: 1;
            transform: none;
        }

        dialog#bulbPage::backdrop {
            background: transparent;
        }

        #bulbFrame {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
            background: #000;
            opacity: 0;
            transition: opacity .2s .05s;
        }

        dialog#bulbPage.on #bulbFrame {
            opacity: 1;
        }

        #bulbBack {
            position: absolute;
            z-index: 10001;
            top: 14px;
            left: 14px;
            border: 1px solid rgba(255, 200, 87, .4);
            background: rgba(0, 0, 0, .75);
            color: #ffd98a;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            padding: 0;
            font-family: inherit;
            font-weight: 600;
            font-size: 13.5px;
            cursor: pointer;
            opacity: 0;
            transition: opacity .2s .3s, transform 0.2s, background 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0;
        }

        dialog#bulbPage.on #bulbBack {
            opacity: 1;
        }

        #bulbBack:hover {
            background: rgba(0, 0, 0, 0.95);
            transform: scale(1.05);
            border-color: #ffd98a;
        }

        /* ============================================================
           QUICK CREATE & EDIT MODAL (Color Swatches, Title, Body)
           ============================================================ */
        dialog#noteModal {
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 24px;
            background: #101b30;
            color: #f1f5f9;
            width: min(520px, 94vw);
            padding: 28px;
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.6);
            margin: auto;
            z-index: 9998;
        }

        dialog#noteModal::backdrop {
            background: rgba(5, 10, 20, 0.75);
            backdrop-filter: blur(6px);
        }

        .modal-title {
            font-size: 19px;
            font-weight: 700;
            margin: 0 0 18px;
            color: #ffffff;
        }

        .modal-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin: 16px 0 6px;
        }

        .modal-field {
            width: 100%;
            background: #0a1220;
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #f1f5f9;
            border-radius: 14px;
            padding: 12px 14px;
            font-family: inherit;
            font-size: 14px;
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .modal-field:focus {
            border-color: #14b8a6;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.2);
        }

        .swatch-group {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-top: 6px;
        }

        .swatch-btn {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 3px solid transparent;
            cursor: pointer;
            padding: 0;
            transition: transform 0.15s, border-color 0.2s;
        }

        .swatch-btn:hover {
            transform: scale(1.15);
        }

        .swatch-btn.active {
            border-color: #ffffff;
            box-shadow: 0 0 0 2px #101b30 inset, 0 0 10px rgba(255, 255, 255, 0.4);
            transform: scale(1.1);
        }

        .modal-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 26px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .btn-cancel {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #94a3b8;
            padding: 10px 18px;
            border-radius: 999px;
            font-weight: 500;
            font-size: 13.5px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-cancel:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }

        .btn-delete-note {
            background: rgba(248, 113, 113, 0.12);
            border: 1px solid rgba(248, 113, 113, 0.3);
            color: #f87171;
            padding: 10px 18px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 13.5px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-delete-note:hover {
            background: #ef4444;
            color: #ffffff;
            border-color: #ef4444;
        }

        .btn-save-note {
            background: #14b8a6;
            border: 0;
            color: #04211e;
            padding: 10px 24px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 13.5px;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(20, 184, 166, 0.25);
        }

        .btn-save-note:hover {
            filter: brightness(1.15);
            transform: translateY(-1px);
        }
    </style>
    @endpush

    <div class="notes-page">

        <!-- Flash Message -->
        @if(session('success'))
        <div class="mb-5 px-4 py-3 rounded-2xl bg-teal-500/10 border border-teal-500/30 text-teal-300 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4 text-teal-400"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-teal-400 hover:text-teal-200">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        @endif

        <!-- Page Heading + Top Utility Bar -->
        <div class="notes-desk-head mb-7 flex items-center justify-between gap-4 flex-wrap relative">
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight font-['Plus_Jakarta_Sans']">Notes</h1>
            <div class="flex items-center gap-3">
                <label class="wf-tsearch">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input type="text" id="searchInput" placeholder="Search..." autocomplete="off">
                    <kbd>/</kbd>
                </label>
                <button type="button" class="wf-ticon" title="Language" aria-label="Language"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/></svg></button>
                <button type="button" class="wf-ticon" id="wfTopTheme" title="Toggle theme" aria-label="Toggle theme"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg></button>
                <button type="button" class="wf-ticon" id="wfBellBtn" title="Notifications" aria-label="Notifications"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg><span class="wf-bell-dot" id="wfBellDot"></span></button>
                <div class="wf-notif-pop" id="wfNotifPop" style="right:0">
                    <div class="wf-notif-hd"><b>Notifications</b><button type="button" id="wfNotifClear">Clear all</button></div>
                    <div id="wfNotifList"></div>
                </div>
            </div>
        </div>

        <!-- Toolbar Section -->
        <div class="notes-toolbar" style="margin-top: 28px; margin-bottom: 28px;">
            <div class="flex items-center gap-3 flex-wrap">
                <!-- Filter Chips -->
                <div class="flex items-center gap-2">
                    <button type="button" class="filter-pill active" data-filter="all" id="filterAll">
                        <span>All</span>
                        <span class="text-xs opacity-75 font-mono">({{ $notes->count() }})</span>
                    </button>
                    <button type="button" class="filter-pill" data-filter="pinned" id="filterPinned">
                        <i data-lucide="pin" class="w-3.5 h-3.5 text-white"></i>
                        <span>Pinned</span>
                        <span class="text-xs opacity-75 font-mono">({{ $notes->where('is_pinned', true)->count() }})</span>
                    </button>
                </div>
            </div>

            <!-- Action Button -->
            <div class="flex items-center gap-2">
                <button type="button" class="notes-mob-lang" title="Language" aria-label="Language">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/></svg>
                </button>
                <button type="button" id="openPickerBtn" onclick="openPicker()" title="Add Note" aria-label="Add Note" style="width:40px;height:40px;border-radius:50%;border:1px solid rgba(255,255,255,.22);background:transparent;color:#ffffff;display:grid;place-items:center;cursor:pointer;transition:background-color .15s ease,color .15s ease,transform .12s ease" onmouseover="this.style.background='#ffffff';this.style.color='#0b0f19'" onmouseout="this.style.background='transparent';this.style.color='#ffffff'">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>
            </div>
        </div>

        <!-- Notes Grid -->
        <div class="notes-grid" id="notesGrid" style="gap: 24px; margin-top: 28px; padding-bottom: 36px;">
            @forelse($notes as $note)
                @php
                    $color = $note->color ?: 'amber';
                    $type = $note->type ?: 'modern';
                    $typeLabels = ['modern' => 'Modern Note', 'typo' => 'Bold Typography', 'bulb' => 'Bulb Idea'];
                @endphp
                <article class="note-card {{ $color }} {{ $type === 'typo' ? 't-typo' : '' }}"
                         id="note-card-{{ $note->id }}"
                         data-id="{{ $note->id }}"
                         data-title="{{ $note->title }}"
                         data-body="{{ $note->body }}"
                         data-color="{{ $color }}"
                         data-type="{{ $type }}"
                         data-pinned="{{ $note->is_pinned ? 'true' : 'false' }}"
                         data-search="{{ strtolower($note->title . ' ' . $note->body . ' ' . $color . ' ' . $type) }}">

                    <!-- Card Header -->
                    <div class="card-header-line">
                        <span class="note-type-chip">
                            @if($type === 'bulb')
                                <i data-lucide="lightbulb" class="w-3 h-3 text-amber-800"></i>
                            @elseif($type === 'typo')
                                <i data-lucide="type" class="w-3 h-3 text-slate-800"></i>
                            @else
                                <i data-lucide="file-text" class="w-3 h-3 text-slate-800"></i>
                            @endif
                            <span>{{ $typeLabels[$type] ?? 'Note' }}</span>
                        </span>

                        <!-- Pin Button -->
                        <button type="button"
                                class="pin-toggle-btn {{ $note->is_pinned ? 'pinned' : '' }}"
                                title="{{ $note->is_pinned ? 'Unpin note' : 'Pin note' }}"
                                onclick="event.stopPropagation(); togglePin({{ $note->id }});">
                            <i data-lucide="pin" class="w-3 h-3 {{ $note->is_pinned ? 'fill-white text-white' : '' }}"></i>
                        </button>
                    </div>

                    <!-- Note Title & Body -->
                    <div onclick="editNote({{ $note->id }})" class="flex-1 cursor-pointer">
                        <h3 class="note-title">{{ $note->title }}</h3>
                        @if($type !== 'typo' && !empty($note->body))
                            <p class="note-body">{{ $note->body }}</p>
                        @endif
                    </div>

                    <!-- Card Footer -->
                    <footer class="note-footer">
                        <span>{{ $note->created_at ? $note->created_at->format('M j, Y') : date('M j, Y') }}</span>
                        <div class="note-card-actions">
                            <button type="button"
                                    class="card-action-btn"
                                    title="Edit Note"
                                    onclick="event.stopPropagation(); editNote({{ $note->id }});">
                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                            </button>
                            <button type="button"
                                    class="card-action-btn del-btn"
                                    title="Delete Note"
                                    onclick="event.stopPropagation(); deleteNote({{ $note->id }});">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </footer>
                </article>
            @empty
                <div class="notes-empty col-span-full">
                    <i data-lucide="sticky-note" class="w-12 h-12 mx-auto text-slate-600 mb-3"></i>
                    <h3 class="text-base font-semibold text-slate-300">No notes yet</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Click "+ Add Note" to choose your note style (Underwood Typewriter, Bulb Notepad, or Harbor Notepad).</p>
                    <button type="button" onclick="openPicker()" class="btn-add-note mt-4">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Create First Note</span>
                    </button>
                </div>
            @endforelse
        </div>

        <!-- Hidden Fallback Empty Search Result -->
        <div id="noSearchResults" class="notes-empty hidden mt-4">
            <i data-lucide="search-x" class="w-10 h-10 mx-auto text-slate-600 mb-2"></i>
            <h3 class="text-sm font-medium text-slate-300">No matching notes found</h3>
            <p class="text-xs text-slate-500 mt-1">Try searching with a different keyword</p>
        </div>

    </div>

    <!-- ============================================================
         3D CAROUSEL TYPE PICKER DIALOG
         ============================================================ -->
    <dialog id="picker" aria-label="Choose note type">
        <button class="pk-close" id="pkClose" aria-label="Close" type="button">&#10005;</button>
        <h2>Choose a note type</h2>
        <p class="pk-sub">Swipe or tap to pick one</p>

        <div class="pk-view" id="pkView">
            <div class="pk-track" id="pkTrack"></div>
        </div>

        <div class="pk-dots" id="pkDots"></div>

        <button class="btn-pk-start" id="pkGo" type="button">Start writing</button>
    </dialog>

    <!-- ============================================================
         FULL-SCREEN IMMERSIVE NOTE PAGE DIALOG (IFRAME)
         ============================================================ -->
    <dialog id="bulbPage" aria-label="Note page">
        <iframe id="bulbFrame" title="Note page" src="about:blank"></iframe>
        <button id="bulbBack" type="button" aria-label="Back to Notes" title="Back" style="width:40px;height:40px;padding:0;display:grid;place-items:center;border-radius:50%;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg></button>
    </dialog>

    <!-- ============================================================
         QUICK CREATE & EDIT MODAL
         ============================================================ -->
    <dialog id="noteModal" aria-label="Note Dialog">
        <form method="POST" id="noteForm">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="color" id="noteColorInput" value="amber">
            <input type="hidden" name="type" id="noteTypeInput" value="modern">

            <div class="flex items-center justify-between mb-4">
                <h2 class="modal-title" id="modalTitle">Edit Note</h2>
                <button type="button" onclick="closeNoteModal()" class="text-slate-400 hover:text-white p-1 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Title -->
            <label class="modal-label" for="noteTitleInput">Title *</label>
            <input type="text"
                   name="title"
                   id="noteTitleInput"
                   class="modal-field"
                   placeholder="e.g. Discuss shifts with supervisor"
                   required
                   maxlength="255">

            <!-- Body -->
            <div id="bodyFieldWrap">
                <label class="modal-label" for="noteBodyInput" id="bodyLabel">Note Content</label>
                <textarea name="body"
                          id="noteBodyInput"
                          class="modal-field"
                          rows="4"
                          placeholder="Write your note details here..."
                          maxlength="5000"></textarea>
            </div>

            <!-- Color Swatches -->
            <label class="modal-label">Color Theme</label>
            <div class="swatch-group" id="swatchGroup">
                <button type="button" class="swatch-btn active" data-color="amber" style="background: var(--note-amber);" onclick="selectColor('amber')" title="Amber"></button>
                <button type="button" class="swatch-btn" data-color="coral" style="background: var(--note-coral);" onclick="selectColor('coral')" title="Coral"></button>
                <button type="button" class="swatch-btn" data-color="lime" style="background: var(--note-lime);" onclick="selectColor('lime')" title="Lime"></button>
                <button type="button" class="swatch-btn" data-color="violet" style="background: var(--note-violet);" onclick="selectColor('violet')" title="Violet"></button>
                <button type="button" class="swatch-btn" data-color="cyan" style="background: var(--note-cyan);" onclick="selectColor('cyan')" title="Cyan"></button>
            </div>

            <!-- Modal Actions -->
            <div class="modal-actions">
                <button type="button" class="btn-delete-note hidden" id="modalDeleteBtn" onclick="deleteCurrentNote()">
                    Delete
                </button>
                <div class="flex items-center gap-3 ml-auto">
                    <button type="button" class="btn-cancel" onclick="closeNoteModal()">
                        Cancel
                    </button>
                    <button type="submit" class="btn-save-note" id="modalSaveBtn">
                        Save Note
                    </button>
                </div>
            </div>
        </form>
    </dialog>

    <!-- Hidden form for Deletion and Pinning -->
    <form id="actionForm" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="_method" id="actionFormMethod" value="DELETE">
    </form>

    @push('scripts')
    <script>
        // Direct static page endpoints mapping for seamless iframe rendering without auth redirects
        const PAGES = {
            typo: "{{ asset('notes-pages/typo.html') }}",
            bulb: "{{ asset('notes-pages/bulb.html') }}",
            modern: "{{ asset('notes-pages/harbor.html') }}",
            harbor: "{{ asset('notes-pages/harbor.html') }}"
        };

        const picker = document.getElementById('picker');
        const pkTrack = document.getElementById('pkTrack');
        const pkDots = document.getElementById('pkDots');
        const pkClose = document.getElementById('pkClose');
        const pkGo = document.getElementById('pkGo');
        const bulbPage = document.getElementById('bulbPage');
        const bulbFrame = document.getElementById('bulbFrame');
        const bulbBack = document.getElementById('bulbBack');

        const noteModal = document.getElementById('noteModal');
        const noteForm = document.getElementById('noteForm');
        const modalTitle = document.getElementById('modalTitle');
        const noteTitleInput = document.getElementById('noteTitleInput');
        const noteBodyInput = document.getElementById('noteBodyInput');
        const noteColorInput = document.getElementById('noteColorInput');
        const noteTypeInput = document.getElementById('noteTypeInput');
        const formMethod = document.getElementById('formMethod');
        const modalDeleteBtn = document.getElementById('modalDeleteBtn');
        const searchInput = document.getElementById('searchInput');

        let currentEditingId = null;
        let activeFilter = 'all';

        // 3D Carousel Note Types definition
        const ART = {
            typo: `<svg class="card-illustration" viewBox="0 0 180 130"><polygon points="20,110 90,10 165,105" fill="#3a2b1d"/><rect x="38" y="94" width="104" height="8" fill="#d4af37"/><text x="90" y="86" text-anchor="middle" font-family="'Courier New', monospace" font-weight="700" font-size="56" fill="#e5c158">Aa</text><rect x="52" y="112" width="76" height="5" fill="#9f751d"/></svg>`,
            bulb: `<svg class="card-illustration" viewBox="0 0 180 130"><circle cx="90" cy="58" r="44" fill="#ffd35c" opacity="0.3"/><circle cx="90" cy="58" r="32" fill="#ffd35c" opacity="0.6"/><ellipse cx="90" cy="58" rx="22" ry="26" fill="#fffcee"/><rect x="82" y="24" width="16" height="12" fill="#7a6a3e" rx="2"/><line x1="90" y1="0" x2="90" y2="24" stroke="#6b6040" stroke-width="3"/></svg>`,
            modern: `<svg class="card-illustration" viewBox="0 0 180 130"><linearGradient id="gsky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2dd4bf"/><stop offset="1" stop-color="#0f766e"/></linearGradient><rect x="15" y="15" width="150" height="95" rx="14" fill="url(#gsky)"/><polygon points="30,85 70,35 110,85" fill="#fef08a"/><circle cx="120" cy="42" r="14" fill="#fde047"/><path d="M20,95 Q90,75 160,95" stroke="#ffffff" stroke-width="3" fill="none"/></svg>`
        };

        const TYPES = [
            { key: 'typo', name: 'TYPO NOTE', meta: ['Every key strikes with a steady click.', 'Old paper, vintage ribbon, no rush,', 'just words that stay on the page.'], foot: 'Underwood Typewriter' },
            { key: 'bulb', name: 'BULB NOTE', meta: ['A good idea arrives like a sudden light.', 'The glowing pendant follows your caret,', 'and lights up what you write.'], foot: 'Bulb Light Notepad' },
            { key: 'modern', name: 'MODERN NOTE', meta: ['Clean lines, a calm harbor sunset view.', 'Gentle waves, sailboat, and gulls,', 'room for your mind to reflect.'], foot: 'Harbor Notepad' }
        ];

        let pk = 1;
        let pkMoved = false;
        let sx = null;

        // Render picker cards with authentic background artwork & glass cards
        pkTrack.innerHTML = TYPES.map((t, i) => `
            <button class="pk-card pk-${t.key}" data-i="${i}" aria-label="${t.name}">
                <div class="pk-glass">
                    <div class="pk-name"><b>${t.name.split(' ')[0]}</b> <span>${t.name.split(' ').slice(1).join(' ')}</span></div>
                    <div class="pk-meta">${t.meta.join('<br>')}</div>
                </div>
            </button>
        `).join('');

        pkDots.innerHTML = TYPES.map((_, i) => `<span data-i="${i}"></span>`).join('');

        function pkLayout(dx = 0) {
            const firstCard = pkTrack.firstElementChild;
            if (!firstCard) return;
            const W = firstCard.offsetWidth, G = 28;
            const viewW = document.getElementById('pkView').clientWidth;
            pkTrack.style.transform = `translateX(${viewW / 2 - (pk * (W + G) + W / 2) + dx}px)`;

            pkTrack.querySelectorAll('.pk-card').forEach((c, i) => c.classList.toggle('active', i === pk));
            pkDots.querySelectorAll('span').forEach((d, i) => d.classList.toggle('on', i === pk));
        }

        function openPicker() {
            picker.showModal();
            pkTrack.classList.add('drag');
            pkLayout();
            requestAnimationFrame(() => pkTrack.classList.remove('drag'));
        }

        document.getElementById('openPickerBtn').addEventListener('click', openPicker);

        // Swipe & drag handlers for 3D picker
        const pkView = document.getElementById('pkView');
        pkView.addEventListener('pointerdown', e => {
            sx = e.clientX;
            pkMoved = false;
            pkTrack.classList.add('drag');
        });

        window.addEventListener('pointermove', e => {
            if (sx === null) return;
            const dx = e.clientX - sx;
            if (Math.abs(dx) > 6) pkMoved = true;
            pkLayout(dx);
        });

        const pkEnd = e => {
            if (sx === null) return;
            const dx = e.clientX - sx;
            pkTrack.classList.remove('drag');
            if (dx < -45 && pk < TYPES.length - 1) pk++;
            else if (dx > 45 && pk > 0) pk--;
            sx = null;
            pkLayout();
        };

        window.addEventListener('pointerup', pkEnd);
        window.addEventListener('pointercancel', pkEnd);

        pkTrack.addEventListener('click', e => {
            if (pkMoved) return;
            const card = e.target.closest('.pk-card');
            if (card) {
                const i = +card.dataset.i;
                if (i === pk) {
                    return pkGo.click();
                }
                pk = i;
                pkLayout();
            }
        });

        pkDots.addEventListener('click', e => {
            const dot = e.target.closest('span');
            if (dot) {
                pk = +dot.dataset.i;
                pkLayout();
            }
        });

        picker.addEventListener('keydown', e => {
            if (e.key === 'ArrowRight' && pk < TYPES.length - 1) { pk++; pkLayout(); }
            if (e.key === 'ArrowLeft' && pk > 0) { pk--; pkLayout(); }
        });

        window.addEventListener('resize', () => picker.open && pkLayout());
        pkClose.onclick = () => picker.close();

        let activePageNote = { id: null, type: 'bulb', color: 'amber', title: '', body: '' };

        async function saveActivePageNote(triggerBtn) {
            const { title, body } = readNoteFromFrame(activePageNote.type);
            if (!title) return;
            const prevTxt = triggerBtn ? triggerBtn.textContent : '';
            if (triggerBtn) { triggerBtn.disabled = true; triggerBtn.textContent = 'Saving...'; }
            try {
                const isEdit = !!activePageNote.id;
                const url = isEdit ? `/notes/${activePageNote.id}` : "{{ route('notes.store') }}";
                const res = await fetch(url, {
                    method: isEdit ? 'PATCH' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        title,
                        body,
                        type: activePageNote.type === 'harbor' ? 'modern' : activePageNote.type,
                        color: activePageNote.color || 'amber'
                    })
                });
                if (res.ok) {
                    closeBulbPage();
                    window.location.reload();
                } else {
                    alert('Could not save note.');
                }
            } catch (e) {
                alert('Network error while saving note.');
            } finally {
                if (triggerBtn) { triggerBtn.disabled = false; triggerBtn.textContent = prevTxt; }
            }
        }

        function hookInnerSaveButtons() {
            try {
                const doc = bulbFrame.contentDocument || bulbFrame.contentWindow.document;
                if (!doc) return;
                doc.querySelectorAll('button').forEach(btn => {
                    if (/save/i.test(btn.textContent || '') || /save/i.test(btn.id || '')) {
                        btn.addEventListener('click', (e) => {
                            e.preventDefault();
                            e.stopImmediatePropagation();
                            saveActivePageNote(btn);
                        }, true);
                    }
                });
            } catch (e) {}
        }

        function fillFrameWithNote(key, note) {
            try {
                const doc = bulbFrame.contentDocument || bulbFrame.contentWindow.document;
                if (!doc) return;
                if (key === 'bulb') {
                    const t = doc.getElementById('title'), p = doc.getElementById('pad');
                    if (t) { t.value = note.title || ''; t.dispatchEvent(new Event('input', { bubbles: true })); }
                    if (p) { p.value = note.body || ''; p.dispatchEvent(new Event('input', { bubbles: true })); }
                } else if (key === 'modern' || key === 'harbor') {
                    const t = doc.getElementById('noteTitle'), s = doc.getElementById('noteSub'), n = doc.getElementById('note');
                    if (t) t.value = note.title || '';
                    if (s) s.value = '';
                    if (n) {
                        n.value = note.body || '';
                        n.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                } else if (key === 'typo') {
                    const h = doc.getElementById('typoHeading'), s = doc.getElementById('typoSub');
                    if (h) h.value = note.title || '';
                    if (s) s.value = note.body || '';
                }
            } catch (e) {}
        }

        function readNoteFromFrame(key) {
            let title = '', body = '';
            try {
                const doc = bulbFrame.contentDocument || bulbFrame.contentWindow.document;
                if (key === 'bulb') {
                    title = (doc.getElementById('title')?.value || '').trim();
                    body = (doc.getElementById('pad')?.value || '').trim();
                } else if (key === 'modern' || key === 'harbor') {
                    const t = (doc.getElementById('noteTitle')?.value || '').trim();
                    const s = (doc.getElementById('noteSub')?.value || '').trim();
                    const raw = (doc.getElementById('note')?.value || '').trim();
                    if (t) {
                        title = t;
                        body = s ? (s + (raw ? '\n' + raw : '')) : raw;
                    } else {
                        const lines = raw.split('\n');
                        title = (lines[0] || '').trim();
                        body = lines.slice(1).join('\n').trim();
                    }
                } else if (key === 'typo') {
                    const h = (doc.getElementById('typoHeading')?.value || '').trim();
                    const s = (doc.getElementById('typoSub')?.value || '').trim();
                    const typed = (doc.getElementById('paperLines')?.innerText || '').trim();
                    title = h || typed.split('\n')[0] || activePageNote.title || '';
                    body = [s, typed].filter(Boolean).join('\n').trim();
                }
            } catch (e) {}
            if (!title && body) { title = body.slice(0, 60); }
            if (!title) { title = prompt('Enter note title:') || ''; }
            return { title: title.trim(), body };
        }

        // Open Full Screen Interactive Page (Bulb, Typo, Harbor/Modern)
        function openBulbPage(key, existingNote) {
            key = key || 'bulb';
            const defaultColor = key === 'bulb' ? 'violet' : key === 'typo' ? 'coral' : 'amber';
            activePageNote = existingNote ? { ...existingNote, type: key } : { id: null, type: key, color: defaultColor, title: '', body: '' };
            const pageUrl = PAGES[key] || PAGES.bulb;
            bulbFrame.onload = () => {
                setTimeout(() => {
                    if (existingNote) fillFrameWithNote(key, existingNote);
                    hookInnerSaveButtons();
                }, 80);
            };
            bulbFrame.src = pageUrl + '?t=' + Date.now();
            bulbPage.dataset.k = key;
            bulbBack.hidden = (key === 'typo');
            bulbBack.style.display = (key === 'typo') ? 'none' : '';
            bulbPage.showModal();
            requestAnimationFrame(() => requestAnimationFrame(() => bulbPage.classList.add('on')));
            setTimeout(() => picker.close(), 300);
            setTimeout(() => {
                try { bulbFrame.contentWindow.focus(); } catch (e) {}
            }, 400);
        }

        function closeBulbPage() {
            bulbPage.classList.remove('on');
            setTimeout(() => {
                if (bulbPage.open) bulbPage.close();
                bulbFrame.src = 'about:blank';
            }, 300);
        }

        let openedFromPicker = false;
        pkGo.onclick = () => { openedFromPicker = true; openBulbPage(TYPES[pk].key); };
        bulbBack.onclick = () => {
            const backToPicker = openedFromPicker;
            openedFromPicker = false;
            closeBulbPage();
            if (backToPicker) setTimeout(() => { if (typeof openPicker === 'function') openPicker(); }, 220);
        };
        window.addEventListener('message', async e => {
            if (e.data === 'notes-back') {
                const backToPicker = openedFromPicker;
                openedFromPicker = false;
                closeBulbPage();
                if (backToPicker) setTimeout(() => { if (typeof openPicker === 'function') openPicker(); }, 220);
                return;
            }
            if (e.data && e.data.type === 'wf-save-note') {
                try {
                    const res = await fetch('{{ route('notes.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            title: e.data.title || 'Untitled Note',
                            content: e.data.content || '',
                            color: 'amber',
                            type: e.data.noteType || 'bulb'
                        })
                    });
                    if (res.ok) {
                        closeBulbPage();
                        setTimeout(() => window.location.reload(), 320);
                    }
                } catch (err) {
                    console.error('Save note failed', err);
                }
            }
        });
        bulbPage.addEventListener('close', () => bulbPage.classList.remove('on'));

        // ============================================================
        // QUICK NOTE MODAL (Create & Edit)
        // ============================================================
        function openQuickNoteModal() {
            currentEditingId = null;
            noteForm.action = "{{ route('notes.store') }}";
            formMethod.value = "POST";
            modalTitle.textContent = "New Note";
            noteTitleInput.value = "";
            noteBodyInput.value = "";
            selectColor("amber");
            noteTypeInput.value = "modern";
            modalDeleteBtn.classList.add("hidden");
            noteModal.showModal();
            setTimeout(() => noteTitleInput.focus(), 50);
            if (window.lucide) window.lucide.createIcons();
        }

        function editNote(id) {
            const card = document.getElementById(`note-card-${id}`);
            if (!card) return;
            const noteType = card.dataset.type || "modern";
            openBulbPage(noteType, {
                id: id,
                title: card.dataset.title || "",
                body: card.dataset.body || "",
                color: card.dataset.color || "amber",
                type: noteType
            });
        }

        function closeNoteModal() {
            noteModal.close();
        }

        noteModal.addEventListener('click', (e) => {
            const rect = noteModal.getBoundingClientRect();
            if (e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom) {
                closeNoteModal();
            }
        });

        function selectColor(color) {
            noteColorInput.value = color;
            document.querySelectorAll('#swatchGroup .swatch-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.color === color);
            });
        }

        // Toggle Pin state with AJAX
        async function togglePin(id) {
            const card = document.getElementById(`note-card-${id}`);
            const pinBtn = card ? card.querySelector('.pin-toggle-btn') : null;

            try {
                const response = await fetch(`/notes/${id}/pin`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    const isPinned = data.is_pinned;
                    if (card) {
                        card.dataset.pinned = isPinned ? 'true' : 'false';
                        if (pinBtn) {
                            pinBtn.classList.toggle('pinned', isPinned);
                            pinBtn.title = isPinned ? 'Unpin note' : 'Pin note';
                            const icon = pinBtn.querySelector('i, svg');
                            if (icon) {
                                if (isPinned) {
                                    icon.classList.add('fill-white', 'text-white');
                                } else {
                                    icon.classList.remove('fill-white', 'text-white');
                                }
                            }
                        }
                    }
                    applyFilters();
                } else {
                    submitActionForm(`/notes/${id}/pin`, 'PATCH');
                }
            } catch (err) {
                submitActionForm(`/notes/${id}/pin`, 'PATCH');
            }
        }

        function deleteNote(id) {
            if (!confirm('Are you sure you want to delete this note?')) return;
            submitActionForm(`/notes/${id}`, 'DELETE');
        }

        function deleteCurrentNote() {
            if (!currentEditingId) return;
            if (!confirm('Are you sure you want to delete this note?')) return;
            submitActionForm(`/notes/${currentEditingId}`, 'DELETE');
        }

        function submitActionForm(action, method) {
            const form = document.getElementById('actionForm');
            form.action = action;
            document.getElementById('actionFormMethod').value = method;
            form.submit();
        }

        // Search & Filtering
        function applyFilters() {
            const query = (searchInput.value || '').trim().toLowerCase();
            const cards = document.querySelectorAll('#notesGrid .note-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const matchesSearch = query === '' || card.dataset.search.includes(query);
                const isPinned = card.dataset.pinned === 'true';
                const matchesFilter = activeFilter === 'all' || (activeFilter === 'pinned' && isPinned);

                if (matchesSearch && matchesFilter) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const noResults = document.getElementById('noSearchResults');
            if (noResults) {
                noResults.classList.toggle('hidden', visibleCount > 0 || cards.length === 0);
            }
        }

        searchInput.addEventListener('input', applyFilters);

        document.getElementById('filterAll').addEventListener('click', () => {
            activeFilter = 'all';
            document.getElementById('filterAll').classList.add('active');
            document.getElementById('filterPinned').classList.remove('active');
            applyFilters();
        });

        document.getElementById('filterPinned').addEventListener('click', () => {
            activeFilter = 'pinned';
            document.getElementById('filterPinned').classList.add('active');
            document.getElementById('filterAll').classList.remove('active');
            applyFilters();
        });

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
    @endpush
</x-layouts.app>
