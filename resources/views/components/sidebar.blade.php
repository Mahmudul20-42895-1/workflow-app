@php
    $u = auth()->user();
    $name = $u->name ?? 'User';
    $role = $u->employeeProfile->job_title ?? 'Employee';
    $avatar = $u->avatar ?? null;
    $r = fn ($p) => request()->routeIs($p);
    $isShiftAll = $r('shifts.index') || $r('shifts.show') || $r('shifts.edit');
    $isShiftNew = $r('shifts.create');
    $isShiftGrp = $isShiftAll || $isShiftNew;
    $isDashGrp = $r('dashboard') || $r('schedules.*');
    $isSchedGrp = $r('calendar.*') || $isShiftGrp || $r('notes.*');

    // Single source of truth for both desktop sidebar and mobile Menu bottom sheet
    $navTree = [
        [
            'label' => 'Dashboard', 'icon' => '#i-dash', 'open' => $isDashGrp,
            'children' => [
                ['label' => 'Overview', 'href' => route('dashboard'), 'active' => $r('dashboard')],
                ['label' => 'Activity History', 'href' => route('schedules.index'), 'active' => $r('schedules.*')],
            ],
        ],
        [
            'label' => 'Tool', 'icon' => '#i-cal', 'open' => $isSchedGrp,
            'children' => [
                ['label' => 'Calendar', 'href' => route('calendar.index'), 'active' => $r('calendar.*')],
                [
                    'label' => 'Shift', 'open' => $isShiftGrp,
                    'children' => [
                        ['label' => 'All Shift', 'href' => route('shifts.index'), 'active' => $isShiftAll],
                        ['label' => 'Create Shift', 'href' => route('shifts.create'), 'active' => $isShiftNew],
                    ],
                ],
                ['label' => 'Note', 'href' => route('notes.index'), 'active' => $r('notes.*')],
            ],
        ],
        ['label' => 'Performance', 'icon' => '#i-chart', 'href' => route('reports.index'), 'active' => $r('reports.*')],
        ['label' => 'Settings', 'icon' => '#i-gear', 'href' => route('settings.schedule') . '#notifications', 'active' => $r('settings.*')],
        ['label' => 'Profile', 'icon' => '#i-user', 'href' => route('settings.schedule') . '#profile', 'active' => $r('profile.*')],
    ];
@endphp

