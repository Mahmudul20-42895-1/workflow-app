<x-layouts.app>
    <x-slot:title>Calendar Planner</x-slot:title>
    <x-slot:header>Calendar Planner</x-slot:header>

    @push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>

:root {
    --bg: #0C121C; --p: #141e2e; --p2: #0f1724; --ln: rgba(255,255,255,.09);
    --ink: #f1f5f9; --dim: #94a3b8; --acc: #14b8a6; --accl: rgba(20,184,166,.18);
  }
  .card { border: 1px solid rgba(255,255,255,.08); box-shadow: 0 10px 30px rgba(0,0,0,.4); }
  .tb { background: #141e2e; border: 1px solid rgba(255,255,255,.08); }
  .grid { background: #141e2e; border: 1px solid rgba(255,255,255,.08); }
  .sel { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); color: #fff; }
  .pbtn { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); color: #fff; }
  .pbtn:hover { background: rgba(255,255,255,.12); }
  .dn, .h-col, .col { border-color: rgba(255,255,255,.08); }
  .col:not(:last-child) { border-right: 1px solid rgba(255,255,255,.08); }
  .gh { border-bottom: 1px solid rgba(255,255,255,.05); }
  .slot { border-bottom: 1px solid rgba(255,255,255,.04); }
  .mcell { border-color: rgba(255,255,255,.08); }
  .mcell.other { background: rgba(0,0,0,.2); }
  .pop { background: #141e2e; border: 1px solid rgba(255,255,255,.12); color: #fff; box-shadow: 0 20px 50px rgba(0,0,0,.7); }
  .pop input, .pop select, .pop textarea { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); color: #fff; }
  .pop input:focus, .pop select:focus, .pop textarea:focus { border-color: #14b8a6; }
  .dpop, .cpop { background: #141e2e; border: 1px solid rgba(255,255,255,.12); color: #fff; box-shadow: 0 20px 50px rgba(0,0,0,.7); }
  .cpop input { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); color: #fff; }
  .ti { border-bottom: 1px solid rgba(255,255,255,.06); }
  .tinp { background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1); color: #fff; }
  .tinp:focus { border-color: #14b8a6; }
*{box-sizing:border-box}
.calendar-page-wrapper { font: 13px/1.4 "Manrope", system-ui, sans-serif; color: var(--ink); width: 100%; min-height: 100%; }
button,input,textarea,select{font:inherit;color:inherit}
button{cursor:pointer}
:focus-visible{outline:2px solid var(--acc);outline-offset:2px}
.calendar-page-wrapper .cal-app { display: grid; grid-template-columns: 1fr 280px; gap: 18px; min-height: calc(100vh - 120px); }
.side{order:2;display:flex;flex-direction:column;gap:14px;overflow:auto;min-width:0;padding:2px}
.card{background:var(--p);border-radius:18px;padding:16px;box-shadow:0 1px 2px rgba(20,24,40,.04)}
.cr{background:var(--acc);color:#fff;border:0;border-radius:10px;padding:11px;font-weight:600;font-size:14px;flex:none}
.cr:hover{background:#5254b3}
.ttl2{font-size:15px;font-weight:700;margin:0 0 8px}
.mh{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px}
.mh b{font-size:15px;font-weight:700}
.mh button{width:26px;height:26px;border-radius:50%;border:0;background:none;font-size:16px;color:var(--ink)}
.mh button:hover{background:var(--p2)}
.mini,.mw{display:grid;grid-template-columns:repeat(7,1fr);row-gap:2px;text-align:center}
.mini .w{color:var(--dim);font-size:11px;padding:4px 0}
.mini button{border:0;background:none;height:30px;border-radius:8px;color:var(--ink);font-size:12px}
.mini .o{color:#b3b8c6}
.mini .r{background:var(--accl);border-radius:0}
.mini .a,.mini .z{background:var(--acc);color:#fff;font-weight:700;border-radius:8px}
.mini .t:not(.a):not(.z){color:var(--acc);font-weight:700}
.cl{display:flex;gap:12px;align-items:center;padding:7px 0;font-size:13.5px;cursor:pointer}
.cl input{accent-color:var(--acc);width:16px;height:16px;margin:0}
.cl .nm{flex:1}
.cl .rm{border:0;background:none;color:var(--dim);font-size:16px;line-height:1;width:22px;height:22px;border-radius:50%;opacity:0}
.cl:hover .rm,.cl .rm:focus-visible{opacity:1}.cl .rm:hover{background:var(--p2);color:#c0392b}
.cl i.dot{width:10px;height:10px;border-radius:50%;background:var(--c);flex:none}
.addc{margin-top:8px;width:100%;border:1px dashed var(--acc);background:var(--accl);color:var(--acc);border-radius:10px;padding:9px;font-weight:600}
.addc:hover{background:#dcdcf3}
.acf{margin-top:4px;padding:12px;background:var(--p2);border-radius:12px;display:flex;flex-direction:column;gap:10px}
.cb{z-index:140}
.db{z-index:140}
.dpop{position:fixed;z-index:150;left:50%;top:50%;transform:translate(-50%,-50%);width:min(340px,calc(100vw - 24px));background:#141e2e;color:#fff;border:1px solid rgba(255,255,255,.15);border-radius:24px;padding:24px 24px 20px;text-align:center;box-shadow:0 30px 80px rgba(0,0,0,.85);animation:dpin .3s cubic-bezier(.2,.8,.2,1)}
@keyframes dpin{from{opacity:0;transform:translate(-50%,-45%) scale(.95)}to{opacity:1;transform:translate(-50%,-50%) scale(1)}}
.dpop[hidden]{display:none}
.back.db{backdrop-filter:blur(5px);animation:dfade .3s ease}
@keyframes dfade{from{opacity:0}to{opacity:1}}
.dpop b{font-size:18px;font-weight:700;display:block;letter-spacing:-.01em;color:#fff;margin-bottom:20px}
.dpop p{margin:0;color:var(--dim);font-size:13.5px;line-height:1.55;overflow-wrap:anywhere}
.dpop p:empty{display:none}
.dbt{display:flex;gap:10px}
.dbt button{flex:1;border:1px solid var(--ln);background:rgba(255,255,255,.06);border-radius:999px;padding:12px;font-weight:700;font-size:14px;color:var(--ink);transition:background .25s,transform .15s,border-color .25s}
.dbt button:active{transform:scale(.96)}
.dbt button:hover{background:var(--p2)}
.dbt .yes{background:#dc2626;border-color:#dc2626;color:#fff}
.dbt .yes:hover{background:#b91c1c;border-color:#b91c1c}
.cpop{position:fixed;z-index:150;left:50%;top:clamp(40px, 12vh, 100px);transform:translateX(-50%);width:min(300px,calc(100vw - 24px));max-height:calc(100vh - 24px);overflow:auto;scrollbar-width:none;-ms-overflow-style:none;background:#141e2e;border:1px solid rgba(255,255,255,.15);border-radius:20px;padding:18px;box-shadow:0 30px 80px rgba(0,0,0,.85);display:flex;flex-direction:column;gap:14px}
.cpop::-webkit-scrollbar{display:none;width:0;height:0}
.cpop[hidden]{display:none}
.cph{display:flex;align-items:center;justify-content:space-between}
.cph b{font-size:17px}
.cph .px{position:static}
.cpop #an{width:100%;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:10px;padding:10px 12px;color:var(--ink)}
.cpop #an:focus{outline:0;border-color:var(--acc)}
.wheel{position:relative;width:200px;height:200px;margin:0 auto;touch-action:none;cursor:crosshair}
.wheel canvas{width:200px;height:200px;border-radius:50%;box-shadow:0 0 0 1px var(--ln),0 6px 18px rgba(0,0,0,.4)}
.wheel i{position:absolute;width:22px;height:22px;margin:-11px 0 0 -11px;border-radius:50%;border:3px solid #fff;box-shadow:0 0 0 1px rgba(0,0,0,.25),0 2px 6px rgba(0,0,0,.3);pointer-events:none}
.bright{display:flex;align-items:center;gap:10px;font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--dim)}
.bright input{flex:1;height:8px;border-radius:99px;-webkit-appearance:none;appearance:none;background:var(--bg-g,linear-gradient(90deg,#000,#fff));outline:0}
.bright input::-webkit-slider-thumb{-webkit-appearance:none;width:20px;height:20px;border-radius:50%;background:#fff;border:2px solid var(--acc);box-shadow:0 1px 4px rgba(0,0,0,.3)}
.bright input::-moz-range-thumb{width:16px;height:16px;border-radius:50%;background:#fff;border:2px solid var(--acc)}
.prev{display:flex;align-items:center;justify-content:space-between;gap:8px}
.pill{padding:6px 14px;border-radius:99px;font-weight:700;font-size:13px;max-width:190px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.prev code{font-size:12px;color:var(--dim)}
#aerr{color:#f87171;font-size:12px}
.ar{display:flex;gap:8px;justify-content:flex-end}
.ar button{border:1px solid var(--ln);background:rgba(255,255,255,.06);border-radius:8px;padding:7px 14px;font-weight:600;color:var(--ink)}
.ar .ok{background:var(--acc);color:#fff;border-color:var(--acc)}
.up{display:grid;grid-template-columns:10px 1fr auto;gap:10px;align-items:start;padding:8px 0}
.up i{width:8px;height:8px;border-radius:50%;background:var(--c);margin-top:6px}
.up b{display:block;font-size:13px;font-weight:700;cursor:pointer;line-height:1.3}
.up small{color:var(--dim);font-size:11.5px;font-variant-numeric:tabular-nums}
.up input{accent-color:var(--acc);width:16px;height:16px;margin:2px 0 0}
.up.dn b{text-decoration:line-through;opacity:.5}
.sub{color:var(--dim);font-size:13px}
.main{background:var(--p);border-radius:20px;display:flex;flex-direction:column;min-width:0;overflow:hidden;box-shadow:0 1px 2px rgba(20,24,40,.04)}
.tb{display:flex;align-items:center;gap:12px;padding:14px 20px}
.sel{border:1px solid var(--ln);background:var(--p);border-radius:8px;padding:7px 10px;font-weight:600;font-size:12.5px}
.nav{flex:1;display:flex;justify-content:center;align-items:center;gap:14px}
.nav h1{font-size:15px;font-weight:700;margin:0;min-width:190px;text-align:center}
.nav button{border:0;background:none;width:28px;height:28px;border-radius:50%;font-size:18px}
.nav button:hover{background:var(--p2)}
.b{background:var(--p);border:1px solid var(--ln);border-radius:8px;padding:7px 14px;font-weight:600;font-size:12.5px}
.b:hover{background:var(--p2)}
.sbox{display:flex;align-items:center;gap:10px;width:240px;height:38px;padding:0 10px 0 14px;border:1px solid var(--ln);background:var(--p2);border-radius:999px;cursor:text;transition:width .3s,border-color .2s,box-shadow .2s,background .2s}
.sbox:hover{border-color:#cfd3de}
.sbox:focus-within{width:300px;background:#141e2e;border-color:var(--acc);box-shadow:0 0 0 3px var(--accl)}
.sbox svg{width:16px;height:16px;flex:none;color:var(--dim);transition:color .2s}
.sbox:focus-within svg{color:var(--acc)}
.sbox input{flex:1;min-width:0;border:0;background:none;outline:0;padding:0;font-size:13px;color:#fff}
.sbox input::placeholder{color:var(--dim)}
.sbox kbd{font:600 11px/1.3 Manrope,system-ui,sans-serif;color:var(--dim);background:#1e293b;border:1px solid var(--ln);border-radius:6px;padding:2px 7px;transition:opacity .2s}
.sbox:focus-within kbd{opacity:0}
.view{flex:1;overflow:auto;position:relative;padding:0 16px 16px}
.heads,.cols{display:grid;grid-template-columns:64px repeat(var(--n),minmax(0,1fr))}
.heads{position:sticky;top:0;z-index:5;background:var(--p);padding-top:4px}
.hd{background:none;border:0;padding:8px 4px 10px;text-align:center;display:flex;flex-direction:column;align-items:center;gap:0}
.hd b{font-size:20px;font-weight:700;line-height:1.3}
.hd small{font-size:12px;color:var(--dim)}
.hd.t b,.hd.t small{color:var(--acc)}
.heads::before{content:"";position:absolute;left:-16px;top:0;bottom:0;width:16px;background:var(--p)}
.dh{display:flex;align-items:center;gap:20px;padding:12px 0 18px 64px;border-bottom:1px solid var(--ln)}
.dh .n{font-size:64px;font-weight:700;line-height:1;letter-spacing:-.03em}
.dh strong{display:block;font-size:24px;font-weight:700}
.dh strong em{font-style:normal;font-size:12px;font-weight:700;background:var(--acc);color:#fff;border-radius:99px;padding:3px 10px;vertical-align:middle;margin-left:6px}
.dh span{color:var(--dim);font-size:15px}
.dh.t .n{color:var(--acc)}
.dh .sum{margin-left:auto;display:flex;gap:8px;padding-right:4px}
.dh .sum i{font-style:normal;background:var(--accl);color:var(--acc);font-weight:600;font-size:13px;border-radius:99px;padding:7px 14px}
.day .hrs div{font-size:13px}
.day .ev{padding:10px 18px;border-left-width:5px;border-radius:0 10px 10px 0;margin:2px 0}
.day .ev b{font-size:17px}
.day .ev span{font-size:14px;margin-top:3px}
.day .ev p{margin:6px 0 0;font-size:13px;opacity:.85}
.day .ev.sm{padding:0 18px;gap:14px}
.day .ev.sm b{font-size:15px}
.hrs{position:relative;margin-top:0;height:calc(var(--H)*24)}
.hrs div{position:absolute;right:12px;transform:translateY(-50%);color:var(--dim);font-size:11px;font-variant-numeric:tabular-nums;white-space:nowrap}
.col{position:relative;height:calc(var(--H)*24);border-left:1px solid var(--ln);cursor:pointer;
 background-image:linear-gradient(var(--ln) 1px,transparent 1px);background-size:100% var(--H)}
.col:last-child{border-right:1px solid var(--ln)}
.col{border-bottom:1px solid var(--ln)}
.col.t{background-color:#161B26;border-left-color:rgba(20,184,166,.35)}
.view.day .col{background-color:#161B26}
.ev{position:absolute;background:color-mix(in srgb,var(--c) 22%,#141e2e);border:0;border-left:3px solid var(--c);border-radius:4px;padding:5px 8px;text-align:left;color:#f1f5f9;overflow:hidden;cursor:pointer;margin:0;z-index:1}
.ev:hover{background:color-mix(in srgb,var(--c) 35%,#141e2e)}
.ev b{display:block;font-size:12px;font-weight:700;line-height:1.25}
.ev span{display:block;font-size:11px;font-variant-numeric:tabular-nums;margin-top:2px;opacity:.9}
.ev.sm{display:flex;gap:8px;align-items:center;padding:0 8px}
.ev.sm b,.ev.sm span{display:inline;white-space:nowrap;margin:0}
.ev.dn{opacity:.5}.ev.dn b{text-decoration:line-through}
.now{position:absolute;left:0;right:0;height:2px;background:#e5484d;z-index:3;pointer-events:none}
.now::before{content:"";position:absolute;left:-4px;top:-3px;width:8px;height:8px;border-radius:50%;background:#e5484d}
.mw{position:sticky;top:0;background:var(--p);z-index:2;padding:8px 0 6px;color:var(--dim);font-size:12px;font-weight:600}
.mg{display:grid;grid-template-columns:repeat(7,1fr);border-top:1px solid var(--ln);border-left:1px solid var(--ln)}
.mc{border-right:1px solid var(--ln);border-bottom:1px solid var(--ln);min-height:100px;padding:6px;cursor:pointer;min-width:0;background:#141e2e}
.mc.o{background:#0F131C;color:var(--dim)}
.mc:hover{background:#1a2538}
.mc.t{background:#161B26}
.mc.t .mn{background:var(--acc);color:#fff;border-radius:99px;padding:0 7px}
.mn{font-weight:600;font-size:12px;display:inline-block;margin-bottom:4px}
.chip{display:block;width:100%;text-align:left;border:0;border-left:3px solid var(--c);background:color-mix(in srgb,var(--c) 22%,#141e2e);color:#f1f5f9;padding:2px 6px;margin-bottom:3px;font-size:11px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;border-radius:3px}
.chip i{font-style:normal;font-weight:500;margin-right:4px}
.more{font-size:11px;color:var(--dim)}
.pop{position:fixed;z-index:100;left:50%;top:50%;transform:translate(-50%,-50%);width:min(450px,calc(100vw - 32px));max-height:min(86vh,680px);overflow-y:auto;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none;background:radial-gradient(75% 55% at 88% 12%,rgba(99,102,241,.16),transparent 65%),radial-gradient(65% 55% at 22% 95%,rgba(79,70,229,.18),transparent 65%),rgba(18,22,42,.92);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);color:var(--ink);border-radius:28px;border:1px solid rgba(255,255,255,.12);box-shadow:0 24px 60px rgba(0,0,0,.68);--c:#6366f1;will-change:transform,opacity;animation:popIn .14s cubic-bezier(.22,1,.36,1)}
.pop::-webkit-scrollbar{display:none;width:0;height:0}
@keyframes popIn{from{opacity:0;transform:translate(-50%,-48.5%) scale(.98)}to{opacity:1;transform:translate(-50%,-50%) scale(1)}}
.pop[hidden]{display:none}
.phd{position:relative;padding:26px 56px 16px 28px;background:transparent;border-radius:28px 28px 0 0}
.phd::after{content:"";display:block;height:1px;background:rgba(255,255,255,.1);margin-top:14px;margin-right:-28px}
.pk{display:block;font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:#8e98b8;margin-bottom:8px}
.pop #pt{width:100%;border:0;background:none;padding:0;font-size:24px;font-weight:600;letter-spacing:-.015em;color:#ffffff;outline:none}
.pop #pt::placeholder{color:rgba(255,255,255,.35)}
.px{position:absolute;right:20px;top:22px;width:32px;height:32px;border-radius:50%;border:0;background:rgba(255,255,255,.07);font-size:20px;line-height:1;color:#9aa5c4;display:flex;align-items:center;justify-content:center;transition:background .2s,color .2s}
.px:hover{background:rgba(255,255,255,.15);color:#fff}
.pbd{padding:18px 28px 10px;display:flex;flex-direction:column;gap:20px}
.fl{display:flex;flex-direction:column;gap:6px;min-width:0}
.fl label{font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#8e98b8}
.p-dt-row{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.35fr);gap:22px;align-items:center;margin-bottom:6px}
.p-dt-row .fl{flex-direction:row;align-items:center;gap:10px}
.p-ico-badge{width:36px;height:36px;flex:none;border-radius:11px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.05);display:flex;align-items:center;justify-content:center;color:#c3cbe3}
.p-ico-badge svg{width:18px;height:18px}
.p-time-inline{display:flex;align-items:center;gap:10px;flex:1;min-width:0}
.p-time-dash{color:#8e98b8;font-size:13px;flex:none;padding:0 2px}
.p-field-bar{position:relative;display:flex;align-items:center}
.p-field-ico{position:absolute;left:14px;width:16px;height:16px;color:#9aa5c4;pointer-events:none;flex:none}
.p-field-bar.ta .p-field-ico{top:13px}
.pop input:not(#pt),.pop textarea,.qa input,.qa select{width:100%;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.06);border-radius:12px;padding:11px 14px;color:#f1f5f9;font-size:13.5px;color-scheme:dark;transition:border-color .2s,box-shadow .2s,background .2s}
.pop .p-field-bar input:not(#pt),.pop .p-field-bar textarea{padding-left:42px}
.pop input:not(#pt)::placeholder,.pop textarea::placeholder{color:#9aa5c4}
.pop input:not(#pt):focus,.pop textarea:focus,.qa input:focus,.qa select:focus{outline:0;border-color:rgba(255,255,255,.2);background:rgba(255,255,255,.1);box-shadow:none}
.pd-wrap{position:relative;flex:1;min-width:0}
.pd-btn{width:100%;display:flex;align-items:center;justify-content:space-between;gap:8px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.08);padding:7px 12px;color:#f1f5f9;font-size:13.5px;font-weight:500;border-radius:10px;cursor:pointer;white-space:nowrap;transition:background-color .15s ease,border-color .15s ease}
.pd-btn:hover,.pd-wrap.open .pd-btn{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.18)}
.pd-btn svg{width:15px;height:15px;color:#9aa5c4;flex:none}
.pd-pop{display:none;position:absolute;top:calc(100% + 8px);left:0;width:256px;padding:14px;border-radius:18px;background:radial-gradient(80% 60% at 90% 10%,rgba(99,102,241,.18),transparent 70%),rgba(16,20,40,.98);border:1px solid rgba(255,255,255,.13);box-shadow:0 20px 48px rgba(0,0,0,.82);z-index:120}
.pd-wrap.open .pd-pop{display:block;animation:pdIn .14s cubic-bezier(.22,1,.36,1)}
@keyframes pdIn{from{opacity:0;transform:translateY(-4px) scale(.98)}to{opacity:1;transform:none}}
.pd-hd{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
.pd-hd b{font-size:13.5px;font-weight:600;color:#fff}
.pd-hd span{display:flex;gap:4px}
.pd-hd button{width:26px;height:26px;border-radius:50%;border:0;background:rgba(255,255,255,.08);color:#cbd5e1;font-size:16px;line-height:1;cursor:pointer;display:grid;place-items:center;transition:background .15s,color .15s}
.pd-hd button:hover{background:rgba(255,255,255,.16);color:#fff}
.pd-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:2px;text-align:center}
.pd-dow{font-size:11px;font-weight:600;color:#8e98b8;padding:4px 0}
.pd-day{height:30px;border-radius:9px;border:0;background:transparent;color:#e2e8f0;font-size:12.5px;font-weight:500;cursor:pointer;transition:background .14s,color .14s,transform .12s}
.pd-day:hover{background:rgba(255,255,255,.1);color:#fff}
.pd-day:active{transform:scale(.92)}
.pd-day.out{color:#475569}
.pd-day.tod{box-shadow:inset 0 0 0 1px rgba(129,140,248,.6);color:#a5b4fc}
.pd-day.sel{background:#4f46e5;color:#fff;font-weight:600}
.pd-ft{display:flex;justify-content:flex-end;margin-top:8px;padding-top:8px;border-top:1px solid rgba(255,255,255,.08)}
.pd-ft button{border:0;background:rgba(255,255,255,.07);color:#cbd5e1;font-size:12px;font-weight:600;padding:5px 12px;border-radius:99px;cursor:pointer;transition:background .15s,color .15s}
.pd-ft button:hover{background:#4f46e5;color:#fff}
.p-time-inline .tp-input{background:transparent !important;border-color:transparent !important;padding:4px 22px 4px 6px !important;white-space:nowrap;text-overflow:clip;font-size:13.5px;font-weight:500;border-radius:8px}
.p-time-inline .tp-input:hover,.p-time-inline .tp-input:focus{background:rgba(255,255,255,.07) !important;border-color:rgba(255,255,255,.1) !important;box-shadow:none !important}
.p-time-inline .tp-icon{right:6px;width:14px;height:14px}
.two{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:12px}
.qa .two{gap:8px}.qa .two input{padding:10px 8px;font-size:12px}
.tp-box{position:relative;flex:1;min-width:0}
.tp-input{padding-right:38px !important;cursor:pointer}
.tp-icon{position:absolute;right:12px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:#8e98b8;pointer-events:none;transition:color .2s}
.tp-box:focus-within .tp-icon{color:#818cf8}
.tp-list{display:none;position:absolute;top:calc(100% + 6px);left:0;min-width:118px;max-height:190px;overflow-y:auto;padding:6px;margin:0;list-style:none;background:#13172b;border:1px solid rgba(255,255,255,.14);border-radius:14px;box-shadow:0 16px 36px rgba(0,0,0,.85);z-index:110;scrollbar-width:thin}
.tp-box.open .tp-list{display:block}
.tp-list li{padding:8px 12px;border-radius:8px;font-size:13px;font-weight:500;color:#cbd5e1;cursor:pointer;transition:background .15s,color .15s}
.tp-list li:hover{background:rgba(99,102,241,.22);color:#fff}
.tp-list li.on{background:#6366f1;color:#fff;font-weight:700}
.tgs{display:flex;flex-wrap:wrap;gap:8px;padding-top:2px}
.tgw{position:relative;display:inline-flex}
.tgx{position:absolute;top:-7px;right:-5px;width:18px;height:18px;border-radius:50%;border:1px solid var(--ln);background:#1e293b;color:var(--dim);font-size:13px;line-height:1;padding:0;box-shadow:0 1px 3px rgba(0,0,0,.4)}
.tgx:hover{background:#dc2626;border-color:#dc2626;color:#fff}
.tg{border:1px solid color-mix(in srgb,var(--c) 38%,rgba(255,255,255,.1));border-radius:99px;padding:6px 14px;background:rgba(255,255,255,.07);color:color-mix(in srgb,var(--c) 75%,#fff);font-size:12.5px;font-weight:600;cursor:pointer;transition:background-color .3s ease,border-color .3s ease,color .3s ease,transform .18s cubic-bezier(.22,1,.36,1)}
.tg:active{transform:scale(.96)}
.lh{display:flex;align-items:center;justify-content:space-between}
.plus{width:24px;height:24px;border-radius:50%;border:0;background:rgba(255,255,255,.1);color:#d6dcf0;font-size:16px;font-weight:700;line-height:1;padding:0;display:flex;align-items:center;justify-content:center;transition:background .2s,color .2s}
.plus:hover{background:#6366f1;color:#fff}
.cp{font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--dim)}
.tg.add{border-style:dashed;border-color:#818cf8;color:#a5b4fc}
.tg[aria-pressed=true]{background:var(--c);border-color:var(--c);color:#fff;box-shadow:none}
.pop textarea{min-height:64px;resize:vertical}
#perr,#qerr{color:#f87171;font-size:12px;min-height:0}
#plk{font-size:12px;color:#38bdf8;font-weight:600;margin-top:2px}
.pa{display:flex;gap:10px;align-items:center;justify-content:center;padding:16px 28px 26px;margin-top:4px}
.pa button{border:1px solid rgba(255,255,255,.1);background:rgba(255,255,255,.06);border-radius:999px;padding:11px 20px;font-weight:600;font-size:13.5px;color:#e2e8f0;cursor:pointer;transition:background-color .3s ease,border-color .3s ease,color .3s ease,transform .18s cubic-bezier(.22,1,.36,1)}
.pa button:active{transform:scale(.97)}
.pa button:hover{background:rgba(255,255,255,.11);color:#fff}
.pa .pri{background:#4f46e5;color:#ffffff;border-color:#4f46e5;font-weight:600;padding:11px 30px}
.pa .pri:hover{background:#5a52f0;border-color:#5a52f0}
.pa .dl{margin-right:auto;color:#fca5a5;border-color:rgba(248,113,113,.25);background:rgba(248,113,113,.07)}
.pa .dl:hover{background:rgba(248,113,113,.15);color:#fecaca}
.back{position:fixed;inset:0;background:rgba(5,9,18,.68);z-index:90;animation:backFade .12s ease}
@keyframes backFade{from{opacity:0}to{opacity:1}}
.qa{display:flex;flex-direction:column;gap:10px}
.qa .ttl2{margin:0}
.qa .cr{padding:10px}
@media(max-width:960px){
  .calendar-page-wrapper .cal-app{display:grid;grid-template-columns:1fr !important;gap:16px !important;min-height:auto !important}
  .side{order:2}
  .main{height:auto !important;min-height:70vh}
  .tb{flex-wrap:wrap !important;gap:8px !important;padding:10px 12px !important}
  .tb .nav{order:-1;width:100%;justify-content:center}
  .sbox{width:140px !important}
  .sbox:focus-within{width:170px !important}
  .p-dt-row{grid-template-columns:1fr !important;gap:12px !important}
  .pd-pop{left:0;right:auto;width:min(256px,calc(100vw - 48px))}
}

/* ===== Mobile-only Calendar UI (hidden on desktop/tablet) ===== */
.cal-mob-nav-row, .cal-mob-strip, .cal-mob-seg, .cal-mob-week, .cal-mob-fab, .cal-mob-sheet-back { display: none; }

@media (max-width: 767px) {
  .wf-main-wrap { padding-bottom: calc(140px + env(safe-area-inset-bottom, 0px)) !important; }
  .calendar-page-wrapper { max-width: 100%; overflow-x: hidden; }
  .calendar-page-wrapper .cal-app { display: flex !important; flex-direction: column !important; gap: 16px !important; min-height: auto !important; }
  .calendar-page-wrapper .main { order: 1 !important; background: transparent !important; border: 0 !important; box-shadow: none !important; border-radius: 0 !important; min-height: auto !important; overflow: visible !important; }
  .calendar-page-wrapper .side { order: 2 !important; padding: 0 !important; gap: 16px !important; overflow: visible !important; }
  .calendar-page-wrapper .side > #nw,
  .calendar-page-wrapper .side > .card[aria-label="Mini calendar"] { display: none !important; }
  .calendar-page-wrapper .side > .card { border-radius: 22px !important; padding: 16px !important; background: #151d2e !important; border: 1px solid rgba(255,255,255,.1) !important; }

  /* Hide duplicate toolbar search/theme/notification controls on mobile (now in shared top bar) */
  .calendar-page-wrapper .tb {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 8px !important;
    padding: 0 !important;
    background: transparent !important;
    border: 0 !important;
  }
  .calendar-page-wrapper .tb > #vsel,
  .calendar-page-wrapper .tb > .nav,
  .calendar-page-wrapper .tb > #td,
  .calendar-page-wrapper .tb > .wf-ticon,
  .calendar-page-wrapper .tb > .sbox { display: none !important; }

  /* Mobile Month Title + Prev / Today / Next row */
  .cal-mob-nav-row {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    order: 2 !important;
    width: 100% !important;
    margin-top: 6px !important;
  }
  .cal-mob-title {
    flex: 1;
    min-width: 0;
    text-align: left;
    font-weight: 700;
    font-size: clamp(17px, 5vw, 21px);
    height: 40px;
    border: 0;
    background: none;
    color: #f1f5f9;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    padding: 0;
  }
  .cal-mob-ic {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.12);
    background: rgba(21,29,46,.85);
    color: #f1f5f9;
    font-size: 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: none;
  }
  .cal-mob-pill {
    height: 40px;
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,.12);
    background: rgba(21,29,46,.85);
    color: #f1f5f9;
    padding: 0 14px;
    font-weight: 600;
    font-size: 13.5px;
    flex: none;
  }

  /* 7-day strip */
  .cal-mob-strip {
    display: grid !important;
    grid-template-columns: repeat(7, minmax(0, 1fr)) !important;
    gap: 4px !important;
    order: 3 !important;
    width: 100% !important;
    margin-top: 6px !important;
  }
  .cal-mob-strip button {
    height: 62px;
    border-radius: 16px;
    border: 0;
    background: transparent;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #8b96a9;
    font-size: 11px;
    padding: 0;
  }
  .cal-mob-strip button b { font-size: 17px; color: #f1f5f9; line-height: 1.25; }
  .cal-mob-strip button.is-today, .cal-mob-strip button.is-today b { color: #14b8a6; }
  .cal-mob-strip button.is-sel { background: #14b8a6; color: #04211d; }
  .cal-mob-strip button.is-sel b { color: #04211d; }
  .cal-mob-strip button i { width: 5px; height: 5px; border-radius: 50%; background: currentColor; margin-top: 3px; }

  /* Day / Week switch */
  .cal-mob-seg {
    display: flex !important;
    order: 4 !important;
    width: 100% !important;
    background: #202a3e;
    border-radius: 22px;
    padding: 4px;
    gap: 4px;
    margin-top: 6px !important;
  }
  .cal-mob-seg button {
    flex: 1 1 0;
    height: 36px;
    border: 0;
    border-radius: 18px;
    background: transparent;
    color: #94a3b8;
    font-weight: 600;
    font-size: 14px;
  }
  .cal-mob-seg button.is-sel { background: #f1f5f9; color: #0b101b; font-weight: 700; }

  /* Timeline (Day mode) */
  .calendar-page-wrapper .view { padding: 12px 0 0 !important; overflow: visible !important; }
  .calendar-page-wrapper .view .heads.dh { display: none !important; }
  .calendar-page-wrapper .cols { grid-template-columns: 58px minmax(0, 1fr) !important; }
  .calendar-page-wrapper .hrs div { right: 8px !important; font-size: 11px !important; }
  .calendar-page-wrapper .col { border-left: 0 !important; border-right: 0 !important; background-color: transparent !important; }
  .calendar-page-wrapper .ev { border-radius: 10px !important; border-left-width: 4px !important; padding: 6px 10px !important; }
  .calendar-page-wrapper .ev b, .calendar-page-wrapper .ev span { white-space: nowrap !important; overflow: hidden !important; text-overflow: ellipsis !important; }

  /* Week grouped list (Week mode) */
  .cal-mob-week { display: block !important; width: 100%; margin-top: 8px; }
  .cal-mob-week[hidden] { display: none !important; }
  .cal-mob-week h3 { font-size: 13px; color: #8b96a9; margin: 16px 0 6px; font-weight: 600; }
  .cal-mob-week .cal-mw-ev {
    display: block;
    width: 100%;
    text-align: left;
    border: 0;
    border-left: 4px solid var(--c);
    border-radius: 10px;
    background: color-mix(in srgb, var(--c) 22%, #151d2e);
    color: #f1f5f9;
    padding: 10px 12px;
    margin-bottom: 8px;
  }
  .cal-mob-week .cal-mw-ev b, .cal-mob-week .cal-mw-ev small {
    display: block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .cal-mob-week .cal-mw-ev b { font-size: 14px; font-weight: 700; }
  .cal-mob-week .cal-mw-ev small { font-size: 12px; opacity: .8; margin-top: 2px; }
  .cal-mob-week .cal-mw-empty { font-size: 12.5px; color: #64748b; }

  /* Floating + Create Event button */
  .cal-mob-fab {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    position: fixed;
    right: 16px;
    bottom: calc(env(safe-area-inset-bottom, 0px) + 78px);
    height: 48px;
    border-radius: 24px;
    border: 0;
    padding: 0 18px;
    background: #14b8a6;
    color: #04211d;
    font-weight: 700;
    font-size: 14px;
    z-index: 65;
    box-shadow: 0 8px 20px rgba(0,0,0,.45);
  }

  /* Mini-month bottom sheet */
  .cal-mob-sheet-back {
    display: flex !important;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.6);
    z-index: 120;
    align-items: flex-end;
    justify-content: center;
  }
  .cal-mob-sheet-back[hidden] { display: none !important; }
  .cal-mob-sheet {
    width: 100%;
    max-width: 500px;
    max-height: 85vh;
    overflow: auto;
    background: #151d2e;
    border-radius: 26px 26px 0 0;
    padding: 18px 16px calc(env(safe-area-inset-bottom, 0px) + 18px);
    border-top: 1px solid rgba(255,255,255,.1);
  }
  .cal-mob-sheet-hd { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
  .cal-mob-sheet-hd b { font-size: 16px; font-weight: 700; color: #f1f5f9; }
  .cal-mob-sheet-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; text-align: center; }
  .cal-mob-sheet-grid small { color: #8b96a9; font-size: 11px; padding: 4px 0; }
  .cal-mob-sheet-grid button { height: 40px; border-radius: 12px; border: 0; background: transparent; color: #f1f5f9; font-size: 13.5px; }
  .cal-mob-sheet-grid button.is-out { opacity: .4; }
  .cal-mob-sheet-grid button.is-sel { background: #14b8a6; color: #04211d; font-weight: 700; }
}

    </style>
    @endpush

    <div class="calendar-page-wrapper">

<div class="cal-app">
  <aside class="side">
    <button class="cr" id="nw">+ Create Event</button>
    <section class="card" aria-label="Mini calendar">
      <div class="mh"><b id="mt"></b><span><button id="mp" aria-label="Previous month">&lsaquo;</button><button id="mn" aria-label="Next month">&rsaquo;</button></span></div>
      <div class="mini" id="mini"></div>
    </section>
    <section class="card"><p class="ttl2">My Calendars</p><div id="cals"></div>
    </section>
    <section class="card"><p class="ttl2">To-Do</p><div id="up"></div></section>
  </aside>
  <main class="main">
    <div class="tb" style="position:relative">
      <select id="vsel" class="sel" aria-label="View"><option value="day">Day</option><option value="week">Week</option><option value="month">Month</option></select>
      <div class="nav"><button id="pv" aria-label="Previous">&lsaquo;</button><h1 id="ttl"></h1><button id="nx" aria-label="Next">&rsaquo;</button></div>
      <button class="b" id="td">Today</button>
      <label class="sbox"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input id="sq" placeholder="Search..." aria-label="Search events" autocomplete="off"><kbd>/</kbd></label>
      <button type="button" class="wf-ticon" title="Language" aria-label="Language"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/></svg></button>
      <button type="button" class="wf-ticon" id="wfTopTheme" title="Toggle theme" aria-label="Toggle theme"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg></button>
      <button type="button" class="wf-ticon" id="wfBellBtn" title="Notifications" aria-label="Notifications"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg><span class="wf-bell-dot" id="wfBellDot"></span></button>
      <div class="wf-notif-pop" id="wfNotifPop" style="right:0">
        <div class="wf-notif-hd"><b>Notifications</b><button type="button" id="wfNotifClear">Clear all</button></div>
        <div id="wfNotifList"></div>
      </div>
      <!-- Mobile-only Header Controls (hidden on desktop/tablet) -->
      <div class="cal-mob-nav-row">
        <button type="button" id="calMobTitle" class="cal-mob-title"></button>
        <button type="button" id="calMobPrev" class="cal-mob-ic" aria-label="Previous week">&lsaquo;</button>
        <button type="button" id="calMobToday" class="cal-mob-pill">Today</button>
        <button type="button" id="calMobNext" class="cal-mob-ic" aria-label="Next week">&rsaquo;</button>
      </div>
      <div class="cal-mob-strip" id="calMobStrip"></div>
      <div class="cal-mob-seg" id="calMobSeg">
        <button type="button" data-mv="day" class="is-sel">Day</button>
        <button type="button" data-mv="week">Week</button>
      </div>
    </div>
    <div class="view" id="view"></div>
    <div class="cal-mob-week" id="calMobWeek" hidden></div>
  </main>
</div>
<button type="button" class="cal-mob-fab" id="calMobFab">+ Create Event</button>
<div class="cal-mob-sheet-back" id="calMobSheetBack" hidden>
  <div class="cal-mob-sheet" id="calMobSheet">
    <div class="cal-mob-sheet-hd">
      <button type="button" class="cal-mob-ic" id="calMobSheetPrev" aria-label="Previous month">&lsaquo;</button>
      <b id="calMobSheetTitle"></b>
      <button type="button" class="cal-mob-ic" id="calMobSheetNext" aria-label="Next month">&rsaquo;</button>
    </div>
    <div class="cal-mob-sheet-grid" id="calMobSheetGrid"></div>
  </div>
</div>

<div class="back" id="back" hidden></div>
<div class="pop" id="pop" hidden role="dialog" aria-label="Event">
  <div class="phd">
    <span class="pk" id="pk">New event</span>
    <input id="pt" placeholder="Event title" maxlength="80" aria-label="Title">
    <button type="button" class="px" id="px" aria-label="Close">&times;</button>
  </div>
  <div class="pbd">
    <div class="p-dt-row">
      <div class="fl">
        <div class="pd-wrap" id="pdWrap">
          <input type="hidden" id="pd">
          <button type="button" class="pd-btn" id="pdBtn" aria-label="Select date">
            <span id="pdTxt">Nov 25, 2026</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="3"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          </button>
          <div class="pd-pop" id="pdPop">
            <div class="pd-hd"><b id="pdMon"></b><span><button type="button" id="pdPrev" aria-label="Previous month">&lsaquo;</button><button type="button" id="pdNext" aria-label="Next month">&rsaquo;</button></span></div>
            <div class="pd-grid" id="pdGrid"></div>
            <div class="pd-ft"><button type="button" id="pdToday">Today</button></div>
          </div>
        </div>
      </div>
      <div class="fl">
        <div class="p-time-inline">
          <div class="tp-box" id="psBox">
            <input type="text" id="ps" class="tp-input" placeholder="09:00 AM" inputmode="numeric" autocomplete="off" role="combobox" aria-expanded="false" aria-label="Starts">
            <svg class="tp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            <ul class="tp-list" id="psList" role="listbox"></ul>
          </div>
          <span class="p-time-dash">&mdash;</span>
          <div class="tp-box" id="peBox">
            <input type="text" id="pe" class="tp-input" placeholder="10:00 AM" inputmode="numeric" autocomplete="off" role="combobox" aria-expanded="false" aria-label="Ends">
            <svg class="tp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            <ul class="tp-list" id="peList" role="listbox"></ul>
          </div>
        </div>
      </div>
    </div>
    <div class="fl"><div class="lh"><label>Events</label><button type="button" class="plus" id="pnew" aria-label="Add new event name and color" title="Add new">+</button></div><div class="tgs" id="tgs"></div></div>
    <div class="fl">
      <div class="p-field-bar">
        <svg class="p-field-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
        <input id="pl" placeholder="Add meeting link (https://...)" aria-label="Meeting link">
      </div>
      <a id="plk" target="_blank" rel="noopener noreferrer" hidden>Open link &rarr;</a>
    </div>
    <div class="fl">
      <div class="p-field-bar ta">
        <svg class="p-field-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="15" y2="12"/><line x1="3" y1="18" x2="18" y2="18"/></svg>
        <textarea id="pn" placeholder="Add note or description" maxlength="500" aria-label="Note"></textarea>
      </div>
    </div>
    <div id="perr" role="alert"></div>
  </div>
  <div class="pa"><button class="dl" id="pdl">Delete</button><button id="pcx">Cancel</button><button class="pri" id="psv">Save</button></div>
</div>

<div class="back db" id="db" hidden></div>
<div class="dpop" id="dpop" hidden role="alertdialog" aria-labelledby="dt" aria-describedby="dm">
  <b id="dt">Delete this item?</b>
  <p id="dm"></p>
  <div class="dbt"><button type="button" id="dn">No</button><button type="button" class="yes" id="dyes">Yes</button></div>
</div>
<div class="back cb" id="cb" hidden></div>
<div class="cpop" id="cpop" hidden role="dialog" aria-label="New event type">
  <div class="cph"><b>New event</b><button type="button" class="px" id="cx" aria-label="Close">&times;</button></div>
  <input id="an" placeholder="Name, e.g. Birthday" maxlength="24" aria-label="Name">
  <div class="wheel" id="wheel"><canvas id="wc" width="360" height="360"></canvas><i id="wt"></i></div>
  <div class="bright"><span>Brightness</span><input type="range" id="wb" min="35" max="100" value="90" aria-label="Brightness"></div>
  <div class="prev"><span class="pill" id="wp">New event</span><code id="wh"></code></div>
  <div id="aerr" role="alert"></div>
  <div class="ar"><button type="button" id="acx">Cancel</button><button type="button" class="ok" id="aok">Add</button></div>
</div>


    </div>

    @push('scripts')
    <script>
@verbatim

(function(){
const $=s=>document.querySelector(s);
const CATS={event:["Events","#7c3aed"],task:["Tasks","#0891b2"],reminder:["Reminder","#d97706"],holiday:["Holidays In India","#16a34a"]};
let custom=Object.keys(CATS).map(k=>({k:k,n:CATS[k][0],c:CATS[k][1]}));
try{
  const sv=JSON.parse(localStorage.getItem("cal-cats2")||"null"),old=JSON.parse(localStorage.getItem("cal-cats")||"[]");
  if(Array.isArray(sv)&&sv.length){custom=sv;Object.keys(CATS).forEach(k=>delete CATS[k]);custom.forEach(c=>{CATS[c.k]=[c.n,c.c]})}
  else old.forEach(c=>{custom.push(c);CATS[c.k]=[c.n,c.c]});
}catch(e){}
const firstCat=()=>Object.keys(CATS)[0];
const saveCats=()=>{try{localStorage.setItem("cal-cats2",JSON.stringify(custom))}catch(e){}};
function delCat(k){
  if(Object.keys(CATS).length<=1||!CATS[k])return;
  ask('',()=>doDelCat(k));
}
function doDelCat(k){
  if(Object.keys(CATS).length<=1||!CATS[k])return;
  custom=custom.filter(x=>x.k!==k);delete CATS[k];delete hid[k];
  const fb=firstCat();ev.forEach(x=>{if(x.c===k)x.c=fb});if(tgc===k)tgc=fb;
  saveCats();save();if(!pop.hidden)tags();cals();all();
}
let selc="#7c3aed";const hsv={h:262,s:.7,v:.9};
const MN=["January","February","March","April","May","June","July","August","September","October","November","December"];
const DS=["Mon","Tue","Wed","Thu","Fri","Sat","Sun"];
const DF=["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"];
const T12=m=>{const h=Math.floor(m/60);return pad(h%12||12)+":"+pad(m%60)+" "+(h>=12?"PM":"AM")};
const pad=n=>String(n).padStart(2,"0");
const K=d=>d.getFullYear()+"-"+pad(d.getMonth()+1)+"-"+pad(d.getDate());
const D=k=>{const p=k.split("-");return new Date(+p[0],p[1]-1,+p[2])};
const add=(d,n)=>{const x=new Date(d);x.setDate(x.getDate()+n);return x};
const mon=d=>add(d,-((d.getDay()+6)%7));
const T=m=>pad(Math.floor(m/60))+":"+pad(m%60);
const P=t=>{const a=(t||"").split(":");return +a[0]*60+ +a[1]};
const esc=s=>String(s||"").replace(/[&<>"]/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]));
const uid=()=>Math.random().toString(36).slice(2,9);
const hm=m=>(m>=60?Math.floor(m/60)+"h ":"")+(m%60?m%60+"m":"")||"0h";

let H=64;
const today=new Date();today.setHours(0,0,0,0);
const urlP=new URLSearchParams(window.location.search);
const pDate=urlP.get("date");
const pView=urlP.get("view");
let cur=(pDate&&/^\d{4}-\d{2}-\d{2}$/.test(pDate))?D(pDate):new Date(today);
let mm=new Date(cur.getFullYear(),cur.getMonth(),1),view=["day","week","month"].includes(pView)?pView:"week",hid={},ev=null,edit=null,tgc="event",first=true;
try{ev=JSON.parse(localStorage.getItem("cal-planner")||"null")}catch(e){}
if(ev)ev.forEach(e=>{if(e.n==="Added from Dashboard To-Do")e.n="";if(!CATS[e.c]){const m=({project:"task",review:"reminder",personal:"reminder"})[e.c];e.c=CATS[m]?m:Object.keys(CATS)[0]}});
if(!ev){ ev=[]; }
const save=()=>{try{localStorage.setItem("cal-planner",JSON.stringify(ev))}catch(e){}};
let q="";
const matchQ=e=>{
  if(!q)return true;
  const cat=(CATS[e.c]&&CATS[e.c][0]||"").toLowerCase();
  const dObj=D(e.d),dTxt=(MN[dObj.getMonth()]+" "+dObj.getDate()+" "+e.d).toLowerCase();
  return (e.t||"").toLowerCase().includes(q)||(e.n||"").toLowerCase().includes(q)||(e.l||"").toLowerCase().includes(q)||cat.includes(q)||dTxt.includes(q);
};
const on=k=>ev.filter(e=>e.d===k&&!hid[e.c]&&matchQ(e));

function rng(){
  if(view==="day")return[cur,cur];
  if(view==="week"){const m=mon(cur);return[m,add(m,6)]}
  return[new Date(cur.getFullYear(),cur.getMonth(),1),new Date(cur.getFullYear(),cur.getMonth()+1,0)];
}

function lay(l){
  l=l.map(e=>({...e})).sort((a,b)=>a.s-b.s||b.e-a.e);
  const out=[];let cl=[],end=0;
  const flush=()=>{const cols=[];cl.forEach(e=>{let i=cols.findIndex(c=>c<=e.s);if(i<0){i=cols.length;cols.push(0)}cols[i]=e.e;e._i=i});cl.forEach(e=>e._n=cols.length);out.push(...cl);cl=[]};
  l.forEach(e=>{if(cl.length&&e.s>=end)flush();cl.push(e);end=cl.length===1?e.e:Math.max(end,e.e)});
  if(cl.length)flush();
  return out;
}

function mini(){
  $("#mt").textContent=MN[mm.getMonth()]+" "+mm.getFullYear();
  const f=mon(mm),[a,z]=rng();
  let h=DS.map(d=>'<div class="w">'+d[0]+'</div>').join("");
  for(let i=0;i<42;i++){
    const d=add(f,i),inR=view!=="month"&&d>=a&&d<=z,cls=[d.getMonth()!==mm.getMonth()?"o":"",inR?"r":"",inR&&K(d)===K(a)?"a":"",inR&&K(d)===K(z)?"z":"",K(d)===K(today)?"t":""].join(" ");
    h+='<button class="'+cls+'" data-k="'+K(d)+'" aria-label="'+K(d)+'">'+d.getDate()+'</button>';
  }
  $("#mini").innerHTML=h;
}

function upcoming(){
  const [a,z]=rng(),ka=K(a),kz=K(z);
  const l=ev.filter(e=>!hid[e.c]&&(q?matchQ(e):(e.d>=ka&&e.d<=kz))).sort((x,y)=>x.d.localeCompare(y.d)||x.s-y.s);
  const showDate=!!q||view==="week"||view==="month";
  const fmtD=k=>{const d=D(k);return MN[d.getMonth()].slice(0,3)+" "+d.getDate()};
  $("#up").innerHTML=l.length?l.map(e=>'<div class="up'+(e.x?" dn":"")+'" style="--c:'+CATS[e.c][1]+'"><i></i><div><b data-id="'+e.id+'">'+esc(e.t)+'</b><small>'+(showDate?fmtD(e.d)+" · ":"")+T12(e.s)+' - '+T12(e.e)+'</small></div><input type="checkbox" data-id="'+e.id+'"'+(e.x?" checked":"")+' aria-label="Mark done"></div>').join(""):'<div class="sub">'+(q?'No matching results.':'Nothing planned for this '+(view==="day"?"day":view)+'.')+'</div>';
}

function cals(){
  $("#cals").innerHTML=Object.keys(CATS).map(c=>'<label class="cl" style="--c:'+CATS[c][1]+'"><input type="checkbox" data-c="'+c+'"'+(hid[c]?"":" checked")+'><span class="nm">'+esc(CATS[c][0])+'</span>'+(Object.keys(CATS).length>1?'<button type="button" class="rm" data-del="'+c+'" aria-label="Remove calendar" title="Remove">&times;</button>':'')+'</label>').join("");
}
function hex(h,sat,v){const f=n=>{const k=(n+h/60)%6;return v-v*sat*Math.max(0,Math.min(k,4-k,1))};return"#"+[f(5),f(3),f(1)].map(x=>Math.round(x*255).toString(16).padStart(2,"0")).join("")}
function wheel(){
  const c=$("#wc"),x=c.getContext("2d"),N=360,R=N/2,img=x.createImageData(N,N);
  for(let py=0;py<N;py++)for(let px=0;px<N;px++){
    const dx=px+.5-R,dy=py+.5-R,r=Math.hypot(dx,dy),o=(py*N+px)*4;
    if(r>R)continue;
    const h=(Math.atan2(dy,dx)*180/Math.PI+360)%360,hx=hex(h,r/R,hsv.v);
    img.data[o]=parseInt(hx.slice(1,3),16);img.data[o+1]=parseInt(hx.slice(3,5),16);img.data[o+2]=parseInt(hx.slice(5,7),16);img.data[o+3]=255;
  }
  x.putImageData(img,0,0);
  const a=hsv.h*Math.PI/180,rr=hsv.s*100;
  selc=hex(hsv.h,hsv.s,hsv.v);
  const t=$("#wt");t.style.left=100+rr*Math.cos(a)+"px";t.style.top=100+rr*Math.sin(a)+"px";t.style.background=selc;
  $("#wb").style.setProperty("--bg-g","linear-gradient(90deg,#000,"+hex(hsv.h,hsv.s,1)+")");
  const p=$("#wp");p.style.background=selc;
  const L=(parseInt(selc.slice(1,3),16)*299+parseInt(selc.slice(3,5),16)*587+parseInt(selc.slice(5,7),16)*114)/1000;
  p.style.color=L>150?"#1f2330":"#fff";p.textContent=$("#an").value.trim()||"New event";$("#wh").textContent=selc.toUpperCase();
}

function nowMin(){const n=new Date();return n.getHours()*60+n.getMinutes()}

function grid(days){
  const one=days.length===1;let h;
  if(one){const d=days[0],l=on(K(d)),mins=l.reduce((t,e)=>t+e.e-e.s,0),isT=K(d)===K(today);
    h='<div class="heads dh'+(isT?" t":"")+'"><b class="n">'+pad(d.getDate())+'</b><div><strong>'+DF[(d.getDay()+6)%7]+'</strong><span>'+MN[d.getMonth()]+' '+d.getFullYear()+'</span></div></div>';
  }else h='<div class="heads" style="--n:'+days.length+'"><div></div>'
    +days.map(d=>'<button class="hd'+(K(d)===K(today)?" t":"")+'" data-k="'+K(d)+'" aria-pressed="'+(K(d)===K(cur))+'"><b>'+pad(d.getDate())+'</b><small>'+DF[(d.getDay()+6)%7]+'</small></button>').join("")+'</div>';
  h+='<div class="cols" style="--n:'+days.length+'"><div class="hrs">';
  for(let i=0;i<24;i++)h+='<div style="top:'+(i*H+(i?0:8))+'px">'+T12(i*60)+'</div>';
  h+='<div style="top:'+(24*H-9)+'px">11:59 PM</div></div>';
  days.forEach(d=>{
    h+='<div class="col'+(K(d)===K(today)?" t":"")+'" data-k="'+K(d)+'">'+lay(on(K(d))).map(e=>{
      const ht=Math.max((e.e-e.s)*H/60-2,26),sm=ht<48;
      return '<button class="ev'+(e.x?" dn":"")+(sm?" sm":"")+'" data-id="'+e.id+'" style="--c:'+CATS[e.c][1]+';top:'+(e.s*H/60+1)+'px;height:'+ht+'px;left:'+e._i*100/e._n+'%;width:calc('+100/e._n+'% - 5px)"><b>'+esc(e.t)+'</b><span>'+T12(e.s)+' - '+T12(e.e)+'</span>'+(one&&e.n&&ht>=84?'<p>'+esc(e.n)+'</p>':'')+'</button>';
    }).join("")+(K(d)===K(today)?'<i class="now" style="top:'+nowMin()*H/60+'px"></i>':"")+'</div>';
  });
  return h+'</div>';
}

function monthV(){
  const f=mon(new Date(cur.getFullYear(),cur.getMonth(),1));
  let h='<div class="mv"><div class="mw">'+DS.map(d=>'<div>'+d+'</div>').join("")+'</div><div class="mg">';
  for(let i=0;i<42;i++){
    const d=add(f,i),l=on(K(d)).sort((a,b)=>a.s-b.s);
    h+='<div class="mc'+(d.getMonth()!==cur.getMonth()?" o":"")+(K(d)===K(today)?" t":"")+'" data-k="'+K(d)+'"><span class="mn">'+d.getDate()+'</span>'
      +l.slice(0,3).map(e=>'<button class="chip" data-id="'+e.id+'" style="--c:'+CATS[e.c][1]+'">'+'<i>'+T(e.s)+'</i>'+esc(e.t)+'</button>').join("")
      +(l.length>3?'<span class="more">+'+(l.length-3)+' more</span>':"")+'</div>';
  }
  return h+'</div></div>';
}

function main(){
  const isMob = window.innerWidth <= 767;
  {const[a,z]=rng(),sm=a.getMonth()===z.getMonth();
  $("#ttl").textContent=view==="month"?MN[cur.getMonth()]+" "+cur.getFullYear():view==="day"?MN[cur.getMonth()]+" "+pad(cur.getDate())+", "+cur.getFullYear():sm?MN[a.getMonth()]+" "+pad(a.getDate())+" - "+pad(z.getDate())+", "+z.getFullYear():MN[a.getMonth()].slice(0,3)+" "+pad(a.getDate())+" - "+MN[z.getMonth()].slice(0,3)+" "+pad(z.getDate())+", "+z.getFullYear();}
  $("#vsel").value=view;
  const effView = isMob ? (window.__calMobView || "day") : view;
  H=(effView==="day")?88:64;document.body.style.setProperty("--H",H+"px");
  const v=$("#view"),st=v.scrollTop,mw=$("#calMobWeek");
  v.className="view"+(effView==="day"?" day":"");
  if(isMob && effView==="week"){
    v.hidden=true;
    if(mw){
      mw.hidden=false;
      const days=Array.from({length:7},(_,i)=>add(mon(cur),i));
      mw.innerHTML=days.map(d=>{
        const l=on(K(d)).sort((a,b)=>a.s-b.s);
        return '<h3>'+DF[(d.getDay()+6)%7]+', '+d.getDate()+' '+MN[d.getMonth()].slice(0,3)+'</h3>'
          +(l.length?l.map(e=>'<button type="button" class="cal-mw-ev'+(e.x?' dn':'')+'" data-id="'+e.id+'" style="--c:'+CATS[e.c][1]+'"><b>'+esc(e.t)+'</b><small>'+T12(e.s)+' - '+T12(e.e)+'</small></button>').join(''):'<div class="cal-mw-empty">No events</div>');
      }).join('');
    }
  }else{
    v.hidden=false;
    if(mw)mw.hidden=true;
    v.innerHTML=(!isMob && view==="month")?monthV():grid(effView==="day"?[cur]:Array.from({length:7},(_,i)=>add(mon(cur),i)));
    v.scrollTop=first&&view!=="month"?0:st;
    if(view!=="month")first=false;
  }
  renderMobChrome();
}

function renderMobChrome(){
  const t=$("#calMobTitle"),s=$("#calMobStrip"),seg=$("#calMobSeg");
  if(!t||!s||!seg)return;
  const mv=window.__calMobView||"day";
  t.textContent=MN[cur.getMonth()]+" "+cur.getFullYear()+" \u25BE";
  const m=mon(cur),todK=K(today),curK=K(cur);
  let h="";
  for(let i=0;i<7;i++){
    const d=add(m,i),k=K(d),hasEv=on(k).length>0;
    const cls=k===curK?"is-sel":(k===todK?"is-today":"");
    h+='<button type="button" data-dk="'+k+'" class="'+cls+'">'+DS[i]+'<b>'+d.getDate()+'</b><i style="visibility:'+(hasEv?'visible':'hidden')+'"></i></button>';
  }
  s.innerHTML=h;
  seg.querySelectorAll("button").forEach(b=>b.classList.toggle("is-sel",b.dataset.mv===mv));
}

function all(){mini();upcoming();cals();main()}
function go(d){cur=d;mm=new Date(d.getFullYear(),d.getMonth(),1);all()}
function nav(n){go(view==="month"?new Date(cur.getFullYear(),cur.getMonth()+n,1):add(cur,n*(view==="week"?7:1)))}

/* popover */
const pop=$("#pop");
function tags(){
  pop.style.setProperty("--c",CATS[tgc][1]);
  $("#tgs").innerHTML=Object.keys(CATS).map(c=>'<span class="tgw" style="--c:'+CATS[c][1]+'"><button type="button" class="tg" data-c="'+c+'" aria-pressed="'+(c===tgc)+'">'+esc(CATS[c][0])+'</button>'+(Object.keys(CATS).length>1?'<button type="button" class="tgx" data-del="'+c+'" aria-label="Remove '+esc(CATS[c][0])+'" title="Remove">&times;</button>':'')+'</span>').join("");
}
function link(){
  const v=$("#pl").value.trim(),a=$("#plk");
  a.hidden=!/^https?:\/\//i.test(v);a.href=a.hidden?"#":v;
}
function parseTimeVal(v){
  if(!v)return NaN;
  const str=String(v).trim();
  const m=str.match(/^(\d{1,2}):(\d{2})(?:\s*([AP]M))?$/i);
  if(!m)return NaN;
  let h=+m[1],min=+m[2],mer=m[3]?m[3].toUpperCase():null;
  if(min>=60)return NaN;
  if(mer){
    if(h<1||h>12)return NaN;
    if(mer==="PM"&&h!==12)h+=12;
    if(mer==="AM"&&h===12)h=0;
  }else{
    if(h>=24)return NaN;
  }
  return h*60+min;
}

function setupTimePicker(inpId, listId, boxId) {
  const inp=$(inpId), list=$(listId), box=$(boxId);
  const opts=[];
  for(let m=0;m<1440;m+=15){
    const txt=T12(m);
    const li=document.createElement("li");
    li.textContent=txt;
    li.dataset.m=m;
    li.setAttribute("role","option");
    li.addEventListener("mousedown",e=>{
      e.preventDefault();
      commit(txt,m);
      close();
    });
    list.appendChild(li);
    opts.push(li);
  }
  function mark(){
    const curM=+inp.dataset.m;
    opts.forEach(li=>li.classList.toggle("on",+li.dataset.m===curM));
  }
  function open(){
    box.classList.add("open");
    inp.setAttribute("aria-expanded","true");
    mark();
    const on=list.querySelector(".on");
    list.scrollTop=on?on.offsetTop-60:0;
  }
  function close(){
    box.classList.remove("open");
    inp.setAttribute("aria-expanded","false");
  }
  function commit(txt,m){
    inp.value=txt;
    inp.dataset.m=m;
    mark();
  }
  inp.addEventListener("focus",()=>{open();inp.select();});
  inp.addEventListener("click",open);
  inp.addEventListener("blur",()=>{
    close();
    const p=parseTimeVal(inp.value);
    if(!isNaN(p)){
      commit(T12(p),p);
    }else if(inp.dataset.m!==undefined&&!isNaN(+inp.dataset.m)){
      inp.value=T12(+inp.dataset.m);
    }
  });
  inp.addEventListener("keydown",e=>{
    if(e.key==="Enter"){e.preventDefault();close();inp.blur();}
    if(e.key==="Escape"){box.classList.remove("open");}
  });
  return {
    set:function(m){
      const val=isNaN(m)?0:m;
      commit(T12(val),val);
    },
    get:function(){
      const parsed=parseTimeVal(inp.value);
      return !isNaN(parsed)?parsed:+inp.dataset.m;
    },
    close:close
  };
}
let tpStarts, tpEnds, pdView = new Date();

function paintPdBtn(val) {
  $("#pd").value = val || K(today);
  const d = D($("#pd").value);
  $("#pdTxt").textContent = MN[d.getMonth()].slice(0, 3) + " " + d.getDate() + ", " + d.getFullYear();
}
function renderPdGrid() {
  const y = pdView.getFullYear(), m = pdView.getMonth(), selK = $("#pd").value, todK = K(today);
  $("#pdMon").textContent = MN[m] + " " + y;
  const first = new Date(y, m, 1), start = new Date(y, m, 1 - first.getDay());
  let h = ["Su","Mo","Tu","We","Th","Fr","Sa"].map(x => `<span class="pd-dow">${x}</span>`).join("");
  for (let i = 0; i < 42; i++) {
    const d = add(start, i), k = K(d);
    const cls = ["pd-day", d.getMonth() !== m ? "out" : "", k === todK ? "tod" : "", k === selK ? "sel" : ""].filter(Boolean).join(" ");
    h += `<button type="button" class="${cls}" data-pdk="${k}">${d.getDate()}</button>`;
  }
  $("#pdGrid").innerHTML = h;
}
$("#pdBtn").onclick = e => {
  e.stopPropagation();
  const openNow = $("#pdWrap").classList.toggle("open");
  if (openNow) {
    const d = D($("#pd").value || K(today));
    pdView = new Date(d.getFullYear(), d.getMonth(), 1);
    renderPdGrid();
  }
};
$("#pdPrev").onclick = e => { e.stopPropagation(); pdView = new Date(pdView.getFullYear(), pdView.getMonth() - 1, 1); renderPdGrid(); };
$("#pdNext").onclick = e => { e.stopPropagation(); pdView = new Date(pdView.getFullYear(), pdView.getMonth() + 1, 1); renderPdGrid(); };
$("#pdToday").onclick = e => { e.stopPropagation(); paintPdBtn(K(today)); $("#pdWrap").classList.remove("open"); };
$("#pdGrid").onclick = e => {
  const b = e.target.closest("[data-pdk]");
  if (!b) return;
  e.stopPropagation();
  paintPdBtn(b.dataset.pdk);
  $("#pdWrap").classList.remove("open");
};
document.addEventListener("click", e => { if (!$("#pdWrap").contains(e.target)) $("#pdWrap").classList.remove("open"); });

function open(o){
  edit=o.id?o:null;tgc=CATS[o.c]?o.c:firstCat();
  $("#pt").value=o.t||"";paintPdBtn(o.d);$("#pdWrap").classList.remove("open");
  if(!tpStarts){
    tpStarts=setupTimePicker("#ps","#psList","#psBox");
    tpEnds=setupTimePicker("#pe","#peList","#peBox");
  }
  tpStarts.set(o.s);
  tpEnds.set(o.e);
  $("#pl").value=o.l||"";$("#pn").value=o.n||"";$("#perr").textContent="";
  $("#pk").textContent=edit?"Edit event":"New event";
  $("#pdl").hidden=!edit;$("#psv").textContent=edit?"Update":"Save";
  acClose();tags();link();$("#back").hidden=false;pop.hidden=false;
  $("#pt").focus();
}
const close=()=>{if(tpStarts){tpStarts.close();tpEnds.close();}acClose();pop.hidden=true;$("#back").hidden=true;edit=null};

$("#psv").onclick=()=>{
  const t=$("#pt").value.trim(),d=$("#pd").value,s=tpStarts?tpStarts.get():parseTimeVal($("#ps").value),e=tpEnds?tpEnds.get():parseTimeVal($("#pe").value);
  if(!t||!d||isNaN(s)||isNaN(e)){$("#perr").textContent="Add a title, a date and start and end times.";return}
  if(e<=s){$("#perr").textContent="End time must be after the start time.";return}
  const o={t:t,d:d,s:s,e:e,c:tgc,l:$("#pl").value.trim(),n:$("#pn").value.trim()};
  if(edit){Object.assign(edit,o);window.dispatchEvent(new CustomEvent('wf:shift-notif',{detail:{title:'Event Updated',message:'Event updated: '+o.t+' ('+o.d+')',type:'info'}}));}else{ev.push(Object.assign({id:uid(),x:false},o));window.dispatchEvent(new CustomEvent('wf:shift-notif',{detail:{title:'Event Created',message:'New event created: '+o.t+' ('+o.d+')',type:'success'}}));}
  save();close();go(D(d));
};
let dy=null;
const askClose=()=>{$("#dpop").hidden=true;$("#db").hidden=true;dy=null};
function ask(msg,yes){$("#dm").textContent=msg;dy=yes;$("#db").hidden=false;$("#dpop").hidden=false;$("#dn").focus()}
$("#dn").onclick=askClose;$("#db").onclick=askClose;
$("#dyes").onclick=()=>{const f=dy;askClose();if(f)f()};
$("#pdl").onclick=()=>{const t=edit;if(!t)return;ask('',()=>{ev=ev.filter(e=>e!==t);save();close();all();window.dispatchEvent(new CustomEvent('wf:shift-notif',{detail:{title:'Event Deleted',message:'Event deleted: '+(t.t||'Event')+' ('+(t.d||'')+')',type:'info'}}));})};
$("#pcx").onclick=close;
$("#pl").oninput=link;
$("#tgs").onclick=e=>{const x=e.target.closest("[data-del]");if(x){delCat(x.dataset.del);return}const b=e.target.closest(".tg");if(!b)return;tgc=b.dataset.c;tags()};
$("#back").onclick=close;$("#px").onclick=close;
document.addEventListener("keydown",e=>{if(e.key==="Escape"){if(!$("#dpop").hidden)askClose();else if(!$("#cpop").hidden)acClose();else close()}});

/* events */
$("#view").onclick=e=>{
  const b=e.target.closest(".ev,.chip");
  if(b){open(ev.find(x=>x.id===b.dataset.id));return}
  const h=e.target.closest(".hd");if(h){view="day";go(D(h.dataset.k));return}
  const c=e.target.closest(".col");
  if(c){const m=Math.min(1380,Math.floor((e.clientY-c.getBoundingClientRect().top)/(H/2))*30);open({d:c.dataset.k,s:m,e:m+60,c:"event"});return}
  const mc=e.target.closest(".mc");if(mc){view="day";go(D(mc.dataset.k))}
};
$("#mini").onclick=e=>{const b=e.target.closest("[data-k]");if(b){view="day";go(D(b.dataset.k))}};
$("#mp").onclick=()=>{mm=new Date(mm.getFullYear(),mm.getMonth()-1,1);mini()};
$("#mn").onclick=()=>{mm=new Date(mm.getFullYear(),mm.getMonth()+1,1);mini()};
$("#up").onclick=e=>{
  const i=e.target.closest("input"),s=e.target.closest("b[data-id]");
  if(i){const o=ev.find(x=>x.id===i.dataset.id);o.x=i.checked;save();all()}
  else if(s)open(ev.find(x=>x.id===s.dataset.id));
};
$("#cals").onclick=e=>{
  const b=e.target.closest("[data-del]");if(!b)return;e.preventDefault();
  delCat(b.dataset.del);
};
const acOpen=()=>{hsv.h=Math.floor(Math.random()*360);hsv.s=.65;hsv.v=.9;$("#wb").value=90;$("#an").value="";$("#aerr").textContent="";$("#cb").hidden=false;$("#cpop").hidden=false;wheel();$("#an").focus()};
const acClose=()=>{$("#cpop").hidden=true;$("#cb").hidden=true};
function wpick(e){const r=$("#wheel").getBoundingClientRect(),dx=e.clientX-r.left-100,dy=e.clientY-r.top-100;hsv.h=(Math.atan2(dy,dx)*180/Math.PI+360)%360;hsv.s=Math.min(1,Math.hypot(dx,dy)/100);wheel()}
$("#wheel").onpointerdown=e=>{e.preventDefault();$("#wheel").setPointerCapture(e.pointerId);wpick(e);$("#wheel").onpointermove=wpick};
$("#wheel").onpointerup=()=>{$("#wheel").onpointermove=null};
$("#wb").oninput=e=>{hsv.v=e.target.value/100;wheel()};
$("#cx").onclick=acClose;$("#cb").onclick=acClose;
$("#acx").onclick=acClose;
$("#pnew").onclick=acOpen;
$("#aok").onclick=()=>{
  const n=$("#an").value.trim();
  if(!n){$("#aerr").textContent="Type a name.";return}
  if(Object.values(CATS).some(c=>c[0].toLowerCase()===n.toLowerCase())){$("#aerr").textContent="That name already exists.";return}
  const k="c"+uid();custom.push({k:k,n:n,c:selc});CATS[k]=[n,selc];saveCats();acClose();tgc=k;tags();cals();all();
};
$("#an").oninput=wheel;
$("#an").onkeydown=e=>{if(e.key==="Enter")$("#aok").click();};
$("#cals").onchange=e=>{hid[e.target.dataset.c]=!e.target.checked;all()};
$("#vsel").onchange=e=>{view=e.target.value;all()};
$("#sq").oninput=e=>{q=e.target.value.trim().toLowerCase();all()};
$("#sq").onkeydown=e=>{if(e.key==="Escape"){e.stopPropagation();e.target.value="";q="";all();e.target.blur()}};
document.addEventListener("keydown",e=>{if(e.key==="/"&&!e.ctrlKey&&!e.metaKey&&!e.altKey&&!/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName)){e.preventDefault();$("#sq").focus()}});
$("#pv").onclick=()=>nav(-1);
$("#nx").onclick=()=>nav(1);
$("#td").onclick=()=>{view="day";go(new Date(today))};
$("#nw").onclick=e=>{
  const n=new Date(),s=Math.min(1320,(n.getHours()+1)*60);
  open({d:K(cur),s:s,e:s+60,c:"event"});
};

/* Mobile-only UI-state handlers (uses existing data & open/go handlers) */
window.__calMobView="day";
let mobSheetMonth=new Date(cur.getFullYear(),cur.getMonth(),1);
function renderMobSheet(){
  const g=$("#calMobSheetGrid"),tt=$("#calMobSheetTitle");
  if(!g||!tt)return;
  tt.textContent=MN[mobSheetMonth.getMonth()]+" "+mobSheetMonth.getFullYear();
  const f=mon(mobSheetMonth),curK=K(cur);
  let h=DS.map(d=>'<small>'+d[0]+'</small>').join('');
  for(let i=0;i<42;i++){
    const d=add(f,i),k=K(d);
    const cls=(k===curK?'is-sel':(d.getMonth()!==mobSheetMonth.getMonth()?'is-out':''));
    h+='<button type="button" data-sdk="'+k+'" class="'+cls+'">'+d.getDate()+'</button>';
  }
  g.innerHTML=h;
}
if($("#calMobPrev"))$("#calMobPrev").onclick=()=>go(add(cur,-7));
if($("#calMobNext"))$("#calMobNext").onclick=()=>go(add(cur,7));
if($("#calMobToday"))$("#calMobToday").onclick=()=>go(new Date(today));
if($("#calMobStrip"))$("#calMobStrip").onclick=e=>{const b=e.target.closest("[data-dk]");if(b)go(D(b.dataset.dk))};
if($("#calMobSeg"))$("#calMobSeg").onclick=e=>{const b=e.target.closest("[data-mv]");if(b){window.__calMobView=b.dataset.mv;all()}};
if($("#calMobWeek"))$("#calMobWeek").onclick=e=>{const b=e.target.closest("[data-id]");if(b)open(ev.find(x=>x.id===b.dataset.id))};
if($("#calMobFab"))$("#calMobFab").onclick=()=>$("#nw").click();
if($("#calMobTitle"))$("#calMobTitle").onclick=()=>{mobSheetMonth=new Date(cur.getFullYear(),cur.getMonth(),1);renderMobSheet();$("#calMobSheetBack").hidden=false};
if($("#calMobSheetBack"))$("#calMobSheetBack").onclick=e=>{if(e.target===$("#calMobSheetBack"))$("#calMobSheetBack").hidden=true};
if($("#calMobSheetPrev"))$("#calMobSheetPrev").onclick=()=>{mobSheetMonth=new Date(mobSheetMonth.getFullYear(),mobSheetMonth.getMonth()-1,1);renderMobSheet()};
if($("#calMobSheetNext"))$("#calMobSheetNext").onclick=()=>{mobSheetMonth=new Date(mobSheetMonth.getFullYear(),mobSheetMonth.getMonth()+1,1);renderMobSheet()};
if($("#calMobSheetGrid"))$("#calMobSheetGrid").onclick=e=>{const b=e.target.closest("[data-sdk]");if(b){window.__calMobView="day";$("#calMobSheetBack").hidden=true;go(D(b.dataset.sdk))}};
window.addEventListener("resize",()=>main());
setInterval(()=>{const n=document.querySelector(".now");if(n)n.style.top=nowMin()*H/60+"px"},60000);
all();
})();

@endverbatim
    </script>
    @endpush
</x-layouts.app>
