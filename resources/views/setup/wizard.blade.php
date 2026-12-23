<x-layouts.app>
    <x-slot:title>Setup Wizard</x-slot:title>
    <x-slot:header>Schedule Setup</x-slot:header>

    @push('styles')
    <style>
      .wf-wiz-mob, #wfMobFormDlg { display: none; }
      #wfMobFormDlg[open] {
        display: block !important; width: 100%; max-width: 420px; margin: auto;
        padding: 16px; border: 1px solid #2b3950; border-radius: 20px;
        background: #182235; color: #e8edf5; box-shadow: 0 18px 48px rgba(0,0,0,.65);
      }
      #wfMobFormDlg::backdrop { background: rgba(3,7,18,.65); backdrop-filter: blur(4px); }
      #wfMobFormDlg button { height: 36px; font-size: 13px; background: #0f1727; color: #e8edf5; border: 0; border-radius: 9px; cursor: pointer; }
      #wfMobFormDlg button.sel { background: #2dd4bf; color: #04211d; font-weight: 700; }
      #wfMobFormDlg button.ok { background: #f5c518; color: #1a1500; width: 100%; height: 42px; margin-top: 12px; font-size: 15px; font-weight: 700; }
      #wfMobFormDlg .head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; font-weight: 700; }
      #wfMobFormDlg .g { display: grid; gap: 5px; text-align: center; }
      #wfMobFormDlg .g6 { grid-template-columns: repeat(6, 1fr); }
      #wfMobFormDlg .g4 { grid-template-columns: repeat(4, 1fr); }
      #wfMobFormDlg .g2 { grid-template-columns: 1fr 1fr; }
      #wfMobFormDlg .cap { color: #9aa8c0; font-size: 11px; margin: 10px 0 5px; }
      @media (min-width: 768px) {
        .wf-wiz-desk { max-width: 820px; margin: 12px auto 40px; }
        .wf-wiz-desk .bg-slate-900\/80,
        .wf-wiz-desk .bg-slate-900\/70,
        .wf-wiz-desk .bg-slate-900 {
          background: rgba(15, 23, 42, 0.74) !important;
          backdrop-filter: blur(18px) !important;
          border: 1px solid rgba(148, 163, 184, 0.16) !important;
          border-radius: 22px !important;
          box-shadow: 0 24px 54px rgba(0, 0, 0, 0.45) !important;
        }
        .wf-wiz-desk input, .wf-wiz-desk select {
          border-radius: 12px !important;
          transition: border-color .2s;
          color-scheme: dark;
        }
        .wf-wiz-desk input[type="time"]::-webkit-calendar-picker-indicator,
        .wf-wiz-desk input[type="date"]::-webkit-calendar-picker-indicator {
          filter: invert(1) brightness(1.5);
          cursor: pointer;
          opacity: 0.85;
        }
        .wf-wiz-desk input:focus, .wf-wiz-desk select:focus {
          border-color: rgba(148, 163, 184, 0.45) !important;
          box-shadow: none !important;
        }
        .wf-wiz-desk .animate-pulse, .wf-wiz-desk .animate-ping { animation: none !important; }
        .wf-wiz-desk button, .wf-wiz-desk button:hover { box-shadow: none !important; }
      }
      @media (max-width: 767px) {
        body { background: #0b101b !important; }
        body::after {
          content: ""; position: fixed; inset: 0; pointer-events: none; z-index: 0;
          background-image: linear-gradient(rgba(148,163,184,.1) 1px, transparent 1px),
                            linear-gradient(90deg, rgba(148,163,184,.1) 1px, transparent 1px);
          background-size: 8px 8px;
        }
        .wf-mob-nav { display: none !important; }
        .wf-main-wrap { padding-bottom: calc(24px + env(safe-area-inset-bottom, 0px)) !important; position: relative; z-index: 1; }
        .wf-wiz-desk { display: none !important; }
        .wf-wiz-mob { display: block !important; width: 100%; max-width: 420px; margin: 0 auto; color: #e8edf5; font-family: system-ui, -apple-system, sans-serif; }
        .wf-wiz-mob h1 { padding: 4px 0 12px; font-size: 18px; font-weight: 700; color: #e8edf5; margin: 0; }
        .wf-wiz-mob .wm-card {
          background: rgba(24,34,53,.85); border: 1px solid rgba(148,163,184,.18);
          border-top-color: rgba(255,255,255,.18); border-radius: 14px; margin-bottom: 8px;
          box-shadow: 0 8px 16px rgba(0,0,0,.65), 0 2px 4px rgba(0,0,0,.5);
          -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
        }
        .wf-wiz-mob .wm-sec { padding: 12px 10px; }
        .wf-wiz-mob .wm-sec + .wm-sec { border-top: 1px solid rgba(148,163,184,.18); }
        .wf-wiz-mob .wm-sec h2 { font-size: 14px; font-weight: 700; margin: 0 0 8px; color: #e8edf5; }
        .wf-wiz-mob .wm-grid { display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1fr); gap: 8px; }
        .wf-wiz-mob label.wm-f { grid-column: 1 / -1; font-size: 11px; color: #9aa8c0; min-width: 0; display: block; }
        .wf-wiz-mob label.wm-f.half { grid-column: span 1; }
        .wf-wiz-mob .wm-f input, .wf-wiz-mob .wm-f select {
          display: block; width: 100%; min-width: 0; height: 34px; margin-top: 3px; padding: 0 8px;
          font: 16px system-ui, -apple-system, sans-serif; color: #e8edf5;
          background: #0b101b; border: 1px solid #2b3950; border-radius: 8px; outline: none;
        }
        .wf-wiz-mob .wm-f input.pick { cursor: pointer; caret-color: transparent; }
        .wf-wiz-mob .wm-days { display: grid; grid-template-columns: repeat(7, minmax(0,1fr)); gap: 4px; }
        .wf-wiz-mob .wm-days label { position: relative; display: block; cursor: pointer; }
        .wf-wiz-mob .wm-days input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; }
        .wf-wiz-mob .wm-days span {
          display: grid; place-items: center; height: 32px; border: 1px solid #2b3950;
          border-radius: 8px; background: #0b101b; font-size: 12px; color: #e8edf5;
          transition: transform .15s, filter .15s, background-color .2s, color .2s;
        }
        .wf-wiz-mob .wm-days input:checked + span { background: #2dd4bf; border-color: #2dd4bf; color: #04211d; font-weight: 700; animation: wmPop .25s; }
        .wf-wiz-mob .wm-days label:active span { transform: scale(.92); filter: brightness(1.15); }
        .wf-wiz-mob .wm-foot { display: flex; justify-content: center; padding: 10px 0 20px; }
        .wf-wiz-mob .wm-submit {
          position: relative; overflow: hidden; width: 70%; height: 44px; border: 0; border-radius: 999px;
          background: #f5c518; color: #1a1500; font: 700 15px system-ui, -apple-system, sans-serif;
          box-shadow: 0 8px 18px rgba(0,0,0,.6); cursor: pointer; transition: transform .15s, filter .15s;
        }
        .wf-wiz-mob .wm-submit:active { transform: scale(.92); filter: brightness(1.15); }

        #wfMobFormDlg {
          display: none; width: 100%; max-width: 420px; margin: auto auto 0; padding: 14px;
          border: 1px solid #2b3950; border-bottom: 0; border-radius: 20px 20px 0 0;
          background: #182235; color: #e8edf5; box-shadow: 0 -8px 24px #000a;
        }
        #wfMobFormDlg[open] { display: block; animation: wmUp .25s ease-out; }
        #wfMobFormDlg::backdrop { background: rgba(3,7,18,.65); backdrop-filter: blur(4px); }
        #wfMobFormDlg button { height: 36px; font-size: 13px; background: #0f1727; color: #e8edf5; border: 0; border-radius: 9px; cursor: pointer; transition: transform .15s; }
        #wfMobFormDlg button:not(:disabled):active { transform: scale(.92); }
        #wfMobFormDlg button.sel { background: #2dd4bf; color: #04211d; font-weight: 700; animation: wmPop .25s; }
        #wfMobFormDlg button.ok { background: #f5c518; color: #1a1500; width: 100%; height: 42px; margin-top: 12px; font-size: 15px; font-weight: 700; }
        #wfMobFormDlg button:disabled { opacity: .3; }
        #wfMobFormDlg .head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; font-weight: 700; }
        #wfMobFormDlg .head button { width: 40px; }
        #wfMobFormDlg .g { display: grid; gap: 5px; text-align: center; }
        #wfMobFormDlg .g7 { grid-template-columns: repeat(7,1fr); }
        #wfMobFormDlg .g6 { grid-template-columns: repeat(6,1fr); }
        #wfMobFormDlg .g4 { grid-template-columns: repeat(4,1fr); }
        #wfMobFormDlg .g2 { grid-template-columns: 1fr 1fr; }
        #wfMobFormDlg .g small, #wfMobFormDlg .cap { color: #9aa8c0; font-size: 11px; }
        #wfMobFormDlg .cap { margin: 10px 0 5px; }
        .wm-rip { position: fixed; width: 16px; height: 16px; margin: -8px 0 0 -8px; border-radius: 50%; background: rgba(255,255,255,.6); pointer-events: none; z-index: 9999; animation: wmRip .5s ease-out forwards; }
        @keyframes wmPop { 50% { transform: scale(1.1); } }
        @keyframes wmUp { from { transform: translateY(100%); } }
        @keyframes wmRip { to { transform: scale(7); opacity: 0; } }
        @media (prefers-reduced-motion: reduce) {
          .wf-wiz-mob *, #wfMobFormDlg, #wfMobFormDlg * { animation: none !important; transition: none !important; }
        }
      }
    </style>
    @endpush

    <!-- Mobile-only One-Page Schedule Form (<= 767px) -->
    <div class="wf-wiz-mob" id="wfWizMob">
        <h1>New Schedule</h1>
        @if($errors->any())
            <div style="margin-bottom:10px;padding:10px 12px;border-radius:10px;background:rgba(244,63,94,.16);border:1px solid rgba(244,63,94,.4);color:#fda4af;font-size:12.5px;">
                {{ $errors->first() }}
            </div>
        @endif
        <form method="POST" action="{{ route('setup.store') }}" id="wfMobSchedForm">
            @csrf
            <input type="hidden" name="schedule_type" value="custom_range">
            <input type="hidden" name="company_name" value="{{ old('company_name', $profile->company_name ?? '') }}">
            <input type="hidden" name="shift_name" value="Day Shift">
            <input type="hidden" name="shift_color" value="#0D9488">
            <input type="hidden" name="start_date" id="wmStartVal" value="{{ old('start_date', now()->format('Y-m-d')) }}">
            <input type="hidden" name="end_date" id="wmEndVal" value="{{ old('end_date', now()->addDays(29)->format('Y-m-d')) }}">
            <input type="hidden" name="start_time" id="wmStartTimeVal" value="09:00">
            <input type="hidden" name="end_time" id="wmEndTimeVal" value="18:00">
            <input type="hidden" name="break_hours" id="wmBreakH" value="1">
            <input type="hidden" name="break_minutes" id="wmBreakM" value="0">

            <div class="wm-card">
                <section class="wm-sec">
                    <h2>Employee Info</h2>
                    <div class="wm-grid">
                        <label class="wm-f">Employee Name<input type="text" name="employee_name" value="{{ old('employee_name', $profile->employee_name ?? $user->name ?? '') }}" required></label>
                        <label class="wm-f half">Job Title<input type="text" name="job_title" value="{{ old('job_title', $profile->job_title ?? '') }}"></label>
                        <label class="wm-f half">Department<input type="text" name="department" value="{{ old('department', $profile->department ?? '') }}"></label>
                        <label class="wm-f half">Phone<input type="tel" name="phone" value="{{ old('phone') }}"></label>
                        <label class="wm-f half">Work Location<input type="text" name="work_location" value="{{ old('work_location') }}"></label>
                        <label class="wm-f">Email<input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"></label>
                    </div>
                </section>

                <section class="wm-sec">
                    <h2>Period</h2>
                    <div class="wm-grid">
                        <label class="wm-f half">Start Date<input type="text" class="pick" id="wmStartDisp" data-pick="date" data-target="wmStartVal" inputmode="none" autocomplete="off" aria-haspopup="dialog" placeholder="Select date" readonly></label>
                        <label class="wm-f half">End Date<input type="text" class="pick" id="wmEndDisp" data-pick="date" data-target="wmEndVal" inputmode="none" autocomplete="off" aria-haspopup="dialog" placeholder="Select date" readonly></label>
                    </div>
                </section>

                <section class="wm-sec">
                    <h2>Shifts</h2>
                    <div class="wm-grid">
                        <label class="wm-f half">Shift Start<input type="text" class="pick" id="wmShiftStartDisp" data-pick="time" data-target="wmStartTimeVal" inputmode="none" autocomplete="off" aria-haspopup="dialog" value="09:00 AM"></label>
                        <label class="wm-f half">Shift End<input type="text" class="pick" id="wmShiftEndDisp" data-pick="time" data-target="wmEndTimeVal" inputmode="none" autocomplete="off" aria-haspopup="dialog" value="06:00 PM"></label>
                    </div>
                </section>

                <section class="wm-sec">
                    <h2>Break</h2>
                    <div class="wm-grid">
                        <label class="wm-f">Break Duration
                            <select id="wmBreakSel">
                                <option value="60" selected>60 min</option>
                                <option value="30">30 min</option>
                                <option value="90">90 min</option>
                            </select>
                        </label>
                    </div>
                </section>

                <section class="wm-sec">
                    <h2>Off Days</h2>
                    <div class="wm-days">
                        <label><input type="checkbox" name="weekly_off_days[]" value="6"><span>Sat</span></label>
                        <label><input type="checkbox" name="weekly_off_days[]" value="0"><span>Sun</span></label>
                        <label><input type="checkbox" name="weekly_off_days[]" value="1"><span>Mon</span></label>
                        <label><input type="checkbox" name="weekly_off_days[]" value="2"><span>Tue</span></label>
                        <label><input type="checkbox" name="weekly_off_days[]" value="3"><span>Wed</span></label>
                        <label><input type="checkbox" name="weekly_off_days[]" value="4"><span>Thu</span></label>
                        <label><input type="checkbox" name="weekly_off_days[]" value="5" checked><span>Fri</span></label>
                    </div>
                </section>

                <section class="wm-sec">
                    <h2>Salary</h2>
                    <div class="wm-grid">
                        <label class="wm-f">Salary Type
                            <select name="salary_type">
                                <option value="monthly">Monthly</option>
                                <option value="weekly">Weekly</option>
                                <option value="daily">Daily</option>
                                <option value="hourly">Hourly</option>
                            </select>
                        </label>
                        <label class="wm-f half">Basic Salary<input type="number" step="any" inputmode="decimal" min="0" name="basic_salary" placeholder="0"></label>
                        <label class="wm-f half">Allowance<input type="number" step="any" inputmode="decimal" min="0" name="allowance" placeholder="0"></label>
                        <label class="wm-f half">Overtime Rate / hr<input type="number" step="any" inputmode="decimal" min="0" name="overtime_rate" placeholder="0"></label>
                        <label class="wm-f half">Deduction<input type="number" step="any" inputmode="decimal" min="0" name="deduction" placeholder="0"></label>
                        <label class="wm-f" style="display:flex;flex-direction:row;align-items:center;gap:8px;margin-top:4px;cursor:pointer;">
                            <input type="checkbox" name="update_profile" value="1" style="width:16px;height:16px;margin:0;flex:0 0 16px;accent-color:#2dd4bf;">
                            <span style="font-size:12px;color:#cbd5e1;">Also update my profile</span>
                        </label>
                    </div>
                </section>
            </div>

            <div class="wm-foot">
                <button type="submit" class="wm-submit">Submit</button>
            </div>
        </form>
        <dialog id="wfMobFormDlg"></dialog>
    </div>

    <div class="wf-wiz-desk w-full" x-data="{
        step: 1,
        totalSteps: 6,
        scheduleType: '30_days',
        startDate: '{{ now()->format('Y-m-d') }}',
        endDate: '{{ now()->addDays(29)->format('Y-m-d') }}',
        shiftName: 'Day Shift',
        startTime: '09:00',
        endTime: '17:00',
        shiftColor: '#0D9488',
        breakHours: 1,
        breakMinutes: 0,
        weeklyOffDays: [0, 6], // Default visual selection for wizard, user selects explicitly
        isOvernight() {
            if (!this.startTime || !this.endTime) return false;
            return this.endTime < this.startTime;
        },
        calculateEstimatedHours() {
            if (!this.startTime || !this.endTime) return '0h';
            const [sh, sm] = this.startTime.split(':').map(Number);
            const [eh, em] = this.endTime.split(':').map(Number);
            let diff = (eh * 60 + em) - (sh * 60 + sm);
            if (diff <= 0) diff += 24 * 60;
            const net = Math.max(0, diff - (parseInt(this.breakHours) * 60 + parseInt(this.breakMinutes)));
            const h = Math.floor(net / 60);
            const m = net % 60;
            return m > 0 ? `${h}h ${m}m` : `${h}h`;
        },
        toggleOffDay(dayNum) {
            const index = this.weeklyOffDays.indexOf(dayNum);
            if (index > -1) {
                if (this.weeklyOffDays.length > 1) {
                    this.weeklyOffDays.splice(index, 1);
                }
            } else {
                this.weeklyOffDays.push(dayNum);
            }
        },
        applyPresetShift(preset) {
            this.shiftName = preset.name;
            this.startTime = preset.start;
            this.endTime = preset.end;
            this.shiftColor = preset.color;
            this.breakHours = Math.floor(preset.break / 60);
            this.breakMinutes = preset.break % 60;
        }
    }" class="w-full wf-wiz-desk-inner">

        <!-- Progress Tracker Bar -->
        <div class="card-glass p-5 rounded-2xl border border-slate-800 mb-8 shadow-xl">
            <div class="flex items-center justify-between mb-3 text-xs font-semibold" style="display:none;">
                <span class="text-teal-400 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-teal-400 animate-ping"></span>
                    Step <span x-text="step"></span> of 6
                </span>
                <span class="text-slate-400" x-text="
                    step === 1 ? 'Employee Information' :
                    step === 2 ? 'Schedule Period' :
                    step === 3 ? 'Shift Configuration' :
                    step === 4 ? 'Break Duration' :
                    step === 5 ? 'Weekly Off Days' : 'Review & Generate'
                "></span>
            </div>
            
            <div class="w-full bg-navy-950 rounded-full h-2 overflow-hidden border border-slate-800">
                <div class="bg-gradient-to-r from-teal-500 to-cyan-500 h-2 rounded-full transition-all duration-300"
                     :style="`width: ${(step / totalSteps) * 100}%`"></div>
            </div>

            <!-- Step Indicators -->
            <div class="grid grid-cols-6 gap-2 mt-4 text-center">
                <template x-for="i in 6" :key="i">
                    <button type="button" @click="step = i"
                            :class="step >= i ? 'text-teal-400 font-bold' : 'text-slate-400'"
                            class="text-[11px] py-1 rounded-lg hover:bg-slate-800/40 transition-colors">
                        <span x-text="i === 1 ? '1. Info' : i === 2 ? '2. Period' : i === 3 ? '3. Shifts' : i === 4 ? '4. Break' : i === 5 ? '5. Off Days' : '6. Review'"></span>
                    </button>
                </template>
            </div>
        </div>

        <!-- Form Wrapper -->
        <form method="POST" action="{{ route('setup.store') }}" id="wizardForm">
            @csrf

            <!-- STEP 1: Employee Information -->
            <div x-show="step === 1" x-transition:enter="transition ease-out duration-200" class="card-glass p-8 rounded-3xl border border-slate-800 shadow-2xl space-y-6">
                <div class="flex items-center space-x-3 pb-4 border-b border-slate-800">
                    <div class="w-10 h-10 rounded-xl bg-teal-500/20 text-teal-400 flex items-center justify-center border border-teal-500/30">
                        <i data-lucide="user-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Step 1: Employee Information</h2>
                        <p class="text-xs text-slate-400">Collect employee details for schedule assignment and document generation</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="employee_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Employee Name *</label>
                        <input type="text" id="employee_name" name="employee_name" value="{{ old('employee_name', $profile->employee_name ?? $user->name) }}" required
                               placeholder="e.g. Alexander Vance"
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div>
                        <label for="job_title" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Job Title</label>
                        <input type="text" id="job_title" name="job_title" value="{{ old('job_title', $profile->job_title) }}"
                               placeholder="e.g. Senior Shift Operations Engineer"
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div>
                        <label for="department" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Department</label>
                        <input type="text" id="department" name="department" value="{{ old('department', $profile->department) }}"
                               placeholder="e.g. Operations / Logistics"
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div>
                        <label for="company_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Company Name</label>
                        <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $profile->company_name) }}"
                               placeholder="e.g. Apex Global Operations"
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="button" @click="step = 2" class="px-6 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-white font-semibold text-sm shadow-lg shadow-teal-500/20 transition-all flex items-center gap-2">
                        <span>Continue to Period</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 2: Schedule Period -->
            <div x-show="step === 2" x-transition:enter="transition ease-out duration-200" class="card-glass p-8 rounded-3xl border border-slate-800 shadow-2xl space-y-6" style="display: none;">
                <div class="flex items-center space-x-3 pb-4 border-b border-slate-800">
                    <div class="w-10 h-10 rounded-xl bg-teal-500/20 text-teal-400 flex items-center justify-center border border-teal-500/30">
                        <i data-lucide="calendar-range" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Step 2: Schedule Period</h2>
                        <p class="text-xs text-slate-400">Select the date span for your initial schedule generation</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-3">Choose Schedule Type</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <label class="relative flex flex-col p-4 rounded-2xl border cursor-pointer transition-all"
                               :class="scheduleType === '30_days' ? 'bg-teal-500/10 border-teal-500 text-white shadow-lg shadow-teal-500/10' : 'bg-navy-900/60 border-slate-700 text-slate-300 hover:border-slate-600'">
                            <input type="radio" name="schedule_type" value="30_days" x-model="scheduleType" class="sr-only">
                            <span class="text-sm font-bold">30 Days</span>
                            <span class="text-xs text-slate-400 mt-1">Rolling 30 consecutive calendar days from start date</span>
                        </label>

                        <label class="relative flex flex-col p-4 rounded-2xl border cursor-pointer transition-all"
                               :class="scheduleType === 'calendar_month' ? 'bg-teal-500/10 border-teal-500 text-white shadow-lg shadow-teal-500/10' : 'bg-navy-900/60 border-slate-700 text-slate-300 hover:border-slate-600'">
                            <input type="radio" name="schedule_type" value="calendar_month" x-model="scheduleType" class="sr-only">
                            <span class="text-sm font-bold">Full Calendar Month</span>
                            <span class="text-xs text-slate-400 mt-1">Exact 1st to last day of chosen calendar month</span>
                        </label>

                        <label class="relative flex flex-col p-4 rounded-2xl border cursor-pointer transition-all"
                               :class="scheduleType === 'custom_range' ? 'bg-teal-500/10 border-teal-500 text-white shadow-lg shadow-teal-500/10' : 'bg-navy-900/60 border-slate-700 text-slate-300 hover:border-slate-600'">
                            <input type="radio" name="schedule_type" value="custom_range" x-model="scheduleType" class="sr-only">
                            <span class="text-sm font-bold">Custom Date Range</span>
                            <span class="text-xs text-slate-400 mt-1">User-specified start date and end date</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
                    <div>
                        <label for="start_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Start Date *</label>
                        <input type="date" id="start_date" name="start_date" x-model="startDate" required
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div x-show="scheduleType === 'custom_range'">
                        <label for="end_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">End Date *</label>
                        <input type="date" id="end_date" name="end_date" x-model="endDate"
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>
                </div>

                <div class="flex justify-between pt-4">
                    <button type="button" @click="step = 1" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-medium">Back</button>
                    <button type="button" @click="step = 3" class="px-6 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-white font-semibold text-sm shadow-lg shadow-teal-500/20 transition-all flex items-center gap-2">
                        <span>Continue to Shifts</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 3: Shift Configuration -->
            <div x-show="step === 3" x-transition:enter="transition ease-out duration-200" class="card-glass p-8 rounded-3xl border border-slate-800 shadow-2xl space-y-6" style="display: none;">
                <div class="flex items-center space-x-3 pb-4 border-b border-slate-800">
                    <div class="w-10 h-10 rounded-xl bg-teal-500/20 text-teal-400 flex items-center justify-center border border-teal-500/30">
                        <i data-lucide="clock" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Step 3: Shift Configuration</h2>
                        <p class="text-xs text-slate-400">Define your primary shift timings. Supports overnight shifts crossing midnight.</p>
                    </div>
                </div>

                <!-- Shift Suggestions / Quick Presets -->
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-300 block mb-2">Suggested Presets (Optional quick-pick)</span>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        @foreach($defaultShifts as $preset)
                            <button type="button" @click="applyPresetShift({{ json_encode($preset) }})"
                                    class="p-3 rounded-xl bg-navy-900/80 border border-slate-700 hover:border-teal-500/60 text-left transition-all group">
                                <p class="text-xs font-bold text-white group-hover:text-teal-300">{{ $preset['name'] }}</p>
                                <p class="text-[11px] text-slate-400 mt-1">{{ $preset['start'] }} - {{ $preset['end'] }}</p>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
                    <div>
                        <label for="shift_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Shift Name *</label>
                        <input type="text" id="shift_name" name="shift_name" x-model="shiftName" required
                               placeholder="e.g. Day Shift, Evening Shift"
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div>
                        <label for="shift_color" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Badge Color</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" id="shift_color" name="shift_color" x-model="shiftColor"
                                   class="w-10 h-10 rounded-xl bg-navy-900 border border-slate-700 cursor-pointer">
                            <span class="text-xs text-slate-400 font-mono" x-text="shiftColor"></span>
                        </div>
                    </div>

                    <div>
                        <label for="start_time" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Start Time (Time In) *</label>
                        <input type="time" id="start_time" name="start_time" x-model="startTime" required
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div>
                        <label for="end_time" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">End Time (Time Out) *</label>
                        <input type="time" id="end_time" name="end_time" x-model="endTime" required
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>
                </div>

                <!-- Overnight Shift Indicator -->
                <div x-show="isOvernight()" class="p-3.5 rounded-xl bg-amber-950/40 border border-amber-500/40 text-amber-200 text-xs flex items-center gap-2.5">
                    <i data-lucide="moon" class="w-4 h-4 text-amber-400 shrink-0"></i>
                    <span><strong>Overnight Shift Detected:</strong> End time crosses midnight into the next calendar day. Net hours will be calculated correctly.</span>
                </div>

                <div class="flex justify-between pt-4">
                    <button type="button" @click="step = 2" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-medium">Back</button>
                    <button type="button" @click="step = 4" class="px-6 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-white font-semibold text-sm shadow-lg shadow-teal-500/20 transition-all flex items-center gap-2">
                        <span>Continue to Break Configuration</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 4: Break Duration Configuration (Mandatory User Input) -->
            <div x-show="step === 4" x-transition:enter="transition ease-out duration-200" class="card-glass p-8 rounded-3xl border border-slate-800 shadow-2xl space-y-6" style="display: none;">
                <div class="flex items-center space-x-3 pb-4 border-b border-slate-800">
                    <div class="w-10 h-10 rounded-xl bg-teal-500/20 text-teal-400 flex items-center justify-center border border-teal-500/30">
                        <i data-lucide="coffee" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Step 4: Break Duration Configuration</h2>
                        <p class="text-xs text-slate-400">Mandatory user input. Never hardcoded. Automatically deducted from total working hours.</p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-navy-900/60 border border-slate-800 space-y-4">
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Specify the standard daily unpaid break duration. You can customize break durations for individual dates later inside the interactive spreadsheet.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="break_hours" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Break Hours *</label>
                            <input type="number" id="break_hours" name="break_hours" x-model.number="breakHours" min="0" max="12" required
                                   class="w-full px-4 py-2.5 rounded-xl bg-navy-950 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                        </div>

                        <div>
                            <label for="break_minutes" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Break Minutes *</label>
                            <input type="number" id="break_minutes" name="break_minutes" x-model.number="breakMinutes" min="0" max="59" step="5" required
                                   class="w-full px-4 py-2.5 rounded-xl bg-navy-950 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                        </div>
                    </div>

                    <!-- Live Calculation Feedback -->
                    <div class="mt-4 p-4 rounded-xl bg-teal-950/40 border border-teal-500/30 flex items-center justify-between">
                        <div>
                            <p class="text-xs text-slate-300">Estimated Net Working Hours per Shift:</p>
                            <p class="text-xs text-slate-400 mt-0.5">(Total Shift Duration minus configured break)</p>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-black text-teal-400 font-mono" x-text="calculateEstimatedHours()"></span>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between pt-4">
                    <button type="button" @click="step = 3" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-medium">Back</button>
                    <button type="button" @click="step = 5" class="px-6 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-white font-semibold text-sm shadow-lg shadow-teal-500/20 transition-all flex items-center gap-2">
                        <span>Continue to Weekly Off Days</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 5: Weekly Off Configuration (All 7 Days) -->
            <div x-show="step === 5" x-transition:enter="transition ease-out duration-200" class="card-glass p-8 rounded-3xl border border-slate-800 shadow-2xl space-y-6" style="display: none;">
                <div class="flex items-center space-x-3 pb-4 border-b border-slate-800">
                    <div class="w-10 h-10 rounded-xl bg-teal-500/20 text-teal-400 flex items-center justify-center border border-teal-500/30">
                        <i data-lucide="calendar-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Step 5: Weekly Off Configuration</h2>
                        <p class="text-xs text-slate-400">Select which days of the week are scheduled off. Select all that apply.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-3">
                        Weekly Off Days (All 7 Days available for selection):
                    </label>

                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
                        @php
                            $daysList = [
                                1 => 'Monday',
                                2 => 'Tuesday',
                                3 => 'Wednesday',
                                4 => 'Thursday',
                                5 => 'Friday',
                                6 => 'Saturday',
                                0 => 'Sunday'
                            ];
                        @endphp

                        @foreach($daysList as $num => $dayName)
                            <label class="relative flex flex-col items-center justify-center p-4 rounded-2xl border cursor-pointer select-none transition-all"
                                   :class="weeklyOffDays.includes({{ $num }}) ? 'bg-rose-500/10 border-rose-500 text-rose-300 shadow-lg shadow-rose-500/10' : 'bg-navy-900 border-slate-700 text-slate-400 hover:border-slate-600'">
                                <input type="checkbox" name="weekly_off_days[]" value="{{ $num }}"
                                       @change="toggleOffDay({{ $num }})"
                                       :checked="weeklyOffDays.includes({{ $num }})"
                                       class="sr-only">
                                <span class="text-xs font-bold">{{ $dayName }}</span>
                                <span class="text-[10px] uppercase font-semibold mt-1 tracking-wider"
                                      :class="weeklyOffDays.includes({{ $num }}) ? 'text-rose-400' : 'text-slate-400'"
                                      x-text="weeklyOffDays.includes({{ $num }}) ? 'OFF DAY' : 'WORKING'"></span>
                            </label>
                        @endforeach
                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Selected off days will automatically be marked with 0 working hours. You can always override individual dates later.
                    </p>
                </div>

                <div class="flex justify-between pt-4">
                    <button type="button" @click="step = 4" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-medium">Back</button>
                    <button type="button" @click="step = 6" class="px-6 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-white font-semibold text-sm shadow-lg shadow-teal-500/20 transition-all flex items-center gap-2">
                        <span>Review & Generate</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 6: Review & Generate Schedule -->
            <div x-show="step === 6" x-transition:enter="transition ease-out duration-200" class="card-glass p-8 rounded-3xl border border-slate-800 shadow-2xl space-y-6" style="display: none;">
                <div class="flex items-center space-x-3 pb-4 border-b border-slate-800">
                    <div class="w-10 h-10 rounded-xl bg-teal-500/20 text-teal-400 flex items-center justify-center border border-teal-500/30">
                        <i data-lucide="sparkles" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Step 6: Review Configuration & Generate Schedule</h2>
                        <p class="text-xs text-slate-400">Review all selected parameters before the Smart Generation Engine generates your schedule.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    
                    <div class="p-4 rounded-2xl bg-navy-900/80 border border-slate-800 space-y-2">
                        <h3 class="font-bold text-slate-300 uppercase tracking-wider text-[11px]">Employee Information</h3>
                        <p class="text-slate-200"><strong>Name:</strong> <span x-text="step ? (document.getElementById('employee_name')?.value || 'User') : 'User'"></span></p>
                        <p class="text-slate-400"><strong>Title:</strong> <span x-text="step ? (document.getElementById('job_title')?.value || 'None') : 'None'"></span></p>
                        <p class="text-slate-400"><strong>Department:</strong> <span x-text="step ? (document.getElementById('department')?.value || 'None') : 'None'"></span></p>
                    </div>

                    <div class="p-4 rounded-2xl bg-navy-900/80 border border-slate-800 space-y-2">
                        <h3 class="font-bold text-slate-300 uppercase tracking-wider text-[11px]">Schedule Scope</h3>
                        <p class="text-slate-200"><strong>Type:</strong> <span x-text="scheduleType"></span></p>
                        <p class="text-slate-400"><strong>Start Date:</strong> <span x-text="startDate"></span></p>
                        <p class="text-slate-400" x-show="scheduleType === 'custom_range'"><strong>End Date:</strong> <span x-text="endDate"></span></p>
                    </div>

                    <div class="p-4 rounded-2xl bg-navy-900/80 border border-slate-800 space-y-2">
                        <h3 class="font-bold text-slate-300 uppercase tracking-wider text-[11px]">Shift & Timings</h3>
                        <p class="text-slate-200"><strong>Shift Name:</strong> <span x-text="shiftName"></span></p>
                        <p class="text-slate-400"><strong>Timing:</strong> <span x-text="`${startTime} to ${endTime}`"></span></p>
                        <p class="text-amber-400" x-show="isOvernight()">Overnight Shift Crossing Midnight</p>
                    </div>

                    <div class="p-4 rounded-2xl bg-navy-900/80 border border-slate-800 space-y-2">
                        <h3 class="font-bold text-slate-300 uppercase tracking-wider text-[11px]">Break & Off Days</h3>
                        <p class="text-slate-200"><strong>Configured Break:</strong> <span x-text="`${breakHours}h ${breakMinutes}m`"></span></p>
                        <p class="text-slate-400"><strong>Net Hours / Shift:</strong> <span x-text="calculateEstimatedHours()" class="text-teal-400 font-bold"></span></p>
                        <p class="text-slate-400"><strong>Off Days Count:</strong> <span x-text="weeklyOffDays.length"></span> days selected</p>
                    </div>

                </div>

                <div class="p-5 rounded-2xl bg-gradient-to-r from-teal-500/10 via-cyan-500/10 to-transparent border border-teal-500/30 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                    <div class="space-y-1.5">
                        <h4 class="text-sm font-bold text-white">Ready for Generation</h4>
                        <p class="text-xs text-slate-400 leading-relaxed">The engine will generate every day, assign shifts, deduct breaks, and create records.</p>
                    </div>
                    <button type="submit" class="shrink-0 px-8 py-3.5 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-400 hover:to-cyan-500 text-white font-bold text-sm shadow-xl shadow-teal-500/30 transition-all transform hover:scale-[1.02] active:scale-[0.98] flex items-center gap-2">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        <span>Generate Schedule</span>
                    </button>
                </div>

                <div class="flex justify-between pt-2">
                    <button type="button" @click="step = 5" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-medium">Back</button>
                </div>
            </div>

        </form>

    </div>
    @push('scripts')
    <script>
    (() => {
      if (window.innerWidth < 768) return;
      const desk = document.querySelector('.wf-wiz-desk');
      if (!desk) return;
      const card = document.createElement('div');
      card.id = 'wfDeskTimeCard';
      card.style.cssText = 'display:none;position:fixed;z-index:9999;width:250px;padding:12px 14px;border-radius:16px;background:#182235;border:1px solid rgba(148,163,184,.28);box-shadow:0 18px 42px rgba(0,0,0,.6);color:#e8edf5;font-family:system-ui,sans-serif;';
      document.body.appendChild(card);

      const pad = n => String(n).padStart(2, '0');
      let target = null, h = 9, m = 0, ap = 'AM';

      const render = () => {
        const hrs = Array.from({ length: 12 }, (_, i) => i + 1);
        const mins = Array.from({ length: 60 }, (_, i) => i);
        const item = (a, txt, on) => '<button type="button" ' + a + ' style="display:block;width:100%;height:32px;border:0;border-radius:8px;font-size:14px;cursor:pointer;background:' + (on ? 'rgba(45,212,191,.16);color:#2dd4bf;font-weight:700' : 'transparent;color:#94a3b8') + '">' + txt + '</button>';
        card.innerHTML = '<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:6px;text-align:center;">'
          + '<div style="height:176px;overflow-y:auto;scrollbar-width:none;">' + hrs.map(x => item('data-h="' + x + '"', x, x === h)).join('') + '</div>'
          + '<div style="height:176px;overflow-y:auto;scrollbar-width:none;">' + mins.map(x => item('data-m="' + x + '"', pad(x), x === m)).join('') + '</div>'
          + '<div style="height:176px;display:flex;flex-direction:column;justify-content:center;gap:4px;">' + ['AM', 'PM'].map(x => item('data-ap="' + x + '"', x, x === ap)).join('') + '</div>'
          + '</div>'
          + '<div style="display:flex;justify-content:flex-end;gap:14px;margin-top:10px;padding-top:8px;border-top:1px solid rgba(148,163,184,.16);">'
          + '<button type="button" data-cancel="1" style="border:0;background:transparent;color:#94a3b8;font-size:12px;font-weight:700;cursor:pointer;">CANCEL</button>'
          + '<button type="button" data-ok="1" style="border:0;background:transparent;color:#2dd4bf;font-size:12px;font-weight:700;cursor:pointer;">OK</button>'
          + '</div>';
      };

      desk.querySelectorAll('input[type="time"]').forEach(inp => {
        inp.addEventListener('pointerdown', e => {
          e.preventDefault();
          target = inp;
          const [hh, mm] = (inp.value || '09:00').split(':').map(Number);
          ap = hh >= 12 ? 'PM' : 'AM';
          h = hh % 12 || 12; m = mm || 0;
          const r = inp.getBoundingClientRect();
          card.style.left = Math.min(r.left, window.innerWidth - 266) + 'px';
          card.style.top = Math.min(r.bottom + 8, window.innerHeight - 245) + 'px';
          render();
          card.style.display = 'block';
        });
      });

      card.addEventListener('click', e => {
        const b = e.target.closest('button'); if (!b || !target) return;
        const d = b.dataset;
        if (d.h) { h = +d.h; render(); }
        else if (d.m) { m = +d.m; render(); }
        else if (d.ap) { ap = d.ap; render(); }
        else if (d.cancel) { card.style.display = 'none'; target = null; }
        else if (d.ok) {
          let h24 = h % 12; if (ap === 'PM') h24 += 12;
          target.value = pad(h24) + ':' + pad(m);
          target.dispatchEvent(new Event('input', { bubbles: true }));
          target.dispatchEvent(new Event('change', { bubbles: true }));
          card.style.display = 'none'; target = null;
        }
      });

      document.addEventListener('pointerdown', e => {
        if (card.style.display === 'block' && !card.contains(e.target) && e.target !== target) {
          card.style.display = 'none'; target = null;
        }
      });
    })();
    </script>
    <script>
    (function() {
      if (window.innerWidth > 767) return;
      const dlg = document.getElementById('wfMobFormDlg');
      const startDisp = document.getElementById('wmStartDisp');
      const endDisp = document.getElementById('wmEndDisp');
      const startVal = document.getElementById('wmStartVal');
      const endVal = document.getElementById('wmEndVal');
      const breakSel = document.getElementById('wmBreakSel');
      const breakH = document.getElementById('wmBreakH');
      const breakM = document.getElementById('wmBreakM');
      if (!dlg || !startDisp) return;

      const MON = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
      const pad = n => String(n).padStart(2, '0');
      const fmtDisp = d => pad(d.getDate()) + ' ' + MON[d.getMonth()] + ' ' + d.getFullYear();
      const fmtIso = d => d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
      const parseIso = v => { if (!v) return null; const p = v.split('-'); return new Date(+p[0], +p[1] - 1, +p[2]); };

      // Default Start Date to today (local time) for new schedule
      const todayLocal = new Date();
      if (!startVal.value) startVal.value = fmtIso(todayLocal);
      startDisp.value = fmtDisp(parseIso(startVal.value) || todayLocal);
      if (endVal.value) endDisp.value = fmtDisp(parseIso(endVal.value));

      if (breakSel) {
        breakSel.addEventListener('change', () => {
          const mins = parseInt(breakSel.value, 10) || 60;
          breakH.value = Math.floor(mins / 60);
          breakM.value = mins % 60;
        });
      }

      let curInput, viewDate, hr = 9, mn = 0, ap = 'AM';
      const mkBtn = (attr, text, sel, off) => '<button type="button" ' + attr + (sel ? ' class="sel"' : '') + (off ? ' disabled' : '') + '>' + text + '</button>';

      function renderCal() {
        const y = viewDate.getFullYear(), mo = viewDate.getMonth();
        const minDate = curInput === endDisp ? parseIso(startVal.value) : null;
        let cells = ['Sa','Su','Mo','Tu','We','Th','Fr'].map(x => '<small>' + x + '</small>').join('');
        cells += '<i></i>'.repeat((new Date(y, mo, 1).getDay() + 1) % 7);
        for (let d = 1; d <= new Date(y, mo + 1, 0).getDate(); d++) {
          const dt = new Date(y, mo, d);
          cells += mkBtn('data-day="' + d + '"', d, fmtDisp(dt) === curInput.value, minDate && dt < minDate);
        }
        dlg.innerHTML = '<div class="head">' + mkBtn('data-move="-1" aria-label="Previous month"', '&#8249;') + '<span>' + MON[mo] + ' ' + y + '</span>' + mkBtn('data-move="1" aria-label="Next month"', '&#8250;') + '</div><div class="g g7">' + cells + '</div>' + mkBtn('data-close="1"', 'Close').replace('<button', '<button class="ok"');
      }

      function renderClock() {
        const hours = Array.from({ length: 12 }, (_, i) => i + 1);
        const title = curInput.id === 'wmShiftStartDisp' ? 'Shift Start' : 'Shift End';
        dlg.innerHTML = '<div class="head"><span>' + title + '</span><span>' + pad(hr) + ':' + pad(mn) + ' ' + ap + '</span></div>'
          + '<div class="cap">Hour</div><div class="g g6">' + hours.map(x => mkBtn('data-h="' + x + '"', x, x === hr)).join('') + '</div>'
          + '<div class="cap">Minute</div><div class="g g4">' + [0, 15, 30, 45].map(x => mkBtn('data-m="' + x + '"', pad(x), x === mn)).join('') + '</div>'
          + '<div class="cap">AM / PM</div><div class="g g2">' + ['AM', 'PM'].map(x => mkBtn('data-ap="' + x + '"', x, x === ap)).join('') + '</div>'
          + '<button type="button" class="ok" data-set="1">Done</button>';
      }

      function openPicker(el) {
        curInput = el;
        if (el.dataset.pick === 'date') {
          const base = parseIso(document.getElementById(el.dataset.target).value) || (el === endDisp && parseIso(startVal.value)) || new Date();
          viewDate = new Date(base.getFullYear(), base.getMonth(), 1);
          renderCal();
        } else {
          const parts = (el.value || '09:00 AM').split(/[: ]/);
          hr = +parts[0] || 9; mn = +parts[1] || 0; ap = parts[2] || 'AM';
          renderClock();
        }
        dlg.showModal();
      }

      document.querySelectorAll('#wfWizMob .pick').forEach(el => {
        el.addEventListener('click', () => openPicker(el));
        el.addEventListener('keydown', e => { if (e.key === 'Tab') return; e.preventDefault(); if (e.key === 'Enter' || e.key === ' ') openPicker(el); });
        el.addEventListener('beforeinput', e => e.preventDefault());
      });

      dlg.addEventListener('click', e => {
        if (e.target === dlg) { const r = dlg.getBoundingClientRect(); if (e.clientY < r.top) dlg.close(); return; }
        const b = e.target.closest('button'); if (!b) return;
        const d = b.dataset;
        if (d.move) { viewDate.setMonth(viewDate.getMonth() + Number(d.move)); renderCal(); }
        else if (d.day) {
          const dt = new Date(viewDate.getFullYear(), viewDate.getMonth(), +d.day);
          curInput.value = fmtDisp(dt);
          document.getElementById(curInput.dataset.target).value = fmtIso(dt);
          if (curInput === startDisp && endVal.value && parseIso(endVal.value) < dt) { endVal.value = ''; endDisp.value = ''; }
          dlg.close();
        }
        else if (d.h) { hr = +d.h; renderClock(); }
        else if (d.m) { mn = +d.m; renderClock(); }
        else if (d.ap) { ap = d.ap; renderClock(); }
        else if (d.set) {
          curInput.value = pad(hr) + ':' + pad(mn) + ' ' + ap;
          let h24 = hr % 12; if (ap === 'PM') h24 += 12;
          document.getElementById(curInput.dataset.target).value = pad(h24) + ':' + pad(mn);
          dlg.close();
        }
        else if (d.close) dlg.close();
      });

      // Pre-fill mobile form from GET /api/me/profile (authenticated session user only)
      const mobForm = document.getElementById('wfMobSchedForm');
      if (mobForm) {
        fetch('/api/me/profile', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
          .then(r => r.ok ? r.json() : null)
          .then(p => {
            if (!p) return;
            ['employee_name','job_title','department','phone','work_location','email','salary_type','basic_salary','allowance','overtime_rate','deduction'].forEach(k => {
              const el = mobForm.querySelector('[name="' + k + '"]');
              if (!el || p[k] === '' || p[k] === null || p[k] === undefined) return;
              if (el.tagName === 'SELECT' || !el.value) el.value = p[k];
            });
          }).catch(() => {});
      }

      // Save Salary / Allowance / Deduction & Employee Name for Performance page on submit
      if (mobForm) {
        mobForm.addEventListener('submit', () => {
          try {
            if (!mobForm.querySelector('input[name="weekly_off_days[]"]:checked')) {
              const fri = mobForm.querySelector('input[name="weekly_off_days[]"][value="5"]');
              if (fri) fri.checked = true;
            }
            const btn = mobForm.querySelector('.wm-submit');
            if (btn) { btn.disabled = true; btn.textContent = 'Saving...'; }
            const sal = parseFloat(mobForm.querySelector('[name="basic_salary"]')?.value) || 0;
            const allow = parseFloat(mobForm.querySelector('[name="allowance"]')?.value) || 0;
            const ded = parseFloat(mobForm.querySelector('[name="deduction"]')?.value) || 0;
            const empName = (mobForm.querySelector('[name="employee_name"]')?.value || '').trim();
            if (empName) localStorage.setItem('wf-user-name', empName);
            localStorage.setItem('wf-income-s1', JSON.stringify({ salary: sal, late: 0, lateN: 0, other: ded, bonus: allow, cur: '৳' }));
            localStorage.removeItem('wf-schedules');
          } catch (e) {}
        });
      }

      // Ripple on button / day tap
      document.addEventListener('pointerdown', e => {
        const t = e.target.closest('#wfWizMob button, #wfWizMob .wm-days label, #wfMobFormDlg button');
        if (!t || t.disabled) return;
        const r = document.createElement('i');
        r.className = 'wm-rip'; r.style.left = e.clientX + 'px'; r.style.top = e.clientY + 'px';
        (t.closest('dialog') || document.body).appendChild(r);
        setTimeout(() => r.remove(), 500);
      });
    })();
    </script>
    @endpush
</x-layouts.app>
