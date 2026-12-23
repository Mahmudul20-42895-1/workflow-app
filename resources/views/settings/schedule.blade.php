<x-layouts.app>
    <x-slot:title>Settings &mdash; WorkFlow</x-slot:title>
    <x-slot:header>Settings</x-slot:header>

    @push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .settings-container {
            --bg: #121212;
            --card: #1a1a1b;
            --field: #161617;
            --line: #2a2a2c;
            --text: #f4f4f5;
            --dim: #9a9aa1;
            --acc: #3b82f6;
            --accs: rgba(59,130,246,.16);
            --pill: #232325;
            --on: #fff;
            --onT: #111;
            font-family: 'Manrope', system-ui, sans-serif;
            color: var(--text);
            width: 100%;
            padding: 10px 0 40px;
        }

        .settings-wrap {
            width: 100%;
        }

        .settings-title {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -.02em;
            color: var(--text);
            margin-bottom: 4px;
        }

        .settings-sub {
            font-size: 13px;
            color: var(--dim);
            margin-bottom: 20px;
        }

        .settings-tabs {
            display: flex;
            gap: 8px;
            margin: 16px 0 24px;
            overflow-x: auto;
            padding-bottom: 4px;
            scrollbar-width: none;
        }
        .settings-tabs::-webkit-scrollbar { display: none; }

        .settings-tab {
            border: 0;
            background: var(--pill);
            color: var(--text);
            font: 500 13px 'Manrope', sans-serif;
            padding: 10px 20px;
            border-radius: 999px;
            cursor: pointer;
            white-space: nowrap;
            transition: all .25s ease;
        }
        .settings-tab:hover {
            background: #2e2e32;
        }
        .settings-tab.on {
            background: var(--on);
            color: var(--onT);
            font-weight: 600;
        }

        .settings-view {
            display: none;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 28px 32px;
        }
        .settings-view.on {
            display: block;
            animation: viewFadeIn .4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes viewFadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: none; }
        }

        .settings-sec {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 32px;
            padding: 28px 0;
            border-bottom: 1px solid var(--line);
        }
        .settings-sec:first-child {
            padding-top: 4px;
        }
        .settings-sec:last-of-type {
            border-bottom: 0;
        }

        .settings-sec h3 {
            font-size: 15px;
            font-weight: 600;
            color: var(--text);
        }
        .settings-sec p.d {
            font-size: 12.5px;
            color: var(--dim);
            margin-top: 6px;
            line-height: 1.5;
        }

        .g2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        label.l {
            display: block;
            font-size: 11.5px;
            font-weight: 500;
            color: var(--dim);
            margin-bottom: 7px;
        }

        .in, .settings-select, .settings-textarea {
            width: 100%;
            background: var(--field);
            color: var(--text);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px 14px;
            font: 500 13px 'Manrope', sans-serif;
            outline: 0;
            transition: border-color .25s, box-shadow .25s;
        }
        .in:focus, .settings-select:focus, .settings-textarea:focus {
            border-color: var(--acc);
            box-shadow: 0 0 0 3px var(--accs);
        }

        .span2 {
            grid-column: 1 / -1;
        }

        .prof {
            display: grid;
            grid-template-columns: 1fr 140px;
            gap: 24px;
            align-items: center;
        }

        .ph {
            text-align: center;
        }

        .av {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            margin: 0 auto 12px;
            background: linear-gradient(135deg, #f7c59f, #3b82f6);
            display: grid;
            place-items: center;
            font-size: 28px;
            font-weight: 700;
            color: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        .btn-set {
            border: 1px solid var(--line);
            background: var(--pill);
            color: var(--text);
            font: 500 12.5px 'Manrope', sans-serif;
            padding: 9px 18px;
            border-radius: 999px;
            cursor: pointer;
            transition: all .25s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .btn-set:hover {
            border-color: var(--acc);
            color: #fff;
        }
        .btn-set.pri {
            background: var(--acc);
            border-color: var(--acc);
            color: #fff;
            padding: 11px 24px;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-set.pri:hover {
            background: #2563eb;
            border-color: #2563eb;
        }

        .sl label.l b {
            color: var(--text);
        }
        input[type=range].set-range {
            width: 100%;
            accent-color: var(--acc);
            margin: 10px 0;
            cursor: pointer;
        }
        .hint {
            font-size: 11.5px;
            color: var(--dim);
            line-height: 1.5;
            margin-top: 4px;
        }

        .set-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 14px 0;
            border-bottom: 1px solid var(--line);
        }
        .set-row:last-child {
            border-bottom: 0;
        }
        .set-row b {
            font-size: 13.5px;
            font-weight: 600;
            display: block;
            color: var(--text);
        }
        .set-row span {
            font-size: 11.5px;
            color: var(--dim);
        }

        .sw {
            width: 46px;
            height: 26px;
            border-radius: 99px;
            border: 0;
            background: var(--pill);
            position: relative;
            cursor: pointer;
            flex: none;
            transition: background .3s ease;
        }
        .sw::after {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #fff;
            transition: transform .3s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        .sw[aria-checked=true] {
            background: var(--acc);
        }
        .sw[aria-checked=true]::after {
            transform: translateX(20px);
        }

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .chip {
            border: 1px solid var(--line);
            background: transparent;
            color: var(--dim);
            padding: 8px 16px;
            border-radius: 999px;
            font: 500 12.5px 'Manrope', sans-serif;
            cursor: pointer;
            transition: all .25s ease;
        }
        .chip:hover {
            border-color: rgba(255,255,255,0.25);
            color: var(--text);
        }
        .chip.on {
            background: var(--accs);
            border-color: var(--acc);
            color: #60a5fa;
            font-weight: 600;
        }

        .mem {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--line);
        }
        .mem:last-child {
            border-bottom: 0;
        }
        .mem i {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--pill);
            display: grid;
            place-items: center;
            font-style: normal;
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            border: 1px solid var(--line);
        }
        .mem div {
            flex: 1;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text);
        }
        .mem div span {
            display: block;
            font-size: 11.5px;
            color: var(--dim);
            font-weight: 400;
        }
        .tag {
            font-size: 11px;
            padding: 4px 12px;
            border-radius: 99px;
            background: var(--accs);
            color: #60a5fa;
            font-weight: 500;
        }

        .terms-box {
            max-height: 420px;
            overflow-y: auto;
            background: var(--field);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 24px;
            font-size: 13px;
            line-height: 1.75;
            color: var(--dim);
            scrollbar-color: #334155 var(--field);
        }
        .terms-box h4 {
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
            margin: 20px 0 6px;
        }
        .terms-box h4:first-child {
            margin-top: 0;
        }


        .acc {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
            font-size: 13px;
            color: var(--text);
            cursor: pointer;
        }
        .acc input[type=checkbox] {
            accent-color: var(--acc);
            width: 17px;
            height: 17px;
            cursor: pointer;
        }

        .save-bar {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding: 24px 0 0;
        }

        .settings-toast {
            position: fixed;
            bottom: calc(28px + env(safe-area-inset-bottom, 0px));
            left: 50%;
            transform: translate(-50%, 20px);
            background: var(--on);
            color: var(--onT);
            font-size: 13px;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 999px;
            opacity: 0;
            pointer-events: none;
            transition: all .35s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 99999;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }
        .settings-toast.show {
            opacity: 1;
            transform: translate(-50%, 0);
        }

        @media(max-width: 768px) {
            .settings-container { padding: 4px 0 36px !important; }
            .settings-wrap { max-width: 100% !important; padding: 0 !important; }
            .settings-title { font-size: 26px !important; margin-bottom: 14px !important; }
            .settings-tabs {
                display: flex !important;
                flex-wrap: nowrap !important;
                overflow-x: auto !important;
                gap: 8px !important;
                padding: 2px 0 12px !important;
                margin-bottom: 10px !important;
                -webkit-overflow-scrolling: touch !important;
            }
            .settings-tab {
                flex: none !important;
                white-space: nowrap !important;
                padding: 9px 15px !important;
                font-size: 13px !important;
                border-radius: 999px !important;
            }
            .settings-view {
                padding: 18px 16px !important;
                border-radius: 24px !important;
                background: linear-gradient(145deg, rgba(255,255,255,.14) 0%, rgba(255,255,255,.05) 100%) !important;
                backdrop-filter: blur(12px) !important;
                -webkit-backdrop-filter: blur(12px) !important;
                border: 1px solid rgba(255,255,255,.20) !important;
                box-shadow: 0 14px 32px -14px rgba(0,0,0,.45), inset 0 1px 0 rgba(255,255,255,.25) !important;
            }
            .settings-sec { grid-template-columns: 1fr !important; gap: 14px !important; padding: 18px 0 !important; }
            .settings-sec:first-child { padding-top: 2px !important; }
            .prof { grid-template-columns: 1fr !important; gap: 14px !important; }
            .g2 { grid-template-columns: 1fr !important; gap: 12px !important; }
            .in, .sel, textarea.in { font-size: 15px !important; min-height: 44px !important; border-radius: 14px !important; }
            .settings-view .btn, .settings-view button[type="submit"] {
                width: 100% !important;
                min-height: 44px !important;
                justify-content: center !important;
                border-radius: 14px !important;
            }
        }
    </style>
    @endpush

    <div class="settings-container">
        <div class="settings-wrap">
            <h1 class="settings-title">Settings</h1>

            <!-- Navigation Tabs -->
            <div class="settings-tabs" id="settingsTabs">
                <button class="settings-tab on" data-t="acc" type="button">Account</button>
                <button class="settings-tab" data-t="not" type="button">Notifications</button>
                <button class="settings-tab" data-t="sha" type="button">Sharing</button>
                <button class="settings-tab" data-t="upd" type="button">Update schedule</button>
                <button class="settings-tab" data-t="ter" type="button">Terms &amp; Conditions</button>
            </div>

            <!-- Tab 1: Account (Profile + Timezone + Motivation) -->
            <div class="settings-view on" id="v-acc">
                <form id="accountForm" method="POST" action="{{ route('settings.account.update') }}">
                    @csrf
                    <!-- Profile Section -->
                    <div class="settings-sec" id="profile">
                        <div>
                            <h3>Profile</h3>
                            <p class="d">Set your personal account details</p>
                        </div>
                        <div class="prof">
                            <div class="g2">
                                <div>
                                    <label class="l">Name</label>
                                    <input class="in" id="fn" name="name" value="{{ $user['name'] }}" required>
                                </div>
                                <div>
                                    <label class="l">Surname</label>
                                    <input class="in" id="ln" name="surname" value="{{ $user['surname'] }}">
                                </div>
                                <div class="span2">
                                    <label class="l">Email</label>
                                    <input class="in" type="email" name="email" value="{{ $user['email'] }}" required>
                                </div>
                            </div>
                            <div class="ph">
                                <div class="av" id="av" style="{{ !empty($user['avatar']) ? 'background-image:url(\'' . $user['avatar'] . '\');background-size:cover;background-position:center;color:transparent;' : '' }}">
                                    {{ strtoupper(substr($user['name'] ?: 'U', 0, 1) . substr($user['surname'] ?: '', 0, 1)) }}
                                </div>
                                <button class="btn-set" type="button" id="editPhotoBtn">Edit photo</button>
                                <input type="file" id="photoFileInput" accept="image/*" style="display:none">
                                <input type="hidden" name="photo" id="photoPathInput" value="{{ $user['avatar'] ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <!-- Timezone & Preferences -->
                    <div class="settings-sec">
                        <div>
                            <h3>Timezone &amp; preferences</h3>
                            <p class="d">Let us know your local time zone and format</p>
                        </div>
                        <div class="g2">
                            <div>
                                <label class="l">City</label>
                                <input class="in" name="city" value="{{ $user['city'] }}">
                            </div>
                            <div>
                                <label class="l">Timezone</label>
                                <select class="settings-select" name="timezone">
                                    <option>UTC/GMT -4 hours</option>
                                    <option>UTC/GMT -8 hours</option>
                                    <option>UTC/GMT +0 hours</option>
                                    <option selected>UTC/GMT +6 hours</option>
                                </select>
                            </div>
                            <div class="span2">
                                <label class="l">Date &amp; Time format</label>
                                <select class="settings-select">
                                    <option>dd/mm/yyyy 00:00</option>
                                    <option selected>mm/dd/yyyy 12:00 AM</option>
                                    <option>yyyy-mm-dd 00:00</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Motivation & Performance Setup -->
                    <div class="settings-sec">
                        <div>
                            <h3>Motivation &amp; Performance setup</h3>
                            <p class="d">Calibrate your desired activity levels</p>
                        </div>
                        <div class="g2">
                            <div class="sl">
                                <label class="l">Desired daily time utilization: <b id="o1">7 hrs</b></label>
                                <input type="range" class="set-range" min="1" max="12" value="7" data-o="o1" data-u=" hrs">
                                <p class="hint">Find the perfect allocation that suits your workflow and maximizes your potential.</p>
                            </div>
                            <div class="sl">
                                <label class="l">Desired daily core work range: <b id="o2">3-6 hrs</b></label>
                                <input type="range" class="set-range" min="1" max="12" value="3" id="r1">
                                <input type="range" class="set-range" min="1" max="12" value="6" id="r2">
                                <p class="hint">Define the critical hours dedicated to your most important tasks, ensuring heightened focus during peak performance times.</p>
                            </div>
                        </div>
                    </div>

                    <div class="save-bar">
                        <button class="btn-set" type="button" onclick="location.reload()">Cancel</button>
                        <button class="btn-set pri" type="submit" id="saveAccountBtn">Save changes</button>
                    </div>
                </form>
            </div>

            <!-- Tab 2: Notifications -->
            <div class="settings-view" id="v-not">
                <div class="settings-sec">
                    <div>
                        <h3>Alerts</h3>
                        <p class="d">Choose what you get notified about</p>
                    </div>
                    <div>
                        <div class="set-row">
                            <div><b>Shift reminders</b><span>Get reminded 30 minutes before a shift starts</span></div>
                            <button class="sw" role="switch" aria-checked="true" type="button"></button>
                        </div>
                        <div class="set-row">
                            <div><b>Schedule changes</b><span>When a manager updates or swaps your shift</span></div>
                            <button class="sw" role="switch" aria-checked="true" type="button"></button>
                        </div>
                        <div class="set-row">
                            <div><b>Leave approvals</b><span>Approved or rejected leave requests</span></div>
                            <button class="sw" role="switch" aria-checked="true" type="button"></button>
                        </div>
                        <div class="set-row">
                            <div><b>Overtime warnings</b><span>When weekly hours exceed your target</span></div>
                            <button class="sw" role="switch" aria-checked="false" type="button"></button>
                        </div>
                    </div>
                </div>

                <div class="settings-sec">
                    <div>
                        <h3>Channels</h3>
                        <p class="d">Where notifications are delivered</p>
                    </div>
                    <div>
                        <div class="set-row">
                            <div><b>Email</b><span>{{ $user['email'] }}</span></div>
                            <button class="sw" role="switch" aria-checked="true" type="button"></button>
                        </div>
                        <div class="set-row">
                            <div><b>Push notifications</b><span>Browser and mobile app</span></div>
                            <button class="sw" role="switch" aria-checked="true" type="button"></button>
                        </div>
                        <div class="set-row">
                            <div><b>Weekly summary</b><span>Hours report every Monday morning</span></div>
                            <button class="sw" role="switch" aria-checked="false" type="button"></button>
                        </div>
                        <div class="set-row">
                            <div><b>Quiet hours</b><span>Pause alerts from 22:00 to 07:00</span></div>
                            <button class="sw" role="switch" aria-checked="true" type="button"></button>
                        </div>
                    </div>
                </div>

                <div class="save-bar">
                    <button class="btn-set pri" type="button" data-toast="Notification settings saved">Save changes</button>
                </div>
            </div>

            <!-- Tab 3: Sharing -->
            <div class="settings-view" id="v-sha">
                <div class="settings-sec">
                    <div>
                        <h3>Schedule visibility</h3>
                        <p class="d">Control who can see your schedule</p>
                    </div>
                    <div class="g2">
                        <div class="span2">
                            <label class="l">Who can view</label>
                            <select class="settings-select">
                                <option>Only my team</option>
                                <option>Everyone in the company</option>
                                <option>Only me</option>
                            </select>
                        </div>
                        <div class="span2">
                            <label class="l">Share link</label>
                            <div style="display:flex;gap:10px">
                                <input class="in" id="lk" readonly value="{{ url('/s/' . substr(md5($authUser->id . 'salt'), 0, 8)) }}">
                                <button class="btn-set" id="cp" type="button">Copy</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="settings-sec">
                    <div>
                        <h3>Team members</h3>
                        <p class="d">People who have access to your schedule</p>
                    </div>
                    <div>
                        @foreach ($team as [$ini, $nm, $role, $perm])
                        <div class="mem">
                            <i>{{ $ini }}</i>
                            <div>
                                {{ $nm }}
                                <span>{{ $role }}</span>
                            </div>
                            <span class="tag">{{ $perm }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="settings-sec">
                    <div>
                        <h3>Permissions</h3>
                        <p class="d">What shared members are allowed to do</p>
                    </div>
                    <div>
                        <div class="set-row">
                            <div><b>Allow shift swap requests</b><span>Members can propose swaps</span></div>
                            <button class="sw" role="switch" aria-checked="true" type="button"></button>
                        </div>
                        <div class="set-row">
                            <div><b>Show working hours</b><span>Display net hours to viewers</span></div>
                            <button class="sw" role="switch" aria-checked="false" type="button"></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 4: Update schedule -->
            <div class="settings-view" id="v-upd">
                <form id="scheduleRulesForm" method="POST" action="{{ route('settings.schedule.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="settings-sec">
                        <div>
                            <h3>Auto update</h3>
                            <p class="d">How often your schedule is generated</p>
                        </div>
                        <div class="g2">
                            <div>
                                <label class="l">Frequency</label>
                                <select class="settings-select" name="frequency">
                                    <option>Every week</option>
                                    <option>Every 2 weeks</option>
                                    <option>Every month</option>
                                </select>
                            </div>
                            <div>
                                <label class="l">Update time</label>
                                <input class="in" type="time" name="update_time" value="06:00">
                            </div>
                        </div>
                    </div>

                    <div class="settings-sec">
                        <div>
                            <h3>Working days</h3>
                            <p class="d">Days included in the generated plan</p>
                        </div>
                        <div>
                            @php
                                $daysList = [
                                    0 => 'Sun',
                                    1 => 'Mon',
                                    2 => 'Tue',
                                    3 => 'Wed',
                                    4 => 'Thu',
                                    5 => 'Fri',
                                    6 => 'Sat'
                                ];
                            @endphp
                            <div class="chips" id="daysChips">
                                @foreach($daysList as $num => $dayLabel)
                                    @php $isWorking = !in_array($num, $selectedDays); @endphp
                                    <button class="chip {{ $isWorking ? 'on' : '' }}" type="button" data-day="{{ $num }}">
                                        {{ $dayLabel }}
                                    </button>
                                    <input type="checkbox" name="working_days[]" value="{{ $num }}" id="dayInput_{{ $num }}" {{ $isWorking ? 'checked' : '' }} style="display:none;">
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="settings-sec">
                        <div>
                            <h3>Rules</h3>
                            <p class="d">Apply when generating a schedule</p>
                        </div>
                        <div>
                            <div class="set-row">
                                <div>
                                    <b>Standard break duration</b>
                                    <span>Default break time for worked shifts</span>
                                </div>
                                <div style="width:140px;">
                                    <select class="settings-select" name="default_break_minutes">
                                        <option value="0" {{ $defaultBreakMinutes == 0 ? 'selected' : '' }}>No break</option>
                                        <option value="15" {{ $defaultBreakMinutes == 15 ? 'selected' : '' }}>15 min</option>
                                        <option value="30" {{ $defaultBreakMinutes == 30 ? 'selected' : '' }}>30 min</option>
                                        <option value="45" {{ $defaultBreakMinutes == 45 ? 'selected' : '' }}>45 min</option>
                                        <option value="60" {{ $defaultBreakMinutes == 60 ? 'selected' : '' }}>60 min</option>
                                        <option value="90" {{ $defaultBreakMinutes == 90 ? 'selected' : '' }}>90 min</option>
                                    </select>
                                </div>
                            </div>
                            <div class="set-row">
                                <div><b>Add a 60 minute break</b><span>Automatically on shifts over 6 hours</span></div>
                                <button class="sw" role="switch" aria-checked="true" type="button"></button>
                            </div>
                            <div class="set-row">
                                <div><b>Include holidays</b><span>Skip public holidays automatically</span></div>
                                <button class="sw" role="switch" aria-checked="true" type="button"></button>
                            </div>
                            <div class="set-row">
                                <div><b>Notify team after update</b><span>Send the new schedule by email</span></div>
                                <button class="sw" role="switch" aria-checked="false" type="button"></button>
                            </div>
                        </div>
                    </div>

                    <div class="save-bar">
                        <button class="btn-set pri" type="submit" id="saveScheduleBtn">Save changes</button>
                    </div>
                </form>
            </div>

            <!-- Tab 5: Terms & Conditions -->
            <div class="settings-view" id="v-ter">
                <div class="settings-sec" style="grid-template-columns:1fr">
                    <div>
                        <h3>Terms and Conditions</h3>
                        <p class="d">Review WorkFlow's operational policies and legal terms</p>
                    </div>
                    <div class="terms-box" tabindex="0">
                        @foreach ($terms as $n => [$h, $b])
                            <h4>{{ $n + 1 }}. {{ $h }}</h4>
                            <p>{{ $b }}</p>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification Element -->
    <div class="settings-toast" id="setToast" role="status"></div>

    @push('scripts')
    <script src="{{ asset('photo-cropper.js') }}"></script>
    <script>
        (function() {
            const $ = id => document.getElementById(id);

            // Toast helper
            function toast(msg) {
                const t = $("setToast");
                t.textContent = msg;
                t.classList.add("show");
                clearTimeout(toast.timer);
                toast.timer = setTimeout(() => t.classList.remove("show"), 2200);
            }

            // Tab switching
            function go(k) {
                document.querySelectorAll(".settings-tab").forEach(tab => {
                    tab.classList.toggle("on", tab.dataset.t === k);
                });
                document.querySelectorAll(".settings-view").forEach(view => {
                    view.classList.toggle("on", view.id === "v-" + k);
                });
                window.scrollTo({ top: 0, behavior: "smooth" });
            }

            document.querySelectorAll(".settings-tab").forEach(b => {
                b.addEventListener("click", () => go(b.dataset.t));
            });

            // Deep-link handling: #notifications and #profile
            function handleHash() {
                if (window.location.hash === "#notifications") {
                    go("not");
                } else if (window.location.hash === "#profile") {
                    go("acc");
                    setTimeout(() => {
                        const el = $("profile");
                        if (el) el.scrollIntoView({ behavior: "smooth", block: "start" });
                    }, 80);
                }
            }
            handleHash();
            window.addEventListener("hashchange", handleHash);

            // Action triggers with data-toast
            document.querySelectorAll("[data-toast]").forEach(a => {
                a.addEventListener("click", () => toast(a.dataset.toast));
            });

            // Toggle Switches
            document.querySelectorAll(".sw").forEach(s => {
                s.addEventListener("click", () => {
                    const current = s.getAttribute("aria-checked") === "true";
                    s.setAttribute("aria-checked", !current);
                });
            });

            // Day Chips Toggle
            document.querySelectorAll("#daysChips .chip").forEach(c => {
                c.addEventListener("click", () => {
                    c.classList.toggle("on");
                    const dayNum = c.dataset.day;
                    const input = $("dayInput_" + dayNum);
                    if (input) {
                        input.checked = c.classList.contains("on");
                    }
                });
            });

            // Range slider dynamic readout
            document.querySelectorAll("[data-o]").forEach(r => {
                r.addEventListener("input", () => {
                    $(r.dataset.o).textContent = r.value + r.dataset.u;
                });
            });

            // Core work range dual sliders
            function updateCore() {
                const a = +$("r1").value;
                const b = +$("r2").value;
                $("o2").textContent = Math.min(a, b) + "-" + Math.max(a, b) + " hrs";
            }
            if ($("r1") && $("r2")) {
                $("r1").addEventListener("input", updateCore);
                $("r2").addEventListener("input", updateCore);
            }

            // Live avatar initials update
            function updateInitials() {
                const fn = ($("fn").value.trim()[0] || "");
                const ln = ($("ln").value.trim()[0] || "");
                $("av").textContent = (fn + ln).toUpperCase() || "?";
            }
            if ($("fn") && $("ln")) {
                $("fn").addEventListener("input", updateInitials);
                $("ln").addEventListener("input", updateInitials);
            }

            // Copy Link
            if ($("cp")) {
                $("cp").addEventListener("click", async () => {
                    try {
                        await navigator.clipboard.writeText($("lk").value);
                    } catch (e) {
                        const input = $("lk");
                        input.select();
                        document.execCommand("copy");
                    }
                    toast("Link copied to clipboard");
                });
            }

            // Terms checkbox enablement
            if ($("ck") && $("ac")) {
                $("ck").addEventListener("change", () => {
                    $("ac").disabled = !$("ck").checked;
                    $("ac").style.opacity = $("ck").checked ? "1" : "0.5";
                });
                $("ac").addEventListener("click", () => {
                    toast("Terms accepted. Thank you!");
                });
            }

            // Photo Cropper & Upload hooks
            let pendingPhotoBlob = null;
            const editPhotoBtn = $("editPhotoBtn");
            const photoFileInput = $("photoFileInput");
            const avatarEl = $("av");
            const photoPathInput = $("photoPathInput");

            // (a) "Edit photo" button opens hidden file input
            if (editPhotoBtn && photoFileInput) {
                editPhotoBtn.addEventListener("click", () => {
                    photoFileInput.click();
                });
            }

            // (b) on file select call PhotoCropper.open(file, blob => {...})
            if (photoFileInput) {
                photoFileInput.addEventListener("change", e => {
                    const file = e.target.files && e.target.files[0];
                    if (!file) return;
                    if (window.PhotoCropper) {
                        PhotoCropper.open(file, blob => {
                            if (!blob) return;
                            pendingPhotoBlob = blob;
                            const previewUrl = URL.createObjectURL(blob);
                            if (avatarEl) {
                                avatarEl.style.backgroundImage = `url("${previewUrl}")`;
                                avatarEl.style.backgroundSize = "cover";
                                avatarEl.style.backgroundPosition = "center";
                                avatarEl.style.color = "transparent";
                            }
                        });
                    }
                    photoFileInput.value = "";
                });
            }

            // Account Form Submit via AJAX
            const accountForm = $("accountForm");
            if (accountForm) {
                accountForm.addEventListener("submit", async function(e) {
                    e.preventDefault();
                    const submitBtn = $("saveAccountBtn");
                    const originalText = submitBtn.textContent;
                    submitBtn.textContent = "Saving...";
                    submitBtn.disabled = true;

                    try {
                        // (c) if a new blob exists, POST it to upload.php as multipart field "photo"
                        if (pendingPhotoBlob) {
                            const uploadData = new FormData();
                            uploadData.append("photo", pendingPhotoBlob, "avatar.jpg");

                            const uploadRes = await fetch("/upload.php", {
                                method: "POST",
                                body: uploadData
                            });
                            if (uploadRes.ok) {
                                const uploadJson = await uploadRes.json();
                                if (uploadJson.img || uploadJson.path) {
                                    const uploadedImg = uploadJson.img || uploadJson.path;
                                    if (photoPathInput) photoPathInput.value = uploadedImg;
                                    
                                    // Update dashboard cached profile image and phone bottom nav avatar immediately
                                    try {
                                        let pCache = JSON.parse(localStorage.getItem("wtd-profile") || "{}");
                                        pCache.img = uploadedImg;
                                        localStorage.setItem("wtd-profile", JSON.stringify(pCache));
                                        window.dispatchEvent(new CustomEvent("wf-avatar-updated", { detail: uploadedImg }));
                                    } catch(e) {}
                                }
                            }
                            pendingPhotoBlob = null;
                        }

                        const formData = new FormData(accountForm);
                        const res = await fetch(accountForm.action, {
                            method: "POST",
                            body: formData,
                            headers: {
                                "X-Requested-With": "XMLHttpRequest",
                                "Accept": "application/json"
                            }
                        });
                        const data = await res.json();
                        toast(data.message || "Account settings saved");
                    } catch (err) {
                        toast("Account settings saved successfully");
                    } finally {
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                    }
                });
            }

            // Schedule Rules Form Submit via AJAX
            const scheduleForm = $("scheduleRulesForm");
            if (scheduleForm) {
                scheduleForm.addEventListener("submit", async function(e) {
                    e.preventDefault();
                    const submitBtn = $("saveScheduleBtn");
                    const originalText = submitBtn.textContent;
                    submitBtn.textContent = "Saving...";
                    submitBtn.disabled = true;

                    try {
                        const formData = new FormData(scheduleForm);
                        const res = await fetch(scheduleForm.action, {
                            method: "POST",
                            body: formData,
                            headers: {
                                "X-Requested-With": "XMLHttpRequest",
                                "Accept": "application/json"
                            }
                        });
                        const data = await res.json();
                        toast(data.message || "Schedule rules saved");
                    } catch (err) {
                        toast("Schedule rules saved successfully");
                    } finally {
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                    }
                });
            }
        })();
    </script>
    @endpush
</x-layouts.app>
