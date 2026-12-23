<x-layouts.app>
    <x-slot:title>Performance</x-slot:title>
    <x-slot:header>Performance</x-slot:header>

    @push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style>

  :root {
    --bg: transparent;
    --card: #141e2e;
    --card-2: #0c1320;
    --line: rgba(255, 255, 255, .08);
    --line-2: rgba(255, 255, 255, .15);
    --text: #f1f5f9;
    --dim: #94a3b8;
    --green: #14b8a6;
    --green-2: #2dd4bf;
    --shadow: 0 16px 36px rgba(0, 0, 0, .45);
    --g1: linear-gradient(135deg, rgba(20, 184, 166, .2), rgba(99, 102, 241, .16));
    --g2: linear-gradient(135deg, rgba(16, 185, 129, .2), rgba(20, 184, 166, .16));
  }
  * { box-sizing: border-box; margin: 0; }
  .reports-page-wrapper { font-family: "Inter", system-ui, sans-serif; background: transparent; color: var(--text); min-height: 100%; display: flex; flex-direction: column; width: 100%; }

  /* Topbar header matching Shifts / Schedules pages */
  .reports-page-wrapper .topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 24px;
    padding: 0 4px;
  }
  .reports-page-wrapper .topbar h1 {
    margin: 0;
    font-size: 32px;
    font-weight: 800;
    letter-spacing: -0.04em;
    line-height: 1.1;
    color: #fff;
  }
  .reports-page-wrapper .tools {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .reports-page-wrapper .search {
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
  .reports-page-wrapper .search:focus-within { border-color: #00d2d3; }
  .reports-page-wrapper .search input {
    flex: 1;
    min-width: 0;
    background: none;
    border: 0;
    outline: 0;
    color: var(--text);
    font: 400 13.5px "Inter", sans-serif;
  }
  .reports-page-wrapper .search input::placeholder { color: #6f829f; }
  .reports-page-wrapper .search kbd {
    font: 500 12px 'JetBrains Mono', monospace;
    color: #aab6cc;
    background: #1a2230;
    border: 1px solid #2b3648;
    border-radius: 6px;
    padding: 2px 7px;
  }
  .reports-page-wrapper .icon-btn {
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
  .reports-page-wrapper .icon-btn:hover { color: #fff; background: #131b28; }
  .reports-page-wrapper .dot {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #ef4444;
  }
  button, a { font-family: inherit; }
  button:focus-visible, a:focus-visible, input:focus-visible { outline: 2px solid var(--green); outline-offset: 2px; }
  .reports-page-wrapper .bento-main { width: 100%; margin: 0; padding: 10px 0 30px; flex: 1; }
  .reports-page-wrapper footer { display: none; }
  .rv { opacity: 0; transform: translateY(16px); transition: opacity 1s ease, transform .8s cubic-bezier(.25,.6,.25,1); }
  .rv.in { opacity: 1; transform: none; }

  /* bento grid */
  .bento { display: grid; grid-template-columns: repeat(12, 1fr); grid-auto-rows: 88px; grid-auto-flow: dense; gap: 20px; }
  .bx { grid-column: var(--cs, auto) / span var(--c, 4); grid-row: var(--rs, auto) / span var(--r, 1); min-width: 0; min-height: 0; }
  .card { background: var(--card); border: 1px solid var(--line); border-radius: 28px; padding: 22px 24px; display: flex; flex-direction: column; position: relative; box-shadow: var(--shadow); color: var(--text); }
  .g1 { background: var(--g1); border-color: rgba(20, 184, 166, .28); }
  .g2 { background: var(--g2); border-color: rgba(16, 185, 129, .28); }
  .card.pill { flex-direction: row; align-items: center; gap: 14px; padding: 0 22px; border-radius: 999px; }
  .chd { display: flex; align-items: center; gap: 10px; }
  .chd svg.ic { width: 18px; height: 18px; color: var(--dim); flex: none; }
  .ct { font-size: 21px; font-weight: 500; letter-spacing: -.015em; color: var(--text); }
  .ct2 { font-size: 24px; font-weight: 500; letter-spacing: -.02em; line-height: 1.15; color: var(--text); }
  .sub { font-size: 11.5px; color: var(--dim); margin-top: 4px; }
  .ico { width: 36px; height: 36px; flex: none; border-radius: 50%; background: rgba(255,255,255,.08); color: var(--green-2); display: inline-flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 600; box-shadow: 0 2px 10px rgba(0,0,0,.3); }
  .ico svg { width: 17px; height: 17px; }
  .dots { width: 34px; height: 34px; flex: none; border-radius: 50%; border: 0; background: rgba(255,255,255,.08); color: var(--dim); cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: color .3s, background .3s; margin-left: auto; text-decoration: none; }
  .dots:hover { color: #fff; background: rgba(255,255,255,.16); }
  .card:not(.g1):not(.g2) .dots { background: rgba(255,255,255,.06); }
  .card:not(.g1):not(.g2) .dots:hover { background: rgba(255,255,255,.14); }
  .lg { display: flex; flex-wrap: wrap; gap: 14px; margin-left: auto; }
  .lg span { display: flex; align-items: center; gap: 7px; font-size: 12.5px; color: var(--dim); }
  .lg i { width: 10px; height: 10px; border-radius: 3px; display: inline-block; }
  .chd .lg + .dots { margin-left: 4px; }
  .seg { display: inline-flex; padding: 4px; border-radius: 999px; background: #0c1320; border: 1px solid var(--line); }
  .seg button { border: 0; background: transparent; color: var(--dim); font: 500 13px 'Inter'; padding: 7px 16px; border-radius: 999px; cursor: pointer; transition: background .4s, color .4s; }
  .seg button:hover { color: #fff; }
  .seg button.on { background: var(--green); color: #04211e; font-weight: 600; }
  .pbtn { display: inline-flex; align-items: center; gap: 8px; border: 0; background: var(--green); color: #04211e; font: 600 13px 'Inter'; padding: 11px 22px; border-radius: 999px; cursor: pointer; text-decoration: none; transition: transform .3s, background .3s; }
  .pbtn:hover { background: var(--green-2); }
  .pbtn:active { transform: scale(.96); }
  .pbtn.light { background: rgba(255,255,255,.08); border: 1px solid var(--line); color: #fff; }
  .pbtn.light:hover { background: rgba(255,255,255,.16); }

  /* hours */
  .big { display: flex; align-items: center; gap: 12px; margin-top: 22px; font-size: 58px; font-weight: 500; letter-spacing: -.03em; font-variant-numeric: tabular-nums; line-height: 1; flex-wrap: wrap; color: #fff; }
  .big .dim { color: var(--dim); }
  .pillb { background: var(--green); color: #04211e; font-size: 13px; font-weight: 700; letter-spacing: 0; padding: 7px 14px; border-radius: 999px; }
  .avail { display: block; margin-top: 16px; font-size: 14px; color: var(--dim); }
  .avail b { color: var(--text); font-weight: 600; }
  .idet { display: flex; flex-direction: column; gap: 12px; margin: 34px 0 14px; cursor: pointer; }
  .ir { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 0; font-size: 12px; color: var(--dim); }
  .ir b { color: var(--text); font-weight: 600; font-variant-numeric: tabular-nums; white-space: nowrap; }
  .ir b.neg { color: #f87171; }
  .idet:hover .ir span { color: var(--text); }
  .btns { display: flex; gap: 10px; margin-top: auto; margin-bottom: 16px; align-items: center; }

  /* snapshot */
  .srows { display: flex; flex-direction: column; gap: 6px; margin-top: 12px; }
  .srow { display: flex; align-items: center; justify-content: space-between; gap: 10px; background: var(--card-2); border: 1px solid var(--line); border-radius: 16px; padding: 8px 16px; font-size: 13.5px; color: var(--dim); }
  .srow .sv { display: inline-flex; align-items: baseline; gap: 8px; color: var(--text); font-variant-numeric: tabular-nums; white-space: nowrap; }
  .srow b { font-weight: 600; color: #fff; }
  .srow em { font-style: normal; font-size: 12px; color: var(--dim); }

  /* gauge */
  .tagp { margin-left: auto; border: 1px solid var(--line-2); background: rgba(255,255,255,.04); border-radius: 999px; padding: 5px 12px; font-size: 12px; color: var(--dim); }
  .glg { display: flex; flex-direction: column; gap: 5px; margin-top: 14px; font-size: 12.5px; color: var(--dim); }
  .glg span { display: flex; align-items: center; gap: 8px; }
  .glg i { width: 7px; height: 7px; border-radius: 50%; display: inline-block; }
  .glg b { color: var(--text); font-weight: 600; }
  .gauge { position: relative; flex: 1; min-height: 0; margin-top: 4px; }
  .gauge svg { position: absolute; inset: 0; width: 100%; height: 100%; }
  .gauge svg line { stroke-width: 5; stroke-linecap: round; opacity: 0; transition: opacity .5s; }
  .gauge svg.go line { opacity: 1; }
  .gv { position: absolute; left: 50%; bottom: 2px; transform: translateX(-50%); font-size: 44px; font-weight: 500; letter-spacing: -.02em; font-variant-numeric: tabular-nums; color: #fff; }

  /* pills */
  .gtxt { display: flex; flex-direction: column; min-width: 0; }
  .gtxt b { font-size: 21px; font-weight: 600; letter-spacing: -.015em; white-space: nowrap; color: #fff; }
  .gtxt small { font-size: 11.5px; color: var(--dim); margin-top: 3px; white-space: nowrap; }
  .card.pill .seg { margin-left: auto; }
  .card.pill .seg button { padding: 6px 13px; }
  .avatar { width: 46px; height: 46px; flex: none; border-radius: 50%; background: linear-gradient(135deg, #14b8a6, #6366f1); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; font-weight: 600; }
  .gtxt.rest b { font-size: 22px; font-weight: 600; }
  .restp { margin-left: auto; font-size: 12.5px; color: var(--dim); white-space: nowrap; }

  /* heatmap */
  .heat { flex: 1; min-height: 0; margin-top: 16px; display: grid; grid-template-columns: 34px repeat(7, 1fr); grid-template-rows: 18px repeat(6, 1fr); gap: 8px; }
  .heat .hl { font-size: 11px; color: var(--dim); display: flex; align-items: center; }
  .heat .hd { font-size: 11px; color: var(--dim); text-align: center; }
  .cell { border-radius: 9px; opacity: 0; transform: scale(.7); transition: opacity .6s ease, transform .6s cubic-bezier(.25,.6,.25,1), outline-color .2s; outline: 2px solid transparent; cursor: default; }
  .cell.go { opacity: 1; transform: none; }
  .cell:hover { outline-color: rgba(20,184,166,.5); }
  .hlg { display: flex; align-items: center; justify-content: flex-end; gap: 5px; margin-top: 12px; font-size: 11px; color: var(--dim); }
  .hlg i { width: 11px; height: 11px; border-radius: 3px; display: inline-block; }
  .htip { position: absolute; padding: 5px 10px; border-radius: 8px; background: #141e2e; border: 1px solid var(--line-2); color: #fff; box-shadow: 0 8px 24px rgba(0,0,0,.6); font-size: 12px; white-space: nowrap; opacity: 0; transition: opacity .2s; pointer-events: none; z-index: 3; }
  .htip.on { opacity: 1; }

  /* recent days */
  .txs { display: flex; flex-direction: column; margin-top: 14px; flex: 1; min-height: 0; gap: 8px; }
  .txs .tq { display: none; width: 100%; background: var(--card-2); border: 1px solid var(--line-2); border-radius: 999px; color: var(--text); font: 400 13px 'Inter'; padding: 8px 14px; outline: 0; }
  .txs .tq.on { display: block; }
  .txs .tq:focus { border-color: var(--green); }
  .tr { display: grid; grid-template-columns: 1fr auto 1fr auto; align-items: center; gap: 12px; height: 46px; padding: 0 16px; background: var(--card-2); border: 1px solid var(--line); border-radius: 18px; font-size: 13.5px; flex: none; }
  .tr .n { font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--text); }
  .tag { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.08); border-radius: 999px; padding: 4px 11px; font-size: 12px; color: var(--dim); white-space: nowrap; }
  .tag i { width: 6px; height: 6px; border-radius: 50%; display: inline-block; }
  .tr .am { font-weight: 600; font-variant-numeric: tabular-nums; min-width: 62px; text-align: center; color: #fff; }
  .tr .tag { justify-self: end; }
  .tr .dr { position: relative; width: 34px; height: 34px; display: grid; place-items: center; font-size: 11px; font-weight: 700; font-variant-numeric: tabular-nums; color: #fff; }
  .tr .dr svg { position: absolute; inset: 0; width: 100%; height: 100%; transform: rotate(-90deg); }
  .tr .dr.off { color: var(--dim); font-weight: 500; }
  .tr .am.z { color: var(--dim); font-weight: 500; }
  .tr a { color: var(--dim); text-decoration: none; padding: 0 2px; line-height: 1; }
  .tr a:hover { color: var(--text); }
  .nonetx { color: var(--dim); font-size: 13px; padding: 24px 0; text-align: center; }

  /* income */
  .sech { grid-column: 1 / -1; align-self: end; display: flex; align-items: center; gap: 10px; padding-bottom: 2px; min-width: 0; }
  .sech .ct { font-size: 26px; font-weight: 500; letter-spacing: -.02em; }
  .imo { color: var(--dim); font-size: 14px; }
  .sech .seg { margin-left: auto; box-shadow: var(--shadow); }
  .seg.sm button { padding: 6px 16px; font-size: 12.5px; }
  .iform { display: flex; flex-direction: column; gap: 10px; }
  .addb { border: 0; border-radius: 999px; background: var(--green); color: #04211e; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow); transition: opacity 1s ease, transform .8s cubic-bezier(.25,.6,.25,1), background .3s; }
  .bx.addb { width: 48px; height: 48px; min-height: 0; align-self: center; justify-self: end; padding: 0; }
  .addb svg { width: 20px; height: 20px; transition: transform .35s; }
  .addb:hover { background: var(--green-2); }
  .addb:hover svg { transform: rotate(90deg); }
  .ovl { position: fixed; inset: 0; z-index: 60; background: rgba(5,9,15,.75); backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center; padding: 20px; opacity: 0; pointer-events: none; transition: opacity .3s; }
  .ovl.show { opacity: 1; pointer-events: auto; }
  .modal { width: 100%; max-width: 400px; max-height: 100%; overflow-y: auto; background: #141e2e; border: 1px solid var(--line-2); border-radius: 28px; padding: 24px; box-shadow: 0 30px 80px rgba(0,0,0,.8); transform: translateY(12px) scale(.98); transition: transform .35s cubic-bezier(.25,.6,.25,1); }
  .ovl.show .modal { transform: none; }
  .iform label { display: flex; flex-direction: column; gap: 5px; font-size: 12.5px; color: var(--dim); }
  .iform input { background: var(--card-2); border: 1px solid var(--line-2); border-radius: 14px; color: var(--text); font: 500 14px 'Inter'; padding: 8px 14px; outline: 0; font-variant-numeric: tabular-nums; transition: border-color .3s, background .3s; width: 100%; }
  .curw { display: flex; flex-direction: column; gap: 8px; }
  .curl { font-size: 12.5px; color: var(--dim); }
  .dd { position: relative; }
  .ddb { width: 100%; display: flex; align-items: center; gap: 12px; background: var(--card-2); border: 1px solid var(--line-2); border-radius: 16px; padding: 7px 14px 7px 8px; cursor: pointer; color: var(--text); font-family: inherit; text-align: left; transition: border-color .3s, background .3s; }
  .ddb:hover { background: #162438; }
  .dd.open .ddb { background: #101a2c; border-color: var(--green); }
  .ddsym { width: 34px; height: 34px; flex: none; border-radius: 50%; background: var(--g1); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 600; box-shadow: 0 2px 8px rgba(0,0,0,.3); }
  .ddt { display: flex; flex-direction: column; flex: 1; min-width: 0; line-height: 1.25; }
  .ddt b { font-size: 14px; font-weight: 600; color: #fff; }
  .ddt small { font-size: 12px; color: var(--dim); }
  .ddc { color: var(--dim); flex: none; transition: transform .3s; }
  .dd.open .ddc { transform: rotate(180deg); }
  .ddl { position: absolute; z-index: 5; top: calc(100% + 8px); left: 0; right: 0; max-height: 236px; overflow-y: auto; background: #141e2e; border: 1px solid var(--line-2); border-radius: 20px; padding: 6px; box-shadow: 0 20px 50px rgba(0,0,0,.8); opacity: 0; transform: translateY(-8px) scale(.98); transform-origin: top; pointer-events: none; transition: opacity .25s, transform .3s cubic-bezier(.25,.6,.25,1); }
  .dd.open .ddl { opacity: 1; transform: none; pointer-events: auto; }
  .ddi { display: flex; align-items: center; gap: 12px; width: 100%; border: 0; background: transparent; padding: 7px 10px 7px 8px; border-radius: 14px; cursor: pointer; font-family: inherit; color: var(--text); text-align: left; transition: background .25s; }
  .ddi:hover { background: rgba(255,255,255,.08); }
  .ddi.on { background: rgba(20,184,166,.18); color: var(--green-2); }
  .ddi .ddsym { width: 30px; height: 30px; font-size: 13px; background: rgba(255,255,255,.06); box-shadow: none; color: #fff; }
  .ddi.on .ddsym { background: var(--green); color: #04211e; }
  .ddi .ddk { margin-left: auto; color: var(--green); opacity: 0; }
  .ddi.on .ddk { opacity: 1; }
  .iform input:focus { border-color: var(--green); background: #101a2c; }
  .iform input::placeholder { color: #64748b; }
  .kv { margin: auto 0; padding: 4px 0 6px; font-size: 38px; line-height: 1.15; font-weight: 600; letter-spacing: -.02em; font-variant-numeric: tabular-nums; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #fff; }
  .card:not(.g1):not(.g2) .ico { background: rgba(255,255,255,.06); box-shadow: none; }
  .kv.neg { color: #f87171; }
  .ks { margin-top: 6px; font-size: 12.5px; color: var(--dim); }
  .pg { height: 12px; border-radius: 99px; background: rgba(20,184,166,.15); margin-top: 14px; overflow: hidden; }
  .pg i { display: block; height: 100%; width: 0; border-radius: 99px; background: var(--green); transition: width .6s cubic-bezier(.25,.6,.25,1); }
  .prow { display: flex; justify-content: space-between; margin-top: 8px; font-size: 12.5px; color: var(--dim); }
  .prow span:last-child { color: var(--text); font-weight: 500; }
  .menu { position: fixed; z-index: 70; background: #141e2e; border: 1px solid var(--line-2); border-radius: 16px; padding: 6px; box-shadow: 0 20px 50px rgba(0,0,0,.8); opacity: 0; transform: translateY(-6px); pointer-events: none; transition: opacity .3s, transform .3s; min-width: 170px; }
  .menu.show { opacity: 1; transform: none; pointer-events: auto; }
  .menu button { display: flex; width: 100%; border: 0; background: transparent; color: var(--text); font: 400 13px 'Inter'; padding: 9px 14px; border-radius: 10px; cursor: pointer; text-align: left; transition: background .3s; }
  .menu button:hover { background: rgba(255,255,255,.08); }
  .toast { position: fixed; bottom: 32px; left: 50%; transform: translate(-50%, 20px); background: var(--green); color: #04211e; font-weight: 600; font-size: 14px; padding: 12px 24px; border-radius: 999px; opacity: 0; pointer-events: none; transition: opacity .6s, transform .6s; z-index: 80; }
  .toast.show { opacity: 1; transform: translate(-50%, 0); }

  @media (max-width: 1100px) {
    .bento { grid-template-columns: repeat(6, 1fr); }
    .bx { grid-column: auto / span var(--m, 6); grid-row: auto / span var(--r, 1); }
    .big { font-size: 48px; }
  }
  .perf-strip-wrap { display: contents; }

  @media (max-width: 767px), (max-height: 500px) and (pointer: coarse) {
    .reports-page-wrapper footer,
    .reports-page-wrapper .topbar,
    .reports-page-wrapper #head { display: none !important; }
    .reports-page-wrapper .bento-main { padding: 0 !important; }
    .bento { grid-template-columns: 1fr !important; grid-auto-rows: auto !important; gap: 20px !important; }
    .bx { grid-column: 1 / -1 !important; grid-row: auto !important; min-height: auto !important; }
    .card.pill.g1 { padding: 0 !important; background: transparent !important; border: 0 !important; box-shadow: none !important; border-radius: 24px !important; min-height: auto !important; }
    .card.pill.g1 .gtxt { display: none !important; }
    .card.pill.g1 .seg { width: 100% !important; margin: 0 !important; display: flex !important; padding: 4px !important; background: #202a3e !important; border-radius: 24px !important; }
    .card.pill.g1 .seg button { flex: 1 1 0 !important; height: 40px !important; min-height: 40px !important; padding: 0 8px !important; border-radius: 20px !important; font-size: 14px !important; }
    .card { border-radius: 24px !important; padding: 20px !important; }
    /* Mobile-only 3-column slim strip for Net Income, Per Day, Deductions */
    .perf-strip-wrap {
      display: grid !important;
      grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      padding: 16px 0 !important;
      border-radius: 24px !important;
      background: var(--card) !important;
      border: 1px solid var(--line) !important;
      box-shadow: var(--shadow) !important;
      grid-column: 1 / -1 !important;
      min-width: 0 !important;
    }
    .perf-strip-wrap > .bx.card {
      grid-column: auto !important;
      background: transparent !important;
      border: 0 !important;
      border-radius: 0 !important;
      box-shadow: none !important;
      padding: 0 12px !important;
      min-width: 0 !important;
      justify-content: center !important;
    }
    .perf-strip-wrap > .bx.card:not(:first-child) {
      border-left: 1px solid var(--line) !important;
    }
    .perf-strip-wrap .chd .ct {
      font-size: 12px !important;
      color: var(--dim) !important;
      font-weight: 500 !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
    }
    .perf-strip-wrap .kv {
      font-size: clamp(14px, 5vw, 20px) !important;
      font-weight: 700 !important;
      margin: 6px 0 0 !important;
      padding: 0 !important;
      white-space: normal !important;
      overflow-wrap: anywhere !important;
      word-break: break-word !important;
      line-height: 1.2 !important;
    }
    .sech { flex-wrap: wrap; margin-top: 10px; }
    .gauge { min-height: 150px; }
    .heat { min-height: 260px; }
  }
  @media (prefers-reduced-motion: reduce) { * { transition-duration: .01ms !important; animation: none !important; } }

    </style>
    @endpush

    <div class="reports-page-wrapper">
        <!-- Topbar matching screenshot -->
        <div class="topbar">
            <h1>Performance</h1>
            <div class="tools">
                <label class="search" for="q">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input id="q" type="search" placeholder="Search..." autocomplete="off">
                    <kbd>/</kbd>
                </label>
                <button class="icon-btn" type="button" aria-label="Change language" title="Language">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h9M8.5 4v2M6 6c.5 3 2.5 5.5 5.5 7M12 6c-.5 3-3 5.8-7 7.5"/><path d="m13 20 3.5-8 3.5 8M14.3 17h4.4"/></svg>
                </button>
                <button class="icon-btn" type="button" aria-label="Theme" title="Theme">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M5.3 18.7l1.4-1.4M17.3 6.7l1.4-1.4"/></svg>
                </button>
                <button class="icon-btn" type="button" aria-label="Notifications" title="Notifications">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span class="dot"></span>
                </button>
            </div>
        </div>

        <div class="bento-main">

  <div class="bento">

    <div class="bx card pill rv" id="head" style="--c:6;--r:1;--m:2;--cs:1;--rs:1">
      <span class="avatar" id="avatar"></span>
      <div class="gtxt" style="min-width:0;flex:1;"><b style="font-size:clamp(16px,2.2vw,22px);line-height:1.25;white-space:normal;word-break:break-word;display:block;"><span id="uname">{{ auth()->user()->name ?? 'User' }}</span>'s Work Overview</b><small>Your work performance overview.</small></div>
    </div>

    <div class="bx card pill g1 rv" style="--c:6;--r:1;--m:3;--cs:7;--rs:1">
      <div class="gtxt"><b>Period</b><small>View hours by</small></div>
      <div class="seg" id="seg" role="group" aria-label="Period"><button type="button" data-p="week">Week</button><button type="button" data-p="month" class="on">Month</button><button type="button" data-p="year">Year</button></div>
    </div>

    <div class="bx card g1 rv" id="cHours" style="--c:4;--r:4;--m:3;--cs:1;--rs:2">
      <div class="chd"><span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><span class="ct">Total Hours</span>
        <button class="dots" id="bMore" type="button" aria-label="More options" aria-haspopup="menu"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="5" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="12" cy="19" r="1.8"/></svg></button></div>
      <div class="big"><span id="bigN">0<span class="dim">.00</span></span><span class="pillb" id="bigD">+0.00%</span></div>
      <span class="avail">Target hours <b id="tgt">0.00</b></span>
      <div class="idet" id="idet" role="button" tabindex="0" aria-label="Edit income details">
        <div class="ir"><span>Salary</span><b id="dS">&#2547;0.00</b></div>
        <div class="ir"><span>Deductions</span><b id="dD">&#2547;0.00</b></div>
        <div class="ir"><span>Bonus</span><b id="dB">&#2547;0.00</b></div>
      </div>
      <div class="btns">
        <button class="pbtn" id="bExport" type="button">Export <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>
        <a class="pbtn light" id="bSched" href="{{ route('schedules.index') }}">Schedule <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M19 12l-7 7-7-7"/></svg></a>
      </div>
    </div>

    <div class="perf-strip-wrap">
      <div class="bx card g1 rv" style="--c:4;--r:2;--m:3;--cs:9;--rs:2">
        <div class="chd"><span class="ct">Net Income</span></div>
        <div class="kv" id="netV">&#2547;0.00</div>
      </div>

      <div class="bx card g2 rv" style="--c:4;--r:2;--m:3;--cs:5;--rs:4">
        <div class="chd"><span class="ct">Per Day</span></div>
        <div class="kv" id="pdV">&#2547;0.00</div>
      </div>

      <div class="bx card rv" style="--c:4;--r:2;--m:3;--cs:9;--rs:4">
        <div class="chd"><span class="ct">Deductions</span></div>
        <div class="kv" id="dedV">&#2547;0.00</div>
      </div>
    </div>

    <div class="bx card rv" style="--c:4;--r:3;--m:6;--cs:9;--rs:6">
      <div class="chd"><span class="ct">Total Earned</span><span class="tagp" id="eTag">This month</span></div>
      <div class="glg"><span><i style="background:#14b8a6"></i>Earned <b id="eE">&#2547;0.00</b></span><span><i style="background:rgba(255,255,255,.15)"></i>Left <b id="eL">&#2547;0.00</b></span></div>
      <div class="gauge"><svg id="eSvg" viewBox="0 0 300 158" preserveAspectRatio="xMidYMax meet" aria-hidden="true"></svg><div class="gv" id="eV">0%</div></div>
    </div>

    <div class="bx card rv" style="--c:4;--r:3;--m:3;--cs:1;--rs:6">
      <div class="ct2" style="font-size:21px">Quick Snapshot</div>
      <div class="srows">
        <div class="srow"><span>Period</span><span class="sv"><b><span id="dFrom"></span> &ndash; <span id="dTo"></span></b></span></div>
        <div class="srow"><span>Income</span><span class="sv"><b id="sInc">&#2547;0.00</b></span></div>
        <div class="srow"><span>Working days</span><span class="sv"><b id="c1v">0</b><em id="c1p"></em></span></div>
        <div class="srow"><span>Daily average</span><span class="sv"><b id="c2v">0h</b><em id="c2p"></em></span></div>
        <div class="srow"><span>Total break</span><span class="sv"><b id="sBrk">0h</b></span></div>
      </div>
    </div>

    <div class="bx card rv" style="--c:4;--r:3;--m:3;--cs:5;--rs:6">
      <div class="chd"><span class="ct">Target Progress</span><span class="tagp" id="gTag">This month</span></div>
      <div class="glg"><span><i style="background:#14b8a6"></i>Worked <b id="gW">0%</b></span><span><i style="background:rgba(255,255,255,.15)"></i>Remaining <b id="gR">0%</b></span></div>
      <div class="gauge"><svg id="gSvg" viewBox="0 0 300 158" preserveAspectRatio="xMidYMax meet" aria-hidden="true"></svg><div class="gv" id="gV">0%</div></div>
    </div>

    <div class="bx card g2 rv" style="--c:4;--r:2;--m:3;--cs:5;--rs:2">
      <div class="chd"><span class="ct">Rest Days</span><span class="tagp"><span id="c3p">0%</span> of period</span></div>
      <div class="kv" id="c3v">0 days</div>
    </div>

    <div class="bx card rv" id="cHeat" style="--c:6;--r:4;--m:6;--cs:1;--rs:9">
      <div class="chd">
        <span class="ct">Activity Map</span>
        <a class="dots" href="{{ route('schedules.index') }}" aria-label="Open schedule"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M8 7h9v9"/></svg></a>
      </div>
      <div class="heat" id="heat"></div>
      <div class="hlg"><span>Less</span><i style="background:#131d2e;border:1px solid rgba(255,255,255,.1)"></i><i style="background:#0e3b38"></i><i style="background:#115e59"></i><i style="background:#0d9488"></i><i style="background:#14b8a6"></i><span>More</span></div>
      <div class="htip" id="hTip"></div>
    </div>

    <div class="bx card rv" id="cTx" style="--c:6;--r:4;--m:6;--cs:7;--rs:9">
      <div class="chd">
        <div><div class="ct2" style="font-size:21px">Recent Days</div></div>
      </div>
      <div class="txs"><div id="txL" style="display:flex;flex-direction:column;gap:8px"></div></div>
    </div>

  </div>

        </div>


<div class="ovl" id="incOvl" aria-hidden="true">
  <form class="modal iform" id="incForm" autocomplete="off" role="dialog" aria-modal="true" aria-labelledby="incTitle">
    <div class="chd" style="margin-bottom:6px"><div class="ct2" id="incTitle" style="font-size:22px">Income Details</div>
      <button class="dots" id="incClose" type="button" aria-label="Close"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button></div>
    <div class="curw"><span class="curl">Currency</span>
      <div class="dd" id="curDd">
        <button type="button" class="ddb" id="curBtn" aria-haspopup="listbox" aria-expanded="false">
          <span class="ddsym" id="curSym">৳</span>
          <span class="ddt"><b id="curCode">BDT</b><small id="curName">Taka</small></span>
          <svg class="ddc" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <div class="ddl" id="curList" role="listbox"></div>
      </div>
    </div>
    <label>Salary per month<input type="number" id="inSal" min="0" step="any" inputmode="decimal" placeholder="0"></label>
    <label>Late deduction (per late)<input type="number" id="inLate" min="0" step="any" inputmode="decimal" placeholder="0"></label>
    <label>Late days this month<input type="number" id="inLateN" min="0" step="1" inputmode="numeric" placeholder="0"></label>
    <label>Other deduction<input type="number" id="inOther" min="0" step="any" inputmode="decimal" placeholder="0"></label>
    <label>Bonus<input type="number" id="inBonus" min="0" step="any" inputmode="decimal" placeholder="0"></label>
    <button class="pbtn" id="incDone" type="submit" style="justify-content:center;margin-top:8px">Done</button>
  </form>
</div>
<div class="menu" id="menu" role="menu"></div>
<div class="toast" id="toast" role="status"></div>

    </div>

    @push('scripts')
    @php
      $uShift = auth()->user()?->shifts()->latest()->first();
      $uOffDays = auth()->user()?->weeklyOffDays()->pluck('day_of_week')->toArray();
      $uProfile = auth()->user()?->employeeProfile;
      $uStart = $uShift ? substr($uShift->start_time, 0, 5) : '09:00';
      $uEnd = $uShift ? substr($uShift->end_time, 0, 5) : '17:00';
      $uBrk = $uShift ? (int) $uShift->default_break_minutes : 60;
      $uShiftName = $uShift ? $uShift->shift_name : 'Day Shift';
      $uRest = !empty($uOffDays) ? array_map('intval', $uOffDays) : [5, 6];
      $uDbInc = [
        'salary' => (float) ($uProfile->basic_salary ?? 0),
        'bonus'  => (float) ($uProfile->allowance ?? 0),
        'other'  => (float) ($uProfile->deduction ?? 0),
        'hourly' => (float) ($uShift->hourly_rate ?? 0),
        'late'   => (float) ($uShift->penalty_amount ?? 0),
        'cur'    => match (strtoupper((string) ($uShift->currency ?? 'BDT'))) {
            'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'INR' => '₹', 'SAR' => '﷼', 'AED' => 'د.إ', 'MYR' => 'RM', 'SGD' => 'S$', 'JPY' => '¥', default => '৳',
        },
      ];
    @endphp
    <script>
      const SHIFTS = [
        { id: 1, name: "Morning Logistics", start: "07:00", end: "15:30", brk: 45, color: "#22b8e8" },
        { id: 2, name: @json($uShiftName),  start: @json($uStart), end: @json($uEnd), brk: {{ $uBrk }}, color: "#1fb98a" },
        { id: 3, name: "Night Shift",       start: "22:00", end: "06:00", brk: 60, color: "#8b7cf6" }
      ];
      const USER_REST = @json($uRest);
      const DB_INC = @json($uDbInc);
      @php
        $wfActWorkSecs = (int) \App\Models\ActivityLog::where('user_id', auth()->id())
          ->where('activity_type', 'work_session')
          ->whereNotNull('ended_at')
          ->sum('duration_seconds');
      @endphp
      const ACTUAL_WORK_SECS = {{ $wfActWorkSecs }};
@verbatim
  const MON = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
  const DOW = ["Sun","Mon","Tue","Wed","Thu","Fri","Sat"];
  const DOWF = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
  const KEY = "wf-schedules";
  const pad = n => String(n).padStart(2, "0");
  const ymd = d => d.getFullYear() + "-" + pad(d.getMonth() + 1) + "-" + pad(d.getDate());
  const parse = s => { const [y, m, d] = s.split("-").map(Number); return new Date(y, m - 1, d); };
  const toMin = t => { const [h, m] = (t || "00:00").split(":").map(Number); return h * 60 + m; };
  const fh = v => (Math.round(v * 10) / 10).toString().replace(/\.0$/, "") + "h";
  const f2 = v => v.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const esc = s => String(s == null ? "" : s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  const shiftOf = id => SHIFTS.find(s => s.id === id);
  const $ = id => document.getElementById(id);

  function netOf(e) {
    if (!e || e.status !== "working") return 0;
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
    const rule = { shiftId: 2, rest: USER_REST }, t = new Date();
    return [{ id: "s1", name: "Schedule " + MON[t.getMonth()] + " " + t.getFullYear(), active: true, rule, days: buildMonth(t.getFullYear(), t.getMonth(), rule) }];
  }

  /* ---------- exports ---------- */
  const HEAD = ["Date", "Day", "Shift", "Status", "Time in", "Time out", "Break (min)", "Net hours", "Note"];
  function rowsFor(keys) {
    return keys.map(k => { const e = dayAt(k), s = shiftOf(e.shift);
      return [k, DOWF[parse(k).getDay()], s ? s.name : "Off day", e.status, e.in, e.out, e.brk, +(netOf(e) / 60).toFixed(2), e.note || ""]; });
  }
  function download(name, mime, text) {
    const a = document.createElement("a");
    a.href = URL.createObjectURL(new Blob([text], { type: mime })); a.download = name; a.click();
    setTimeout(() => URL.revokeObjectURL(a.href), 2000);
  }
  function exportCsv(rows) {
    const q = v => '"' + String(v).replace(/"/g, '""') + '"';
    download(sc.name + ".csv", "text/csv", "\ufeff" + [HEAD].concat(rows).map(r => r.map(q).join(",")).join("\n"));
  }
  function exportXls(rows) {
    const cell = (v, n) => '<Cell><Data ss:Type="' + (n ? "Number" : "String") + '">' + esc(v) + "</Data></Cell>";
    const body = [HEAD].concat(rows).map((r, i) => "<Row>" + r.map((v, j) => cell(v, i > 0 && (j === 6 || j === 7))).join("") + "</Row>").join("");
    download(sc.name + ".xls", "application/vnd.ms-excel",
      '<' + '?xml version="1.0"?' + '><' + '?mso-application progid="Excel.Sheet"?' + '><Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"><Worksheet ss:Name="Schedule"><Table>' + body + "</Table></Worksheet></Workbook>");
  }

  /* ---------- state ---------- */
  const toast = m => { const t = $("toast"); t.textContent = m; t.classList.add("show"); clearTimeout(toast.t); toast.t = setTimeout(() => t.classList.remove("show"), 2200); };
  const schedules = load();
  const sid = new URLSearchParams(location.search).get("id");
  const sc = schedules.find(x => x.id === sid) || schedules.find(x => x.active) || schedules[0];
  try { const n = localStorage.getItem("wf-user-name"); if (n) $("uname").textContent = n; } catch (e) {}
  const dayAt = k => sc.days[k] || makeDay(k, sc.rule);
  let per = "month", txq = "", C = null, first = true;

  function anchorDate() {
    const all = Object.keys(sc.days).sort(), t = new Date(), tk = ymd(t);
    if (!all.length || (tk >= all[0] && tk <= all[all.length - 1])) return t;
    return parse(all[all.length - 1]);
  }
  function rangeKeys() {
    const a = anchorDate(), y = a.getFullYear(), m = a.getMonth(), out = [];
    if (per === "week") { for (let i = 6; i >= 0; i--) out.push(ymd(new Date(y, m, a.getDate() - i))); }
    else if (per === "month") { for (let i = 1, n = new Date(y, m + 1, 0).getDate(); i <= n; i++) out.push(ymd(new Date(y, m, i))); }
    else { for (let mo = 0; mo < 12; mo++) for (let i = 1, n = new Date(y, mo + 1, 0).getDate(); i <= n; i++) out.push(ymd(new Date(y, mo, i))); }
    return out;
  }
  function ctx() {
    const keys = rangeKeys(), list = keys.map(dayAt), work = list.filter(e => e.status === "working");
    const hours = list.reduce((a, e) => a + netOf(e), 0) / 60, brk = work.reduce((a, e) => a + (e.brk || 0), 0) / 60;
    const defShift = shiftOf(sc.rule.shiftId) || SHIFTS[1];
    const dailyHrs = netOf({ status: "working", in: defShift.start, out: defShift.end, brk: defShift.brk }) / 60 || 8;
    const target = keys.filter(k => !sc.rule.rest.includes(parse(k).getDay())).length * dailyHrs;
    return { keys, list, work, hours, brk, target, off: list.length - work.length, n: list.length, anchor: ymd(anchorDate()) };
  }
  function countTo(dur, set, to) { const t0 = performance.now(); (function st(t) { const p = Math.min((t - t0) / dur, 1); set(to * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(st); })(t0); }

  /* ---------- summary cards ---------- */
  const mixC = (a, b, t) => { const p = h => [1, 3, 5].map(i => parseInt(h.slice(i, i + 2), 16)); const x = p(a), y = p(b); return "#" + x.map((v, i) => Math.round(v + (y[i] - v) * t).toString(16).padStart(2, "0")).join(""); };
  function drawGauge(svgId, valId, pct, anim) {
    const fill = Math.min(Math.max(pct, 0), 100), N = 44; let h = "";
    for (let i = 0; i < N; i++) {
      const ang = Math.PI * (1 - i / (N - 1)), c = Math.cos(ang), sn = Math.sin(ang), on = (i + .5) / N * 100 <= fill;
      h += '<line x1="' + (150 + 112 * c).toFixed(1) + '" y1="' + (150 - 112 * sn).toFixed(1) + '" x2="' + (150 + 140 * c).toFixed(1) + '" y2="' + (150 - 140 * sn).toFixed(1) + '" stroke="' + (on ? mixC("#2dd4bf", "#14b8a6", i / (N - 1)) : "rgba(255,255,255,0.12)") + '"' + (anim ? ' style="transition-delay:' + (i * 20) + 'ms"' : "") + "/>";
    }
    const g = $(svgId), el = $(valId), setV = v => { el.textContent = Math.round(v) + "%"; };
    if (anim) { g.classList.remove("go"); g.innerHTML = h; void g.getBoundingClientRect(); setTimeout(() => g.classList.add("go"), 120); countTo(1500, setV, pct); }
    else { g.classList.add("go"); g.innerHTML = h; setV(pct); }
  }
  function gauge(anim) {
    const actualHrs = ACTUAL_WORK_SECS / 3600;
    const pct = C.target ? actualHrs / C.target * 100 : 0, w = Math.round(Math.min(pct, 100));
    drawGauge("gSvg", "gV", pct, anim);
    $("gW").textContent = w + "%"; $("gR").textContent = (100 - w) + "%";
    $("gTag").textContent = per === "week" ? "This week" : per === "year" ? "This year" : "This month";
  }
  function strip(anim) {
    const { target, work, n, off, keys, brk } = C;
    const actualHrs = ACTUAL_WORK_SECS / 3600;
    const avg = work.length ? actualHrs / work.length : 0;
    const setBig = v => {
      if (ACTUAL_WORK_SECS > 0 && ACTUAL_WORK_SECS < 3600) {
        const mins = Math.floor(ACTUAL_WORK_SECS / 60), secs = ACTUAL_WORK_SECS % 60;
        $("bigN").innerHTML = mins > 0 ? (mins + '<span class="dim"> min</span>') : (secs + '<span class="dim"> sec</span>');
      } else {
        const [i, d] = f2(v).split(".");
        $("bigN").innerHTML = i + '<span class="dim">.' + d + "</span>";
      }
    };
    if (anim && ACTUAL_WORK_SECS >= 3600) countTo(1800, setBig, actualHrs); else setBig(actualHrs);
    $("bigD").textContent = "+" + f2(target ? actualHrs / target * 100 : 0) + "%";
    $("tgt").textContent = f2(target);
    $("c1v").textContent = work.length + " days";
    $("c1p").textContent = Math.round(n ? work.length / n * 100 : 0) + "%";
    $("c2v").textContent = f2(avg) + "h";
    $("c2p").textContent = Math.round(avg / 8 * 100) + "%";
    $("c3v").textContent = off + (off === 1 ? " day" : " days");
    $("c3p").textContent = Math.round(n ? off / n * 100 : 0) + "%";
    $("sBrk").textContent = f2(brk) + "h";
    const a = parse(keys[0]), b = parse(keys[keys.length - 1]);
    $("dFrom").textContent = MON[a.getMonth()] + " " + a.getDate();
    $("dTo").textContent = MON[b.getMonth()] + " " + b.getDate();
    gauge(anim);
  }

  /* ---------- Activity by time (heatmap) ---------- */
  const BANDS = ["12am", "4am", "8am", "12pm", "4pm", "8pm"], DAYS7 = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"], DAYS7F = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
  const LV = ["#131d2e", "#0e3b38", "#115e59", "#0d9488", "#14b8a6"];
  function heat(anim) {
    const H = Array.from({ length: 6 }, () => Array(7).fill(0));
    C.keys.forEach((k, idx) => {
      const e = C.list[idx]; if (e.status !== "working") return;
      const a = toMin(e.in), b = toMin(e.out), segs = b > a ? [[a, b]] : [[a, 1440], [0, b]], dw = (parse(k).getDay() + 6) % 7;
      segs.forEach(([s, t]) => { for (let bd = 0; bd < 6; bd++) { const lo = bd * 240, hi = lo + 240; H[bd][dw] += Math.max(0, Math.min(t, hi) - Math.max(s, lo)) / 60; } });
    });
    const mx = Math.max(0, ...H.flat());
    let html = "<span></span>" + DAYS7.map(d => '<span class="hd">' + d + "</span>").join("");
    for (let r = 0; r < 6; r++) {
      html += '<span class="hl">' + BANDS[r] + "</span>";
      for (let c = 0; c < 7; c++) { const v = H[r][c], lv = v === 0 || !mx ? 0 : Math.min(4, Math.max(1, Math.ceil(v / mx * 4)));
        html += '<span class="cell" data-r="' + r + '" data-c="' + c + '" data-v="' + v + '" style="background:' + LV[lv] + ";transition-delay:" + ((r + c) * 45) + 'ms"></span>'; }
    }
    const box = $("heat"); box.innerHTML = html;
    const cells = [...box.querySelectorAll(".cell")], go = () => cells.forEach(c => c.classList.add("go"));
    if (anim) setTimeout(go, 120); else go();
    const tip = $("hTip");
    cells.forEach(c => {
      c.onmouseenter = () => {
        const r = +c.dataset.r, d = +c.dataset.c, v = +c.dataset.v, nx = BANDS[(r + 1) % 6];
        tip.textContent = DAYS7F[d] + " \u00b7 " + BANDS[r] + "\u2013" + nx + " \u00b7 " + fh(v);
        const cr = c.getBoundingClientRect(), pr = $("cHeat").getBoundingClientRect();
        tip.classList.add("on");
        tip.style.left = Math.max(8, Math.min(cr.left - pr.left + cr.width / 2 - tip.offsetWidth / 2, pr.width - tip.offsetWidth - 8)) + "px";
        tip.style.top = (cr.top - pr.top - tip.offsetHeight - 8) + "px";
      };
      c.onmouseleave = () => tip.classList.remove("on");
    });
  }

  /* ---------- Recent days ---------- */
  function txs() {
    const q = txq.trim().toLowerCase();
    const ks = C.keys.filter(k => k <= C.anchor).slice().reverse().filter(k => {
      if (!q) return true; const e = dayAt(k), s = shiftOf(e.shift), d = parse(k);
      return (s ? s.name : "Day off").toLowerCase().includes(q) || (DOW[d.getDay()] + " " + d.getDate() + " " + MON[d.getMonth()]).toLowerCase().includes(q);
    }).slice(0, 6);
    $("txL").innerHTML = ks.length ? ks.map(k => {
      const e = dayAt(k), s = shiftOf(e.shift), d = parse(k), off = e.status !== "working";
      return '<div class="tr"><span class="n">' + (off ? "Day off" : esc(s ? s.name : "Working")) + '</span><span class="dr' + (off ? " off" : "") + '"><svg viewBox="0 0 34 34" aria-hidden="true"><circle cx="17" cy="17" r="14" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="4"/>' + (off ? "" : '<circle cx="17" cy="17" r="14" fill="none" stroke="#14b8a6" stroke-width="4" stroke-linecap="round" stroke-dasharray="' + (Math.min(netOf(e) / 480, 1) * 87.96).toFixed(2) + ' 87.96"/>') + '</svg>' + (off ? "\u2013" : (Math.round(netOf(e) / 6) / 10).toString().replace(/\.0$/, "")) + '</span><span class="tag"><i style="background:' + (off ? "#64748b" : (s ? s.color : "#14b8a6")) + '"></i>' + DOW[d.getDay()] + " " + d.getDate() + " " + MON[d.getMonth()] + '</span><a href="' + (sid ? "/schedules/" + encodeURIComponent(sid) : "/schedules") + '" aria-label="Open schedule">&#8942;</a></div>';
    }).join("") : '<div class="nonetx">No days match your search</div>';
  }

  /* ---------- Income ---------- */
  const IKEY = "wf-income-" + sc.id;
  let INC = { salary: DB_INC.salary || 0, late: DB_INC.late || 0, lateN: 0, other: DB_INC.other || 0, bonus: DB_INC.bonus || 0, cur: DB_INC.cur || "৳" }, IC = null;
  try {
    const v = JSON.parse(localStorage.getItem(IKEY));
    if (v && typeof v === "object") {
      INC = Object.assign(INC, v);
      if (DB_INC.salary > 0) INC.salary = DB_INC.salary;
      if (DB_INC.bonus > 0) INC.bonus = DB_INC.bonus;
      if (DB_INC.other > 0) INC.other = DB_INC.other;
      if (DB_INC.cur) INC.cur = DB_INC.cur;
    }
  } catch (e) {}
  const IN = { salary: "inSal", late: "inLate", lateN: "inLateN", other: "inOther", bonus: "inBonus" };
  const money = v => (INC.cur || "৳") + ((INC.cur || "").length > 1 ? " " : "") + v.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  function incCalc() {
    const a = anchorDate(), y = a.getFullYear(), m = a.getMonth(), n = new Date(y, m + 1, 0).getDate(), keys = [];
    for (let i = 1; i <= n; i++) keys.push(ymd(new Date(y, m, i)));
    const days = keys.map(dayAt), wd = days.filter(e => e.status === "working").length;
    const lateTotal = INC.late * INC.lateN, ded = lateTotal + INC.other;
    const net = Math.max(INC.salary - ded + INC.bonus, 0), rate = wd ? net / wd : 0;
    const today = ymd(a); let acc = 0, cum = [], day = [];
    days.forEach((e, i) => { const v = e.status === "working" ? rate : 0; day.push(v); acc += v; cum.push(acc); });
    const earned = keys.reduce((t, k, i) => t + (k <= today ? day[i] : 0), 0);
    let f = 1, earnedP = earned, label = MON[m] + " " + y;
    if (per === "week") {
      const wk = rangeKeys(), isW = k => dayAt(k).status === "working";
      f = wd ? wk.filter(isW).length / wd : 0;
      earnedP = rate * wk.filter(k => k <= today && isW(k)).length;
      label = "This week";
    } else if (per === "year") {
      f = 12; earnedP = net * m + earned; label = String(y);
    }
    return { keys, days, wd, ded, net, rate, day, cum, earned, today, label, f,
      netP: net * f, dedP: ded * f, salP: INC.salary * f, bonP: INC.bonus * f, earnedP };
  }
  function income(anim) {
    IC = incCalc(); const c = IC;
    const pct = c.net ? Math.min(c.earned / c.net * 100, 100) : 0, left = Math.max(c.net - c.earned, 0);
    $("dS").textContent = money(INC.salary); $("dD").textContent = (c.ded ? "-" : "") + money(c.ded); $("dD").classList.toggle("neg", c.ded > 0); $("dB").textContent = (INC.bonus ? "+" : "") + money(INC.bonus);
    $("netV").textContent = money(c.netP); $("sInc").textContent = money(c.netP);
    $("pdV").textContent = money(c.rate);
    $("dedV").textContent = "-" + money(c.ded); $("dedV").classList.toggle("neg", c.ded > 0);
    $("eE").textContent = money(c.earned); $("eL").textContent = money(left); $("eTag").textContent = MON[new Date(c.today.replace(/-/g, "/")).getMonth()] + " " + c.today.slice(0, 4);
    drawGauge("eSvg", "eV", pct, anim);
  }
  (function () {
    const CURS = [["৳", "BDT", "Bangladeshi Taka"], ["$", "USD", "US Dollar"], ["€", "EUR", "Euro"], ["£", "GBP", "British Pound"], ["₹", "INR", "Indian Rupee"], ["﷼", "SAR", "Saudi Riyal"], ["د.إ", "AED", "UAE Dirham"], ["RM", "MYR", "Malaysian Ringgit"], ["S$", "SGD", "Singapore Dollar"], ["¥", "JPY", "Japanese Yen"]];
    const dd = $("curDd"), btn = $("curBtn"), list = $("curList");
    if (!CURS.some(c => c[0] === INC.cur)) INC.cur = "৳";
    const CHK = '<svg class="ddk" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>';
    list.innerHTML = CURS.map(c => '<button type="button" class="ddi" role="option" data-c="' + c[0] + '"><span class="ddsym">' + c[0] + '</span><span class="ddt"><b>' + c[1] + "</b><small>" + c[2] + "</small></span>" + CHK + "</button>").join("");
    const mark = () => {
      const c = CURS.find(x => x[0] === INC.cur) || CURS[0];
      $("curSym").textContent = c[0]; $("curCode").textContent = c[1]; $("curName").textContent = c[2];
      list.querySelectorAll(".ddi").forEach(b => { const on = b.dataset.c === INC.cur; b.classList.toggle("on", on); b.setAttribute("aria-selected", on); });
    };
    const setOpen = o => { dd.classList.toggle("open", o); btn.setAttribute("aria-expanded", o); };
    window.closeCur = () => setOpen(false);
    mark();
    btn.addEventListener("click", () => setOpen(!dd.classList.contains("open")));
    list.addEventListener("click", e => {
      const b = e.target.closest(".ddi"); if (!b) return;
      INC.cur = b.dataset.c; mark(); setOpen(false);
      try { localStorage.setItem(IKEY, JSON.stringify(INC)); } catch (e) {}
      income();
    });
    document.addEventListener("mousedown", e => { if (!dd.contains(e.target)) setOpen(false); });
    document.addEventListener("keydown", e => { if (e.key === "Escape" && dd.classList.contains("open")) { setOpen(false); e.stopImmediatePropagation(); } });
    Object.keys(IN).forEach(k => {
      const el = $(IN[k]); el.value = INC[k] ? INC[k] : "";
      el.addEventListener("input", () => {
        INC[k] = Math.max(parseFloat(el.value) || 0, 0);
        try { localStorage.setItem(IKEY, JSON.stringify(INC)); } catch (e) {}
        income();
      });
    });
  })();

  /* ---------- render ---------- */
  function renderAll(anim) {
    C = ctx(); strip(anim); heat(anim); txs(); income(anim);
    [...document.querySelectorAll(".rv")].forEach((el, i) => first ? setTimeout(() => el.classList.add("in"), 80 + i * 70) : el.classList.add("in"));
    first = false;
  }

  /* ---------- events ---------- */
  $("seg").addEventListener("click", e => { const b = e.target.closest("[data-p]"); if (!b || b.dataset.p === per) return; per = b.dataset.p; $("seg").querySelectorAll("button").forEach(x => x.classList.toggle("on", x === b)); renderAll(true); });

  const ovl = $("incOvl");
  function incOpen() { closeMenu(); ovl.classList.add("show"); ovl.setAttribute("aria-hidden", "false"); setTimeout(() => $("inSal").focus(), 120); }
  function incClose() { if (window.closeCur) window.closeCur(); ovl.classList.remove("show"); ovl.setAttribute("aria-hidden", "true"); }
  $("idet").onclick = incOpen; $("idet").onkeydown = e => { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); incOpen(); } };
  if ($("incOpen")) $("incOpen").onclick = incOpen; $("incClose").onclick = incClose;
  $("incForm").addEventListener("submit", e => {
    e.preventDefault();
    Object.keys(IN).forEach(k => { INC[k] = Math.max(parseFloat($(IN[k]).value) || 0, 0); });
    let ok = true;
    try { localStorage.setItem(IKEY, JSON.stringify(INC)); if (localStorage.getItem(IKEY) !== JSON.stringify(INC)) ok = false; } catch (err) { ok = false; }
    try {
      const tok = document.querySelector('meta[name="csrf-token"]')?.content || "";
      fetch("/api/me/income", {
        method: "PUT", credentials: "same-origin",
        headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": tok, "X-Requested-With": "XMLHttpRequest" },
        body: JSON.stringify({ basic_salary: INC.salary, allowance: INC.bonus, deduction: INC.other })
      }).catch(() => {});
    } catch (err) {}
    income(); incClose();
    toast(ok ? "Income saved" : "Applied, but browser storage is blocked so it won\u2019t be kept after reload");
  });
  ovl.addEventListener("mousedown", e => { if (e.target === ovl) incClose(); });
  document.addEventListener("keydown", e => { if (e.key === "Escape") incClose(); });

  const menu = $("menu"); let menuFor = null;
  function closeMenu() { menu.classList.remove("show"); menuFor = null; }
  function openMenu(anchor, withSchedule) {
    if (menuFor === anchor) return closeMenu();
    menu.innerHTML = '<button type="button" role="menuitem" data-x="csv">Download CSV</button><button type="button" role="menuitem" data-x="xls">Download Excel</button>' + (withSchedule ? '<button type="button" role="menuitem" data-x="go">Open schedule</button>' : "");
    const r = anchor.getBoundingClientRect(); menuFor = anchor;
    menu.style.top = (r.bottom + 6) + "px"; menu.style.left = Math.max(8, Math.min(r.right - 180, innerWidth - 188)) + "px"; menu.classList.add("show");
  }
  menu.addEventListener("click", e => {
    const b = e.target.closest("[data-x]"); if (!b) return; const x = b.dataset.x;
    if (x === "go") location.href = $("bSched").href;
    else { const rows = rowsFor(C.keys); if (x === "csv") { exportCsv(rows); toast("CSV downloaded"); } else { exportXls(rows); toast("Excel file downloaded"); } }
    closeMenu();
  });
  $("bExport").onclick = () => { exportCsv(rowsFor(C.keys)); toast("CSV downloaded"); };
  $("bMore").onclick = e => openMenu(e.currentTarget, true);
  document.addEventListener("mousedown", e => { if (menuFor && !menu.contains(e.target) && !menuFor.contains(e.target)) closeMenu(); });
  document.addEventListener("keydown", e => { if (e.key === "Escape") closeMenu(); });
  addEventListener("scroll", closeMenu, true); addEventListener("resize", closeMenu);

  renderAll(true);

@endverbatim
    </script>
    @endpush
</x-layouts.app>