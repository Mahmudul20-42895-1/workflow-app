<?php
declare(strict_types=1);

if (!function_exists('js')) {
    function js($v): string {
        return json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    }
}

$pageTitle   = 'Schedule Grid';
$backUrl     = route('schedules.index');
$scheduleId  = isset($schedule) ? (string)$schedule->id : (isset($_GET['id']) ? preg_replace('/[^A-Za-z0-9_-]/', '', (string)$_GET['id']) : '');

$shifts = isset($shifts) ? $shifts->map(fn($s) => [
    'id' => $s->id,
    'name' => $s->shift_name,
    'start' => substr($s->start_time, 0, 5),
    'end' => substr($s->end_time, 0, 5),
    'brk' => (int)$s->default_break_minutes,
    'color' => $s->color_code ?: '#14b8a6',
])->toArray() : [
    ['id' => 1, 'name' => 'Morning Logistics', 'start' => '07:00', 'end' => '15:30', 'brk' => 45, 'color' => '#22b8e8'],
    ['id' => 2, 'name' => 'Day Shift',         'start' => '09:00', 'end' => '17:00', 'brk' => 60, 'color' => '#1fb98a'],
    ['id' => 3, 'name' => 'Night Shift',       'start' => '22:00', 'end' => '06:00', 'brk' => 60, 'color' => '#8b7cf6'],
];

