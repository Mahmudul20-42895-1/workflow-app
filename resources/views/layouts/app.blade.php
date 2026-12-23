<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark"
      x-data="{ darkMode: true }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'WorkFlow') }} - {{ $title ?? 'Smart Schedule & Shift Management' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|plus-jakarta-sans:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="min-h-screen bg-[#0C121C] text-slate-100 flex overflow-x-hidden font-sans selection:bg-[#F5E498] selection:text-slate-900"
      x-data="sidebarApp()"
      x-init="init()"
      @keydown.escape.window="closeSidebar()">

    <!-- Page Transition Overlay -->
    <div x-data="{ pageLoaded: false }"
         x-init="$nextTick(() => pageLoaded = true)"
         x-show="!pageLoaded"
         x-transition:leave="transition-opacity ease-out duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-[#0C121C] z-[100] pointer-events-none"
         style="display:none;"></div>

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="mobileOpen" 
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileOpen = false" 
         class="fixed inset-0 bg-black/70 z-40 lg:hidden backdrop-blur-sm"
         style="display: none;"></div>

    <!-- ===================== SIDEBAR ===================== -->
    <aside
        :class="[
            'fixed inset-y-0 left-0 z-50 flex flex-col justify-between border-r border-slate-800/80 shadow-2xl transition-all sidebar-ease',
            expanded ? 'w-72' : 'w-[68px]',
            mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
        ]"
        class="bg-[#101826]"
        @mouseenter="hoverSidebar()"
        @mouseleave="leaveSidebar()"
        role="navigation"
        aria-label="Main navigation">
        
        <div class="flex flex-col flex-1 overflow-hidden">

            <!-- ===== Brand / Hamburger Header ===== -->
            <div class="h-20 flex items-center px-4 border-b border-slate-800/60 bg-[#0C121C] shrink-0">
                
                <!-- Hamburger Icon (always visible) -->
                <button
                    @mouseenter="hamburgerHover = true"
                    @mouseleave="hamburgerHover = false"
                    @click="toggleSidebar()"
                    @focus="hamburgerHover = true"
                    @blur="hamburgerHover = false"
                    :class="hamburgerHover ? 'scale-[1.12] shadow-[0_0_16px_rgba(45,212,191,0.35)]' : 'scale-100'"
                    class="relative w-10 h-10 rounded-xl flex flex-col items-center justify-center gap-[5px] transition-all duration-150 sidebar-ease focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-400/60 shrink-0 group"
                    :aria-expanded="expanded.toString()"
                    aria-controls="sidebar-nav"
                    aria-label="Toggle sidebar">
                    
                    <!-- Animated Hamburger Lines -->
                    <span :class="[
                        'block h-[2px] rounded-full transition-all duration-200 sidebar-ease',
                        hamburgerHover ? 'bg-teal-400 w-5' : 'bg-slate-400 w-5',
                        expanded ? 'rotate-45 translate-y-[7px]' : ''
                    ]"></span>
                    <span :class="[
                        'block h-[2px] rounded-full transition-all duration-200 sidebar-ease',
                        hamburgerHover ? 'bg-teal-400' : 'bg-slate-400',
                        expanded ? 'opacity-0 w-0' : 'w-4 opacity-100'
                    ]"></span>
                    <span :class="[
                        'block h-[2px] rounded-full transition-all duration-200 sidebar-ease',
                        hamburgerHover ? 'bg-teal-400 w-5' : 'bg-slate-400 w-5',
                        expanded ? '-rotate-45 -translate-y-[7px]' : ''
                    ]"></span>
                </button>

                <!-- Brand (fades in when expanded) -->
                <a href="{{ route('dashboard') }}"
                   :class="expanded ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-3 pointer-events-none'"
                   class="flex items-center space-x-3 ml-3 transition-all duration-200 sidebar-ease whitespace-nowrap">
                    <div class="w-9 h-9 rounded-full bg-[#F5E498] flex items-center justify-center text-slate-900 shadow-md shrink-0">
                        <i data-lucide="sparkle" class="w-4 h-4 fill-slate-900 text-slate-900"></i>
                    </div>
                    <div>
                        <span class="text-lg font-black tracking-tight text-white flex items-center gap-0.5 font-['Plus_Jakarta_Sans']">
                            Work<span class="text-[#F5E498]">Flow</span>
                        </span>
                        <p class="text-[9px] uppercase tracking-wider text-slate-500 font-semibold">Smart Scheduling</p>
                    </div>
                </a>

                <!-- Mobile Close -->
                <button @click="mobileOpen = false"
                        class="lg:hidden ml-auto text-slate-400 hover:text-white p-1 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-400/60">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- ===== Navigation Links ===== -->
            <nav id="sidebar-nav" class="flex-1 py-4 px-2.5 space-y-0.5 overflow-y-auto overflow-x-hidden sidebar-scrollbar" role="menubar">
                
                <!-- Section: Overview -->
                <div :class="expanded ? 'opacity-100' : 'opacity-0'"
                     class="px-3 pt-1 pb-2 text-[10px] font-bold tracking-widest uppercase text-slate-500 transition-opacity duration-200 sidebar-ease whitespace-nowrap select-none">
                    Overview
                </div>
                
                @php
                    $navItems = [
                        [
                            'label' => 'Dashboard',
                            'icon' => 'layout-dashboard',
                            'route' => 'dashboard',
                            'match' => 'dashboard',
                        ],
                        [
                            'label' => 'Schedule Management',
                            'section' => true,
                        ],
                        [
                            'label' => 'Excel Schedule Grid',
                            'icon' => 'table',
                            'route' => 'schedules.index',
                            'match' => 'schedules.*',
                        ],
                        [
                            'label' => 'Calendar View',
                            'icon' => 'calendar',
                            'route' => 'calendar.index',
                            'match' => 'calendar.*',
                        ],
                        [
                            'label' => 'Shift Config',
                            'icon' => 'clock',
                            'route' => 'shifts.index',
                            'match' => 'shifts.*',
                            'children' => [
                                ['label' => 'All Shifts', 'route' => 'shifts.index', 'match' => 'shifts.index'],
                                ['label' => 'Create Shift', 'route' => 'shifts.create', 'match' => 'shifts.create'],
                            ],
                        ],
                        [
                            'label' => 'Notes',
                            'icon' => 'sticky-note',
                            'route' => 'notes.index',
                            'match' => 'notes.*',
                        ],
                        [
                            'label' => 'Insights & Tools',
                            'section' => true,
                        ],
                        [
                            'label' => 'Analytics & Reports',
                            'icon' => 'bar-chart-3',
                            'route' => 'reports.index',
                            'match' => 'reports.*',
                        ],
                    ];
                @endphp

                @foreach($navItems as $idx => $item)
                    @if(!empty($item['section']))
                        <!-- Section Header -->
                        <div :class="expanded ? 'opacity-100' : 'opacity-0'"
                             class="px-3 pt-5 pb-2 text-[10px] font-bold tracking-widest uppercase text-slate-500 transition-opacity duration-200 sidebar-ease whitespace-nowrap select-none">
                            {{ $item['label'] }}
                        </div>
                    @else
                        @php
                            $isActive = request()->routeIs($item['match']);
                            $hasChildren = !empty($item['children']);
                        @endphp

                        <!-- Nav Item: {{ $item['label'] }} -->
                        <div class="relative group" x-data="{ subOpen: {{ $isActive && $hasChildren ? 'true' : 'false' }}, tooltipVisible: false, tooltipTimer: null }">
                            
                            <!-- Active Indicator Bar (3px cyan left border) -->
                            @if($isActive)
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-7 bg-teal-400 rounded-r-full shadow-[0_0_8px_rgba(45,212,191,0.5)] z-10"></div>
                            @endif

                            <a href="{{ route($item['route']) }}"
                               @if($hasChildren)
                                   @click.prevent="subOpen = !subOpen"
                               @endif
                               @mouseenter="
                                   if (!expanded) {
                                       tooltipTimer = setTimeout(() => { tooltipVisible = true }, 300);
                                   }
                               "
                               @mouseleave="
                                   clearTimeout(tooltipTimer);
                                   tooltipVisible = false;
                               "
                               @focus="if (!expanded) { tooltipTimer = setTimeout(() => { tooltipVisible = true }, 300); }"
                               @blur="clearTimeout(tooltipTimer); tooltipVisible = false;"
                               class="relative flex items-center rounded-xl text-[13px] font-medium transition-all duration-200 sidebar-ease focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-400/40
                                   {{ $isActive 
                                       ? 'bg-gradient-to-r from-[#0A1A24] to-[#0D2232] text-teal-300 shadow-sm' 
                                       : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-100' }}"
                               :class="expanded ? 'px-3.5 py-2.5 gap-3' : 'px-0 py-2.5 justify-center'"
                               role="menuitem"
                               @if($isActive) aria-current="page" @endif>
                                
                                <!-- Icon -->
                                <span class="shrink-0 w-5 h-5 flex items-center justify-center transition-transform duration-200 sidebar-ease
                                    {{ $isActive ? 'text-teal-400' : 'text-slate-500 group-hover:text-teal-400 group-hover:scale-105' }}">
                                    <i data-lucide="{{ $item['icon'] }}" class="w-[18px] h-[18px]"></i>
                                </span>

                                <!-- Label (fades in when expanded) -->
                                <span :class="expanded ? 'opacity-100 translate-x-0 w-auto' : 'opacity-0 -translate-x-2 w-0 overflow-hidden'"
                                      class="transition-all duration-200 sidebar-ease whitespace-nowrap font-semibold">
                                    {{ $item['label'] }}
                                </span>

                                <!-- Submenu Arrow -->
                                @if($hasChildren)
                                    <span :class="[
                                        expanded ? 'opacity-100 ml-auto' : 'opacity-0 w-0',
                                        subOpen ? 'rotate-90' : 'rotate-0'
                                    ]"
                                    class="transition-all duration-200 sidebar-ease shrink-0">
                                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                    </span>
                                @endif
                            </a>

                            <!-- Tooltip (collapsed state only) -->
                            <div x-show="tooltipVisible && !expanded"
                                 x-transition:enter="transition-opacity duration-200 ease-out"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition-opacity duration-150 ease-in"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 class="absolute left-full top-1/2 -translate-y-1/2 ml-3 z-[60] px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs font-semibold text-slate-200 shadow-xl whitespace-nowrap pointer-events-none select-none"
                                 style="display:none;"
                                 role="tooltip">
                                {{ $item['label'] }}
                                <div class="absolute right-full top-1/2 -translate-y-1/2 w-0 h-0 border-y-[5px] border-y-transparent border-r-[6px] border-r-slate-700"></div>
                            </div>

                            <!-- Submenu (expanded only) -->
                            @if($hasChildren)
                                <div x-show="subOpen && expanded"
                                     x-transition:enter="transition-all duration-300 ease-out"
                                     x-transition:enter-start="opacity-0 max-h-0"
                                     x-transition:enter-end="opacity-100 max-h-40"
                                     x-transition:leave="transition-all duration-200 ease-in"
                                     x-transition:leave-start="opacity-100 max-h-40"
                                     x-transition:leave-end="opacity-0 max-h-0"
                                     class="overflow-hidden ml-8 mt-0.5 space-y-0.5"
                                     style="display:none;"
                                     role="menu">
                                    @foreach($item['children'] as $child)
                                        @php $childActive = request()->routeIs($child['match']); @endphp
                                        <a href="{{ route($child['route']) }}"
                                           class="block px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200 sidebar-ease
                                               {{ $childActive 
                                                   ? 'text-teal-300 bg-teal-500/10' 
                                                   : 'text-slate-500 hover:text-slate-200 hover:bg-slate-800/40' }}"
                                           role="menuitem"
                                           @if($childActive) aria-current="page" @endif>
                                            <span class="flex items-center gap-2">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $childActive ? 'bg-teal-400' : 'bg-slate-600' }}"></span>
                                                {{ $child['label'] }}
                                            </span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </nav>
        </div>

        <!-- ===== User Profile Footer ===== -->
        <div class="border-t border-slate-800/70 bg-[#0C121C] shrink-0" x-data="{ profileOpen: false }">
            <div class="relative">
                <!-- Profile Dropdown (pops up above) -->
                <div x-show="profileOpen && expanded"
                     x-transition:enter="transition-all duration-200 ease-out"
                     x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition-all duration-150 ease-in"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                     @click.away="profileOpen = false"
                     class="absolute bottom-full left-2 right-2 mb-1 py-1 rounded-xl bg-[#141E2E] border border-slate-700/80 shadow-2xl z-50 overflow-hidden"
                     style="display:none;"
                     role="menu">
                    
                    <a href="{{ route('settings.schedule') }}"
                       class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-300 hover:bg-slate-800/60 hover:text-teal-300 transition-colors duration-150"
                       role="menuitem">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                        <span>Settings</span>
                    </a>
                    <div class="border-t border-slate-700/50 my-1"></div>
                    <form action="{{ route('logout') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition-colors duration-150 w-full text-left"
                                role="menuitem">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>

                <!-- Profile Button -->
                <button @click="profileOpen = !profileOpen"
                        class="w-full p-3.5 flex items-center transition-all duration-200 sidebar-ease focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-400/40 hover:bg-slate-800/30"
                        :class="expanded ? 'gap-3' : 'justify-center'"
                        :aria-expanded="profileOpen.toString()">
                    
                    <!-- Avatar -->
                    <div class="w-9 h-9 rounded-full bg-[#F5E498] flex items-center justify-center font-bold text-sm text-slate-900 shrink-0 shadow-md">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>

                    <!-- Name & Title (fades in) -->
                    <div :class="expanded ? 'opacity-100 translate-x-0 flex-1' : 'opacity-0 -translate-x-2 w-0 overflow-hidden'"
                         class="transition-all duration-200 sidebar-ease text-left overflow-hidden">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'User' }}</p>
                        <p class="text-[10px] text-slate-500 truncate">{{ auth()->user()->employeeProfile->job_title ?? 'Employee' }}</p>
                    </div>

                    <!-- Expand icon -->
                    <span :class="expanded ? 'opacity-100' : 'opacity-0 w-0'"
                          class="transition-all duration-200 sidebar-ease shrink-0">
                        <i data-lucide="chevron-up" class="w-4 h-4 text-slate-500 transition-transform duration-200"
                           :class="profileOpen ? 'rotate-180' : ''"></i>
                    </span>
                </button>
            </div>
        </div>
    </aside>

    <!-- ===================== MAIN CONTENT ===================== -->
    <div :class="expanded ? 'lg:pl-72' : 'lg:pl-[68px]'"
         class="flex-1 flex flex-col min-h-screen transition-all duration-300 sidebar-ease">
        
        <!-- Flash Notifications -->
        @if(session('success'))
            <div class="mx-6 mt-4 p-4 rounded-2xl bg-emerald-950/70 border border-emerald-500/40 text-emerald-200 text-xs font-semibold flex items-center space-x-3 shadow-lg backdrop-blur-md">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-400 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mx-6 mt-4 p-4 rounded-2xl bg-rose-950/70 border border-rose-500/40 text-rose-200 text-xs font-semibold flex items-center space-x-3 shadow-lg backdrop-blur-md">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-400 shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('info'))
            <div class="mx-6 mt-4 p-4 rounded-2xl bg-amber-950/70 border border-amber-500/40 text-amber-200 text-xs font-semibold flex items-center space-x-3 shadow-lg backdrop-blur-md">
                <i data-lucide="info" class="w-5 h-5 text-amber-400 shrink-0"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        <!-- Main Page Content with fade-in -->
        <main class="flex-1 p-3 sm:p-5 lg:p-6 w-full"
              x-data="{ show: false }"
              x-init="$nextTick(() => show = true)"
              x-bind:class="show ? 'opacity-100' : 'opacity-0'"
              class="transition-opacity duration-300 ease-out">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="py-5 px-8 border-t border-slate-800/50 text-center text-xs text-slate-400 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div>WorkFlow &copy; {{ date('Y') }} — Premium Work Schedule & Shift Management</div>
            <div class="text-[11px] text-slate-400">Lodge-Inspired UI • Accurate Calculation Engine • MySQL Source of Truth</div>
        </footer>
    </div>

    <!-- ===================== ALPINE SIDEBAR LOGIC ===================== -->
    <script>
        function sidebarApp() {
            return {
                expanded: false,
                mobileOpen: false,
                hamburgerHover: false,
                collapseTimer: null,
                prefersReducedMotion: false,

                init() {
                    // Detect reduced motion preference
                    const mql = window.matchMedia('(prefers-reduced-motion: reduce)');
                    this.prefersReducedMotion = mql.matches;
                    mql.addEventListener('change', (e) => {
                        this.prefersReducedMotion = e.matches;
                    });

                    // Re-render lucide icons whenever Alpine updates the DOM
                    this.$watch('expanded', () => {
                        this.$nextTick(() => {
                            if (window.renderIcons) window.renderIcons();
                        });
                    });
                    this.$watch('mobileOpen', (val) => {
                        if (val) {
                            this.expanded = true;
                            this.$nextTick(() => {
                                if (window.renderIcons) window.renderIcons();
                            });
                        }
                    });
                },

                hoverSidebar() {
                    if (window.innerWidth < 1024) return; // Skip on mobile
                    clearTimeout(this.collapseTimer);
                    this.expanded = true;
                },

                leaveSidebar() {
                    if (window.innerWidth < 1024) return;
                    clearTimeout(this.collapseTimer);
                    this.collapseTimer = setTimeout(() => {
                        this.expanded = false;
                    }, 200); // 200ms collapse delay
                },

                toggleSidebar() {
                    if (window.innerWidth < 1024) {
                        this.mobileOpen = !this.mobileOpen;
                    } else {
                        clearTimeout(this.collapseTimer);
                        this.expanded = !this.expanded;
                    }
                },

                closeSidebar() {
                    this.expanded = false;
                    this.mobileOpen = false;
                }
            };
        }
    </script>

    @stack('scripts')
</body>
</html>
