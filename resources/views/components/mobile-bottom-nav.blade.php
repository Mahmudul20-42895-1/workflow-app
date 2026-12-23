@unless(request()->routeIs('setup.*'))
@php
    $u = auth()->user();
    $prof = $u?->employeeProfile;
    $fullName = $prof?->full_name ?: ($u?->name ?? 'User');
    $roleTitle = $prof?->job_title ?: 'Member';
    $avatarUrl = $u?->avatar ?: ($prof?->avatar_path ? asset('storage/' . $prof->avatar_path) : null);
    $parts = preg_split('/\s+/', trim($fullName));
    $initials = strtoupper(mb_substr($parts[0] ?? 'U', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
    if (mb_strlen($initials) < 2) {
        $initials = strtoupper(mb_substr($fullName, 0, 2));
    }

    $r = fn(string $p) => request()->routeIs($p);
    $currentPage = 'Overview';
    $currentTab = 'home';

    if ($r('schedules.*')) {
        $currentPage = 'Activity History'; $currentTab = 'home';
    } elseif ($r('calendar.*')) {
        $currentPage = 'Calendar'; $currentTab = 'tool';
    } elseif ($r('shifts.create')) {
        $currentPage = 'Create Shift'; $currentTab = 'tool';
    } elseif ($r('shifts.*')) {
        $currentPage = 'All Shift'; $currentTab = 'tool';
    } elseif ($r('notes.*')) {
        $currentPage = 'Note'; $currentTab = 'tool';
    } elseif ($r('reports.*')) {
        $currentPage = 'Performance'; $currentTab = 'stats';
    } elseif ($r('settings.*')) {
        $currentPage = 'Settings'; $currentTab = 'settings';
    }

    $wfRoutes = [
        'Overview'         => route('dashboard'),
        'Activity History' => route('schedules.index'),
        'Calendar'         => route('calendar.index'),
        'All Shift'        => route('shifts.index'),
        'Create Shift'     => route('shifts.create'),
        'Note'             => route('notes.index'),
        'Performance'      => route('reports.index'),
        'Settings'         => route('settings.schedule'),
        'Profile'          => route('settings.schedule') . '#profile',
    ];
@endphp

<style>
  @media (min-width: 768px) {
    .wf-nav, .wf-sheet, .wf-backdrop { display: none !important; }
  }

  /* ===== Thick iPhone Smoked-Black Liquid Glass bottom navigation ===== */
  .wf-nav, .wf-sheet, .wf-backdrop {
    --glass: rgba(24, 26, 32, .34);
    --edge: rgba(255, 255, 255, .28);
    --shine: rgba(255, 255, 255, .44);
    --text: #ffffff; --muted: #cbd5e1; --on: #ffffff; --onbg: rgba(0, 0, 0, .42); --solid: #0f172a;
  }
  body[data-theme="light"] .wf-nav,
  body[data-theme="light"] .wf-sheet,
  body[data-theme="light"] .wf-logo-pill,
  body.light .wf-nav,
  body.light .wf-sheet,
  body.light .wf-logo-pill {
    --glass: rgba(255, 255, 255, 0.68);
    --edge: #FFFFFF;
    --shine: rgba(255, 255, 255, 0.9);
    --text: var(--ink, #121212);
    --muted: var(--muted, #4F5562);
    --onbg: var(--ink, #121212);
    --on: #FFFFFF;
    --solid: rgba(255, 255, 255, 0.68);
    background: rgba(255, 255, 255, 0.68) !important;
    backdrop-filter: blur(18px) !important;
    -webkit-backdrop-filter: blur(18px) !important;
    border: 1.5px solid #FFFFFF !important;
    box-shadow: 0 10px 28px rgba(30, 40, 70, 0.18) !important;
  }
  body[data-theme="light"] .wf-nav button,
  body.light .wf-nav button {
    background: var(--soft, #F2F2EE) !important;
    color: var(--ink, #121212) !important;
    border: none !important;
    box-shadow: none !important;
  }
  body[data-theme="light"] .wf-nav button.active,
  body.light .wf-nav button.active {
    background: var(--ink, #121212) !important;
    color: #FFFFFF !important;
    border: none !important;
    box-shadow: none !important;
  }
  body[data-theme="light"] .wf-nav button.active svg,
  body.light .wf-nav button.active svg {
    color: var(--lime, #D4FF3F) !important;
    stroke: var(--lime, #D4FF3F) !important;
  }
  body[data-theme="light"] .wf-sheet button,
  body.light .wf-sheet button {
    background: var(--soft, #F2F2EE) !important;
    color: var(--ink, #121212) !important;
    border: none !important;
  }
  body[data-theme="light"] .wf-sheet button.active,
  body.light .wf-sheet button.active {
    background: var(--ink, #121212) !important;
    color: #FFFFFF !important;
    border: none !important;
  }
  .wf-nav, .wf-sheet {
    position: fixed; left: 16px; right: 16px; max-width: 440px; margin: 0 auto; box-sizing: border-box;
    background: var(--glass); border: 1.5px solid var(--edge);
    -webkit-backdrop-filter: blur(24px) saturate(210%); backdrop-filter: blur(24px) saturate(210%);
    box-shadow:
      0 18px 44px rgba(0,0,0,.46),
      inset 0 2px 2px var(--shine),
      inset 0 -2px 6px rgba(255,255,255,.18);
  }
  .wf-nav {
    z-index: 1002; bottom: calc(16px + env(safe-area-inset-bottom));
    left: 50%; right: auto; width: max-content; max-width: calc(100% - 24px);
    height: auto; padding: 6px; gap: 5px; border-radius: 999px;
    display: flex; align-items: center; justify-content: center;
    transform: translateX(-50%) scale(1) translateY(0);
    opacity: 1; pointer-events: auto;
    transition: transform .28s cubic-bezier(.25, .8, .25, 1), opacity .24s ease;
    will-change: transform, opacity;
  }
  .wf-nav.min {
    transform: translateX(-50%) scale(.86) translateY(8px);
    opacity: 0; pointer-events: none;
  }
  .wf-logo-pill {
    position: fixed; z-index: 1003;
    left: 50%; bottom: calc(16px + env(safe-area-inset-bottom));
    width: 58px; height: 58px; padding: 0; border-radius: 999px;
    background: linear-gradient(160deg, rgba(16,18,24,.82) 0%, rgba(8,10,15,.76) 100%);
    border: 1.5px solid rgba(255,255,255,.24);
    -webkit-backdrop-filter: blur(24px) saturate(210%); backdrop-filter: blur(24px) saturate(210%);
    box-shadow: 0 18px 44px rgba(0,0,0,.62), inset 0 1.5px 1px rgba(255,255,255,.32), inset 0 -2px 6px rgba(255,255,255,.10);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; touch-action: manipulation; -webkit-tap-highlight-color: transparent;
    transform: translateX(-50%) scale(.78) translateY(8px);
    opacity: 0; pointer-events: none;
    transition: transform .28s cubic-bezier(.25, .8, .25, 1), opacity .24s ease;
    will-change: transform, opacity;
  }
  .wf-logo-pill.show {
    transform: translateX(-50%) scale(1) translateY(0);
    opacity: 1; pointer-events: auto;
  }
  .wf-logo-pill:active { transform: translateX(-50%) scale(.92) !important; }
  .wf-logo-pill img { width: 34px; height: 32px; object-fit: contain; display: block; }
  @media (min-width: 768px) { .wf-logo-pill { display: none !important; } }
  .wf-nav button {
    width: 48px; height: 50px; flex: 0 0 auto;
    border: 1px solid rgba(255,255,255,.12); border-radius: 999px; padding: 0;
    background: rgba(255,255,255,.05); color: rgba(255,255,255,.78);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.12);
    display: flex; flex-direction: row; align-items: center; justify-content: center; gap: 8px;
    font: 500 13px system-ui, sans-serif; cursor: pointer;
    touch-action: manipulation; -webkit-tap-highlight-color: transparent;
    transition: width .32s cubic-bezier(.22, 1, .36, 1), background .22s ease, border-color .22s ease, transform .16s ease;
  }
  .wf-nav button:active { transform: scale(.92); }
  .wf-nav button b { display: none; font-weight: 600; }
  .wf-nav button.active {
    width: 108px; height: 50px; border-radius: 999px;
    background: rgba(0, 0, 0, .44);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, .20);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, .18), 0 4px 12px rgba(0, 0, 0, .28);
  }
  .wf-nav button.active b { display: inline; }
  .wf-nav svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; flex: none; }
  .wf-avatar {
    width: 38px !important; height: 38px !important; min-width: 38px !important; min-height: 38px !important;
    padding: 0 !important; border-radius: 50% !important; overflow: hidden !important; flex: none !important;
    background: rgba(255,255,255,.2); border: 1.5px solid rgba(255,255,255,.5); color: var(--text);
    display: flex !important; align-items: center; justify-content: center; font-size: 12px; font-weight: 700;
  }
  .wf-nav button.active .wf-avatar { width: 32px !important; height: 32px !important; min-width: 32px !important; min-height: 32px !important; }
  .wf-avatar img {
    width: 100% !important; height: 100% !important; min-width: 100% !important; min-height: 100% !important;
    max-width: none !important; object-fit: cover !important; object-position: 50% 20% !important;
    display: block !important; border-radius: 50% !important;
  }
  .wf-backdrop { position: fixed; z-index: 1000; inset: 0; background: rgba(2,27,77,.15); animation: wf-fade .22s ease-out; }
  .wf-sheet {
    z-index: 1001; bottom: calc(88px + env(safe-area-inset-bottom));
    width: max-content; max-width: calc(100% - 32px);
    display: flex; flex-direction: row; flex-wrap: wrap; justify-content: center; gap: 2px;
    padding: 5px; border-radius: 999px;
    transform-origin: bottom center;
    animation: wf-up .28s cubic-bezier(.22, 1, .36, 1);
  }
  .wf-sheet button {
    border: 1px solid transparent; padding: 0 14px; min-height: 44px; border-radius: 999px;
    background: transparent; color: var(--text); cursor: pointer;
    display: flex; flex-direction: row; align-items: center; justify-content: center; gap: 8px;
    font: 600 13px system-ui, sans-serif;
    touch-action: manipulation; -webkit-tap-highlight-color: transparent;
    transition: background .2s ease, border-color .2s ease, transform .15s ease;
  }
  .wf-sheet button span { display: none; }
  .wf-sheet button.active {
    background: var(--onbg); color: var(--on);
    border-color: var(--edge); box-shadow: inset 0 1px 1px var(--shine);
  }
  .wf-sheet[hidden], .wf-backdrop[hidden] { display: none !important; }
  @keyframes wf-fade { from { opacity: 0; } to { opacity: 1; } }
  @keyframes wf-up {
    from { opacity: 0; transform: translateY(12px) scale(.94); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
  }

  @media (prefers-reduced-motion: reduce) {
    .wf-nav, .wf-logo-pill, .wf-nav button, .wf-sheet { animation: none !important; transition: none !important; }
  }
</style>

<div class="wf-backdrop" id="wf-backdrop" hidden></div>
<div class="wf-sheet" id="wf-sheet" hidden></div>

<button type="button" class="wf-logo-pill" id="wf-logo-pill" aria-label="Open navigation">
  <img src="{{ asset('images/workflow-logo.png') }}" alt="WorkFlow">
</button>

<nav class="wf-nav" id="wf-bottom-nav" aria-label="Main">
  <button type="button" data-tab="home" aria-label="Home" class="{{ $currentTab === 'home' ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11l8-7 8 7v9H4zM9 16h6"/></svg><b>Home</b>
  </button>
  <button type="button" data-tab="tool" aria-label="Tool" class="{{ $currentTab === 'tool' ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v16H4zM4 10h16M8 3v4M16 3v4"/></svg><b>Tool</b>
  </button>
  <button type="button" data-tab="stats" aria-label="Stats" class="{{ $currentTab === 'stats' ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V11M12 20V4M19 20v-6"/></svg><b>Stats</b>
  </button>
  <button type="button" data-tab="settings" aria-label="Settings" class="{{ $currentTab === 'settings' ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9zM12 9a3 3 0 1 0 0 6a3 3 0 1 0 0-6"/></svg><b>Settings</b>
  </button>
  <button type="button" data-tab="me" aria-label="Me" class="{{ $currentTab === 'me' ? 'active' : '' }}">
    <span class="wf-avatar" id="wf-nav-avatar">
      @if($avatarUrl)
        <img src="{{ $avatarUrl }}" alt="{{ $fullName }}">
      @else
        {{ $initials }}
      @endif
    </span>
    <b>Me</b>
  </button>
</nav>

<form id="wf-mob-logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>

<script>
(function () {
  var routes = @json($wfRoutes);
  var menus = {
    home: { title: 'Dashboard', items: ['Overview', 'Activity History'] },
    tool: { title: 'Tool', items: ['Calendar', 'All Shift', 'Create Shift', 'Note'] },
    me: { title: @json($fullName . ' · ' . $roleTitle), items: ['Profile', 'Light mode', 'Log out'] }
  };
  var look = {
    'Overview': ['Overview', 'M3 12l9-8 9 8M5 10v10h14V10'],
    'Activity History': ['History', 'M3 12a9 9 0 1 0 3-6.7L3 8M3 3v5h5M12 7v5l3 2'],
    'Calendar': ['Calendar', 'M4 5h16v16H4zM4 10h16M8 3v4M16 3v4'],
    'All Shift': ['Shifts', 'M12 3a9 9 0 1 0 0 18a9 9 0 1 0 0-18M12 7v5l3 3'],
    'Create Shift': ['New', 'M12 5v14M5 12h14'],
    'Note': ['Note', 'M6 3h9l4 4v14H6zM14 3v5h5M9 13h7M9 17h5'],
    'Profile': ['Profile', 'M12 4a4 4 0 1 0 0 8a4 4 0 1 0 0-8M4 21a8 8 0 0 1 16 0'],
    'Light mode': ['Light', 'M12 8a4 4 0 1 0 0 8a4 4 0 1 0 0-8M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.5 1.5M17.5 17.5L19 19M19 5l-1.5 1.5M6.5 17.5L5 19'],
    'Dark mode': ['Dark', 'M20 14A8 8 0 0 1 10 4a8 8 0 1 0 10 10z'],
    'Log out': ['Logout', 'M9 4H5v16h4M15 8l4 4-4 4M19 12H9']
  };
  var direct = { stats: 'Performance', settings: 'Settings' };
  var page = @json($currentPage);
  var pageTab = @json($currentTab);
  var open = null;

  var sheet = document.getElementById('wf-sheet');
  var backdrop = document.getElementById('wf-backdrop');
  var nav = document.getElementById('wf-bottom-nav');
  if (!sheet || !backdrop || !nav) return;

  var tabs = nav.querySelectorAll('button[data-tab]');
  var logo = document.getElementById('wf-logo-pill');

  function setMinimized(min) {
    nav.classList.toggle('min', min);
    if (logo) logo.classList.toggle('show', min);
  }

  function isLightMode() {
    return document.body.getAttribute('data-theme') === 'light' || document.body.classList.contains('light');
  }

  function go(name, tab) {
    page = name;
    pageTab = tab;
    if (routes[name]) {
      window.location.href = routes[name];
    }
  }

  function render() {
    tabs.forEach(function (b) {
      b.classList.toggle('active', b.dataset.tab === (open || pageTab));
    });
    sheet.hidden = backdrop.hidden = !open;
    sheet.innerHTML = '';
    if (!open) return;
    sheet.setAttribute('aria-label', menus[open].title);
    menus[open].items.forEach(function (item) {
      var isTheme = item === 'Light mode';
      var label = isTheme && isLightMode() ? 'Dark mode' : item;
      var b = document.createElement('button');
      b.type = 'button';
      b.setAttribute('aria-label', label);
      b.innerHTML = '<span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="' + look[label][1] + '"/></svg></span>' + look[label][0];
      if (item === page) b.className = 'active';
      b.onclick = function () {
        if (isTheme) {
          var sbTheme = document.getElementById('sbTheme');
          if (sbTheme) sbTheme.click();
          else document.body.setAttribute('data-theme', isLightMode() ? 'dark' : 'light');
        } else if (item === 'Log out') {
          var sbLogout = document.getElementById('sbLogout');
          if (sbLogout) sbLogout.click();
          else document.getElementById('wf-mob-logout-form').submit();
        } else {
          go(item, open);
        }
        open = null;
        render();
      };
      sheet.appendChild(b);
    });
  }

  var lastHomeTap = 0;
  var manualMin = false;
  var scrollStillTimer = null;

  logo.onclick = function () {
    manualMin = false;
    setMinimized(false);
  };

  tabs.forEach(function (b) {
    b.onclick = function () {
      var tab = b.dataset.tab;
      if (tab === 'home') {
        var now = Date.now(), isDouble = now - lastHomeTap < 350;
        lastHomeTap = isDouble ? 0 : now;
        if (isDouble) { manualMin = true; open = null; render(); setMinimized(true); return; }
      } else {
        lastHomeTap = 0;
      }
      if (menus[tab]) open = open === tab ? null : tab;
      else { open = null; go(direct[tab], tab); }
      render();
    };
  });

  // Scroll auto-collapse disabled (keep bottom navigation bar visible while scrolling)
  function onScrollActivity() {
    if (open) { open = null; render(); }
  }
  window.addEventListener('scroll', onScrollActivity, { passive: true });

  backdrop.onclick = function () { open = null; render(); };
  render();

  // Sync user's uploaded profile picture from server avatar, wtd-profile storage, API, or live upload event
  (function syncNavAvatar() {
    var avEl = document.getElementById('wf-nav-avatar');
    if (!avEl) return;
    function applyPhoto(src) {
      if (!src || typeof src !== 'string') return;
      avEl.innerHTML = '<img src="' + src.replace(/"/g, '&quot;') + '" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;">';
    }
    window.addEventListener('wf-avatar-updated', function (ev) {
      if (ev && ev.detail) applyPhoto(ev.detail);
    });
    if (avEl.querySelector('img')) return;
    try {
      var raw = (window.wfUserStorage ? window.wfUserStorage.getItem('wtd-profile') : null) || localStorage.getItem('wtd-profile');
      if (raw) {
        var p = JSON.parse(raw);
        if (p && (p.photo || p.avatar || p.img)) { applyPhoto(p.photo || p.avatar || p.img); return; }
      }
    } catch (e) {}
    fetch('/api/user-data/wtd-profile', { credentials: 'same-origin' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) {
        var val = d && (d.value || d.data || d);
        if (typeof val === 'string') { try { val = JSON.parse(val); } catch (e) {} }
        if (val && (val.photo || val.avatar || val.img)) applyPhoto(val.photo || val.avatar || val.img);
      })
      .catch(function () {});
  })();
})();
</script>
@endunless
