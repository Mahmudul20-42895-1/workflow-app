<?php
/**
 * Schedule Grid (PHP version)
 * Same UI, animations and behaviour as schedule-grid.html.
 * PHP supplies the page title, shift list, default schedule rule/month,
 * the schedule id from ?id=..., and the footer year.
 */
declare(strict_types=1);

date_default_timezone_set('Asia/Dhaka');           // change if your server/users use another zone

function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function js($v): string {                           // safe value for inline <script>
    return json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

$pageTitle   = 'Schedule Grid';
$backUrl     = 'schedules.php';                     // "All schedules" page
$scheduleId  = isset($_GET['id']) ? preg_replace('/[^A-Za-z0-9_-]/', '', (string)$_GET['id']) : '';

$shifts = [
    ['id' => 1, 'name' => 'Morning Logistics', 'start' => '07:00', 'end' => '15:30', 'brk' => 45, 'color' => '#22b8e8'],
    ['id' => 2, 'name' => 'Day Shift',         'start' => '09:00', 'end' => '17:00', 'brk' => 60, 'color' => '#1fb98a'],
    ['id' => 3, 'name' => 'Night Shift',       'start' => '22:00', 'end' => '06:00', 'brk' => 60, 'color' => '#8b7cf6'],
];

$now         = new DateTimeImmutable('now');
$defaultRule = ['shiftId' => 2, 'rest' => [5, 6]];  // Day Shift, Fri + Sat off
$defaultName = 'Schedule ' . $now->format('M Y');
$defYear     = (int)$now->format('Y');
$defMonth0   = (int)$now->format('n') - 1;          // JS months are 0-based
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #0a1220; --field: #0c1628;
    --border: rgba(255,255,255,.09); --border-strong: rgba(255,255,255,.18);
    --text: #f1f5f9; --text-dim: #94a3b8;
    --accent: #14b8a6; --accent-soft: rgba(20,184,166,.16);
    --danger: #f87171; --yellow: #fde68a;
  }
  * { box-sizing: border-box; margin: 0; }
  body { font-family: 'Inter', system-ui, sans-serif; color: var(--text); min-height: 100vh; display: flex; flex-direction: column;
    background: linear-gradient(135deg, #0a1220 0%, #0e1b36 48%, #0a1a28 100%); overflow-x: hidden; }

  header { display: flex; justify-content: space-between; align-items: center; padding: 28px max(56px, calc((100% - 1168px) / 2)) 8px; }
  header h1 { font-size: 34px; font-weight: 600; letter-spacing: -.025em; line-height: 1.15; }
  header p { font-size: 13px; color: var(--text-dim); margin-top: 8px; }
  footer { margin-top: auto; padding: 18px max(56px, calc((100% - 1168px) / 2)); font-size: 12px; color: var(--text-dim); }
  main { max-width: 1280px; width: 100%; margin: 0 auto; padding: 26px 56px 48px; flex: 1; }

  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; border: 0; cursor: pointer; font: 500 13px 'Inter', sans-serif; border-radius: 999px; padding: 11px 22px; transition: transform .3s, filter .4s, background .5s, border-color .5s, color .5s; text-decoration: none; }
  .btn:hover { filter: brightness(1.12); }
  .btn:active { transform: scale(.95); }
  .btn-teal { background: var(--accent); color: #04211e; }
  .btn-ghost { background: rgba(255,255,255,.07); color: var(--text); border: 1px solid var(--border); padding: 9px 16px; }
  .btn-line { background: transparent; color: var(--accent); border: 1px solid var(--accent); padding: 10px 20px; }
  .btn-line:hover { background: var(--accent); color: #04211e; filter: none; }
  .btn-danger { background: transparent; color: var(--danger); border: 1px solid rgba(248,113,113,.35); padding: 9px 16px; }
  .btn-danger:hover { background: rgba(248,113,113,.14); filter: none; }

  .panel { position: relative; background: rgba(16,27,48,.62); -webkit-backdrop-filter: blur(22px); backdrop-filter: blur(22px);
    border: 1px solid var(--border); border-radius: 24px; padding: 24px 28px;
    opacity: 0; transform: translateY(20px); transition: opacity 1.3s ease, transform .9s cubic-bezier(.25,.6,.25,1), border-color .6s; }
  .panel.in { opacity: 1; transform: none; }
  .card.in:hover { transform: translateY(-5px); border-color: var(--accent); }


  .back-link { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: var(--text-dim); text-decoration: none; margin-bottom: 10px; transition: color .4s; }
  .back-link:hover { color: var(--accent); }
  .kpis { display: grid; grid-template-columns: 1fr 380px; grid-template-rows: 350px; gap: 20px; }
  .stat { display: flex; flex-direction: column; } .stat .rings { margin: auto 0; padding-bottom: 14px; }
  .sh h2, .gl { font: 600 16px 'Inter', sans-serif; letter-spacing: 0; text-transform: none; color: var(--text); }
  .rings { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-top: 24px; }
  .ri { text-align: center; }
  .ri svg { width: 100%; max-width: 176px; display: block; margin: 0 auto; overflow: visible; }
  .ri .bgc { stroke: rgba(255,255,255,.1); }
  .ri .arc { transition: stroke-dasharray 2.4s cubic-bezier(.25,.6,.25,1) .5s; }
  .ri .ndl { transform-box: view-box; transform-origin: 60px 60px; transform: rotate(0deg); transition: transform 2.4s cubic-bezier(.25,.6,.25,1) .5s; }
  .ri .pv { display: block; font: 600 26px 'Space Grotesk','Inter',sans-serif; font-variant-numeric: tabular-nums; letter-spacing: -.01em; margin-top: 14px; }
  .ri .nm { display: block; font-size: 14px; color: var(--text-dim); margin-top: 6px; }
  .pl { display: inline-block; margin-top: 12px; font-size: 11px; font-weight: 500; padding: 3px 14px; border-radius: 999px; transition: background .6s, color .6s; }
  .pl.g { background: rgba(31,185,138,.18); color: #34d399; } .pl.y { background: rgba(253,230,138,.16); color: var(--yellow); }
  .pl.r { background: rgba(248,113,113,.16); color: var(--danger); } .pl.p { background: rgba(139,124,246,.2); color: #b4a9ff; }
  .side { display: grid; grid-template-rows: auto minmax(0, 1fr); gap: 20px; min-height: 0; }
  .goal { display: flex; flex-direction: column; justify-content: space-between; min-height: 0; background: linear-gradient(135deg, rgba(20,184,166,.85), rgba(59,91,219,.85)); border-color: rgba(255,255,255,.18); color: #fff; }
  .gh { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
  .gp { display: inline-flex; align-items: center; gap: 6px; border: 0; cursor: pointer; background: #fff; color: #12456b; font: 600 13px 'Inter', sans-serif; padding: 7px 12px 7px 14px; border-radius: 10px; white-space: nowrap; transition: filter .3s, transform .3s; }
  .gp:hover { filter: brightness(.95); } .gp:active { transform: scale(.96); }
  .goal .gl { color: #fff; }
  .goal b { display: block; font: 600 34px 'Space Grotesk','Inter',sans-serif; font-variant-numeric: tabular-nums; margin: 0; }
  .proj { display: flex; flex-direction: column; gap: 0; }
  .proj-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
    .proj-chart { position: relative; flex: 1; min-height: 0; margin-top: 16px; }
  .pplot { position: absolute; inset: 0 0 22px 0; cursor: crosshair; }
  .pplot svg { position: absolute; inset: 0; width: 100%; height: 100%; display: block; overflow: visible; pointer-events: none; }
  .pplot svg line, .pplot svg path { vector-effect: non-scaling-stroke; }
  #pGrid .h { stroke: rgba(255,255,255,.07); stroke-width: 1; } #pGrid .v { stroke: rgba(255,255,255,.04); stroke-width: 1; }
  #pClipR { width: 300px; transition: width 1.8s cubic-bezier(.25,.6,.25,1); }
  #pNow { stroke: rgba(255,255,255,.4); stroke-width: 1; stroke-dasharray: 3 3; opacity: 0; transition: opacity .25s; } #pNow.on { opacity: 1; }
  .pdot { position: absolute; width: 8px; height: 8px; border-radius: 50%; transform: translate(-50%,-50%); opacity: 0; transition: opacity .25s; pointer-events: none; }
  .ptip { position: absolute; padding: 3px 9px; border-radius: 8px; font: 600 12px 'Space Grotesk','Inter'; font-variant-numeric: tabular-nums; white-space: nowrap; background: rgba(14,22,42,.94); border: 1px solid; opacity: 0; transition: opacity .25s; pointer-events: none; z-index: 2; }
  .pdot.on, .ptip.on { opacity: 1; }
  .pdot.d1 { background: #22b8e8; } .ptip.t1 { color: #22b8e8; border-color: #22b8e8; }
  .pdot.d3 { background: #8b7cf6; } .ptip.t3 { color: #8b7cf6; border-color: #8b7cf6; }
  .pdot.d4 { background: #fde68a; } .ptip.t4 { color: #fde68a; border-color: #fde68a; }
  .pdot.d2 { background: #1fb98a; } .ptip.t2 { color: #1fb98a; border-color: #1fb98a; }
  .pmon { position: absolute; left: 0; right: 0; bottom: 0; display: grid; grid-template-columns: repeat(12, 1fr); }
  .pmon span { text-align: center; font-size: 11px; color: var(--text-dim); } .pmon span.now { color: var(--accent); font-weight: 600; }
.proj-legend { display: flex; gap: 12px; margin-top: 6px; flex-wrap: wrap; }
  .proj-legend span { display: flex; align-items: center; gap: 5px; font-size: 10px; color: var(--text-dim); }
  .proj-legend i { width: 20px; height: 2px; border-radius: 1px; display: inline-block; }
  .bar { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; padding: 14px 24px; margin-top: 20px; }
  .bar .sp { flex: 1; }
  .nav { display: flex; align-items: center; gap: 8px; }
  .nav button.ar { width: 36px; height: 36px; border-radius: 50%; border: 1px solid var(--border-strong); background: transparent; color: var(--text); font-size: 17px; cursor: pointer; transition: border-color .4s, transform .3s; }
  .nav button.ar:hover { border-color: var(--accent); } .nav button.ar:active { transform: scale(.92); }
  .mtitle { font: 600 22px 'Space Grotesk','Inter',sans-serif; min-width: 168px; text-align: center; letter-spacing: -.01em; }
  .seg { display: inline-flex; padding: 3px; border-radius: 999px; background: rgba(255,255,255,.06); border: 1px solid var(--border); }
  .seg button { border: 0; background: transparent; color: var(--text-dim); font: 500 12.5px 'Inter',sans-serif; padding: 7px 16px; border-radius: 999px; cursor: pointer; transition: background .5s, color .5s; }
  .seg button.on { background: var(--accent-soft); color: var(--accent); }
  .fld { background: var(--field); border: 1px solid var(--border); border-radius: 999px; color: var(--text); font: 400 13px 'Inter',sans-serif; padding: 9px 16px; outline: 0; transition: border-color .4s, width .5s; }
  .fld:focus { border-color: var(--accent); }
  .fld::placeholder { color: #64748b; }
  #q { width: 200px; } #q:focus { width: 250px; }
  .sel { display: inline-flex; align-items: center; justify-content: space-between; gap: 10px; cursor: pointer; text-align: left; }
  .sel::after { content: ""; width: 6px; height: 6px; border-right: 1.5px solid var(--text-dim); border-bottom: 1.5px solid var(--text-dim); transform: rotate(45deg) translateY(-2px); flex: none; }
  .dot { display: inline-block; width: 9px; height: 9px; border-radius: 50%; margin-right: 8px; vertical-align: 0; }

  .tbl { margin-top: 20px; padding: 12px 28px 16px; }
  .th, .rw { display: grid; grid-template-columns: 1.1fr 1.6fr 1.3fr .6fr; align-items: center; gap: 16px; }
  .th { padding: 10px 0 12px; font-size: 12.5px; color: var(--text-dim); border-bottom: 1px solid var(--border); }
  .r { text-align: right; }
  .rw { height: 62px; border-bottom: 1px solid rgba(255,255,255,.055); cursor: pointer; font-size: 14px; position: relative; transition: background .5s, padding .5s; border-radius: 0; }
  .rw:last-child { border-bottom: 0; }
  .rw:hover { background: rgba(255,255,255,.035); }
  .rw .d { font: 500 15px 'Space Grotesk','Inter',sans-serif; font-variant-numeric: tabular-nums; display: flex; align-items: center; gap: 10px; }
  .rw .d small { font: 400 12px 'Inter'; color: var(--text-dim); min-width: 28px; }
  .rw .d i { width: 6px; height: 6px; border-radius: 50%; background: var(--accent); margin-left: -16px; margin-right: 4px; }
  .dot { display: inline-block; width: 9px; height: 9px; border-radius: 50%; margin-right: 10px; vertical-align: 0; }
  .rw .t { font-variant-numeric: tabular-nums; color: var(--text-dim); }
  .rw .n { font: 500 14px 'Space Grotesk','Inter'; text-align: right; font-variant-numeric: tabular-nums; }
  .rw.off .sh, .rw.off .t, .rw.off .n { color: #64748b; }
  .rw.today .d { color: var(--accent); }
  .none { text-align: center; padding: 50px 0; color: var(--text-dim); font-size: 13px; }
  .edit { position: fixed; z-index: 75; width: 250px; background: rgba(96,102,114,.42); -webkit-backdrop-filter: blur(22px) saturate(1.5); backdrop-filter: blur(22px) saturate(1.5); border: 1px solid rgba(255,255,255,.12); border-radius: 22px; padding: 18px 12px 14px; box-shadow: 0 18px 44px rgba(0,0,0,.35); opacity: 0; transform: translateY(10px) scale(.97); pointer-events: none; transition: opacity .4s, transform .4s; }
  .edit.show { opacity: 1; transform: none; pointer-events: auto; }
  .edit .fld { background: rgba(255,255,255,.12); border-color: rgba(255,255,255,.18); }
  .edit .opt:hover, .menu button:hover { background: rgba(255,255,255,.14); }
  .edit .opt.on, .menu button.on { background: rgba(255,255,255,.22); color: #fff; }
  .edit h4 { font: 600 16px 'Space Grotesk','Inter'; padding: 0 10px 10px; }
  .opts { display: grid; gap: 2px; }
  .opt { display: flex; align-items: center; width: 100%; border: 0; background: transparent; color: var(--text); font: 400 13px 'Inter'; padding: 10px; border-radius: 12px; cursor: pointer; text-align: left; transition: background .3s, color .3s; }
  .opt:hover { background: rgba(255,255,255,.06); } .opt.on { background: var(--accent-soft); color: var(--accent); }
  .tm { display: flex; align-items: center; gap: 8px; margin: 12px 10px 0; padding-top: 14px; border-top: 1px solid var(--border); transition: opacity .4s; }
  .tm.dis { opacity: .3; pointer-events: none; }
  .tm i { width: 10px; height: 1px; background: var(--text-dim); flex: none; }
  .tm .fld { width: 100%; min-width: 0; text-align: center; border-radius: 12px; padding: 9px 4px; font-variant-numeric: tabular-nums; }
  .bulk { position: fixed; left: 50%; bottom: 30px; transform: translate(-50%, 30px); opacity: 0; pointer-events: none; display: flex; align-items: center; gap: 10px; padding: 10px 12px 10px 22px; background: rgba(96,102,114,.42); -webkit-backdrop-filter: blur(22px) saturate(1.5); backdrop-filter: blur(22px) saturate(1.5); border: 1px solid rgba(255,255,255,.12); border-radius: 999px; box-shadow: 0 20px 50px rgba(0,0,0,.5); transition: opacity .6s, transform .6s; z-index: 40; font-size: 13px; }
  .bulk.show { opacity: 1; transform: translate(-50%, 0); pointer-events: auto; }
  .bulk .btn { padding: 8px 16px; }

  .menu { position: fixed; z-index: 70; background: rgba(96,102,114,.42); -webkit-backdrop-filter: blur(22px) saturate(1.5); backdrop-filter: blur(22px) saturate(1.5); border: 1px solid rgba(255,255,255,.12); border-radius: 18px; padding: 6px; box-shadow: 0 20px 50px rgba(0,0,0,.55); max-height: 260px; overflow: auto; opacity: 0; transform: translateY(-6px); pointer-events: none; transition: opacity .35s, transform .35s; min-width: 120px; }
  .menu.show { opacity: 1; transform: none; pointer-events: auto; }
  .menu button { display: flex; align-items: center; width: 100%; border: 0; background: transparent; color: var(--text); font: 400 13px 'Inter'; padding: 8px 14px; border-radius: 12px; cursor: pointer; text-align: left; font-variant-numeric: tabular-nums; transition: background .3s; }
  .menu button:hover { background: rgba(255,255,255,.07); } .menu button.on { color: var(--accent); background: var(--accent-soft); }
  .menu .yr { display: flex; align-items: center; justify-content: space-between; padding: 4px 6px 8px; }
  .menu .yr b { font: 600 17px 'Space Grotesk'; } .menu .yr button { width: 30px; height: 30px; padding: 0; justify-content: center; border-radius: 50%; border: 1px solid var(--border-strong); }
  .menu .mg { display: grid; grid-template-columns: repeat(4, 1fr); gap: 4px; width: 250px; } .menu .mg button { justify-content: center; padding: 8px 0; }
  .toast { position: fixed; bottom: 32px; left: 50%; transform: translate(-50%, 20px); background: var(--accent); color: #04211e; font-weight: 500; font-size: 14px; padding: 12px 24px; border-radius: 999px; opacity: 0; pointer-events: none; transition: opacity .6s, transform .6s; z-index: 80; }
  .toast.show { opacity: 1; transform: translate(-50%, 0); }
  @media (max-width: 1000px) { .kpis { grid-template-columns: 1fr; grid-template-rows: auto; } .proj-chart { min-height: 200px; } .rings { grid-template-columns: repeat(2, 1fr); gap: 28px 12px; } }
  @media (max-width: 640px) { header, main, footer { padding-left: 16px; padding-right: 16px; } header h1 { font-size: 30px; } }
  @media (prefers-reduced-motion: reduce) { * { transition-duration: .01ms !important; animation: none !important; } }
</style>
</head>
<body>
<header>
  <div>
    <a class="back-link" href="<?= e($backUrl) ?>">&larr; All schedules</a>
    <h1 id="title">Schedule</h1>
    <p id="sub"></p>
  </div>
  <div style="display:flex;gap:10px"><button class="btn btn-ghost" id="xls" type="button">Excel</button><button class="btn btn-teal" id="csv" type="button">Export CSV</button></div>
</header>
<main>
  <section class="kpis" id="kpis">
    <div class="panel stat" id="statP">
      <div class="sh"><div><h2>Statistics</h2></div></div>
      <div class="rings" id="rings"></div>
    </div>
    <div class="side">
      <div class="panel goal" id="goalP">
        <div class="gh"><div><span class="gl" id="goalT">Monthly goal</span></div><button class="gp" id="gp" type="button" aria-haspopup="listbox"><span id="goalMode">Monthly</span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></button></div>
        <b id="goalNum">0h</b>
      </div>
      <div class="panel proj" id="projP">
        <div class="proj-top"><div><span class="gl">Projection</span></div></div>
        <div class="proj-chart">
          <div class="pplot" id="pPlot">
            <svg id="projSvg" viewBox="0 0 300 100" preserveAspectRatio="none" aria-hidden="true">
              <defs>
                <linearGradient id="pg1" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#22b8e8" stop-opacity=".38"/><stop offset="1" stop-color="#22b8e8" stop-opacity="0"/></linearGradient>
                <linearGradient id="pg2" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1fb98a" stop-opacity=".3"/><stop offset="1" stop-color="#1fb98a" stop-opacity="0"/></linearGradient>
                <clipPath id="pClip"><rect id="pClipR" x="0" y="0" height="100"/></clipPath>
              </defs>
              <g id="pGrid"></g>
              <g clip-path="url(#pClip)">
                <path id="pArea1" fill="url(#pg1)" stroke="none"/>
                <path id="pLine1" fill="none" stroke="#22b8e8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path id="pLine2" fill="none" stroke="#1fb98a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path id="pLine3" fill="none" stroke="#8b7cf6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path id="pLine4" fill="none" stroke="#fde68a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </g>
              <line id="pNow" x1="0" x2="0" y1="0" y2="100"/>
            </svg>
            <span class="pdot d1" id="pDot1"></span><span class="pdot d2" id="pDot2"></span><span class="pdot d3" id="pDot3"></span><span class="pdot d4" id="pDot4"></span>
            <span class="ptip t1" id="pTip1"></span><span class="ptip t2" id="pTip2"></span><span class="ptip t3" id="pTip3"></span><span class="ptip t4" id="pTip4"></span>
          </div>
          <div class="pmon" id="pMon"></div>
        </div>
      </div>
    </div>
  </section>
  <section class="panel bar" id="bar">
    <div class="nav"><button class="ar" id="prev" type="button" aria-label="Previous">&lsaquo;</button><button class="mtitle fld" id="mt" type="button" style="border-radius:999px;cursor:pointer"></button><button class="ar" id="next" type="button" aria-label="Next">&rsaquo;</button></div>
    <button class="btn btn-ghost" id="today" type="button">Today</button>
    <div class="seg" id="seg"><button data-v="month" class="on" type="button">Month</button><button data-v="week" type="button">Week</button></div>
    <span class="sp"></span>
    <input class="fld" id="q" type="search" placeholder="Search note or shift">
    <button class="fld sel" id="st" type="button" data-v="all" style="min-width:118px">All status</button>
  </section>
<section class="panel tbl" id="tbl"><div class="th"><span>Date</span><span>Shift</span><span>Time</span><span class="r">Net</span></div><div id="rows"></div><div class="none" id="none" hidden>No days match your filters</div></section>
</main>
<footer>WorkFlow &copy; <?= date('Y') ?> &mdash; Premium Work Schedule &amp; Shift Management</footer>
<div class="edit" id="edit" role="dialog" aria-label="Edit day"></div>
<div class="menu" id="menu"></div>
<div class="toast" id="toast" role="status"></div>
<script>
  /* ---------- shared data (same code is used by schedule-grid.html) ---------- */
  const SHIFTS = <?= js($shifts) ?>;
  const MON = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
  const DOW = ["Sun","Mon","Tue","Wed","Thu","Fri","Sat"];
  const KEY = "wf-schedules";
  const pad = n => String(n).padStart(2, "0");
  const ymd = d => d.getFullYear() + "-" + pad(d.getMonth() + 1) + "-" + pad(d.getDate());
  const parse = s => { const [y, m, d] = s.split("-").map(Number); return new Date(y, m - 1, d); };
  const toMin = t => { const [h, m] = (t || "00:00").split(":").map(Number); return h * 60 + m; };
  const fmtH = m => { const h = Math.floor(m / 60), r = m % 60; return r ? h + "h " + pad(r) + "m" : h + "h"; };
  const esc = s => String(s == null ? "" : s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  const shiftOf = id => SHIFTS.find(s => s.id === id);

  function netOf(e) {
    if (e.status !== "working") return 0;
    const total = ((toMin(e.out) - toMin(e.in) + 1440) % 1440) || 1440;
    return Math.max(total - (e.brk || 0), 0);
  }
  function makeDay(dateStr, rule) {
    const d = parse(dateStr), rest = rule.rest.includes(d.getDay()), s = shiftOf(rule.shiftId) || SHIFTS[1];
    return rest ? { shift: null, status: "off", in: "", out: "", brk: 0, note: "" }
                : { shift: s.id, status: "working", in: s.start, out: s.end, brk: s.brk, note: "" };
  }
  function buildMonth(year, month, rule) {
    const days = {}, n = new Date(year, month + 1, 0).getDate();
    for (let i = 1; i <= n; i++) { const k = year + "-" + pad(month + 1) + "-" + pad(i); days[k] = makeDay(k, rule); }
    return days;
  }
  function load() {
    try { const v = JSON.parse(localStorage.getItem(KEY)); if (Array.isArray(v) && v.length) return v; } catch (e) {}
    const rule = <?= js($defaultRule) ?>;
    return [{ id: "s1", name: <?= js($defaultName) ?>, active: true, rule, days: buildMonth(<?= $defYear ?>, <?= $defMonth0 ?>, rule) }];
  }
  function save(list) { try { localStorage.setItem(KEY, JSON.stringify(list)); } catch (e) {} }
  function summary(sc) {
    const keys = Object.keys(sc.days).sort(), list = keys.map(k => sc.days[k]);
    const working = list.filter(e => e.status === "working").length;
    return { first: keys[0], last: keys[keys.length - 1], total: list.length, working, off: list.length - working, minutes: list.reduce((s, e) => s + netOf(e), 0) };
  }
  const longDate = s => { const d = parse(s); return MON[d.getMonth()] + " " + pad(d.getDate()) + ", " + d.getFullYear(); };

  /* ---------- exports ---------- */
  function rowsOf(sc) {
    return Object.keys(sc.days).sort().map(k => {
      const e = sc.days[k], s = shiftOf(e.shift), d = parse(k);
      return [k, ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"][d.getDay()], s ? s.name : "Off day", e.status, e.in, e.out, e.brk, +(netOf(e) / 60).toFixed(2), e.note || ""];
    });
  }
  const HEAD = ["Date", "Day", "Shift", "Status", "Time in", "Time out", "Break (min)", "Net hours", "Note"];
  function download(name, mime, text) {
    const a = document.createElement("a");
    a.href = URL.createObjectURL(new Blob([text], { type: mime })); a.download = name; a.click();
    setTimeout(() => URL.revokeObjectURL(a.href), 2000);
  }
  function exportCsv(sc) {
    const q = v => '"' + String(v).replace(/"/g, '""') + '"';
    download(sc.name + ".csv", "text/csv", "﻿" + [HEAD].concat(rowsOf(sc)).map(r => r.map(q).join(",")).join("\n"));
  }
  function exportXls(sc) {
    const cell = (v, n) => '<Cell><Data ss:Type="' + (n ? "Number" : "String") + '">' + esc(v) + "</Data></Cell>";
    const body = [HEAD].concat(rowsOf(sc)).map((r, i) => "<Row>" + r.map((v, j) => cell(v, i > 0 && (j === 6 || j === 7))).join("") + "</Row>").join("");
    download(sc.name + ".xls", "application/vnd.ms-excel",
      '<' + '?xml version="1.0"?><' + '?mso-application progid="Excel.Sheet"?><Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"><Worksheet ss:Name="Schedule"><Table>' + body + "</Table></Worksheet></Workbook>");
  }


  /* ---------- page ---------- */
  const $ = id => document.getElementById(id);
  const toast = m => { const t = $("toast"); t.textContent = m; t.classList.add("show"); clearTimeout(toast.t); toast.t = setTimeout(() => t.classList.remove("show"), 2200); };
  let schedules = load();
  const id = <?= js($scheduleId) ?> || new URLSearchParams(location.search).get("id");
  let sc = schedules.find(x => x.id === id) || schedules.find(x => x.active) || schedules[0];
  let view = "month", cur = new Date(), selected = new Set(), statusF = "all", query = "", firstPaint = true;
  if (sc) { const f = summary(sc).first; if (f) { const d = parse(f); const t = new Date(); cur = (t >= d && t <= parse(summary(sc).last)) ? t : d; } }
  const todayS = ymd(new Date());

  function ensure(k) { if (!sc.days[k]) sc.days[k] = makeDay(k, sc.rule); return sc.days[k]; }
  function range() {
    const out = [];
    if (view === "month") { const n = new Date(cur.getFullYear(), cur.getMonth() + 1, 0).getDate(); for (let i = 1; i <= n; i++) out.push(ymd(new Date(cur.getFullYear(), cur.getMonth(), i))); }
    else { const s = new Date(cur.getFullYear(), cur.getMonth(), cur.getDate() - cur.getDay()); for (let i = 0; i < 7; i++) out.push(ymd(new Date(s.getFullYear(), s.getMonth(), s.getDate() + i))); }
    return out;
  }
  let saveT; function persist() { clearTimeout(saveT); saveT = setTimeout(() => save(schedules), 700); }

  function title() {
    if (view === "month") return MON[cur.getMonth()] + " " + cur.getFullYear();
    const r = range(), a = parse(r[0]), b = parse(r[6]);
    return MON[a.getMonth()] + " " + a.getDate() + " – " + (a.getMonth() !== b.getMonth() ? MON[b.getMonth()] + " " : "") + b.getDate();
  }
  const RC = 2 * Math.PI * 40;
  const fh = v => (Math.round(v * 10) / 10).toString().replace(/\.0$/, "") + "h";
  let kBuilt = false;
  function countTo(el, to, f, dur, pctSign) { const t0 = performance.now(); (function st(t) { const p = Math.min((t - t0) / dur, 1); { const v = f(to * (1 - Math.pow(1 - p, 3))); if (pctSign) el.textContent = v + "%"; else el.textContent = v; } if (p < 1) requestAnimationFrame(st); })(t0); }
  function stats(keys) {
    const list = keys.map(k => sc.days[k] || makeDay(k, sc.rule)), w = list.filter(e => e.status === "working"), mins = list.reduce((a, e) => a + netOf(e), 0), hrs = mins / 60;
    const planned = keys.filter(k => !sc.rule.rest.includes(parse(k).getDay())).length, target = planned * 8, avg = w.length ? hrs / w.length : 0;
    const pc = (v, t) => t ? Math.min(v / t, 1) : 0;
    return { list, w, hrs, planned, target, avg, rings: [
      { n: "Hours", f: pc(hrs, target), v: fh(hrs), pill: hrs >= target * .95 ? ["On track", "g"] : hrs >= target * .75 ? ["Close", "y"] : ["Behind", "r"], sub: "of " + fh(target) + " goal" },
      { n: "Working", f: pc(w.length, list.length), v: w.length + " days", pill: w.length === planned ? ["On track", "g"] : ["Changed", "p"], sub: w.length + " of " + list.length + " days" },
      { n: "Rest", f: pc(list.length - w.length, list.length), v: (list.length - w.length) + " days", pill: list.length - w.length === list.length - planned ? ["On track", "g"] : ["Changed", "p"], sub: (list.length - w.length) + " of " + list.length + " days" },
      { n: "Average", f: pc(avg, 8), v: fh(avg), pill: avg >= 7 ? ["On track", "g"] : avg >= 5 ? ["Close", "y"] : ["Low", "r"], sub: "per working day" } ] };
  }
  let goalMode = "monthly";
  function goalKeys() {
    const y = cur.getFullYear(), an = goalMode === "annual", m0 = an ? 0 : cur.getMonth(), m1 = an ? 11 : cur.getMonth(), out = [];
    for (let m = m0; m <= m1; m++) for (let i = 1, n = new Date(y, m + 1, 0).getDate(); i <= n; i++) out.push(y + "-" + pad(m + 1) + "-" + pad(i));
    return out;
  }
  const modeTitle = () => goalMode === "annual" ? String(cur.getFullYear()) : MON[cur.getMonth()] + " " + cur.getFullYear();
  function goalPaint(anim) {
    const g = stats(goalKeys()), an = goalMode === "annual";
    $("goalT").textContent = an ? "Annual goal" : "Monthly goal";
    $("goalMode").textContent = an ? "Annual" : "Monthly";
    if (anim) countTo($("goalNum"), g.hrs, fh, 2000); else $("goalNum").textContent = fh(g.hrs);
  }
  $("gp").onclick = e => openMenu(e.currentTarget, [["monthly", "Monthly"], ["annual", "Annual"]].map(a => '<button type="button" data-p="' + a[0] + '"' + (goalMode === a[0] ? ' class="on"' : "") + ">" + a[1] + "</button>").join(""), v => { goalMode = v; closeMenu(); kpis(range(), true); });
  function kpis(keys, anim) {
    const d = stats(goalKeys());
    if (!kBuilt) {
      const ARC = "M14 60 A46 46 0 0 1 106 60", COL = ["#22b8e8", "#1fb98a", "#8b7cf6", "#fde68a"];
      $("rings").innerHTML = d.rings.map((r, i) => '<div class="ri"><svg viewBox="0 0 120 66" aria-hidden="true">' +
        '<path class="bgc" d="' + ARC + '" pathLength="100" fill="none" stroke-width="7" stroke-linecap="round"/>' +
        '<path class="arc" d="' + ARC + '" pathLength="100" fill="none" stroke="' + COL[i] + '" stroke-width="7" stroke-linecap="round" stroke-dasharray="0 100"/>' +
        '<g class="ndl" fill="' + COL[i] + '"><path d="M32 60 L60 58.6 L60 61.4 Z"/></g>' +
        '<circle cx="60" cy="60" r="4" fill="' + COL[i] + '"/></svg>' +
        '<b class="pv">0.00%</b><span class="nm">' + r.n + '</span></div>').join("");
      kBuilt = true;
    }
    $("rings").querySelectorAll(".ri").forEach((el, i) => {
      const r = d.rings[i], go = () => {
        el.querySelector(".arc").setAttribute("stroke-dasharray", (r.f * 100) + " 100");
        el.querySelector(".ndl").style.transform = "rotate(" + (r.f * 180) + "deg)";
        const t = el.querySelector(".pv"), pct = r.f * 100;
        if (anim) countTo(t, pct, v => v.toFixed(2), 2000, true); else t.textContent = pct.toFixed(2) + "%";
      };
      if (anim) {
        const arc = el.querySelector(".arc"), nd = el.querySelector(".ndl");
        arc.style.transition = nd.style.transition = "none";
        arc.setAttribute("stroke-dasharray", "0 100"); nd.style.transform = "rotate(0deg)";
        el.querySelector(".pv").textContent = "0.00%";
        void arc.getBoundingClientRect();
        arc.style.transition = nd.style.transition = "";
      }
      anim ? setTimeout(go, 700 + i * 350) : go();
    });
    goalPaint(anim);
    projPaint(anim);
    ["statP", "goalP", "projP"].forEach((id, i) => anim ? setTimeout(() => $(id).classList.add("in"), 100 + i * 450) : $(id).classList.add("in"));
  }
  /* ---------- projection chart: full year, one point per month ---------- */
  let PJ = null, pjBound = false;
  function monoPath(p) {
    const n = p.length, dx = [], m = [], t = [];
    for (let i = 0; i < n - 1; i++) { dx[i] = p[i + 1][0] - p[i][0]; m[i] = (p[i + 1][1] - p[i][1]) / dx[i]; }
    t[0] = m[0]; t[n - 1] = m[n - 2];
    for (let i = 1; i < n - 1; i++) t[i] = m[i - 1] * m[i] <= 0 ? 0 : (m[i - 1] + m[i]) / 2;
    for (let i = 0; i < n - 1; i++) {
      if (m[i] === 0) { t[i] = t[i + 1] = 0; continue; }
      const a = t[i] / m[i], b = t[i + 1] / m[i], h = Math.hypot(a, b);
      if (h > 3) { const k = 3 / h; t[i] = k * a * m[i]; t[i + 1] = k * b * m[i]; }
    }
    let d = "M" + p[0][0].toFixed(2) + " " + p[0][1].toFixed(2);
    for (let i = 0; i < n - 1; i++) { const h = dx[i] / 3; d += " C" + (p[i][0] + h).toFixed(2) + " " + (p[i][1] + t[i] * h).toFixed(2) + " " + (p[i + 1][0] - h).toFixed(2) + " " + (p[i + 1][1] - t[i + 1] * h).toFixed(2) + " " + p[i + 1][0].toFixed(2) + " " + p[i + 1][1].toFixed(2); }
    return d;
  }
  const PJS = [{ n: "Hours" }, { n: "Working" }, { n: "Rest" }, { n: "Average" }];
  const pjFmt = [v => fh(v), v => Math.round(v) + " days", v => Math.round(v) + " days", v => fh(v)];
  function pjHide() { $("pNow").classList.remove("on"); PJS.forEach((_, i) => { $("pDot" + (i + 1)).classList.remove("on"); $("pTip" + (i + 1)).classList.remove("on"); }); }
  function pjShow(i) {
    if (!PJ) return;
    const pl = $("pPlot"), W = pl.clientWidth, Hh = pl.clientHeight, gap = 24;
    $("pNow").setAttribute("x1", PJ.pts[0][i][0]); $("pNow").setAttribute("x2", PJ.pts[0][i][0]); $("pNow").classList.add("on");
    const items = PJS.map((s, k) => ({ k, px: PJ.pts[k][i][0] / 300 * W, py: PJ.pts[k][i][1] / 100 * Hh, v: PJ.vals[k][i] })).sort((a, b) => a.py - b.py);
    items.forEach((o, r) => {
      const dot = $("pDot" + (o.k + 1)), tip = $("pTip" + (o.k + 1));
      dot.style.left = o.px + "px"; dot.style.top = o.py + "px"; dot.classList.add("on");
      tip.textContent = PJS[o.k].n + " " + pjFmt[o.k](o.v); tip.classList.add("on");
      const tw = tip.offsetWidth; let side = r % 2 ? "r" : "l";
      if (side === "l" && o.px - 12 - tw < 0) side = "r"; else if (side === "r" && o.px + 12 + tw > W) side = "l";
      o.side = side; o.tip = tip; o.ty = o.py;
    });
    ["l", "r"].forEach(sd => { let last = -1e9; items.filter(o => o.side === sd).forEach(o => { o.ty = Math.max(o.py, last + gap); last = o.ty; }); });
    items.forEach(o => { o.tip.style.left = (o.side === "l" ? o.px - 12 : o.px + 12) + "px"; o.tip.style.top = o.ty + "px"; o.tip.style.transform = "translate(" + (o.side === "l" ? "-100%" : "0") + ",-50%)"; });
  }
  function projPaint(anim) {
    const y = cur.getFullYear(), W = 300, H = 100, vals = [[], [], [], []];
    for (let m = 0; m < 12; m++) {
      let hr = 0, wk = 0; const nd = new Date(y, m + 1, 0).getDate();
      for (let i = 1; i <= nd; i++) { const k = y + "-" + pad(m + 1) + "-" + pad(i), e = sc.days[k] || makeDay(k, sc.rule); hr += netOf(e) / 60; if (e.status === "working") wk++; }
      vals[0].push(hr); vals[1].push(wk); vals[2].push(nd - wk); vals[3].push(wk ? hr / wk : 0);
    }
    const X = i => (i + .5) / 12 * W;
    const pts = vals.map(arr => { const lo0 = Math.min(...arr), hi0 = Math.max(...arr), span = Math.max(hi0 - lo0, hi0 * .1, 1), lo = Math.max(0, lo0 - span * .35), hi = hi0 + span * .25; return arr.map((v, i) => [X(i), H - 6 - (v - lo) / (hi - lo) * (H - 18)]); });
    PJ = { pts, vals };
    let g = ""; for (let k = 0; k < 4; k++) { const gy = 10 + k * 25; g += '<line class="h" x1="0" x2="300" y1="' + gy + '" y2="' + gy + '"/>'; }
    for (let i = 0; i < 12; i++) g += '<line class="v" x1="' + X(i).toFixed(2) + '" x2="' + X(i).toFixed(2) + '" y1="0" y2="100"/>';
    $("pGrid").innerHTML = g;
    pts.forEach((p, k) => $("pLine" + (k + 1)).setAttribute("d", monoPath(p)));
    $("pArea1").setAttribute("d", monoPath(pts[0]) + " L" + pts[0][11][0].toFixed(2) + " " + H + " L" + pts[0][0][0].toFixed(2) + " " + H + " Z");
    const now = new Date(), curM = now.getFullYear() === y ? now.getMonth() : -1;
    $("pMon").innerHTML = MON.map((m, i) => '<span' + (i === curM ? ' class="now"' : "") + ">" + m + "</span>").join("");
    const cr = $("pClipR");
    if (anim) { cr.style.transition = "none"; cr.style.width = "0px"; void cr.getBoundingClientRect(); cr.style.transition = ""; setTimeout(() => { cr.style.width = "300px"; }, 600); }
    else cr.style.width = "300px";
    pjHide();
    if (!pjBound) {
      pjBound = true; const pl = $("pPlot");
      const at = ev => { const r = pl.getBoundingClientRect(), c = (ev.touches ? ev.touches[0].clientX : ev.clientX) - r.left; pjShow(Math.max(0, Math.min(11, Math.floor(c / r.width * 12)))); };
      pl.addEventListener("mousemove", at); pl.addEventListener("mouseleave", pjHide);
      pl.addEventListener("touchstart", at, { passive: true }); pl.addEventListener("touchmove", at, { passive: true });
    }
  }
  function tint(el) { el.classList.add("in"); }

  function render() {
    if (!sc) { $("title").textContent = "Schedule not found"; $("rows").innerHTML = ""; return; }
    head(); const keys = range(); keys.forEach(ensure); kpis(keys, firstPaint); drawRows(keys);
    const panels = [$("bar"), $("tbl")];
    panels.forEach((p, i) => firstPaint ? setTimeout(() => tint(p), 1900 + i * 450) : tint(p));
    firstPaint = false;
  }
  function head() {
    $("title").textContent = sc.name;
    const s = summary(sc); $("sub").textContent = longDate(s.first) + " to " + longDate(s.last);
    $("mt").textContent = title();
  }
  function drawRows(keys) {
    const q = query.trim().toLowerCase();
    const shown = keys.filter(k => { const e = sc.days[k], sh = shiftOf(e.shift);
      if (statusF !== "all" && e.status !== statusF) return false;
      return !q || (e.note || "").toLowerCase().includes(q) || (sh && sh.name.toLowerCase().includes(q)) || k.includes(q); });
    $("none").hidden = shown.length > 0;
    $("rows").innerHTML = shown.map(k => {
      const e = sc.days[k], sh = shiftOf(e.shift), off = e.status !== "working", d = parse(k);
      return '<div class="rw' + (off ? " off" : "") + (k === todayS ? " today" : "") + '" data-k="' + k + '" tabindex="0" role="button" aria-label="Edit ' + k + '">' +
        '<span class="d">' + (k === todayS ? "<i></i>" : "") + pad(d.getDate()) + " " + MON[d.getMonth()] + "<small>" + DOW[d.getDay()] + "</small></span>" +
        '<span class="sh">' + (off ? "Day off" : esc(sh ? sh.name : "Working")) + "</span>" +
        '<span class="t">' + (off ? "–" : e.in + " – " + e.out) + "</span>" +
        '<span class="n">' + (off ? "–" : fh(netOf(e) / 60)) + "</span></div>";
    }).join("");
  }
  function refresh() { head(); const keys = range(); kpis(keys, false); drawRows(keys); persist(); }

  /* ---------- floating menu ---------- */
  const menu = $("menu"); let menuFor = null;
  function openMenu(anchor, html, onPick, key) {
    if (menuFor === anchor) return closeMenu();
    menu.innerHTML = html; menuFor = anchor; menu._pick = onPick;
    const r = anchor.getBoundingClientRect(); menu.style.minWidth = Math.max(120, r.width) + "px";
    menu.classList.add("show");
    const mh = menu.offsetHeight, below = innerHeight - r.bottom > mh + 12;
    menu.style.left = Math.max(8, Math.min(r.left, innerWidth - menu.offsetWidth - 8)) + "px";
    menu.style.top = (below ? r.bottom + 6 : Math.max(8, r.top - mh - 6)) + "px";
    const on = menu.querySelector(".on"); if (on) menu.scrollTop = on.offsetTop - menu.clientHeight / 2 + on.offsetHeight / 2;
  }
  function closeMenu() { menu.classList.remove("show"); menuFor = null; }
  menu.addEventListener("click", e => { const b = e.target.closest("[data-p]"); if (b && menu._pick) menu._pick(b.dataset.p, b); });
  document.addEventListener("mousedown", e => { if (!menu.contains(e.target) && e.target !== menuFor && !(menuFor && menuFor.contains && menuFor.contains(e.target))) closeMenu(); });
  document.addEventListener("keydown", e => { if (e.key === "Escape") closeMenu(); });
  addEventListener("scroll", e => { if (e.target !== menu && !menu.contains(e.target)) closeMenu(); }, true); addEventListener("resize", closeMenu);

  const SLOTS = []; for (let m = 0; m < 1440; m += 30) SLOTS.push(pad(Math.floor(m / 60)) + ":" + pad(m % 60));
  function timeMenu(inp, tr) {
    const f = inp.dataset.f;
    openMenu(inp, SLOTS.map(t => '<button type="button" data-p="' + t + '"' + (t === inp.dataset.v ? ' class="on"' : "") + ">" + t + "</button>").join(""), v => { setTime(inp, tr, v); closeMenu(); });
  }
  function setTime(inp, tr, v) {
    const e = sc.days[tr.dataset.k]; e[inp.dataset.f] = v; inp.value = v; inp.dataset.v = v; rowUpdate(tr);
  }
  function normTime(v) {
    const m = /^(\d{1,2}):?(\d{2})?$/.exec(v.trim()); if (!m) return null;
    const h = +m[1], mi = m[2] == null ? 0 : +m[2]; if (h > 23 || mi > 59) return null; return pad(h) + ":" + pad(mi);
  }

  /* ---------- day editor ---------- */
  const edit = $("edit"); let eX = null, eK = null, eAnchor = null;
  function closeEdit() { edit.classList.remove("show"); eAnchor = null; }
  function drawEdit() {
    const e = ensure(eK), off = e.status !== "working", d = parse(eK);
    edit.innerHTML = '<h4>' + DOW[d.getDay()] + ", " + pad(d.getDate()) + " " + MON[d.getMonth()] + '</h4>' +
      '<div class="opts">' + SHIFTS.map(x => '<button class="opt' + (e.shift === x.id && !off ? " on" : "") + '" data-es="' + x.id + '" type="button">' + esc(x.name) + "</button>").join("") +
      '<button class="opt' + (off ? " on" : "") + '" data-es="off" type="button">Day off</button></div>' +
      '<div class="tm' + (off ? " dis" : "") + '"><input class="fld" id="eIn" value="' + e.in + '" maxlength="5" inputmode="numeric" autocomplete="off" aria-label="Start"><i></i><input class="fld" id="eOut" value="' + e.out + '" maxlength="5" inputmode="numeric" autocomplete="off" aria-label="End"></div>';
  }
  function openEdit(k, anchor) {
    if (eAnchor === anchor) return closeEdit();
    closeMenu(); eK = k; eAnchor = anchor; drawEdit();
    const r = anchor.getBoundingClientRect(), w = 250, h = edit.offsetHeight;
    edit.style.left = Math.max(10, Math.min(r.left + Math.min(r.width * .45, 420) - w / 2, innerWidth - w - 10)) + "px";
    edit.style.top = (innerHeight - r.bottom > h + 14 ? r.bottom + 10 : Math.max(10, r.top - h - 10)) + "px";
    edit.classList.add("show");
  }
  function editRefresh(redraw) { if (redraw) drawEdit(); refresh(); }
  edit.addEventListener("click", ev => {
    const b = ev.target.closest("[data-es]"), e = ensure(eK);
    if (b) { if (b.dataset.es === "off") setStatus(e, "off"); else { const s = shiftOf(+b.dataset.es); Object.assign(e, { shift: s.id, status: "working", in: s.start, out: s.end, brk: s.brk }); } editRefresh(true); }
    if (ev.target.id === "eDone") closeEdit();
  });
  edit.addEventListener("input", ev => {
    const t = ev.target, e = ensure(eK);
    if (t.id === "eIn" || t.id === "eOut") {
      let v = t.value.replace(/[^\d:]/g, "");
      if (/^\d{3,4}$/.test(v)) v = v.slice(0, v.length - 2) + ":" + v.slice(-2); else if (/^\d{2}$/.test(v) && ev.inputType !== "deleteContentBackward") v += ":";
      t.value = v.slice(0, 5); if (/^\d{2}:\d{2}$/.test(v) && normTime(v)) { e[t.id === "eIn" ? "in" : "out"] = v; editRefresh(false); }
    }
    if (t.id === "eBrk") { t.value = t.value.replace(/\D/g, "").slice(0, 3); e.brk = +t.value || 0; editRefresh(false); }
    if (t.id === "eNote") { e.note = t.value; editRefresh(false); }
  });
  edit.addEventListener("focusout", ev => { const t = ev.target; if (t.id === "eIn" || t.id === "eOut") { const e = ensure(eK), k = t.id === "eIn" ? "in" : "out", n = normTime(t.value); if (n) { e[k] = n; t.value = n; editRefresh(false); } else t.value = e[k]; } });
  edit.addEventListener("keydown", ev => { if (ev.key === "Enter" && ev.target.tagName === "INPUT") closeEdit(); });
  document.addEventListener("mousedown", ev => { if (!edit.contains(ev.target) && !(eAnchor && eAnchor.contains(ev.target))) closeEdit(); });
  document.addEventListener("keydown", ev => { if (ev.key === "Escape") closeEdit(); });
  addEventListener("resize", closeEdit); addEventListener("scroll", ev => { if (!edit.contains(ev.target)) closeEdit(); }, true);

  const rowsEl = $("rows");
  rowsEl.addEventListener("click", ev => { const r = ev.target.closest(".rw"); if (r) openEdit(r.dataset.k, r); });
  rowsEl.addEventListener("keydown", ev => { const r = ev.target.closest(".rw"); if (r && (ev.key === "Enter" || ev.key === " ")) { ev.preventDefault(); openEdit(r.dataset.k, r); } });
  function setStatus(ent, v) {
    ent.status = v;
    if (v === "off") Object.assign(ent, { shift: null, in: "", out: "", brk: 0 });
    else { const s = shiftOf(sc.rule.shiftId) || SHIFTS[1]; Object.assign(ent, { shift: s.id, in: s.start, out: s.end, brk: s.brk }); }
  }

  /* ---------- toolbar ---------- */
  function step(n) { cur = view === "month" ? new Date(cur.getFullYear(), cur.getMonth() + n, 1) : new Date(cur.getFullYear(), cur.getMonth(), cur.getDate() + 7 * n); closeEdit(); render(); }
  $("prev").onclick = () => step(-1); $("next").onclick = () => step(1);
  $("today").onclick = () => { cur = new Date(); closeEdit(); render(); };
  $("seg").addEventListener("click", e => { const b = e.target.closest("button"); if (!b) return; view = b.dataset.v; $("seg").querySelectorAll("button").forEach(x => x.classList.toggle("on", x === b)); closeEdit(); render(); });
  $("q").oninput = e => { query = e.target.value; drawRows(range()); };
  $("st").onclick = e => openMenu(e.currentTarget, [["all", "All status"], ["working", "Working"], ["off", "Off"]].map(a => '<button type="button" data-p="' + a[0] + '"' + (statusF === a[0] ? ' class="on"' : "") + ">" + a[1] + "</button>").join(""), v => { statusF = v; $("st").textContent = { all: "All status", working: "Working", off: "Off" }[v]; closeMenu(); render(); });
  $("mt").onclick = e => {
    let y = cur.getFullYear();
    const draw = () => { menu.innerHTML = '<div class="yr"><button type="button" data-p="y-">&lsaquo;</button><b>' + y + '</b><button type="button" data-p="y+">&rsaquo;</button></div><div class="mg">' + MON.map((m, i) => '<button type="button" data-p="m' + i + '"' + (y === cur.getFullYear() && i === cur.getMonth() ? ' class="on"' : "") + ">" + m + "</button>").join("") + "</div>"; };
    openMenu(e.currentTarget, "", p => { if (p === "y-") { y--; draw(); } else if (p === "y+") { y++; draw(); } else { cur = new Date(y, +p.slice(1), 1); closeMenu(); closeEdit(); render(); } });
    if (menuFor) draw();
  };
  $("csv").onclick = () => { exportCsv(sc); toast("CSV downloaded"); };
  $("xls").onclick = () => { exportXls(sc); toast("Excel file downloaded"); };
  addEventListener("beforeunload", () => save(schedules));
  render();
</script>
</body>
</html>
