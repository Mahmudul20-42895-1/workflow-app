<x-layouts.app>
    <x-slot:title>Dashboard &mdash; Work Timer</x-slot:title>

    @push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        .wtd-wrap {
            --bg1: #191811;
            --bg2: #2b2813;
            --glow: rgba(243,198,19,.16);
            --card: rgba(255,255,255,.07);
            --cb: rgba(255,255,255,.09);
            --c2: #2a281d;
            --ink: #f6f2df;
            --inv: #17181b;
            --dim: #aaa58c;
            --line: rgba(255,255,255,.15);
            --y: #f3c613;
            --y2: #ffe36e;
            --onY: #17181b;
            --dk: #0d0d0f;
            --dkt: #f5f3e8;
            --dkl: rgba(255,255,255,.12);
            --ease: cubic-bezier(.2,.7,.2,1);
            --sh: 0 1px 2px rgba(0,0,0,.4),0 18px 38px -16px rgba(0,0,0,.65);
            --sh2: 0 2px 4px rgba(0,0,0,.5),0 30px 56px -18px rgba(0,0,0,.8);
            --spot: rgba(243,198,19,.12);

            font-family: 'Outfit', system-ui, sans-serif;
            color: var(--ink);
            width: 100%;
            max-width: 100%;
            padding: 8px 0 40px;
        }

        .wtd-wrap * {
            box-sizing: border-box;
        }

        .wtd-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        /* ===== Notification Bell ===== */
        .wtd-notif-wrap {
            position: relative;
        }
        .wtd-notif-btn {
            position: relative;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.12);
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        .wtd-notif-btn:hover {
            background: rgba(255,255,255,0.1);
            color: #ffffff;
            border-color: rgba(255,255,255,0.25);
        }
        .wtd-notif-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            min-width: 16px;
            height: 16px;
            padding: 0 4px;
            border-radius: 999px;
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            border: 1.5px solid #0C121C;
        }
        .wtd-notif-badge[data-count="0"],
        .wtd-notif-badge.hidden { display: none; }

        .wtd-notif-drop {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 320px;
            background: rgba(24, 26, 32, 0.36);
            -webkit-backdrop-filter: blur(24px) saturate(210%);
            backdrop-filter: blur(24px) saturate(210%);
            border: 1px solid rgba(255, 255, 255, 0.20);
            border-radius: 22px;
            box-shadow: 0 16px 38px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.16);
            z-index: 999;
            overflow: hidden;
            display: none;
            animation: notifFadeIn 0.18s ease;
        }
        .wtd-notif-drop.open { display: block; }
        @keyframes notifFadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .wtd-notif-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px 10px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .wtd-notif-header span {
            font-size: 13px;
            font-weight: 700;
            color: #e2e8f0;
        }
        .wtd-notif-clear {
            font-size: 11px;
            color: #F5E498;
            background: none;
            border: none;
            cursor: pointer;
            font-weight: 600;
            opacity: 0.8;
            transition: opacity 0.15s;
        }
        .wtd-notif-clear:hover { opacity: 1; }

        /* ===== Top Capsule Search Bar (Pixel-Perfect to Screenshot) ===== */
        .wtd-search-wrap {
            display: none !important;
            position: relative;
            flex: 1;
            max-width: 460px;
            margin: 0 10px;
        }
        .wtd-search-wrap .ring {
            padding: 0;
            border-radius: 999px;
        }
        .wtd-search-wrap .sb {
            display: flex;
            align-items: center;
            gap: 12px;
            height: 44px;
            padding: 0 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            -webkit-backdrop-filter: blur(20px);
            backdrop-filter: blur(20px);
            box-shadow: none;
            transition: border-color .2s ease, background .2s ease;
        }
        .wtd-search-wrap .ring:focus-within .sb {
            border-color: rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: none;
        }
        .wtd-search-wrap .ic {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: #94a3b8;
            stroke-width: 2.2;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: stroke .2s;
            flex: none;
        }
        .wtd-search-wrap .ring:focus-within .ic {
            stroke: #cbd5e1;
        }
        .wtd-search-wrap input {
            flex: 1;
            min-width: 0;
            border: 0;
            outline: 0;
            background: none;
            font: 400 14px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #ffffff;
            letter-spacing: -0.01em;
        }
        .wtd-search-wrap input:focus,
        .wtd-search-wrap input:focus-visible {
            outline: none !important;
            box-shadow: none !important;
            border: none !important;
        }
        .wtd-search-wrap .ring,
        .wtd-search-wrap .ring:focus,
        .wtd-search-wrap .ring:focus-within,
        .wtd-search-wrap .sb,
        .wtd-search-wrap .sb:focus,
        .wtd-search-wrap .sb:focus-within {
            outline: none !important;
            --tw-ring-shadow: none !important;
            --tw-ring-offset-shadow: none !important;
            box-shadow: none !important;
        }
        .wtd-search-wrap input::placeholder {
            color: #64748b;
        }
        .wtd-search-wrap #x {
            display: none;
            border: 0;
            background: rgba(255, 255, 255, 0.16);
            color: #cbd5e1;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 11px;
            cursor: pointer;
            flex: none;
            align-items: center;
            justify-content: center;
            line-height: 1;
            padding: 0;
            transition: background .15s, color .15s;
        }
        .wtd-search-wrap #x:hover {
            background: rgba(255, 255, 255, 0.28);
            color: #ffffff;
        }
        .wtd-search-wrap .sb.has #x {
            display: flex;
        }
        .wtd-search-wrap .sb.has kbd {
            display: none;
        }
        .wtd-search-wrap kbd {
            font: 500 11px system-ui, sans-serif;
            color: #64748b;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 5px;
            padding: 1px 6px;
            background: rgba(255, 255, 255, 0.03);
        }
        .wtd-search-wrap .ring:focus-within kbd {
            opacity: 0;
        }

        /* Glassmorphism Results Card (Exact Match to Image) */
        .wtd-search-wrap .list {
            list-style: none;
            margin: 10px 0 0;
            padding: 8px 6px;
            background: rgba(20, 27, 44, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.15);
            -webkit-backdrop-filter: blur(28px);
            backdrop-filter: blur(28px);
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.65);
            display: none;
            overflow: hidden;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 1000;
        }
        .wtd-search-wrap .list.show {
            display: block;
            animation: drop .2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes drop {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .wtd-search-wrap .list li {
            padding: 9px 16px;
            border-radius: 12px;
            color: #94a3b8;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.15s, color 0.15s;
        }
        .wtd-search-wrap .list li:hover,
        .wtd-search-wrap .list li.on {
            background: rgba(255, 255, 255, 0.08);
            color: #f8fafc;
        }
        .wtd-search-wrap .list li .match-title {
            color: #cbd5e1;
            font-weight: 400;
        }
        .wtd-search-wrap .list li b {
            color: #ffffff;
            font-weight: 600;
        }
        .wtd-search-wrap .list .t {
            font-size: 12px;
            color: #64748b;
            margin-left: auto;
            font-weight: 400;
        }
        .wtd-search-wrap .empty {
            padding: 14px 16px;
            color: #64748b;
            font-size: 13.5px;
            text-align: center;
        }

        .wtd-notif-list { max-height: 280px; overflow-y: auto; }

        .wtd-notif-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            transition: background 0.15s;
        }
        .wtd-notif-item:hover { background: rgba(255,255,255,0.04); }
        .wtd-notif-item.unread { background: rgba(245,228,152,0.03); }
        .wtd-notif-item:last-child { border-bottom: none; }

        .wtd-notif-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(255,255,255,0.07);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #F5E498;
            flex-shrink: 0;
        }
        .wtd-notif-body { flex: 1; min-width: 0; }
        .wtd-notif-title {
            font-size: 12.5px;
            font-weight: 600;
            color: #e2e8f0;
            margin: 0 0 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .wtd-notif-sub {
            font-size: 11.5px;
            color: #64748b;
            margin: 0;
        }
        .wtd-notif-time {
            font-size: 10.5px;
            color: #475569;
            white-space: nowrap;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .wtd-notif-empty {
            padding: 28px 16px;
            text-align: center;
            color: #475569;
        }
        .wtd-notif-empty p { font-size: 13px; margin-top: 8px; }

        .wtd-top h1 {
            font-size: 55px;
            font-weight: 300;
            letter-spacing: -.02em;
            color: var(--ink);
            margin: 0;
        }

        .wtd-dl {
            font-size: 14px;
            color: var(--dim);
            margin-top: 4px;
        }

        /* ===== Live Flip Clock ===== */
        .wtd-clock {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .wtd-clock-seg {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
        }
        .wtd-clock-seg label {
            font-size: 9.5px;
            font-weight: 500;
            letter-spacing: .06em;
            color: #64748b;
            text-transform: uppercase;
        }
        .wtd-flip-pair {
            display: flex;
            gap: 2px;
        }
        .wtd-flip-digit {
            position: relative;
            width: 26px;
            height: 38px;
            background: rgba(255,255,255,0.035);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .wtd-flip-digit span {
            font-size: 21px;
            font-weight: 300;
            letter-spacing: -.02em;
            color: #e2e8f0;
            line-height: 1;
            will-change: transform, opacity;
            transition: none;
        }
        .wtd-flip-digit span.flip-out {
            animation: flipOut 0.18s ease-in forwards;
        }
        .wtd-flip-digit span.flip-in {
            animation: flipIn 0.18s ease-out forwards;
        }
        @keyframes flipOut {
            0%   { transform: translateY(0);    opacity: 1; }
            100% { transform: translateY(28px); opacity: 0; }
        }
        @keyframes flipIn {
            0%   { transform: translateY(-28px); opacity: 0; }
            100% { transform: translateY(0);     opacity: 1; }
        }
        /* Colon separator */
        .wtd-clock-colon {
            font-size: 20px;
            font-weight: 300;
            color: rgba(255,255,255,0.25);
            line-height: 1;
            margin-bottom: 14px;
            align-self: center;
        }

        .wtd-grid {
            display: grid;
            grid-template-columns: 1fr 1.05fr 1fr;
            gap: 24px;
            align-items: start;
        }

        .wtd-col {
            display: flex;
            flex-direction: column;
            gap: 24px;
            height: 100%;
        }
        .wtd-col > * {
            flex: none;
            width: 100%;
        }
        .wtd-col > *:last-child {
            flex: 1;
        }
        @media (max-width: 1180px) {
            .wtd-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 18px !important; }
        }
        /* Mobile-only Timer/Break switch, Schedule header & Profile Avatar helpers (hidden on desktop/tablet) */
        .wtd-mob-seg, .wtd-mob-title, .wtd-mob-see-sched, .wtd-mob-av-wrap { display: none; }
        .wtd-mob-head-row { display: contents; }

        .wtd-chrono { display: none; }
        @media (max-width: 767px), (max-height: 500px) and (pointer: coarse) {
            .wtd-wrap {
                --ink: #ffffff !important;
                --dim: rgba(255, 255, 255, 0.78) !important;
            }
            .wtd-wrap input::placeholder { color: rgba(255, 255, 255, 0.65) !important; }
            .wtd-wrap { display: flex !important; flex-direction: column !important; gap: 20px !important; padding: 0 !important; max-width: 100%; overflow-x: visible; }
            .wtd-top { display: flex !important; flex-direction: column !important; align-items: stretch !important; gap: 0 !important; margin: 0 !important; padding: 0 !important; }
            .wtd-mob-head-row {
                display: flex !important;
                align-items: center !important;
                gap: 12px !important;
                padding: calc(10px + env(safe-area-inset-top, 0px)) 0 18px !important;
                width: 100% !important;
            }
            .wtd-mob-head-row > div:first-child { flex: 1 !important; min-width: 0 !important; padding: 0 !important; text-align: left !important; }
            .wtd-top h1 { font-size: clamp(22px, 6.6vw, 27px) !important; line-height: 1.2 !important; text-wrap: balance; white-space: normal !important; overflow: visible !important; text-overflow: clip !important; margin: 0 !important; }
            .wtd-dl { font-size: 12px !important; color: var(--dim) !important; margin-top: 6px !important; margin-bottom: 0 !important; }
            .wtd-mob-av-wrap { display: none !important; }
            .wtd-mob-av-btn {
                width: 46px !important; height: 46px !important; min-width: 46px !important; min-height: 46px !important;
                border-radius: 50% !important; border: 0 !important; padding: 0 !important;
                background: #f5c816 !important; color: #1c1804 !important; font-weight: 700 !important; font-size: 18px !important;
                display: grid !important; place-items: center !important; overflow: hidden !important; cursor: pointer;
                touch-action: manipulation;
            }
            .wtd-mob-av-btn img { width: 100%; height: 100%; object-fit: cover; display: block; }
            .wtd-mob-av-drop {
                position: absolute !important; top: calc(100% + 9px) !important; right: 0 !important;
                width: 190px !important; border-radius: 18px !important;
                background: rgba(18, 25, 42, 0.92) !important;
                backdrop-filter: blur(18px) !important; -webkit-backdrop-filter: blur(18px) !important;
                border: 1px solid rgba(255, 255, 255, 0.12) !important;
                box-shadow: 0 18px 44px rgba(0, 0, 0, 0.55) !important;
                padding: 4px 0 !important; z-index: 95 !important;
                transform-origin: top right;
                opacity: 0; transform: scale(0.92); pointer-events: none;
                transition: opacity 300ms cubic-bezier(.32, .72, 0, 1), transform 300ms cubic-bezier(.32, .72, 0, 1);
            }
            .wtd-mob-av-drop.open { opacity: 1; transform: scale(1); pointer-events: auto; }
            .wtd-mob-av-item {
                display: flex !important; align-items: center !important; gap: 12px !important;
                width: 100% !important; min-height: 48px !important; padding: 0 16px !important;
                border: 0 !important; background: transparent !important; color: #f1f5f9 !important;
                font-size: 14.5px !important; font-weight: 500 !important; text-decoration: none !important;
                cursor: pointer; text-align: left !important;
            }
            .wtd-mob-av-item svg { width: 18px; height: 18px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; flex: none; }
            .wtd-mob-av-item.logout { color: #fda4af !important; }
            .wtd-mob-av-div { height: 1px; background: rgba(255, 255, 255, 0.1); margin: 0 12px; }
            .wtd-top > div:last-child { width: 100%; justify-content: center !important; }
            .wtd-top { position: relative !important; }
            .wtd-mob-head-row { padding-right: 46px !important; }
            .wtd-notif-wrap {
                display: flex !important;
                align-items: center !important;
                position: absolute !important;
                top: 10px !important;
                right: 0 !important;
                z-index: 90 !important;
            }
            .wtd-notif-btn {
                width: 38px !important; height: 38px !important; min-height: 38px !important;
                background: rgba(255,255,255,.14) !important;
                border: 1px solid rgba(255,255,255,.26) !important;
                color: #ffffff !important;
            }
            .wtd-notif-btn svg { width: 17px !important; height: 17px !important; }

            /* Mobile Full-Width Clock Card */
            .wtd-clock {
                display: flex !important;
                align-items: flex-start !important;
                justify-content: space-between !important;
                align-items: center !important;
                gap: 8px !important;
                width: 100% !important;
                background: linear-gradient(145deg, rgba(255,255,255,.20) 0%, rgba(255,255,255,.08) 100%) !important;
                -webkit-backdrop-filter: blur(10px) !important;
                backdrop-filter: blur(10px) !important;
                border: 1px solid rgba(255,255,255,.32) !important;
                box-shadow: 0 14px 28px -12px rgba(15,23,42,.35), inset 0 1px 1px rgba(255,255,255,.4) !important;
                border-radius: 26px !important;
                padding: 14px 12px 12px !important;
            }
            .wtd-clock-seg {
                flex: 1 1 0 !important;
                min-width: 0 !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                gap: 8px !important;
                perspective: 560px !important;
            }
            .wtd-clock-seg label {
                font-size: 11px !important;
                font-weight: 600 !important;
                color: #e5e7eb !important;
                text-align: center !important;
                letter-spacing: .12em !important;
                text-transform: uppercase !important;
            }
            .wtd-flip-pair {
                position: relative !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                width: 100% !important;
                gap: 1px !important;
                height: 92px !important;
                border-radius: 10px !important;
                background: linear-gradient(180deg, #282828 0%, #242424 49%, #1c1c1c 51%, #222222 100%) !important;
                border: 1px solid rgba(255,255,255,.06) !important;
                box-shadow: 0 6px 14px rgba(0,0,0,.6), inset 0 1px 0 rgba(255,255,255,.08) !important;
                padding: 0 4px !important;
                overflow: hidden !important;
            }
            .wtd-flip-pair::after {
                content: '' !important;
                position: absolute !important;
                left: 0 !important;
                right: 0 !important;
                top: 50% !important;
                height: 2px !important;
                margin-top: -1px !important;
                background: #050505 !important;
                box-shadow: 0 1px 0 rgba(255,255,255,.06) !important;
                z-index: 3 !important;
                pointer-events: none !important;
            }
            .wtd-flip-pair::before {
                content: '' !important;
                position: absolute !important;
                left: 0 !important;
                right: 0 !important;
                top: 50% !important;
                height: 12px !important;
                margin-top: -6px !important;
                border-left: 3px solid #444 !important;
                border-right: 3px solid #444 !important;
                z-index: 4 !important;
                pointer-events: none !important;
            }
            .wtd-flip-digit {
                flex: 0 1 auto !important;
                width: auto !important;
                min-width: 28px !important;
                height: 100% !important;
                border-radius: 0 !important;
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
                perspective: 320px !important;
            }
            .wtd-flip-digit::after { display: none !important; }
            .wtd-flip-digit span {
                font-size: 52px !important;
                font-weight: 700 !important;
                line-height: 1 !important;
                letter-spacing: -.03em !important;
                font-variant-numeric: tabular-nums !important;
                color: #ffffff !important;
                transform: scaleX(.84) scaleY(1.12);
                transform-origin: center center;
                backface-visibility: hidden;
                display: inline-block !important;
            }
            .wtd-flip-digit span.flip-out,
            .wtd-flip-digit span.flip-in {
                animation: none !important;
            }
            /* Real 3D Split-Flap Card Fold (Pixel-Exact, Zero-Glitch) */
            .wtd-flap-top,
            .wtd-flap-bot,
            .wtd-flap-static-bot {
                position: absolute !important;
                left: 0 !important;
                right: 0 !important;
                height: 50% !important;
                overflow: hidden !important;
                display: flex !important;
                justify-content: center !important;
                gap: 1px !important;
                padding: 0 4px !important;
                backface-visibility: hidden !important;
                pointer-events: none !important;
            }
            .wtd-flap-static-bot {
                bottom: 0 !important;
                align-items: flex-end !important;
                background: linear-gradient(180deg, #1c1c1c 0%, #222222 100%) !important;
                border-radius: 0 0 10px 10px !important;
                z-index: 1 !important;
            }
            .wtd-flap-top {
                top: 0 !important;
                align-items: flex-start !important;
                background: linear-gradient(180deg, #282828 0%, #242424 100%) !important;
                border-radius: 10px 10px 0 0 !important;
                transform-origin: 50% 100% !important;
                z-index: 2 !important;
                animation: flapTopFold 0.18s cubic-bezier(.45, .05, .55, .95) forwards !important;
            }
            .wtd-flap-bot {
                bottom: 0 !important;
                align-items: flex-end !important;
                background: linear-gradient(180deg, #1c1c1c 0%, #222222 100%) !important;
                border-radius: 0 0 10px 10px !important;
                transform-origin: 50% 0% !important;
                transform: rotateX(90deg);
                z-index: 2 !important;
                animation: flapBotUnfold 0.2s cubic-bezier(.22, .61, .36, 1) 0.17s forwards !important;
            }
            .wtd-flap-top i,
            .wtd-flap-bot i,
            .wtd-flap-static-bot i {
                font-style: normal !important;
                min-width: 28px !important;
                text-align: center !important;
                font-size: 52px !important;
                font-weight: 700 !important;
                line-height: 92px !important;
                letter-spacing: -.03em !important;
                font-variant-numeric: tabular-nums !important;
                color: #ffffff !important;
                transform: scaleX(.84) scaleY(1.12);
                display: inline-block !important;
            }
            @keyframes flapTopFold {
                0%   { transform: rotateX(0deg);   filter: brightness(1); }
                100% { transform: rotateX(-90deg); filter: brightness(.5); }
            }
            @keyframes flapBotUnfold {
                0%   { transform: rotateX(90deg);  filter: brightness(.55); }
                100% { transform: rotateX(0deg);   filter: brightness(1); }
            }
            .wtd-clock-colon {
                display: none !important;
            }

            /* Mobile Schedule ("Next Shift") Card */
            .wtd-desk-title { display: none !important; }
            .wtd-mob-title { display: inline !important; }
            .wtd-sched-hd {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: 8px !important;
                margin-bottom: 16px !important;
            }
            .wtd-sched-hd h2 { margin: 0 !important; }
            .wtd-mob-see-sched {
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                height: 36px !important;
                min-height: 36px !important;
                padding: 0 14px !important;
                border-radius: 999px !important;
                border: 1px solid rgba(255,255,255,.14) !important;
                background: rgba(255,255,255,.06) !important;
                color: #f7f3e4 !important;
                font-size: 12.5px !important;
                font-weight: 500 !important;
                text-decoration: none !important;
                white-space: nowrap !important;
                touch-action: manipulation;
            }
            .wtd-sched-card #days .wtd-day { display: none !important; }
            .wtd-sched-card #days .wtd-day.wtd-mob-next { display: flex !important; margin-bottom: 0 !important; }
            .wtd-grid { display: flex !important; flex-direction: column !important; gap: 20px !important; margin: 0 !important; }
            .wtd-col { display: contents !important; }
            .wtd-pf-wrapper { display: none !important; }
            .wtd-pf { height: 245px !important; min-height: 245px !important; border-radius: 24px !important; margin: 0 !important; }
            .wtd-pf img { object-fit: cover !important; object-position: 50% 18% !important; }
            .wtd-sched-card { order: 2 !important; min-height: auto !important; }

            /* Combined Timer / Break + All Mobile Cards: Fast iOS Liquid White Frosted Glass */
            .wtd-cd, .wtd-dk, .wtd-yc {
                width: 100% !important;
                margin: 0 !important;
                padding: 20px !important;
                border-radius: 28px !important;
                background: linear-gradient(145deg, rgba(255,255,255,.20) 0%, rgba(255,255,255,.08) 100%) !important;
                -webkit-backdrop-filter: blur(10px) !important;
                backdrop-filter: blur(10px) !important;
                border: 1px solid rgba(255,255,255,.32) !important;
                box-shadow: 0 14px 28px -12px rgba(15,23,42,.32), inset 0 1px 1px rgba(255,255,255,.4) !important;
            }
            .wtd-hd { margin-bottom: 16px !important; }
            .wtd-tl, #mw, .wtd-sched-card #days { gap: 12px !important; }
            .wtd-timer-card, .wtd-break-card {
                order: 3 !important;
                width: 100% !important;
                height: 525px !important;
                min-height: 525px !important;
                max-height: 525px !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: space-between !important;
                background: linear-gradient(145deg, rgba(255,255,255,.22) 0%, rgba(255,255,255,.08) 100%) !important;
                -webkit-backdrop-filter: blur(12px) !important;
                backdrop-filter: blur(12px) !important;
                border: 1px solid rgba(255,255,255,.34) !important;
                box-shadow: 0 14px 30px -12px rgba(15,23,42,.34), inset 0 1px 1px rgba(255,255,255,.42) !important;
                padding: 18px 18px 20px !important;
                border-radius: 28px !important;
                position: relative;
                overflow: hidden;
            }
            .wtd-timer-card h2, .wtd-break-card h2 { display: none !important; }
            .wtd-grid[data-mob-tab="timer"] .wtd-break-card { display: none !important; }
            .wtd-grid[data-mob-tab="break"] .wtd-timer-card { display: none !important; }

            .wtd-mob-seg {
                display: flex !important;
                width: 100% !important;
                gap: 6px !important;
                padding: 4px !important;
                border-radius: 999px !important;
                background: rgba(255,255,255,.14) !important;
                border: 1px solid rgba(255,255,255,.26) !important;
                margin-bottom: 20px !important;
            }
            .wtd-mob-seg button {
                flex: 1 1 0 !important;
                height: 38px !important;
                min-height: 38px !important;
                border: 0 !important;
                border-radius: 999px !important;
                background: transparent !important;
                color: rgba(255,255,255,.82) !important;
                font: 500 14px 'Outfit', sans-serif !important;
                cursor: pointer;
                touch-action: manipulation;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                padding: 0 12px !important;
                transition: all .22s ease !important;
            }
            .wtd-mob-seg button.is-active {
                background: #ffffff !important;
                color: #0f172a !important;
                font-weight: 600 !important;
                box-shadow: 0 6px 18px -6px rgba(15,23,42,.35) !important;
            }

            .wtd-break-card .wtd-mob-seg { order: 1 !important; margin-bottom: 0 !important; }
            .wtd-break-card .wtd-brow { order: 2 !important; display: flex !important; flex-direction: column !important; align-items: center !important; margin: 0 !important; }
            .wtd-break-card .wtd-brow > div:last-child { display: none !important; }
            .wtd-break-card .wtd-bhead { order: 3 !important; width: 100% !important; margin: 0 !important; }
            .wtd-break-card .wtd-pres { display: grid !important; grid-template-columns: repeat(3, 1fr) !important; width: 100% !important; gap: 8px !important; }
            .wtd-break-card .wtd-pre {
                height: 54px !important;
                min-height: 54px !important;
                padding: 0 8px !important;
                border-radius: 18px !important;
                background: rgba(255,255,255,.14) !important;
                border: 1px solid rgba(255,255,255,.26) !important;
                color: #f8fafc !important;
                font-size: 13.5px !important;
                font-weight: 600 !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                transition: all .2s ease !important;
            }
            .wtd-break-card .wtd-pre[aria-pressed="true"] {
                background: rgba(243,198,19,.20) !important;
                border-color: rgba(243,198,19,.62) !important;
                color: #ffe36e !important;
            }
            .wtd-ctl { display: flex !important; justify-content: center !important; align-items: center !important; gap: 8px !important; }
            .wtd-ctl button { height: 44px !important; min-height: 44px !important; min-width: 100px !important; padding: 0 18px !important; }

            .wtd-todo-card { order: 5 !important; height: auto !important; max-height: none !important; overflow: visible !important; }
            .wtd-work-card { order: 6 !important; height: auto !important; max-height: none !important; overflow: visible !important; }
            .wtd-att-card { order: 7 !important; min-height: auto !important; }
            .wtd-timer-card .wtd-rg, .wtd-brow .wtd-rg {
                width: 248px !important;
                height: 248px !important;
                margin: 4px auto 20px !important;
                border-radius: 50% !important;
                background: radial-gradient(circle at 50% 45%, #16181c 0%, #0d0e11 72%, #08090b 100%) !important;
                box-shadow: 0 18px 38px -12px rgba(0,0,0,.78), inset 0 0 0 1px rgba(255,255,255,.06) !important;
                position: relative !important;
                overflow: hidden !important;
            }
            .wtd-timer-card .wtd-rg > svg:not(.wtd-chrono-svg),
            .wtd-brow .wtd-rg > svg:not(.wtd-chrono-svg),
            .wtd-timer-card .wtd-tm,
            .wtd-brow .wtd-tm {
                display: none !important;
            }
            .wtd-chrono {
                display: flex !important;
                position: absolute !important;
                inset: 0 !important;
                align-items: center !important;
                justify-content: center !important;
                pointer-events: none !important;
            }
            .wtd-chrono-svg {
                position: absolute !important;
                inset: 0 !important;
                width: 100% !important;
                height: 100% !important;
                transform: rotate(-90deg) !important;
            }
            .ch-track {
                fill: none !important;
                stroke: rgba(255,255,255,.09) !important;
                stroke-width: 3.5 !important;
            }
            .ch-prog {
                fill: none !important;
                stroke: rgba(255,255,255,.35) !important;
                stroke-width: 4 !important;
                stroke-linecap: round !important;
                transition: stroke-dashoffset .9s linear, stroke .25s ease !important;
            }
            .wtd-rg[aria-pressed="true"] .ch-prog {
                stroke: #3b82f6 !important;
                filter: drop-shadow(0 0 6px rgba(59,130,246,.75)) !important;
            }
            .ch-dash {
                fill: none !important;
                stroke: rgba(255,255,255,.14) !important;
                stroke-width: 1 !important;
                stroke-dasharray: 2 4 !important;
                transform-origin: 120px 120px !important;
            }
            .wtd-rg[aria-pressed="true"] .ch-dash {
                stroke: rgba(147,197,253,.35) !important;
                animation: chDashSpin 28s linear infinite !important;
            }
            .wtd-rg[aria-pressed="true"] .ch-pill .ch-dot {
                animation: chDotPulse 1.4s ease-in-out infinite !important;
            }
            @keyframes chDashSpin {
                from { transform: rotate(0deg); }
                to   { transform: rotate(360deg); }
            }
            @keyframes chDotPulse {
                0%, 100% { opacity: 1; transform: scale(1); }
                50%      { opacity: .45; transform: scale(.78); }
            }
            .wtd-chrono-in {
                position: relative !important;
                z-index: 2 !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 12px !important;
                margin-top: -6px !important;
            }
            .ch-pill {
                display: inline-flex !important;
                align-items: center !important;
                gap: 6px !important;
                padding: 4px 12px !important;
                border-radius: 999px !important;
                background: rgba(255,255,255,.04) !important;
                border: 1px solid rgba(255,255,255,.16) !important;
            }
            .ch-pill .ch-dot {
                width: 6px !important;
                height: 6px !important;
                border-radius: 50% !important;
                background: #6b7280 !important;
                display: inline-block !important;
            }
            .ch-pill em {
                font-style: normal !important;
                font-size: 9.5px !important;
                font-weight: 700 !important;
                letter-spacing: .16em !important;
                color: #9ca3af !important;
            }
            .wtd-rg[aria-pressed="true"] .ch-pill {
                border-color: rgba(59,130,246,.45) !important;
                background: rgba(59,130,246,.12) !important;
            }
            .wtd-rg[aria-pressed="true"] .ch-pill .ch-dot {
                background: #3b82f6 !important;
                box-shadow: 0 0 8px #3b82f6 !important;
            }
            .wtd-rg[aria-pressed="true"] .ch-pill em {
                color: #93c5fd !important;
            }
            .ch-digits {
                display: flex !important;
                align-items: flex-start !important;
                justify-content: center !important;
                gap: 4px !important;
            }
            .ch-u {
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                gap: 4px !important;
            }
            .ch-u strong {
                font-family: ui-monospace, 'SF Mono', 'JetBrains Mono', 'Outfit', monospace !important;
                font-size: 32px !important;
                font-weight: 700 !important;
                line-height: 1 !important;
                letter-spacing: -.02em !important;
                font-variant-numeric: tabular-nums !important;
                color: #ffffff !important;
            }
            .ch-u small {
                font-size: 8.5px !important;
                font-weight: 700 !important;
                letter-spacing: .14em !important;
                color: #6b7280 !important;
            }
            .ch-u.ch-sec strong {
                color: #3b82f6 !important;
            }
            .ch-u.ch-sec small {
                color: #2563eb !important;
            }
            .ch-col {
                font-size: 24px !important;
                font-weight: 700 !important;
                line-height: 30px !important;
                color: rgba(255,255,255,.26) !important;
            }
            .wtd-cd, .wtd-dk, .wtd-yc, .wtd-clock,
            .wtd-cd:hover, .wtd-dk:hover, .wtd-yc:hover, .wtd-clock:hover,
            .wtd-cd:active, .wtd-dk:active, .wtd-yc:active, .wtd-clock:active,
            .wtd-timer-card .wtd-rg:hover, .wtd-brow .wtd-rg:hover,
            .wtd-timer-card .wtd-rg:active, .wtd-brow .wtd-rg:active {
                transform: none !important;
            }
            .wtd-timer-card .wtd-tm b {
                font-size: 36px !important;
                font-weight: 600 !important;
                letter-spacing: -.02em !important;
                font-variant-numeric: tabular-nums !important;
                color: #f8fafc !important;
            }
            .wtd-brow .wtd-tm b {
                font-size: 34px !important;
                font-weight: 600 !important;
                letter-spacing: -.02em !important;
                font-variant-numeric: tabular-nums !important;
                color: #f8fafc !important;
            }
            .wtd-timer-card .wtd-tm span, .wtd-brow .wtd-tm span {
                display: inline-block !important;
                margin-top: 6px !important;
                padding: 3px 10px !important;
                border-radius: 999px !important;
                background: rgba(255,255,255,.07) !important;
                border: 1px solid rgba(255,255,255,.08) !important;
                color: #cbd5e1 !important;
                font-size: 10.5px !important;
                font-weight: 500 !important;
                letter-spacing: .08em !important;
                text-transform: uppercase !important;
            }
            .wtd-break-card .wtd-st {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8px !important;
                padding-top: 0 !important;
                margin-top: 0 !important;
                border-top: none !important;
            }
            .wtd-break-card .wtd-st > div {
                background: rgba(255,255,255,.14) !important;
                border: 1px solid rgba(255,255,255,.26) !important;
                border-radius: 18px !important;
                padding: 11px 6px !important;
                text-align: center !important;
                font-size: 10.5px !important;
                color: rgba(255,255,255,.84) !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                gap: 4px !important;
            }
            .wtd-break-card .wtd-st > div b {
                font-size: 13.5px !important;
                font-weight: 600 !important;
                color: #f8fafc !important;
                font-variant-numeric: tabular-nums !important;
            }
            .wtd-break-card .wtd-note { display: none !important; }
            .wtd-timer-card .wtd-st {
                display: grid !important;
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 8px !important;
                padding-top: 0 !important;
                margin-top: 0 !important;
                border-top: none !important;
            }
            .wtd-timer-card .wtd-st > div {
                background: rgba(255,255,255,.14) !important;
                border: 1px solid rgba(255,255,255,.26) !important;
                border-radius: 18px !important;
                padding: 11px 6px !important;
                text-align: center !important;
                font-size: 10.5px !important;
                color: rgba(255,255,255,.84) !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                gap: 4px !important;
            }
            .wtd-timer-card .wtd-st > div b {
                font-size: 13.5px !important;
                font-weight: 600 !important;
                color: #f8fafc !important;
                font-variant-numeric: tabular-nums !important;
            }
            .wtd-day { padding: 10px !important; gap: 10px !important; border-radius: 18px !important; }
            .wtd-dt { width: 46px !important; height: 46px !important; border-radius: 13px !important; }

            /* Consistent input & button sizes on mobile */
            .wtd-wrap input, .wtd-wrap select, .wtd-wrap textarea { font-size: 16px !important; height: 44px !important; min-height: 44px !important; }
            .wtd-wrap button { min-height: 40px; touch-action: manipulation; }
            .wtd-add .wtd-btn, .wtd-wadd .wtd-btn {
                height: 44px !important;
                min-height: 44px !important;
                padding: 0 18px !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            .wtd-ed, .wtd-del, .mwb.ic {
                width: 40px !important;
                height: 40px !important;
                min-width: 40px !important;
                min-height: 40px !important;
                padding: 0 !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            /* To-Do mobile row & true-circle check button with 40x40 tap target */
            .wtd-td { display: flex !important; align-items: center !important; gap: 8px !important; }
            .wtd-ti { width: 32px !important; height: 32px !important; min-width: 32px !important; min-height: 32px !important; border-radius: 50% !important; flex: 0 0 32px !important; }
            .wtd-tt { flex: 1 !important; min-width: 0 !important; overflow-wrap: anywhere !important; word-break: break-word !important; }
            .wtd-foc { height: 32px !important; min-height: 32px !important; padding: 0 12px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; }
            .wtd-td .wtd-ed, .wtd-td .wtd-del { width: 32px !important; height: 32px !important; min-width: 32px !important; min-height: 32px !important; flex: 0 0 32px !important; padding: 0 !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; }
            .wtd-ck {
                position: relative !important;
                width: 28px !important;
                height: 28px !important;
                min-width: 28px !important;
                min-height: 28px !important;
                padding: 0 !important;
                border-radius: 50% !important;
                flex: 0 0 28px !important;
            }
            .wtd-ck::after {
                content: "" !important;
                position: absolute !important;
                inset: -6px !important;
                background: transparent !important;
            }

            /* Attendance mobile arrows & true-circle calendar days */
            .wtd-mnb { width: 36px !important; height: 36px !important; min-width: 36px !important; min-height: 36px !important; }
            .wtd-cal { display: grid !important; grid-template-columns: repeat(7, minmax(0, 1fr)) !important; gap: 8px 4px !important; justify-items: center !important; align-items: center !important; }
            .wtd-cal .c { width: 36px !important; height: 36px !important; max-width: 36px !important; max-height: 36px !important; aspect-ratio: 1 / 1 !important; border-radius: 50% !important; display: grid !important; place-content: center !important; }

            .wtd-wadd { flex-wrap: nowrap !important; gap: 8px !important; }
            .wtd-yc #wm { flex: 0 0 68px !important; width: 68px !important; }
        }

        /* Specific card layouts - natural heights so each card only grows with its own content */
        .wtd-timer-card {
            display: flex;
            flex-direction: column;
            min-height: 570px;
            justify-content: space-between;
        }
        .wtd-timer-card .wtd-rg {
            margin: 10px auto 20px;
            width: min(100%, 330px);
        }
        .wtd-timer-card .wtd-ctl {
            margin-bottom: 20px;
            justify-content: center;
        }
        /* Clickable Circular Ring Button (Timer & Break) */
        .wtd-rg-btn {
            cursor: pointer;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
            border-radius: 50%;
            transition: transform .18s cubic-bezier(.22, 1, .36, 1), filter .25s ease;
        }
        .wtd-rg-btn:hover:not(.is-off) {
            transform: scale(1.02);
        }
        .wtd-rg-btn:active:not(.is-off) {
            transform: scale(.96);
        }
        .wtd-rg-btn.is-off {
            cursor: not-allowed;
            opacity: .65;
        }
        .wtd-timer-card .wtd-st {
            padding-top: 18px;
        }
        .wtd-timer-card .wtd-tb {
            margin-top: 18px;
            padding-top: 18px;
        }

        .wtd-break-card {
            display: flex;
            flex-direction: column;
            min-height: 250px;
            justify-content: space-between;
        }

        .wtd-todo-card {
            display: flex;
            flex-direction: column;
            height: 340px;
            max-height: 340px;
            overflow: hidden;
        }
        .wtd-todo-card #tl,
        .wtd-work-card #mw {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.16) transparent;
            padding-right: 4px;
        }
        .wtd-todo-card #tl::-webkit-scrollbar,
        .wtd-work-card #mw::-webkit-scrollbar {
            width: 5px;
        }
        .wtd-todo-card #tl::-webkit-scrollbar-track,
        .wtd-work-card #mw::-webkit-scrollbar-track {
            background: transparent;
        }
        .wtd-todo-card #tl::-webkit-scrollbar-thumb,
        .wtd-work-card #mw::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.16);
            border-radius: 99px;
        }
        .wtd-todo-card #tl::-webkit-scrollbar-thumb:hover,
        .wtd-work-card #mw::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,.32);
        }
        .wtd-work-card {
            display: flex;
            flex-direction: column;
            height: 290px;
            max-height: 290px;
            overflow: hidden;
        }
        .wtd-att-card {
            display: flex;
            flex-direction: column;
            min-height: 380px;
            justify-content: space-between;
        }
        .wtd-sched-card {
            display: flex;
            flex-direction: column;
            min-height: 480px;
        }
        .wtd-sched-card #days {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .wtd-hours-card {
            display: flex;
            flex-direction: column;
        }

        .wtd-cd, .wtd-dk, .wtd-yc {
            box-shadow: var(--sh);
            transition: transform .45s var(--ease), box-shadow .45s var(--ease);
        }
        @media(hover:hover) {
            .wtd-cd:hover, .wtd-dk:hover, .wtd-yc:hover {
                transform: translateY(-4px);
                box-shadow: var(--sh2);
            }
        }

        .wtd-cd {
            background: var(--card);
            /* Removed backdrop-filter to prevent Chromium vertical seam glitch when sidebar expands */
            background-image: linear-gradient(180deg, rgba(255,255,255,.14), rgba(255,255,255,0) 45%);
            border: 1px solid var(--cb);
            border-radius: 28px;
            padding: 28px;
        }

        .wtd-cd h2, .wtd-dk h2, .wtd-yc h2 {
            font-size: 18px;
            font-weight: 500;
            letter-spacing: -.01em;
            margin: 0 0 16px;
        }

        .wtd-sub {
            font-size: 13px;
            color: var(--dim);
            margin: 4px 0 0;
        }

        .wtd-hd {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }
        .wtd-hd h2 {
            margin: 0;
        }
        .wtd-hd .big {
            font-size: 28px;
            font-weight: 300;
            letter-spacing: -.02em;
            line-height: 1;
        }

        /* Profile Card Wrapper & Styles */
        .wtd-pf-wrapper {
            position: relative;
            border-radius: 28px;
            transition: transform .3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: var(--sh);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }
        @media(hover:hover) {
            .wtd-pf-wrapper:hover {
                transform: translate3d(0, -8px, 0);
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.5), 0 35px 65px -15px rgba(0, 0, 0, 0.85);
            }
        }
        .wtd-pf {
            position: relative;
            isolation: isolate;
            border-radius: 28px;
            min-height: 500px;
            overflow: hidden;
            background: linear-gradient(165deg, var(--y2), #f0a35e);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 26px;
            cursor: pointer;
            outline: none;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }
        .wtd-pf:focus-visible {
            outline: 2px solid #F5E498;
            outline-offset: 3px;
        }
        .wtd-pf::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            background: radial-gradient(ellipse 50% 85% at 50% 40%, transparent 35%, rgba(0,0,0,.4) 100%);
            -webkit-mask-image: radial-gradient(ellipse 50% 85% at 50% 40%, transparent 35%, #000 100%);
            mask-image: radial-gradient(ellipse 50% 85% at 50% 40%, transparent 35%, #000 100%);
            pointer-events: none;
        }
        .wtd-pf::after {
            content: "";
            position: absolute;
            inset: auto 0 0 0;
            height: 60%;
            z-index: 1;
            background: linear-gradient(transparent, rgba(0,0,0,.68));
            -webkit-mask-image: radial-gradient(ellipse 110% 100% at 50% 100%, #000 60%, transparent 100%);
            mask-image: radial-gradient(ellipse 110% 100% at 50% 100%, #000 60%, transparent 100%);
            pointer-events: none;
        }
        .wtd-ph {
            position: absolute;
            inset: 0;
            z-index: 0;
            background-size: cover;
            background-position: center 20%;
        }
        .wtd-ph svg, .wtd-ph img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border: 0;
        }
        .wtd-pfb {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 10px;
        }
        .wtd-pn {
            min-width: 0;
            color: #fff;
            text-shadow: 0 1px 3px rgba(0,0,0,.5), 0 2px 14px rgba(0,0,0,.45);
        }
        .wtd-pn b {
            display: block;
            font-size: 22px;
            font-weight: 500;
            letter-spacing: -.01em;
            overflow-wrap: anywhere;
        }
        .wtd-pn span {
            font-size: 13px;
            opacity: .85;
            font-style: italic;
            overflow-wrap: anywhere;
        }
        .wtd-pfm {
            position: absolute;
            inset: 0;
            z-index: 3;
            background: var(--c2);
            color: var(--ink);
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            justify-content: center;
        }
        .wtd-pfm[hidden] {
            display: none;
        }
        .wtd-pfm h2 {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 4px;
        }
        .wtd-pfm input[type=text] {
            background: var(--bg1);
            color: var(--ink);
            border: 1px solid var(--line);
        }

        /* Days list */
        .wtd-day {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            border: 0;
            text-align: left;
            background: var(--c2);
            border-radius: 20px;
            padding: 13px 18px 13px 14px;
            margin-bottom: 10px;
            color: var(--ink);
            font: inherit;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(80,60,0,.07);
            transition: transform .25s var(--ease), box-shadow .25s, background .2s;
        }
        .wtd-day:hover {
            transform: translateX(3px);
        }
        .wtd-day[aria-pressed=true] {
            background: var(--y);
            color: var(--onY);
            box-shadow: 0 8px 18px -12px rgba(160,120,0,.5);
        }
        .wtd-dt {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: var(--bg1);
            display: grid;
            place-content: center;
            text-align: center;
            font-size: 11px;
            line-height: 1.15;
            color: var(--dim);
            flex: none;
        }
        .wtd-dt b {
            font-size: 18px;
            font-weight: 600;
            color: var(--ink);
        }
        .wtd-day[aria-pressed=true] .wtd-dt {
            background: rgba(255,255,255,.55);
        }
        .wtd-day[aria-pressed=true] :is(.wtd-dt, .wtd-dt b, .wtd-dm span) {
            color: var(--onY);
        }
        .wtd-dm {
            flex: 1;
            font-size: 14px;
            font-weight: 500;
        }
        .wtd-dm span {
            display: block;
            font-size: 12px;
            color: var(--dim);
            font-weight: 400;
        }
        .wtd-tag {
            font-size: 11px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 99px;
            border: 1px solid currentColor;
            opacity: .8;
        }
        .wtd-tag.o {
            border-style: dashed;
        }

        /* Schedule status button with smooth animation */
        .wtd-tag-btn {
            font-size: 11px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 99px;
            cursor: pointer;
            border: 1.5px solid transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: inherit;
            line-height: 1.2;
            letter-spacing: .01em;
            white-space: nowrap;
            user-select: none;
            flex: none;
            box-shadow: 0 1px 3px rgba(0,0,0,.15);
            transition: background .2s cubic-bezier(0.16, 1, 0.3, 1), border-color .2s cubic-bezier(0.16, 1, 0.3, 1), color .2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .2s ease, transform .15s ease;
        }
        .wtd-tag-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.1);
        }
        .wtd-tag-btn:active {
            transform: scale(0.95);
        }
        .wtd-tag-btn.tag-working {
            background: rgba(255,255,255,.08);
            color: var(--ink);
            border-color: rgba(255,255,255,.2);
        }
        .wtd-day[aria-pressed=true] .wtd-tag-btn.tag-working {
            background: rgba(23,24,27,.12);
            color: var(--onY);
            border-color: rgba(23,24,27,.3);
        }
        .wtd-tag-btn.tag-ontime {
            background: #1b232f;
            color: #ffffff;
            border-color: rgba(255,255,255,.2);
            box-shadow: 0 2px 8px rgba(0,0,0,.25);
        }
        .wtd-day[aria-pressed=true] .wtd-tag-btn.tag-ontime {
            background: #1b232f;
            color: #ffffff;
            border-color: rgba(27,35,47,.45);
            box-shadow: 0 2px 8px rgba(27,35,47,.35);
        }
        .wtd-tag-btn.tag-late {
            background: #B94C2A;
            color: #ffffff;
            border-color: #9e3f22;
            box-shadow: 0 2px 8px rgba(185,76,42,.35);
            font-weight: 600;
        }
        .wtd-day[aria-pressed=true] .wtd-tag-btn.tag-late {
            background: #B94C2A;
            color: #ffffff;
            border-color: #9e3f22;
            box-shadow: 0 2px 8px rgba(185,76,42,.4);
        }
        .wtd-tag-btn.tag-off {
            background: transparent;
            color: var(--dim);
            border: 1px dashed currentColor;
            cursor: default;
            opacity: .7;
        }
        .wtd-tag-btn.tag-upcoming {
            cursor: default;
            opacity: .65;
            box-shadow: none;
            pointer-events: none;
        }
        .wtd-tag-btn.tag-upcoming:hover {
            transform: none;
            filter: none;
        }
        @keyframes tagShift {
            0% {
                transform: translateY(2px) scale(0.97);
                opacity: 0.7;
            }
            100% {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }
        .wtd-tag-shift {
            animation: tagShift .18s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Weekly hours bar chart */
        .wtd-wk {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            height: 158px;
            gap: 4px;
        }
        .wtd-wb {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            height: 100%;
            border: 0;
            background: none;
            color: var(--dim);
            font: 500 12px 'Outfit', sans-serif;
            cursor: pointer;
        }
        .wtd-wb i {
            width: 8px;
            border-radius: 99px;
            background: var(--ink);
            display: block;
            transition: all .3s;
            transform-origin: bottom;
        }
        .wtd-wb:hover i {
            transform: scaleY(1.05);
        }
        .wtd-wb.off i {
            background: var(--line);
        }
        .wtd-wb[aria-pressed=true] i {
            width: 18px;
            background: var(--y);
        }
        .wtd-wb[aria-pressed=true] {
            color: var(--ink);
        }
        .wtd-wb em {
            font-style: normal;
            font-size: 11px;
            font-weight: 600;
            background: var(--y);
            color: var(--onY);
            border-radius: 99px;
            padding: 2px 9px;
        }

        /* Timer dial ring */
        .wtd-rg {
            position: relative;
            width: min(100%, 330px);
            aspect-ratio: 1;
            margin: 6px auto 20px;
            flex: none;
            border-radius: 50%;
        }
        .wtd-rg svg {
            width: 100%;
            height: 100%;
            display: block;
            transform-origin: center center;
        }

        .wtd-ticks line {
            stroke: var(--line);
            stroke-width: 3.5;
            stroke-linecap: round;
            stroke-dasharray: 20 0;
            transition: stroke 0.2s ease;
        }
        .wtd-rw .on { 
            stroke: var(--y); 
        }
        .wtd-rb .on { 
            stroke: var(--ink); 
        }

        /* Color definitions per ring */
        .wtd-rw { --c: var(--y); --ws: 133ms; }
        .wtd-rb { --c: #f59e0b; --ws: 200ms; }

        /* Animation: while .rg.live is present, every tick that does NOT have .on plays cellFill */
        .rg.live .wtd-ticks line:not(.on) {
            animation: cellFill 8s linear infinite !important;
            animation-delay: calc(var(--i) * var(--ws, 133ms)) !important;
        }

        @keyframes cellFill {
            0% { stroke-dasharray: 0 20; stroke: var(--c); }
            6%, 12% { stroke-dasharray: 20 0; stroke: var(--c); }
            22%, 100% { stroke-dasharray: 20 0; stroke: var(--line); }
        }

        .wtd-tm {
            position: absolute;
            inset: 0;
            display: grid;
            place-content: center;
            text-align: center;
        }
        .wtd-tm b {
            font-size: 44px;
            font-weight: 300;
            letter-spacing: -.02em;
            font-variant-numeric: tabular-nums;
            color: var(--ink);
        }
        .wtd-tm span {
            font-size: 13px;
            color: var(--dim);
        }

        /* Buttons & Controls */
        .wtd-ctl {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .wtd-btn {
            border: 0;
            border-radius: 99px;
            padding: 12px 24px;
            font: 500 14px 'Outfit', sans-serif;
            cursor: pointer;
            background: var(--ink);
            color: var(--inv);
            box-shadow: none;
            transition: transform .2s var(--ease), background .2s, filter .2s;
        }
        .wtd-btn:hover:not(:disabled) {
            transform: translateY(-1px);
            filter: brightness(1.08);
            box-shadow: none;
        }
        .wtd-btn:active:not(:disabled) {
            transform: scale(.97);
        }
        .wtd-btn.g {
            background: transparent;
            color: var(--ink);
            border: 1px solid var(--line);
            box-shadow: none;
        }
        .wtd-btn:disabled {
            opacity: .4;
            cursor: default;
        }

        .wtd-st {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            border-top: 1px solid var(--line);
            padding-top: 14px;
            text-align: center;
            font-size: 12px;
            color: var(--dim);
        }
        .wtd-st b {
            display: block;
            font-size: 18px;
            font-weight: 500;
            color: var(--ink);
            margin-top: 2px;
            font-variant-numeric: tabular-nums;
        }

        /* Progress bars */
        .wtd-tb {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid var(--line);
        }
        .wtd-bars {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            min-width: 0;
        }
        .wtd-bl {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--dim);
            margin-bottom: 7px;
        }
        .wtd-bl b {
            color: var(--ink);
            font-weight: 500;
        }
        .wtd-trk {
            height: 12px;
            border-radius: 99px;
            background: var(--line);
            overflow: hidden;
        }
        .wtd-trk i {
            display: block;
            height: 100%;
            width: 0;
            border-radius: 99px;
            transition: width .4s;
        }
        .wtd-trk.k i { background: var(--ink); }
        .wtd-trk.y i { background: var(--y); }
        .wtd-trk.s i { background: repeating-linear-gradient(135deg, var(--ink) 0 3px, transparent 3px 7px); }

        /* Break timer section */
        .wtd-bhead {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .wtd-bhead h2 {
            margin: 0 !important;
        }
        .wtd-pres {
            display: flex;
            gap: 6px;
            margin-bottom: 0;
            flex-wrap: wrap;
        }
        .wtd-pre {
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .03);
            color: var(--ink);
            border-radius: 99px;
            padding: 5px 13px;
            font: 500 12.5px 'Outfit', sans-serif;
            cursor: pointer;
            transition: background-color .2s ease, color .2s ease, border-color .2s ease, transform .15s ease;
        }
        .wtd-pre:active {
            transform: scale(.95);
        }
        .wtd-pre[aria-pressed=true] {
            background: var(--ink);
            color: var(--inv);
            border-color: var(--ink);
        }
        .wtd-brow {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
        }
        .wtd-brow .wtd-rg {
            width: 205px;
            margin: 4px auto 0;
        }
        .wtd-brow .wtd-tm b {
            font-size: 38px;
        }
        .wtd-brow > div:last-child {
            width: 100%;
        }
        .wtd-brow .wtd-st {
            grid-template-columns: repeat(2, 1fr);
            border-top: 1px solid var(--line);
            padding-top: 16px;
            text-align: center;
        }
        .wtd-note {
            font-size: 12.5px;
            color: var(--dim);
            margin-top: 10px;
            min-height: 16px;
            text-align: center;
        }

        /* Dark Card Style (To-do, Attendance) */
        .wtd-dk {
            background: var(--dk);
            color: var(--dkt);
            border-radius: 28px;
            padding: 28px;
            border: 1px solid var(--dkl);
        }
        .wtd-dk .wtd-sub {
            color: rgba(245,243,232,.6);
        }
        .wtd-add {
            display: flex;
            gap: 8px;
            margin-bottom: 10px;
        }
        .wtd-in {
            flex: 1;
            min-width: 0;
            border: 1px solid var(--dkl);
            background: rgba(255,255,255,.07);
            color: var(--dkt);
            border-radius: 99px;
            padding: 11px 16px;
            font: 400 14px 'Outfit', sans-serif;
            outline: none;
        }
        .wtd-in:focus {
            border-color: var(--y);
        }
        .wtd-add .wtd-btn {
            background: var(--y);
            color: var(--onY);
            padding: 11px 20px;
            box-shadow: none;
        }

        .wtd-tl {
            display: flex;
            flex-direction: column;
        }
        .wtd-empty {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 8px 0 0;
            color: rgba(245,243,232,.5);
            font-size: 13px;
            text-align: center;
            border: 1px dashed rgba(255,255,255,.14);
            border-radius: 16px;
            padding: 18px 16px;
        }
        .wtd-td {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 0;
            border-top: 1px solid var(--dkl);
        }
        .wtd-ti {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,.1);
            display: grid;
            place-content: center;
            font-size: 14px;
            font-weight: 600;
            flex: none;
        }
        .wtd-tt {
            flex: 1;
            min-width: 0;
            font-size: 15px;
            overflow-wrap: anywhere;
            transition: opacity .35s;
        }
        .wtd-tt .tx {
            background-image: linear-gradient(currentColor, currentColor);
            background-repeat: no-repeat;
            background-position: 0 58%;
            background-size: 0 1.5px;
            transition: background-size .45s var(--ease);
            -webkit-box-decoration-break: clone;
            box-decoration-break: clone;
        }
        .wtd-td.d .wtd-tt {
            opacity: .5;
            text-decoration: none;
        }
        .wtd-td.d .wtd-tt .tx {
            background-size: 100% 1.5px;
        }
        .wtd-tei {
            width: 100%;
        }

        .wtd-foc {
            border: 1px solid var(--dkl);
            background: transparent;
            color: var(--dkt);
            border-radius: 99px;
            padding: 3px 11px;
            font: 500 12px 'Outfit', sans-serif;
            cursor: pointer;
        }
        .wtd-foc[aria-pressed=true] {
            background: var(--y);
            color: var(--onY);
            border-color: var(--y);
        }
        .wtd-ed {
            border: 0;
            background: none;
            color: rgba(255,255,255,.5);
            cursor: pointer;
            padding: 4px;
            line-height: 0;
            border-radius: 50%;
            display: grid;
            place-content: center;
        }
        .wtd-ed:hover { color: var(--y); }
        .wtd-sv {
            border: 0;
            border-radius: 99px;
            padding: 5px 13px;
            background: var(--y);
            color: var(--onY);
            font: 500 12px 'Outfit', sans-serif;
            cursor: pointer;
        }
        .wtd-del {
            border: 0;
            background: none;
            color: rgba(255,255,255,.5);
            font-size: 20px;
            cursor: pointer;
            line-height: 1;
            padding: 0 2px;
        }
        .wtd-del:hover { color: #ff8a7a; }
        .wtd-ck {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            border: 1.5px solid rgba(255,255,255,.4);
            background: transparent;
            color: var(--onY);
            cursor: pointer;
            display: grid;
            place-content: center;
            font-size: 13px;
            font-weight: 700;
            flex: none;
        }
        .wtd-ck[aria-pressed=true] {
            background: var(--y);
            border-color: var(--y);
        }
        .wtd-empty {
            font-size: 13px;
            color: rgba(245,243,232,.6);
            padding: 10px 0;
            border-top: 1px solid var(--dkl);
        }

        /* Work Card - Matches Dashboard Dark Theme */
        .wtd-yc {
            position: relative;
            background: linear-gradient(180deg, rgba(20, 27, 41, 0.96), rgba(13, 18, 29, 0.98));
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45);
            overflow: hidden;
            color: #f1f5f9;
            border-radius: 28px;
            padding: 28px;
        }
        .wtd-yc-waves {
            display: none;
        }
        .wtd-yc > *:not(.wtd-yc-waves) {
            position: relative;
            z-index: 1;
        }
        .wtd-yc h2, .wtd-yc .big {
            color: #f8fafc !important;
        }
        .wtd-yc .wtd-sub {
            color: #94a3b8;
        }
        .wtd-yc .wtd-empty {
            border-color: rgba(255, 255, 255, 0.12);
            color: #94a3b8;
        }
        .wtd-wadd {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
        }
        .wtd-yc input[type=text] {
            background: rgba(255, 255, 255, 0.06);
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .wtd-yc input[type=text]::placeholder {
            color: #64748b;
        }
        .wtd-yc #wm, .wtd-yc .wem {
            flex: 0 0 78px;
            width: 78px;
            text-align: center;
        }
        .wtd-wadd .wtd-btn {
            padding: 11px 20px;
            background: #facc15;
            color: #0f172a;
            box-shadow: none;
        }
        .wtd-wadd .wtd-btn:hover {
            filter: brightness(1.08);
        }
        .wtd-wnote {
            font-size: 12px;
            min-height: 16px;
            margin: -4px 0 8px;
            color: #94a3b8;
        }
        #mw {
            display: flex;
            flex-direction: column;
        }
        .mw-r {
            padding: 11px 0;
            border-top: 1px solid rgba(255,255,255,.08);
            color: #f1f5f9;
        }
        .mw-h {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: baseline;
            font-size: 15px;
            font-weight: 500;
            color: #f8fafc;
        }
        .mw-h span:first-child {
            min-width: 0;
            overflow-wrap: anywhere;
        }
        .mw-t {
            font-variant-numeric: tabular-nums;
            font-size: 13px;
            white-space: nowrap;
            color: #cbd5e1;
        }
        .mw-b {
            height: 6px;
            border-radius: 99px;
            background: rgba(255,255,255,.1);
            overflow: hidden;
            margin: 8px 0 6px;
        }
        .mw-b i {
            display: block;
            height: 100%;
            background: #facc15;
            border-radius: 99px;
            transition: width .3s;
        }
        .mw-s {
            font-size: 12px;
            color: #94a3b8;
        }
        .mw-e {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 6px 0 0;
            font-size: 13px;
            color: #94a3b8;
            border: 1px dashed rgba(255,255,255,.18);
            border-radius: 16px;
            padding: 16px 14px;
            text-align: center;
        }
        .mw-f {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .mw-a {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .mwb {
            border: 1px solid rgba(255,255,255,.16);
            background: rgba(255,255,255,.04);
            color: #e2e8f0;
            border-radius: 99px;
            padding: 3px 11px;
            font: 500 12px 'Outfit', sans-serif;
            cursor: pointer;
        }
        .mwb[aria-pressed=true] {
            background: #facc15;
            color: #0f172a;
            border-color: #facc15;
        }
        .mwb.dl:hover {
            color: #f87171;
            border-color: #f87171;
        }
        .mwb.ic {
            width: 30px;
            height: 30px;
            padding: 0;
            display: grid;
            place-content: center;
            border-radius: 50%;
        }
        .mwb.ic[aria-pressed=true] svg {
            color: #0f172a;
        }
        .mw-ed {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        .mw-ed .wen {
            flex: 1 1 140px;
        }

        /* Attendance calendar */
        .wtd-mn {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .wtd-mnb {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid var(--dkl);
            background: rgba(255,255,255,.07);
            color: var(--dkt);
            font: 500 12px 'Outfit', sans-serif;
            cursor: pointer;
            display: grid;
            place-content: center;
            padding: 0;
            transition: background .2s, transform .2s var(--ease);
        }
        @media (hover: hover) {
            .wtd-mnb:hover {
                background: var(--y);
                color: var(--onY);
                border-color: var(--y);
            }
        }
        .wtd-mnb:active {
            transform: scale(.92);
        }
        .wtd-mnb.mnt {
            width: auto;
            border-radius: 99px;
            padding: 0 13px;
        }
        .wtd-mn [hidden] {
            display: none;
        }
        .wtd-nm {
            display: flex;
            align-items: baseline;
            gap: 16px;
            margin: 4px 0 20px;
            flex-wrap: wrap;
        }
        .wtd-nm > span {
            display: flex;
            align-items: baseline;
            gap: 5px;
            font-size: 24px;
            font-weight: 300;
            letter-spacing: -.02em;
            line-height: 1;
        }
        .wtd-nm i {
            font-style: normal;
            font-size: 15px;
        }
        .wtd-nm .u { color: var(--y); }
        .wtd-nm .dn { color: rgba(245,243,232,.5); }
        .wtd-nm small {
            font-size: 11px;
            font-weight: 400;
            letter-spacing: 0;
            color: rgba(245,243,232,.65);
        }
        .wtd-cal {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px 6px;
            justify-items: center;
        }
        .wtd-cal .wh {
            font-size: 12px;
            color: rgba(245,243,232,.5);
            padding-bottom: 4px;
        }
        .wtd-cal .c {
            width: 100%;
            max-width: 44px;
            aspect-ratio: 1;
            border-radius: 50%;
            display: grid;
            place-content: center;
            font-size: 13px;
            font-weight: 500;
            background: rgba(255,255,255,.12);
            color: rgba(245,243,232,.8);
            cursor: pointer;
            transition: transform .2s var(--ease), background .2s;
        }
        .wtd-cal .c:hover {
            transform: scale(1.12);
        }
        .wtd-cal .c.ontime {
            background: #1b232f;
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,.35);
            border: 1px solid rgba(255,255,255,.2);
        }
        .wtd-cal .c.late {
            background: #B94C2A;
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(185,76,42,.4);
        }
        .wtd-cal .c.y {
            background: var(--y);
            color: #17181b;
        }
        .wtd-cal .c.future-day {
            background: transparent;
            border: 1px dashed rgba(255,255,255,.2);
            color: rgba(245,243,232,.5);
        }
        .wtd-cal .c.o {
            background: transparent;
            border: 1px dashed rgba(255,255,255,.12);
            color: rgba(245,243,232,.25);
        }
        .wtd-cal .c.p {
            isolation: isolate;
            position: relative;
            color: var(--dkt);
        }
        .wtd-cal .c.p::before {
            content: "";
            position: absolute;
            inset: 3px;
            border-radius: 50%;
            background: #2a2b2f;
            z-index: -1;
        }
        .wtd-cal .c.t {
            outline: 2px solid rgba(245,243,232,.75);
            outline-offset: 2px;
        }
        .wtd-lgd {
            display: flex;
            gap: 16px;
            margin-top: 16px;
            font-size: 11px;
            color: rgba(245,243,232,.6);
            flex-wrap: wrap;
        }
        .wtd-lgd span {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .wtd-lgd i {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        @media(max-width: 1060px) {
            .wtd-top { grid-template-columns: 1fr; }
            .wtd-grid { grid-template-columns: 1fr; }
        }
        @media(max-width: 640px) {
            .wtd-bars { grid-template-columns: 1fr; }
            .wtd-nums { gap: 22px; }
        }
        /* ===== LIGHT THEME (Token-Driven, Paper Grid + Lime + Ink) ===== */
        body[data-theme="light"] .wtd-wrap {
            --ink: #121212 !important;
            --dim: var(--muted, #62625C) !important;
            --y: var(--lime, #D4FF3F) !important;
            --y2: var(--lime, #D4FF3F) !important;
            --onY: var(--ink, #121212) !important;
            --card: #FFFFFF !important;
            --line: transparent !important;
            background: transparent !important;
            color: var(--ink) !important;
        }
        /* Header */
        body[data-theme="light"] .wtd-top h1 { color: var(--ink) !important; }
        body[data-theme="light"] .wtd-dl { color: var(--muted) !important; }
        body[data-theme="light"] .wtd-notif-btn {
            background: var(--card) !important;
            border: none !important;
            color: var(--ink) !important;
            box-shadow: 0 4px 12px rgba(18, 18, 18, 0.08) !important;
        }
        body[data-theme="light"] .wtd-notif-drop {
            background: var(--card) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            border: none !important;
            box-shadow: 0 8px 24px rgba(18, 18, 18, 0.16) !important;
        }

        /* All Standard Cards: Frosted Glass */
        body[data-theme="light"] .wtd-cd,
        body[data-theme="light"] .wtd-dk,
        body[data-theme="light"] .wtd-yc,
        body[data-theme="light"] .wtd-clock,
        body[data-theme="light"] .wtd-timer-card,
        body[data-theme="light"] .wtd-break-card {
            background: rgba(255, 255, 255, 0.68) !important;
            backdrop-filter: blur(18px) !important;
            -webkit-backdrop-filter: blur(18px) !important;
            border: 1.5px solid #FFFFFF !important;
            box-shadow: 0 10px 28px rgba(30, 40, 70, 0.18) !important;
        }

        /* Flip Clock Card */
        body[data-theme="light"] .wtd-flip-pair {
            background: var(--ink) !important;
            border: none !important;
            box-shadow: none !important;
        }
        body[data-theme="light"] .wtd-flip-digit span,
        body[data-theme="light"] .wtd-flap-top i,
        body[data-theme="light"] .wtd-flap-bot i,
        body[data-theme="light"] .wtd-flap-static-bot i {
            color: #FFFFFF !important;
        }
        body[data-theme="light"] .wtd-flap-top,
        body[data-theme="light"] .wtd-flap-bot,
        body[data-theme="light"] .wtd-flap-static-bot {
            background: var(--ink) !important;
        }
        body[data-theme="light"] .wtd-clock-seg:last-of-type .wtd-flip-pair,
        body[data-theme="light"] .wtd-clock-seg:last-of-type .wtd-flap-top,
        body[data-theme="light"] .wtd-clock-seg:last-of-type .wtd-flap-bot,
        body[data-theme="light"] .wtd-clock-seg:last-of-type .wtd-flap-static-bot {
            background: var(--lime) !important;
        }
        body[data-theme="light"] .wtd-clock-seg:last-of-type .wtd-flip-digit span,
        body[data-theme="light"] .wtd-clock-seg:last-of-type .wtd-flap-top i,
        body[data-theme="light"] .wtd-clock-seg:last-of-type .wtd-flap-bot i,
        body[data-theme="light"] .wtd-clock-seg:last-of-type .wtd-flap-static-bot i {
            color: var(--ink) !important;
        }
        body[data-theme="light"] .wtd-clock-seg label { color: var(--muted) !important; }

        /* Next Shift Card (Black Surface) */
        body[data-theme="light"] .wtd-sched-card {
            background: var(--ink) !important;
            color: #FFFFFF !important;
        }
        body[data-theme="light"] .wtd-sched-card h2 { color: #FFFFFF !important; }
        body[data-theme="light"] .wtd-mob-see-sched {
            background: transparent !important;
            border: 1px solid #4A4A46 !important;
            color: #FFFFFF !important;
        }
        body[data-theme="light"] .wtd-sched-card .wtd-day {
            background: var(--ink-2) !important;
            border: none !important;
            color: #FFFFFF !important;
        }
        body[data-theme="light"] .wtd-sched-card .wtd-dt {
            background: #FFFFFF !important;
            color: var(--ink) !important;
        }
        body[data-theme="light"] .wtd-sched-card .wtd-dt b,
        body[data-theme="light"] .wtd-sched-card .wtd-dt small { color: var(--ink) !important; }
        body[data-theme="light"] .wtd-sched-card .wtd-dn { color: #FFFFFF !important; }
        body[data-theme="light"] .wtd-sched-card .wtd-ds { color: #C9C9C2 !important; }
        body[data-theme="light"] .wtd-sched-card .wtd-bdg {
            background: var(--lime) !important;
            color: var(--ink) !important;
            border: none !important;
        }

        /* Timer / Break Card */
        body[data-theme="light"] .wtd-mob-seg {
            background: var(--soft) !important;
            border: none !important;
        }
        body[data-theme="light"] .wtd-mob-seg button {
            background: transparent !important;
            color: var(--muted) !important;
        }
        body[data-theme="light"] .wtd-mob-seg button.is-active {
            background: var(--ink) !important;
            color: #FFFFFF !important;
            box-shadow: none !important;
        }
        body[data-theme="light"] .wtd-timer-card .wtd-rg,
        body[data-theme="light"] .wtd-brow .wtd-rg {
            background: #FFFFFF !important;
            box-shadow: 0 2px 12px rgba(18, 18, 18, 0.06) !important;
        }
        body[data-theme="light"] .ch-track { stroke: var(--track) !important; }
        body[data-theme="light"] .ch-prog,
        body[data-theme="light"] .wtd-rg[aria-pressed="true"] .ch-prog {
            stroke: var(--lime) !important;
            filter: none !important;
        }
        body[data-theme="light"] .ch-dash { stroke: var(--dashed) !important; }
        body[data-theme="light"] .ch-ticks line[stroke-width="1.8"] { stroke: var(--ink) !important; }
        body[data-theme="light"] .ch-ticks line[stroke-width="1"] { stroke: var(--dashed) !important; }
        body[data-theme="light"] .ch-pill,
        body[data-theme="light"] .wtd-rg[aria-pressed="true"] .ch-pill {
            background: var(--soft) !important;
            border: none !important;
        }
        body[data-theme="light"] .ch-pill em,
        body[data-theme="light"] .wtd-rg[aria-pressed="true"] .ch-pill em { color: #55554F !important; }
        body[data-theme="light"] .ch-pill .ch-dot { background: #55554F !important; box-shadow: none !important; }
        body[data-theme="light"] .ch-u strong { color: var(--ink) !important; }
        body[data-theme="light"] .ch-u small { color: var(--muted) !important; }
        body[data-theme="light"] .ch-u.ch-sec strong,
        body[data-theme="light"] .ch-u.ch-sec small { color: var(--lime-text) !important; }
        body[data-theme="light"] .ch-col { color: var(--muted) !important; }
        body[data-theme="light"] .wtd-timer-card .wtd-st > div,
        body[data-theme="light"] .wtd-break-card .wtd-pre {
            background: var(--soft) !important;
            border: none !important;
            color: var(--muted) !important;
        }
        body[data-theme="light"] .wtd-timer-card .wtd-st > div b { color: var(--ink) !important; }
        body[data-theme="light"] .wtd-break-card .wtd-pre { color: var(--ink) !important; }
        body[data-theme="light"] .wtd-break-card .wtd-pre[aria-pressed="true"] {
            background: var(--lime) !important;
            color: var(--ink) !important;
        }

        /* To-Do & Work Cards */
        body[data-theme="light"] .wtd-todo-card h2,
        body[data-theme="light"] .wtd-work-card h2,
        body[data-theme="light"] .wtd-todo-card .wtd-hd b,
        body[data-theme="light"] .wtd-work-card .wtd-hd b { color: var(--ink) !important; }
        body[data-theme="light"] .wtd-wrap input,
        body[data-theme="light"] .wtd-wrap select,
        body[data-theme="light"] .wtd-wrap textarea {
            background: var(--soft) !important;
            color: var(--ink) !important;
            border: none !important;
        }
        body[data-theme="light"] .wtd-wrap input::placeholder { color: var(--muted) !important; }
        body[data-theme="light"] .wtd-add .wtd-btn,
        body[data-theme="light"] .wtd-wadd .wtd-btn {
            background: var(--lime) !important;
            color: var(--ink) !important;
            border: none !important;
        }
        body[data-theme="light"] .wtd-emp,
        body[data-theme="light"] .wtd-empty {
            border: 1px dashed var(--dashed) !important;
            color: var(--muted) !important;
            background: transparent !important;
            border-radius: 16px !important;
            padding: 16px 12px !important;
        }

        /* Attendance Card */
        body[data-theme="light"] .wtd-att-card h2 { color: var(--ink) !important; }
        body[data-theme="light"] #asub,
        body[data-theme="light"] .wtd-cal .wtd-cw { color: var(--muted) !important; }
        body[data-theme="light"] .wtd-att-card .wtd-ar {
            background: var(--soft) !important;
            color: var(--ink) !important;
            border: none !important;
        }
        body[data-theme="light"] .wtd-att-card .wtd-st > div,
        body[data-theme="light"] .wtd-att-card small,
        body[data-theme="light"] .wtd-att-card .wtd-nums small { color: var(--muted) !important; }
        body[data-theme="light"] #ad,
        body[data-theme="light"] #al { color: var(--ink) !important; }
        body[data-theme="light"] #a-ontime { color: var(--lime-text) !important; }
        body[data-theme="light"] #a-late { color: var(--danger) !important; }
        body[data-theme="light"] .wtd-cal > div[data-cal-iso] {
            background: var(--soft) !important;
            color: var(--ink) !important;
            border: none !important;
        }
        body[data-theme="light"] .wtd-cal > div.ontime,
        body[data-theme="light"] .wtd-cal > div.d {
            background: var(--lime) !important;
            color: var(--ink) !important;
        }
        body[data-theme="light"] .wtd-cal > div.late {
            background: var(--danger) !important;
            color: #FFFFFF !important;
        }
        body[data-theme="light"] .wtd-cal > div.t {
            background: var(--ink) !important;
            color: #FFFFFF !important;
        }
        body[data-theme="light"] .wtd-cal > div.o {
            background: transparent !important;
            border: 1px dashed var(--dashed) !important;
            color: #66665F !important;
        }
    </style>
    @endpush

    <div class="wtd-wrap">
        <header class="wtd-top">
            <div class="wtd-mob-head-row">
                <div>
                    <h1 id="wb">Welcome back, {{ explode(' ', trim($user->name ?? 'User'))[0] }}</h1>
                    <p class="wtd-dl" id="dl"></p>
                </div>
                <div class="wtd-mob-av-wrap" id="wtdMobAvWrap">
                    <button type="button" class="wtd-mob-av-btn" id="wtdMobAvBtn" aria-label="Account menu" aria-expanded="false">
                        @if(!empty($user->avatar))
                            <img src="{{ $user->avatar }}" alt="{{ $user->name ?? 'User' }}">
                        @else
                            {{ strtoupper(mb_substr(trim($user->name ?? 'U'), 0, 1)) }}
                        @endif
                    </button>
                    <div class="wtd-mob-av-drop" id="wtdMobAvDrop" role="menu">
                        <a href="{{ route('settings.schedule') }}#notifications" class="wtd-mob-av-item" role="menuitem">
                            <svg viewBox="0 0 24 24"><path d="M9.88 4.08L10.37 1.73L13.63 1.73L14.12 4.08L16.10 4.90L18.11 3.59L20.41 5.89L19.10 7.90L19.92 9.88L22.27 10.37L22.27 13.63L19.92 14.12L19.10 16.10L20.41 18.11L18.11 20.41L16.10 19.10L14.12 19.92L13.63 22.27L10.37 22.27L9.88 19.92L7.90 19.10L5.89 20.41L3.59 18.11L4.90 16.10L4.08 14.12L1.73 13.63L1.73 10.37L4.08 9.88L4.90 7.90L3.59 5.89L5.89 3.59L7.90 4.90Z"/><circle cx="12" cy="12" r="3.4"/></svg>
                            <span>Settings</span>
                        </a>
                        <div class="wtd-mob-av-div"></div>
                        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="wtd-mob-av-item logout" role="menuitem">
                                <svg viewBox="0 0 24 24"><path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/></svg>
                                <span>Log out</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Capsule Search Bar (Middle, flex:1, 44px height) -->
            <div class="wtd-search-wrap wrap" id="searchWrap">
                <div class="ring">
                    <div class="sb" id="sb">
                        <svg class="ic" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                        <input id="q" placeholder="Search…" autocomplete="off">
                        <button id="x" type="button" aria-label="Clear">✕</button>
                        <kbd>/</kbd>
                    </div>
                </div>
                <ul class="list" id="list"></ul>
            </div>

            <div style="display:flex;align-items:center;gap:18px;">
                <!-- Time Clock (Balanced & Minimal) -->
                <div class="wtd-clock" id="wtdClock" aria-label="Live clock">
                    <!-- Hours -->
                    <div class="wtd-clock-seg">
                        <div class="wtd-flip-pair">
                            <div class="wtd-flip-digit" id="clkH0"><span>0</span></div>
                            <div class="wtd-flip-digit" id="clkH1"><span>0</span></div>
                        </div>
                        <label>Hour</label>
                    </div>
                    <span class="wtd-clock-colon">:</span>
                    <!-- Minutes -->
                    <div class="wtd-clock-seg">
                        <div class="wtd-flip-pair">
                            <div class="wtd-flip-digit" id="clkM0"><span>0</span></div>
                            <div class="wtd-flip-digit" id="clkM1"><span>0</span></div>
                        </div>
                        <label>Minute</label>
                    </div>
                    <span class="wtd-clock-colon">:</span>
                    <!-- Seconds -->
                    <div class="wtd-clock-seg">
                        <div class="wtd-flip-pair">
                            <div class="wtd-flip-digit" id="clkS0"><span>0</span></div>
                            <div class="wtd-flip-digit" id="clkS1"><span>0</span></div>
                        </div>
                        <label>Second</label>
                    </div>
                </div>

                <!-- Notification Bell (Far Right) -->
                <div class="wtd-notif-wrap" id="notifWrap">
                    <button class="wtd-notif-btn" id="notifBtn" aria-label="Notifications" type="button">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <span class="wtd-notif-badge" id="notifBadge" style="display:none;">0</span>
                    </button>

                    <!-- Notification Dropdown -->
                    <div class="wtd-notif-drop" id="notifDrop">
                        <div class="wtd-notif-header">
                            <span>Notifications</span>
                            <button class="wtd-notif-clear" id="notifClear" type="button">Clear all</button>
                        </div>
                        <div class="wtd-notif-list" id="notifList"></div>
                        <div class="wtd-notif-empty" id="notifEmpty">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                            <p>No notifications</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="wtd-grid" id="wtdGrid" data-mob-tab="timer">
            <!-- Column 1: Profile + Timer -->
            <div class="wtd-col">
                <!-- Profile -->
                <div class="wtd-pf-wrapper">
                    <section class="wtd-pf" id="dashProfileCard" role="link" tabindex="0" aria-label="Go to Settings Profile section">
                        <div class="wtd-ph" id="ph"></div>
                        <div class="wtd-pfb">
                            <div class="wtd-pn">
                                <b id="pn">{{ $user->name ?? 'Your name' }}</b>
                                <span id="pr">{{ $profile->job_title ?? 'Operations Lead' }}</span>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Time tracker -->
                <section class="wtd-cd wtd-timer-card" aria-labelledby="h2">
                    <div class="wtd-mob-seg" role="tablist" aria-label="Timer and Break switch">
                        <button type="button" role="tab" aria-selected="true" class="is-active" data-mob-target="timer">Timer</button>
                        <button type="button" role="tab" aria-selected="false" data-mob-target="break">Break</button>
                    </div>
                    <h2 id="h2">Timer</h2>
                    <div class="wtd-rg rg wtd-rg-btn" id="wgo" role="button" tabindex="0" aria-pressed="false" aria-label="Toggle work timer" title="Click to start or pause">
                        <svg viewBox="0 0 200 200" aria-hidden="true">
                            <g class="wtd-ticks wtd-rw" id="rw"></g>
                        </svg>
                        <div class="wtd-tm">
                            <b id="wt">00:00:00</b>
                            <span id="wl">remaining</span>
                        </div>
                        <div class="wtd-chrono" id="wChrono" aria-hidden="true">
                            <svg class="wtd-chrono-svg" viewBox="0 0 240 240">
                                <circle class="ch-track" cx="120" cy="120" r="112" />
                                <circle class="ch-prog" id="wChProg" cx="120" cy="120" r="112" stroke-dasharray="703.7" stroke-dashoffset="520" />
                                <g class="ch-ticks" id="wChTicks"></g>
                                <circle class="ch-dash" cx="120" cy="120" r="80" />
                            </svg>
                            <div class="wtd-chrono-in">
                                <div class="ch-pill" id="wChPill"><i class="ch-dot"></i><em id="wChState">PAUSED</em></div>
                                <div class="ch-digits">
                                    <div class="ch-u"><strong id="wChH">07</strong><small>HRS</small></div>
                                    <span class="ch-col">:</span>
                                    <div class="ch-u"><strong id="wChM">00</strong><small>MIN</small></div>
                                    <span class="ch-col">:</span>
                                    <div class="ch-u ch-sec"><strong id="wChS">00</strong><small>SEC</small></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wtd-st">
                        <div>Task complete<b id="tc">0/0</b></div>
                        <div>Work time<b id="wkt">00:00:00</b></div>
                        <div>Break<b id="brk">00:00:00</b></div>
                    </div>
                </section>
            </div>

            <!-- Column 2: Work schedule + Weekly hours + Break timer -->
            <div class="wtd-col">
                <!-- Work schedule -->
                <section class="wtd-cd wtd-sched-card" aria-labelledby="h1">
                    <div class="wtd-sched-hd">
                        <h2 id="h1"><span class="wtd-desk-title">Schedule</span><span class="wtd-mob-title">Next Shift</span></h2>
                        <a href="{{ route('calendar.index') }}" class="wtd-mob-see-sched">See Schedule</a>
                    </div>
                    <div id="days"></div>
                </section>

                <!-- Break timer -->
                <section class="wtd-cd wtd-break-card" aria-labelledby="h3">
                    <div class="wtd-mob-seg" role="tablist" aria-label="Timer and Break switch">
                        <button type="button" role="tab" aria-selected="false" data-mob-target="timer">Timer</button>
                        <button type="button" role="tab" aria-selected="true" class="is-active" data-mob-target="break">Break</button>
                    </div>
                    <div class="wtd-bhead">
                        <h2 id="h3">Break</h2>
                        <div class="wtd-pres">
                            <button class="wtd-pre" data-m="15" type="button" aria-pressed="true">15 min</button>
                            <button class="wtd-pre" data-m="30" type="button" aria-pressed="false">30 min</button>
                            <button class="wtd-pre" data-m="60" type="button" aria-pressed="false">60 min</button>
                        </div>
                    </div>
                    <div class="wtd-brow">
                        <div class="wtd-rg rg wtd-rg-btn" id="bgo" role="button" tabindex="0" aria-pressed="false" aria-label="Toggle break timer" title="Click to start or pause break">
                            <svg viewBox="0 0 200 200" aria-hidden="true">
                                <g class="wtd-ticks wtd-rb" id="rb"></g>
                            </svg>
                            <div class="wtd-tm">
                                <b id="bt">15:00</b>
                                <span>left</span>
                            </div>
                            <div class="wtd-chrono" id="bChrono" aria-hidden="true">
                                <svg class="wtd-chrono-svg" viewBox="0 0 240 240">
                                    <circle class="ch-track" cx="120" cy="120" r="112" />
                                    <circle class="ch-prog" id="bChProg" cx="120" cy="120" r="112" stroke-dasharray="703.7" stroke-dashoffset="520" />
                                    <g class="ch-ticks" id="bChTicks"></g>
                                    <circle class="ch-dash" cx="120" cy="120" r="80" />
                                </svg>
                                <div class="wtd-chrono-in">
                                    <div class="ch-pill" id="bChPill"><i class="ch-dot"></i><em id="bChState">PAUSED</em></div>
                                    <div class="ch-digits">
                                        <div class="ch-u"><strong id="bChH">00</strong><small>HRS</small></div>
                                        <span class="ch-col">:</span>
                                        <div class="ch-u"><strong id="bChM">15</strong><small>MIN</small></div>
                                        <span class="ch-col">:</span>
                                        <div class="ch-u ch-sec"><strong id="bChS">00</strong><small>SEC</small></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="wtd-st">
                                <div>Count<b id="bn">0</b></div>
                                <div>Used<b id="btot">00:00</b></div>
                            </div>
                        </div>
                    </div>
                    <p class="wtd-note" id="note" role="status"></p>
                </section>
            </div>

            <!-- Column 3: To-do list + My work + Attendance report -->
            <div class="wtd-col">
                <!-- To-do list -->
                <section class="wtd-dk wtd-todo-card" aria-labelledby="h4">
                    <div class="wtd-hd">
                        <div>
                            <h2 id="h4">To-Do</h2>
                        </div>
                        <span class="big" id="cnt">0/0</span>
                    </div>
                    <div class="wtd-add">
                        <input type="text" class="wtd-in" id="ti" placeholder="New task" aria-label="New task" maxlength="120">
                        <button class="wtd-btn" id="ta" type="button">Add</button>
                    </div>
                    <div class="wtd-tl" id="tl"></div>
                </section>

                <!-- My work (now at Hours position) -->
                <section class="wtd-yc wtd-work-card" aria-labelledby="h5">
                    <svg class="wtd-yc-waves" viewBox="0 0 400 300" preserveAspectRatio="none" fill="none" aria-hidden="true">
                        <path d="M-20,90 C80,140 180,40 280,100 C350,140 420,110 440,80 L440,-20 L-20,-20 Z" fill="rgba(255,255,255,0.13)"/>
                        <path d="M-20,140 C90,190 200,90 310,160 C370,195 410,170 440,150 L440,-20 L-20,-20 Z" fill="rgba(255,255,255,0.08)"/>
                        <path d="M-20,240 C100,180 220,280 320,210 C380,170 410,200 440,220 L440,320 L-20,320 Z" fill="rgba(255,255,255,0.09)"/>
                        <path d="M-20,270 C80,220 200,310 300,250 C360,215 410,240 440,260 L440,320 L-20,320 Z" fill="rgba(255,255,255,0.06)"/>
                    </svg>
                    <div class="wtd-hd">
                        <div>
                            <h2 id="h5">Work</h2>
                        </div>
                        <span class="big" id="mwt">00:00</span>
                    </div>
                    <div class="wtd-wadd">
                        <input type="text" class="wtd-in" id="wi" placeholder="Add work" aria-label="Work name" maxlength="80">
                        <input type="text" class="wtd-in" id="wm" inputmode="decimal" placeholder="min *" aria-label="Timer (minutes or h:mm)" maxlength="7">
                        <button class="wtd-btn" id="wa" type="button">Add</button>
                    </div>
                    <p class="wtd-wnote" id="wnote" role="status"></p>
                    <div id="mw"></div>
                </section>

                <!-- Attendance report -->
                <section class="wtd-dk wtd-att-card" aria-labelledby="h7">
                    <div class="wtd-hd">
                        <div>
                            <h2 id="h7">Attendance</h2>
                            <p class="wtd-sub" id="asub">Nov 2026 &middot; 30 days</p>
                        </div>
                        <div class="wtd-mn">
                            <button class="wtd-mnb wtd-mnt" id="amt" type="button" hidden>Today</button>
                            <button class="wtd-mnb" id="amp" type="button" aria-label="Previous month">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
                            </button>
                            <button class="wtd-mnb" id="amn" type="button" aria-label="Next month">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="wtd-nm">
                        <span><b id="ad">0</b><small>worked</small></span>
                        <span><b id="a-ontime" style="color:#94a3b8">0</b><small>on time</small></span>
                        <span><b id="a-late" style="color:#B94C2A">0</b><small>late</small></span>
                        <span><b id="al">0</b><small>left</small></span>
                    </div>
                    <div class="wtd-cal" id="cal" role="img" aria-label="Attendance calendar"></div>
                </section>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        (function() {
            const $ = id => document.getElementById(id);
            const DN = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];

            // Mobile-only profile avatar dropdown toggle
            (function() {
                const wrap = $('wtdMobAvWrap'), btn = $('wtdMobAvBtn'), drop = $('wtdMobAvDrop');
                if (!wrap || !btn || !drop) return;
                const closeDrop = () => { drop.classList.remove('open'); btn.setAttribute('aria-expanded', 'false'); };
                btn.addEventListener('click', e => {
                    e.stopPropagation();
                    const open = drop.classList.toggle('open');
                    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
                drop.querySelectorAll('a').forEach(a => a.addEventListener('click', closeDrop));
                document.addEventListener('click', e => { if (!wrap.contains(e.target)) closeDrop(); });
                document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDrop(); });
            })();

            // Mobile-only visual tab switch for Timer / Break (UI state only; does not pause/reset timers)
            (function() {
                const grid = $('wtdGrid');
                if (!grid) return;
                grid.querySelectorAll('.wtd-mob-seg button[data-mob-target]').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const target = btn.getAttribute('data-mob-target');
                        grid.setAttribute('data-mob-tab', target);
                    });
                });
            })();

            // Server-synced preferences
            const START = @json($primaryShift ? substr($primaryShift->start_time, 0, 5) : '09:00');
            const END = @json($primaryShift ? substr($primaryShift->end_time, 0, 5) : '17:00');
            const BREAK_SECS = @json(($defaultBreakMinutes ?? 60) * 60);
            const OFF_DAY_NUMS = @json(!empty($selectedOffDays) ? $selectedOffDays : [0, 6]);

            // Calculate daily net hours
            function getShiftSecs() {
                const [h1, m1] = START.split(':').map(Number);
                const [h2, m2] = END.split(':').map(Number);
                let diff = (h2 * 3600 + m2 * 60) - (h1 * 3600 + m1 * 60);
                if (diff < 0) diff += 86400;
                return Math.max(0, diff - BREAK_SECS);
            }

            const NET = getShiftSecs() || (7 * 3600);
            const ALLOW = BREAK_SECS || 3600;

            function fmtShiftTime12(hm) {
                const [h, m] = hm.split(':').map(Number);
                const ap = h >= 12 ? 'PM' : 'AM';
                const h12 = (h % 12) || 12;
                return h12 + ':' + String(m).padStart(2, '0') + ' ' + ap;
            }
            function fmtShiftRange() {
                return fmtShiftTime12(START) + ' – ' + fmtShiftTime12(END);
            }
            function isWithinShiftWindow(d = new Date()) {
                const [h1, m1] = START.split(':').map(Number);
                const [h2, m2] = END.split(':').map(Number);
                const nowMin = d.getHours() * 60 + d.getMinutes();
                const startMin = h1 * 60 + m1;
                const endMin = h2 * 60 + m2;
                if (startMin === endMin) return true;
                if (startMin < endMin) {
                    return nowMin >= startMin && nowMin < endMin;
                }
                // Overnight shift (e.g. 20:00 - 06:00)
                return nowMin >= startMin || nowMin < endMin;
            }

            const now = new Date();
            const CURRENT_YEAR = now.getFullYear();
            const CURRENT_MONTH = now.getMonth();
            const TODAY = now.getDate();
            const DAYS_IN_CURRENT_MONTH = new Date(CURRENT_YEAR, CURRENT_MONTH + 1, 0).getDate();

            const days = [];
            for (let d = 1; d <= DAYS_IN_CURRENT_MONTH; d++) {
                const wd = new Date(CURRENT_YEAR, CURRENT_MONTH, d).getDay();
                const isWork = !OFF_DAY_NUMS.includes(wd);
                days.push({ d, wd, w: isWork });
            }

            const WD = days.filter(x => x.w).length;
            const DONE = days.filter(x => x.w && x.d < TODAY).length;
            let sel = (days.find(x => x.d >= TODAY && x.w) || days[0]).d;

            let W = { rem: NET, tot: NET, run: false, done: 0 };
            let B = { mins: 15, rem: 900, tot: 900, run: false, n: 0, used: 0 };
            let last = Date.now();

            let T = [], focus = null, nid = 1;
            try {
                const s = JSON.parse(localStorage.getItem("wtd-todos") || "null");
                if (s) { T = s.t || []; focus = s.f; nid = s.n || 1; }
            } catch(e) {}
            const save = () => { try { localStorage.setItem("wtd-todos", JSON.stringify({ t: T, f: focus, n: nid })); } catch(e) {} };

            let M = [], wfocus = null, wid = 1, editT = null, editW = null, rt = 0, wkey = "init";
            try {
                const s = JSON.parse(localStorage.getItem("wtd-work") || "null");
                if (s) { M = s.m || []; wfocus = s.f || null; wid = s.n || 1; }
            } catch(e) {}
            const saveW = () => { try { localStorage.setItem("wtd-work", JSON.stringify({ m: M, f: wfocus, n: wid })); } catch(e) {} };

            let attStatus = {};
            try {
                attStatus = JSON.parse(localStorage.getItem("wtd-attendance-status") || "{}");
            } catch(e) {}
            const saveAttStatus = () => {
                try { localStorage.setItem("wtd-attendance-status", JSON.stringify(attStatus)); } catch(e) {}
            };

            function getDayStatus(x) {
                if (!x.w) return 'off';
                const key = `${CURRENT_YEAR}-${CURRENT_MONTH + 1}-${x.d}`;
                return attStatus[key] === 'late' ? 'late' : 'ontime';
            }

            function cycleDayStatus(d) {
                const key = `${CURRENT_YEAR}-${CURRENT_MONTH + 1}-${d}`;
                const cur = attStatus[key] === 'late' ? 'late' : 'ontime';
                const next = cur === 'ontime' ? 'late' : 'ontime';
                attStatus[key] = next;
                saveAttStatus();
                return next;
            }

            const p2 = n => String(Math.floor(n)).padStart(2, "0");
            const hms = s => p2(s / 3600) + ":" + p2((s % 3600) / 60) + ":" + p2(s % 60);
            const ms = s => p2(s / 60) + ":" + p2(s % 60);
            const esc = s => (s || '').replace(/[&<>"]/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]));

            function mk(id, n, r1, r2) {
                let h = "";
                for (let i = 0; i < n; i++) {
                    const a = (i / n) * 6.2832, s = Math.sin(a), c = Math.cos(a);
                    h += `<line x1="${(100 + r1 * s).toFixed(1)}" y1="${(100 - r1 * c).toFixed(1)}" x2="${(100 + r2 * s).toFixed(1)}" y2="${(100 - r2 * c).toFixed(1)}" style="--i:${i}"/>`;
                }
                $(id).innerHTML = h;
            }

            function fill(id, fraction, run) {
                const el = $(id);
                if (!el) return;
                const L = el.children, k = Math.round(fraction * L.length);
                for (let i = 0; i < L.length; i++) {
                    L[i].classList.toggle("on", i < k);
                }
                const rg = el.closest(".rg") || el.closest(".wtd-rg");
                if (rg) {
                    rg.classList.toggle("live", !!run);
                }
            }

            mk("rw", 60, 76, 92);
            mk("rb", 40, 74, 92);

            /* Profile management */
            const AV = '<svg viewBox="0 0 200 240" preserveAspectRatio="xMidYMax slice" aria-hidden="true"><circle cx="100" cy="92" r="42" fill="rgba(23,24,27,.8)"/><path d="M20 240c0-52 36-84 80-84s80 32 80 84z" fill="rgba(23,24,27,.8)"/></svg>';
            const dbAvatar = @json($user->avatar ?? '');
            const dbName = @json($user->name ?? 'Your name');
            const dbRole = @json($profile->job_title ?? 'Operations Lead');

            let P = { 
                n: dbName, 
                r: dbRole, 
                img: dbAvatar || "" 
            };
            try { 
                const cached = JSON.parse(localStorage.getItem("wtd-profile") || "{}");
                // Always sync with current database state
                P.n = dbName;
                P.r = dbRole;
                P.img = dbAvatar || cached.img || "";
                localStorage.setItem("wtd-profile", JSON.stringify(P));
            } catch(e) {}
            const saveP = () => { try { localStorage.setItem("wtd-profile", JSON.stringify(P)); } catch(e) {} };

            function renderP() {
                $("pn").textContent = P.n;
                $("pr").textContent = P.r;
                $("ph").innerHTML = P.img ? `<img src="${P.img}" alt="Profile photo" style="width:100%;height:100%;object-fit:cover;display:block;">` : AV;
                $("ph").style.backgroundImage = P.img ? `url("${P.img}")` : "none";
                const netHrs = Math.round((WD * NET) / 3600);
                if ($("pbd")) $("pbd").textContent = netHrs + "h";
                const displayName = (P.n || "User").trim() || "User";
                const hour = now.getHours();
                const slot = hour >= 4 && hour < 7
                    ? ["Fresh start", "Up early today?"]
                    : hour >= 7 && hour < 12
                    ? ["Morning", "Hey there, good morning."]
                    : hour >= 12 && hour < 17
                    ? ["Afternoon", "Hope your day's going smooth."]
                    : hour >= 17 && hour < 22
                    ? ["Evening", "Good to see you."]
                    : ["Still awake?", "Late session?"];
                const greeting = slot[Math.floor(Math.random() * slot.length)];
                $("wb").textContent = /[?.]$/.test(greeting) ? `${greeting} ${displayName}` : `${greeting}, ${displayName}`;
            }

            // Navigate dashboard profile card to Settings Profile section
            const profileCard = $("dashProfileCard");
            const navToSettingsProfile = () => {
                window.location.href = "{{ route('settings.schedule') }}#profile";
            };
            if (profileCard) {
                profileCard.addEventListener("click", navToSettingsProfile);
                profileCard.addEventListener("keydown", e => {
                    if (e.key === "Enter" || e.key === " " || e.keyCode === 13 || e.keyCode === 32) {
                        e.preventDefault();
                        navToSettingsProfile();
                    }
                });
            }

            renderP();

            /* Top KPI bar */
            const monthNamesShort = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            if ($("dl")) $("dl").textContent = DN[new Date(CURRENT_YEAR, CURRENT_MONTH, TODAY).getDay()] + ", " + monthNamesShort[CURRENT_MONTH] + " " + TODAY + ", " + CURRENT_YEAR;
            if ($("bw")) $("bw").textContent = WD;
            if ($("bo")) $("bo").textContent = DAYS_IN_CURRENT_MONTH - WD;
            if ($("bh")) $("bh").textContent = Math.round((WD * NET) / 3600);

            const pm = Math.round((TODAY / DAYS_IN_CURRENT_MONTH) * 100);
            const pwd = WD ? Math.round((DONE / WD) * 100) : 0;
            if ($("pm")) $("pm").textContent = pm + "%";
            if ($("fm")) $("fm").style.width = pm + "%";
            if ($("pwd")) $("pwd").textContent = pwd + "%";
            if ($("fw")) $("fw").style.width = pwd + "%";
            if ($("trk-m")) $("trk-m").title = "Month passed: " + pm + "%";
            if ($("trk-w")) $("trk-w").title = "Work days done: " + pwd + "%";

            function pick() {
                $("days").onclick = e => {
                    const dtBtn = e.target.closest(".wtd-dt");
                    if (dtBtn) {
                        e.stopPropagation();
                        const row = dtBtn.closest(".wtd-day");
                        const d = row ? +row.dataset.d : TODAY;
                        const m = CURRENT_MONTH + 1;
                        const dateStr = `${CURRENT_YEAR}-${String(m).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                        window.location.href = `{{ route('calendar.index') }}?view=day&date=${dateStr}`;
                        return;
                    }

                    const row = e.target.closest(".wtd-day");
                    if (row && row.dataset.d) {
                        if (window.innerWidth <= 767) {
                            const d = +row.dataset.d;
                            const m = CURRENT_MONTH + 1;
                            const dateStr = `${CURRENT_YEAR}-${String(m).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                            window.location.href = `{{ route('calendar.index') }}?view=day&date=${dateStr}`;
                            return;
                        }
                        sel = +row.dataset.d;
                        loadDay();
                    }
                };

                document.querySelectorAll("#wk .wtd-wb").forEach(b => b.onclick = () => {
                    sel = +b.dataset.d;
                    loadDay();
                });
            }

            function renderDays() {
                const l = days.filter(x => x.d >= TODAY).slice(0, 7);
                const shiftNetHours = Math.round(NET / 3600);
                const visibleDays = l.slice(0, 5);
                const nextWorkDay = visibleDays.find(x => x.w) || visibleDays[0];
                $("days").innerHTML = visibleDays.map(x => {
                    const isUpcoming = x.d > TODAY;
                    const st = isUpcoming ? 'ontime' : getDayStatus(x);
                    const tagClass = x.w ? `tag-${st}${isUpcoming ? ' tag-upcoming' : ''}` : 'tag-off';
                    const tagLabel = x.w ? (st === 'late' ? 'Late' : 'On Time') : 'Off day';
                    const mobNextCls = (nextWorkDay && x.d === nextWorkDay.d) ? ' wtd-mob-next' : '';
                    
                    let buttonHtml;
                    if (!x.w) {
                        buttonHtml = `<span class="wtd-tag o">Off day</span>`;
                    } else if (isUpcoming) {
                        buttonHtml = `<span class="wtd-tag-btn ${tagClass}" title="Upcoming date">On Time</span>`;
                    } else {
                        buttonHtml = `<span class="wtd-tag-btn ${tagClass}" title="Recorded attendance status">${tagLabel}</span>`;
                    }

                    return `<div class="wtd-day${mobNextCls}" data-d="${x.d}" aria-pressed="${x.d === sel}">
                        <span class="wtd-dt">${monthNamesShort[CURRENT_MONTH].toUpperCase()}<b>${x.d}</b></span>
                        <span class="wtd-dm">${DN[x.wd]}${x.d === TODAY ? " (today)" : ""}
                            <span>${x.w ? "Shift " + START + " – " + END + " · " + shiftNetHours + "h" : "Scheduled off · 0h"}</span>
                        </span>
                        ${buttonHtml}
                    </div>`;
                }).join("");

                if ($("wk")) $("wk").innerHTML = l.map(x =>
                    `<button class="wtd-wb${x.w ? "" : " off"}" type="button" data-d="${x.d}" aria-pressed="${x.d === sel}" aria-label="${DN[x.wd]} ${x.d}">
                        ${x.d === sel ? `<em>${x.w ? shiftNetHours + "h" : "Off"}</em>` : ""}
                        <i style="height:${x.w ? 100 : 8}px"></i>
                        ${DN[x.wd][0]}
                    </button>`
                ).join("");

                if ($("wtot")) $("wtot").textContent = (l.filter(x => x.w).length * shiftNetHours) + "h";
                pick();
            }

            function loadDay() {
                // Changing selected schedule date should only highlight the date row
                // and show its details, without stopping or resetting today's live running timer!
                renderDays();
                paint();
            }

            /* My Work Items */
            const IC_PLAY = '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg>';
            const IC_PAUSE = '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>';
            const IC_TRASH = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 14h10l1-14"/><path d="M10 11v6M14 11v6"/></svg>';
            const PEN = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>';

            const fm = s => {
                s = Math.floor(s);
                const h = Math.floor(s / 3600), m = Math.floor((s % 3600) / 60);
                return h ? h + "h " + p2(m) + "m" : m + "m " + p2(s % 60) + "s";
            };
            const fmtD = s => {
                s = Math.round(s / 60);
                return Math.floor(s / 60) + ":" + p2(s % 60);
            };
            function parseD(v) {
                v = (v || '').trim().replace(",", ".");
                if (!v) return null;
                let m = v.match(/^(\d+):(\d{1,2})$/);
                if (m) return ((+m[1]) * 60 + (+m[2])) * 60;
                m = v.match(/^\d+(\.\d+)?$/);
                return m ? Math.round(parseFloat(v) * 60) : null;
            }
            const wnote = m => {
                const el = $("wnote");
                if (!el) return;
                el.textContent = m || "";
                el.style.color = m ? "var(--y)" : "";
                el.style.fontWeight = m ? "500" : "400";
            };

            function renderWork() {
                const tot = T.reduce((a, t) => a + (t.s || 0), 0) + M.reduce((a, t) => a + (t.s || 0), 0);
                $("mwt").textContent = p2(tot / 3600) + ":" + p2((tot % 3600) / 60);

                const rows = M.map(m => ({ k: "m", id: m.id, x: m.x, s: m.s || 0, target: m.target || m.s || 0, f: wfocus === m.id, d: false }))
                    .concat(T.filter(t => t.s > 0 || t.id === focus).map(t => ({ k: "t", id: t.id, x: t.x, s: t.s || 0, target: t.target || 0, f: t.id === focus, d: !!t.d })));

                const key = rows.map(r => r.k + r.id + "|" + r.x + "|" + r.f + "|" + r.d + "|" + (r.target || 0)).join(";") + (editW ? "E" + editW.k + editW.id : "");
                const info = r => {
                    const target = r.target || r.s || 0;
                    const elapsed = r.s || 0;
                    const rem = Math.max(0, target - elapsed);
                    const pct = target ? Math.min(100, Math.round((elapsed / target) * 100)) : (elapsed > 0 ? 100 : 0);
                    const isDone = target > 0 && elapsed >= target;
                    const isRunning = r.f && W.run && !B.run;
                    return {
                        w: pct,
                        t: target ? ms(rem) + " left" : fm(elapsed),
                        s: isDone ? "Target reached (" + fmtD(target) + ")" : isRunning ? "Working now · " + pct + "% done" : (elapsed > 0 ? "Paused · " + ms(rem) + " left" : "Timer: " + fmtD(target))
                    };
                };

                if (key === wkey) {
                    if (editW) return;
                    const els = $("mw").querySelectorAll(".mw-r");
                    rows.forEach((r, i) => {
                        const e = els[i], n = info(r);
                        if (!e) return;
                        e.querySelector(".mw-t").textContent = n.t;
                        e.querySelector(".mw-b i").style.width = n.w + "%";
                        e.querySelector(".mw-s").textContent = n.s;
                        const pb = e.querySelector(".mwb.ic[data-a=t]");
                        if (pb) {
                            const isRunning = r.f && W.run && !B.run;
                            pb.setAttribute("aria-pressed", isRunning);
                            pb.setAttribute("title", isRunning ? "Pause" : "Start timer");
                            pb.setAttribute("aria-label", isRunning ? "Pause timer" : "Start timer");
                            pb.innerHTML = isRunning ? IC_PAUSE : IC_PLAY;
                        }
                    });
                    return;
                }
                wkey = key;

                $("mw").innerHTML = rows.length ? rows.map(r => {
                    const n = info(r), a = `data-k="${r.k}" data-i="${r.id}"`;
                    const isRunning = r.f && W.run && !B.run;
                    if (editW && editW.k === r.k && editW.id === r.id) {
                        return `<div class="mw-r"><div class="mw-ed"><input type="text" class="wtd-in wen" id="we-n" value="${esc(r.x)}" maxlength="80" aria-label="Work name"><input type="text" class="wtd-in wem" id="we-m" value="${fmtD(r.target || r.s)}" inputmode="decimal" maxlength="7" aria-label="Timer"><button class="mwb" type="button" ${a} data-a="s">Save</button><button class="mwb" type="button" data-a="n">Cancel</button></div></div>`;
                    }
                    return `<div class="mw-r"><div class="mw-h"><span>${esc(r.x)}</span><span class="mw-t">${n.t}</span></div><div class="mw-b"><i style="width:${n.w}%"></i></div><div class="mw-f"><span class="mw-s">${n.s}</span><span class="mw-a">${r.d ? "" : `<button class="mwb ic" type="button" ${a} data-a="t" aria-pressed="${isRunning}" aria-label="${isRunning ? "Pause timer" : "Start timer"}" title="${isRunning ? "Pause" : "Start timer"}">${isRunning ? IC_PAUSE : IC_PLAY}</button>`}<button class="mwb ic" type="button" ${a} data-a="e" aria-label="Edit work" title="Edit">${PEN}</button><button class="mwb ic dl" type="button" ${a} data-a="x" aria-label="Delete work" title="Delete">${IC_TRASH}</button></span></div></div>`;
                }).join("") : '<p class="mw-e">No work yet. Add one above with timer.</p>';

                if (editW) {
                    const i = $("we-n");
                    if (i) { i.focus(); i.setSelectionRange(i.value.length, i.value.length); }
                }
            }

            $("mw").onclick = e => {
                const b = e.target.closest("button");
                if (!b) return;
                const a = b.dataset.a, k = b.dataset.k, id = +b.dataset.i;
                if (a === "n") { editW = null; renderWork(); return; }
                const tg = k === "m" ? M.find(y => y.id === id) : T.find(y => y.id === id);
                if (!tg) return;

                if (a === "t") {
                    if (k === "m") {
                        if (wfocus === id && W.run) {
                            W.run = false;
                            say("Work timer paused");
                        } else {
                            if (!isWithinShiftWindow()) {
                                say("Timer only runs during shift (" + fmtShiftRange() + ")");
                                return;
                            }
                            wfocus = id;
                            focus = null;
                            W.run = true;
                            B.run = false;
                            last = Date.now();
                            say("Timer started for: " + tg.x);
                        }
                    } else {
                        if (focus === id && W.run) {
                            W.run = false;
                            say("Timer paused");
                        } else {
                            if (!isWithinShiftWindow()) {
                                say("Timer only runs during shift (" + fmtShiftRange() + ")");
                                return;
                            }
                            focus = id;
                            wfocus = null;
                            W.run = true;
                            B.run = false;
                            last = Date.now();
                            say("Focusing: " + tg.x);
                        }
                    }
                    save(); saveW(); renderTodos(); paint(); return;
                }
                if (a === "e") { editW = { k, id }; renderWork(); return; }
                if (a === "x") {
                    if (k === "m") {
                        M = M.filter(y => y.id !== id);
                        if (wfocus === id) wfocus = null;
                        notify("Work deleted", "\"" + tg.x + "\" was removed from your work list.");
                        logActivity({ activity_type: "work_deleted", title: "Deleted work: " + tg.x });
                    } else {
                        tg.s = 0;
                        if (focus === id) focus = null;
                    }
                    editW = null; save(); saveW(); renderTodos(); paint(); return;
                }
                if (a === "s") {
                    const nm = $("we-n").value.trim(), s = parseD($("we-m").value);
                    if (s === null || s <= 0) { wnote("Work er jonno timer set korte hobe (e.g. 25 min ba 1:00)."); return; }
                    if (nm) tg.x = nm;
                    tg.target = s;
                    editW = null;
                    wnote("");
                    save(); saveW(); renderTodos(); paint();
                }
            };

            function addWork() {
                const v = $("wi").value.trim();
                const mRaw = $("wm").value.trim();
                if (!v) {
                    wnote("Work er nam likhun.");
                    $("wi").focus();
                    return;
                }
                if (!mRaw) {
                    wnote("Work er jonno timer set korte hobe must (e.g. 25 min ba 1:00).");
                    $("wm").focus();
                    return;
                }
                const s = parseD(mRaw);
                if (s === null || s <= 0) {
                    wnote("Sothik timer likhun (e.g. 25 min ba 1:00).");
                    $("wm").focus();
                    return;
                }
                M.push({ id: wid++, x: v, target: s, s: 0 });
                $("wi").value = "";
                $("wm").value = "";
                wnote("");
                saveW();
                paint();
                notify("Work added", "\"" + v + "\" was added with a " + mRaw + " timer.");
                logActivity({ activity_type: "work_created", title: "Created work: " + v, details: "Timer: " + mRaw });
            }
            $("wa").onclick = addWork;
            $("wi").onkeydown = $("wm").onkeydown = e => { if (e.key === "Enter") addWork(); };

            /* Attendance monthly calendar */
            const MN = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
            const FM = ["January","February","March","April","May","June","July","August","September","October","November","December"];
            const SCHED_START = @json(auth()->user()?->activeSchedule()?->start_date?->format('Y-m-d'));
            const ACTIVE_SCHED_ID = @json(auth()->user()?->activeSchedule()?->id);
            let AM = { y: CURRENT_YEAR, m: CURRENT_MONTH };
            const CUR = CURRENT_YEAR * 12 + CURRENT_MONTH;

            function renderAtt() {
                const y = AM.y, m = AM.m;
                const n = new Date(y, m + 1, 0).getDate();
                const off = new Date(y, m, 1).getDay();
                const cmp = y * 12 + m - CUR;
                const pr = W.tot ? W.done / W.tot : 0;

                let o = "SMTWTFS".split("").map(l => `<div class="wh">${l}</div>`).join("") + "<div></div>".repeat(off);
                let wk = 0, dn = 0, ontimeCount = 0, lateCount = 0;

                for (let d = 1; d <= n; d++) {
                    const wd = new Date(y, m, d).getDay();
                    const isWork = !OFF_DAY_NUMS.includes(wd);
                    const key = `${y}-${m + 1}-${d}`;
                    const iso = `${y}-${String(m + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                    const customSt = attStatus[key];
                    const isBeforeStart = Boolean(SCHED_START && iso < SCHED_START);
                    const isFuture = (cmp > 0) || (cmp === 0 && d > TODAY);

                    let cl = "c", st = "";
                    if (!isWork || (isBeforeStart && !customSt)) {
                        cl += " o";
                    } else if (isFuture) {
                        cl += " future-day";
                    } else {
                        wk++;
                        if (customSt === 'ontime') {
                            cl += " ontime";
                            ontimeCount++;
                            dn++;
                        } else if (customSt === 'late') {
                            cl += " late";
                            lateCount++;
                            dn++;
                        } else if (cmp === 0 && d === sel && pr > 0) {
                            cl += " p";
                            st = ` style="background:conic-gradient(var(--y) ${Math.round(pr * 100)}%, rgba(255,255,255,.12) 0)"`;
                        }
                    }
                    if (cmp === 0 && d === TODAY) cl += " t";
                    const statusTitle = isBeforeStart && !customSt ? 'Not configured' : (isFuture ? (isWork ? 'Upcoming shift' : 'Off day') : (customSt ? (customSt === 'ontime' ? 'On Time' : customSt === 'late' ? 'Late' : 'Working') : (isWork ? 'Working day' : 'Off day')));
                    o += `<div class="${cl}"${st} title="${d} - ${statusTitle}" data-cal-d="${d}" data-cal-iso="${iso}" style="cursor:pointer;">${d}</div>`;
                }
                $("cal").innerHTML = o;
                $("cal").querySelectorAll('[data-cal-iso]').forEach(el => {
                    el.style.cursor = 'pointer';
                    el.onclick = () => {
                        window.location.href = `{{ route('calendar.index') }}?view=day&date=${encodeURIComponent(el.dataset.calIso)}`;
                    };
                });
                $("cal").setAttribute("aria-label", "Attendance calendar for " + FM[m] + " " + y);
                $("ad").textContent = dn;
                if ($("a-ontime")) $("a-ontime").textContent = ontimeCount;
                if ($("a-late")) $("a-late").textContent = lateCount;
                $("al").textContent = Math.max(0, wk - dn);
                $("asub").textContent = MN[m] + " " + y + " · " + n + " days";
                $("amt").hidden = (cmp === 0);
            }

            /* Attendance is read-only from database API (no manual click/select to change) */
            function applyApiAttendanceRecords(records) {
                if (!records) return;
                Object.keys(records).forEach(dateStr => {
                    const parts = dateStr.split('-');
                    if (parts.length !== 3) return;
                    const key = `${+parts[0]}-${+parts[1]}-${+parts[2]}`;
                    const st = records[dateStr].status;
                    attStatus[key] = st === 'on_time' ? 'ontime' : st;
                });
                renderDays();
                renderAtt();
            }

            async function fetchAttendanceMonth(y, mZeroBased) {
                try {
                    const res = await fetch(`{{ route('api.attendance.status') }}?year=${y}&month=${mZeroBased + 1}`, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    applyApiAttendanceRecords(data.records);
                } catch(e) {}
            }

            window.addEventListener('wf:attendance-loaded', e => {
                if (e.detail && e.detail.records) applyApiAttendanceRecords(e.detail.records);
            });
            if (window.__wfAttendanceData && window.__wfAttendanceData.records) {
                applyApiAttendanceRecords(window.__wfAttendanceData.records);
            }

            const shiftM = k => {
                const t = new Date(AM.y, AM.m + k, 1);
                AM = { y: t.getFullYear(), m: t.getMonth() };
                renderAtt();
                fetchAttendanceMonth(AM.y, AM.m);
            };
            $("amp").onclick = () => shiftM(-1);
            $("amn").onclick = () => shiftM(1);
            $("amt").onclick = () => { AM = { y: CURRENT_YEAR, m: CURRENT_MONTH }; renderAtt(); fetchAttendanceMonth(AM.y, AM.m); };

            /* To-Do List */
            function renderTodos() {
                $("tl").innerHTML = T.length ? T.map(t => {
                    const ic = `<span class="wtd-ti">${esc(t.x[0].toUpperCase())}</span>`;
                    if (t.id === editT) {
                        return `<div class="wtd-td">${ic}<span class="wtd-tt"><input type="text" class="wtd-in wtd-tei" id="te" value="${esc(t.x)}" maxlength="120" aria-label="Edit task"></span><button class="wtd-sv" type="button" data-a="s" data-i="${t.id}">Save</button><button class="wtd-foc" type="button" data-a="n" data-i="${t.id}">Cancel</button></div>`;
                    }
                    return `<div class="wtd-td${t.d ? " d" : ""}">${ic}<span class="wtd-tt"><span class="tx">${esc(t.x)}</span></span>${t.d ? "" : `<button class="wtd-foc" type="button" data-a="f" data-i="${t.id}" aria-pressed="${t.id === focus}">${t.id === focus ? "Focused" : "Focus"}</button><button class="wtd-ed" type="button" data-a="e" data-i="${t.id}" aria-label="Edit task">${PEN}</button>`}<button class="wtd-del" type="button" data-a="x" data-i="${t.id}" aria-label="Delete task">&times;</button><button class="wtd-ck" type="button" data-a="c" data-i="${t.id}" aria-pressed="${t.d}" aria-label="${t.d ? "Mark not done" : "Mark done"}">${t.d ? "✓" : ""}</button></div>`;
                }).join("") : '<p class="wtd-empty">No tasks yet. Add your first one above.</p>';

                if (editT) {
                    const i = $("te");
                    if (i) { i.focus(); i.setSelectionRange(i.value.length, i.value.length); }
                }
            }

            function syncTodoToCalendar(action, todo) {
                try {
                    const calId = todo.calId || ("wtd-todo-" + todo.id);
                    todo.calId = calId;
                    let calEv = JSON.parse(localStorage.getItem("cal-planner") || "null");
                    if (!Array.isArray(calEv)) calEv = [];
                    const idx = calEv.findIndex(e => e.id === calId);

                    if (action === "delete") {
                        if (idx !== -1) calEv.splice(idx, 1);
                    } else if (action === "add") {
                        const dayNum = (typeof sel === "number" && sel > 0) ? sel : TODAY;
                        const mStr = String(CURRENT_MONTH + 1).padStart(2, "0");
                        const dStr = String(dayNum).padStart(2, "0");
                        const dateStr = `${CURRENT_YEAR}-${mStr}-${dStr}`;
                        const nowH = new Date().getHours();
                        const s = Math.min(1320, (nowH + 1) * 60);
                        const item = {
                            id: calId,
                            t: todo.x,
                            d: dateStr,
                            s: s,
                            e: s + 60,
                            c: "task",
                            l: "",
                            n: "",
                            x: !!todo.d
                        };
                        if (idx !== -1) calEv[idx] = item;
                        else calEv.push(item);
                    } else if (action === "update" && idx !== -1) {
                        calEv[idx].t = todo.x;
                        calEv[idx].x = !!todo.d;
                    }
                    localStorage.setItem("cal-planner", JSON.stringify(calEv));
                } catch (err) {}
            }

            function saveEditT(id) {
                const t = T.find(y => y.id === id), i = $("te");
                if (!t || !i) return;
                const v = i.value.trim();
                if (v) {
                    t.x = v;
                    syncTodoToCalendar("update", t);
                }
                editT = null;
                save();
                renderTodos();
                paint();
            }

            $("tl").onclick = e => {
                const b = e.target.closest("button");
                if (!b) return;
                const id = +b.dataset.i, t = T.find(y => y.id === id), a = b.dataset.a;
                if (!t) return;

                if (a === "c") {
                    t.d = !t.d;
                    if (t.d && focus === id) focus = null;
                    if (t.d) {
                        notify("To-Do completed", "\"" + t.x + "\" marked as done.");
                        logActivity({ activity_type: "todo_completed", title: "Completed task: " + t.x });
                    }
                    syncTodoToCalendar("update", t);
                    save();
                    const r = b.closest(".wtd-td");
                    r.classList.toggle("d", t.d);
                    b.setAttribute("aria-pressed", t.d);
                    b.textContent = t.d ? "✓" : "";
                    paint();
                    clearTimeout(rt);
                    rt = setTimeout(renderTodos, 650);
                    return;
                }
                if (a === "e") { editT = id; renderTodos(); return; }
                if (a === "n") { editT = null; renderTodos(); return; }
                if (a === "s") { saveEditT(id); return; }
                if (a === "f") {
                    focus = focus === id ? null : id;
                    if (focus !== null) wfocus = null;
                } else {
                    syncTodoToCalendar("delete", t);
                    T = T.filter(y => y.id !== id);
                    if (focus === id) focus = null;
                    if (editT === id) editT = null;
                    notify("To-Do deleted", "\"" + t.x + "\" was removed from your to-do list.");
                    logActivity({ activity_type: "todo_deleted", title: "Deleted task: " + t.x });
                }
                save(); saveW(); renderTodos(); paint();
            };

            function addTodo() {
                const v = $("ti").value.trim();
                if (!v) return;
                const todo = { id: nid++, x: v, d: false };
                syncTodoToCalendar("add", todo);
                T.push(todo);
                $("ti").value = "";
                save();
                renderTodos();
                paint();
                notify("To-Do added", "\"" + v + "\" was added to your to-do list.");
                logActivity({ activity_type: "todo_created", title: "Created task: " + v });
            }
            $("ta").onclick = addTodo;
            $("ti").onkeydown = e => { if (e.key === "Enter") addTodo(); };

            /* Master Paint Function */
            let ak = "";
            function paint() {
                $("wt").textContent = hms(W.rem);
                $("wl").textContent = W.tot ? (W.run ? "working…" : W.rem === 0 ? "shift complete" : "remaining") : "off day";
                fill("rw", W.tot ? (W.tot - W.rem) / W.tot : 0, W.run);

                $("wgo").classList.toggle("on", W.run);
                $("wgo").classList.toggle("is-off", !W.tot);
                $("wgo").setAttribute("aria-pressed", String(W.run));

                $("wkt").textContent = hms(W.done);
                $("brk").textContent = hms(B.used);

                $("bt").textContent = ms(B.rem);
                fill("rb", (B.tot - B.rem) / B.tot, B.run);

                $("bgo").classList.toggle("on", B.run);
                $("bgo").setAttribute("aria-pressed", String(B.run));
                $("bn").textContent = B.n;
                $("btot").textContent = ms(B.used);
                if ($("bal")) $("bal").textContent = Math.ceil(Math.max(0, ALLOW - B.used) / 60) + "m";

                const pct = W.tot ? Math.round((W.done / W.tot) * 100) : 0;
                if ($("psh")) $("psh").textContent = pct + "%";
                if ($("fs")) $("fs").style.width = pct + "%";
                if ($("trk-s")) $("trk-s").title = "Selected shift: " + pct + "%";

                const ck = AM.y + "-" + AM.m + ":" + sel + ":" + (W.tot ? Math.round((W.done / W.tot) * 100) : 0);
                if (ck !== ak) { ak = ck; renderAtt(); }

                const dn = T.filter(t => t.d).length;
                $("cnt").textContent = dn + "/" + T.length;
                $("tc").textContent = dn + "/" + T.length;
                renderWork();
            }

            function say(m) { $("note").textContent = m; }
            function notify(title, message) {
                window.dispatchEvent(new CustomEvent("wf:shift-notif", { detail: { title: title, message: message } }));
            }
            const wfCsrf = document.querySelector('meta[name="csrf-token"]')?.content || "";
            function logActivity(payload) {
                try {
                    fetch("/api/activities", {
                        method: "POST", credentials: "same-origin", keepalive: true,
                        headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": wfCsrf },
                        body: JSON.stringify(payload)
                    }).catch(() => {});
                } catch (e) {}
            }
            let workSessStart = null, breakSessStart = null;
            function applyTimerState(st) {
                if (!st) return;
                W.done = st.work_done_seconds || 0;
                W.rem = Math.max(0, W.tot - W.done);
                W.run = Boolean(st.work_running && W.rem > 0);
                B.used = st.break_used_seconds || 0;
                B.n = st.break_count || 0;
                B.run = Boolean(st.break_running);
                if (B.run && B.rem <= 0) B.rem = B.tot;
                last = Date.now();
                if (W.run) say("Work timer running");
                else if (B.run) say("Break running");
                paint();
            }
            function syncTimerFromServer() {
                fetch("/api/timer/state", { credentials: "same-origin", headers: { "Accept": "application/json" } })
                    .then(r => r.ok ? r.json() : null).then(applyTimerState).catch(() => {});
            }
            function callTimerApi(path, type) {
                fetch(path, {
                    method: "POST", credentials: "same-origin",
                    headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": wfCsrf },
                    body: JSON.stringify({ type })
                }).catch(() => {});
            }
            @php
              $wfUid = auth()->id();
              $wfToday = now()->startOfDay();
              $wfActW = \App\Models\ActivityLog::where('user_id', $wfUid)->where('activity_type', 'work_session')->whereNull('ended_at')->latest('id')->first();
              $wfActB = \App\Models\ActivityLog::where('user_id', $wfUid)->where('activity_type', 'break_session')->whereNull('ended_at')->latest('id')->first();
              $wfDoneW = (int) \App\Models\ActivityLog::where('user_id', $wfUid)->where('activity_type', 'work_session')->whereNotNull('ended_at')->where('started_at', '>=', $wfToday)->sum('duration_seconds')
                + ($wfActW && $wfActW->started_at ? max(0, (int) $wfActW->started_at->diffInSeconds(now())) : 0);
              $wfDoneB = (int) \App\Models\ActivityLog::where('user_id', $wfUid)->where('activity_type', 'break_session')->whereNotNull('ended_at')->where('started_at', '>=', $wfToday)->sum('duration_seconds')
                + ($wfActB && $wfActB->started_at ? max(0, (int) $wfActB->started_at->diffInSeconds(now())) : 0);
              $wfInitTimer = [
                'work_running' => (bool) $wfActW,
                'work_done_seconds' => $wfDoneW,
                'break_running' => (bool) $wfActB,
                'break_used_seconds' => $wfDoneB,
                'break_count' => (int) \App\Models\ActivityLog::where('user_id', $wfUid)->where('activity_type', 'break_session')->where('started_at', '>=', $wfToday)->count(),
              ];
            @endphp
            const INIT_TIMER = @json($wfInitTimer);
            applyTimerState(INIT_TIMER);

            $("wgo").onclick = () => {
                save(); saveW();
                if (!W.tot || W.rem <= 0) return;
                if (!W.run) {
                    if (!isWithinShiftWindow()) {
                        say("Timer available during shift (" + fmtShiftRange() + ")");
                        return;
                    }
                    W.run = true; B.run = false; last = Date.now();
                    say("Work timer running"); notify("Work timer started", "Your shift work timer is now running.");
                    callTimerApi("/api/timer/start", "work");
                } else {
                    W.run = false; last = Date.now();
                    say("Work paused"); notify("Work timer paused", "Your shift work timer was paused.");
                    callTimerApi("/api/timer/stop", "work");
                }
                paint();
            };

            $("bgo").onclick = () => {
                if (B.rem <= 0) B.rem = B.tot;
                if (!B.run) {
                    B.run = true; W.run = false; B.n++; last = Date.now();
                    say("Break started, work timer paused");
                    notify("Break started", "Break #" + B.n + " started (" + B.mins + " min). Work timer paused.");
                    callTimerApi("/api/timer/start", "break");
                } else {
                    B.run = false; last = Date.now();
                    say("Break paused"); notify("Break paused", "Your break timer was paused.");
                    callTimerApi("/api/timer/stop", "break");
                }
                paint();
            };

            document.querySelectorAll(".wtd-pre").forEach(b => b.onclick = () => {
                B.mins = +b.dataset.m;
                B.tot = B.rem = B.mins * 60;
                B.run = false;
                document.querySelectorAll(".wtd-pre").forEach(x => x.setAttribute("aria-pressed", x === b));
                paint();
            });

            let sv = 0;
            setInterval(() => {
                const n = Date.now(), dt = (n - last) / 1000;
                last = n;
                if (W.run) {
                    if (!isWithinShiftWindow()) {
                        W.run = false; save(); saveW();
                        say("Shift ended (" + fmtShiftRange() + "). Timer stopped.");
                        callTimerApi("/api/timer/stop", "work");
                        notify("Shift ended", "Your shift window ended. Daily work time saved.");
                        paint();
                        return;
                    }
                    const s = Math.min(dt, W.rem);
                    W.rem -= s;
                    W.done += s;
                    const ft = T.find(t => t.id === focus && !t.d), fw = M.find(m => m.id === wfocus);
                    if (ft) { ft.s = (ft.s || 0) + s; }
                    else if (fw) {
                        fw.s = (fw.s || 0) + s;
                        if (fw.target && fw.s >= fw.target && !fw.doneAlerted) {
                            fw.doneAlerted = true;
                            say("Target reached for " + fw.x + "!");
                        }
                    }
                    if ((ft || fw) && ++sv % 40 === 0) { save(); saveW(); }
                    if (W.rem <= 0) {
                        W.run = false; save(); say("Shift complete. Good work!");
                        callTimerApi("/api/timer/stop", "work");
                        notify("Shift complete", "Your shift timer finished. Good work!");
                    }
                }
                if (B.run) {
                    const s = Math.min(dt, B.rem);
                    B.rem -= s;
                    B.used += s;
                    if (B.rem <= 0) {
                        B.run = false; say("Break over. Resume your work timer.");
                        callTimerApi("/api/timer/stop", "break");
                        notify("Break over", "Your break is over. Resume your work timer.");
                    }
                }
                if (W.run || B.run) paint();
            }, 250);

            loadDay();
            renderTodos();
            renderAtt();

            /* ===== Live Flip Clock ===== */
            (function() {
                const prev = { H0:'', H1:'', M0:'', M1:'', S0:'', S1:'' };
                const prevPair = { H:'', M:'', S:'' };

                function triggerCardFlap(digitId, oldTxt, newTxt) {
                    if (window.innerWidth > 767) return;
                    const digitEl = document.getElementById(digitId);
                    const pairEl = digitEl ? digitEl.closest('.wtd-flip-pair') : null;
                    if (!pairEl || !oldTxt || oldTxt === newTxt) return;
                    pairEl.querySelectorAll('.wtd-flap-top, .wtd-flap-bot, .wtd-flap-static-bot').forEach(n => n.remove());
                    const pairHtml = (t) => '<i>' + t[0] + '</i><i>' + t[1] + '</i>';
                    const staticBot = document.createElement('div');
                    staticBot.className = 'wtd-flap-static-bot';
                    staticBot.innerHTML = pairHtml(oldTxt);
                    const topLeaf = document.createElement('div');
                    topLeaf.className = 'wtd-flap-top';
                    topLeaf.innerHTML = pairHtml(oldTxt);
                    const botLeaf = document.createElement('div');
                    botLeaf.className = 'wtd-flap-bot';
                    botLeaf.innerHTML = pairHtml(newTxt);
                    pairEl.appendChild(staticBot);
                    pairEl.appendChild(topLeaf);
                    pairEl.appendChild(botLeaf);
                    setTimeout(() => { staticBot.remove(); topLeaf.remove(); botLeaf.remove(); }, 390);
                }

                function flipDigit(el, newChar) {
                    if (!el) return;
                    let span = el.querySelector('span');
                    if (!span) {
                        el.innerHTML = '<span>' + newChar + '</span>';
                        return;
                    }
                    if (span.textContent === newChar) return;
                    if (window.innerWidth <= 767) {
                        span.textContent = newChar;
                        return;
                    }
                    // Animate out (desktop)
                    span.classList.remove('flip-in');
                    span.classList.add('flip-out');
                    setTimeout(() => {
                        span.textContent = newChar;
                        span.classList.remove('flip-out');
                        span.classList.add('flip-in');
                        setTimeout(() => span.classList.remove('flip-in'), 200);
                    }, 180);
                }

                function tickClock() {
                    const now  = new Date();
                    const h    = String(now.getHours()).padStart(2, '0');
                    const m    = String(now.getMinutes()).padStart(2, '0');
                    const s    = String(now.getSeconds()).padStart(2, '0');
                    const vals = { H0: h[0], H1: h[1], M0: m[0], M1: m[1], S0: s[0], S1: s[1] };

                    if (prevPair.H && prevPair.H !== h) triggerCardFlap('clkH0', prevPair.H, h);
                    if (prevPair.M && prevPair.M !== m) triggerCardFlap('clkM0', prevPair.M, m);
                    if (prevPair.S && prevPair.S !== s) triggerCardFlap('clkS0', prevPair.S, s);
                    prevPair.H = h; prevPair.M = m; prevPair.S = s;

                    ['H0','H1','M0','M1','S0','S1'].forEach(k => {
                        const el = document.getElementById('clk' + k);
                        if (el && vals[k] !== prev[k]) {
                            flipDigit(el, vals[k]);
                            prev[k] = vals[k];
                        }
                    });
                }

                // Initial fast fill
                const nowInit = new Date();
                const hI = String(nowInit.getHours()).padStart(2, '0');
                const mI = String(nowInit.getMinutes()).padStart(2, '0');
                const sI = String(nowInit.getSeconds()).padStart(2, '0');
                prevPair.H = hI; prevPair.M = mI; prevPair.S = sI;
                const vI = { H0: hI[0], H1: hI[1], M0: mI[0], M1: mI[1], S0: sI[0], S1: sI[1] };
                ['H0','H1','M0','M1','S0','S1'].forEach(k => {
                    const el = document.getElementById('clk' + k);
                    if (el) {
                        el.innerHTML = '<span>' + vI[k] + '</span>';
                        prev[k] = vI[k];
                    }
                });

                setInterval(tickClock, 1000);
            })();

            /* ===== Notification Bell Logic (open/close only; data, read & clear are handled by the global DB-backed module) ===== */
            (function() {
                const btn   = document.getElementById('notifBtn');
                const drop  = document.getElementById('notifDrop');

                if (!btn) return;

                // Toggle dropdown
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    drop.classList.toggle('open');
                });

                // Close on outside click
                document.addEventListener('click', function(e) {
                    if (!document.getElementById('notifWrap').contains(e.target)) {
                        drop.classList.remove('open');
                    }
                });
            })();

            /* ===== Subtle Premium Button Click Sound (Web Audio API) ===== */
            (function() {
                let audioCtx = null;
                function playClickSound() {
                    try {
                        if (!audioCtx) {
                            const AudioContext = window.AudioContext || window.webkitAudioContext;
                            if (AudioContext) audioCtx = new AudioContext();
                        }
                        if (audioCtx && audioCtx.state === 'suspended') {
                            audioCtx.resume();
                        }
                        if (!audioCtx) return;

                        const osc = audioCtx.createOscillator();
                        const gain = audioCtx.createGain();

                        // Modern tactile mechanical/bubble click
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(800, audioCtx.currentTime);
                        osc.frequency.exponentialRampToValueAtTime(350, audioCtx.currentTime + 0.04);

                        gain.gain.setValueAtTime(0.12, audioCtx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.04);

                        osc.connect(gain);
                        gain.connect(audioCtx.destination);

                        osc.start();
                        osc.stop(audioCtx.currentTime + 0.045);
                    } catch(e) {}
                }

                // Global listener on all buttons or interactive clickable elements
                document.addEventListener('click', function(e) {
                    const btn = e.target.closest('button, .wtd-btn, .wtd-pre, .wtd-mnb, a.btn-lodge-primary');
                    if (btn) {
                        playClickSound();
                    }
                }, true);
            })();

            /* ===== Top Capsule Search Bar with Keyboard & Navigation ===== */
            (function() {
                const data = [
                    ["Settings", "Page", "{{ route('settings.schedule') }}"],
                    ["Profile", "Page", "{{ route('profile.edit') }}"],
                    ["Schedules", "Page", "{{ route('schedules.index') }}"],
                    ["Generate Schedule", "Page", "{{ route('setup.wizard') }}"],
                    ["Shifts", "Page", "{{ route('shifts.index') }}"],
                    ["Calendar", "Page", "{{ route('calendar.index') }}"],
                    ["Notes", "Page", "{{ route('notes.index') }}"],
                    ["Reports", "Page", "{{ route('reports.index') }}"],
                    ["Dashboard", "Page", "{{ route('dashboard') }}"],
                    ["Attendance", "Tasks", "#asub"],
                    ["Work Timer", "Tasks", "#h2"],
                    ["Break Timer", "Tasks", "#h3"]
                ];

                const sb = document.getElementById('sb');
                const q = document.getElementById('q');
                const list = document.getElementById('list');
                const clearBtn = document.getElementById('x');
                const wrap = document.getElementById('searchWrap');

                if (!sb || !q || !list) return;

                let idx = -1;

                function render() {
                    const v = q.value.trim().toLowerCase();
                    sb.classList.toggle('has', q.value !== '');
                    if (!v) {
                        list.classList.remove('show');
                        return;
                    }
                    const m = data.filter(d => d[0].toLowerCase().includes(v));
                    list.innerHTML = m.length ? m.map(d => {
                        const i = d[0].toLowerCase().indexOf(v);
                        return `<li data-v="${d[0]}" data-url="${d[2]}">
                            <span class="match-title">${d[0].slice(0, i)}<b>${d[0].slice(i, i + v.length)}</b>${d[0].slice(i + v.length)}</span>
                            <span class="t">${d[1]}</span>
                        </li>`;
                    }).join('') : '<div class="empty">No results found</div>';
                    list.classList.add('show');
                    idx = -1;
                }

                q.addEventListener('input', render);
                q.addEventListener('focus', render);

                q.addEventListener('keydown', e => {
                    const li = [...list.querySelectorAll('li')];
                    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                        e.preventDefault();
                        if (!li.length) return;
                        idx = (idx + (e.key === 'ArrowDown' ? 1 : -1) + li.length) % li.length;
                        li.forEach((n, i) => n.classList.toggle('on', i === idx));
                    } else if (e.key === 'Enter') {
                        e.preventDefault();
                        const targetLi = li[idx] || li[0];
                        if (targetLi && targetLi.dataset.url) {
                            window.location.href = targetLi.dataset.url;
                        }
                    } else if (e.key === 'Escape') {
                        q.blur();
                        list.classList.remove('show');
                    }
                });

                list.addEventListener('mousedown', e => {
                    const li = e.target.closest('li');
                    if (li && li.dataset.url) {
                        window.location.href = li.dataset.url;
                    }
                });

                if (clearBtn) {
                    clearBtn.onclick = () => {
                        q.value = '';
                        render();
                        q.focus();
                    };
                }

                // Global '/' shortcut to focus search input
                addEventListener('keydown', e => {
                    if (e.key === '/' && document.activeElement !== q && !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
                        e.preventDefault();
                        q.focus();
                    }
                });

                // Click outside to close dropdown
                addEventListener('click', e => {
                    if (wrap && !e.target.closest('#searchWrap')) {
                        list.classList.remove('show');
                    }
                });
            })();

            /* ===== Mobile Chronograph Dial Sync (Timer & Break) ===== */
            (function() {
                const NS = 'http://www.w3.org/2000/svg';
                function buildChronoTicks(groupId) {
                    const g = document.getElementById(groupId);
                    if (!g || g.childNodes.length) return;
                    for (let i = 0; i < 60; i++) {
                        const major = i % 5 === 0;
                        const ang = (i * 6) * Math.PI / 180;
                        const r1 = major ? 95 : 100;
                        const r2 = 106;
                        const line = document.createElementNS(NS, 'line');
                        line.setAttribute('x1', (120 + r1 * Math.cos(ang)).toFixed(2));
                        line.setAttribute('y1', (120 + r1 * Math.sin(ang)).toFixed(2));
                        line.setAttribute('x2', (120 + r2 * Math.cos(ang)).toFixed(2));
                        line.setAttribute('y2', (120 + r2 * Math.sin(ang)).toFixed(2));
                        line.setAttribute('stroke', major ? 'rgba(255,255,255,0.45)' : 'rgba(255,255,255,0.16)');
                        line.setAttribute('stroke-width', major ? '1.8' : '1');
                        line.setAttribute('stroke-linecap', 'round');
                        g.appendChild(line);
                    }
                }
                buildChronoTicks('wChTicks');
                buildChronoTicks('bChTicks');

                function parseHMS(txt) {
                    const parts = (txt || '00:00:00').trim().split(':').map(p => p.padStart(2, '0'));
                    if (parts.length === 2) return ['00', parts[0], parts[1]];
                    return [parts[0] || '00', parts[1] || '00', parts[2] || '00'];
                }

                function syncDial(srcId, btnId, hId, mId, sId, stateId, progId, totalSecsFallback) {
                    const src = document.getElementById(srcId);
                    const btn = document.getElementById(btnId);
                    if (!src || !btn) return;
                    const [hh, mm, ss] = parseHMS(src.textContent);
                    const hEl = document.getElementById(hId);
                    const mEl = document.getElementById(mId);
                    const sEl = document.getElementById(sId);
                    const stEl = document.getElementById(stateId);
                    const pgEl = document.getElementById(progId);
                    if (hEl && hEl.textContent !== hh) hEl.textContent = hh;
                    if (mEl && mEl.textContent !== mm) mEl.textContent = mm;
                    if (sEl && sEl.textContent !== ss) sEl.textContent = ss;
                    const running = btn.getAttribute('aria-pressed') === 'true';
                    const stTxt = running ? 'RUNNING' : 'PAUSED';
                    if (stEl && stEl.textContent !== stTxt) stEl.textContent = stTxt;
                    if (pgEl) {
                        const rem = (+hh * 3600) + (+mm * 60) + (+ss);
                        const tot = Math.max(totalSecsFallback, rem, 1);
                        const frac = Math.max(0.05, Math.min(1, rem / tot));
                        const off = (703.7 * (1 - frac)).toFixed(1);
                        if (pgEl.getAttribute('stroke-dashoffset') !== off) {
                            pgEl.setAttribute('stroke-dashoffset', off);
                        }
                    }
                }

                const syncAll = () => {
                    syncDial('wt', 'wgo', 'wChH', 'wChM', 'wChS', 'wChState', 'wChProg', 7 * 3600);
                    syncDial('bt', 'bgo', 'bChH', 'bChM', 'bChS', 'bChState', 'bChProg', 15 * 60);
                };
                syncAll();

                const textObs = new MutationObserver(syncAll);
                ['wt', 'bt'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) textObs.observe(el, { childList: true, characterData: true, subtree: true });
                });
                const attrObs = new MutationObserver(syncAll);
                ['wgo', 'bgo'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) attrObs.observe(el, { attributes: true, attributeFilter: ['aria-pressed'] });
                });
            })();
        })();
    </script>
    @endpush
</x-layouts.app>
