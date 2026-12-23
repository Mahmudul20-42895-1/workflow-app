<x-layouts.guest>
    <x-slot:title>Find Your Perfect Schedule</x-slot:title>
    <x-mobile-splash />

    <style>
      .btn-lodge-primary:hover { transform: none !important; filter: brightness(0.97); }
      @media (min-width: 768px) {
        .card-lodge-capsule input:focus { outline: none !important; box-shadow: none !important; }
        .card-lodge-capsule .border-r:focus-within { border-bottom: 1.5px solid #d97706; }
      }
      .wf-mob-welcome, .wf-mob-auth-head, .wf-mob-eye { display: none; }
      @media (max-width: 767px) {
        body {
          background: radial-gradient(80% 40% at 0% 12%, #104448 0%, transparent 100%),
                      radial-gradient(90% 40% at 100% 90%, #1d2149 0%, transparent 100%),
                      #0a0f1a !important;
          font-family: 'Outfit', system-ui, sans-serif !important;
        }
        .wf-desk-hero { display: none !important; }
        .wf-mob-welcome {
          display: flex; flex-direction: column; justify-content: space-between; gap: 20px;
          min-height: calc(100vh - 64px); width: 100%; max-width: 390px; margin: 0 auto;
          padding: calc(16px + env(safe-area-inset-top, 0px)) 8px calc(24px + env(safe-area-inset-bottom, 0px));
          text-align: left;
        }
        .wf-mob-welcome[hidden] { display: none !important; }
        .wf-mob-welcome .wf-mw-hero { flex: 1; display: grid; place-items: center; min-height: 220px; }
        .wf-mob-welcome .wf-mw-hero img { width: min(240px, 68vw); height: auto; filter: drop-shadow(0 18px 30px rgba(20,184,166,.25)); }
        .wf-mob-welcome h1 { font-size: 32px; font-weight: 600; line-height: 1.15; color: #f5f1e3; margin: 0; }
        .wf-mob-welcome p { font-size: 15px; line-height: 1.5; color: #a9b8cc; margin: 0; }
        .wf-mob-btn-pri {
          display: flex; align-items: center; justify-content: center;
          min-height: 52px; width: 100%; border-radius: 999px; border: 0;
          background: #14b8a6; color: #042f2e; font-size: 16px; font-weight: 600; text-decoration: none;
        }
        .wf-mob-btn-sec {
          display: flex; align-items: center; justify-content: center;
          min-height: 52px; width: 100%; border-radius: 999px;
          background: rgba(148,163,184,.12); border: 1px solid rgba(148,163,184,.18);
          color: #f5f1e3; font-size: 16px; font-weight: 600; cursor: pointer;
        }
        .wf-mob-login-wrap.mob-hide { display: none !important; }
        .wf-mob-auth-head { display: flex; flex-direction: column; align-items: flex-start; gap: 12px; width: 100%; max-width: 390px; margin: 0 auto 16px; text-align: left; }
        .wf-mob-auth-head img { width: 72px; height: auto; }
        .wf-mob-auth-head h2 { font-size: 28px; font-weight: 600; color: #f5f1e3; margin: 0; }
        .wf-mob-auth-head p { font-size: 14px; color: #a9b8cc; margin: 0; }
        .card-lodge-capsule {
          max-width: 390px !important; border-radius: 24px !important; padding: 20px !important;
          background: rgba(30,41,64,.52) !important; border: 1px solid rgba(148,163,184,.16) !important;
          backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); color: #f5f1e3 !important;
        }
        .card-lodge-capsule form > div { border: 0 !important; padding: 0 !important; margin-bottom: 12px; }
        .card-lodge-capsule label { color: #a9b8cc !important; margin-bottom: 6px; font-size: 12.5px !important; }
        .card-lodge-capsule input[type=email],
        .card-lodge-capsule input[type=password],
        .card-lodge-capsule input[type=text] {
          height: 52px !important; padding: 0 44px 0 14px !important; border-radius: 16px !important;
          background: rgba(10,15,26,.65) !important; border: 1px solid rgba(148,163,184,.22) !important;
          color: #f5f1e3 !important; font-size: 16px !important; font-weight: 400 !important;
        }
        .card-lodge-capsule .btn-lodge-primary {
          min-height: 52px !important; border-radius: 999px !important;
          background: #14b8a6 !important; color: #042f2e !important; font-size: 16px !important; font-weight: 600 !important;
        }
        .wf-mob-pw-wrap { position: relative; }
        .wf-mob-eye {
          display: grid !important; place-items: center; position: absolute; right: 4px; bottom: 4px;
          width: 44px; height: 44px; border: 0; background: transparent; color: #a9b8cc; cursor: pointer;
        }
      }
    </style>

    <!-- Mobile-only Welcome Screen -->
    <div class="wf-mob-welcome" id="wfMobWelcome">
        <div class="wf-mw-hero">
            <img src="{{ asset('images/workflow-logo.png') }}" alt="WorkFlow">
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;">
            <h1>Track your time.<br>Own your day.</h1>
            <p>Manage shifts, breaks, calendar and performance in one calm workspace.</p>
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;margin-top:8px;">
            <a href="{{ route('register') }}" class="wf-mob-btn-pri">Get started</a>
            <button type="button" class="wf-mob-btn-sec" id="wfMobShowLogin">I already have an account</button>
        </div>
    </div>

    <div class="wf-mob-login-wrap w-full max-w-5xl flex flex-col items-center" id="wfMobLoginWrap">
        <div class="wf-mob-auth-head">
            <img src="{{ asset('images/workflow-logo.png') }}" alt="WorkFlow">
            <h2>Welcome back</h2>
            <p>Sign in to continue to WorkFlow.</p>
        </div>
        
        <!-- Big Bold Hero Typography (Directly mirroring Dribbble Shot) -->
        <h1 class="wf-desk-hero text-4xl sm:text-6xl lg:text-7xl font-black text-white tracking-tight leading-[1.08] font-['Plus_Jakarta_Sans'] max-w-4xl">
            Find Your <br class="hidden sm:inline">
            Perfect <span class="text-[#F5E498] inline-block drop-shadow-md">Schedule</span>
        </h1>

        <p class="wf-desk-hero text-xs sm:text-sm text-white/90 max-w-xl mt-4 font-normal leading-relaxed">
            Discover Handpicked Shift Rotations In A Seamless Workspace. Unplug, Unwind, And Reconnect With What Matters Most.
        </p>

        <div class="wf-desk-hero h-8"></div>

        @if($errors->any())
            <div class="mb-4 px-4 py-2.5 rounded-2xl bg-rose-950/80 border border-rose-400/40 text-rose-200 text-xs flex items-center gap-2 backdrop-blur-md">
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-400 shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        @if(session('info'))
            <div class="mb-4 px-4 py-2.5 rounded-2xl bg-amber-950/80 border border-amber-400/40 text-amber-200 text-xs flex items-center gap-2 backdrop-blur-md">
                <i data-lucide="info" class="w-4 h-4 text-amber-400 shrink-0"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        <!-- Floating Capsule Form Bar (Modeled after the Dribbble Booking Bar) -->
        <div class="card-lodge-capsule w-full max-w-4xl rounded-3xl sm:rounded-full p-2.5 sm:p-3 text-slate-800 shadow-2xl">
            <form method="POST" action="{{ route('login') }}" class="flex flex-col sm:flex-row items-center justify-between gap-2.5 sm:gap-3">
                @csrf

                <!-- Email Segment -->
                <div class="w-full sm:flex-1 px-4 py-2 border-b sm:border-b-0 sm:border-r border-slate-200/90 text-left">
                    <label for="email" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
                        <i data-lucide="mail" class="w-3.5 h-3.5 text-slate-400"></i>
                        <span>Account Email</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', 'demo@workflow.io') }}" required autofocus
                           placeholder="you@company.com"
                           class="w-full bg-transparent border-0 p-0 text-slate-900 font-bold text-xs sm:text-sm focus:ring-0 placeholder-slate-400">
                </div>

                <!-- Password Segment -->
                <div class="wf-mob-pw-wrap w-full sm:flex-1 px-4 py-2 border-b sm:border-b-0 sm:border-r border-slate-200/90 text-left">
                    <label for="password" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-slate-400"></i>
                        <span>Password</span>
                    </label>
                    <input type="password" id="password" name="password" value="password123" required
                           placeholder="••••••••"
                           class="w-full bg-transparent border-0 p-0 text-slate-900 font-bold text-xs sm:text-sm focus:ring-0 placeholder-slate-400">
                    <button type="button" class="wf-mob-eye" id="wfMobLoginEye" aria-label="Show password">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>

                <!-- Remember Me Toggle -->
                <div class="hidden lg:flex items-center px-4 text-xs font-semibold text-slate-600">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="remember" checked class="rounded border-slate-300 text-slate-900 focus:ring-0">
                        <span class="text-[11px]">Remember</span>
                    </label>
                </div>

                <!-- Primary Action Button (Butter Yellow Pill like "Book Your Stay") -->
                <div class="w-full sm:w-auto">
                    <button type="submit" class="btn-lodge-primary w-full sm:w-auto px-8 py-3.5 text-xs sm:text-sm tracking-wide flex items-center justify-center space-x-2 whitespace-nowrap">
                        <span>Sign In to WorkFlow</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick Demo Switcher & Register Prompt -->
        <div class="mt-5 flex items-center space-x-4 text-xs text-white/90">
            <span class="lodge-glass-badge px-3 py-1 font-mono text-[11px]">
                Demo: <strong>demo@workflow.io</strong> / <strong>password123</strong>
            </span>
            <span class="text-white/40">•</span>
            <span>New user? <a href="{{ route('register') }}" class="text-[#F5E498] hover:underline font-bold">Create Account &rarr;</a></span>
        </div>

    </div>
    <script>
    (function() {
      if (window.innerWidth > 767) return;
      var w = document.getElementById('wfMobWelcome'), lw = document.getElementById('wfMobLoginWrap'), btn = document.getElementById('wfMobShowLogin');
      var hasErr = {{ $errors->any() ? 'true' : 'false' }};
      if (w && lw) {
        if (!hasErr) lw.classList.add('mob-hide');
        else w.hidden = true;
        if (btn) btn.onclick = function() { w.hidden = true; lw.classList.remove('mob-hide'); };
      }
      var eye = document.getElementById('wfMobLoginEye'), pw = document.getElementById('password');
      if (eye && pw) eye.onclick = function() { pw.type = pw.type === 'password' ? 'text' : 'password'; };
    })();
    </script>
</x-layouts.guest>
