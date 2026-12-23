<x-layouts.app>
    <x-slot:title>Active Shifts</x-slot:title>
    <x-slot:header>Shifts</x-slot:header>

    @push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style>
      .shifts-page-wrapper {
        --bg: #060608;
        --card: #151518;
        --line: #26262c;
        --text: #f5f5f7;
        --muted: #a3a3ad;
        --orange: #ff6a35;
        --font-display: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
        --font-mono: "JetBrains Mono", ui-monospace, Menlo, Consolas, monospace;
        color-scheme: dark;
        font-family: var(--font-display);
        color: var(--text);
        width: 100%;
        padding: 8px 12px 32px 6px;
      }

      .shifts-page-wrapper .topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 36px;
      }
      @media (max-width: 767px), (max-height: 500px) and (pointer: coarse) {
        .shifts-page-wrapper { padding: 0 !important; }
        .shifts-page-wrapper .topbar { display: none !important; }
      }
      .shifts-page-wrapper .topbar h1 {
        margin: 0;
        font-size: 32px;
        font-weight: 800;
        letter-spacing: -0.04em;
        line-height: 1.1;
        color: #fff;
      }
      .shifts-page-wrapper .tools {
        display: flex;
        align-items: center;
        gap: 12px;
      }
      .shifts-page-wrapper .search {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 280px;
        max-width: 100%;
        height: 42px;
        padding: 0 10px 0 16px;
        border-radius: 999px;
        background: #121923;
        border: 1px solid #222c3b;
        color: #8da0bd;
        transition: border-color .15s;
      }
      .shifts-page-wrapper .search:focus-within { border-color: #8b5cf6; }
      .shifts-page-wrapper .search input {
        flex: 1;
        min-width: 0;
        background: none;
        border: 0;
        outline: 0;
        color: var(--text);
        font: 400 13.5px var(--font-display);
      }
      .shifts-page-wrapper .search input::placeholder { color: #6f829f; }
      .shifts-page-wrapper .search kbd {
        font: 500 12px var(--font-mono);
        color: #aab6cc;
        background: #1a2230;
        border: 1px solid #2b3648;
        border-radius: 6px;
        padding: 2px 7px;
      }
      .shifts-page-wrapper .icon-btn {
        position: relative;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 0;
        background: none;
        color: #9aa6b8;
        cursor: pointer;
        display: grid;
        place-items: center;
        padding: 0;
        transition: color .15s, background .15s;
      }
      .shifts-page-wrapper .icon-btn:hover { color: #fff; background: #131b28; }
      .shifts-page-wrapper .dot {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ef4444;
      }
      .shifts-page-wrapper .dot[hidden] { display: none; }

      /* Grid layout - left aligned with sidebar, matching card aspect ratio */
      .shifts-grid {
        width: 100%;
        max-width: 1100px;
        display: grid;
        grid-template-columns: repeat(3, minmax(280px, 330px));
        justify-content: start;
        gap: 32px;
        align-items: center;
        margin: 0;
        padding: 42px 0 60px;
      }

      @media (max-width: 1180px) {
        .shifts-grid { grid-template-columns: repeat(2, minmax(280px, 330px)); padding-top: 30px; }
      }
      @media (max-width: 720px) {
        .shifts-grid { grid-template-columns: minmax(0, 330px); padding-top: 20px; }
      }

      /* ---------- card ---------- */
      .shifts-grid .card {
        --glow: #0e4d8a; --chip: #1479c9; --accent: #3da2ff;
        position: relative; overflow: hidden;
        border-radius: 24px; padding: 22px 20px 22px;
        border: 1px solid rgba(255,255,255,.06);
        background:
          radial-gradient(90% 38% at 50% 0%, color-mix(in srgb, var(--glow) 75%, transparent), transparent 100%),
          linear-gradient(180deg, color-mix(in srgb, var(--glow) 22%, #151518) 0%, #151518 42%, #131316 100%);
        box-shadow: 0 20px 50px rgba(0,0,0,.45);
        transition: transform .2s, box-shadow .2s, border-color .2s, opacity .2s;
        display: flex; flex-direction: column; min-height: 400px;
        container-type: inline-size;
        touch-action: pan-y; cursor: pointer;
        --cardbg: #141417; background-origin: border-box; background-repeat: no-repeat;
      }
      .shifts-grid .card[data-accent="purple"] { --glow: #4b3b98; --chip: #8b5cf6; --accent: #a78bfa; }
      .shifts-grid .card[data-accent="grey"] { --glow: #4a4a52; --chip: #3b3b44; --accent: #c4c4cc; }
      .shifts-grid .card:hover { transform: translateY(-6px); border-color: color-mix(in srgb, var(--accent) 45%, transparent); box-shadow: 0 28px 70px rgba(0,0,0,.6); }
      .shifts-grid .card.off { --glow: #000; --chip: #222; --accent: #7a7a85; background: #0b0b0d; border-color: rgba(255,255,255,.05); --cardbg: #0b0b0d; }

      .shifts-grid .card::after {
        content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 115px; pointer-events: none; z-index: 0;
        background: linear-gradient(to top, var(--cardbg) 0, var(--cardbg) 76px, transparent 115px);
      }

      .shifts-grid .card .deco {
        position: absolute; top: 46%; left: 0; right: auto; width: calc(60cqw + 24px); height: auto;
        aspect-ratio: 200 / 560; transform: translateY(-50%); opacity: .65; pointer-events: none; overflow: visible;
      }

      .shifts-grid .card .ctrls {
        position: absolute; top: 12px; right: 12px; width: auto; z-index: 3;
        display: flex; align-items: center; gap: 6px; justify-content: flex-end;
      }
      .shifts-grid .remove { width: 24px; height: 24px; border-radius: 50%; border: 0; background: rgba(255,255,255,.04); color: var(--muted); cursor: pointer; display: grid; place-items: center; padding: 0; transition: background .15s, color .15s; }
      .shifts-grid .remove:hover { color: #ff7a7a; background: rgba(239,68,68,.12); }
      .shifts-grid .remove svg { width: 14px; height: 14px; }

      .shifts-grid .card .title {
        display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin: 12px 0 2px;
        padding-left: calc(57.6cqw + 4px); padding-right: 22px; justify-content: flex-end; position: relative; z-index: 1; text-align: right;
      }
      .shifts-grid .card .title h2 {
        margin: 0; min-width: 0; max-width: 100%; text-align: right; font-size: 18px; line-height: 1.2;
        overflow: hidden; overflow-wrap: anywhere; display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; line-clamp: 2;
        color: #fff; font-weight: 600; letter-spacing: -0.01em;
      }
      .shifts-grid .card.featured .title h2 { font-size: 22px; }

      .shifts-grid .card .desc {
        position: absolute; left: 16px; right: 16px; bottom: 62px; min-height: 0;
        text-align: center; font-size: 11.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-shadow: none;
        margin: 0; color: #c9c9d1; line-height: 1.35; z-index: 1;
      }
      .shifts-grid .card.featured .desc { font-size: 12px; bottom: 66px; }

      .shifts-grid .card .value {
        position: absolute; left: 4cqw; top: 46%; transform: translateY(-50%); margin: 0;
        display: flex; flex-direction: row; align-items: baseline; gap: 0; line-height: 1; z-index: 1;
      }
      .shifts-grid .card .value b {
        font-size: 19cqw; font-weight: 400; margin-right: -0.1em; font-variant-numeric: tabular-nums; color: #fff; letter-spacing: -0.02em;
      }
      .shifts-grid .card.featured .value b { font-size: 23cqw; }
      .shifts-grid .card .value span { font-size: calc(8.5px + 1.2cqw); position: relative; top: -2px; color: var(--muted); }
      .shifts-grid .card.featured .value span { font-size: calc(9px + 1.3cqw); }
      .shifts-grid .card .value span small { display: block; font-size: inherit; line-height: 1.25; margin-top: 2px; }

      .shifts-grid .card .rows {
        position: absolute; right: 20px; top: 46%; bottom: auto; transform: translateY(-50%); margin: 0; padding: 0;
        list-style: none; display: flex; flex-direction: column; justify-content: flex-start; gap: 20px;
        max-width: calc(100% - 57.6cqw - 46px); text-align: right; z-index: 1;
      }
      .shifts-grid .card .rows li { display: flex; flex-direction: column; align-items: flex-end; gap: 0; font-size: 18px; color: var(--muted); }
      .shifts-grid .card.featured .rows li { font-size: 22px; }
      .shifts-grid .card .rows li span b { display: block; margin-top: 2px; color: #fff; font-family: var(--font-display); font-weight: 500; font-size: 9.5px; letter-spacing: 0; }
      .shifts-grid .card.featured .rows li span b { font-size: 10.5px; }

      .shifts-grid .card .edit {
        margin-top: auto; position: relative; z-index: 1;
        height: 32px; width: 44%; min-width: 90px; align-self: center; font-size: 12px; font-weight: 600;
        border-radius: 8px; border: 0; background: #26262b; color: #fff; box-shadow: none; text-shadow: none;
        cursor: pointer; transition: background .15s; font-family: var(--font-display);
        display: inline-flex; align-items: center; justify-content: center; text-decoration: none;
      }
      .shifts-grid .card .edit:hover { background: var(--chip); }

      /* middle card: featured / scaled up */
      .shifts-grid .card.featured { padding: 24px 22px 24px; border-radius: 26px; min-height: 440px; }

      /* Half-ring counter-rotation animations (180deg back and forth) */
      @keyframes orbitHalfCW {
        0% { transform: rotate(-90deg); }
        50% { transform: rotate(90deg); }
        100% { transform: rotate(-90deg); }
      }
      @keyframes orbitHalfCCW {
        0% { transform: rotate(90deg); }
        50% { transform: rotate(-90deg); }
        100% { transform: rotate(90deg); }
      }

      .orb-cw {
        animation: orbitHalfCW ease-in-out infinite;
      }
      .orb-ccw {
        animation: orbitHalfCCW ease-in-out infinite;
      }

      /* When unselected / off: slow down and smoothly stop */
      .shifts-grid .card.off .orb-cw,
      .shifts-grid .card.off .orb-ccw {
        animation-play-state: paused !important;
        transition: transform 1.2s cubic-bezier(0.2, 0.8, 0.4, 1);
        transform: rotate(0deg) !important;
      }

      @keyframes slideIn { from { opacity: 0; transform: translateX(40px) scale(.98); } to { opacity: 1; transform: none; } }
      .shifts-grid .card.enter { animation: slideIn .5s cubic-bezier(.2,.8,.2,1) backwards; animation-delay: calc(var(--i, 0) * 80ms); }

      .shifts-page-wrapper .empty { grid-column: 1 / -1; text-align: center; color: var(--muted); padding: 60px 0; font-size: 14px; }

      /* Modal and toast */
      #confirmDlg { background: #17171a; color: var(--text); border: 1px solid var(--line); border-radius: 18px; padding: 22px; width: min(300px, calc(100% - 32px)); box-shadow: 0 30px 80px rgba(0,0,0,.6); }
      #confirmDlg::backdrop { background: rgba(4,4,8,.72); }
      #confirmDlg h3 { font-size: 17px; margin: 0 0 18px; color: #fff; }
      .confirm-actions { display: flex; justify-content: flex-end; gap: 10px; }
      .confirm-actions button { font: 600 13px var(--font-display); border-radius: 999px; padding: 8px 16px; cursor: pointer; }
      .btn-ghost { background: none; border: 1px solid var(--line); color: var(--muted); }
      .btn-danger { background: #e5484d; border: 0; color: #fff; }
      .btn-danger:hover { background: #f0585d; }
    </style>
    @endpush

    @php
      $shiftsData = $shifts->map(function($s, $idx) {
          $accents = ['blue', 'purple', 'grey'];
          $startStr = \Carbon\Carbon::parse($s->start_time)->format('H:i');
          $endStr = \Carbon\Carbon::parse($s->end_time)->format('H:i');
          $startMin = (int)substr($startStr, 0, 2) * 60 + (int)substr($startStr, 3, 2);
          $endMin = (int)substr($endStr, 0, 2) * 60 + (int)substr($endStr, 3, 2);
          $diff = $endMin - $startMin;
          if ($diff <= 0) $diff += 1440;
          $netMin = max(0, $diff - (int)$s->default_break_minutes);
          $hours = floor($netMin / 60);
          $mins = $netMin % 60;

          return [
              'id' => $s->id,
              'name' => $s->shift_name,
              'desc' => $s->description ?? 'Standard configured work shift',
              'start' => $startStr,
              'end' => $endStr,
              'brk' => (int)$s->default_break_minutes,
              'on' => (bool)$s->is_active,
              'accent' => $accents[$idx % 3],
              'color' => $s->color_code ?: '#8b5cf6',
              'hours' => $hours,
              'mins' => $mins,
              'edit_url' => route('shifts.edit', $s),
              'delete_url' => route('shifts.destroy', $s),
              'toggle_url' => route('shifts.toggle', $s),
          ];
      })->toArray();
    @endphp

    <div class="shifts-page-wrapper">
        <div class="topbar" role="banner">
            <h1>Active Shifts</h1>
            <div class="tools">
                <label class="search" for="q">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input id="q" type="search" placeholder="Search..." autocomplete="off">
                    <kbd>/</kbd>
                </label>
                <button class="icon-btn" type="button" aria-label="Change language" title="Language">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h9M8.5 4v2M6 6c.5 3 2.5 5.5 5.5 7M12 6c-.5 3-3 5.8-7 7.5"/><path d="m13 20 3.5-8 3.5 8M14.3 17h4.4"/></svg>
                </button>
                <button class="icon-btn" type="button" aria-label="Theme" title="Theme">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M5.3 18.7l1.4-1.4M17.3 6.7l1.4-1.4"/></svg>
                </button>
                <button class="icon-btn" type="button" id="bell" aria-label="Notifications" title="Notifications">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 16V11a6 6 0 1 1 12 0v5l1.5 2h-15L6 16Z"/><path d="M10 21h4"/></svg>
                    <span class="dot" id="bellDot"></span>
                </button>
            </div>
        </div>

        <main class="shifts-grid" id="grid" aria-live="polite"></main>
    </div>

    <dialog id="confirmDlg" aria-labelledby="cTitle">
        <h3 id="cTitle">Delete this shift?</h3>
        <div class="confirm-actions">
            <button class="btn-ghost" type="button" id="cCancel">Cancel</button>
            <form id="deleteForm" method="POST" style="display:inline;margin:0;">
                @csrf
                @method('DELETE')
                <button class="btn-danger" type="submit" id="cOk">Delete</button>
            </form>
        </div>
    </dialog>

    @push('scripts')
    <script>
      var shifts = <?= json_encode($shiftsData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
      var query = "", popId = 0, animateIn = true;

      function toMin(t) { var p = t.split(":"); return (+p[0]) * 60 + (+p[1]); }
      function netMin(s) {
        var d = toMin(s.end) - toMin(s.start);
        if (d <= 0) d += 1440;
        return Math.max(0, d - s.brk);
      }
      function esc(s) { return String(s||'').replace(/[&<>"]/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]; }); }

      function deco(s) {
        var cx = -74, cy = 280, fid = "f" + s.id, bid = "b" + s.id, rid = "r" + s.id;
        // Scale shift hours to a more elegant, slow orbit (e.g. 7h -> 14s, 6h -> 12s)
        var nm = netMin(s);
        var hours = +(nm / 60).toFixed(2);
        var dur = Math.max(8, hours * 2);

        function pos(min, r) {
          var a = (28 + (min / 1440) * 72) * Math.PI / 180;
          return [cx + r * Math.sin(a), cy - r * Math.cos(a)];
        }
        var h = pos(toMin(s.start), 228), m = pos(toMin(s.end), 206);

        function ball(p, animClass, duration) {
          var o = 'transform-origin:' + cx + 'px ' + cy + 'px;animation-duration:' + duration + 's;';
          return '<g class="' + animClass + '" style="' + o + '">' +
            '<circle cx="' + (p[0] + 1.2).toFixed(1) + '" cy="' + (p[1] + 2.4).toFixed(1) + '" r="7" fill="#000" opacity=".4"/>' +
            '<circle cx="' + p[0].toFixed(1) + '" cy="' + p[1].toFixed(1) + '" r="7" fill="url(#' + bid + ')"/></g>';
        }
        function ring(r, w, o) { return '<circle cx="' + cx + '" cy="' + cy + '" r="' + r + '" stroke-width="' + w + '" opacity="' + o + '"/>'; }
        return '<svg class="deco" viewBox="0 0 200 560" aria-hidden="true"><defs>' +
          '<filter id="' + fid + '" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="7"/></filter>' +
          '<linearGradient id="' + rid + '" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f6f6f9"/><stop offset=".42" stop-color="#9b9ba5"/><stop offset=".58" stop-color="#c8c8cf"/><stop offset="1" stop-color="#5a5a63"/></linearGradient>' +
          '<radialGradient id="' + bid + '" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#fff"/><stop offset=".5" stop-color="#cfd2da"/><stop offset="1" stop-color="#5b5e68"/></radialGradient></defs>' +
          '<circle cx="' + cx + '" cy="' + cy + '" r="251" fill="none" stroke-width="5" opacity=".35" filter="url(#' + fid + ')" style="stroke:var(--accent)"/>' +
          '<circle cx="' + cx + '" cy="' + cy + '" r="247" fill="#000" fill-opacity=".42"/>' +
          '<g fill="none" style="stroke:var(--accent)">' + ring(228, 1.8, .55) + ring(206, 1.8, .55) + ring(184, 1.8, .6) + '</g>' +
          '<circle cx="' + cx + '" cy="' + cy + '" r="184" fill="#000" fill-opacity=".35"/>' +
          '<circle cx="' + cx + '" cy="' + cy + '" r="250" fill="none" stroke="url(#' + rid + ')" stroke-width="3.5"/>' +
          '<circle cx="' + cx + '" cy="' + cy + '" r="247.5" fill="none" stroke="#000" stroke-opacity=".5" stroke-width="1"/>' +
          ball(h, 'orb-cw', dur) + ball(m, 'orb-ccw', dur) + '</svg>';
      }

      function countUp(el, to) {
        if (window.matchMedia && matchMedia("(prefers-reduced-motion: reduce)").matches) { el.textContent = to; return; }
        var t0 = null, dur = 1000;
        el.textContent = 0;
        function step(ts) {
          if (t0 === null) t0 = ts;
          var k = Math.min(1, (ts - t0) / dur), e = 1 - Math.pow(1 - k, 3);
          el.textContent = Math.round(to * e);
          if (k < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      }

      var SHIFT_THEMES = {
        '#8b5cf6': { glow: '#4b3b98', chip: '#8b5cf6', accent: '#a78bfa' },
        '#3b82f6': { glow: '#0e4d8a', chip: '#1479c9', accent: '#3da2ff' },
        '#00d2d3': { glow: '#07595b', chip: '#00a8a9', accent: '#00d2d3' },
        '#0d9488': { glow: '#07595b', chip: '#0d9488', accent: '#2dd4bf' },
        '#10b981': { glow: '#064e3b', chip: '#059669', accent: '#34d399' },
        '#f59e0b': { glow: '#78350f', chip: '#d97706', accent: '#fbbf24' },
        '#ef4444': { glow: '#7f1d1d', chip: '#dc2626', accent: '#f87171' },
        '#ec4899': { glow: '#701a47', chip: '#db2777', accent: '#f472b6' },
        '#64748b': { glow: '#334155', chip: '#475569', accent: '#94a3b8' }
      };
      function shiftThemeVars(hex) {
        if (!hex) return '';
        var clean = String(hex).toLowerCase();
        var t = SHIFT_THEMES[clean];
        if (!t) {
          var c = clean.replace('#', '');
          if (c.length === 3) c = c[0]+c[0]+c[1]+c[1]+c[2]+c[2];
          var num = parseInt(c, 16);
          if (!isNaN(num)) {
            var r = (num >> 16) & 255, g = (num >> 8) & 255, b = num & 255;
            var sh = function(f){ return '#' + [r,g,b].map(function(v){ return Math.min(255, Math.max(0, Math.round(v*f))).toString(16).padStart(2,'0'); }).join(''); };
            t = { glow: sh(0.38), chip: sh(0.8), accent: hex };
          }
        }
        return t ? ';--glow:' + t.glow + ';--chip:' + t.chip + ';--accent:' + t.accent : '';
      }

      function render() {
        var g = document.getElementById("grid");
        var term = query.trim().toLowerCase();
        var shown = shifts.filter(function (s) { return !term || (s.name + " " + s.desc).toLowerCase().indexOf(term) > -1; });
        if (!shown.length) {
          g.innerHTML = '<p class="empty">' + (shifts.length ? 'No shifts match your search.' : 'No shifts configured yet.') + '</p>';
          return;
        }
        g.innerHTML = shown.map(function (s, i) {
          var nm = netMin(s), net = Math.floor(nm / 60), netRest = nm % 60 ? "<small>" + (nm % 60) + " Min</small>" : "";
          var cVars = s.on ? shiftThemeVars(s.color) : '';
          return '<article class="card' + (s.on ? "" : " off") + (s.on ? " featured" : "") + (s.id === popId ? " pop" : "") + (animateIn ? " enter" : "") + '" style="--i:' + i + cVars + '" data-id="' + s.id + '" data-accent="' + s.accent + '">' +
            deco(s) +
            '<div class="ctrls">' +
              '<button class="remove" type="button" data-act="remove" aria-label="Remove ' + esc(s.name) + '"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="10" cy="10" r="8"/><path d="M6.5 10h7"/></svg></button>' +
            '</div>' +
            '<div class="title"><h2 title="' + esc(s.name) + '">' + esc(s.name) + '</h2></div>' +
            '<p class="desc" title="' + esc(s.desc) + '">' + esc(s.desc) + '</p>' +
            '<div class="value"><b>' + net + '</b><span>Hours' + netRest + '</span></div>' +
            '<ul class="rows">' +
              '<li><span>Time <b>' + s.start + ' - ' + s.end + '</b></span></li>' +
              '<li><span>Break <b>' + s.brk + ' Min</b></span></li>' +
            '</ul>' +
            '<a class="edit" href="' + s.edit_url + '">Edit</a>' +
          '</article>';
        }).join("");

        g.querySelectorAll(".card.enter .value b, .card.pop .value b").forEach(function (b) { countUp(b, +b.textContent); });
        animateIn = false;
      }

      var grid = document.getElementById("grid");
      grid.addEventListener("click", function (e) {
        var card = e.target.closest(".card"); if (!card) return;
        var id = +card.dataset.id, act = e.target.closest("[data-act]");
        act = act && act.dataset.act;
        if (act === "remove") {
          e.stopPropagation();
          askRemove(id);
        } else if (!act && !e.target.closest("a, button, input")) {
          toggleShiftState(id);
        }
      });

      function toggleShiftState(id) {
        var s = shifts.find(function(x){ return x.id === id; });
        if (!s) return;
        var nextState = !s.on;
        s.on = nextState;
        popId = nextState ? id : 0;
        render();
        popId = 0;

        fetch(s.toggle_url, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
          }
        }).then(function(res){ return res.json(); })
          .then(function(data){
            if (data.success && s.on !== data.is_active) {
              s.on = data.is_active;
              render();
            }
          }).catch(function(){
            s.on = !nextState;
            render();
          });
      }

      var confirmDlg = document.getElementById("confirmDlg"), deleteForm = document.getElementById("deleteForm");
      function askRemove(id) {
        var s = shifts.find(function(x){ return x.id === id; });
        if (!s) return;
        deleteForm.action = s.delete_url;
        if (confirmDlg.showModal) confirmDlg.showModal(); else confirmDlg.setAttribute("open", "");
      }
      document.getElementById("cCancel").addEventListener("click", function () { confirmDlg.close(); });

      var q = document.getElementById("q");
      q.addEventListener("input", function () { query = q.value; render(); });
      document.addEventListener("keydown", function (e) {
        var t = e.target.tagName;
        if (e.key === "/" && t !== "INPUT" && t !== "TEXTAREA") { e.preventDefault(); q.focus(); }
        else if (e.key === "Escape" && e.target === q) { q.value = ""; query = ""; render(); q.blur(); }
      });

      var bell = document.getElementById("bell");
      if (bell) {
        bell.addEventListener("click", function () {
          var dot = document.getElementById("bellDot");
          if (dot) dot.hidden = true;
        });
      }

      render();
    </script>
    @endpush
</x-layouts.app>
