<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\ScheduleDay;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;

class ScheduleGenerationService
{
    protected WorkingHoursCalculationService $calcService;

    public function __construct(WorkingHoursCalculationService $calcService)
    {
        $this->calcService = $calcService;
    }

    /**
     * Generate complete schedule and daily records based strictly on user configuration.
     *
     * @param User $user
     * @param array $data [
     *   'title' => string,
     *   'schedule_type' => '30_days' | 'calendar_month' | 'custom_range',
     *   'start_date' => 'YYYY-MM-DD',
     *   'end_date' => 'YYYY-MM-DD',
     *   'primary_shift_id' => int,
     *   'weekly_off_days' => array<int>, // 0=Sun..6=Sat
     *   'shift_break_minutes' => int|null,
     * ]
     * @return Schedule
     */
    public function generate(User $user, array $data): Schedule
    {
        return DB::transaction(function () use ($user, $data) {
            $startDate = Carbon::parse($data['start_date'])->startOfDay();
            $endDate = Carbon::parse($data['end_date'])->startOfDay();

            if ($endDate->lessThan($startDate)) {
                $endDate = (clone $startDate)->addDays(29);
            }

            // Deactivate any previously active schedules
            $user->schedules()->update(['is_active' => false]);

            // Create Schedule Record
            $schedule = Schedule::create([
                'user_id' => $user->id,
                'title' => $data['title'] ?? ('Schedule ' . $startDate->format('M Y')),
                'schedule_type' => $data['schedule_type'] ?? '30_days',
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'is_active' => true,
            ]);

            // Save or sync Weekly Off Days for the user if provided
            if (isset($data['weekly_off_days']) && is_array($data['weekly_off_days'])) {
                $user->weeklyOffDays()->delete();
                foreach ($data['weekly_off_days'] as $dayOfWeek) {
                    $user->weeklyOffDays()->create([
                        'day_of_week' => (int) $dayOfWeek,
                    ]);
                }
            }

            // Load user's weekly off day numbers (0-6)
            $weeklyOffArray = $user->weeklyOffDays()->pluck('day_of_week')->map(fn($v) => (int)$v)->toArray();

            // Find primary shift
            $primaryShift = null;
            if (!empty($data['primary_shift_id'])) {
                $primaryShift = $user->shifts()->find($data['primary_shift_id']);
            }
            if (!$primaryShift) {
                $primaryShift = $user->shifts()->where('is_active', true)->first();
            }

            $period = CarbonPeriod::create($startDate, $endDate);
            $dayRecords = [];
            $now = Carbon::now()->toDateTimeString();

            foreach ($period as $date) {
                $dayOfWeek = (int) $date->dayOfWeek; // 0=Sunday, 6=Saturday
                $isWeeklyOff = in_array($dayOfWeek, $weeklyOffArray, true);

                if ($isWeeklyOff) {
                    $dayRecords[] = [
                        'schedule_id' => $schedule->id,
                        'user_id' => $user->id,
                        'shift_id' => null,
                        'work_date' => $date->format('Y-m-d'),
                        'day_of_week' => $dayOfWeek,
                        'status' => 'OFF',
                        'time_in' => null,
                        'time_out' => null,
                        'is_overnight' => false,
                        'break_minutes' => 0,
                        'working_minutes' => 0,
                        'notes' => 'Weekly Off',
                        'is_manually_edited' => false,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                } else {
                    $timeIn = $primaryShift ? substr($primaryShift->start_time, 0, 5) : '09:00';
                    $timeOut = $primaryShift ? substr($primaryShift->end_time, 0, 5) : '17:00';
                    $breakMins = isset($data['shift_break_minutes']) && is_numeric($data['shift_break_minutes'])
                        ? (int) $data['shift_break_minutes']
                        : ($primaryShift ? $primaryShift->default_break_minutes : 60);

                    $calc = $this->calcService->calculateNetWorkingMinutes($timeIn, $timeOut, $breakMins, 'WORKING');

                    $dayRecords[] = [
                        'schedule_id' => $schedule->id,
                        'user_id' => $user->id,
                        'shift_id' => $primaryShift?->id,
                        'work_date' => $date->format('Y-m-d'),
                        'day_of_week' => $dayOfWeek,
                        'status' => 'WORKING',
                        'time_in' => $timeIn,
                        'time_out' => $timeOut,
                        'is_overnight' => $calc['is_overnight'],
                        'break_minutes' => $breakMins,
                        'working_minutes' => $calc['working_minutes'],
                        'notes' => null,
                        'is_manually_edited' => false,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            foreach (array_chunk($dayRecords, 50) as $chunk) {
                ScheduleDay::insert($chunk);
            }

            // Update setup completed flag in employee profile
            $user->employeeProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'employee_name' => $user->employeeProfile?->employee_name ?? $user->name,
                    'setup_completed' => true,
                ]
            );

            return $schedule;
        });
    }
}