<style>
/* ===== WorkFlow floating glass sidebar (scoped to .wfsb) ===== */
.wfsb,[data-theme=dark] .wfsb{--sb-glass:rgba(10,22,38,.6);--sb-text:#f1f5f9;--sb-mute:#9fb0c3;--sb-hover:rgba(255,255,255,.05);--sb-act-bg:rgba(20,184,166,.11);--sb-act-tx:#2dd4bf;--sb-line:rgba(255,255,255,.18);--sb-card:rgba(255,255,255,.08)}
[data-theme=light] .wfsb{--sb-glass:rgba(225,246,243,.75);--sb-text:#0b2a2a;--sb-mute:rgba(11,42,42,.7);--sb-hover:rgba(11,100,90,.06);--sb-act-bg:rgba(15,156,142,.14);--sb-act-tx:#0b5f56;--sb-line:rgba(11,42,42,.2);--sb-card:rgba(255,255,255,.4)}
.wfsb,.wfsb *,.wfsb *::before,.wfsb *::after{box-sizing:border-box;outline:none !important;-webkit-tap-highlight-color:transparent !important;user-select:none !important}
.wfsb a{text-decoration:none}
.wfsb{position:fixed;top:16px;left:16px;height:calc(100vh - 32px);width:260px;z-index:60;display:flex;flex-direction:column;padding:18px 14px;overflow:hidden;user-select:none;isolation:isolate;
  border-radius:28px;background:var(--sb-glass);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);
  border:1px solid rgba(255,255,255,.18);box-shadow:0 20px 50px rgba(0,0,0,.35);color:var(--sb-text);
  font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;
  transition:width .4s cubic-bezier(.22,1,.36,1),height .5s cubic-bezier(.22,1,.36,1)}
.wfsb.c{width:76px}
.wfsb.up{width:76px;height:76px}
.wfsb svg.i{width:19px;height:19px;stroke:currentColor;fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round;flex:none}
.wfsb .head{display:flex;align-items:center;gap:10px;padding:0 5px;margin-bottom:22px;min-height:40px}
.wfsb .logo{width:40px;height:40px;border-radius:12px;background:transparent;display:grid;place-items:center;flex:none;cursor:pointer;overflow:hidden;transition:transform .18s cubic-bezier(.22,1,.36,1)}
.wfsb .logo img{width:100%;height:100%;object-fit:contain;display:block}
.wfsb .logo:active{transform:scale(.92)}
.wfsb .brand{flex:1;font-weight:700;font-size:17px;white-space:nowrap;color:var(--sb-text);transition:opacity .2s .1s}
.wfsb.c .brand,.wfsb.up .brand{opacity:0;transition-delay:0s}
.wfsb nav{display:flex;flex-direction:column;gap:6px;position:relative;transition:opacity .3s ease,transform .45s cubic-bezier(.22,1,.36,1)}
.wfsb .it{position:relative}
.wfsb .row{display:flex;align-items:center;gap:12px;padding:11px 14px;border-radius:12px;overflow:hidden;color:var(--sb-text);font-size:14px;white-space:nowrap;cursor:pointer;user-select:none;-webkit-tap-highlight-color:transparent;
  transition:background-color .3s ease,color .3s ease,transform .18s cubic-bezier(.22,1,.36,1)}
.wfsb .row:hover,.wfsb .row:active{background:var(--sb-hover)}
.wfsb .row:active{transform:scale(.97)}
.wfsb .row.on,.wfsb .row.on:active{background:var(--sb-act-bg);color:var(--sb-act-tx)}
.wfsb .lb{flex:1;transition:opacity .2s .1s}
.wfsb .chev{width:15px;height:15px;transition:opacity .2s .1s,transform .3s ease}
.wfsb .it.open>.tog .chev,.wfsb .acct.open .chev{transform:rotate(180deg)}
.wfsb.c .lb,.wfsb.c .chev{opacity:0;transition-delay:0s}
.wfsb .sub{display:flex;flex-direction:column;gap:4px;margin:0 0 0 24px;padding-left:14px;border-left:1px solid var(--sb-line);max-height:0;opacity:0;overflow:hidden;
  transition:max-height .35s ease,opacity .25s,margin .35s}
.wfsb .it.open>.sub{max-height:260px;opacity:1;margin:4px 0 4px 24px}
.wfsb .sit.open>.sub{max-height:100px;margin:2px 0 2px 12px}
.wfsb.c .it.open .sub{max-height:0;opacity:0;margin:0 0 0 24px}
.wfsb .sub a{padding:8px 12px;border-radius:9px;font-size:13px;color:var(--sb-mute);cursor:pointer;user-select:none;-webkit-tap-highlight-color:transparent;
  transition:background-color .3s ease,color .3s ease,transform .18s cubic-bezier(.22,1,.36,1)}
.wfsb .sub a:hover,.wfsb .sub a:active{background:var(--sb-hover)}
.wfsb .sub a:active{transform:scale(.97)}
.wfsb .sub a.on,.wfsb .sub a.on:active{background:var(--sb-act-bg);color:var(--sb-act-tx)}
.wfsb .sub a.tog{display:flex;align-items:center;justify-content:space-between}
.wfsb .sub a.tog .chev{width:13px;height:13px}
.wfsb .acct{margin-top:auto;position:relative;width:228px;flex:none;transition:opacity .3s ease,transform .45s cubic-bezier(.22,1,.36,1)}
.wfsb .me{display:flex;align-items:center;gap:10px;padding:5px;border-radius:14px;overflow:hidden;cursor:pointer;user-select:none;-webkit-tap-highlight-color:transparent;
  transition:background-color .3s ease,transform .18s cubic-bezier(.22,1,.36,1)}
.wfsb .me:hover,.wfsb .me:active,.wfsb .acct.open .me{background:var(--sb-hover)}
.wfsb .me:active{transform:scale(.97)}
.wfsb .av{width:38px;height:38px;border-radius:50%;flex:none;overflow:hidden;display:grid;place-items:center;background:linear-gradient(135deg,#6366f1,#06b6d4);color:#fff;font-weight:700;font-size:15px}
.wfsb .av img{width:100%;height:100%;object-fit:cover}
.wfsb .who{flex:1;min-width:0;line-height:1.3;white-space:nowrap;transition:opacity .2s .1s}
.wfsb.c .who{opacity:0;transition-delay:0s}
.wfsb .who b{display:block;font-size:13px;overflow:hidden;text-overflow:ellipsis}
.wfsb .who small{display:block;font-size:11px;color:var(--sb-mute);overflow:hidden;text-overflow:ellipsis}
.wfsb .menu{position:absolute;left:0;right:0;bottom:calc(100% + 8px);padding:6px;border-radius:14px;background:var(--sb-card);border:1px solid var(--sb-line);
  opacity:0;transform:translateY(6px);pointer-events:none;transition:opacity .2s,transform .2s}
.wfsb .acct.open .menu{opacity:1;transform:none;pointer-events:auto}
.wfsb .menu button{display:flex;align-items:center;gap:10px;width:100%;padding:10px 12px;border:0;border-radius:10px;background:none;color:var(--sb-text);font:inherit;font-size:13px;cursor:pointer;
  transition:background-color .3s ease,transform .18s cubic-bezier(.22,1,.36,1)}
.wfsb .menu button:hover,.wfsb .menu button:active{background:var(--sb-hover)}
.wfsb .menu button:active{transform:scale(.97)}
.wfsb.up nav,.wfsb.up .acct{opacity:0;transform:translateY(-18px);pointer-events:none}

/* ===== Mobile App Shell (<= 767px or touch landscape): Top Header + Floating Pill Bottom Nav + Menu Sheet ===== */
.wf-mob-top, .wf-mob-nav, .wf-mob-fab, .wf-mob-menu-shade, .wf-mob-toast, .wf-mob-notif-shade { display: none; }
@media (max-width: 767px), (max-height: 500px) and (pointer: coarse) {
  .wfsb { display: none !important; }
  .wf-mob-top {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    position: relative; z-index: 85;
    padding: calc(20px + env(safe-area-inset-top, 0px)) calc(20px + env(safe-area-inset-right, 0px)) 18px calc(20px + env(safe-area-inset-left, 0px));
    width: 100%;
    background: transparent;
    border: 0;
    box-shadow: none;
  }
  .wf-mob-acts {
    display: flex; align-items: center; gap: 8px; flex: none; margin: 0;
    padding: 0; border-radius: 0; background: transparent; border: 0;
  }
  .wf-mob-ic {
    width: 44px; height: 44px; min-width: 44px; min-height: 44px;
    border-radius: 50%; border: 1px solid rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.06); color: #e2e8f0;
    backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
    display: inline-flex; align-items: center; justify-content: center;
    text-decoration: none; cursor: pointer; position: relative; padding: 0; touch-action: manipulation;
  }
  [data-theme=light] .wf-mob-ic {
    background: rgba(255,255,255,0.65);
    border-color: rgba(11,42,42,0.14);
    color: #0b2a2a;
  }
  .wf-mob-ic:disabled { opacity: 0.4; cursor: default; pointer-events: none; }
  .wf-mob-ic svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
  .wf-mob-badge { position: absolute; top: 5px; right: 5px; min-width: 15px; height: 15px; padding: 0 3px; border-radius: 999px; background: #ef4444; color: #fff; font-size: 9.5px; font-weight: 700; display: flex; align-items: center; justify-content: center; line-height: 1; border: 1.5px solid rgba(15,23,42,0.85); }
  .wf-mob-badge[hidden] { display: none !important; }
  .wf-mob-search-ov {
    position: absolute;
    left: calc(20px + env(safe-area-inset-left, 0px));
    right: calc(20px + env(safe-area-inset-right, 0px));
    top: calc(20px + env(safe-area-inset-top, 0px));
    height: 44px;
    display: flex; align-items: center; gap: 8px;
    background: #0a0f1a;
    z-index: 5;
  }
  .wf-mob-search-ov[hidden] { display: none !important; }
  .wf-mob-search-ov input {
    flex: 1; min-width: 0; height: 44px; border-radius: 22px;
    border: 1px solid rgba(255,255,255,.12); background: #181b1f; color: #e2e8f0;
    padding: 0 16px; font-size: 16px; outline: none;
  }
  /* Mobile Notification Slide-Down Toast */
  .wf-mob-toast {
    display: flex; align-items: center; gap: 12px;
    position: fixed;
    top: calc(12px + env(safe-area-inset-top, 0px));
    left: 16px; right: 16px; max-width: 460px; margin: 0 auto;
    padding: 12px 14px 15px; border-radius: 22px; overflow: hidden;
    background: rgba(24, 26, 32, 0.36);
    backdrop-filter: blur(24px) saturate(210%); -webkit-backdrop-filter: blur(24px) saturate(210%);
    border: 1px solid rgba(255, 255, 255, 0.20);
    box-shadow: 0 16px 38px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.16);
    color: #f1f5f9; z-index: 130; cursor: pointer;
    transform: translateY(calc(-100% - 32px)); opacity: 0; pointer-events: none;
    transition: transform 500ms cubic-bezier(.32, .72, 0, 1), opacity 500ms cubic-bezier(.32, .72, 0, 1);
  }
  .wf-mob-toast.show { transform: translateY(0); opacity: 1; pointer-events: auto; }
  .wf-mob-toast-ic { width: 38px; height: 38px; border-radius: 50%; background: rgba(20,184,166,0.16); color: #2dd4bf; display: inline-flex; align-items: center; justify-content: center; flex: none; }
  .wf-mob-toast-ic svg { width: 19px; height: 19px; stroke: currentColor; fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
  .wf-mob-toast-body { flex: 1; min-width: 0; }
  .wf-mob-toast-body b { display: block; font-size: 14px; font-weight: 700; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .wf-mob-toast-body span { display: block; font-size: 12.5px; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px; }
  .wf-mob-toast small { font-size: 11.5px; color: #94a3b8; flex: none; }
  .wf-mob-toast-bar { position: absolute; left: 0; bottom: 0; height: 3px; width: 100%; background: #14b8a6; transform-origin: left center; transform: scaleX(1); }
  .wf-mob-toast-bar.run { animation: wfToastBar 4s linear forwards; }
  @keyframes wfToastBar { from { transform: scaleX(1); } to { transform: scaleX(0); } }

  /* Mobile Notification Panel with Blurred Backdrop */
  .wf-mob-notif-shade {
    display: flex; position: fixed; inset: 0; z-index: 120;
    align-items: flex-start; justify-content: center;
    padding: calc(72px + env(safe-area-inset-top, 0px)) 16px 24px;
    background: rgba(5, 10, 20, 0.58);
    backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
    opacity: 0; pointer-events: none;
    transition: opacity 320ms cubic-bezier(.32, .72, 0, 1);
  }
  .wf-mob-notif-shade.open { opacity: 1; pointer-events: auto; }
  .wf-mob-notif-pop {
    width: 100%; max-width: 420px; max-height: 70vh; overflow-y: auto;
    border-radius: 22px; background: rgba(15, 22, 38, 0.96);
    border: 1px solid rgba(255,255,255,0.12);
    box-shadow: 0 24px 60px rgba(0,0,0,0.72);
    padding: 16px; color: #f1f5f9;
    transform: translateY(-10px) scale(0.98);
    transition: transform 320ms cubic-bezier(.32, .72, 0, 1);
  }
  .wf-mob-notif-shade.open .wf-mob-notif-pop { transform: none; }
  .wf-mob-notif-pop .wf-notif-hd button { color: #14b8a6; font-weight: 600; }
  .wf-mob-nitem { display: flex; align-items: center; gap: 12px; padding: 12px; border-radius: 16px; background: rgba(20,184,166,0.08); border: 1px solid rgba(255,255,255,0.06); margin-bottom: 10px; }
  .wf-mob-nitem:last-child { margin-bottom: 0; }
  .wf-mob-nic { width: 36px; height: 36px; border-radius: 50%; background: rgba(20,184,166,0.16); color: #2dd4bf; display: inline-flex; align-items: center; justify-content: center; flex: none; }
  .wf-mob-nic svg { width: 17px; height: 17px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
  .wf-mob-nb { flex: 1; min-width: 0; }
  .wf-mob-nb b { display: block; font-size: 13.5px; font-weight: 700; color: #fff; }
  .wf-mob-nb span { display: block; font-size: 12px; color: #94a3b8; margin-top: 2px; }
  /* Hide legacy mobile top menu button, drawer & old bottom nav (replaced by x-mobile-bottom-nav below 768px) */
  .wf-mob-top, .wf-mob-fab, .wf-mob-nav, .wf-mob-menu-shade { display: none !important; }
  .wf-mob-fab {
    position: fixed; left: 50%; bottom: calc(16px + env(safe-area-inset-bottom, 0px));
    transform: translateX(-50%) scale(1);
    width: 56px; height: 56px; border-radius: 50%;
    z-index: 81;
    display: flex; align-items: center; justify-content: center;
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.24) 0%, rgba(255, 255, 255, 0.08) 100%);
    backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(255, 255, 255, 0.36);
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.42), inset 0 1px 1px rgba(255, 255, 255, 0.48);
    color: #ffffff; cursor: pointer; touch-action: manipulation; padding: 0;
    opacity: 1;
    transition: transform .2s cubic-bezier(.16, 1, .3, 1), opacity .18s ease;
    will-change: transform, opacity;
  }
  .wf-mob-fab svg { width: 22px; height: 22px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
  .wf-mob-fab:active { transform: translateX(-50%) scale(.9); }
  .wf-mob-fab.is-hidden {
    transform: translateX(-50%) scale(.55);
    opacity: 0; pointer-events: none;
  }
  [data-theme=light] .wf-mob-fab {
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.85) 0%, rgba(255, 255, 255, 0.55) 100%);
    border-color: rgba(255, 255, 255, 0.92); color: #111418;
  }

  /* Expanded Floating Glass Bar (100% GPU transform/opacity — zero reflow) */
  .wf-mob-nav {
    display: flex; align-items: center; justify-content: space-between;
    position: fixed; left: 50%;
    bottom: calc(16px + env(safe-area-inset-bottom, 0px));
    width: 318px; max-width: calc(100vw - 24px);
    height: 58px; padding: 6px 10px;
    z-index: 80;
    border-radius: 999px;
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0.08) 100%);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(255, 255, 255, 0.34);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.42), inset 0 1px 1px rgba(255, 255, 255, 0.45);
    transform: translateX(-50%) scale(.72);
    opacity: 0; pointer-events: none;
    transition: transform .22s cubic-bezier(.16, 1, .3, 1), opacity .18s ease;
    will-change: transform, opacity;
  }
  .wf-mob-nav.is-open {
    transform: translateX(-50%) scale(1);
    opacity: 1; pointer-events: auto;
  }
  [data-theme=light] .wf-mob-nav {
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.82) 0%, rgba(255, 255, 255, 0.52) 100%);
    border-color: rgba(255, 255, 255, 0.9);
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.14), inset 0 1px 1px rgba(255, 255, 255, 0.92);
  }
  .wf-mob-nav a {
    flex: none; width: 42px; height: 42px; min-height: 42px; border-radius: 50%;
    border: 0; background: transparent;
    display: flex; align-items: center; justify-content: center;
    color: rgba(255, 255, 255, 0.84); text-decoration: none; cursor: pointer;
    touch-action: manipulation; padding: 0; margin: 0;
    transition: transform .15s ease, background .18s ease, color .18s ease;
  }
  [data-theme=light] .wf-mob-nav a { color: #475569; }
  .wf-mob-nav a span { display: none !important; }
  .wf-mob-nav a:active, .wf-mob-nav button:active { transform: scale(.88) !important; }
  .wf-mob-nav a.on {
    background: linear-gradient(135deg, #f5c816 0%, #fde047 100%);
    box-shadow: 0 4px 14px -2px rgba(245, 200, 22, 0.55);
    color: #111418;
  }
  .wf-mob-nav .wf-mob-nav-toggle {
    flex: none; width: 36px; height: 36px; min-height: 36px; border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: rgba(255, 255, 255, 0.16);
    color: rgba(255, 255, 255, 0.92);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; touch-action: manipulation; padding: 0;
    transition: transform .15s ease, background .18s ease;
  }
  .wf-mob-nav .wf-mob-nav-toggle svg { width: 17px; height: 17px; }
  .wf-mob-nav svg { width: 21px; height: 21px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex: none; }
  .wf-mob-nav a.wf-mob-home { justify-content: center; }
  .wf-mob-nav a.wf-mob-home svg {
    box-sizing: border-box;
    width: 21px; height: 21px; padding: 0;
    border-radius: 0;
    background: transparent; color: currentColor;
    border: 0;
    box-shadow: none;
    margin-top: 0;
  }

  /* Mobile Left Slide-in Menu Panel */
  .wf-mob-menu-shade {
    display: flex; position: fixed; inset: 0; z-index: 110;
    align-items: stretch; justify-content: flex-start;
    background: rgba(5, 10, 20, 0.55);
    backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
    opacity: 0; pointer-events: none;
    transition: opacity 450ms cubic-bezier(.32, .72, 0, 1);
  }
  .wf-mob-menu-shade.open { opacity: 1; pointer-events: auto; }
  .wf-mob-menu-sheet {
    width: 82%; max-width: 310px; height: 100%;
    display: flex; flex-direction: column;
    background: rgba(11, 17, 27, 0.90);
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
    border-right: 1px solid rgba(255,255,255,0.12);
    padding: calc(18px + env(safe-area-inset-top, 0px)) 14px calc(16px + env(safe-area-inset-bottom, 0px));
    color: #f1f5f9;
    transform: translateX(-100%);
    transition: transform 340ms cubic-bezier(.32, .72, 0, 1);
  }
  .wf-mob-menu-scroll { flex: 1; overflow-y: auto; padding: 6px 0 12px; }
  [data-theme=light] .wf-mob-menu-sheet {
    background: rgba(240, 248, 247, 0.96);
    border-right-color: rgba(11, 42, 42, 0.12);
    color: #0b2a2a;
  }
  .wf-mob-menu-shade.open .wf-mob-menu-sheet { transform: translateX(0); }
  .wf-mob-menu-top { display: flex; justify-content: space-between; align-items: center; padding: 0 6px 16px; }
  .wf-mob-brand { display: flex; align-items: center; gap: 10px; font-size: 19px; font-weight: 700; letter-spacing: -.01em; color: #fff; }
  [data-theme=light] .wf-mob-brand { color: #0b2a2a; }
  .wf-mob-brand img { width: 32px; height: 32px; object-fit: contain; }
  .wf-mob-menu-top button { width: 34px; height: 34px; border: 0; background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.75); font-size: 20px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; }
  .wf-mob-mi {
    display: flex; align-items: center; gap: 12px; width: 100%; min-height: 44px; padding: 0 12px;
    border-radius: 12px; text-align: left; border: 0; background: transparent; color: rgba(241,245,249,0.88);
    font-size: 14.5px; font-weight: 500; text-decoration: none; cursor: pointer;
    transition: background .18s ease, color .18s ease;
  }
  .wf-mob-mi.on {
    background: linear-gradient(90deg, rgba(20, 184, 166, 0.22) 0%, rgba(20, 184, 166, 0.08) 100%) !important;
    color: #2dd4bf !important;
    font-weight: 600;
  }
  .wf-mob-mi span { flex: 1; }
  .wf-mob-mi svg { width: 19px; height: 19px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; flex: none; }
  .wf-mob-mi .chev { width: 15px; height: 15px; opacity: .7; transition: transform 280ms cubic-bezier(.32, .72, 0, 1); }
  .wf-mob-mi.shut .chev { transform: rotate(-90deg); }
  .wf-mob-msub {
    margin: 2px 0 6px 21px;
    padding-left: 14px;
    border-left: 1px solid rgba(255, 255, 255, 0.14);
  }
  .wf-mob-msub .wf-mob-mi { min-height: 40px; font-size: 14px; color: rgba(203, 213, 225, 0.85); }
  .wf-mob-menu-foot { padding-top: 10px; flex: none; }
  .wf-mob-act-card {
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.04);
    padding: 4px 6px;
    margin-bottom: 10px;
  }
  .wf-mob-act-card button {
    display: flex; align-items: center; gap: 12px; width: 100%; height: 42px; padding: 0 10px;
    border: 0; background: transparent; color: #f1f5f9; font-size: 14px; font-weight: 500; cursor: pointer; border-radius: 10px;
  }
  .wf-mob-act-card svg { width: 18px; height: 18px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
  .wf-mob-me {
    display: flex; align-items: center; gap: 12px; padding: 10px 12px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.10);
    text-decoration: none; color: inherit;
  }
  .wf-mob-me .av {
    width: 38px; height: 38px; border-radius: 50%; flex: none;
    background: linear-gradient(135deg, #3b82f6 0%, #06b6d4 100%);
    color: #fff; font-weight: 700; font-size: 15px;
    display: flex; align-items: center; justify-content: center; overflow: hidden;
  }
  .wf-mob-me .av img { width: 100%; height: 100%; object-fit: cover; }
  .wf-mob-me .who { flex: 1; min-width: 0; }
  .wf-mob-me .who b { display: block; font-size: 14px; font-weight: 700; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .wf-mob-me .who small { display: block; font-size: 12px; color: #94a3b8; }
  .wf-mob-me svg { width: 15px; height: 15px; stroke: #94a3b8; fill: none; stroke-width: 2; }
    margin-left: 22px; border-left: 1px solid rgba(255,255,255,.14); padding-left: 14px;
    max-height: 400px; opacity: 1; overflow: hidden;
    transition: max-height 380ms cubic-bezier(.32, .72, 0, 1), opacity 380ms cubic-bezier(.32, .72, 0, 1);
  }
  .wf-mob-msub.shut { max-height: 0; opacity: 0; }
  .wf-mob-msub .wf-mob-mi { color: #9aa6b8; font-size: 14px; }
  [data-theme=light] .wf-mob-msub .wf-mob-mi { color: rgba(11,42,42,.72); }
  .wf-mob-mi.on { background: rgba(20,184,166,.18); color: #2dd4bf; }
  @media (prefers-reduced-motion: reduce) {
    .wf-mob-menu-shade, .wf-mob-menu-sheet, .wf-mob-msub, .wf-mob-mi .chev { transition: none !important; }
  }
}
</style>

<svg width="0" height="0" style="position:absolute"><defs>
<symbol id="i-spark" viewBox="0 0 24 24"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8zM19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8z"/></symbol>
<symbol id="i-power" viewBox="0 0 24 24"><path d="M12 3v8" stroke-width="2.4"/><path d="M16.95 6.05a7.5 7.5 0 1 1-9.9 0" stroke-width="2.4"/></symbol>
<symbol id="i-dash" viewBox="0 0 24 24"><rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/></symbol>
<symbol id="i-cal" viewBox="0 0 24 24"><rect x="4" y="6" width="16" height="14" rx="2"/><path d="M8 3v4M16 3v4M4 11h16"/></symbol>
<symbol id="i-chart" viewBox="0 0 24 24"><path d="M6 20V10M12 20V5M18 20v-7"/></symbol>
<symbol id="i-gear" viewBox="0 0 24 24"><path d="M9.88 4.08L10.37 1.73L13.63 1.73L14.12 4.08L16.10 4.90L18.11 3.59L20.41 5.89L19.10 7.90L19.92 9.88L22.27 10.37L22.27 13.63L19.92 14.12L19.10 16.10L20.41 18.11L18.11 20.41L16.10 19.10L14.12 19.92L13.63 22.27L10.37 22.27L9.88 19.92L7.90 19.10L5.89 20.41L3.59 18.11L4.90 16.10L4.08 14.12L1.73 13.63L1.73 10.37L4.08 9.88L4.90 7.90L3.59 5.89L5.89 3.59L7.90 4.90Z"/><circle cx="12" cy="12" r="3.4"/></symbol>
<symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/></symbol>
<symbol id="i-chev" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>
<symbol id="i-out" viewBox="0 0 24 24"><path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/></symbol>
<symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></symbol>
</defs></svg>

<aside class="wfsb c" id="wfsb" role="navigation" aria-label="Main navigation">
  <div class="head">
    <div class="logo" id="sbLogo" role="button" aria-label="Toggle menu"><img src="{{ asset('images/workflow-logo.png') }}" alt="WorkFlow"></div>
    <div class="brand">WorkFlow</div>
  </div>

  <nav>
    <div class="it {{ $isDashGrp ? 'open' : '' }}"><div class="row tog"><svg class="i"><use href="#i-dash"/></svg><span class="lb">Dashboard</span><svg class="i chev"><use href="#i-chev"/></svg></div>
      <div class="sub">
        <a href="{{ route('dashboard') }}" class="{{ $r('dashboard') ? 'on' : '' }}">Overview</a>
        <a href="{{ route('schedules.index') }}" class="{{ $r('schedules.*') ? 'on' : '' }}">Activity History</a>
      </div>
    </div>

    <div class="it {{ $isSchedGrp ? 'open' : '' }}"><div class="row tog"><svg class="i"><use href="#i-cal"/></svg><span class="lb">Tool</span><svg class="i chev"><use href="#i-chev"/></svg></div>
      <div class="sub">
        <a href="{{ route('calendar.index') }}" class="{{ $r('calendar.*') ? 'on' : '' }}">Calendar</a>
        <div class="it sit {{ $isShiftGrp ? 'open' : '' }}"><a class="tog">Shift<svg class="i chev"><use href="#i-chev"/></svg></a>
          <div class="sub">
            <a href="{{ route('shifts.index') }}" class="{{ $isShiftAll ? 'on' : '' }}">All Shift</a>
            <a href="{{ route('shifts.create') }}" class="{{ $isShiftNew ? 'on' : '' }}">Create Shift</a>
          </div>
        </div>
        <a href="{{ route('notes.index') }}" class="{{ $r('notes.*') ? 'on' : '' }}">Note</a>
      </div>
    </div>

    <div class="it"><a href="{{ route('reports.index') }}" class="row leaf {{ $r('reports.*') ? 'on' : '' }}"><svg class="i"><use href="#i-chart"/></svg><span class="lb">Performance</span></a></div>
    <div class="it"><a href="{{ route('settings.schedule') }}#notifications" class="row leaf {{ $r('settings.*') ? 'on' : '' }}"><svg class="i"><use href="#i-gear"/></svg><span class="lb">Settings</span></a></div>
    <div class="it"><a href="{{ route('settings.schedule') }}#profile" class="row leaf {{ $r('profile.*') ? 'on' : '' }}"><svg class="i"><use href="#i-user"/></svg><span class="lb">Profile</span></a></div>
  </nav>

  <div class="acct" id="sbAcct">
    <div class="menu">
      <button type="button" id="sbTheme"><svg class="i" style="width:17px;height:17px"><use href="#i-sun"/></svg><span id="sbThemeLb">Light mode</span></button>
      <form action="{{ route('logout') }}" method="POST">@csrf
        <button type="submit" id="sbLogout"><svg class="i" style="width:17px;height:17px"><use href="#i-out"/></svg>Log out</button>
      </form>
    </div>
    <div class="me" id="sbMe">
      <div class="av">@if($avatar)<img src="{{ $avatar }}" alt="">@else{{ strtoupper(mb_substr($name, 0, 1)) }}@endif</div>
      <div class="who"><b>{{ $name }}</b><small>{{ $role }}</small></div>
      <svg class="i chev"><use href="#i-chev"/></svg>
    </div>
  </div>
</aside>

<!-- Mobile Bottom Nav (<= 767px): Fast GPU-Accelerated Floating Glass FAB + Bar -->
<button type="button" class="wf-mob-fab" id="wfMobNavFab" aria-expanded="false" aria-label="Open navigation">
  <svg viewBox="0 0 24 24"><path d="M4 11l8-7 8 7v9h-5v-6H9v6H4z"/></svg>
</button>
<nav class="wf-mob-nav" id="wfMobNav" aria-label="Mobile navigation">
  <a href="{{ route('calendar.index') }}" class="{{ $r('calendar.*') ? 'on' : '' }}"><svg><use href="#i-cal"/></svg><span>Calendar</span></a>
  <a href="{{ route('reports.index') }}" class="{{ $r('reports.*') ? 'on' : '' }}"><svg><use href="#i-chart"/></svg><span>Performance</span></a>
  <a href="{{ route('dashboard') }}" class="wf-mob-home {{ $r('dashboard') ? 'on' : '' }}"><svg viewBox="0 0 24 24"><path d="M4 11l8-7 8 7v9h-5v-6H9v6H4z"/></svg><span>Home</span></a>
  <a href="{{ route('notes.index') }}" class="{{ $r('notes.*') ? 'on' : '' }}"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg><span>Note</span></a>
  <a href="{{ route('schedules.index') }}" class="{{ $r('schedules.*') ? 'on' : '' }}"><svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l3 2"/></svg><span>History</span></a>
  <button type="button" class="wf-mob-nav-toggle" id="wfMobNavToggle" aria-label="Close navigation">
    <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
  </button>
</nav>
<script>
(function(){
  const fab = document.getElementById('wfMobNavFab');
  const shade = document.getElementById('wfMobMenuShade');
  if (!fab || !shade) return;
  fab.addEventListener('click', (e) => {
    e.stopPropagation();
    const isOpen = shade.classList.toggle('open');
    shade.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    fab.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  });
})();
</script>

<!-- Mobile Left Slide-in Menu Panel (matches WorkFlow desktop sidebar) -->
<div class="wf-mob-menu-shade" id="wfMobMenuShade" aria-hidden="true">
  <div class="wf-mob-menu-sheet" role="dialog" aria-label="Menu">
    <div class="wf-mob-menu-top">
      <div class="wf-mob-brand">
        <img src="{{ asset('images/workflow-logo.png') }}" alt="WorkFlow">
        <span>WorkFlow</span>
      </div>
      <button type="button" id="wfMobMenuClose" aria-label="Close">&times;</button>
    </div>
    <div class="wf-mob-menu-scroll">
      @foreach($navTree as $item)
        @if(!empty($item['children']))
          <button type="button" class="wf-mob-mi" data-mob-grp><svg><use href="{{ $item['icon'] }}"/></svg><span>{{ $item['label'] }}</span><svg class="chev"><use href="#i-chev"/></svg></button>
          <div class="wf-mob-msub">
            @foreach($item['children'] as $child)
              @if(!empty($child['children']))
                <button type="button" class="wf-mob-mi" data-mob-grp><span>{{ $child['label'] }}</span><svg class="chev"><use href="#i-chev"/></svg></button>
                <div class="wf-mob-msub">
                  @foreach($child['children'] as $sub)
                    <a href="{{ $sub['href'] }}" class="wf-mob-mi {{ !empty($sub['active']) ? 'on' : '' }}"><span>{{ $sub['label'] }}</span></a>
                  @endforeach
                </div>
              @else
                <a href="{{ $child['href'] }}" class="wf-mob-mi {{ !empty($child['active']) ? 'on' : '' }}"><span>{{ $child['label'] }}</span></a>
              @endif
            @endforeach
          </div>
        @else
          <a href="{{ $item['href'] }}" class="wf-mob-mi {{ !empty($item['active']) ? 'on' : '' }}"><svg><use href="{{ $item['icon'] }}"/></svg><span>{{ $item['label'] }}</span></a>
        @endif
      @endforeach
    </div>
    <div class="wf-mob-menu-foot">
      <div class="wf-mob-act-card">
        <button type="button" onclick="document.getElementById('sbTheme')?.click()"><svg><use href="#i-sun"/></svg><span>Light mode</span></button>
        <form action="{{ route('logout') }}" method="POST">@csrf
          <button type="submit"><svg><use href="#i-out"/></svg><span>Log out</span></button>
        </form>
      </div>
      <a href="{{ route('settings.schedule') }}#profile" class="wf-mob-me">
        <div class="av">@if($avatar)<img src="{{ $avatar }}" alt="">@else{{ strtoupper(mb_substr($name, 0, 1)) }}@endif</div>
        <div class="who"><b>{{ $name }}</b><small>{{ $role }}</small></div>
        <svg viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg>
      </a>
    </div>
  </div>
</div>

<script>
(function(){
  var sb=document.getElementById('wfsb'), acct=document.getElementById('sbAcct'), timer;
  var isMob=function(){return window.innerWidth<=768};
  function syncMob(){if(isMob()){sb.classList.add('up','c')}else{sb.classList.remove('up');sb.classList.add('c')}}
  syncMob();
  window.addEventListener('resize',syncMob);

  sb.addEventListener('mouseenter',function(){if(isMob())return;clearTimeout(timer);if(!sb.classList.contains('up'))sb.classList.remove('c')});
  sb.addEventListener('mouseleave',function(){if(isMob())return;clearTimeout(timer);timer=setTimeout(function(){sb.classList.add('c');acct.classList.remove('open')},150)});

  document.getElementById('sbLogo').onclick=function(e){
    e.stopPropagation();
    var up=sb.classList.toggle('up');
    if(up){sb.classList.add('c');acct.classList.remove('open')}
    else if(isMob()||sb.matches(':hover')){sb.classList.remove('c')}
  };
  document.addEventListener('click',function(e){if(isMob()&&!sb.contains(e.target)&&!sb.classList.contains('up')){sb.classList.add('up','c');acct.classList.remove('open')}});

  sb.querySelectorAll('.tog').forEach(function(g){g.onclick=function(e){e.stopPropagation();g.parentNode.classList.toggle('open')}});

  document.getElementById('sbMe').onclick=function(e){e.stopPropagation();acct.classList.toggle('open')};
  document.addEventListener('click',function(){acct.classList.remove('open')});

  /* theme (stored in localStorage, applied as data-theme on <body>) */
  var lb=document.getElementById('sbThemeLb');
  function paint(){lb.textContent=document.body.getAttribute('data-theme')==='light'?'Dark mode':'Light mode'}
  document.getElementById('sbTheme').onclick=function(){
    var t=document.body.getAttribute('data-theme')==='light'?'dark':'light';
    document.body.setAttribute('data-theme',t);
    try{localStorage.setItem('wf-theme',t)}catch(e){}
    paint();
  };
  paint();

  /* Mobile Left Slide-in Menu Panel toggle */
  var mShade=document.getElementById('wfMobMenuShade'), mClose=document.getElementById('wfMobMenuClose');
  function openMobMenu(){if(mShade){mShade.classList.add('open');mShade.setAttribute('aria-hidden','false')}}
  function closeMobMenu(){if(mShade){mShade.classList.remove('open');mShade.setAttribute('aria-hidden','true')}}
  window.wfOpenMobMenu=openMobMenu;
  window.wfCloseMobMenu=closeMobMenu;
  if(mShade){
    if(mClose) mClose.onclick=closeMobMenu;
    mShade.onclick=function(e){if(e.target===mShade)closeMobMenu()};
    document.addEventListener('keydown',function(e){if(e.key==='Escape'&&mShade.classList.contains('open'))closeMobMenu()});
    mShade.querySelectorAll('[data-mob-grp]').forEach(function(btn){
      btn.onclick=function(){
        btn.classList.toggle('shut');
        if(btn.nextElementSibling) btn.nextElementSibling.classList.toggle('shut');
      };
    });
  }
})();
</script>

