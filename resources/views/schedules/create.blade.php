<x-layouts.app>
    <x-slot:title>Create New Schedule</x-slot:title>
    <x-slot:header>Create Schedule</x-slot:header>

    <div class="w-full card-glass p-8 rounded-3xl border border-slate-800 shadow-xl space-y-6">
        <form method="POST" action="{{ route('schedules.store') }}" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Schedule Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', 'Schedule ' . now()->format('M Y')) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" x-data="{ type: '30_days' }">
                <div>
                    <label for="schedule_type" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Schedule Type *</label>
                    <select id="schedule_type" name="schedule_type" x-model="type" class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-teal-500">
                        <option value="30_days">30 Days</option>
                        <option value="calendar_month">Full Calendar Month</option>
                        <option value="custom_range">Custom Range</option>
                    </select>
                </div>

                <div>
                    <label for="start_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Start Date *</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-teal-500">
                </div>

                <div x-show="type === 'custom_range'">
                    <label for="end_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">End Date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', now()->addDays(29)->format('Y-m-d')) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-teal-500">
                </div>
            </div>

            <div>
                <label for="primary_shift_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Primary Shift Assignment *</label>
                <select id="primary_shift_id" name="primary_shift_id" required class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-teal-500">
                    @foreach($shifts as $shift)
                        <option value="{{ $shift->id }}">{{ $shift->shift_name }} ({{ substr($shift->start_time, 0, 5) }} - {{ substr($shift->end_time, 0, 5) }}, Break: {{ $shift->default_break_minutes }}m)</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Weekly Off Days Selection (All 7 Days):</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2">
                    @php
                        $daysMap = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 0 => 'Sun'];
                    @endphp
                    @foreach($daysMap as $num => $dayName)
                        <label class="relative flex flex-col items-center justify-center p-3 rounded-2xl border cursor-pointer select-none text-xs {{ in_array($num, $weeklyOffDays) ? 'bg-rose-500/10 border-rose-500 text-rose-300' : 'bg-navy-950 border-slate-700 text-slate-400' }}">
                            <input type="checkbox" name="weekly_off_days[]" value="{{ $num }}" {{ in_array($num, $weeklyOffDays) ? 'checked' : '' }} class="sr-only">
                            <span class="font-bold">{{ $dayName }}</span>
                            <span class="text-[9px] uppercase mt-1">{{ in_array($num, $weeklyOffDays) ? 'OFF' : 'WORK' }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-slate-800">
                <a href="{{ route('schedules.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 text-slate-300 text-sm font-medium">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-white font-semibold text-sm shadow-lg shadow-teal-500/20">
                    Generate Schedule
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
