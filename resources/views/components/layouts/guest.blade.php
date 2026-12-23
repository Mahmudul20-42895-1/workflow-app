<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'WorkFlow') }} - {{ $title ?? 'Smart Scheduling' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/workflow-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/workflow-logo.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|plus-jakarta-sans:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
      @view-transition { navigation: auto; }
      ::view-transition-old(root), ::view-transition-new(root) { animation-duration: .45s; animation-timing-function: cubic-bezier(.22,1,.36,1); }
      @keyframes wfFadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
      main { animation: wfFadeIn .48s cubic-bezier(.22,1,.36,1) both; }
      @media (max-width: 767px) {
        .lodge-canvas-frame {
          background-image: none !important;
          background: transparent !important;
          padding: 0 !important;
          min-height: 100dvh !important;
        }
        .lodge-canvas-frame > header,
        .lodge-canvas-frame > div.h-4 {
          display: none !important;
        }
        .lodge-canvas-frame > main {
          margin: 0 !important;
          padding: 0 16px !important;
          flex: 1 1 auto;
          width: 100%;
          justify-content: center;
        }
      }
    </style>
</head>
<body class="min-h-screen bg-[#0A0F17] text-slate-100 flex items-center justify-center p-0 font-sans selection:bg-[#F5E498] selection:text-slate-900">

    <!-- Full-screen Canvas -->
    <div class="lodge-canvas-frame w-full max-w-none min-h-screen relative flex flex-col justify-between overflow-hidden bg-cover bg-center p-6 sm:p-8 lg:p-12" style="border-radius:0;border:0;box-shadow:none;background-image: linear-gradient(180deg, rgba(10, 16, 26, 0.45) 0%, rgba(10, 16, 26, 0.15) 35%, rgba(10, 16, 26, 0.6) 100%), url('/images/lodge-bg.jpg');">

        <!-- Top Navigation Bar inside the frame -->
        <header class="flex items-center justify-between z-20">
            <!-- Brand Logo with Golden Starburst -->
            <a href="/" class="flex items-center space-x-2.5 group">
                <img src="{{ asset('images/workflow-logo.png') }}" alt="WorkFlow" class="w-9 h-9 rounded-full object-cover shadow-md group-hover:scale-105 transition-transform">
                <span class="text-xl font-extrabold text-white tracking-tight font-['Plus_Jakarta_Sans']">
                    Work<span class="text-[#F5E498]">Flow</span>
                </span>
            </a>

            <!-- Center Navigation Links -->
            <nav class="hidden md:flex items-center space-x-8 text-xs font-semibold text-white/90">
                <a href="{{ route('login') }}" class="hover:text-[#F5E498] transition-colors flex items-center gap-1.5">
                    @if(request()->routeIs('login'))<span class="w-1.5 h-1.5 rounded-full bg-[#F5E498]"></span>@endif
                    <span>Home</span>
                </a>
                <a href="{{ route('docs.overview', 'shifts') }}" class="hover:text-[#F5E498] transition-colors">Shifts</a>
                <a href="{{ route('docs.overview', 'break-rules') }}" class="hover:text-[#F5E498] transition-colors">Break Rules</a>
                <a href="{{ route('docs.overview', 'excel-grid') }}" class="hover:text-[#F5E498] transition-colors">Excel Grid</a>
                <a href="{{ route('docs.overview', 'analytics') }}" class="hover:text-[#F5E498] transition-colors">Analytics</a>
            </nav>

            <div class="hidden md:block w-28"></div>
        </header>

        <!-- Main Center Hero & Form Section -->
        <main class="my-auto py-8 z-20 flex flex-col items-center text-center">
            {{ $slot }}
        </main>

        <!-- Bottom Spacer -->
        <div class="h-4"></div>

    </div>

</body>
</html>
