<x-layouts.app>
    <x-slot:title>WorkFlow — Activity History</x-slot:title>
    <x-slot:header>Schedules</x-slot:header>

    @push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style>
      .schedules-page-wrapper {
        --bg: #060608;
        --card: #151518;
        --line: #26262c;
        --text: #f5f5f7;
        --muted: #a3a3ad;
        --font-display: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
        --font-mono: "JetBrains Mono", ui-monospace, Menlo, Consolas, monospace;
        color-scheme: dark;
        font-family: var(--font-display);
        color: var(--text);
        width: 100%;
        padding: 8px 12px 32px 6px;
      }

      .schedules-page-wrapper .topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 36px;
      }
      .schedules-page-wrapper .topbar h1 {
        margin: 0;
        font-size: 32px;
        font-weight: 800;
        letter-spacing: -0.04em;
        line-height: 1.1;
        color: #fff;
      }
      .schedules-page-wrapper .tools {
        display: flex;
        align-items: center;
        gap: 12px;
      }
      .schedules-page-wrapper .search {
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
      .schedules-page-wrapper .search:focus-within { border-color: #00d2d3; }
      .schedules-page-wrapper .search input {
        flex: 1;
        min-width: 0;
        background: none;
        border: 0;
        outline: 0;
        color: var(--text);
        font: 400 13.5px var(--font-display);
      }
      .schedules-page-wrapper .search input::placeholder { color: #6f829f; }
      .schedules-page-wrapper .search kbd {
        font: 500 12px var(--font-mono);
        color: #aab6cc;
        background: #1a2230;
        border: 1px solid #2b3648;
        border-radius: 6px;
        padding: 2px 7px;
      }
      .schedules-page-wrapper .icon-btn {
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
      .schedules-page-wrapper .icon-btn:hover { color: #fff; background: #131b28; }
      .schedules-page-wrapper .dot {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ef4444;
      }

      /* Grid layout - luxury blueprint style */
      .schedules-grid {
        width: 100%;
        max-width: 1100px;
        display: grid;
        grid-template-columns: repeat(3, minmax(280px, 330px));
        justify-content: start;
        gap: 32px;
        align-items: center;
        margin: 0;
        padding: 30px 0 60px;
      }

      @media (max-width: 1180px) {
        .schedules-grid { grid-template-columns: repeat(2, minmax(280px, 330px)); padding-top: 20px; }
      }
      @media (max-width: 720px) {
        .schedules-grid { grid-template-columns: minmax(0, 330px); padding-top: 16px; }
      }

      /* ---------- card (Black and White Theme) ---------- */
      .schedules-grid .card {
        --glow: #383842; --chip: #2c2c34; --accent: #ffffff;
        position: relative; overflow: hidden;
        border-radius: 24px; padding: 22px 20px 22px;
        border: 1px solid rgba(255,255,255,.08);
        background:
          radial-gradient(90% 38% at 50% 0%, rgba(255,255,255,0.08), transparent 100%),
          linear-gradient(180deg, #18181c 0%, #121215 42%, #0d0d10 100%);
        box-shadow: 0 20px 50px rgba(0,0,0,.65);
        transition: transform .2s, box-shadow .2s, border-color .2s;
        display: flex; flex-direction: column; min-height: 400px;
        container-type: inline-size;
        cursor: pointer;
        --cardbg: #121215; background-origin: border-box; background-repeat: no-repeat;
        text-decoration: none;
      }
      .schedules-grid .card:hover { transform: translateY(-6px); border-color: rgba(255,255,255,.3); box-shadow: 0 28px 70px rgba(0,0,0,.8); }

      .schedules-grid .card::after {
        content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 115px; pointer-events: none; z-index: 0;
        background: linear-gradient(to top, var(--cardbg) 0, var(--cardbg) 76px, transparent 115px);
      }

      .schedules-grid .card .deco {
        position: absolute; top: 46%; left: 0; right: auto; width: calc(60cqw + 20px); height: auto;
        aspect-ratio: 200 / 560; transform: translateY(-50%); opacity: .55; pointer-events: none; overflow: visible;
      }

      .schedules-grid .card .ctrls {
        position: absolute; top: 12px; right: 12px; width: auto; z-index: 3;
        display: flex; align-items: center; gap: 6px; justify-content: flex-end;
      }
      .schedules-grid .remove { width: 26px; height: 26px; border-radius: 50%; border: 0; background: rgba(255,255,255,.05); color: var(--muted); cursor: pointer; display: grid; place-items: center; padding: 0; transition: background .15s, color .15s; }
      .schedules-grid .remove:hover { color: #ff7a7a; background: rgba(239,68,68,.18); }
      .schedules-grid .remove svg { width: 14px; height: 14px; }

      .schedules-grid .card .title {
        display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin: 12px 0 2px;
        padding-left: calc(56cqw + 4px); padding-right: 22px; justify-content: flex-end; position: relative; z-index: 1; text-align: right;
      }
      .schedules-grid .card .title h2 {
        margin: 0; min-width: 0; max-width: 100%; text-align: right; font-size: 20px; line-height: 1.2;
        overflow: hidden; overflow-wrap: anywhere; display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; line-clamp: 2;
        color: #fff; font-weight: 700; letter-spacing: -0.01em;
      }

      .schedules-grid .card .desc {
        position: absolute; left: 16px; right: 16px; bottom: 32px; min-height: 0;
        text-align: center; font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        margin: 0; color: #a1a1aa; line-height: 1.35; z-index: 1;
      }

      /* Value display: Month 3-letter capital + Year strictly inside left safe zone without overlap */
      .schedules-grid .card .value {
        position: absolute; left: 3cqw; top: 46%; transform: translateY(-50%); margin: 0;
        display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 4px; line-height: 1; z-index: 2;
      }
      .schedules-grid .card .value b {
        font-size: 9.5cqw; font-weight: 800; font-family: var(--font-display);
        color: #fff; letter-spacing: 0.04em; text-transform: uppercase; line-height: 1;
      }
      .schedules-grid .card .value span {
        font-size: calc(9px + 0.6cqw);
        font-weight: 600;
        color: #8e8e99;
        letter-spacing: 0.08em;
      }

      .schedules-grid .card .rows {
        position: absolute; right: 20px; top: 46%; bottom: auto; transform: translateY(-50%); margin: 0; padding: 0;
        list-style: none; display: flex; flex-direction: column; justify-content: flex-start; gap: 20px;
        max-width: calc(100% - 56cqw - 30px); text-align: right; z-index: 1;
      }
      .schedules-grid .card .rows li { display: flex; flex-direction: column; align-items: flex-end; gap: 0; font-size: 17px; color: var(--muted); }
      .schedules-grid .card .rows li span b { display: block; margin-top: 2px; color: #fff; font-family: var(--font-display); font-weight: 600; font-size: 10.5px; letter-spacing: 0; }

      /* Half-ring counter-rotation animations */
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

      .orb-cw { animation: orbitHalfCW 14s ease-in-out infinite; }
      .orb-ccw { animation: orbitHalfCCW 14s ease-in-out infinite; }

      .schedules-page-wrapper .empty { grid-column: 1 / -1; text-align: center; color: var(--muted); padding: 60px 0; font-size: 14px; }

      /* Modal and toast */
      #confirmDlg { background: #17171a; color: var(--text); border: 1px solid var(--line); border-radius: 18px; padding: 22px; width: min(320px, calc(100% - 32px)); box-shadow: 0 30px 80px rgba(0,0,0,.6); }
      #confirmDlg::backdrop { background: rgba(4,4,8,.72); }
      #confirmDlg h3 { margin: 0 0 8px; font-size: 16px; color: #fff; }
      #confirmDlg p { margin: 0 0 20px; font-size: 13px; color: #94a3b8; }
      #confirmDlg .actions { display: flex; justify-content: flex-end; gap: 10px; }
      #confirmDlg button { padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: 0; }
      #confirmDlg .btn-cancel { background: #26262b; color: #fff; }
      #confirmDlg .btn-del { background: #ef4444; color: #fff; }

      /* ===== Activity History Mobile View Only (<= 767px or touch landscape) ===== */
      @media (max-width: 767px), (max-height: 500px) and (pointer: coarse) {
        .schedules-page-wrapper { padding: 0 !important; max-width: 100%; overflow-x: hidden; }
        .schedules-page-wrapper .topbar { display: none !important; }
        .schedules-grid {
          grid-template-columns: 1fr !important;
          gap: 16px !important;
          padding: 0 !important;
          margin: 0 !important;
          max-width: 100% !important;
        }
        .schedules-grid .card { width: 100% !important; max-width: 100% !important; }
      }
    </style>
    @endpush

    <div class="schedules-page-wrapper">
        <!-- Top Header & Search -->
        <div class="topbar">
            <h1 id="pageTitle">Activity History</h1>
            <div class="tools">
                <label class="search" for="searchInput">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input id="searchInput" type="search" placeholder="Search..." autocomplete="off">
                    <kbd>/</kbd>
                </label>
                <button class="icon-btn" id="langBtn" type="button" aria-label="Change language" title="Language">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h9M8.5 4v2M6 6c.5 3 2.5 5.5 5.5 7M12 6c-.5 3-3 5.8-7 7.5"/><path d="m13 20 3.5-8 3.5 8M14.3 17h4.4"/></svg>
                </button>
                <button class="icon-btn" id="themeBtn" type="button" aria-label="Theme" title="Theme">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M5.3 18.7l1.4-1.4M17.3 6.7l1.4-1.4"/></svg>
                </button>
                <button class="icon-btn" id="bellBtn" type="button" aria-label="Notifications" title="Notifications">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span class="dot" id="bellDot"></span>
                </button>
            </div>
        </div>

        <!-- Schedules Grid matching Shift Card aesthetics -->
        <section class="schedules-grid" id="grid">
            @forelse($schedules as $index => $s)
                @php
                    $startDate = \Carbon\Carbon::parse($s->start_date);
                    $month3 = strtoupper($startDate->format('M')); // e.g. NOV
                    $year = $startDate->format('Y'); // e.g. 2026
                    $daysTotal = $s->days_count;
                    $workingDays = $s->workingDaysCount();
                    $offDays = $s->offDaysCount();
                    $showUrl = route('schedules.show', $s);
                    $deleteUrl = route('schedules.destroy', $s);
                @endphp
                <article class="card" data-name="{{ strtolower($s->title) }}" onclick="window.location.href='{{ $showUrl }}'">
                    <!-- Blueprint deco circles SVG (Clean White & Grey monochrome) -->
                    <svg class="deco" viewBox="0 0 200 560" aria-hidden="true">
                        <defs>
                            <filter id="scf_{{ $s->id }}" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="7"/></filter>
                            <linearGradient id="scr_{{ $s->id }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset=".42" stop-color="#9b9ba5"/><stop offset=".58" stop-color="#c8c8cf"/><stop offset="1" stop-color="#5a5a63"/></linearGradient>
                            <radialGradient id="scb_{{ $s->id }}" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#fff"/><stop offset=".5" stop-color="#cfd2da"/><stop offset="1" stop-color="#5b5e68"/></radialGradient>
                        </defs>
                        <circle cx="-74" cy="280" r="251" fill="none" stroke-width="4" opacity=".25" filter="url(#scf_{{ $s->id }})" style="stroke:#ffffff"/>
                        <circle cx="-74" cy="280" r="247" fill="#000" fill-opacity=".42"/>
                        <g fill="none" style="stroke:#ffffff">
                            <circle cx="-74" cy="280" r="228" stroke-width="1.6" opacity=".35"/>
                            <circle cx="-74" cy="280" r="206" stroke-width="1.6" opacity=".35"/>
                            <circle cx="-74" cy="280" r="184" stroke-width="1.6" opacity=".4"/>
                        </g>
                        <circle cx="-74" cy="280" r="184" fill="#000" fill-opacity=".35"/>
                        <circle cx="-74" cy="280" r="250" fill="none" stroke="url(#scr_{{ $s->id }})" stroke-width="3"/>
                        <circle cx="-74" cy="280" r="247.5" fill="none" stroke="#000" stroke-opacity=".5" stroke-width="1"/>
                        <g class="orb-cw" style="transform-origin:-74px 280px;animation-duration:14s;">
                            <circle cx="152" cy="280" r="7" fill="#000" opacity=".4"/>
                            <circle cx="150.8" cy="277.6" r="7" fill="url(#scb_{{ $s->id }})"/>
                        </g>
                        <g class="orb-ccw" style="transform-origin:-74px 280px;animation-duration:14s;">
                            <circle cx="132" cy="280" r="7" fill="#000" opacity=".4"/>
                            <circle cx="130.8" cy="277.6" r="7" fill="url(#scb_{{ $s->id }})"/>
                        </g>
                    </svg>

                    <!-- Top right controls: delete button -->
                    <div class="ctrls" onclick="event.stopPropagation()">
                        <button class="remove" type="button" onclick="askRemoveSchedule('{{ $deleteUrl }}', 'Schedule')" aria-label="Delete Schedule">
                            <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="10" cy="10" r="8"/><path d="M6.5 10h7"/></svg>
                        </button>
                    </div>

                    <!-- Title: Only 'Schedule' -->
                    <div class="title">
                        <h2>Schedule</h2>
                    </div>

                    <!-- Value: Month 3-letter capital & Year strictly inside circle without overlapping any lines -->
                    <div class="value">
                        <b>{{ $month3 }}</b>
                        <span>{{ $year }}</span>
                    </div>

                    <!-- Right meta rows -->
                    <ul class="rows">
                        <li><span>Working <b>{{ $workingDays }} Days</b></span></li>
                        <li><span>Rest <b>{{ $offDays }} Days</b></span></li>
                    </ul>

                    <!-- Bottom description / meta -->
                    <p class="desc">{{ $daysTotal }} Days Recorded • {{ $startDate->format('M d') }} - {{ \Carbon\Carbon::parse($s->end_date)->format('M d, Y') }}</p>
                </article>
            @empty
                @php
                    $now = \Carbon\Carbon::now();
                    $m3 = strtoupper($now->format('M'));
                    $yr = $now->format('Y');
                @endphp
                <article class="card" data-name="schedule">
                    <svg class="deco" viewBox="0 0 200 560" aria-hidden="true">
                        <circle cx="-74" cy="280" r="228" stroke-width="1.6" fill="none" opacity=".35" style="stroke:#ffffff"/>
                        <circle cx="-74" cy="280" r="206" stroke-width="1.6" fill="none" opacity=".35" style="stroke:#ffffff"/>
                    </svg>
                    <div class="title"><h2>Schedule</h2></div>
                    <div class="value">
                        <b>{{ $m3 }}</b>
                        <span>{{ $yr }}</span>
                    </div>
                    <ul class="rows">
                        <li><span>Working <b>22 Days</b></span></li>
                        <li><span>Rest <b>8 Days</b></span></li>
                    </ul>
                    <p class="desc">Create a shift to generate your schedule automatically</p>
                </article>
            @endforelse
        </section>

        <p class="empty" id="empty" style="display:none;">No schedules found.</p>
    </div>

    <!-- Delete Confirmation Modal Dialog -->
    <dialog id="confirmDlg">
        <h3>Delete Schedule</h3>
        <p id="confirmMsg">Are you sure you want to delete this schedule?</p>
        <form id="deleteForm" method="POST" style="margin:0;">
            @csrf
            @method('DELETE')
            <div class="actions">
                <button type="button" class="btn-cancel" id="cCancel">Cancel</button>
                <button type="submit" class="btn-del">Delete</button>
            </div>
        </form>
    </dialog>

    @push('scripts')
    <script>
      (function(){
        const searchInput = document.getElementById('searchInput');
        const empty = document.getElementById('empty');
        const bellBtn = document.getElementById('bellBtn');
        const bellDot = document.getElementById('bellDot');
        const confirmDlg = document.getElementById('confirmDlg');
        const deleteForm = document.getElementById('deleteForm');
        const confirmMsg = document.getElementById('confirmMsg');
        const cCancel = document.getElementById('cCancel');

        if (bellBtn && bellDot) {
          bellBtn.addEventListener('click', () => { bellDot.style.display = 'none'; });
        }

        // Load persistent Activity History from MySQL (/api/activities)
        const actList = document.getElementById('wfActList');
        const totW = document.getElementById('wfTotWork');
        const totB = document.getElementById('wfTotBreak');
        if (actList) {
          const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[c]));
          const fmtT = iso => iso ? new Date(iso).toLocaleTimeString([], { hour:'2-digit', minute:'2-digit', second:'2-digit' }) : '';
          const fmtD = iso => iso ? new Date(iso).toLocaleDateString([], { month:'short', day:'numeric', year:'numeric' }) : '';
          fetch('/api/activities', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
            .then(r => r.ok ? r.json() : null)
            .then(d => {
              if (!d) return;
              if (totW && d.totals) totW.textContent = d.totals.work_label || '0 Seconds';
              if (totB && d.totals) totB.textContent = d.totals.break_label || '0 Seconds';
              const items = d.activities || [];
              if (!items.length) {
                actList.innerHTML = '<div style="text-align:center;color:#64748b;font-size:13px;padding:18px 8px;">No activity recorded yet. Start a work timer, break, or add a task on your Dashboard.</div>';
                return;
              }
              actList.innerHTML = items.map(a => {
                const isWork = a.activity_type === 'work_session';
                const isBreak = a.activity_type === 'break_session';
                const isDel = a.activity_type.includes('deleted');
                const badge = isWork ? 'Work' : isBreak ? 'Break' : a.activity_type.replace('_', ' ');
                const col = isWork ? '#2dd4bf' : isBreak ? '#f6e39a' : isDel ? '#fda4af' : '#93c5fd';
                const dur = a.duration_label ? (isWork ? a.duration_label + ' Worked' : isBreak ? a.duration_label + ' Break' : a.duration_label) : '';
                const range = (a.started_at && a.ended_at) ? (fmtT(a.started_at) + ' – ' + fmtT(a.ended_at)) : fmtT(a.created_at);
                return '<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:12px 14px;border-radius:12px;background:rgba(255,255,255,.035);border:1px solid rgba(255,255,255,.08);">'
                  + '<div><div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;"><span style="font-size:10.5px;font-weight:700;text-transform:uppercase;padding:2px 8px;border-radius:99px;background:rgba(255,255,255,.08);color:' + col + ';">' + esc(badge) + '</span><strong style="font-size:13.5px;color:#f8fafc;">' + esc(a.title) + '</strong></div>'
                  + (a.details ? '<div style="font-size:12px;color:#94a3b8;margin-top:3px;">' + esc(a.details) + '</div>' : '')
                  + '<div style="font-size:11.5px;color:#64748b;margin-top:3px;">' + esc(fmtD(a.started_at || a.created_at)) + ' · ' + esc(range) + '</div></div>'
                  + (dur ? '<span style="font-size:13px;font-weight:700;color:' + col + ';">' + esc(dur) + '</span>' : '')
                  + '</div>';
              }).join('');
            }).catch(() => {});
        }

        window.askRemoveSchedule = function(deleteUrl, title) {
          deleteForm.action = deleteUrl;
          confirmMsg.textContent = 'Are you sure you want to delete "' + title + '"?';
          if (confirmDlg.showModal) confirmDlg.showModal(); else confirmDlg.setAttribute('open', '');
        };

        if (cCancel) {
          cCancel.addEventListener('click', () => {
            if (confirmDlg.close) confirmDlg.close(); else confirmDlg.removeAttribute('open');
          });
        }

        if (searchInput) {
          searchInput.addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            let visible = 0;
            document.querySelectorAll('#grid .card').forEach((c) => {
              const name = (c.dataset.name || '').toLowerCase();
              const show = name.includes(q);
              c.style.display = show ? '' : 'none';
              if (show) visible++;
            });
            if (empty) empty.style.display = (visible === 0) ? 'block' : 'none';
          });

          document.addEventListener('keydown', (e) => {
            const tag = (document.activeElement && document.activeElement.tagName) || '';
            if (e.key === '/' && tag !== 'INPUT' && tag !== 'TEXTAREA') {
              e.preventDefault();
              searchInput.focus();
            }
          });
        }
      })();
    </script>
    @endpush
</x-layouts.app>