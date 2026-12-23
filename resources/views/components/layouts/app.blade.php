<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark"
      x-data="{ darkMode: true }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'WorkFlow') }} - {{ $title ?? 'Smart Schedule & Shift Management' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/workflow-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/workflow-logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|plus-jakarta-sans:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.16) transparent; }
        ::selection { background: rgba(20,184,166,.28) !important; color: #ffffff !important; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,.16); border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,.32); }

        /* Top Utility Bar */
        .wf-topbar { display: flex; align-items: center; justify-content: flex-end; gap: 14px; padding: 14px 28px 0; position: relative; z-index: 45; }
        .wf-desk-topbar { z-index: 9000; }
        @media (max-width: 767px), (max-height: 500px) and (pointer: coarse) { .wf-desk-topbar { display: none !important; } }
        .wf-tsearch { position: relative; display: flex; align-items: center; width: 240px; height: 38px; border-radius: 999px; background: rgba(15,23,42,.72); border: 1px solid rgba(255,255,255,.1); padding: 0 10px 0 14px; transition: border-color .2s, width .2s; }
        .wf-tsearch:focus-within { border-color: rgba(255,255,255,.24); width: 270px; }
        .wf-tsearch svg { width: 15px; height: 15px; color: #64748b; flex: none; margin-right: 8px; }
        .wf-tsearch input { flex: 1; min-width: 0; background: transparent; border: 0; outline: 0; color: #f1f5f9; font-size: 13px; }
        .wf-tsearch input::placeholder { color: #64748b; }
        .wf-tsearch kbd { font-size: 11px; color: #64748b; background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1); border-radius: 6px; padding: 2px 7px; font-family: inherit; }
        .wf-ticon { position: relative; width: 34px; height: 34px; border-radius: 50%; border: 0; background: transparent; color: #94a3b8; display: grid; place-items: center; cursor: pointer; transition: background .2s, color .2s, transform .15s; }
        .wf-ticon:hover { background: rgba(255,255,255,.07); color: #f8fafc; }
        .wf-ticon:active { transform: scale(.93); }
        .wf-ticon svg { width: 18px; height: 18px; }
        .wf-bell-dot { position: absolute; top: 6px; right: 6px; width: 8px; height: 8px; border-radius: 50%; background: #ef4444; display: none; }
        .wf-bell-dot.blink { display: block; animation: wfBlink 1.1s ease-in-out infinite; box-shadow: 0 0 8px rgba(239,68,68,.85); }
        @keyframes wfBlink { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: .25; transform: scale(.75); } }
        .wf-notif-pop { display: none; position: absolute; top: calc(100% + 8px); right: 28px; width: min(340px, calc(100vw - 32px)); max-height: 380px; overflow-y: auto; border-radius: 22px; background: rgba(24, 26, 32, 0.36); -webkit-backdrop-filter: blur(24px) saturate(210%); backdrop-filter: blur(24px) saturate(210%); border: 1px solid rgba(255,255,255,.20); box-shadow: 0 16px 38px rgba(0,0,0,.45), inset 0 1px 0 rgba(255,255,255,.16); padding: 16px; color: #f1f5f9; z-index: 9999 !important; }
        .wf-notif-pop.show { display: block; }
        .wf-notif-hd { display: flex; align-items: center; justify-content: space-between; padding-bottom: 10px; border-bottom: 1px solid rgba(255,255,255,.08); margin-bottom: 10px; }
        .wf-notif-hd b { font-size: 14px; font-weight: 600; color: #fff; }
        .wf-notif-hd button { border: 0; background: none; color: #94a3b8; font-size: 12px; cursor: pointer; }
        .wf-notif-hd button:hover { color: #fff; }
        .wf-notif-item { padding: 9px 10px; border-radius: 12px; background: rgba(255,255,255,.04); margin-bottom: 6px; font-size: 12.5px; line-height: 1.4; }
        .wf-notif-item b { display: block; color: #f8fafc; font-weight: 600; margin-bottom: 2px; }
        .wf-notif-item span { color: #94a3b8; }
        .wf-notif-item small { display: block; color: #64748b; font-size: 11px; margin-top: 3px; }
        .wf-notif-empty { text-align: center; color: #64748b; font-size: 12.5px; padding: 20px 8px; }

        /* Global Responsive Layout Wrapper */
        .wf-main-wrap { margin-left: 108px; width: calc(100% - 108px); min-width: 0; }
        @media (max-width: 767px), (max-height: 500px) and (pointer: coarse) {
            html, body { overflow-x: hidden; -webkit-text-size-adjust: 100%; }
            html, body, main, * { scrollbar-width: none !important; -ms-overflow-style: none !important; }
            html::-webkit-scrollbar, body::-webkit-scrollbar, main::-webkit-scrollbar, *::-webkit-scrollbar { display: none !important; width: 0 !important; height: 0 !important; }
            .wf-mob-first-shift ~ .wf-mob-nav, body:has(.wf-mob-first-shift) .wf-mob-nav { display: none !important; }
            .wf-main-wrap { margin-left: 0 !important; width: 100% !important; position: relative; padding-top: 0 !important; padding-bottom: calc(110px + env(safe-area-inset-bottom, 0px)) !important; }
            .wf-main-wrap > main { padding: 14px calc(16px + env(safe-area-inset-right, 0px)) 0 calc(16px + env(safe-area-inset-left, 0px)) !important; max-width: 760px; margin: 0 auto; width: 100%; }
            .wf-main-wrap > footer { display: none !important; }
            .wf-tsearch { width: 165px; }
            .wf-tsearch:focus-within { width: 195px; }
        }
        @media (max-width: 420px) {
            .wf-tsearch { width: 140px; }
            .wf-tsearch:focus-within { width: 165px; }
        }
    </style>
    @stack('styles')
    <style>
        /* ===== Light Mode: Deep Pine / Forest Moss / Sage Mist / Warm Stone / Linen / Snow (Dark Mode untouched) ===== */
        body { transition: background-color .2s ease, color .2s ease; }
        body[data-theme="light"] {
            --pine: #122B2A;
            --moss: #34564D;
            --sage: #A8B8A0;
            --stone: #B8A58D;
            --linen: #E8E1D5;
            --snow: #F7F5EF;
            --lm-text: #122B2A;
            --lm-muted: #34564D;
            --lm-accent: #34564D;
            --lm-accent-hover: #122B2A;
            --lm-accent-text: #F7F5EF;
            --lm-border: rgba(18, 43, 42, 0.14);
            --lm-shadow: 0 8px 24px rgba(18, 43, 42, 0.08);
            --y: #34564D;
            background: linear-gradient(145deg, var(--linen) 0%, #EFEAE0 100%) !important;
            background-attachment: fixed !important;
            color: var(--pine) !important;
            color-scheme: light;
        }
        /* Override EVERY page wrapper's local dark CSS variables in Light Mode only */
        body[data-theme="light"] main > div,
        body[data-theme="light"] .shifts-page-wrapper,
        body[data-theme="light"] .wtd {
            --bg: transparent !important;
            --card: #F7F5EF !important;
            --p: #F7F5EF !important;
            --p2: #E8E1D5 !important;
            --ln: rgba(18, 43, 42, 0.14) !important;
            --line: rgba(18, 43, 42, 0.14) !important;
            --text: #122B2A !important;
            --ink: #122B2A !important;
            --muted: #34564D !important;
            --dim: #34564D !important;
            --acc: #34564D !important;
            --accl: rgba(168, 184, 160, 0.35) !important;
            --orange: #34564D !important;
        }
        /* Sidebar */
        body[data-theme="light"] .wf-sb,
        body[data-theme="light"] aside,
        body[data-theme="light"] .sb-panel {
            background: var(--snow) !important;
            border-color: var(--lm-border) !important;
            color: var(--pine) !important;
            box-shadow: var(--lm-shadow) !important;
        }
        body[data-theme="light"] .wf-sb a,
        body[data-theme="light"] .wf-sb button,
        body[data-theme="light"] .wf-sb svg { color: var(--moss) !important; }
        body[data-theme="light"] .wf-sb a:hover,
        body[data-theme="light"] .wf-sb button:hover { background: var(--linen) !important; color: var(--pine) !important; }
        body[data-theme="light"] .wf-sb .on,
        body[data-theme="light"] .wf-sb .active,
        body[data-theme="light"] .wf-sb a[aria-current="page"] {
            background: rgba(168, 184, 160, 0.45) !important;
            color: var(--pine) !important;
        }
        body[data-theme="light"] .wf-sb .on svg,
        body[data-theme="light"] .wf-sb .active svg { color: var(--pine) !important; }

        /* Greeting, Header, Clock & Bell */
        body[data-theme="light"] .wtd-top h1,
        body[data-theme="light"] .wtd-top p,
        body[data-theme="light"] .wtd-clock-colon,
        body[data-theme="light"] .wtd-clock-lbl,
        body[data-theme="light"] h1, body[data-theme="light"] h2, body[data-theme="light"] h3, body[data-theme="light"] h4,
        body[data-theme="light"] .gtxt b {
            color: var(--pine) !important;
        }
        body[data-theme="light"] .wtd-flip-digit {
            background: var(--snow) !important;
            border: 1px solid var(--lm-border) !important;
            color: var(--pine) !important;
            box-shadow: 0 4px 12px rgba(18, 43, 42, 0.08) !important;
        }
        body[data-theme="light"] .wtd-flip-digit span { color: var(--pine) !important; }
        body[data-theme="light"] .wtd-notif-btn,
        body[data-theme="light"] .wf-ticon,
        body[data-theme="light"] .icon-btn { color: var(--pine) !important; }

        /* Global Cards, Panels, Modals, Notification Popups */
        body[data-theme="light"] .wtd-cd,
        body[data-theme="light"] .wtd-card,
        body[data-theme="light"] .card,
        body[data-theme="light"] .card-glass,
        body[data-theme="light"] .dm-card,
        body[data-theme="light"] .wf-notif-pop,
        body[data-theme="light"] .wtd-notif-drop,
        body[data-theme="light"] .wf-mob-notif-pop,
        body[data-theme="light"] .modal,
        body[data-theme="light"] dialog {
            background: var(--snow) !important;
            border: 1px solid var(--lm-border) !important;
            color: var(--pine) !important;
            box-shadow: var(--lm-shadow) !important;
        }

        /* Individual Dashboard Card Tints */
        body[data-theme="light"] .wtd-sched-card { background: var(--snow) !important; }
        body[data-theme="light"] .wtd-sched-card .wtd-sr {
            background: var(--linen) !important;
            border: 1px solid rgba(184, 165, 141, 0.45) !important;
            color: var(--pine) !important;
        }
        body[data-theme="light"] .wtd-sched-card .wtd-sr .wtd-sd { background: var(--snow) !important; color: var(--pine) !important; }
        body[data-theme="light"] .wtd-sched-card .wtd-sr .wtd-sp { background: var(--moss) !important; color: var(--snow) !important; border-color: var(--moss) !important; }
        body[data-theme="light"] .wtd-sched-card .wtd-sr.on,
        body[data-theme="light"] .wtd-sched-card .wtd-sr.today {
            background: var(--moss) !important;
            border-color: var(--moss) !important;
            color: var(--snow) !important;
        }
        body[data-theme="light"] .wtd-sched-card .wtd-sr.on .wtd-sd,
        body[data-theme="light"] .wtd-sched-card .wtd-sr.today .wtd-sd { background: var(--snow) !important; color: var(--pine) !important; }
        body[data-theme="light"] .wtd-sched-card .wtd-sr.on .wtd-sp,
        body[data-theme="light"] .wtd-sched-card .wtd-sr.today .wtd-sp { background: var(--pine) !important; color: var(--snow) !important; }

        /* Timer Card (Sage Mist Tint) */
        body[data-theme="light"] .wtd-timer-card,
        body[data-theme="light"] section[aria-labelledby="h2"] {
            background: rgba(168, 184, 160, 0.34) !important;
            border-color: rgba(52, 86, 77, 0.22) !important;
        }
        body[data-theme="light"] #wt, body[data-theme="light"] #wkt, body[data-theme="light"] #brk { color: var(--pine) !important; }
        body[data-theme="light"] #wl { color: var(--moss) !important; }

        /* Break Card (Warm Stone Tint) */
        body[data-theme="light"] section[aria-labelledby="h3"] {
            background: rgba(184, 165, 141, 0.26) !important;
            border-color: rgba(184, 165, 141, 0.45) !important;
        }
        body[data-theme="light"] .wtd-pre { background: var(--snow) !important; color: var(--pine) !important; border: 1px solid var(--lm-border) !important; }
        body[data-theme="light"] .wtd-pre[aria-pressed="true"] { background: var(--moss) !important; color: var(--snow) !important; border-color: var(--moss) !important; font-weight: 700 !important; }

        /* To-Do Card (Linen-Snow Tint) */
        body[data-theme="light"] section[aria-labelledby="h4"] {
            background: #F1ECE3 !important;
            border-color: rgba(184, 165, 141, 0.4) !important;
        }
        body[data-theme="light"] #h4, body[data-theme="light"] #tc, body[data-theme="light"] #cnt { color: var(--pine) !important; }
        body[data-theme="light"] .wtd-td { background: var(--snow) !important; border: 1px solid var(--lm-border) !important; color: var(--pine) !important; }
        body[data-theme="light"] .wtd-td button { color: var(--moss) !important; }
        body[data-theme="light"] #ta, body[data-theme="light"] #wa {
            background: var(--moss) !important;
            color: var(--snow) !important;
            font-weight: 700 !important;
            border: 0 !important;
        }
        body[data-theme="light"] #ta:hover, body[data-theme="light"] #wa:hover { background: var(--pine) !important; }

        /* Work Card (Soft Sage-Linen) */
        body[data-theme="light"] section[aria-labelledby="h5"] {
            background: rgba(168, 184, 160, 0.24) !important;
            border-color: rgba(52, 86, 77, 0.2) !important;
        }

        /* Attendance Card */
        body[data-theme="light"] section[aria-labelledby="h6"] { background: var(--snow) !important; }
        body[data-theme="light"] #h6, body[data-theme="light"] #asub, body[data-theme="light"] #cal .c { color: var(--pine) !important; }
        body[data-theme="light"] #cal .wh { color: var(--moss) !important; }
        body[data-theme="light"] #cal .c.t { background: var(--moss) !important; color: var(--snow) !important; font-weight: 700 !important; }
        body[data-theme="light"] .wtd-mnb { background: var(--snow) !important; border: 1px solid var(--moss) !important; color: var(--pine) !important; }

        /* Calendar, Schedule Grid, Performance, Shifts, Settings, Notes */
        body[data-theme="light"] .cal-grid, body[data-theme="light"] .cal-side, body[data-theme="light"] .rw {
            background: var(--snow) !important;
            border-color: var(--lm-border) !important;
            color: var(--pine) !important;
        }
        body[data-theme="light"] .cal-ev { background: rgba(168, 184, 160, 0.35) !important; border-color: var(--moss) !important; color: var(--pine) !important; }
        body[data-theme="light"] .cal-today, body[data-theme="light"] .seg button.on { background: var(--moss) !important; color: var(--snow) !important; }

        /* Inputs, Forms & Notifications */
        body[data-theme="light"] input:not([type="checkbox"]):not([type="radio"]):not([type="color"]),
        body[data-theme="light"] select,
        body[data-theme="light"] textarea {
            background: var(--snow) !important;
            border: 1px solid rgba(18, 43, 42, 0.2) !important;
            color: var(--pine) !important;
        }
        body[data-theme="light"] input:focus, body[data-theme="light"] select:focus, body[data-theme="light"] textarea:focus {
            border-color: var(--moss) !important;
            box-shadow: 0 0 0 3px rgba(52, 86, 77, 0.16) !important;
        }
        body[data-theme="light"] input::placeholder, body[data-theme="light"] textarea::placeholder { color: var(--moss) !important; opacity: 0.7; }
        body[data-theme="light"] .wf-notif-item, body[data-theme="light"] .dm-item { background: var(--linen) !important; color: var(--pine) !important; }
        body[data-theme="light"] .wf-notif-item b, body[data-theme="light"] .wtd-notif-title { color: var(--pine) !important; }
        body[data-theme="light"] .wf-notif-item span, body[data-theme="light"] .wf-notif-item small, body[data-theme="light"] .wtd-notif-sub, body[data-theme="light"] .gtxt small { color: var(--moss) !important; }
        body[data-theme="light"] .wf-mob-nav { background: rgba(247, 245, 239, 0.96) !important; border-top: 1px solid var(--lm-border) !important; }
        body[data-theme="light"] .wf-mob-nav a { color: var(--moss) !important; }
    </style>
    @include('components.user-storage')
    <script>
    try {
      var t = localStorage.getItem('wf-theme');
      if (t) document.addEventListener('DOMContentLoaded', function() { document.body.setAttribute('data-theme', t); });
    } catch (e) {}
    </script>
</head>
<body data-theme="dark" style="background:radial-gradient(40% 45% at 8% 22%,rgba(20,184,166,.32),transparent 70%),radial-gradient(45% 45% at 6% 85%,rgba(99,102,241,.34),transparent 70%),#0a0f1a;background-attachment:fixed" class="min-h-screen text-slate-100 flex overflow-x-hidden font-sans selection:bg-teal-500/30 selection:text-white"
      x-data="sidebarApp()"
      x-init="init()"
      @keydown.escape.window="closeSidebar()">

    <x-mobile-splash />
    <x-sidebar />
    <x-mobile-bottom-nav />

    <!-- ===================== MAIN CONTENT ===================== -->
    <div class="wf-main-wrap {{ request()->boolean('first_shift') ? 'wf-mob-first-shift' : '' }} flex-1 flex flex-col min-h-screen transition-all duration-300 sidebar-ease">
        @auth
        @if(!request()->routeIs('dashboard') && !request()->boolean('first_shift'))
        <!-- Mobile-only Header (hidden on desktop/tablet and hidden on Dashboard) -->
        <header class="wf-mob-top" id="wfMobTop">
            <button type="button" class="wf-mob-ic" id="wfMobHeadMenuBtn" aria-label="Menu">
                <svg viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <div class="wf-mob-acts">
                <button type="button" class="wf-mob-ic" id="wfMobSearchBtn" aria-label="Search">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                </button>
                <button type="button" class="wf-mob-ic" id="wfMobThemeBtn" aria-label="Night mode">
                    <svg viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
                <button type="button" class="wf-mob-ic" id="wfMobBellBtn" aria-label="Notifications">
                    <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span class="wf-mob-badge" id="wfMobBadge" hidden></span>
                </button>
            </div>
            <div class="wf-mob-search-ov" id="wfMobSearchOv" hidden>
                <input type="search" id="wfMobSearchInput" placeholder="Search..." aria-label="Search" autocomplete="off">
                <button type="button" class="wf-mob-ic" id="wfMobSearchClose" aria-label="Close search">
                    <svg viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
        </header>
        @endif

        @if(!request()->routeIs('dashboard') && !request()->boolean('first_shift'))
        <!-- Desktop/tablet notification bell (same shared notifications as every other page) -->
        <div class="wf-topbar wf-desk-topbar" id="wfTopbar">
            <button type="button" class="wf-ticon" id="wfBellBtn" aria-label="Notifications">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="wf-bell-dot" id="wfBellDot"></span>
            </button>
            <div class="wf-notif-pop" id="wfNotifPop" role="dialog" aria-label="Notifications">
                <div class="wf-notif-hd"><b>Notifications</b><button type="button" id="wfNotifClear">Clear all</button></div>
                <div id="wfNotifList"><div class="wf-notif-empty">No notifications yet.</div></div>
            </div>
        </div>
        @endif

        <!-- Mobile-only Notification Toast & Panel (works on every page including Dashboard) -->
        <div class="wf-mob-toast" id="wfMobToast" role="status" aria-live="polite" aria-hidden="true">
            <div class="wf-mob-toast-ic"><svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg></div>
            <div class="wf-mob-toast-body">
                <b id="wfMobToastTitle"></b>
                <span id="wfMobToastMsg"></span>
            </div>
            <small id="wfMobToastTime"></small>
            <i class="wf-mob-toast-bar" id="wfMobToastBar"></i>
        </div>
        <div class="wf-mob-notif-shade" id="wfMobNotifShade" aria-hidden="true">
            <div class="wf-mob-notif-pop" id="wfMobNotifPop" role="dialog" aria-label="Notifications">
                <div class="wf-notif-hd"><b>Notifications</b><button type="button" id="wfMobNotifRead">Clear all</button></div>
                <div id="wfMobNotifList"></div>
            </div>
        </div>
        @endauth
        
        <!-- Flash Notifications (Frosted Glass Popup Card + Notification Bar Sync) -->
        @if(session('success'))
            <div id="wfFlashPopup" onclick="if(event.target===this)this.remove()" style="position:fixed;inset:0;z-index:9999;display:grid;place-items:center;padding:16px;background:rgba(3,7,18,0.55);backdrop-filter:blur(8px);">
                <div style="width:100%;max-width:400px;padding:30px 26px 26px;border-radius:28px;background:rgba(255,255,255,0.14);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border:1px solid rgba(255,255,255,0.28);color:#fff;text-align:center;box-shadow:0 24px 60px rgba(0,0,0,0.45);">
                    <div style="width:64px;height:64px;margin:0 auto 16px;border-radius:50%;background:rgba(255,255,255,0.18);border:1.5px solid rgba(255,255,255,0.45);display:grid;place-items:center;color:#fff;">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <h3 style="font-size:22px;font-weight:700;margin-bottom:8px;color:#fff;letter-spacing:-0.01em;">Congratulations!</h3>
                    <p style="font-size:13.5px;color:rgba(255,255,255,0.85);line-height:1.5;margin-bottom:22px;">{{ session('success') }}</p>
                    <div style="display:flex;justify-content:center;gap:12px;">
                        <button type="button" onclick="document.getElementById('wfFlashPopup')?.remove()" style="padding:10px 24px;border-radius:999px;border:0;background:#1d8cf8;color:#fff;font-weight:600;font-size:13.5px;cursor:pointer;">Get started</button>
                        <button type="button" onclick="document.getElementById('wfFlashPopup')?.remove()" style="padding:10px 22px;border-radius:999px;border:1px solid rgba(255,255,255,0.25);background:rgba(255,255,255,0.14);color:#fff;font-weight:600;font-size:13.5px;cursor:pointer;">Close</button>
                    </div>
                </div>
            </div>
            <script>
              document.addEventListener('DOMContentLoaded', function() {
                window.dispatchEvent(new CustomEvent('wf:shift-notif', {
                  detail: { title: 'WorkFlow Update', message: @json(session('success')), type: 'success', skipSave: true }
                }));
              });
            </script>
        @endif

        @if(session('error'))
            <div class="mx-6 mt-4 p-4 rounded-2xl bg-rose-950/70 border border-rose-500/40 text-rose-200 text-xs font-semibold flex items-center space-x-3 shadow-lg backdrop-blur-md">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-400 shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('info'))
            <div class="mx-6 mt-4 p-4 rounded-2xl bg-amber-950/70 border border-amber-500/40 text-amber-200 text-xs font-semibold flex items-center space-x-3 shadow-lg backdrop-blur-md">
                <i data-lucide="info" class="w-5 h-5 text-amber-400 shrink-0"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        <!-- Main Page Content -->
        <main class="flex-1 p-6 lg:p-8">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="py-5 px-8 border-t border-slate-800/50 text-center text-xs text-slate-400 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div>WorkFlow &copy; {{ date('Y') }} — Premium Work Schedule & Shift Management</div>
            <div class="text-[11px] text-slate-400">Lodge-Inspired UI • Accurate Calculation Engine • MySQL Source of Truth</div>
        </footer>
    </div>

    <!-- ===================== ALPINE SIDEBAR LOGIC ===================== -->
    <script>
        function sidebarApp() {
            return {
                expanded: false,
                mobileOpen: false,
                hamburgerHover: false,
                collapseTimer: null,
                prefersReducedMotion: false,

                init() {
                    // Detect reduced motion preference
                    const mql = window.matchMedia('(prefers-reduced-motion: reduce)');
                    this.prefersReducedMotion = mql.matches;
                    mql.addEventListener('change', (e) => {
                        this.prefersReducedMotion = e.matches;
                    });

                    // Re-render lucide icons whenever Alpine updates the DOM
                    this.$watch('expanded', () => {
                        this.$nextTick(() => {
                            if (window.renderIcons) window.renderIcons();
                        });
                    });
                    this.$watch('mobileOpen', (val) => {
                        if (val) {
                            this.expanded = true;
                            this.$nextTick(() => {
                                if (window.renderIcons) window.renderIcons();
                            });
                        }
                    });
                },

                hoverSidebar() {
                    if (window.innerWidth < 1024) return; // Skip on mobile
                    clearTimeout(this.collapseTimer);
                    this.expanded = true;
                },

                leaveSidebar() {
                    if (window.innerWidth < 1024) return;
                    clearTimeout(this.collapseTimer);
                    this.collapseTimer = setTimeout(() => {
                        this.expanded = false;
                    }, 200); // 200ms collapse delay
                },

                toggleSidebar() {
                    if (window.innerWidth < 1024) {
                        this.mobileOpen = !this.mobileOpen;
                    } else {
                        clearTimeout(this.collapseTimer);
                        this.expanded = !this.expanded;
                    }
                },

                closeSidebar() {
                    this.expanded = false;
                    this.mobileOpen = false;
                }
            };
        }
    </script>

    <x-shift-attendance-popup />
    <script>
    (function(){
        /* ===== Single global notification module (database-backed, same on every page) ===== */
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const H = { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' };
        const $ = id => document.getElementById(id);
        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[c]));
        const api = (method, url, body) => fetch(url, {
            method, credentials: 'same-origin',
            headers: body ? Object.assign({ 'Content-Type': 'application/json' }, H) : H,
            body: body ? JSON.stringify(body) : undefined
        }).then(r => r.ok ? r.json() : Promise.reject(r));
        const BELL = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>';
        const XBTN = id => '<button type="button" data-wf-del="' + id + '" aria-label="Dismiss" title="Dismiss" style="flex:none;background:transparent;border:0;color:#94a3b8;cursor:pointer;font-size:16px;line-height:1;padding:2px 4px;">&times;</button>';
        let notifs = [];

        const when = iso => {
            const t = new Date(iso).getTime(); if (!t) return '';
            const m = Math.floor((Date.now() - t) / 60000);
            if (m < 1) return 'now'; if (m < 60) return m + 'm';
            const h = Math.floor(m / 60); if (h < 24) return h + 'h';
            return Math.floor(h / 24) + 'd';
        };
        const isUnread = n => !n.read_at || n._fresh;

        function render() {
            const unread = notifs.filter(n => !n.read_at).length;

            // Desktop bell (all pages except Dashboard, which has its own bell below)
            const dot = $('wfBellDot'); if (dot) dot.classList.toggle('blink', unread > 0);
            const pDot = $('bellDot'); if (pDot) pDot.style.display = unread > 0 ? '' : 'none';
            const dl = $('wfNotifList');
            if (dl) dl.innerHTML = notifs.length ? notifs.map(n =>
                `<div class="wf-notif-item" data-wf-read="${n.id}" style="display:flex;gap:8px;justify-content:space-between;align-items:flex-start;cursor:pointer;${isUnread(n) ? 'border-left:2px solid #f6e39a;' : 'opacity:.82;'}">
                    <div style="flex:1;min-width:0;"><b>${esc(n.title)}</b><span>${esc(n.message)}</span><small>${when(n.created_at)}</small></div>${XBTN(n.id)}
                </div>`).join('') : '<div class="wf-notif-empty">No notifications yet.</div>';

            // Dashboard dropdown
            const db = $('notifBadge'); if (db) { db.textContent = unread; db.style.display = unread ? '' : 'none'; }
            const dList = $('notifList'), dEmpty = $('notifEmpty');
            if (dList) {
                dList.style.display = notifs.length ? '' : 'none';
                dList.innerHTML = notifs.map(n =>
                    `<div class="wtd-notif-item ${isUnread(n) ? 'unread' : ''}" data-wf-read="${n.id}">
                        <div class="wtd-notif-avatar">${BELL}</div>
                        <div class="wtd-notif-body"><p class="wtd-notif-title">${esc(n.title)}</p><p class="wtd-notif-sub">${esc(n.message)}</p></div>
                        <span class="wtd-notif-time">${when(n.created_at)}</span>${XBTN(n.id)}
                    </div>`).join('');
            }
            if (dEmpty) dEmpty.style.cssText = notifs.length ? 'display:none;' : 'display:flex;flex-direction:column;align-items:center;';

            // Mobile header bell + panel
            const mb = $('wfMobBadge'); if (mb) { mb.textContent = unread; mb.hidden = unread === 0; }
            const ml = $('wfMobNotifList');
            if (ml) ml.innerHTML = notifs.length ? notifs.map(n =>
                `<div class="wf-mob-nitem${isUnread(n) ? ' unread' : ''}" data-wf-read="${n.id}"><div class="wf-mob-nic">${BELL}</div><div class="wf-mob-nb"><b>${esc(n.title)}</b><span>${esc(n.message)}</span></div>${XBTN(n.id)}</div>`
            ).join('') : '<div class="wf-notif-empty">No notifications yet.</div>';
        }

        function load() {
            return api('GET', '/api/notifications').then(d => {
                const keep = new Set(notifs.filter(n => n._fresh).map(n => n.id));
                notifs = (d.notifications || []).map(n => keep.has(n.id) ? Object.assign(n, { _fresh: true }) : n);
                render();
            }).catch(() => {});
        }
        const remove = id => { notifs = notifs.filter(n => n.id !== id); render(); api('DELETE', '/api/notifications/' + id).catch(load); };
        const readOne = id => {
            const n = notifs.find(x => x.id === id);
            if (n && !n.read_at) { n.read_at = new Date().toISOString(); render(); api('PATCH', '/api/notifications/' + id + '/read').catch(load); }
        };
        const readAll = () => {
            if (!notifs.some(n => !n.read_at)) return;
            notifs.forEach(n => { if (!n.read_at) { n._fresh = true; n.read_at = new Date().toISOString(); } });
            render(); api('PATCH', '/api/notifications/read-all').catch(load);
        };
        const clearAll = () => { notifs = []; render(); api('DELETE', '/api/notifications').catch(load); };
        const settle = () => { if (notifs.some(n => n._fresh)) { notifs.forEach(n => { delete n._fresh; }); render(); } };

        /* Create a real notification (called for every core action: create / edit / delete / reminder / timer / break) */
        let lastKey = '', lastAt = 0;
        function notify(title, message, type) {
            message = String(message || '').trim(); if (!message) return;
            title = title || 'WorkFlow';
            const key = title + '|' + message, now = Date.now();
            if (key === lastKey && now - lastAt < 2000) return;
            lastKey = key; lastAt = now;
            api('POST', '/api/notifications', { title, message, type: type || 'info' }).then(d => {
                if (d && d.notification && !notifs.some(n => n.id === d.notification.id)) { notifs.unshift(d.notification); render(); }
            }).catch(() => {});
        }
        window.wfNotify = notify;
        window.addEventListener('wf:shift-notif', e => { const d = e.detail || {}; if (d.skipSave) return; notify(d.title, d.message || d.msg, d.type); });
        window.WFNotif = { load, readAll, clearAll, settle, render, remove, readOne };

        // Dismiss / mark-read buttons inside any panel (delegated, works for every page)
        document.addEventListener('click', e => {
            const del = e.target.closest('[data-wf-del]');
            if (del) { e.stopPropagation(); e.preventDefault(); remove(+del.dataset.wfDel); return; }
            const rd = e.target.closest('[data-wf-read]');
            if (rd) { e.stopPropagation(); readOne(+rd.dataset.wfRead); }
        }, true);

        // Desktop bell on every non-dashboard page (if page already has its own #bellBtn, reuse it instead of showing two bells)
        const bell = $('wfBellBtn'), pop = $('wfNotifPop');
        if (bell && pop) {
            const wireBell = (btn) => {
                btn.addEventListener('click', e => {
                    e.stopPropagation();
                    const open = pop.classList.toggle('show');
                    if (open) readAll(); else settle();
                });
            };
            const getPageBell = () => document.querySelector('main [aria-label="Notifications"]') || $('bellBtn') || $('bell');
            wireBell(bell);
            document.addEventListener('DOMContentLoaded', () => {
                const pageBell = getPageBell();
                if (pageBell) {
                    bell.style.display = 'none';
                    const bar = $('wfTopbar'); if (bar) { bar.style.padding = '0'; bar.style.height = '0'; }
                    pop.style.top = '64px';
                    wireBell(pageBell);
                }
            });
            const clr = $('wfNotifClear'); if (clr) clr.addEventListener('click', e => { e.stopPropagation(); clearAll(); });
            document.addEventListener('click', e => {
                const pageBell = getPageBell();
                if (pop.classList.contains('show') && !pop.contains(e.target) && !bell.contains(e.target) && (!pageBell || !pageBell.contains(e.target))) {
                    pop.classList.remove('show'); settle();
                }
            });
        }

        // Dashboard bell uses the same shared state
        const dBtn = $('notifBtn'), dDrop = $('notifDrop');
        if (dBtn && dDrop) {
            dBtn.addEventListener('click', () => setTimeout(() => { if (dDrop.classList.contains('open')) readAll(); else settle(); }, 0));
            const dClr = $('notifClear'); if (dClr) dClr.addEventListener('click', e => { e.stopPropagation(); clearAll(); });
            document.addEventListener('click', () => setTimeout(() => { if (!dDrop.classList.contains('open')) settle(); }, 0));
        }

        load();
        setInterval(load, 30000);
        document.addEventListener('visibilitychange', () => { if (!document.hidden) load(); });

        // Global 10-minute pre-shift notification (runs on every authenticated page, once per day)
        @php
          $wfNextShift = auth()->user()?->shifts()->where('is_active', true)->latest('id')->first() ?? auth()->user()?->shifts()->latest('id')->first();
          $wfShiftStart = $wfNextShift ? substr($wfNextShift->start_time, 0, 5) : null;
        @endphp
        const WF_SHIFT_START = @json($wfShiftStart);
        function checkPreShift() {
            if (!WF_SHIFT_START) return;
            const now = new Date();
            const ymd = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
            const key = 'wf-preshift-' + ymd;
            if (localStorage.getItem(key)) return;
            const [sh, sm] = WF_SHIFT_START.split(':').map(Number);
            const startMins = sh * 60 + sm, curMins = now.getHours() * 60 + now.getMinutes();
            const diff = startMins - curMins;
            if (diff > 0 && diff <= 10) {
                localStorage.setItem(key, '1');
                const msg = 'Your shift starts in ' + diff + ' minutes. Please get ready for check-in.';
                notify('Shift Starting Soon', msg, 'info');
                if ('Notification' in window && Notification.permission === 'granted') {
                    try { new Notification('WorkFlow — Shift Starting Soon', { body: msg }); } catch (e) {}
                }
            }
        }
        checkPreShift();
        setInterval(checkPreShift, 60000);

        // Global Calendar Reminder Popup & Web Audio Alarm (works on every authenticated page)
        let wfAudioCtx = null, wfAlarmTimer = null;
        const unlockAudio = () => {
            try {
                if (!wfAudioCtx) { const AC = window.AudioContext || window.webkitAudioContext; if (AC) wfAudioCtx = new AC(); }
                if (wfAudioCtx && wfAudioCtx.state === 'suspended') wfAudioCtx.resume();
            } catch (e) {}
        };
        document.addEventListener('pointerdown', unlockAudio, { once: true });
        document.addEventListener('keydown', unlockAudio, { once: true });

        function playAlarmChime() {
            try {
                unlockAudio();
                if (!wfAudioCtx || wfAudioCtx.state !== 'running') return;
                [587.33, 880].forEach((freq, i) => {
                    const osc = wfAudioCtx.createOscillator(), g = wfAudioCtx.createGain();
                    osc.type = 'sine'; osc.frequency.value = freq;
                    g.gain.setValueAtTime(0.14, wfAudioCtx.currentTime + i * 0.18);
                    g.gain.exponentialRampToValueAtTime(0.001, wfAudioCtx.currentTime + i * 0.18 + 0.35);
                    osc.connect(g); g.connect(wfAudioCtx.destination);
                    osc.start(wfAudioCtx.currentTime + i * 0.18);
                    osc.stop(wfAudioCtx.currentTime + i * 0.18 + 0.36);
                });
            } catch (e) {}
        }
        function stopAlarm() {
            if (wfAlarmTimer) { clearInterval(wfAlarmTimer); wfAlarmTimer = null; }
            const el = document.getElementById('wfCalRemModal'); if (el) el.remove();
        }
        function showReminderPopup(ev) {
            stopAlarm();
            playAlarmChime();
            wfAlarmTimer = setInterval(playAlarmChime, 2600);
            const tStr = typeof ev.s === 'number' ? String(Math.floor(ev.s/60)%12||12).padStart(2,'0')+':'+String(ev.s%60).padStart(2,'0')+(ev.s>=720?' PM':' AM') : '';
            const wrap = document.createElement('div');
            wrap.id = 'wfCalRemModal';
            wrap.style.cssText = 'position:fixed;inset:0;z-index:10000;display:grid;place-items:center;padding:16px;background:rgba(3,7,18,0.65);backdrop-filter:blur(8px);';
            wrap.innerHTML = '<div style="width:100%;max-width:320px;border-radius:20px;background:#1c1c1e;border:1px solid rgba(255,255,255,0.12);color:#fff;text-align:center;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,0.65);">'
                + '<div style="padding:22px 20px 18px;">'
                + '<h3 style="font-size:19px;font-weight:700;margin:0 0 8px;color:#fff;">Reminder</h3>'
                + '<p style="font-size:13.5px;color:#e5e7eb;line-height:1.45;margin:0;">' + esc((ev.t || 'Upcoming Event') + (tStr ? ' · ' + tStr : '') + (ev.n ? ' — ' + ev.n : '')) + '</p>'
                + '</div>'
                + '<div style="display:grid;grid-template-columns:1fr 1fr;border-top:1px solid rgba(255,255,255,0.14);">'
                + '<a href="/calendar" style="padding:14px 10px;color:#3b82f6;font-weight:600;font-size:15px;text-decoration:none;border-right:1px solid rgba(255,255,255,0.14);display:block;">Calendar</a>'
                + '<button type="button" id="wfCalRemDismiss" style="padding:14px 10px;border:0;background:transparent;color:#ef4444;font-weight:600;font-size:15px;cursor:pointer;">Close</button>'
                + '</div></div>';
            document.body.appendChild(wrap);
            document.getElementById('wfCalRemDismiss').onclick = stopAlarm;
            notify('Calendar Reminder', 'Reminder: ' + (ev.t || 'Event') + (tStr ? ' at ' + tStr : ''), 'info');
            if ('Notification' in window && Notification.permission === 'granted') {
                try { new Notification('Reminder: ' + (ev.t || 'Event'), { body: (ev.d || '') + (tStr ? ' · ' + tStr : '') }); } catch (e) {}
            }
        }
        function checkCalendarReminders() {
            try {
                const list = JSON.parse(localStorage.getItem('cal-planner') || '[]');
                if (!Array.isArray(list) || !list.length) return;
                const fired = JSON.parse(localStorage.getItem('wf-cal-rem-fired') || '{}');
                const now = new Date();
                const today = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
                const nowMin = now.getHours() * 60 + now.getMinutes();
                let changed = false;
                for (const ev of list) {
                    if (!ev || !ev.id || ev.d !== today || typeof ev.s !== 'number') continue;
                    const lead = typeof ev.rem === 'number' ? ev.rem : 0;
                    const trig = ev.s - lead;
                    const fKey = ev.id + '@' + ev.d + '@' + trig;
                    if (!fired[fKey] && nowMin >= trig && nowMin <= trig + 2) {
                        fired[fKey] = 1; changed = true;
                        showReminderPopup(ev);
                        break;
                    }
                }
                if (changed) localStorage.setItem('wf-cal-rem-fired', JSON.stringify(fired));
            } catch (e) {}
        }
        setInterval(checkCalendarReminders, 15000);
        setTimeout(checkCalendarReminders, 2000);
    })();

    /* Shared Mobile Top Bar wiring (reuses existing page search, theme, menu & notification handlers) */
    document.addEventListener('DOMContentLoaded', function() {
        const headMenuBtn = document.getElementById('wfMobHeadMenuBtn');
        if (headMenuBtn) {
            headMenuBtn.onclick = () => {
                if (window.wfOpenMobMenu) window.wfOpenMobMenu();
            };
        }
        const mobTitle = document.getElementById('wfMobTitle');
        const mobSub = document.getElementById('wfMobSub');
        const searchBtn = document.getElementById('wfMobSearchBtn');
        const searchOv = document.getElementById('wfMobSearchOv');
        const searchInp = document.getElementById('wfMobSearchInput');
        const searchClose = document.getElementById('wfMobSearchClose');
        const themeBtn = document.getElementById('wfMobThemeBtn');
        const bellBtn = document.getElementById('wfMobBellBtn');
        const mobBadge = document.getElementById('wfMobBadge');
        const mobNotifShade = document.getElementById('wfMobNotifShade');
        const mobNotifPop = document.getElementById('wfMobNotifPop');
        const mobNotifList = document.getElementById('wfMobNotifList');
        const mobNotifRead = document.getElementById('wfMobNotifRead');
        const mobToast = document.getElementById('wfMobToast');
        const mobToastTitle = document.getElementById('wfMobToastTitle');
        const mobToastMsg = document.getElementById('wfMobToastMsg');
        const mobToastTime = document.getElementById('wfMobToastTime');
        const mobToastBar = document.getElementById('wfMobToastBar');

        // Sync Dashboard greeting & date into shared mobile top bar
        const wb = document.getElementById('wb');
        const dl = document.getElementById('dl');
        if (wb && mobTitle) {
            const syncDashTitle = () => {
                if (wb.textContent.trim()) mobTitle.textContent = wb.textContent.trim();
                if (dl && mobSub) mobSub.textContent = dl.textContent.trim();
            };
            syncDashTitle();
            setTimeout(syncDashTitle, 120);
        }

        // Wire Search button to existing page search input (or disable if none)
        const pageSearch = document.getElementById('sq') || document.getElementById('searchInput') || document.querySelector('main input[type="search"]');
        if (searchBtn) {
            if (!pageSearch) {
                searchBtn.disabled = true;
            } else {
                searchBtn.onclick = () => {
                    searchOv.hidden = false;
                    searchInp.value = pageSearch.value || '';
                    searchInp.focus();
                };
                searchInp.oninput = () => {
                    pageSearch.value = searchInp.value;
                    pageSearch.dispatchEvent(new Event('input', { bubbles: true }));
                };
                searchClose.onclick = () => {
                    searchOv.hidden = true;
                    if (searchInp.value) {
                        searchInp.value = '';
                        pageSearch.value = '';
                        pageSearch.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                };
            }
        }

        // Wire Night mode button to existing theme toggle
        if (themeBtn) {
            themeBtn.onclick = () => {
                const sbTheme = document.getElementById('sbTheme');
                if (sbTheme) { sbTheme.click(); return; }
                const t = document.body.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
                document.body.setAttribute('data-theme', t);
                try { localStorage.setItem('wf-theme', t); } catch (e) {}
            };
        }

        // Mobile notification panel & toast use the one shared, database-backed notification state
        function openMobNotifPanel() {
            if (!mobNotifShade) return;
            mobNotifShade.classList.add('open');
            mobNotifShade.setAttribute('aria-hidden', 'false');
            if (window.WFNotif) window.WFNotif.readAll();
        }
        function closeMobNotifPanel() {
            if (!mobNotifShade) return;
            mobNotifShade.classList.remove('open');
            mobNotifShade.setAttribute('aria-hidden', 'true');
            if (window.WFNotif) window.WFNotif.settle();
        }
        if (bellBtn) {
            bellBtn.onclick = e => {
                e.stopPropagation();
                if (mobNotifShade && mobNotifShade.classList.contains('open')) closeMobNotifPanel();
                else openMobNotifPanel();
            };
        }
        if (mobNotifShade) {
            mobNotifShade.onclick = e => { if (e.target === mobNotifShade) closeMobNotifPanel(); };
            document.addEventListener('keydown', e => { if (e.key === 'Escape' && mobNotifShade.classList.contains('open')) closeMobNotifPanel(); });
        }
        if (mobNotifRead) {
            mobNotifRead.onclick = e => { e.stopPropagation(); if (window.WFNotif) window.WFNotif.clearAll(); };
        }

        // Slide-down mobile toast on existing wf:shift-notif event (auto-hide 4s, swipe up to dismiss, tap to open panel)
        let toastTimer = null, touchY0 = null;
        function hideMobToast() {
            if (!mobToast) return;
            clearTimeout(toastTimer);
            mobToast.classList.remove('show');
            mobToast.setAttribute('aria-hidden', 'true');
        }
        function showMobToast(title, msg, time) {
            if (!mobToast || window.innerWidth > 767) return;
            clearTimeout(toastTimer);
            if (mobToastTitle) mobToastTitle.textContent = title || 'Notification';
            if (mobToastMsg) mobToastMsg.textContent = msg || '';
            if (mobToastTime) mobToastTime.textContent = time || 'now';
            if (mobToastBar) {
                mobToastBar.classList.remove('run');
                void mobToastBar.offsetWidth;
                mobToastBar.classList.add('run');
            }
            mobToast.classList.add('show');
            mobToast.setAttribute('aria-hidden', 'false');
            toastTimer = setTimeout(hideMobToast, 4000);
        }
        if (mobToast) {
            mobToast.onclick = () => { hideMobToast(); openMobNotifPanel(); };
            mobToast.addEventListener('touchstart', e => { touchY0 = e.touches[0].clientY; }, { passive: true });
            mobToast.addEventListener('touchend', e => {
                if (touchY0 !== null && e.changedTouches[0].clientY - touchY0 < -24) hideMobToast();
                touchY0 = null;
            }, { passive: true });
        }
        window.addEventListener('wf:shift-notif', e => {
            if (!e.detail) return;
            const now = new Date();
            const t = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            showMobToast(e.detail.title, e.detail.message || e.detail.msg, t);
        });
    });
    </script>
    @auth
    @if(request()->routeIs('dashboard') && auth()->user()->shifts()->count() === 0)
    <script>
      if (window.innerWidth <= 767) {
        try {
          if (sessionStorage.getItem('wf-mob-just-registered') === '1') {
            sessionStorage.removeItem('wf-mob-just-registered');
            window.location.replace("{{ route('shifts.create') }}?first_shift=1");
          }
        } catch (e) {}
      }
    </script>
    @endif
    @endauth
    @stack('scripts')
    <style>
      /* Late-loaded Light Mode overrides (after sidebar & all page styles) — Dark Mode 100% untouched */
      body[data-theme="light"] .wfsb {
        --sb-glass: #F7F5EF !important;
        --sb-text: #122B2A !important;
        --sb-mute: #34564D !important;
        --sb-hover: #E8E1D5 !important;
        --sb-act-bg: rgba(168, 184, 160, 0.48) !important;
        --sb-act-tx: #122B2A !important;
        --sb-line: rgba(18, 43, 42, 0.14) !important;
        --sb-card: #E8E1D5 !important;
      }
      body[data-theme="light"] main,
      body[data-theme="light"] main * {
        --card: #F7F5EF;
        --p: #F7F5EF;
        --p2: #E8E1D5;
        --ln: rgba(18, 43, 42, 0.14);
        --line: rgba(18, 43, 42, 0.14);
        --text: #122B2A;
        --ink: #122B2A;
        --muted: #34564D;
        --dim: #34564D;
        --acc: #34564D;
        --accl: rgba(168, 184, 160, 0.35);
      }
      body[data-theme="light"] .shifts-page-wrapper,
      body[data-theme="light"] .cal-wrap,
      body[data-theme="light"] .rep-wrap {
        background: transparent !important;
        color: #122B2A !important;
      }
      body[data-theme="light"] .shift-card,
      body[data-theme="light"] .sc-card {
        background: #F7F5EF !important;
        border-color: rgba(18, 43, 42, 0.14) !important;
        color: #122B2A !important;
      }
    </style>
    <style id="wf-light-theme-override">
        html:has(body[data-theme="light"]) {
            background-color: #DCE2EC !important;
            background-image:
                radial-gradient(ellipse 75% 40% at 0% 14%, rgba(45, 190, 180, 0.60), transparent 100%),
                radial-gradient(ellipse 85% 45% at 0% 74%, rgba(124, 108, 235, 0.55), transparent 100%) !important;
            background-attachment: fixed !important;
        }
        body[data-theme="light"] {
            --bg: #DCE2EC;
            --card: rgba(255, 255, 255, 0.68);
            --ink: #121212;
            --ink-2: #242422;
            --muted: #4F5562;
            --soft: #E4E8F1;
            --track: #D3D9E4;
            --dashed: #7D8494;
            --lime: #D4FF3F;
            --lime-text: #557000;
            --danger: #B93A24;

            /* Sync legacy tokens */
            --pine: #121212;
            --moss: #4F5562;
            --sage: #D4FF3F;
            --stone: #7D8494;
            --linen: #DCE2EC;
            --snow: rgba(255, 255, 255, 0.68);
            --lm-text: #121212;
            --lm-muted: #4F5562;
            --lm-accent: #D4FF3F;
            --lm-accent-hover: #c5f02e;
            --lm-accent-text: #121212;
            --lm-border: #FFFFFF;
            --lm-shadow: 0 10px 28px rgba(30, 40, 70, 0.18);
            --y: #D4FF3F;

            background-color: #DCE2EC !important;
            background-image:
                radial-gradient(ellipse 75% 40% at 0% 14%, rgba(45, 190, 180, 0.60), transparent 100%),
                radial-gradient(ellipse 85% 45% at 0% 74%, rgba(124, 108, 235, 0.55), transparent 100%) !important;
            background-attachment: fixed !important;
            color: var(--ink) !important;
            color-scheme: light;
        }
        body[data-theme="light"]::before,
        body[data-theme="light"]::after,
        body[data-theme="light"] .wf-main-wrap::before,
        body[data-theme="light"] .wf-main-wrap::after {
            display: none !important;
            background: none !important;
            opacity: 0 !important;
        }
        body[data-theme="light"] main,
        body[data-theme="light"] .wf-main-wrap,
        body[data-theme="light"] .wtd-wrap {
            background: transparent !important;
        }
        body[data-theme="light"] main > div,
        body[data-theme="light"] .shifts-page-wrapper,
        body[data-theme="light"] .wtd {
            --bg: transparent !important;
            --card: #FFFFFF !important;
            --p: #FFFFFF !important;
            --p2: #F2F2EE !important;
            --ln: rgba(18, 18, 18, 0.08) !important;
            --line: rgba(18, 18, 18, 0.08) !important;
            --text: #121212 !important;
            --ink: #121212 !important;
            --muted: #62625C !important;
            --dim: #62625C !important;
            --acc: #121212 !important;
            --accl: #D4FF3F !important;
        }
        body[data-theme="light"] .wf-notif-pop {
            background: rgba(255, 255, 255, 0.82) !important;
            backdrop-filter: blur(18px) !important;
            -webkit-backdrop-filter: blur(18px) !important;
            border: 1.5px solid #FFFFFF !important;
            box-shadow: 0 10px 28px rgba(30, 40, 70, 0.18) !important;
            color: var(--ink) !important;
        }
        body[data-theme="light"] .wf-notif-hd b { color: var(--ink) !important; }
        body[data-theme="light"] .wf-notif-hd button { color: var(--muted) !important; }
        body[data-theme="light"] .wf-notif-item { background: var(--soft) !important; color: var(--ink) !important; }
        body[data-theme="light"] .wf-notif-item b { color: var(--ink) !important; }
        body[data-theme="light"] .wf-notif-item span,
        body[data-theme="light"] .wf-notif-item small,
        body[data-theme="light"] .wf-notif-empty { color: var(--muted) !important; }

        /* ===== GLOBAL A-to-Z LIGHT MODE: Every Page, Card, Input, Table & Modal ===== */
        body[data-theme="light"] .wf-mob-toast {
            background: rgba(255, 255, 255, 0.82) !important;
            backdrop-filter: blur(18px) !important;
            -webkit-backdrop-filter: blur(18px) !important;
            border: 1.5px solid #FFFFFF !important;
            box-shadow: 0 10px 28px rgba(30, 40, 70, 0.18) !important;
            color: var(--ink) !important;
        }
        body[data-theme="light"] .wf-mob-toast-body b { color: var(--ink) !important; }
        body[data-theme="light"] .wf-mob-toast-body span,
        body[data-theme="light"] .wf-mob-toast small { color: var(--muted) !important; }

        /* Frosted glass panels/cards across Schedules, Shifts, Reports, Settings, Calendar */
        body[data-theme="light"] .panel,
        body[data-theme="light"] .rw,
        body[data-theme="light"] .settings-view,
        body[data-theme="light"] .shift-card,
        body[data-theme="light"] .sc-card,
        body[data-theme="light"] .card,
        body[data-theme="light"] .kpi-card,
        body[data-theme="light"] .rp-card,
        body[data-theme="light"] .rep-card,
        body[data-theme="light"] .dm-card,
        body[data-theme="light"] .cal-shell,
        body[data-theme="light"] .cal-panel {
            background: rgba(255, 255, 255, 0.68) !important;
            backdrop-filter: blur(18px) !important;
            -webkit-backdrop-filter: blur(18px) !important;
            border: 1.5px solid #FFFFFF !important;
            box-shadow: 0 10px 28px rgba(30, 40, 70, 0.18) !important;
            color: var(--ink) !important;
        }
        body[data-theme="light"] .dm-card h3,
        body[data-theme="light"] .dm-card b,
        body[data-theme="light"] .dm-lbl,
        body[data-theme="light"] .rw .d,
        body[data-theme="light"] .rw span,
        body[data-theme="light"] .settings-title,
        body[data-theme="light"] .settings-sec h3,
        body[data-theme="light"] .schedule-grid-wrapper header h1 {
            color: var(--ink) !important;
        }
        body[data-theme="light"] .dm-empty,
        body[data-theme="light"] .dm-item,
        body[data-theme="light"] .dm-stat b,
        body[data-theme="light"] .settings-sec .d,
        body[data-theme="light"] .schedule-grid-wrapper header p,
        body[data-theme="light"] .rw .t {
            color: var(--muted) !important;
        }

        /* Global Inputs, Selects, Textareas & Pills */
        body[data-theme="light"] main input:not([type="checkbox"]):not([type="radio"]),
        body[data-theme="light"] main select,
        body[data-theme="light"] main textarea,
        body[data-theme="light"] .fld,
        body[data-theme="light"] .in,
        body[data-theme="light"] .sel {
            background: var(--soft) !important;
            color: var(--ink) !important;
            border: 1px solid rgba(18, 18, 18, 0.10) !important;
            box-shadow: none !important;
        }
        body[data-theme="light"] main input::placeholder,
        body[data-theme="light"] main textarea::placeholder {
            color: var(--muted) !important;
        }
        body[data-theme="light"] .settings-tab,
        body[data-theme="light"] .seg button,
        body[data-theme="light"] .btn-ghost,
        body[data-theme="light"] .bar .ar {
            background: var(--soft) !important;
            color: var(--ink) !important;
            border: 1px solid rgba(18, 18, 18, 0.08) !important;
        }
        body[data-theme="light"] .settings-tab.on,
        body[data-theme="light"] .seg button.on {
            background: var(--ink) !important;
            color: #FFFFFF !important;
            border-color: var(--ink) !important;
        }
        body[data-theme="light"] .rw:not(.off) > span:nth-child(3),
        body[data-theme="light"] .rw.off > span:nth-child(2) {
            background: var(--soft) !important;
            border: 1px solid rgba(18, 18, 18, 0.10) !important;
            color: var(--ink) !important;
        }
        body[data-theme="light"] .rw.off > span:nth-child(2) {
            color: var(--muted) !important;
        }
    </style>
    <script>
        /* Instant Page Prefetch: preloads next internal page on touch/hover for zero-delay navigation */
        (function () {
            var prefetched = new Set();
            function prefetch(el) {
                var a = el && el.closest ? el.closest('a[href]') : null;
                if (!a) return;
                var href = a.href;
                if (!href || prefetched.has(href) || a.target === '_blank' || a.hasAttribute('download')) return;
                if (href.indexOf(location.origin) !== 0) return;
                if (href.indexOf('logout') !== -1 || href.indexOf('#') !== -1) return;
                prefetched.add(href);
                var l = document.createElement('link');
                l.rel = 'prefetch';
                l.href = href;
                document.head.appendChild(l);
            }
            document.addEventListener('touchstart', function (e) { prefetch(e.target); }, { passive: true });
            document.addEventListener('mouseover', function (e) { prefetch(e.target); }, { passive: true });
        })();
    </script>
</body>
</html>