$now         = new DateTimeImmutable('now');
$defaultRule = ['shiftId' => 2, 'rest' => [5, 6]];
$defaultName = isset($schedule) ? $schedule->title : ('Schedule ' . $now->format('M Y'));
$defYear     = (int)$now->format('Y');
$defMonth0   = (int)$now->format('n') - 1;
?>
<x-layouts.app>
    <x-slot:title>{{ $pageTitle }}</x-slot:title>
    <x-slot:header>Schedule Grid</x-slot:header>

    @push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600&display=swap" rel="stylesheet">
    <style>

  :root {
    --bg: #0C121C; --field: #101928;
    --border: rgba(255,255,255,.09); --border-strong: rgba(255,255,255,.18);
    --text: #f1f5f9; --text-dim: #94a3b8;
    --accent: #14b8a6; --accent-soft: rgba(20,184,166,.16);
    --danger: #f87171; --yellow: #fde68a;
  }
  * { box-sizing: border-box; margin: 0; }
  .schedule-grid-wrapper { font-family: "Inter", system-ui, sans-serif; color: var(--text); min-height: 100%; display: flex; flex-direction: column; width: 100%; }

  .schedule-grid-wrapper header { display: flex; justify-content: space-between; align-items: center; padding: 10px 0 20px; width: 100%; }
  header h1 { font-size: 34px; font-weight: 600; letter-spacing: -.025em; line-height: 1.15; }
  header p { font-size: 13px; color: var(--text-dim); margin-top: 8px; }
  .schedule-grid-wrapper footer { display: none; }
  .schedule-grid-wrapper .grid-main { width: 100%; margin: 0; padding: 0 0 30px; flex: 1; }

  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; border: 0; cursor: pointer; font: 500 13px 'Inter', sans-serif; border-radius: 999px; padding: 11px 22px; transition: transform .3s, filter .4s, background .5s, border-color .5s, color .5s; text-decoration: none; }
  .btn:hover { filter: brightness(1.12); }
  .btn:active { transform: scale(.95); }
  .btn-teal { background: var(--accent); color: #04211e; }
  .btn-ghost { background: rgba(255,255,255,.07); color: var(--text); border: 1px solid var(--border); padding: 9px 16px; }
  .btn-line { background: transparent; color: var(--accent); border: 1px solid var(--accent); padding: 10px 20px; }
  .btn-line:hover { background: var(--accent); color: #04211e; filter: none; }
  .btn-danger { background: transparent; color: var(--danger); border: 1px solid rgba(248,113,113,.35); padding: 9px 16px; }
  .btn-danger:hover { background: rgba(248,113,113,.14); filter: none; }

  .panel { position: relative; background: rgba(16,27,48,.88);
    border: 1px solid var(--border); border-radius: 24px; padding: 24px 28px;
    opacity: 1; transform: none; transition: opacity .18s ease, transform .18s ease, border-color .25s; }
  .panel.in { opacity: 1; transform: none; }
  .card.in:hover { transform: translateY(-5px); border-color: var(--accent); }


  .back-link { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: var(--text-dim); text-decoration: none; margin-bottom: 10px; transition: color .4s; }
  .back-link:hover { color: var(--accent); }
  .kpis { display: grid; grid-template-columns: 1fr; grid-template-rows: auto; gap: 20px; }
  .stat { display: flex; flex-direction: column; } .stat .rings { margin: auto 0; padding-bottom: 14px; }
  .sh h2, .gl { font: 600 16px 'Inter', sans-serif; letter-spacing: 0; text-transform: none; color: var(--text); }
  .rings { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-top: 24px; }
  .ri { text-align: center; }
  .ri svg { width: 100%; max-width: 176px; display: block; margin: 0 auto; overflow: visible; }
  .ri .bgc { stroke: rgba(255,255,255,.08); }
  .ri .gauge-outer { stroke: rgba(255,255,255,.14); }
  .ri .gauge-inner-track { stroke: rgba(255,255,255,.05); }
  .ri .tick { stroke: rgba(255,255,255,.25); stroke-width: 1.5; stroke-linecap: round; }
  .ri .tick-major { stroke: rgba(255,255,255,.55); stroke-width: 2.2; stroke-linecap: round; }
  .ri .arc { transition: stroke-dasharray 2.4s cubic-bezier(.25,.6,.25,1) .5s; filter: none; }
  .ri .ndl { transform-box: view-box; transform-origin: 60px 60px; transform: rotate(0deg); transition: transform 2.4s cubic-bezier(.25,.6,.25,1) .5s; filter: drop-shadow(0 0 4px rgba(0,0,0,.6)); }
  .ri .odo-box { fill: rgba(0,0,0,.45); stroke: rgba(255,255,255,.12); stroke-width: 1; rx: 3px; }
  .ri .pv { display: block; font: 600 26px 'Space Grotesk','Inter',sans-serif; font-variant-numeric: tabular-nums; letter-spacing: -.01em; margin-top: 14px; }
  .ri .nm { display: block; font-size: 14px; color: var(--text-dim); margin-top: 6px; }
  .pl { display: inline-block; margin-top: 12px; font-size: 11px; font-weight: 500; padding: 3px 14px; border-radius: 999px; transition: background .6s, color .6s; }
  .pl.g { background: rgba(31,185,138,.18); color: #34d399; } .pl.y { background: rgba(253,230,138,.16); color: var(--yellow); }
  .pl.r { background: rgba(248,113,113,.16); color: var(--danger); } .pl.p { background: rgba(139,124,246,.2); color: #b4a9ff; }
  .side { display: grid; grid-template-rows: 1fr; gap: 20px; min-height: 0; }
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
  .th, .rw { display: grid; grid-template-columns: 1fr 1fr 1fr; align-items: center; gap: 16px; }
  .th > span:nth-child(2), .rw > span:nth-child(2) { text-align: center; }
  .th > span:nth-child(3), .rw > span:nth-child(3) { text-align: right; }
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
  @media (max-width: 768px) {
    .schedule-grid-wrapper { padding: 0 0 24px !important; }
    .schedule-grid-wrapper header { padding: 4px 2px 14px !important; margin: 0 !important; }
    .schedule-grid-wrapper header h1 { font-size: 24px !important; line-height: 1.2 !important; margin: 0 !important; }
    .schedule-grid-wrapper header p { font-size: 12.5px !important; margin-top: 4px !important; opacity: .78 !important; }
    .grid-main { display: flex !important; flex-direction: column !important; gap: 14px !important; padding: 0 !important; }
    .panel {
      padding: 14px !important;
      border-radius: 22px !important;
      background: linear-gradient(145deg, rgba(255,255,255,.16) 0%, rgba(255,255,255,.06) 100%) !important;
      backdrop-filter: blur(12px) !important;
      -webkit-backdrop-filter: blur(12px) !important;
      border: 1px solid rgba(255,255,255,.22) !important;
      box-shadow: 0 12px 28px -12px rgba(0,0,0,.45), inset 0 1px 0 rgba(255,255,255,.28) !important;
    }
    .bar {
      display: flex !important;
      flex-wrap: wrap !important;
      align-items: center !important;
      gap: 12px !important;
      padding: 16px !important;
    }
    .bar .sp { display: none !important; }
    .bar .nav { display: flex !important; align-items: center !important; gap: 6px !important; flex: 1 1 auto !important; }
    .bar .mtitle { flex: 1 1 auto !important; text-align: center !important; font-size: 13.5px !important; padding: 9px 12px !important; min-width: 0 !important; }
    .bar #today { padding: 9px 14px !important; font-size: 12.5px !important; }
    .bar .seg { width: 100% !important; display: flex !important; }
    .bar .seg button { flex: 1 1 0 !important; text-align: center !important; font-size: 13px !important; padding: 9px 0 !important; }
    .bar #q { flex: 1 1 100% !important; width: 100% !important; font-size: 13.5px !important; height: 42px !important; padding: 0 14px !important; }
    .bar #st { width: 100% !important; justify-content: space-between !important; font-size: 13px !important; height: 42px !important; padding: 0 14px !important; }
    .tbl {
      padding: 0 !important;
      background: transparent !important;
      border: 0 !important;
      box-shadow: none !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
      overflow: visible !important;
    }
    .th { display: none !important; }
    #rows { display: flex !important; flex-direction: column !important; gap: 10px !important; }
    .rw {
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      height: auto !important;
      min-height: 58px !important;
      gap: 10px !important;
      padding: 12px 16px !important;
      border-radius: 18px !important;
      background: linear-gradient(145deg, rgba(255,255,255,.16) 0%, rgba(255,255,255,.06) 100%) !important;
      backdrop-filter: blur(12px) !important;
      -webkit-backdrop-filter: blur(12px) !important;
      border: 1px solid rgba(255,255,255,.22) !important;
      box-shadow: 0 10px 24px -12px rgba(0,0,0,.4), inset 0 1px 0 rgba(255,255,255,.26) !important;
      font-size: 13.5px !important;
    }
    .rw > span:nth-child(1), .rw > :nth-child(1) {
      flex: 1 1 auto !important;
      font-size: 15px !important; font-weight: 600 !important;
      text-align: left !important; justify-content: flex-start !important;
      width: auto !important;
    }
    /* Hide shift name on working days (tap card to see shift details) */
    .rw:not(.off) > span:nth-child(2), .rw:not(.off) > :nth-child(2) {
      display: none !important;
    }
    /* Working day time pill on the right */
    .rw:not(.off) > span:nth-child(3), .rw:not(.off) > :nth-child(3) {
      flex: none !important;
      padding: 6px 12px !important;
      border-radius: 999px !important;
      background: rgba(255,255,255,.10) !important;
      border: 1px solid rgba(255,255,255,.18) !important;
      font-size: 12px !important;
      font-weight: 500 !important;
      white-space: nowrap !important;
    }
    /* Off day: hide empty '-' pill and show red 'Day off' pill on the right */
    .rw.off > span:nth-child(3), .rw.off > :nth-child(3) {
      display: none !important;
    }
    .rw.off > span:nth-child(2), .rw.off > :nth-child(2) {
      flex: none !important;
      width: auto !important;
      padding: 6px 12px !important;
      border-radius: 999px !important;
      background: rgba(255,255,255,.07) !important;
      border: 1px solid rgba(255,255,255,.16) !important;
      color: rgba(203, 213, 225, 0.85) !important;
      font-size: 12px !important;
      font-weight: 500 !important;
      white-space: nowrap !important;
    }
    .dm-card { padding: 20px 18px !important; border-radius: 24px !important; max-height: 82vh !important; }
    .dm-hd h3 { font-size: 20px !important; }
  }
  @media (max-width: 640px) { .schedule-grid-wrapper footer { display: none; } }
  @media (prefers-reduced-motion: reduce) { * { transition-duration: .01ms !important; animation: none !important; } }

    </style>
    @endpush

    <div class="schedule-grid-wrapper">

<header>
  <div>
    <a class="back-link" href="<?= e($backUrl) ?>" aria-label="Back to schedules" title="Back" style="margin-bottom:6px;padding:4px 6px 4px 0;color:#cbd5e1"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg></a>
    <h1 id="title">Activity History</h1>
    <p id="sub"></p>
  </div>
</header>

        <div class="grid-main">

  <section class="panel bar" id="bar">
    <div class="nav"><button class="ar" id="prev" type="button" aria-label="Previous">&lsaquo;</button><button class="mtitle fld" id="mt" type="button" style="border-radius:999px;cursor:pointer"></button><button class="ar" id="next" type="button" aria-label="Next">&rsaquo;</button></div>
    <button class="btn btn-ghost" id="today" type="button">Today</button>
    <div class="seg" id="seg"><button data-v="month" class="on" type="button">Month</button><button data-v="week" type="button">Week</button></div>
    <span class="sp"></span>
    <input class="fld" id="q" type="search" placeholder="Search to-do, work, event, shift...">
    <button class="fld sel" id="st" type="button" data-v="all" style="min-width:118px">All status</button>
  </section>
<section class="panel tbl" id="tbl"><div class="th"><span>Date</span><span>Shift</span><span>Time</span></div><div id="rows"></div><div class="none" id="none" hidden>No days match your filters</div></section>

        </div>


<div class="edit" id="edit" role="dialog" aria-label="Edit day"></div>
<div class="menu" id="menu"></div>
<div class="toast" id="toast" role="status"></div>

<!-- Day Details Modal -->
<style>
.dm-back{position:fixed;inset:0;background:rgba(5,9,18,.68);z-index:115;display:none;align-items:center;justify-content:center;padding:16px}
.dm-back.show{display:flex}
.dm-card{width:min(460px,100%);max-height:86vh;overflow-y:auto;border-radius:28px;background:radial-gradient(75% 55% at 88% 12%,rgba(99,102,241,.16),transparent 65%),radial-gradient(65% 55% at 22% 95%,rgba(79,70,229,.18),transparent 65%),rgba(18,22,42,.92);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.12);box-shadow:0 24px 60px rgba(0,0,0,.68);padding:26px 28px;color:#f1f5f9;font-family:"Inter",system-ui,sans-serif;scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.16) transparent}
.dm-hd{display:flex;align-items:center;justify-content:space-between;gap:12px;padding-bottom:16px;border-bottom:1px solid rgba(255,255,255,.1);margin-bottom:20px}
.dm-hd h3{font-size:25px;font-weight:400;letter-spacing:-.02em;color:#fff;margin:0}
.dm-x{width:32px;height:32px;border-radius:50%;border:0;background:rgba(255,255,255,.07);color:#9aa5c4;font-size:20px;line-height:1;cursor:pointer;display:grid;place-items:center;transition:background .2s,color .2s}
.dm-x:hover{background:rgba(255,255,255,.15);color:#fff}
.dm-sec{margin-bottom:18px}
.dm-sec:last-child{margin-bottom:0}
.dm-lbl{font-size:15px;font-weight:400;color:#f1f5f9;margin-bottom:10px;display:block}
.dm-att-row{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:6px 0;border-bottom:1px solid rgba(255,255,255,.07)}
.dm-att-row .dm-lbl{margin:0;font-size:18px;font-weight:400;color:#ffffff}
.dm-att-btn{padding:4px 12px;border-radius:999px;border:1px solid rgba(255,255,255,.32);background:rgba(255,255,255,.1);color:#ffffff;font-size:12px;font-weight:400;cursor:pointer;transition:background-color .2s ease,border-color .2s ease,transform .14s ease}
.dm-att-btn:hover{background:rgba(255,255,255,.18)}
.dm-att-btn:active{transform:scale(.95)}
.dm-att-btn.on-ontime,.dm-att-btn.on-late,.dm-att-btn.on-missed{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.32);color:#ffffff}
.dm-grid2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.dm-stat{padding:2px 0}
.dm-stat small{display:block;font-size:15px;font-weight:400;color:#f1f5f9;margin-bottom:4px}
.dm-stat b{font-size:13px;font-weight:400;color:#94a3b8}
.dm-list{display:flex;flex-direction:column;gap:6px}
.dm-item{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:5px 0;border-bottom:1px solid rgba(255,255,255,.05);font-size:13px;font-weight:400;color:#94a3b8}
.dm-item strong{font-weight:400;color:#94a3b8}
.dm-item:last-child{border-bottom:0}
.dm-item.done span{text-decoration:line-through;opacity:.55}
.dm-pill{font-size:12px;font-weight:400;color:#ffffff;white-space:nowrap}
.dm-pill.rem{color:#ffffff}
.dm-pill.ev{color:#ffffff}
.dm-empty{font-size:13px;color:#64748b;padding:4px 0}
.rw.today-flash{outline:2px solid #14b8a6;background:rgba(20,184,166,.12) !important}
</style>

<div class="dm-back" id="dmBack" role="dialog" aria-modal="true" aria-label="Day details">
  <div class="dm-card">
    <div class="dm-hd">
      <h3 id="dmDate"></h3>
      <button type="button" class="dm-x" id="dmClose" aria-label="Close">&times;</button>
    </div>
    <div class="dm-sec">
      <div class="dm-att-row">
        <span class="dm-lbl">Attendance</span>
        <button type="button" class="dm-att-btn" id="dmAttCycle">On Time</button>
      </div>
    </div>
    <div class="dm-sec">
      <div class="dm-grid2">
        <div class="dm-stat"><small>Work</small><b id="dmWork">0h</b></div>
        <div class="dm-stat"><small>Break</small><b id="dmBrk">0m</b></div>
      </div>
    </div>
    <div class="dm-sec">
      <span class="dm-lbl">To-Do</span>
      <div class="dm-list" id="dmTodos"></div>
    </div>
    <div class="dm-sec">
      <span class="dm-lbl">Works</span>
      <div class="dm-list" id="dmWorks"></div>
    </div>
    <div class="dm-sec">
      <span class="dm-lbl">Event</span>
      <div class="dm-list" id="dmEvents"></div>
    </div>
  </div>
</div>

    </div>

    @push('scripts')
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
  function kpis(keys, anim) {
    if (!$("rings")) return;
    const d = stats(goalKeys());
    if (!kBuilt) {
      const ARC = "M14 60 A46 46 0 0 1 106 60", COL = ["#ffffff", "#ffffff", "#ffffff", "#ffffff"];
      
      // Generate speedometer dial tick marks
      // Angles from 180deg (left, 0%) to 0deg (right, 100%)
      let ticksHtml = "";
      for (let step = 0; step <= 10; step++) {
        const rad = Math.PI - (step / 10) * Math.PI; // 180 to 0 deg
        const isMajor = step % 2 === 0;
        const rOuter = 52;
        const rInner = isMajor ? 44 : 47;
        const x1 = (60 + Math.cos(rad) * rOuter).toFixed(2);
        const y1 = (60 - Math.sin(rad) * rOuter).toFixed(2);
        const x2 = (60 + Math.cos(rad) * rInner).toFixed(2);
        const y2 = (60 - Math.sin(rad) * rInner).toFixed(2);
        ticksHtml += '<line x1="' + x1 + '" y1="' + y1 + '" x2="' + x2 + '" y2="' + y2 + '" class="' + (isMajor ? "tick-major" : "tick") + '"/>';
      }

      $("rings").innerHTML = d.rings.map((r, i) => '<div class="ri" style="--accent-glow:' + COL[i] + '44"><svg viewBox="0 0 120 66" aria-hidden="true">' +
        // Outer decorative gauge border
        '<path class="gauge-outer" d="M8 60 A52 52 0 0 1 112 60" fill="none" stroke-width="1.8"/>' +
        // Gauge inner track
        '<path class="gauge-inner-track" d="M19 60 A41 41 0 0 1 101 60" fill="none" stroke-width="1"/>' +
        // Speedometer dial ticks
        '<g class="ticks">' + ticksHtml + '</g>' +
        // Background arc track
        '<path class="bgc" d="' + ARC + '" pathLength="100" fill="none" stroke-width="3" stroke-linecap="round"/>' +
        // Colored progress arc
        '<path class="arc" d="' + ARC + '" pathLength="100" fill="none" stroke="' + COL[i] + '" stroke-width="3" stroke-linecap="round" stroke-dasharray="0 100"/>' +
        // Odometer mini window display box at bottom center
        '<rect x="47" y="52" width="26" height="9" class="odo-box"/>' +
        // Tachometer / speedometer needle with center collar and pin
        '<g class="ndl">' +
          '<path d="M26 60 L60 58.2 L60 61.8 Z" fill="' + COL[i] + '"/>' +
          '<circle cx="28" cy="60" r="1.5" fill="#fff"/>' +
        '</g>' +
        // Center gauge needle hub
        '<circle cx="60" cy="60" r="5" fill="#0C121C" stroke="' + COL[i] + '" stroke-width="2"/>' +
        '<circle cx="60" cy="60" r="2" fill="' + COL[i] + '"/>' +
        '</svg>' +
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
    ["statP"].forEach((id, i) => anim ? setTimeout(() => $(id).classList.add("in"), 100 + i * 450) : $(id).classList.add("in"));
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
    let calAll = [], wtdTodos = [], wtdWorks = [];
    if (q) {
      try { const c = JSON.parse(localStorage.getItem("cal-planner") || "[]"); if (Array.isArray(c)) calAll = c; } catch(err) {}
      try { const t = JSON.parse(localStorage.getItem("wtd-todos") || "null"); if (t && Array.isArray(t.t)) wtdTodos = t.t; } catch(err) {}
      try { const w = JSON.parse(localStorage.getItem("wtd-work") || "null"); if (w && Array.isArray(w.m)) wtdWorks = w.m; } catch(err) {}
    }
    const shown = keys.filter(k => {
      const e = sc.days[k], sh = shiftOf(e.shift), d = parse(k);
      if (statusF !== "all" && e.status !== statusF) return false;
      if (!q) return true;
      const dateTxt = (pad(d.getDate()) + " " + MON[d.getMonth()] + " " + DOW[d.getDay()] + " " + k).toLowerCase();
      if (dateTxt.includes(q) || (e.note || "").toLowerCase().includes(q) || (sh && sh.name.toLowerCase().includes(q)) || (e.in || "").includes(q) || (e.out || "").includes(q)) return true;
      if (calAll.some(x => x.d === k && ((x.t || "").toLowerCase().includes(q) || (x.n || "").toLowerCase().includes(q) || (x.c || "").toLowerCase().includes(q)))) return true;
      if (k === todayS) {
        if (wtdTodos.some(t => (t.x || "").toLowerCase().includes(q))) return true;
        if (wtdWorks.some(w => ((w.t || w.x || "") + "").toLowerCase().includes(q))) return true;
      }
      return false;
    });
    $("none").hidden = shown.length > 0;
    $("rows").innerHTML = shown.map(k => {
      const e = sc.days[k], sh = shiftOf(e.shift), off = e.status !== "working", d = parse(k);
      return '<div class="rw' + (off ? " off" : "") + (k === todayS ? " today" : "") + '" data-k="' + k + '" tabindex="0" role="button" aria-label="Edit ' + k + '">' +
        '<span class="d">' + (k === todayS ? "<i></i>" : "") + pad(d.getDate()) + " " + MON[d.getMonth()] + "<small>" + DOW[d.getDay()] + "</small></span>" +
        '<span class="sh">' + (off ? "Day off" : esc(sh ? sh.name : "Working")) + "</span>" +
        '<span class="t">' + (off ? "–" : e.in + " – " + e.out) + "</span></div>";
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
  const dmBack = $("dmBack"), dmClose = $("dmClose"), dmAttCycle = $("dmAttCycle");
  const attStatusUrl = "{{ route('api.attendance.status') }}";
  const attUpdateUrl = "{{ route('api.attendance.update') }}";
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  let dmActiveDate = null, dmCurrentSt = 'on_time', attRecordsCache = {};

  async function loadMonthAtt(y, m1) {
    try {
      const res = await fetch(`${attStatusUrl}?year=${y}&month=${m1}`, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
      if (!res.ok) return;
      const data = await res.json();
      if (data.records) Object.assign(attRecordsCache, data.records);
    } catch(e) {}
  }

  function paintDmAtt(st) {
    dmCurrentSt = st || 'on_time';
    dmAttCycle.classList.remove('on-ontime', 'on-late', 'on-missed');
    if (dmCurrentSt === 'late') {
      dmAttCycle.classList.add('on-late');
      dmAttCycle.textContent = 'Late';
    } else if (dmCurrentSt === 'missed') {
      dmAttCycle.classList.add('on-missed');
      dmAttCycle.textContent = 'Off';
    } else {
      dmAttCycle.classList.add('on-ontime');
      dmAttCycle.textContent = 'On Time';
    }
  }

  function fmtMin12(m) {
    const h = Math.floor(m / 60), mm = pad(m % 60);
    return pad(h % 12 || 12) + ':' + mm + ' ' + (h >= 12 ? 'PM' : 'AM');
  }

  async function openDayDetail(k) {
    dmActiveDate = k;
    const e = ensure(k), off = e.status !== "working", d = parse(k);
    $("dmDate").textContent = DOW[d.getDay()] + ", " + pad(d.getDate()) + " " + MON[d.getMonth()] + " " + d.getFullYear();
    $("dmWork").textContent = "—";
    if ($("dmBrk")) $("dmBrk").textContent = "—";
    $("dmBrk").textContent = off ? "0m" : ((e.brk || 0) + " min");

    await loadMonthAtt(d.getFullYear(), d.getMonth() + 1);
    const rec = attRecordsCache[k];
    paintDmAtt(rec ? rec.status : (off ? 'missed' : 'on_time'));

    // To-Do & Works
    let todoHtml = '', workHtml = '';
    try {
      const calEv = JSON.parse(localStorage.getItem("cal-planner") || "[]");
      const dayTasks = Array.isArray(calEv) ? calEv.filter(x => x.d === k && x.c === "task") : [];
      dayTasks.forEach(t => {
        todoHtml += `<div class="dm-item${t.x ? ' done' : ''}"><span>${esc(t.t)}</span><span class="dm-pill">${t.x ? 'Completed' : 'Pending'}</span></div>`;
      });
      if (k === todayS) {
        const wtdT = JSON.parse(localStorage.getItem("wtd-todos") || "null");
        if (wtdT && Array.isArray(wtdT.t)) {
          wtdT.t.forEach(t => {
            if (!dayTasks.some(dt => dt.id === t.calId)) {
              todoHtml += `<div class="dm-item${t.d ? ' done' : ''}"><span>${esc(t.x)}</span><span class="dm-pill">${t.d ? 'Completed' : 'Pending'}</span></div>`;
            }
          });
        }
        const wtdW = JSON.parse(localStorage.getItem("wtd-work") || "null");
        if (wtdW && Array.isArray(wtdW.m)) {
          wtdW.m.forEach(w => {
            workHtml += `<div class="dm-item${w.done ? ' done' : ''}"><span>${esc(w.t || w.x || 'Work')}</span><span class="dm-pill">${w.mins ? w.mins + 'm' : 'Work'}</span></div>`;
          });
        }
      }
    } catch(err) {}
    $("dmTodos").innerHTML = todoHtml || '<div class="dm-empty">No to-do items for this date.</div>';
    $("dmWorks").innerHTML = workHtml || '<div class="dm-empty">No works recorded for this date.</div>';

    // Load database-backed Work, Break & Deleted Task/Work activity for this date (k)
    fetch('/api/activities', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
      .then(r => r.ok ? r.json() : null)
      .then(d => {
        if (!d || !Array.isArray(d.activities)) return;
        const fmtDur = sec => {
          if (!sec || sec <= 0) return '';
          const h = Math.floor(sec / 3600), m = Math.floor((sec % 3600) / 60), s = sec % 60, p = [];
          if (h) p.push(h + (h === 1 ? ' Hour' : ' Hours'));
          if (m) p.push(m + (m === 1 ? ' Minute' : ' Minutes'));
          if (s && !h) p.push(s + (s === 1 ? ' Second' : ' Seconds'));
          return p.join(' ');
        };
        const dayActs = d.activities.filter(a => {
          const dt = new Date(a.started_at || a.created_at);
          if (isNaN(dt)) return false;
          const ymd = dt.getFullYear() + '-' + String(dt.getMonth() + 1).padStart(2, '0') + '-' + String(dt.getDate()).padStart(2, '0');
          return ymd === k;
        });
        const wSec = dayActs.filter(a => a.activity_type === 'work_session').reduce((t, a) => t + (a.duration_seconds || 0), 0);
        const bSec = dayActs.filter(a => a.activity_type === 'break_session').reduce((t, a) => t + (a.duration_seconds || 0), 0);
        if ($("dmWork")) $("dmWork").textContent = wSec > 0 ? (fmtDur(wSec) + ' Worked') : '0 Seconds';
        if ($("dmBrk")) $("dmBrk").textContent = bSec > 0 ? (fmtDur(bSec) + ' Break') : '0 Seconds';
        const delTodos = dayActs.filter(a => a.activity_type === 'todo_deleted');
        if (delTodos.length) {
          const extraT = delTodos.map(a => `<div class="dm-item"><span>${esc(a.title)}</span><span class="dm-pill" style="color:#fda4af;">Deleted</span></div>`).join('');
          $("dmTodos").innerHTML = (todoHtml ? todoHtml : '') + extraT;
        }
        const actWorks = dayActs.filter(a => a.activity_type === 'work_deleted' || a.activity_type === 'work_created');
        if (actWorks.length) {
          const extraW = actWorks.map(a => `<div class="dm-item"><span>${esc(a.title)}</span><span class="dm-pill" style="color:${a.activity_type === 'work_deleted' ? '#fda4af' : '#2dd4bf'};">${a.activity_type === 'work_deleted' ? 'Deleted' : 'Logged'}</span></div>`).join('');
          $("dmWorks").innerHTML = (workHtml ? workHtml : '') + extraW;
        }
      }).catch(() => {});

    // Calendar Events, Notes & Reminders
    let evHtml = '';
    try {
      const calEv = JSON.parse(localStorage.getItem("cal-planner") || "[]");
      const dayEv = Array.isArray(calEv) ? calEv.filter(x => x.d === k && x.c !== "task") : [];
      dayEv.forEach(ev => {
        const cls = ev.c === 'reminder' ? ' rem' : ' ev';
        const timeTxt = (typeof ev.s === 'number' && typeof ev.e === 'number') ? `${fmtMin12(ev.s)} – ${fmtMin12(ev.e)}` : '';
        evHtml += `<div class="dm-item"><div><strong>${esc(ev.t)}</strong>${ev.n ? '<div style="font-size:11.5px;color:#94a3b8;margin-top:2px">' + esc(ev.n) + '</div>' : ''}</div><span class="dm-pill${cls}">${timeTxt || esc(ev.c || 'Event')}</span></div>`;
      });
      if (e.note) {
        evHtml += `<div class="dm-item"><span>${esc(e.note)}</span><span class="dm-pill rem">Note</span></div>`;
      }
    } catch(err) {}
    $("dmEvents").innerHTML = evHtml || '<div class="dm-empty">No calendar events, notes or reminders for this date.</div>';

    dmBack.classList.add('show');
  }

  dmClose.onclick = () => dmBack.classList.remove('show');
  dmBack.onclick = ev => { if (ev.target === dmBack) dmBack.classList.remove('show'); };
  document.addEventListener('keydown', ev => { if (ev.key === 'Escape') dmBack.classList.remove('show'); });

  dmAttCycle.onclick = async () => {
    if (!dmActiveDate) return;
    const nowD = new Date();
    const todayIso = nowD.getFullYear() + '-' + String(nowD.getMonth() + 1).padStart(2, '0') + '-' + String(nowD.getDate()).padStart(2, '0');
    if (dmActiveDate > todayIso) {
      toast('Cannot change attendance for upcoming dates');
      return;
    }
    const nextSt = dmCurrentSt === 'on_time' ? 'late' : dmCurrentSt === 'late' ? 'missed' : 'on_time';
    paintDmAtt(nextSt);
    try {
      const res = await fetch(attUpdateUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        credentials: 'same-origin',
        body: JSON.stringify({ work_date: dmActiveDate, status: nextSt })
      });
      if (res.ok) {
        const out = await res.json();
        attRecordsCache[dmActiveDate] = { status: out.status, checked_in_at: out.checked_in_at };
      }
    } catch(err) { toast('Could not update attendance'); }
  };

  rowsEl.addEventListener("click", ev => { const r = ev.target.closest(".rw"); if (r) openDayDetail(r.dataset.k); });
  rowsEl.addEventListener("keydown", ev => { const r = ev.target.closest(".rw"); if (r && (ev.key === "Enter" || ev.key === " ")) { ev.preventDefault(); openDayDetail(r.dataset.k); } });
  const initDateParam = new URLSearchParams(location.search).get("date");
  if (initDateParam) { setTimeout(() => openDayDetail(initDateParam), 120); }
  function setStatus(ent, v) {
    ent.status = v;
    if (v === "off") Object.assign(ent, { shift: null, in: "", out: "", brk: 0 });
    else { const s = shiftOf(sc.rule.shiftId) || SHIFTS[1]; Object.assign(ent, { shift: s.id, in: s.start, out: s.end, brk: s.brk }); }
  }

  /* ---------- toolbar ---------- */
  function step(n) { cur = view === "month" ? new Date(cur.getFullYear(), cur.getMonth() + n, 1) : new Date(cur.getFullYear(), cur.getMonth(), cur.getDate() + 7 * n); closeEdit(); render(); }
  $("prev").onclick = () => step(-1); $("next").onclick = () => step(1);
  $("today").onclick = () => {
    cur = new Date();
    closeEdit();
    render();
    requestAnimationFrame(() => {
      const row = document.querySelector(`.rw[data-k="${todayS}"]`);
      if (row) row.scrollIntoView({ behavior: "smooth", block: "center" });
    });
  };
  $("seg").addEventListener("click", e => { const b = e.target.closest("button"); if (!b) return; view = b.dataset.v; $("seg").querySelectorAll("button").forEach(x => x.classList.toggle("on", x === b)); closeEdit(); render(); });
  $("q").oninput = e => { query = e.target.value; drawRows(range()); };
  $("st").onclick = e => openMenu(e.currentTarget, [["all", "All status"], ["working", "Working"], ["off", "Off"]].map(a => '<button type="button" data-p="' + a[0] + '"' + (statusF === a[0] ? ' class="on"' : "") + ">" + a[1] + "</button>").join(""), v => { statusF = v; $("st").textContent = { all: "All status", working: "Working", off: "Off" }[v]; closeMenu(); render(); });
  $("mt").onclick = e => {
    let y = cur.getFullYear();
    const draw = () => { menu.innerHTML = '<div class="yr"><button type="button" data-p="y-">&lsaquo;</button><b>' + y + '</b><button type="button" data-p="y+">&rsaquo;</button></div><div class="mg">' + MON.map((m, i) => '<button type="button" data-p="m' + i + '"' + (y === cur.getFullYear() && i === cur.getMonth() ? ' class="on"' : "") + ">" + m + "</button>").join("") + "</div>"; };
    openMenu(e.currentTarget, "", p => { if (p === "y-") { y--; draw(); } else if (p === "y+") { y++; draw(); } else { cur = new Date(y, +p.slice(1), 1); closeMenu(); closeEdit(); render(); } });
    if (menuFor) draw();
  };
  if ($("csv")) $("csv").onclick = () => { exportCsv(sc); toast("CSV downloaded"); };
  if ($("xls")) $("xls").onclick = () => { exportXls(sc); toast("Excel file downloaded"); };
  addEventListener("beforeunload", () => save(schedules));
  render();

    </script>
    @endpush
</x-layouts.app>