<?php

namespace Tests\Feature;

use App\Models\EmployeeProfile;
use App\Models\Schedule;
use App\Models\Shift;
use App\Models\User;
use App\Services\ScheduleGenerationService;
use Tests\TestCase;

class ScheduleGenerationAndIsolationTest extends TestCase
{
    public function test_user_data_isolation(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        // Mark user B setup as completed and give them an active schedule
        EmployeeProfile::create([
            'user_id' => $userB->id,
            'employee_name' => $userB->name,
            'setup_completed' => true,
        ]);

        $scheduleB = Schedule::create([
            'user_id' => $userB->id,
            'title' => 'Schedule User B',
            'schedule_type' => '30_days',
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
            'is_active' => true,
        ]);

        $scheduleA = Schedule::create([
            'user_id' => $userA->id,
            'title' => 'Schedule User A',
            'schedule_type' => '30_days',
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
            'is_active' => true,
        ]);

        // User B attempts to access User A's schedule -> 403 Forbidden
        $response = $this->actingAs($userB)->get(route('schedules.show', $scheduleA));
        $response->assertStatus(403);
    }

    public function test_schedule_generation_engine_creates_exact_days_and_respects_weekly_off(): void
    {
        $user = User::factory()->create();

        $shift = Shift::create([
            'user_id' => $user->id,
            'shift_name' => 'Standard Shift',
            'start_time' => '08:00:00',
            'end_time' => '16:00:00',
            'default_break_minutes' => 60,
            'color_code' => '#0D9488',
            'is_active' => true,
        ]);

        $service = app(ScheduleGenerationService::class);

        // Generate 30 days with Sunday (0) and Monday (1) as off days
        $schedule = $service->generate($user, [
            'title' => 'Custom Schedule',
            'schedule_type' => '30_days',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-30',
            'primary_shift_id' => $shift->id,
            'weekly_off_days' => [0, 1], // Sunday, Monday
            'shift_break_minutes' => 60,
        ]);

        $this->assertEquals(30, $schedule->days()->count());

        // Verify that Sunday and Monday are marked OFF
        $offDays = $schedule->days()->where('status', 'OFF')->get();
        foreach ($offDays as $offDay) {
            $this->assertContains($offDay->day_of_week, [0, 1]);
            $this->assertEquals(0, $offDay->working_minutes);
        }

        // Verify working days have 7 hours (8h shift - 1h break = 7h = 420m)
        $workDays = $schedule->days()->where('status', 'WORKING')->get();
        foreach ($workDays as $workDay) {
            $this->assertNotContains($workDay->day_of_week, [0, 1]);
            $this->assertEquals(420, $workDay->working_minutes);
        }
    }
}
