{{-- Mobile-only Splash Screen (<= 767px). Zero impact on desktop (>= 768px). --}}
<style>
@property --wf-sweep { syntax: "<angle>"; inherits: false; initial-value: 0deg; }
.wf-mob-splash { display: none; }
@media (max-width: 767px) {
  .wf-mob-splash {
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 28px;
    position: fixed; inset: 0; z-index: 9999;
    background: radial-gradient(60% 35% at 50% 45%, #10343f 0%, transparent 100%), #0a0f1a;
    color: #f5f1e3; font-family: 'Outfit', system-ui, sans-serif;
    transition: opacity .6s cubic-bezier(.32,.72,0,1), visibility .6s;
    cursor: pointer; -webkit-tap-highlight-color: transparent;
  }
  .wf-mob-splash.done { opacity: 0; visibility: hidden; pointer-events: none; }
  .wf-mob-splash .wf-sp-logo { position: relative; width: min(260px, 70vw); aspect-ratio: 295 / 223; }
  .wf-mob-splash .wf-sp-logo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; }
  .wf-mob-splash .wf-sp-dial {
    -webkit-mask-image: conic-gradient(from 250deg at 47.5% 46%, #000 var(--wf-sweep), transparent calc(var(--wf-sweep) + 25deg));
    mask-image: conic-gradient(from 250deg at 47.5% 46%, #000 var(--wf-sweep), transparent calc(var(--wf-sweep) + 25deg));
    animation: wfSpSweep 1.1s cubic-bezier(.65,0,.35,1) .2s both;
  }
  .wf-mob-splash .wf-sp-hand { transform-origin: 46.5% 45.5%; animation: wfSpHand 1.1s cubic-bezier(.34,1.3,.5,1) .55s both; }
  .wf-mob-splash .wf-sp-wave {
    -webkit-mask: linear-gradient(90deg, #000 40%, transparent 60%) 100% 0 / 300% 100% no-repeat;
    mask: linear-gradient(90deg, #000 40%, transparent 60%) 100% 0 / 300% 100% no-repeat;
    animation: wfSpWave 1.3s cubic-bezier(.45,0,.25,1) 1.45s both;
  }
  .wf-mob-splash .wf-sp-shine {
    position: absolute; inset: 0;
    background: linear-gradient(115deg, transparent 40%, rgba(255,255,255,.75) 50%, transparent 60%) 150% 0 / 250% 100% no-repeat;
    -webkit-mask: url('{{ asset("images/workflow-logo.png") }}') center / 100% 100% no-repeat;
    mask: url('{{ asset("images/workflow-logo.png") }}') center / 100% 100% no-repeat;
    animation: wfSpShine .9s ease-in-out 2.75s both;
  }
  .wf-mob-splash .wf-sp-ring {
    position: absolute; left: 10%; right: 10%; bottom: -18px; height: 6px; border-radius: 50%;
    background: #22d3ee; filter: blur(7px);
    animation: wfSpRing 1.2s cubic-bezier(.32,.72,0,1) 2.4s both;
  }
  .wf-mob-splash .wf-sp-name { font-size: 36px; font-weight: 600; animation: wfSpRise .8s cubic-bezier(.32,.72,0,1) 2.65s both; }
  .wf-mob-splash .wf-sp-name span { color: #f59e0b; }
  @keyframes wfSpSweep { from { --wf-sweep: -25deg; } to { --wf-sweep: 360deg; } }
  @keyframes wfSpHand { from { transform: rotate(-120deg); opacity: 0; } 30% { opacity: 1; } to { transform: none; opacity: 1; } }
  @keyframes wfSpWave { from { -webkit-mask-position: 100% 0; mask-position: 100% 0; transform: translateX(-36px); opacity: 0; } 35% { opacity: 1; } to { -webkit-mask-position: 0 0; mask-position: 0 0; transform: none; opacity: 1; } }
  @keyframes wfSpShine { to { background-position: -50% 0; } }
  @keyframes wfSpRing { from { transform: scaleX(0); opacity: 0; } to { transform: scaleX(1); opacity: .8; } }
  @keyframes wfSpRise { from { transform: translateY(18px); opacity: 0; } }
  @media (prefers-reduced-motion: reduce) {
    .wf-mob-splash, .wf-mob-splash * { animation: none !important; transition: none !important; }
  }
}
</style>

<div class="wf-mob-splash done" id="wfMobSplash" aria-hidden="true">
  <div class="wf-sp-logo">
    <img class="wf-sp-dial" src="{{ asset('images/splash/dial.png') }}" alt="">
    <img class="wf-sp-hand" src="{{ asset('images/splash/hand.png') }}" alt="">
    <img class="wf-sp-wave" src="{{ asset('images/workflow-logo.png') }}" alt="">
    <div class="wf-sp-shine"></div>
    <div class="wf-sp-ring"></div>
  </div>
  <div class="wf-sp-name">Work<span>Flow</span></div>
</div>

<script>
(function() {
  if (window.innerWidth > 767) return;
  try {
    if (sessionStorage.getItem('wf-mob-splash-v2') === '1') return;
    sessionStorage.setItem('wf-mob-splash-v2', '1');
  } catch (e) {}
  var sp = document.getElementById('wfMobSplash');
  if (!sp) return;
  sp.classList.remove('done');
  sp.setAttribute('aria-hidden', 'false');
  var finish = function() {
    sp.classList.add('done');
    sp.setAttribute('aria-hidden', 'true');
  };
  sp.addEventListener('click', finish);
  setTimeout(finish, 4000);
})();
</script>
