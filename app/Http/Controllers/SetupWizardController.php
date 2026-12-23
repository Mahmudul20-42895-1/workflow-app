<?php

namespace App\Http\Controllers;

use App\Models\EmployeeProfile;
use App\Models\Shift;
use App\Models\User;
use App\Models\WeeklyOffDay;
use App\Services\ScheduleGenerationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SetupWizardController extends Controller
{
    protected ScheduleGenerationService $generationService;

    public function __construct(ScheduleGenerationService $generationService)
    {
        $this->generationService = $generationService;
    }

    /**
     * Display the First-Time Setup Wizard.
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $profile = $user->employeeProfile ?? new EmployeeProfile(['employee_name' => $user->name]);
        $shifts = $user->shifts()->orderBy('start_time')->get();
        $weeklyOffDays = $user->weeklyOffDays()->pluck('day_of_week')->toArray();

        // Default suggestions for shifts if none exist yet
        $defaultShifts = [
            ['name' => 'Morning Shift', 'start' => '08:00', 'end' => '16:00', 'break' => 45, 'color' => '#0D9488'],
            ['name' => 'Day Shift', 'start' => '09:00', 'end' => '17:00', 'break' => 60, 'color' => '#06B6D4'],
            ['name' => 'Evening Shift', 'start' => '16:00', 'end' => '00:00', 'break' => 45, 'color' => '#F59E0B'],
            ['name' => 'Night Shift (Overnight)', 'start' => '22:00', 'end' => '06:00', 'break' => 60, 'color' => '#8B5CF6'],
        ];

        return view('setup.wizard', compact('user', 'profile', 'shifts', 'weeklyOffDays', 'defaultShifts'));
    }

    /**
     * Process Setup Wizard submission & generate schedule dynamically.
     */
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            // Step 1: Employee info
            'employee_name' => ['required', 'string', 'max:255'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],

            // Step 2: Schedule Period
            'schedule_type' => ['required', 'in:30_days,calendar_month,custom_range'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],

            // Step 3: Shift configuration
            'shift_name' => ['required', 'string', 'max:100'],
            'start_time' => ['required', 'string'],
            'end_time' => ['required', 'string'],
            'shift_color' => ['nullable', 'string'],
            'shift_description' => ['nullable', 'string'],

            // Step 4: Break duration (Mandatory user input)
            'break_hours' => ['required', 'integer', 'min:0'],
            'break_minutes' => ['required', 'integer', 'min:0', 'max:59'],

            // Step 5: Weekly off days (Mandatory user selection)
            'weekly_off_days' => ['required', 'array', 'min:1'],
            'weekly_off_days.*' => ['integer', 'between:0,6'],
        ], [
            'weekly_off_days.required' => 'Please select at least one weekly off day from Monday through Sunday.',
            'break_hours.required' => 'Break duration is required. Please specify hours and minutes.',
            'shift_name.required' => 'Please enter a name for your shift.',
        ]);

        // Calculate total break minutes from user input
        $totalBreakMinutes = ((int) $request->break_hours * 60) + (int) $request->break_minutes;

        // 1. Update Employee Profile on initial setup or when "Also update my profile" is checked
        if (!$user->hasCompletedSetup() || $request->boolean('update_profile')) {
            $existing = $user->employeeProfile;
            $user->employeeProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'employee_name' => $request->employee_name,
                    'job_title' => $request->job_title,
                    'department' => $request->department,
                    'company_name' => $request->company_name,
                    'phone' => $request->filled('phone') ? $request->phone : ($existing?->phone),
                    'work_location' => $request->filled('work_location') ? $request->work_location : ($existing?->work_location),
                    'email' => $request->filled('email') ? $request->email : ($existing?->email),
                    'salary_type' => $request->filled('salary_type') ? $request->salary_type : ($existing?->salary_type ?? 'monthly'),
                    'basic_salary' => $request->filled('basic_salary') ? (float) $request->basic_salary : ($existing?->basic_salary ?? 0),
                    'allowance' => $request->filled('allowance') ? (float) $request->allowance : ($existing?->allowance ?? 0),
                    'overtime_rate' => $request->filled('overtime_rate') ? (float) $request->overtime_rate : ($existing?->overtime_rate ?? 0),
                    'deduction' => $request->filled('deduction') ? (float) $request->deduction : ($existing?->deduction ?? 0),
                ]
            );
        }

        // 2. Save or update the configured Shift (avoid duplicates on retry/re-submit)
        $shift = $user->shifts()->updateOrCreate(
            [
                'shift_name' => $request->shift_name,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
            ],
            [
                'default_break_minutes' => $totalBreakMinutes,
                'color_code' => $request->shift_color ?: '#0D9488',
                'description' => $request->shift_description,
                'is_active' => true,
            ]
        );

        // 3. Compute schedule date boundaries based on period choice
        $startDate = Carbon::parse($request->start_date);
        if ($request->schedule_type === '30_days') {
            $endDate = (clone $startDate)->addDays(29);
        } elseif ($request->schedule_type === 'calendar_month') {
            $startDate = $startDate->startOfMonth();
            $endDate = (clone $startDate)->endOfMonth();
        } else {
            $endDate = Carbon::parse($request->end_date ?? (clone $startDate)->addDays(29));
        }

        // 4. Generate Schedule via Engine
        try {
            $schedule = $this->generationService->generate($user, [
                'title' => $request->schedule_title ?? ('Schedule ' . $startDate->format('M Y')),
                'schedule_type' => $request->schedule_type,
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'primary_shift_id' => $shift->id,
                'weekly_off_days' => $request->weekly_off_days,
                'shift_break_minutes' => $totalBreakMinutes,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('SetupWizard generate failed: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return back()->withInput()->withErrors(['setup' => 'Could not create schedule: ' . $e->getMessage()]);
        }

        // Save employee & salary snapshot on this schedule only
        $schedule->update([
            'employee_name' => $request->employee_name,
            'job_title' => $request->job_title,
            'department' => $request->department,
            'phone' => $request->phone,
            'work_location' => $request->work_location,
            'email' => $request->email,
            'salary_type' => $request->salary_type ?: 'monthly',
            'basic_salary' => $request->filled('basic_salary') ? (float) $request->basic_salary : null,
            'allowance' => $request->filled('allowance') ? (float) $request->allowance : null,
            'overtime_rate' => $request->filled('overtime_rate') ? (float) $request->overtime_rate : null,
            'deduction' => $request->filled('deduction') ? (float) $request->deduction : null,
        ]);

        return redirect()->route('schedules.show', $schedule)->with('success', 'Smart schedule generated successfully based on your custom configuration!');
    }

    public function meProfile()
    {
        $p = Auth::user()->employeeProfile;

        return response()->json([
            'employee_name' => $p?->employee_name ?? '',
            'job_title' => $p?->job_title ?? '',
            'department' => $p?->department ?? '',
            'phone' => $p?->phone ?? '',
            'work_location' => $p?->work_location ?? '',
            'email' => $p?->email ?? '',
            'salary_type' => $p?->salary_type ?? 'monthly',
            'basic_salary' => $p && $p->basic_salary > 0 ? (float) $p->basic_salary : '',
            'allowance' => $p && $p->allowance > 0 ? (float) $p->allowance : '',
            'overtime_rate' => $p && $p->overtime_rate > 0 ? (float) $p->overtime_rate : '',
            'deduction' => $p && $p->deduction > 0 ? (float) $p->deduction : '',
        ]);
    }

    public function updateIncome(Request $request)
    {
        $validated = $request->validate([
            'basic_salary' => ['nullable', 'numeric', 'min:0'],
            'allowance' => ['nullable', 'numeric', 'min:0'],
            'deduction' => ['nullable', 'numeric', 'min:0'],
        ]);

        $user = Auth::user();
        $existing = $user->employeeProfile;

        $user->employeeProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'employee_name' => $existing?->employee_name ?? $user->name,
                'basic_salary' => array_key_exists('basic_salary', $validated) && $validated['basic_salary'] !== null ? (float) $validated['basic_salary'] : ($existing?->basic_salary ?? 0),
                'allowance' => array_key_exists('allowance', $validated) && $validated['allowance'] !== null ? (float) $validated['allowance'] : ($existing?->allowance ?? 0),
                'deduction' => array_key_exists('deduction', $validated) && $validated['deduction'] !== null ? (float) $validated['deduction'] : ($existing?->deduction ?? 0),
            ]
        );

        return response()->json(['ok' => true]);
    }
}
