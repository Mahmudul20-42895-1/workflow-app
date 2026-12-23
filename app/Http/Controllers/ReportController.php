<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ScheduleStatisticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    protected ScheduleStatisticsService $statsService;

    public function __construct(ScheduleStatisticsService $statsService)
    {
        $this->statsService = $statsService;
    }

    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $schedule = $user->activeSchedule();

        if (!$schedule) {
            return redirect()->route('setup.wizard');
        }

        $metrics = $this->statsService->getDashboardMetrics($schedule);
        $days = $schedule->days()->with('shift')->orderBy('work_date', 'asc')->get();
        $schedules = $user->schedules()->latest('start_date')->get();

        // Build structured analytics data for the telemetry charts & daily audit log
        $analyticsRows = [];
        $shiftColors = [];
        if ($user->shifts) {
            foreach ($user->shifts as $shift) {
                $shiftColors[$shift->shift_name] = $shift->color_code ?: '#14b8a6';
            }
        }

        if (empty($shiftColors)) {
            $shiftColors = [
                'Day Shift' => '#14b8a6',
                'Morning Logistics' => '#3b82f6',
                'Night Shift' => '#8b7cf6',
            ];
        }

        foreach ($days as $d) {
            $statusLower = strtolower($d->status);
            $isWorking = !$d->isOff() && $d->status === 'WORKING';
            $netHours = round($d->working_minutes / 60, 2);

            $shiftsList = [];
            if ($isWorking && $d->shift) {
                $shiftsList[] = [
                    'shift' => $d->shift->shift_name,
                    'in' => $d->time_in ? substr($d->time_in, 0, 5) : '09:00',
                    'out' => $d->time_out ? substr($d->time_out, 0, 5) : '17:00',
                    'brk' => (int) $d->break_minutes,
                    'net' => $netHours,
                ];
            }

            $shiftName = 'Off day';
            if ($d->status === 'HOLIDAY') {
                $shiftName = 'Holiday';
            } elseif ($d->status === 'LEAVE') {
                $shiftName = 'Leave';
            } elseif ($isWorking && $d->shift) {
                $shiftName = $d->shift->shift_name;
            } elseif ($isWorking) {
                $shiftName = 'Work';
            }

            $analyticsRows[] = [
                'date' => $d->work_date->format('Y-m-d'),
                'wd' => (int) $d->work_date->format('w'),
                'day' => $d->work_date->format('l'),
                'shifts' => $shiftsList,
                'shift' => $shiftName,
                'status' => $statusLower,
                'late' => 0,
                'in' => $d->time_in ? substr($d->time_in, 0, 5) : '',
                'out' => $d->time_out ? substr($d->time_out, 0, 5) : '',
                'brk' => (int) $d->break_minutes,
                'net' => $netHours,
            ];
        }

        return view('reports.index', compact('schedule', 'schedules', 'metrics', 'days', 'analyticsRows', 'shiftColors'));
    }
}
