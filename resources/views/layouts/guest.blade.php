<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'WorkFlow') }} - {{ $title ?? 'Smart Scheduling' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|plus-jakarta-sans:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0A0F17] text-slate-100 flex items-center justify-center p-2 sm:p-5 lg:p-7 font-sans selection:bg-[#F5E498] selection:text-slate-900">

    <!-- Grand White-Border Framed Canvas directly matching Dribbble Lodge Design -->
    <div class="lodge-canvas-frame w-full max-w-[1520px] min-h-[94vh] relative flex flex-col justify-between overflow-hidden bg-cover bg-center shadow-2xl p-6 sm:p-8 lg:p-12"
         style="background-image: linear-gradient(180deg, rgba(10, 16, 26, 0.45) 0%, rgba(10, 16, 26, 0.15) 35%, rgba(10, 16, 26, 0.6) 100%), url('/images/lodge-bg.jpg');">

        <!-- Top Navigation Bar inside the frame -->
        <header class="flex items-center justify-between z-20">
            <!-- Brand Logo with Golden Starburst -->
            <a href="/" class="flex items-center space-x-2.5 group">
                <div class="w-9 h-9 rounded-full bg-[#F5E498] flex items-center justify-center text-slate-900 shadow-md group-hover:scale-105 transition-transform">
                    <i data-lucide="sparkle" class="w-5 h-5 fill-slate-900 text-slate-900"></i>
                </div>
                <span class="text-xl font-extrabold text-white tracking-tight font-['Plus_Jakarta_Sans']">
                    Work<span class="text-[#F5E498]">Flow</span>
                </span>
            </a>

            <!-- Center Navigation Links -->
            <nav class="hidden md:flex items-center space-x-8 text-xs font-semibold text-white/90">
                <a href="{{ route('login') }}" class="hover:text-[#F5E498] transition-colors flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F5E498]"></span>
                    <span>Dashboard</span>
                </a>
                <a href="#features" class="hover:text-[#F5E498] transition-colors">Shifts</a>
                <a href="#rules" class="hover:text-[#F5E498] transition-colors">Break Rules</a>
                <a href="#spreadsheets" class="hover:text-[#F5E498] transition-colors">Excel Grid</a>
                <a href="#analytics" class="hover:text-[#F5E498] transition-colors">Analytics</a>
            </nav>

            <!-- Top Right Action Button -->
            <div>
                @if(request()->routeIs('login'))
                    <a href="{{ route('register') }}" class="btn-lodge-primary px-6 sm:px-8 py-2.5 text-xs tracking-wide">
                        Create Account
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-lodge-primary px-6 sm:px-8 py-2.5 text-xs tracking-wide">
                        Sign In
                    </a>
                @endif
            </div>
        </header>

        <!-- Main Center Hero & Form Section -->
        <main class="my-auto py-8 z-20 flex flex-col items-center text-center">
            {{ $slot }}
        </main>

        <!-- Bottom Status Bar with Map Widget & 4.9 Rating -->
        <footer class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 z-20 text-xs">
            
            <!-- Bottom Left Circular Widget (Inspired by Dribbble Map Circle) -->
            <div class="hidden sm:flex items-center space-x-3">
                <div class="w-14 h-14 rounded-full border-2 border-white/70 shadow-lg bg-white/20 backdrop-blur-md p-1 flex items-center justify-center overflow-hidden">
                    <div class="w-full h-full rounded-full bg-emerald-950/60 border border-emerald-400/40 flex items-center justify-center text-emerald-300">
                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="text-left">
                    <p class="font-bold text-white text-[11px] leading-tight">Live MySQL Sync</p>
                    <p class="text-[10px] text-white/70">Tenant Isolated</p>
                </div>
            </div>

            <!-- Center Subtext -->
            <p class="text-xs text-white/85 font-medium max-w-md text-center">
                Experience The Perfect Blend Of Flexible Scheduling & Accurate Time Calculations.
            </p>

            <!-- Bottom Right Rating Stars (Exact 4.9 from Dribbble shot) -->
            <div class="text-center sm:text-right">
                <div class="flex items-center justify-center sm:justify-end space-x-1.5 text-base font-extrabold text-[#F5E498]">
                    <span>&#9733;</span>
                    <span class="text-xl tracking-tight text-white font-['Plus_Jakarta_Sans']">4.9</span>
                </div>
                <p class="text-[11px] text-white/80">from 2,400+ shifts scheduled</p>
            </div>
        </footer>

    </div>

</body>
</html>
