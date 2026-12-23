<x-layouts.guest>
    <x-slot:title>Create Your Workspace</x-slot:title>
    <x-mobile-splash />

    <style>
      @media (min-width: 768px) {
        .card-lodge-capsule {
          margin-top: 28px !important;
          background: rgba(255, 255, 255, 0.96) !important;
          backdrop-filter: blur(18px) !important;
          border: 1px solid rgba(255, 255, 255, 0.85) !important;
          border-radius: 28px !important;
          box-shadow: 0 24px 54px rgba(0, 0, 0, 0.35) !important;
        }
        .card-lodge-capsule .bg-slate-50 {
          background: transparent !important;
          border: 0 !important;
          border-bottom: 1.5px solid #e2e8f0 !important;
          border-radius: 0 !important;
          padding: 6px 2px 10px !important;
          transition: border-color .2s;
        }
        .card-lodge-capsule .bg-slate-50:focus-within {
          border-bottom-color: #d97706 !important;
        }
        .card-lodge-capsule label { color: #64748b !important; font-size: 10.5px !important; letter-spacing: .08em !important; margin-bottom: 4px !important; }
        .card-lodge-capsule .bg-slate-50:focus-within label { color: #b45309 !important; }
        .card-lodge-capsule input { color: #0f172a !important; font-weight: 600 !important; font-size: 14px !important; outline: none !important; }
        .btn-lodge-primary:hover { transform: none !important; filter: brightness(0.97); }
      }
      .wf-mob-reg-head, .wf-mob-eye { display: none; }
      @media (max-width: 767px) {
        body {
          background: radial-gradient(80% 40% at 0% 12%, #104448 0%, transparent 100%),
                      radial-gradient(90% 40% at 100% 90%, #1d2149 0%, transparent 100%),
                      #0a0f1a !important;
          font-family: 'Outfit', system-ui, sans-serif !important;
        }
        .wf-desk-hero { display: none !important; }
        .wf-mob-reg-head { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; width: 100%; max-width: 390px; margin: 0 auto 16px; text-align: left; }
        .wf-mob-reg-head img { width: 72px; height: auto; }
        .wf-mob-reg-head h2 { font-size: 28px; font-weight: 600; color: #f5f1e3; margin: 0; }
        .wf-mob-reg-head p { font-size: 14px; color: #a9b8cc; margin: 0; }
        .card-lodge-capsule {
          max-width: 390px !important; border-radius: 24px !important; padding: 20px !important;
          background: rgba(30,41,64,.52) !important; border: 1px solid rgba(148,163,184,.16) !important;
          backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); color: #f5f1e3 !important;
        }
        .card-lodge-capsule .bg-slate-50 {
          background: transparent !important; border: 0 !important; padding: 0 !important;
        }
        .card-lodge-capsule label { color: #a9b8cc !important; margin-bottom: 6px; font-size: 12.5px !important; }
        .card-lodge-capsule input[type=text],
        .card-lodge-capsule input[type=email],
        .card-lodge-capsule input[type=password] {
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

    <div class="w-full max-w-4xl flex flex-col items-center">
        <div class="wf-mob-reg-head">
            <img src="{{ asset('images/workflow-logo.png') }}" alt="WorkFlow">
            <h2>Create account</h2>
            <p>Set up your workspace in under a minute.</p>
        </div>
        
        <!-- Hero Header -->
        <h1 class="wf-desk-hero text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-[1.1] font-['Plus_Jakarta_Sans'] max-w-3xl">
            Create Your <br class="hidden sm:inline">
            Custom <span class="text-[#F5E498] inline-block drop-shadow-md">WorkSpace</span>
        </h1>

        <p class="wf-desk-hero text-xs sm:text-sm text-white/90 max-w-lg mt-3 font-normal leading-relaxed">
            Configure Your Personal Shifts, Working Days, Break Durations, And Export Schedules In Seconds.
        </p>

        <div class="wf-desk-hero h-6"></div>

        @if($errors->any())
            <div class="mb-4 px-4 py-2.5 rounded-2xl bg-rose-950/80 border border-rose-400/40 text-rose-200 text-xs flex items-center gap-2 backdrop-blur-md">
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-400 shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <!-- Floating Registration Card Capsule -->
        <div class="card-lodge-capsule w-full max-w-2xl rounded-3xl p-6 sm:p-8 text-slate-800 shadow-2xl">
            <div id="wfRegWarn" class="hidden mb-4 px-4 py-2.5 rounded-2xl text-xs font-semibold flex items-center justify-between gap-2 shadow-lg" style="background:#dc2626;color:#ffffff;border:1px solid #b91c1c;">
                <span id="wfRegWarnText"></span>
            </div>
            <form id="wfRegForm" method="POST" action="{{ route('register') }}" class="space-y-4" novalidate>
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left">
                    <div class="px-3.5 py-2 rounded-2xl bg-slate-50 border border-slate-200">
                        <label for="name" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider">Full Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                               placeholder="Alexander Vance"
                               class="w-full bg-transparent border-0 p-0 text-slate-900 font-bold text-xs sm:text-sm focus:ring-0 placeholder-slate-400">
                    </div>

                    <div class="px-3.5 py-2 rounded-2xl bg-slate-50 border border-slate-200">
                        <label for="email" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider">Email Address *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               placeholder="alex@company.com"
                               class="w-full bg-transparent border-0 p-0 text-slate-900 font-bold text-xs sm:text-sm focus:ring-0 placeholder-slate-400">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left">
                    <div class="px-3.5 py-2 rounded-2xl bg-slate-50 border border-slate-200">
                        <label for="job_title" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider">Job Title</label>
                        <input type="text" id="job_title" name="job_title" value="{{ old('job_title') }}"
                               placeholder="Shift Lead / Operations"
                               class="w-full bg-transparent border-0 p-0 text-slate-900 font-bold text-xs sm:text-sm focus:ring-0 placeholder-slate-400">
                    </div>

                    <div class="px-3.5 py-2 rounded-2xl bg-slate-50 border border-slate-200">
                        <label for="company_name" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider">Company Name</label>
                        <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}"
                               placeholder="Apex Global"
                               class="w-full bg-transparent border-0 p-0 text-slate-900 font-bold text-xs sm:text-sm focus:ring-0 placeholder-slate-400">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left">
                    <div class="wf-mob-pw-wrap px-3.5 py-2 rounded-2xl bg-slate-50 border border-slate-200">
                        <label for="password" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider">Password *</label>
                        <input type="password" id="password" name="password" required
                               placeholder="••••••••"
                               class="w-full bg-transparent border-0 p-0 text-slate-900 font-bold text-xs sm:text-sm focus:ring-0 placeholder-slate-400">
                        <button type="button" class="wf-mob-eye" data-pw-toggle="password" aria-label="Show password">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>

                    <div class="wf-mob-pw-wrap px-3.5 py-2 rounded-2xl bg-slate-50 border border-slate-200">
                        <label for="password_confirmation" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider">Confirm Password *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               placeholder="••••••••"
                               class="w-full bg-transparent border-0 p-0 text-slate-900 font-bold text-xs sm:text-sm focus:ring-0 placeholder-slate-400">
                        <button type="button" class="wf-mob-eye" data-pw-toggle="password_confirmation" aria-label="Show password">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-lodge-primary w-full py-3.5 text-sm tracking-wide flex items-center justify-center space-x-2">
                        <span>Create Workspace & Start Setup</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-4 text-xs text-white/90">
            <span>Already have an account? <a href="{{ route('login') }}" class="text-[#F5E498] hover:underline font-bold">Sign In &rarr;</a></span>
        </div>

    </div>
    <script>
    (function() {
      var form = document.getElementById('wfRegForm'), warn = document.getElementById('wfRegWarn'), txt = document.getElementById('wfRegWarnText');
      if (form && warn && txt) {
        form.addEventListener('submit', function(e) {
          var missing = [];
          form.querySelectorAll('input[required]').forEach(function(inp) {
            var wrap = inp.closest('.bg-slate-50');
            if (!inp.value.trim()) {
              missing.push(inp.name.replace('_', ' '));
              if (wrap) wrap.style.borderBottomColor = '#ef4444';
            } else if (wrap) {
              wrap.style.borderBottomColor = '';
            }
          });
          if (missing.length) {
            e.preventDefault();
            txt.textContent = 'Please complete required fields: ' + missing.join(', ');
            warn.classList.remove('hidden');
          }
        });
      }
      if (window.innerWidth > 767) return;
      document.querySelectorAll('[data-pw-toggle]').forEach(function(b) {
        b.onclick = function() {
          var inp = document.getElementById(b.getAttribute('data-pw-toggle'));
          if (inp) inp.type = inp.type === 'password' ? 'text' : 'password';
        };
      });
      var f = document.querySelector('form[action*="register"]');
      if (f) f.addEventListener('submit', function() {
        try { sessionStorage.setItem('wf-mob-just-registered', '1'); } catch (e) {}
      });
    })();
    </script>
</x-layouts.guest>
