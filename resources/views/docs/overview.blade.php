<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WorkFlow — {{ ucfirst(str_replace('-', ' ', $section)) }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
  <style>
    :root { --gold:#f6e39a; --ink:#111827; --panel:rgba(9,13,21,.9); --bd:rgba(255,255,255,.14); --mut:#cbd5e1; }
    @view-transition { navigation: auto; }
    ::view-transition-old(root), ::view-transition-new(root) { animation-duration: .45s; animation-timing-function: cubic-bezier(.22,1,.36,1); }
    @keyframes wfFadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    .wrap { animation: wfFadeIn .48s cubic-bezier(.22,1,.36,1) both; }
    * { box-sizing:border-box; margin:0; padding:0; }
    body {
      min-height:100dvh; display:flex; flex-direction:column; justify-content:space-between;
      color:#fff; font-family:Inter,system-ui,sans-serif; line-height:1.6;
      background-color:#0b0f17;
      background-image:linear-gradient(180deg, rgba(10,16,26,.55) 0%, rgba(10,16,26,.4) 40%, rgba(9,13,21,.82) 100%), url('/images/lodge-bg.jpg');
      background-size:cover; background-position:center; background-attachment:fixed;
    }
    a { color:inherit; text-decoration:none; }
    .top { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:28px 48px 18px; flex-wrap:wrap; }
    .brand { display:flex; align-items:center; gap:10px; font:800 21px 'Plus Jakarta Sans',sans-serif; }
    .brand i { width:36px; height:36px; border-radius:50%; background:var(--gold); color:var(--ink); display:grid; place-items:center; font-style:normal; }
    .brand b { color:var(--gold); }
    .nav { display:flex; align-items:center; gap:28px; font-size:12.5px; font-weight:600; flex-wrap:wrap; }
    .nav a { color:rgba(255,255,255,.9); display:inline-flex; align-items:center; gap:6px; transition:color .15s; }
    .nav a:hover, .nav a.on { color:var(--gold); }
    .dot { width:6px; height:6px; border-radius:50%; background:var(--gold); display:inline-block; }
    .cta { padding:9px 22px; border-radius:99px; background:var(--gold); color:var(--ink); font:700 12.5px Inter,sans-serif; box-shadow:0 8px 24px rgba(246,227,154,.25); }
    .cta:hover { filter:brightness(1.05); }

    .wrap { width:100%; max-width:1280px; margin:0 auto; padding:12px 48px 32px; flex:1; display:flex; align-items:center; }
    .panel { width:100%; background:transparent; border:0; padding:8px 0; }
    .p-head { display:flex; justify-content:space-between; align-items:flex-end; gap:16px; margin-bottom:24px; flex-wrap:wrap; }
    .p-head h1 { font:800 36px/1.15 'Plus Jakarta Sans',sans-serif; color:#fff; text-shadow:0 4px 20px rgba(0,0,0,.45); }
    .p-head p { color:#e2e8f0; font-size:14.5px; margin-top:6px; text-shadow:0 2px 10px rgba(0,0,0,.4); }
    .grid { display:grid; grid-template-columns:1.1fr .9fr; gap:28px; align-items:center; }
    .steps { list-style:none; display:grid; gap:14px; border-left:2px solid rgba(246,227,154,.4); padding-left:18px; }
    .steps li { display:flex; gap:14px; align-items:flex-start; background:rgba(9,13,21,0.74); backdrop-filter:blur(16px); border:1px solid rgba(255,255,255,0.12); border-radius:16px; padding:15px 18px; font-size:13.5px; color:#e2e8f0; box-shadow:0 12px 30px rgba(0,0,0,.32); transition:transform .2s, border-color .2s; }
    .steps li:hover { transform:translateX(4px); border-color:rgba(246,227,154,0.45); }
    .steps li b { width:26px; height:26px; flex:none; border-radius:50%; background:var(--gold); color:var(--ink); display:grid; place-items:center; font-size:12px; font-weight:800; }
    .mock { background:rgba(9,13,21,0.82); backdrop-filter:blur(16px); border:1px solid rgba(255,255,255,0.14); border-radius:20px; padding:20px; box-shadow:0 20px 48px rgba(0,0,0,.45); }
    .tbl { width:100%; border-collapse:collapse; font-size:12.5px; }
    .tbl th, .tbl td { padding:9px 10px; border-bottom:1px solid rgba(255,255,255,.08); text-align:left; }
    .tbl th { color:var(--mut); font-weight:600; font-size:11.5px; }
    .pill { font-size:11px; font-weight:700; padding:3px 10px; border-radius:99px; background:rgba(246,227,154,.16); color:var(--gold); display:inline-block; }
    .kpi-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-top:12px; }
    .kpi { background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.08); border-radius:10px; padding:12px; }
    .kpi small { color:var(--mut); font-size:11px; display:block; }
    .kpi strong { font-size:18px; color:#fff; }

    /* Shift Card Preview (matches Active Shifts card) */
    .scard { position:relative; overflow:hidden; border-radius:20px; border:1px solid rgba(255,255,255,.12); background:radial-gradient(120% 80% at 95% 0%, rgba(30,78,128,.55) 0%, rgba(11,15,23,.96) 65%); padding:22px 22px 20px; max-width:340px; margin:0 auto; box-shadow:0 20px 44px rgba(0,0,0,.5); }
    .scard svg.arcs { position:absolute; inset:0; width:100%; height:100%; pointer-events:none; }
    .sc-top { position:relative; z-index:2; display:flex; justify-content:space-between; align-items:flex-start; }
    .sc-title { font:800 22px/1.15 'Plus Jakarta Sans',sans-serif; color:#fff; text-align:right; margin-left:auto; }
    .sc-mid { position:relative; z-index:2; display:flex; justify-content:space-between; align-items:center; margin:26px 0 24px; }
    .sc-hrs { display:flex; align-items:baseline; gap:6px; }
    .sc-hrs b { font:800 52px/1 'Plus Jakarta Sans',sans-serif; color:#fff; }
    .sc-hrs span { font-size:14px; color:var(--mut); font-weight:600; }
    .sc-meta { text-align:right; display:grid; gap:12px; }
    .sc-meta small { display:block; font-size:15px; color:var(--mut); }
    .sc-meta strong { font-size:12.5px; color:#fff; font-weight:700; }
    .sc-desc { position:relative; z-index:2; text-align:center; font-size:12.5px; color:#cbd5e1; margin-bottom:14px; }
    .sc-edit { position:relative; z-index:2; display:block; width:110px; margin:0 auto; padding:8px 0; border-radius:10px; background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.1); text-align:center; font-size:12.5px; font-weight:700; color:#fff; }

    .foot { background:rgba(9,13,21,0.92); backdrop-filter:blur(12px); margin-top:40px; padding:44px 48px 32px; text-align:center; border-top:1px solid rgba(255,255,255,.14); }
    .foot-in { max-width:1100px; margin:0 auto; }
    .foot-mid { display:grid; grid-template-columns:1fr auto 1fr; align-items:center; gap:32px; margin-bottom:32px; }
    .foot-center { text-align:center; display:grid; gap:10px; justify-items:center; }
    .foot-links { display:flex; gap:18px; font-size:13px; font-weight:600; color:#cbd5e1; flex-wrap:wrap; justify-content:center; }
    .foot-links a:hover { color:var(--gold); }
    .foot-left { text-align:left; }
    .foot-sub { font:italic 500 13px Inter,sans-serif; color:#94a3b8; margin-bottom:6px; }
    .foot-h { font:800 38px/1.1 'Plus Jakarta Sans',sans-serif; color:#fff; letter-spacing:-1px; margin-bottom:18px; }
    .foot-btn { display:inline-block; padding:12px 28px; border-radius:99px; border:1px solid rgba(246,227,154,.45); background:rgba(246,227,154,.08); color:var(--gold); font:700 13px Inter,sans-serif; transition:.2s; }
    .foot-btn:hover { background:var(--gold); color:var(--ink); }
    .foot-tel { text-align:right; }
    .foot-mail { display:inline-block; font:700 20px 'Plus Jakarta Sans',sans-serif; color:#fff; border-bottom:1.5px solid rgba(255,255,255,.35); padding-bottom:4px; margin-bottom:10px; }
    .foot-tel strong { display:block; font:700 16px 'Plus Jakarta Sans',sans-serif; color:#fff; margin-bottom:4px; }
    .foot-tel small { font:italic 500 12px Inter,sans-serif; color:#94a3b8; }
    .foot-hr { border:0; border-top:1px solid rgba(255,255,255,.08); margin-bottom:24px; }
    .foot-soc { display:flex; justify-content:center; gap:12px; flex-wrap:wrap; }
    .foot-soc a { width:36px; height:36px; border-radius:50%; border:1px solid rgba(255,255,255,.14); background:rgba(255,255,255,.04); display:grid; place-items:center; font:700 11px Inter,sans-serif; color:#cbd5e1; transition:.2s; }
    .foot-soc a:hover { border-color:var(--gold); color:var(--gold); }

    @media (max-width:860px) {
      .top { padding:18px 18px 12px; }
      .wrap { padding:12px 18px 24px; }
      .panel { padding:20px 18px; }
      .grid { grid-template-columns:1fr; }
      .foot { padding:48px 18px 28px; }
      .foot-h { font-size:30px; }
      .foot-mid { grid-template-columns:1fr; justify-items:center; gap:24px; }
      .foot-left, .foot-tel { justify-self:center; text-align:center; }
    }
  </style>
</head>
<body>
  <header class="top">
    <a href="{{ route('login') }}" class="brand">
      <img src="{{ asset('images/workflow-logo.png') }}" alt="WorkFlow" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
      <span>Work<b>Flow</b></span>
    </a>
    <nav class="nav">
      <a href="{{ route('login') }}"><span>Home</span></a>
      <a href="{{ route('docs.overview', 'shifts') }}" class="{{ $section === 'shifts' ? 'on' : '' }}">@if($section === 'shifts')<span class="dot"></span>@endif<span>Shifts</span></a>
      <a href="{{ route('docs.overview', 'break-rules') }}" class="{{ $section === 'break-rules' ? 'on' : '' }}">@if($section === 'break-rules')<span class="dot"></span>@endif<span>Break Rules</span></a>
      <a href="{{ route('docs.overview', 'excel-grid') }}" class="{{ $section === 'excel-grid' ? 'on' : '' }}">@if($section === 'excel-grid')<span class="dot"></span>@endif<span>Excel Grid</span></a>
      <a href="{{ route('docs.overview', 'analytics') }}" class="{{ $section === 'analytics' ? 'on' : '' }}">@if($section === 'analytics')<span class="dot"></span>@endif<span>Analytics</span></a>
    </nav>
    <a href="{{ route('login') }}" class="cta">Sign In &rarr;</a>
  </header>

  <main class="wrap">
    <section class="panel">
      @if ($section === 'shifts')
        <div class="p-head">
          <div><h1>Shift Rotations</h1><p>What a shift means, how it works, and how to create your own shift.</p></div>
          <a href="{{ route('login') }}" class="cta">+ Create Shift</a>
        </div>
        <div class="grid">
          <ul class="steps">
            <li><b>1</b><div><strong>What a Shift Means:</strong> A shift defines your daily work window (Start Time, End Time), break duration, color tag, and active/paused status.</div></li>
            <li><b>2</b><div><strong>Same-Day &amp; Overnight Support:</strong> WorkFlow handles both regular shifts (07:00 – 15:30) and overnight shifts (22:00 – 06:00) without manual math.</div></li>
            <li><b>3</b><div><strong>Automatic Net Hours:</strong> Break minutes are subtracted automatically (e.g. 8h 30m − 90m break = <strong>7.0 Net Hours</strong>).</div></li>
            <li><b>4</b><div><strong>Salary &amp; Performance Sync:</strong> Set your Monthly Salary, Allowance, and Deduction in BDT (৳) to calculate Net Income and Per-Day rate automatically.</div></li>
          </ul>
          <div class="scard">
            <svg class="arcs" viewBox="0 0 340 420" fill="none" aria-hidden="true">
              <circle cx="-10" cy="210" r="195" stroke="rgba(148,163,184,.4)" stroke-width="1.6"/>
              <circle cx="-10" cy="210" r="165" stroke="rgba(56,189,248,.28)" stroke-width="1.4"/>
              <circle cx="-10" cy="210" r="135" stroke="rgba(56,189,248,.2)" stroke-width="1.2"/>
              <circle cx="96" cy="340" r="6" fill="#94a3b8"/>
            </svg>
            <div class="sc-top"><div class="sc-title">Morning<br>Logistics</div></div>
            <div class="sc-mid">
              <div class="sc-hrs"><b>7</b><span>Hours</span></div>
              <div class="sc-meta">
                <div><small>Time</small><strong>07:00 - 15:30</strong></div>
                <div><small>Break</small><strong>90 Min</strong></div>
              </div>
            </div>
            <p class="sc-desc">Early morning inventory and receiving shift</p>
            <span class="sc-edit">Edit</span>
          </div>
        </div>

        <hr style="border:0;border-top:1px solid rgba(255,255,255,.1);margin:26px 0;">
        <div class="p-head" style="margin-bottom:14px;">
          <div><h2 style="font:800 20px 'Plus Jakarta Sans',sans-serif;color:#fff;">How to Create a Custom Shift</h2><p>Follow these steps on the Create Custom Shift page.</p></div>
        </div>
        <div class="grid">
          <ul class="steps">
            <li><b>1</b><div><strong>Shift Name &amp; Timings:</strong> Enter a clear name (e.g. <em>Morning Logistics</em>) and pick <strong>Start Time</strong> &amp; <strong>End Time</strong>.</div></li>
            <li><b>2</b><div><strong>Default Break &amp; Currency:</strong> Select a preset break pill (<code>0–90 min</code> or Custom) and choose <code>BDT (৳)</code>.</div></li>
            <li><b>3</b><div><strong>Schedule Type &amp; Off Days:</strong> Pick <em>30 Days Rolling</em>, <em>Calendar Month</em>, or <em>Custom Range</em>, set Start Date, and toggle weekly <strong>OFF</strong> days (e.g. Fri, Sat).</div></li>
            <li><b>4</b><div><strong>Edit &amp; Apply Anytime:</strong> Update any shift later and choose whether to apply changes to future dates only or the entire schedule.</div></li>
          </ul>
          <div class="mock" style="font-size:12px;">
            <div style="font:700 14px 'Plus Jakarta Sans',sans-serif;margin-bottom:10px;color:#fff;">Create Custom Shift</div>
            <div style="display:grid;gap:8px;">
              <div style="background:#0b0f17;border:1px solid rgba(255,255,255,.1);border-radius:8px;padding:8px 10px;color:var(--mut);">Shift name: <strong style="color:#fff;">Morning Logistics</strong></div>
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                <div style="background:#0b0f17;border:1px solid rgba(255,255,255,.1);border-radius:8px;padding:8px 10px;">Start: <strong>07:00 AM</strong></div>
                <div style="background:#0b0f17;border:1px solid rgba(255,255,255,.1);border-radius:8px;padding:8px 10px;">End: <strong>03:30 PM</strong></div>
              </div>
              <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <span style="padding:4px 9px;border-radius:99px;border:1px solid rgba(255,255,255,.14);">0 min</span>
                <span style="padding:4px 9px;border-radius:99px;border:1px solid rgba(255,255,255,.14);">30 min</span>
                <span style="padding:4px 9px;border-radius:99px;background:#fff;color:#111827;font-weight:700;">45 min</span>
                <span style="padding:4px 9px;border-radius:99px;border:1px solid rgba(255,255,255,.14);">60 min</span>
              </div>
              <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px;text-align:center;font-size:10px;">
                <span style="padding:5px 2px;border-radius:6px;border:1px solid rgba(255,255,255,.1);">Mon</span>
                <span style="padding:5px 2px;border-radius:6px;border:1px solid rgba(255,255,255,.1);">Tue</span>
                <span style="padding:5px 2px;border-radius:6px;border:1px solid rgba(255,255,255,.1);">Wed</span>
                <span style="padding:5px 2px;border-radius:6px;border:1px solid rgba(255,255,255,.1);">Thu</span>
                <span style="padding:5px 2px;border-radius:6px;border:1px solid rgba(239,68,68,.5);background:rgba(239,68,68,.15);color:#fca5a5;">Fri</span>
                <span style="padding:5px 2px;border-radius:6px;border:1px solid rgba(239,68,68,.5);background:rgba(239,68,68,.15);color:#fca5a5;">Sat</span>
                <span style="padding:5px 2px;border-radius:6px;border:1px solid rgba(255,255,255,.1);">Sun</span>
              </div>
            </div>
          </div>
        </div>

        <hr style="border:0;border-top:1px solid rgba(255,255,255,.1);margin:28px 0;">
        <div class="p-head" style="margin-bottom:14px;">
          <div><h2 style="font:800 22px 'Plus Jakarta Sans',sans-serif;color:#fff;">Live Work Timer &amp; Daily Schedule</h2><p>How your shift countdown timer and daily schedule list work together.</p></div>
        </div>
        <div class="grid">
          <ul class="steps">
            <li><b>1</b><div><strong>Live Shift Countdown:</strong> The circular <strong>Timer</strong> counts down your remaining net shift hours (e.g. <code>07:00:00 remaining</code>) in real time.</div></li>
            <li><b>2</b><div><strong>Work Time, Break &amp; Tasks:</strong> Tracks elapsed <strong>Work time</strong>, paused <strong>Break</strong> duration, and completed daily tasks at the bottom of the timer.</div></li>
            <li><b>3</b><div><strong>Today's Highlighted Shift:</strong> The <strong>Schedule</strong> card highlights today in gold (<code>Monday (today)</code>) with shift hours and an <strong>On Time</strong> status badge.</div></li>
            <li><b>4</b><div><strong>Upcoming &amp; Off Days:</strong> Shows upcoming workdays and clearly marks weekly <strong>Off day</strong>s (<code>Scheduled off · 0h</code>).</div></li>
          </ul>
          <div style="display:grid;gap:14px;">
            <div class="mock" style="background:radial-gradient(120% 90% at 15% 0%, rgba(20,184,166,.22), rgba(9,13,21,.92) 70%);text-align:center;padding:18px;">
              <div style="text-align:left;font:700 13px 'Plus Jakarta Sans',sans-serif;margin-bottom:8px;">Timer</div>
              <div style="width:128px;height:128px;margin:0 auto 12px;border-radius:50%;border:6px dashed rgba(255,255,255,.22);display:grid;place-items:center;">
                <div><div style="font:700 20px 'Plus Jakarta Sans',sans-serif;color:#fff;">07:00:00</div><div style="font-size:10px;color:var(--mut);">remaining</div></div>
              </div>
              <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;border-top:1px solid rgba(255,255,255,.1);padding-top:10px;font-size:11px;">
                <div><span style="color:var(--mut);display:block;">Task complete</span><strong>0/0</strong></div>
                <div><span style="color:var(--mut);display:block;">Work time</span><strong>00:00:00</strong></div>
                <div><span style="color:var(--mut);display:block;">Break</span><strong>00:00:00</strong></div>
              </div>
            </div>
            <div class="mock" style="padding:14px;">
              <div style="font:700 13px 'Plus Jakarta Sans',sans-serif;margin-bottom:10px;">Schedule</div>
              <div style="display:grid;gap:8px;font-size:12px;">
                <div style="display:flex;align-items:center;justify-content:space-between;background:#f5c518;color:#111827;border-radius:12px;padding:9px 12px;font-weight:700;">
                  <span>DEC 14 · Monday (today)</span><span style="background:#111827;color:#fff;padding:3px 9px;border-radius:99px;font-size:10px;">On Time</span>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;background:rgba(255,255,255,.04);border-radius:12px;padding:9px 12px;">
                  <span>DEC 15 · Tuesday <small style="color:var(--mut);">09:00 – 17:00 · 7h</small></span><span class="pill">On Time</span>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;background:rgba(255,255,255,.04);border-radius:12px;padding:9px 12px;">
                  <span>DEC 18 · Friday <small style="color:var(--mut);">Scheduled off · 0h</small></span><span style="border:1px dashed rgba(255,255,255,.3);padding:2px 8px;border-radius:99px;font-size:10px;color:var(--mut);">Off day</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      @elseif ($section === 'break-rules')
        <div class="p-head">
          <div><h1>Break Rules</h1><p>How break durations and weekly off days keep your net working hours accurate.</p></div>
          <a href="{{ route('login') }}" class="cta">Configure Rules</a>
        </div>
        <div class="grid">
          <div class="mock" style="display:grid;gap:14px;font-size:14px;color:#e2e8f0;line-height:1.75;">
            <p>Break Rules in WorkFlow let you control how rest periods are tracked and deducted from your shift. You can pick quick preset durations—<strong>15 min</strong>, <strong>30 min</strong>, or <strong>60 min</strong>—or set any custom break length when creating or editing a shift.</p>
            <p>During an active shift, the live <strong>Break Timer</strong> counts down your remaining break (for example, <code>15:00 left</code>) while pausing your work timer. At the bottom of the card, WorkFlow automatically records how many breaks you have taken (<strong>Count</strong>) and the total break time <strong>Used</strong>.</p>
            <p>Your net working hours are always calculated accurately using <code>Net Hours = (Shift End − Shift Start) − Break</code>, and weekly off days are excluded from target hours. If a single day needs a different break length, you can override it inline inside the Excel Grid.</p>
            <p>At the end of every <strong>30-day cycle</strong>, WorkFlow automatically compiles and generates your complete <strong>30-Day Break &amp; Attendance Report</strong>—summarizing total break hours used, net worked hours, off days, and schedule consistency, ready to view in Analytics or export to Excel/CSV.</p>
          </div>
          <div class="mock" style="text-align:center;padding:22px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
              <strong style="font:700 15px 'Plus Jakarta Sans',sans-serif;color:#fff;">Break</strong>
              <div style="display:flex;gap:6px;font-size:11px;">
                <span style="padding:4px 10px;border-radius:99px;background:#f6e39a;color:#111827;font-weight:700;">15 min</span>
                <span style="padding:4px 10px;border-radius:99px;border:1px solid rgba(255,255,255,.16);color:#cbd5e1;">30 min</span>
                <span style="padding:4px 10px;border-radius:99px;border:1px solid rgba(255,255,255,.16);color:#cbd5e1;">60 min</span>
              </div>
            </div>
            <div style="width:144px;height:144px;margin:0 auto 18px;border-radius:50%;border:6px dashed rgba(255,255,255,.22);display:grid;place-items:center;">
              <div><div style="font:700 24px 'Plus Jakarta Sans',sans-serif;color:#fff;">15:00</div><div style="font-size:11px;color:var(--mut);">left</div></div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;border-top:1px solid rgba(255,255,255,.1);padding-top:12px;font-size:12px;">
              <div><span style="color:var(--mut);display:block;">Count</span><strong style="font-size:15px;">0</strong></div>
              <div><span style="color:var(--mut);display:block;">Used</span><strong style="font-size:15px;">00:00</strong></div>
            </div>
          </div>
        </div>
      @elseif ($section === 'excel-grid')
        <div class="p-head">
          <div><h1>Excel Grid</h1><p>Edit every day of your schedule in a fast spreadsheet-style table.</p></div>
          <a href="{{ route('login') }}" class="cta">Open Grid</a>
        </div>
        <div class="grid">
          <ul class="steps">
            <li><b>1</b><div><strong>Inline Day Editing:</strong> Click any row to change Working/Off status, time-in, time-out, or break minutes—changes save immediately.</div></li>
            <li><b>2</b><div><strong>Bulk &amp; Copy Tools:</strong> Copy the previous day's shift in one click or bulk-update multiple selected days at once.</div></li>
            <li><b>3</b><div><strong>Live Summary Totals:</strong> Total working days, off days, break hours, and net hours recalculate automatically as you edit.</div></li>
            <li><b>4</b><div><strong>Instant Export:</strong> Export your full schedule to CSV or Excel (<code>.xls</code>) anytime for payroll or offline backup.</div></li>
          </ul>
          <div class="mock">
            <table class="tbl">
              <thead><tr><th>Date</th><th>Shift</th><th>In – Out</th><th>Net</th></tr></thead>
              <tbody>
                <tr><td>01 Dec</td><td>Day Shift</td><td>09:00 – 18:00</td><td>8.0h</td></tr>
                <tr><td>02 Dec</td><td>Day Shift</td><td>09:00 – 18:00</td><td>8.0h</td></tr>
                <tr><td>04 Dec</td><td>Day Off</td><td>—</td><td>0h</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      @else
        <div class="p-head">
          <div><h1>Work Analytics</h1><p>How hours, target completion, and Net Income (৳) are calculated.</p></div>
          <a href="{{ route('login') }}" class="cta">View Reports</a>
        </div>
        <div class="grid">
          <ul class="steps">
            <li><b>1</b><div><strong>Hours &amp; Target Gauge:</strong> Compares your worked net hours against scheduled target hours across Week, Month, or Year views.</div></li>
            <li><b>2</b><div><strong>Activity Heatmap:</strong> Visualizes which hours of the day and days of the week you work the most.</div></li>
            <li><b>3</b><div><strong>Net Income (৳):</strong> Calculated as <code>Basic Salary + Allowance − Deduction</code> in BDT (৳), synced directly from your profile &amp; shift settings.</div></li>
            <li><b>4</b><div><strong>Per-Day Rate &amp; Earned So Far:</strong> Divides Net Income by monthly working days to show your daily rate and real-time earned progress.</div></li>
          </ul>
          <div class="mock">
            <div class="kpi-grid">
              <div class="kpi"><small>Net Income</small><strong>৳33,000</strong></div>
              <div class="kpi"><small>Per Day</small><strong>৳1,269</strong></div>
              <div class="kpi"><small>Deductions</small><strong style="color:#fda4af">-৳2,000</strong></div>
            </div>
          </div>
        </div>

        <hr style="border:0;border-top:1px solid rgba(255,255,255,.1);margin:28px 0;">
        <div class="p-head" style="margin-bottom:14px;">
          <div><h2 style="font:800 22px 'Plus Jakarta Sans',sans-serif;color:#fff;">Live Work Timer &amp; Daily Schedule</h2><p>How your shift countdown timer and daily schedule list work together.</p></div>
        </div>
        <div class="grid">
          <ul class="steps">
            <li><b>1</b><div><strong>Live Shift Countdown:</strong> The circular <strong>Timer</strong> counts down your remaining net shift hours (e.g. <code>07:00:00 remaining</code>) in real time.</div></li>
            <li><b>2</b><div><strong>Work Time, Break &amp; Tasks:</strong> Tracks elapsed <strong>Work time</strong>, paused <strong>Break</strong> duration, and completed daily tasks at the bottom of the timer.</div></li>
            <li><b>3</b><div><strong>Today's Highlighted Shift:</strong> The <strong>Schedule</strong> card highlights today in gold (<code>Monday (today)</code>) with shift hours and an <strong>On Time</strong> status badge.</div></li>
            <li><b>4</b><div><strong>Upcoming &amp; Off Days:</strong> Shows upcoming workdays and clearly marks weekly <strong>Off day</strong>s (<code>Scheduled off · 0h</code>).</div></li>
          </ul>
          <div style="display:grid;gap:14px;">
            <div class="mock" style="background:radial-gradient(120% 90% at 15% 0%, rgba(20,184,166,.22), rgba(9,13,21,.92) 70%);text-align:center;padding:18px;">
              <div style="text-align:left;font:700 13px 'Plus Jakarta Sans',sans-serif;margin-bottom:8px;">Timer</div>
              <div style="width:128px;height:128px;margin:0 auto 12px;border-radius:50%;border:6px dashed rgba(255,255,255,.22);display:grid;place-items:center;">
                <div><div style="font:700 20px 'Plus Jakarta Sans',sans-serif;color:#fff;">07:00:00</div><div style="font-size:10px;color:var(--mut);">remaining</div></div>
              </div>
              <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;border-top:1px solid rgba(255,255,255,.1);padding-top:10px;font-size:11px;">
                <div><span style="color:var(--mut);display:block;">Task complete</span><strong>0/0</strong></div>
                <div><span style="color:var(--mut);display:block;">Work time</span><strong>00:00:00</strong></div>
                <div><span style="color:var(--mut);display:block;">Break</span><strong>00:00:00</strong></div>
              </div>
            </div>
            <div class="mock" style="padding:14px;">
              <div style="font:700 13px 'Plus Jakarta Sans',sans-serif;margin-bottom:10px;">Schedule</div>
              <div style="display:grid;gap:8px;font-size:12px;">
                <div style="display:flex;align-items:center;justify-content:space-between;background:#f5c518;color:#111827;border-radius:12px;padding:9px 12px;font-weight:700;">
                  <span>DEC 14 · Monday (today)</span><span style="background:#111827;color:#fff;padding:3px 9px;border-radius:99px;font-size:10px;">On Time</span>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;background:rgba(255,255,255,.04);border-radius:12px;padding:9px 12px;">
                  <span>DEC 15 · Tuesday <small style="color:var(--mut);">09:00 – 17:00 · 7h</small></span><span class="pill">On Time</span>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;background:rgba(255,255,255,.04);border-radius:12px;padding:9px 12px;">
                  <span>DEC 18 · Friday <small style="color:var(--mut);">Scheduled off · 0h</small></span><span style="border:1px dashed rgba(255,255,255,.3);padding:2px 8px;border-radius:99px;font-size:10px;color:var(--mut);">Off day</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
    </section>
  </main>

  <footer class="foot" id="wfFoot">
    <div class="foot-in">
      <div class="foot-mid">
        <div class="foot-left">
          <div class="foot-sub">Ready to schedule?</div>
          <h2 class="foot-h">Let’s start</h2>
          <a href="{{ route('register') }}" class="foot-btn">Get Started</a>
        </div>
        <div class="foot-center">
          <div class="foot-links">
            <a href="{{ route('docs.overview', 'shifts') }}">Shifts</a>
            <a href="{{ route('docs.overview', 'break-rules') }}">Break Rules</a>
            <a href="{{ route('docs.overview', 'excel-grid') }}">Excel Grid</a>
            <a href="{{ route('docs.overview', 'analytics') }}">Analytics</a>
          </div>
          <small style="color:#94a3b8;font-size:12px;">Created by <strong style="color:#cbd5e1;">MD.Mahmudul Hasan</strong></small>
        </div>
        <div class="foot-tel">
          <a href="mailto:hello@workflow.io" class="foot-mail">hello@workflow.io</a>
          <strong>+880 1700-000000</strong>
          <small>Dhaka · Bangladesh (GMT+6)</small>
        </div>
      </div>
      <hr class="foot-hr">
      <div class="foot-soc">
        <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
        </a>
        <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
        </a>
        <a href="https://x.com" target="_blank" rel="noopener" aria-label="X" title="X / Twitter">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        </a>
        <a href="https://linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
        </a>
        <a href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube" title="YouTube">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
        </a>
      </div>
    </div>
  </footer>
</body>
</html>
