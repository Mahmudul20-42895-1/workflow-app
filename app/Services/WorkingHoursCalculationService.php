<?php

namespace App\Services;

use Carbon\Carbon;

class WorkingHoursCalculationService
{
    /**
     * Calculate net working minutes given start time, end time, and break duration.
     * Handles shifts crossing midnight (overnight).
     *
     * @param string|null $timeIn  e.g. "08:00" or "22:00:00"
     * @param string|null $timeOut e.g. "17:00" or "06:00:00"
     * @param int $breakMinutes    Break duration in minutes (e.g. 60)
     * @param string $status       Record status: WORKING, OFF, SPECIAL_WORK, LEAVE, HOLIDAY
     * @return array [
     *   'working_minutes' => int,
     *   'is_overnight' => bool,
     *   'duration_minutes' => int,
     *   'formatted_hours' => string,
     *   'decimal_hours' => float
     * ]
     */
    public function calculateNetWorkingMinutes(?string $timeIn, ?string $timeOut, int $breakMinutes = 0, string $status = 'WORKING'): array
    {
        // Off days, holidays, and leaves have 0 working minutes
        if (in_array($status, ['OFF', 'LEAVE', 'HOLIDAY'], true) || empty($timeIn) || empty($timeOut)) {
            return [
                'working_minutes' => 0,
                'is_overnight' => false,
                'duration_minutes' => 0,
                'formatted_hours' => '0h 00m',
                'decimal_hours' => 0.0,
            ];
        }

        $inStr = strlen($timeIn) === 5 ? $timeIn . ':00' : $timeIn;
        $outStr = strlen($timeOut) === 5 ? $timeOut . ':00' : $timeOut;

        try {
            $in = Carbon::createFromFormat('H:i:s', $inStr);
            $out = Carbon::createFromFormat('H:i:s', $outStr);
        } catch (\Exception $e) {
            return [
                'working_minutes' => 0,
                'is_overnight' => false,
                'duration_minutes' => 0,
                'formatted_hours' => '0h 00m',
                'decimal_hours' => 0.0,
            ];
        }

        $isOvernight = false;

        // If end time is earlier than or equal to start time, it's an overnight shift crossing midnight
        if ($out->lessThan($in)) {
            $out->addDay();
            $isOvernight = true;
        }

        $totalDurationMinutes = (int) $in->diffInMinutes($out);
        $breakMinutes = max(0, $breakMinutes);

        // Deduct break duration; ensure no negative durations
        $netWorkingMinutes = max(0, $totalDurationMinutes - $breakMinutes);

        $hours = floor($netWorkingMinutes / 60);
        $mins = $netWorkingMinutes % 60;
        $formatted = sprintf('%dh %02dm', $hours, $mins);
        $decimal = round($netWorkingMinutes / 60, 2);

        return [
            'working_minutes' => $netWorkingMinutes,
            'is_overnight' => $isOvernight,
            'duration_minutes' => $totalDurationMinutes,
            'formatted_hours' => $formatted,
            'decimal_hours' => $decimal,
        ];
    }

    /**
     * Format minutes into human-readable representation
     */
    public function formatMinutes(int $minutes): string
    {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        return sprintf('%dh %02dm', $hours, $mins);
    }
}
