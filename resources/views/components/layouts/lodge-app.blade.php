<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'WorkFlow' }} — WorkFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('components.user-storage')
    <style>
      :root { --gold:#f6e39a; --ink:#111827; --panel:rgba(9,13,21,0.9); --bd:rgba(255,255,255,0.14); }
      body {
        margin:0; min-height:100dvh; color:#fff; font-family:'Inter',system-ui,sans-serif;
        background-color:#0b0f17;
        background-image:linear-gradient(180deg, rgba(9,13,21,.68) 0%, rgba(9,13,21,.76) 100%), url('/images/lodge-bg.jpg');
        background-size:cover; background-position:center; background-attachment:fixed;
      }
      .la-nav {
        position:sticky; top:0; z-index:40;
        display:flex; align-items:center; justify-content:space-between; gap:16px;
        padding:16px 32px; background:rgba(9,13,21,0.88);
        border-bottom:1px solid var(--bd); backdrop-filter:blur(12px);
      }
      .la-logo { display:flex; align-items:center; gap:10px; font:800 20px 'Plus Jakarta Sans',sans-serif; color:#fff; text-decoration:none; }
      .la-logo i { width:34px; height:34px; border-radius:50%; background:var(--gold); color:var(--ink); display:grid; place-items:center; font-style:normal; }
      .la-logo b { color:var(--gold); }
      .la-menu { display:flex; align-items:center; gap:26px; font-size:13px; font-weight:600; }
      .la-menu a { color:rgba(255,255,255,.85); text-decoration:none; display:inline-flex; align-items:center; gap:7px; transition:color .15s; }
      .la-menu a:hover, .la-menu a.on { color:var(--gold); }
      .la-dot { width:6px; height:6px; border-radius:50%; background:var(--gold); display:inline-block; }
      .la-btn { padding:8px 18px; border-radius:99px; background:var(--gold); color:var(--ink); font:700 12.5px 'Inter',sans-serif; border:0; cursor:pointer; text-decoration:none; }
      .la-btn:hover { filter:brightness(1.05); }
      .la-wrap { max-width:1280px; margin:0 auto; padding:28px 24px 48px; }
      .la-panel { background:var(--panel); border:1px solid var(--bd); border-radius:18px; backdrop-filter:blur(12px); }
      @media (max-width:860px) {
        .la-nav { padding:14px 16px; flex-wrap:wrap; }
        .la-menu { order:3; width:100%; overflow-x:auto; gap:16px; padding-top:8px; border-top:1px solid rgba(255,255,255,.08); }
        .la-wrap { padding:20px 14px 40px; }
      }
    </style>
    @stack('styles')
</head>
<body>
    @php
      $navItems = [
        ['label' => 'Dashboard',   'route' => 'dashboard',        'match' => 'dashboard'],
        ['label' => 'Shifts',      'route' => 'shifts.index',     'match' => 'shifts.*'],
        ['label' => 'Break Rules', 'route' => 'settings.schedule','match' => 'settings.*'],
        ['label' => 'Excel Grid',  'route' => 'schedules.index',  'match' => 'schedules.*'],
        ['label' => 'Analytics',   'route' => 'reports.index',    'match' => 'reports.*'],
      ];
    @endphp
    <header class="la-nav">
        <a href="{{ route('dashboard') }}" class="la-logo">
            <i><svg width="16" height="16" viewBox="0 0 24 24" fill="#111827"><path d="M12 1c1 7.5 3.5 10 11 11-7.5 1-10 3.5-11 11-1-7.5-3.5-10-11-11 7.5-1 10-3.5 11-11z"/></svg></i>
            <span>Work<b>Flow</b></span>
        </a>
        <nav class="la-menu" aria-label="Main Navigation">
            @foreach ($navItems as $item)
                @php($active = request()->routeIs($item['match']))
                <a href="{{ route($item['route']) }}" class="{{ $active ? 'on' : '' }}">
                    @if($active)<span class="la-dot" aria-hidden="true"></span>@endif
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="la-btn">Log out</button>
        </form>
    </header>

    <main class="la-wrap">
        {{ $slot }}
    </main>

    @stack('scripts')
</body>
</html>
