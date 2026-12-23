<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\ScheduleDay;
use App\Models\Shift;
use App\Models\User;
use App\Services\ScheduleStatisticsService;
use App\Services\WorkingHoursCalculationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleDayController extends Controller
{
    protected WorkingHoursCalculationService $calcService;
    protected ScheduleStatisticsService $statsService;

    public function __construct(
        WorkingHoursCalculationService $calcService,
        ScheduleStatisticsService $statsService
    ) {
        $this->calcService = $calcService;
        $this->statsService = $statsService;
    }

    /**
     * Inline AJAX update for single day row in Excel grid.
     */
    public function update(Request $request, ScheduleDay $day): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // User Data Isolation
        if ($day->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:WORKING,OFF,SPECIAL_WORK,LEAVE,HOLIDAY'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'time_in' => ['nullable', 'string'],
            'time_out' => ['nullable', 'string'],
            'break_minutes' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $status = $validated['status'];
        $shiftId = $validated['shift_id'] ?? null;
        $timeIn = $validated['time_in'] ?? null;
        $timeOut = $validated['time_out'] ?? null;
        $breakMinutes = (int) $validated['break_minutes'];
        $notes = $validated['notes'] ?? null;

        // If shift changed and no explicit times passed, default to shift's configured timings
        if ($shiftId && $shiftId != $day->shift_id && empty($request->input('manual_times'))) {
            $shift = $user->shifts()->find($shiftId);
            if ($shift) {
                $timeIn = substr($shift->start_time, 0, 5);
                $timeOut = substr($shift->end_time, 0, 5);
                $breakMinutes = $shift->default_break_minutes;
            }
        }

        // Calculate net working minutes and overnight status
        $calc = $this->calcService->calculateNetWorkingMinutes($timeIn, $timeOut, $breakMinutes, $status);

        $day->update([
            'status' => $status,
            'shift_id' => $shiftId,
            'time_in' => in_array($status, ['OFF', 'LEAVE', 'HOLIDAY']) ? null : $timeIn,
            'time_out' => in_array($status, ['OFF', 'LEAVE', 'HOLIDAY']) ? null : $timeOut,
            'break_minutes' => in_array($status, ['OFF', 'LEAVE', 'HOLIDAY']) ? 0 : $breakMinutes,
            'working_minutes' => $calc['working_minutes'],
            'is_overnight' => $calc['is_overnight'],
            'notes' => $notes,
            'is_manually_edited' => true,
        ]);

        // Load fresh schedule metrics for dynamic top cards update
        $metrics = $this->statsService->getDashboardMetrics($day->schedule);

        return response()->json([
            'success' => true,
            'message' => 'Schedule updated successfully.',
            'day' => [
                'id' => $day->id,
                'work_date' => $day->work_date->format('Y-m-d'),
                'date_formatted' => $day->work_date->format('M d, Y'),
                'day_name' => $day->day_name,
                'status' => $day->status,
                'shift_id' => $day->shift_id,
                'shift_name' => $day->shift ? $day->shift->shift_name : null,
                'shift_color' => $day->shift ? $day->shift->color_code : '#14B8A6',
                'time_in' => $day->time_in ? substr($day->time_in, 0, 5) : '',
                'time_out' => $day->time_out ? substr($day->time_out, 0, 5) : '',
                'break_minutes' => $day->break_minutes,
                'working_minutes' => $day->working_minutes,
                'formatted_hours' => $day->formatted_working_hours,
                'decimal_hours' => $day->working_hours_decimal,
                'is_overnight' => $day->is_overnight,
                'notes' => $day->notes ?? '',
            ],
            'metrics' => [
                'total_working_hours' => $metrics['total_working_hours'],
                'total_working_days' => $metrics['total_working_days'],
                'total_off_days' => $metrics['total_off_days'],
                'average_daily_hours' => $metrics['average_daily_hours'],
            ]
        ]);
    }

    /**
     * Copy the previous calendar day's configuration.
     */
    public function copyPreviousDay(ScheduleDay $day): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if ($day->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $prevDate = (clone $day->work_date)->subDay()->format('Y-m-d');
        $prevDay = $day->schedule->days()->where('work_date', $prevDate)->first();

        if (!$prevDay) {
            return response()->json(['success' => false, 'message' => 'No previous day found in schedule.'], 404);
        }

        $calc = $this->calcService->calculateNetWorkingMinutes(
            $prevDay->time_in,
            $prevDay->time_out,
            $prevDay->break_minutes,
            $prevDay->status
        );

        $day->update([
            'status' => $prevDay->status,
            'shift_id' => $prevDay->shift_id,
            'time_in' => $prevDay->time_in,
            'time_out' => $prevDay->time_out,
            'break_minutes' => $prevDay->break_minutes,
            'working_minutes' => $calc['working_minutes'],
            'is_overnight' => $calc['is_overnight'],
            'notes' => $prevDay->notes,
            'is_manually_edited' => true,
        ]);

        $metrics = $this->statsService->getDashboardMetrics($day->schedule);

        return response()->json([
            'success' => true,
            'message' => "Copied settings from {$prevDay->work_date->format('M d')}.",
            'day' => [
                'id' => $day->id,
                'status' => $day->status,
                'shift_id' => $day->shift_id,
                'shift_name' => $day->shift ? $day->shift->shift_name : null,
                'shift_color' => $day->shift ? $day->shift->color_code : '#14B8A6',
                'time_in' => $day->time_in ? substr($day->time_in, 0, 5) : '',
                'time_out' => $day->time_out ? substr($day->time_out, 0, 5) : '',
                'break_minutes' => $day->break_minutes,
                'working_minutes' => $day->working_minutes,
                'formatted_hours' => $day->formatted_working_hours,
                'decimal_hours' => $day->working_hours_decimal,
                'is_overnight' => $day->is_overnight,
                'notes' => $day->notes ?? '',
            ],
            'metrics' => [
                'total_working_hours' => $metrics['total_working_hours'],
                'total_working_days' => $metrics['total_working_days'],
                'total_off_days' => $metrics['total_off_days'],
                'average_daily_hours' => $metrics['average_daily_hours'],
            ]
        ]);
    }

    /**
     * Bulk edit multiple dates simultaneously.
     */
    public function bulkUpdate(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'day_ids' => ['required', 'array', 'min:1'],
            'day_ids.*' => ['integer', 'exists:schedule_days,id'],
            'status' => ['nullable', 'in:WORKING,OFF,SPECIAL_WORK,LEAVE,HOLIDAY'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'break_minutes' => ['nullable', 'integer', 'min:0'],
        ]);

        $days = ScheduleDay::whereIn('id', $validated['day_ids'])
            ->where('user_id', $user->id)
            ->get();

        if ($days->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No valid days selected.'], 400);
        }

        $shift = !empty($validated['shift_id']) ? $user->shifts()->find($validated['shift_id']) : null;
        $schedule = $days->first()->schedule;

        foreach ($days as $day) {
            $newStatus = $validated['status'] ?? $day->status;
            $newShiftId = $shift ? $shift->id : $day->shift_id;
            $newBreak = isset($validated['break_minutes']) ? (int) $validated['break_minutes'] : $day->break_minutes;

            $timeIn = $day->time_in;
            $timeOut = $day->time_out;

            if ($shift) {
                $timeIn = substr($shift->start_time, 0, 5);
                $timeOut = substr($shift->end_time, 0, 5);
                if (!isset($validated['break_minutes'])) {
                    $newBreak = $shift->default_break_minutes;
                }
            }

            $calc = $this->calcService->calculateNetWorkingMinutes($timeIn, $timeOut, $newBreak, $newStatus);

            $day->update([
                'status' => $newStatus,
                'shift_id' => in_array($newStatus, ['OFF', 'LEAVE', 'HOLIDAY']) ? null : $newShiftId,
                'time_in' => in_array($newStatus, ['OFF', 'LEAVE', 'HOLIDAY']) ? null : $timeIn,
                'time_out' => in_array($newStatus, ['OFF', 'LEAVE', 'HOLIDAY']) ? null : $timeOut,
                'break_minutes' => in_array($newStatus, ['OFF', 'LEAVE', 'HOLIDAY']) ? 0 : $newBreak,
                'working_minutes' => $calc['working_minutes'],
                'is_overnight' => $calc['is_overnight'],
                'is_manually_edited' => true,
            ]);
        }

        $metrics = $this->statsService->getDashboardMetrics($schedule);

        return response()->json([
            'success' => true,
            'message' => "Successfully updated {$days->count()} days.",
            'metrics' => [
                'total_working_hours' => $metrics['total_working_hours'],
                'total_working_days' => $metrics['total_working_days'],
                'total_off_days' => $metrics['total_off_days'],
                'average_daily_hours' => $metrics['average_daily_hours'],
            ]
        ]);
    }

    /**
     * Store a new schedule day or assign shift to a day.
     */
    public function store(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $schedule = $user->activeSchedule();

        if (!$schedule) {
            return response()->json(['success' => false, 'message' => 'No active schedule.'], 404);
        }

        $validated = $request->validate([
            'work_date' => ['required', 'date'],
            'status' => ['required', 'in:WORKING,OFF,SPECIAL_WORK,LEAVE,HOLIDAY'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'time_in' => ['nullable', 'string'],
            'time_out' => ['nullable', 'string'],
            'break_minutes' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $date = Carbon::parse($validated['work_date'])->format('Y-m-d');
        $dayName = Carbon::parse($validated['work_date'])->format('l');

        $status = $validated['status'];
        $shiftId = $validated['shift_id'] ?? null;
        $timeIn = $validated['time_in'] ?? null;
        $timeOut = $validated['time_out'] ?? null;
        $breakMinutes = (int) $validated['break_minutes'];
        $notes = $validated['notes'] ?? null;

        if ($shiftId && empty($timeIn)) {
            $shift = $user->shifts()->find($shiftId);
            if ($shift) {
                $timeIn = substr($shift->start_time, 0, 5);
                $timeOut = substr($shift->end_time, 0, 5);
                $breakMinutes = $shift->default_break_minutes;
            }
        }

        $calc = $this->calcService->calculateNetWorkingMinutes($timeIn, $timeOut, $breakMinutes, $status);

        $day = ScheduleDay::updateOrCreate(
            [
                'schedule_id' => $schedule->id,
                'work_date' => $date,
            ],
            [
                'user_id' => $user->id,
                'day_name' => $dayName,
                'status' => $status,
                'shift_id' => in_array($status, ['OFF', 'LEAVE', 'HOLIDAY']) ? null : $shiftId,
                'time_in' => in_array($status, ['OFF', 'LEAVE', 'HOLIDAY']) ? null : $timeIn,
                'time_out' => in_array($status, ['OFF', 'LEAVE', 'HOLIDAY']) ? null : $timeOut,
                'break_minutes' => in_array($status, ['OFF', 'LEAVE', 'HOLIDAY']) ? 0 : $breakMinutes,
                'working_minutes' => $calc['working_minutes'],
                'is_overnight' => $calc['is_overnight'],
                'notes' => $notes,
                'is_manually_edited' => true,
            ]
        );

        $day->load('shift');
        $metrics = $this->statsService->getDashboardMetrics($schedule);

        return response()->json([
            'success' => true,
            'message' => 'Schedule entry saved successfully.',
            'day' => [
                'id' => $day->id,
                'work_date' => $day->work_date->format('Y-m-d'),
                'date_formatted' => $day->work_date->format('M d, Y'),
                'day_name' => $day->day_name,
                'status' => $day->status,
                'shift_id' => $day->shift_id,
                'shift_name' => $day->shift ? $day->shift->shift_name : null,
                'shift_description' => $day->shift ? ($day->shift->description ?? 'Regular working schedule') : '',
                'time_in' => $day->time_in ? substr($day->time_in, 0, 5) : '',
                'time_out' => $day->time_out ? substr($day->time_out, 0, 5) : '',
                'break_minutes' => $day->break_minutes,
                'working_minutes' => $day->working_minutes,
                'formatted_hours' => $day->formatted_working_hours,
                'decimal_hours' => $day->working_hours_decimal,
                'is_overnight' => (bool)$day->is_overnight,
                'notes' => $day->notes ?? '',
            ],
            'metrics' => $metrics,
        ]);
    }

    /**
     * Delete/Reset a schedule day entry.
     */
    public function destroy(ScheduleDay $day): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if ($day->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $schedule = $day->schedule;
        
        // Reset day to OFF or delete
        $day->update([
            'status' => 'OFF',
            'shift_id' => null,
            'time_in' => null,
            'time_out' => null,
            'break_minutes' => 0,
            'working_minutes' => 0,
            'is_overnight' => false,
            'notes' => null,
            'is_manually_edited' => true,
        ]);

        $metrics = $this->statsService->getDashboardMetrics($schedule);

        return response()->json([
            'success' => true,
            'message' => 'Schedule entry reset to OFF.',
            'day' => [
                'id' => $day->id,
                'work_date' => $day->work_date->format('Y-m-d'),
                'status' => 'OFF',
                'shift_id' => null,
                'shift_name' => null,
                'time_in' => '',
                'time_out' => '',
                'break_minutes' => 0,
                'working_minutes' => 0,
                'formatted_hours' => '0h 00m',
                'decimal_hours' => 0,
                'is_overnight' => false,
                'notes' => '',
            ],
            'metrics' => $metrics,
        ]);
    }
}
