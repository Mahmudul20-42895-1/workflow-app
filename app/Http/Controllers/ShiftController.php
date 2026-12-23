<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\User;
use App\Services\ScheduleGenerationService;
use App\Services\WorkingHoursCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShiftController extends Controller
{
    protected WorkingHoursCalculationService $calcService;
    protected ScheduleGenerationService $scheduleGenService;

    public function __construct(
        WorkingHoursCalculationService $calcService,
        ScheduleGenerationService $scheduleGenService
    ) {
        $this->calcService = $calcService;
        $this->scheduleGenService = $scheduleGenService;
    }

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $shifts = $user->shifts()->orderBy('start_time')->get();

        return view('shifts.index', compact('shifts'));
    }

    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        $weeklyOffDays = $user->weeklyOffDays()->pluck('day_of_week')->toArray();
        if (empty($weeklyOffDays)) {
            $weeklyOffDays = [5, 6]; // Friday, Saturday as default
        }

        return view('shifts.create', compact('weeklyOffDays'));
    }

    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'shift_name' => ['required', 'string', 'max:100'],
            'start_time' => ['required', 'string'],
            'end_time' => ['required', 'string'],
            'break_minutes' => ['required', 'integer', 'min:0'],
            'late_grace_minutes' => ['nullable', 'integer', 'min:0', 'max:240'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0'],
            'penalty_amount' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:10'],
            'color_code' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'schedule_type' => ['nullable', 'in:30_days,calendar_month,custom_range'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'weekly_off_days' => ['nullable', 'array'],
            'weekly_off_days.*' => ['integer', 'between:0,6'],
        ]);

        $shift = $user->shifts()->create([
            'shift_name' => $request->shift_name,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'default_break_minutes' => (int) $request->break_minutes,
            'late_grace_minutes' => (int) ($request->late_grace_minutes ?? 0),
            'hourly_rate' => $request->hourly_rate !== null ? (float) $request->hourly_rate : 0.00,
            'penalty_amount' => $request->penalty_amount !== null ? (float) $request->penalty_amount : 0.00,
            'currency' => $request->currency ?: 'BDT',
            'color_code' => $request->color_code ?: '#0D9488',
            'description' => $request->description,
            'is_active' => true,
        ]);

        // Auto-generate Schedule based on shift and schedule options
        $schedType = $request->input('schedule_type', '30_days');
        $startDate = Carbon::parse($request->input('start_date', now()->format('Y-m-d')));
        if ($schedType === '30_days') {
            $endDate = (clone $startDate)->addDays(29);
        } elseif ($schedType === 'calendar_month') {
            $startDate = $startDate->startOfMonth();
            $endDate = (clone $startDate)->endOfMonth();
        } else {
            $endDate = Carbon::parse($request->input('end_date', (clone $startDate)->addDays(29)->format('Y-m-d')));
        }

        $offDays = $request->input('weekly_off_days');
        if (!is_array($offDays) || empty($offDays)) {
            $offDays = $user->weeklyOffDays()->pluck('day_of_week')->toArray();
            if (empty($offDays)) {
                $offDays = [5, 6]; // Friday, Saturday default
            }
        }

        $this->scheduleGenService->generate($user, [
            'title' => 'Schedule ' . $startDate->format('M Y') . ' (' . $shift->shift_name . ')',
            'schedule_type' => $schedType,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'primary_shift_id' => $shift->id,
            'weekly_off_days' => $offDays,
            'shift_break_minutes' => (int) $request->break_minutes,
        ]);

        return redirect()->route('shifts.index')->with('success', "Shift '{$shift->shift_name}' created.");
    }

    public function edit(Shift $shift)
    {
        /** @var User $user */
        $user = Auth::user();
        if ($shift->user_id !== $user->id) {
            abort(403);
        }

        return view('shifts.edit', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        /** @var User $user */
        $user = Auth::user();
        if ($shift->user_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'shift_name' => ['required', 'string', 'max:100'],
            'start_time' => ['required', 'string'],
            'end_time' => ['required', 'string'],
            'break_minutes' => ['required', 'integer', 'min:0'],
            'late_grace_minutes' => ['nullable', 'integer', 'min:0', 'max:240'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0'],
            'penalty_amount' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:10'],
            'color_code' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'apply_to_schedule' => ['nullable', 'in:none,future,all'],
            'basic_salary' => ['nullable', 'numeric', 'min:0'],
            'allowance' => ['nullable', 'numeric', 'min:0'],
            'deduction' => ['nullable', 'numeric', 'min:0'],
        ]);

        $shift->update([
            'shift_name' => $request->shift_name,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'default_break_minutes' => (int) $request->break_minutes,
            'late_grace_minutes' => (int) ($request->late_grace_minutes ?? 0),
            'hourly_rate' => $request->hourly_rate !== null ? (float) $request->hourly_rate : 0.00,
            'penalty_amount' => $request->penalty_amount !== null ? (float) $request->penalty_amount : 0.00,
            'currency' => $request->currency ?: 'BDT',
            'color_code' => $request->color_code ?: '#0D9488',
            'description' => $request->description,
        ]);

        if ($request->hasAny(['basic_salary', 'allowance', 'deduction'])) {
            $prof = $user->employeeProfile;
            $user->employeeProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'employee_name' => $prof?->employee_name ?? $user->name,
                    'basic_salary' => $request->filled('basic_salary') ? (float) $request->basic_salary : ($prof?->basic_salary ?? 0),
                    'allowance' => $request->filled('allowance') ? (float) $request->allowance : ($prof?->allowance ?? 0),
                    'deduction' => $request->filled('deduction') ? (float) $request->deduction : ($prof?->deduction ?? 0),
                ]
            );
        }

        // If user asked to apply changes to existing schedule days
        $applyMode = $request->input('apply_to_schedule', 'none');
        if ($applyMode !== 'none') {
            $activeSchedule = $user->activeSchedule();
            if ($activeSchedule) {
                $query = $activeSchedule->days()->where('shift_id', $shift->id);
                if ($applyMode === 'future') {
                    $query->where('work_date', '>=', now()->format('Y-m-d'));
                }

                $daysToUpdate = $query->get();
                $timeIn = substr($shift->start_time, 0, 5);
                $timeOut = substr($shift->end_time, 0, 5);

                foreach ($daysToUpdate as $day) {
                    $calc = $this->calcService->calculateNetWorkingMinutes($timeIn, $timeOut, $shift->default_break_minutes, $day->status);
                    $day->update([
                        'time_in' => $timeIn,
                        'time_out' => $timeOut,
                        'break_minutes' => $shift->default_break_minutes,
                        'working_minutes' => $calc['working_minutes'],
                        'is_overnight' => $calc['is_overnight'],
                    ]);
                }
            }
        }

        return redirect()->route('shifts.index')->with('success', "Shift '{$shift->shift_name}' updated.");
    }

    public function toggle(Shift $shift)
    {
        /** @var User $user */
        $user = Auth::user();
        if ($shift->user_id !== $user->id) {
            abort(403);
        }

        $shift->is_active = !$shift->is_active;
        $shift->save();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => (bool)$shift->is_active,
                'message' => "Shift '{$shift->shift_name}' is now " . ($shift->is_active ? 'active' : 'inactive') . "."
            ]);
        }

        return redirect()->route('shifts.index')->with('success', "Shift '{$shift->shift_name}' is now " . ($shift->is_active ? 'active' : 'inactive') . '.');
    }

    public function destroy(Shift $shift)
    {
        /** @var User $user */
        $user = Auth::user();
        if ($shift->user_id !== $user->id) {
            abort(403);
        }

        $name = $shift->shift_name;
        $shift->delete();

        return redirect()->route('shifts.index')->with('success', "Shift '{$name}' deleted.");
    }
}
