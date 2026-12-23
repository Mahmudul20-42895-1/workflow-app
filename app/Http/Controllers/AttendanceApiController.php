<?php

namespace App\Http\Controllers;

use App\Models\ShiftAttendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceApiController extends Controller
{
    private const TZ = 'Asia/Dhaka';
    private const GRACE_MINUTES = 10;
    private const REMINDER_MINUTES = 10;

    public function status(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $now = Carbon::now(self::TZ);
        $todayStr = $now->format('Y-m-d');

        $schedule = $user->activeSchedule();
        $todayDay = null;
        $shiftStart = null;
        $shiftEnd = null;

        if ($schedule) {
            $todayDay = $schedule->days()
                ->with('shift')
                ->whereDate('work_date', $todayStr)
                ->first();
        }

        $todayAtt = ShiftAttendance::where('user_id', $user->id)
            ->whereDate('work_date', $todayStr)
            ->first();

        $reminderDue = false;
        $popupDue = false;
        $isLateWindow = false;
        $minutesToStart = null;
        $shiftInfo = null;

        if ($todayDay && $todayDay->status === 'working' && $todayDay->time_in) {
            $timeIn = substr($todayDay->time_in, 0, 5);
            $timeOut = $todayDay->time_out ? substr($todayDay->time_out, 0, 5) : '23:59';

            $shiftStart = Carbon::createFromFormat('Y-m-d H:i', "{$todayStr} {$timeIn}", self::TZ);
            $shiftEnd = Carbon::createFromFormat('Y-m-d H:i', "{$todayStr} {$timeOut}", self::TZ);
            if ($shiftEnd->lte($shiftStart)) {
                $shiftEnd->addDay();
            }

            $shiftInfo = [
                'schedule_day_id' => $todayDay->id,
                'shift_name' => $todayDay->shift->shift_name ?? 'Work Shift',
                'time_in' => $timeIn,
                'time_out' => $timeOut,
                'work_date' => $todayStr,
            ];

            // Auto-mark missed if shift has completely passed without check-in
            if (!$todayAtt && $now->gt($shiftEnd)) {
                $todayAtt = ShiftAttendance::create([
                    'user_id' => $user->id,
                    'schedule_day_id' => $todayDay->id,
                    'work_date' => $todayStr,
                    'shift_start' => $todayDay->time_in,
                    'shift_end' => $todayDay->time_out,
                    'status' => 'missed',
                ]);
            }

            if (!$todayAtt) {
                $diffMin = $now->diffInMinutes($shiftStart, false); // positive if before start
                $minutesToStart = (int) $diffMin;

                // 10 minutes before shift start reminder
                if ($now->gte($shiftStart->copy()->subMinutes(self::REMINDER_MINUTES)) && $now->lt($shiftStart)) {
                    $reminderDue = true;
                }

                // Shift started and still ongoing -> show check-in popup
                if ($now->gte($shiftStart) && $now->lte($shiftEnd)) {
                    $popupDue = true;
                    $isLateWindow = $now->gt($shiftStart->copy()->addMinutes(self::GRACE_MINUTES));
                }
            }
        }

        // Fetch month attendance records for the Attendance card
        $month = (int) $request->input('month', $now->month);
        $year = (int) $request->input('year', $now->year);

        $records = ShiftAttendance::where('user_id', $user->id)
            ->whereYear('work_date', $year)
            ->whereMonth('work_date', $month)
            ->get()
            ->mapWithKeys(fn ($a) => [$a->work_date->format('Y-m-d') => [
                'status' => $a->status,
                'checked_in_at' => $a->checked_in_at ? $a->checked_in_at->timezone(self::TZ)->format('H:i') : null,
            ]]);

        return response()->json([
            'server_now' => $now->toIso8601String(),
            'today' => $todayStr,
            'shift' => $shiftInfo,
            'today_attendance' => $todayAtt ? [
                'status' => $todayAtt->status,
                'checked_in_at' => $todayAtt->checked_in_at ? $todayAtt->checked_in_at->timezone(self::TZ)->format('H:i') : null,
            ] : null,
            'reminder_due' => $reminderDue,
            'minutes_to_start' => $minutesToStart,
            'popup_due' => $popupDue,
            'is_late_window' => $isLateWindow,
            'records' => $records,
        ]);
    }

    public function checkIn(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $now = Carbon::now(self::TZ);
        $todayStr = $now->format('Y-m-d');

        // Idempotent: once recorded, cannot be changed
        $existing = ShiftAttendance::where('user_id', $user->id)
            ->whereDate('work_date', $todayStr)
            ->first();

        if ($existing) {
            return response()->json([
                'already_recorded' => true,
                'status' => $existing->status,
                'checked_in_at' => $existing->checked_in_at ? $existing->checked_in_at->timezone(self::TZ)->format('H:i') : null,
            ]);
        }

        $schedule = $user->activeSchedule();
        $todayDay = $schedule
            ? $schedule->days()->whereDate('work_date', $todayStr)->first()
            : null;

        if (!$todayDay || $todayDay->status !== 'working' || !$todayDay->time_in) {
            return response()->json(['error' => 'No active working shift scheduled for today.'], 422);
        }

        $timeIn = substr($todayDay->time_in, 0, 5);
        $shiftStart = Carbon::createFromFormat('Y-m-d H:i', "{$todayStr} {$timeIn}", self::TZ);
        $graceEnd = $shiftStart->copy()->addMinutes(self::GRACE_MINUTES);

        // On Time if checked in <= shiftStart + 10 min, otherwise Late
        $status = $now->lte($graceEnd) ? 'on_time' : 'late';

        $attendance = ShiftAttendance::create([
            'user_id' => $user->id,
            'schedule_day_id' => $todayDay->id,
            'work_date' => $todayStr,
            'shift_start' => $todayDay->time_in,
            'shift_end' => $todayDay->time_out,
            'checked_in_at' => $now,
            'status' => $status,
        ]);

        return response()->json([
            'already_recorded' => false,
            'status' => $attendance->status,
            'checked_in_at' => $attendance->checked_in_at->timezone(self::TZ)->format('H:i'),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'work_date' => 'required|date_format:Y-m-d',
            'status' => 'required|in:on_time,late,missed',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $now = Carbon::now(self::TZ);
        if ($validated['work_date'] > $now->toDateString()) {
            return response()->json(['message' => 'Cannot update attendance for upcoming dates.'], 422);
        }

        $attendance = ShiftAttendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'work_date' => $validated['work_date'],
            ],
            [
                'status' => $validated['status'],
                'checked_in_at' => $validated['status'] === 'missed' ? null : $now,
            ]
        );

        return response()->json([
            'status' => $attendance->status,
            'work_date' => $validated['work_date'],
            'checked_in_at' => $attendance->checked_in_at ? $attendance->checked_in_at->timezone(self::TZ)->format('H:i') : null,
        ]);
    }

    /**
     * Verify office network by comparing server-observed client IP against configured office_ip.
     * Calculates on_time vs late using server timestamp (never trusts client clock or client IP).
     */
    public function officeVerify(Request $request): JsonResponse
    {
        $user = Auth::user();
        $officeIp = trim((string) ($user->employeeProfile?->office_ip ?? ''));
        $clientIp = (string) $request->ip();

        if ($officeIp === '' || $clientIp !== $officeIp) {
            return response()->json([
                'verified' => false,
                'message' => 'Device is not connected to the registered office network.',
            ], 403);
        }

        $now = now(self::TZ);
        $shift = $user->shifts()->where('is_active', true)->latest('id')->first() ?? $user->shifts()->latest('id')->first();
        $startStr = $shift ? substr($shift->start_time, 0, 5) : '09:00';
        $endStr = $shift ? substr($shift->end_time, 0, 5) : '17:00';
        $isOvernight = $endStr <= $startStr;
        // For overnight/night shifts, times after midnight before shift end belong to yesterday's shift date
        $today = ($isOvernight && $now->format('H:i') < $endStr)
            ? $now->copy()->subDay()->toDateString()
            : $now->toDateString();

        // Prevent duplicate check-ins for this shift date
        $existing = ShiftAttendance::where('user_id', $user->id)->where('work_date', $today)->first();
        if ($existing) {
            return response()->json([
                'verified' => true,
                'already_checked_in' => true,
                'status' => $existing->status,
                'work_date' => $today,
            ]);
        }

        $grace = (int) ($shift->late_grace_minutes ?? 0);
        $deadline = \Carbon\Carbon::parse($today . ' ' . $startStr, self::TZ)->addMinutes($grace);
        $status = $now->lte($deadline) ? 'ontime' : 'late';

        $att = ShiftAttendance::create([
            'user_id' => $user->id,
            'work_date' => $today,
            'status' => $status,
            'checked_in_at' => $now,
        ]);

        return response()->json([
            'verified' => true,
            'already_checked_in' => false,
            'status' => $att->status,
            'work_date' => $today,
            'checked_in_at' => $now->format('H:i'),
        ]);
    }
}
