<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\User;
use App\Services\ScheduleExportService;
use App\Services\ScheduleGenerationService;
use App\Services\ScheduleStatisticsService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    protected ScheduleGenerationService $generationService;
    protected ScheduleStatisticsService $statsService;
    protected ScheduleExportService $exportService;

    public function __construct(
        ScheduleGenerationService $generationService,
        ScheduleStatisticsService $statsService,
        ScheduleExportService $exportService
    ) {
        $this->generationService = $generationService;
        $this->statsService = $statsService;
        $this->exportService = $exportService;
    }

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $schedules = $user->schedules()->withCount('days')->latest('start_date')->get();

        return view('schedules.index', compact('schedules'));
    }

    public function show(Schedule $schedule)
    {
        /** @var User $user */
        $user = Auth::user();

        // User Data Isolation
        if ($schedule->user_id !== $user->id) {
            abort(403, 'Unauthorized access to schedule.');
        }

        $days = $schedule->days()->with('shift')->orderBy('work_date', 'asc')->get();
        $shifts = $user->shifts()->where('is_active', true)->orderBy('shift_name')->get();
        $metrics = $this->statsService->getDashboardMetrics($schedule);

        return view('schedules.show', compact('schedule', 'days', 'shifts', 'metrics'));
    }

    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        $shifts = $user->shifts()->where('is_active', true)->get();
        $weeklyOffDays = $user->weeklyOffDays()->pluck('day_of_week')->toArray();

        return view('schedules.create', compact('shifts', 'weeklyOffDays'));
    }

    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'schedule_type' => ['required', 'in:30_days,calendar_month,custom_range'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'primary_shift_id' => ['required', 'exists:shifts,id'],
            'weekly_off_days' => ['required', 'array', 'min:1'],
            'weekly_off_days.*' => ['integer', 'between:0,6'],
        ]);

        $startDate = Carbon::parse($request->start_date);
        if ($request->schedule_type === '30_days') {
            $endDate = (clone $startDate)->addDays(29);
        } elseif ($request->schedule_type === 'calendar_month') {
            $startDate = $startDate->startOfMonth();
            $endDate = (clone $startDate)->endOfMonth();
        } else {
            $endDate = Carbon::parse($request->end_date ?? (clone $startDate)->addDays(29));
        }

        $schedule = $this->generationService->generate($user, [
            'title' => $request->title,
            'schedule_type' => $request->schedule_type,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'primary_shift_id' => $request->primary_shift_id,
            'weekly_off_days' => $request->weekly_off_days,
        ]);

        return redirect()->route('schedules.show', $schedule)->with('success', 'New schedule generated successfully!');
    }

    public function setActive(Schedule $schedule)
    {
        /** @var User $user */
        $user = Auth::user();
        if ($schedule->user_id !== $user->id) {
            abort(403);
        }

        $user->schedules()->update(['is_active' => false]);
        $schedule->update(['is_active' => true]);

        return back()->with('success', "Active schedule switched to '{$schedule->title}'.");
    }

    public function exportExcel(Schedule $schedule)
    {
        /** @var User $user */
        $user = Auth::user();
        if ($schedule->user_id !== $user->id) {
            abort(403);
        }

        return $this->exportService->exportExcel($schedule);
    }

    public function exportCsv(Schedule $schedule)
    {
        /** @var User $user */
        $user = Auth::user();
        if ($schedule->user_id !== $user->id) {
            abort(403);
        }

        return $this->exportService->exportCsv($schedule);
    }

    public function destroy(Schedule $schedule)
    {
        /** @var User $user */
        $user = Auth::user();
        if ($schedule->user_id !== $user->id) {
            abort(403);
        }

        $schedule->delete();

        return redirect()->route('schedules.index')->with('success', 'Schedule deleted successfully.');
    }
}
