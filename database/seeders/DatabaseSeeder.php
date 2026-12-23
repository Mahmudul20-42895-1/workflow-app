<?php

namespace Database\Seeders;

use App\Models\EmployeeProfile;
use App\Models\Schedule;
use App\Models\ScheduleDay;
use App\Models\ScheduleTemplate;
use App\Models\ScheduleTemplateItem;
use App\Models\Shift;
use App\Models\User;
use App\Models\WeeklyOffDay;
use App\Services\WorkingHoursCalculationService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with a demo user and initial schedule.
     */
    public function run(): void
    {
        $calcService = app(WorkingHoursCalculationService::class);

        // 1. Create Demo User
        $user = User::updateOrCreate(
            ['email' => 'demo@workflow.io'],
            [
                'name' => 'Alexander Vance',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Create Employee Profile
        EmployeeProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'employee_name' => 'Alexander Vance',
                'job_title' => 'Senior Operations Engineer',
                'department' => 'Operations & Logistics',
                'company_name' => 'Apex Global Operations',
                'setup_completed' => true,
            ]
        );

        // 3. Create Configured Shifts
        $user->shifts()->delete();
        $dayShift = $user->shifts()->create([
            'shift_name' => 'Day Shift',
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'default_break_minutes' => 60,
            'color_code' => '#0D9488',
            'description' => 'Standard office hours with 1 hour lunch break',
            'is_active' => true,
        ]);

        $morningShift = $user->shifts()->create([
            'shift_name' => 'Morning Logistics',
            'start_time' => '07:00:00',
            'end_time' => '15:30:00',
            'default_break_minutes' => 45,
            'color_code' => '#06B6D4',
            'description' => 'Early morning inventory and receiving shift',
            'is_active' => true,
        ]);

        $nightShift = $user->shifts()->create([
            'shift_name' => 'Night Shift (Overnight)',
            'start_time' => '22:00:00',
            'end_time' => '06:00:00',
            'default_break_minutes' => 60,
            'color_code' => '#8B5CF6',
            'description' => 'Overnight monitoring spanning midnight to next calendar day',
            'is_active' => true,
        ]);

        // 4. Configure User's Weekly Off Days (e.g. Friday and Saturday = 5 and 6)
        $user->weeklyOffDays()->delete();
        $user->weeklyOffDays()->createMany([
            ['day_of_week' => 5], // Friday
            ['day_of_week' => 6], // Saturday
        ]);

        // 5. Generate 30-Day Active Schedule
        $user->schedules()->delete();
        $startDate = Carbon::today()->startOfMonth();
        $endDate = (clone $startDate)->addDays(29);

        $schedule = Schedule::create([
            'user_id' => $user->id,
            'title' => 'Schedule ' . $startDate->format('M Y'),
            'schedule_type' => '30_days',
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'is_active' => true,
        ]);

        $period = CarbonPeriod::create($startDate, $endDate);
        $records = [];
        $now = Carbon::now();
        $weeklyOffArray = [5, 6];

        foreach ($period as $date) {
            $dow = (int) $date->dayOfWeek;
            $isOff = in_array($dow, $weeklyOffArray, true);

            if ($isOff) {
                $records[] = [
                    'schedule_id' => $schedule->id,
                    'user_id' => $user->id,
                    'shift_id' => null,
                    'work_date' => $date->format('Y-m-d'),
                    'day_of_week' => $dow,
                    'status' => 'OFF',
                    'time_in' => null,
                    'time_out' => null,
                    'is_overnight' => false,
                    'break_minutes' => 0,
                    'working_minutes' => 0,
                    'notes' => 'Weekly Off Day',
                    'is_manually_edited' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            } else {
                $timeIn = '09:00';
                $timeOut = '17:00';
                $breakMins = 60;
                $calc = $calcService->calculateNetWorkingMinutes($timeIn, $timeOut, $breakMins, 'WORKING');

                $records[] = [
                    'schedule_id' => $schedule->id,
                    'user_id' => $user->id,
                    'shift_id' => $dayShift->id,
                    'work_date' => $date->format('Y-m-d'),
                    'day_of_week' => $dow,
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

        ScheduleDay::insert($records);

        // 6. Create a Schedule Template
        $template = ScheduleTemplate::create([
            'user_id' => $user->id,
            'template_name' => 'Standard Operations Rotation (5 On / 2 Off)',
            'description' => 'Default 30-day template with Day Shift and Friday/Saturday off.',
            'total_days' => 30,
        ]);

        $tplItems = [];
        $offset = 0;
        foreach ($schedule->days()->orderBy('work_date', 'asc')->get() as $d) {
            $tplItems[] = [
                'template_id' => $template->id,
                'day_offset' => $offset++,
                'day_of_week' => $d->day_of_week,
                'shift_id' => $d->shift_id,
                'status' => $d->status,
                'time_in' => $d->time_in,
                'time_out' => $d->time_out,
                'is_overnight' => $d->is_overnight,
                'break_minutes' => $d->break_minutes,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        ScheduleTemplateItem::insert($tplItems);
    }
}
