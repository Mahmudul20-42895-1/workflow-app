<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\ScheduleDay;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ScheduleStatisticsService
{
    /**
     * Compute comprehensive statistics for a given schedule.
     */
    public function getDashboardMetrics(Schedule $schedule): array
    {
        $days = $schedule->days()->with('shift')->get();

        $totalDays = $days->count();
        $workingDays = $days->whereIn('status', ['WORKING', 'SPECIAL_WORK'])->count();
        $offDays = $days->whereIn('status', ['OFF', 'LEAVE', 'HOLIDAY'])->count();
        $totalWorkingMinutes = $days->sum('working_minutes');
        $totalWorkingHours = round($totalWorkingMinutes / 60, 2);
        $avgDailyHours = $workingDays > 0 ? round($totalWorkingHours / $workingDays, 2) : 0.0;

        // Upcoming 5 days from today (or from start of schedule if in past/future)
        $todayStr = Carbon::today()->format('Y-m-d');
        $upcomingDays = $days->filter(fn($d) => $d->work_date->format('Y-m-d') >= $todayStr)->take(5);
        if ($upcomingDays->isEmpty()) {
            $upcomingDays = $days->take(5);
        }

        // Weekly breakdown (split schedule into 7-day chunks)
        $weeklyLabels = [];
        $weeklyHours = [];
        $chunkIndex = 1;
        foreach ($days->chunk(7) as $weekChunk) {
            $weeklyLabels[] = "Week {$chunkIndex}";
            $weeklyHours[] = round($weekChunk->sum('working_minutes') / 60, 2);
            $chunkIndex++;
        }

        // Shift distribution (breakdown of working hours by shift)
        $shiftStats = [];
        foreach ($days as $day) {
            if (!$day->isOff() && $day->working_minutes > 0) {
                $shiftName = $day->shift ? $day->shift->shift_name : 'Custom Shift';
                $shiftColor = $day->shift ? $day->shift->color_code : '#14B8A6';

                if (!isset($shiftStats[$shiftName])) {
                    $shiftStats[$shiftName] = [
                        'name' => $shiftName,
                        'minutes' => 0,
                        'count' => 0,
                        'color' => $shiftColor,
                    ];
                }
                $shiftStats[$shiftName]['minutes'] += $day->working_minutes;
                $shiftStats[$shiftName]['count']++;
            }
        }

        $shiftLabels = [];
        $shiftHours = [];
        $shiftColors = [];
        foreach ($shiftStats as $stat) {
            $shiftLabels[] = $stat['name'];
            $shiftHours[] = round($stat['minutes'] / 60, 2);
            $shiftColors[] = $stat['color'];
        }

        // Day of week hours breakdown (Sunday=0 to Saturday=6)
        $dowLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $dowHours = array_fill(0, 7, 0.0);
        foreach ($days as $day) {
            $dow = $day->day_of_week;
            $dowHours[$dow] += round($day->working_minutes / 60, 2);
        }

        return [
            'total_calendar_days' => $totalDays,
            'total_working_days' => $workingDays,
            'total_off_days' => $offDays,
            'total_working_hours' => $totalWorkingHours,
            'total_working_minutes' => $totalWorkingMinutes,
            'average_daily_hours' => $avgDailyHours,
            'upcoming_shifts' => $upcomingDays,
            'weekly_chart' => [
                'labels' => $weeklyLabels,
                'data' => $weeklyHours,
            ],
            'shift_chart' => [
                'labels' => $shiftLabels ?: ['No Shifts Assigned'],
                'data' => $shiftHours ?: [0],
                'colors' => $shiftColors ?: ['#334155'],
            ],
            'status_chart' => [
                'labels' => ['Working Days', 'Off Days'],
                'data' => [$workingDays, $offDays],
                'colors' => ['#0D9488', '#1E293B'],
            ],
            'dow_chart' => [
                'labels' => $dowLabels,
                'data' => $dowHours,
            ],
        ];
    }
}
