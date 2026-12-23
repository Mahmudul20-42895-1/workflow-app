<?php

namespace Tests\Unit;

use App\Services\WorkingHoursCalculationService;
use PHPUnit\Framework\TestCase;

class WorkingHoursCalculationTest extends TestCase
{
    protected WorkingHoursCalculationService $calcService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calcService = new WorkingHoursCalculationService();
    }

    public function test_standard_day_shift_calculation(): void
    {
        // 08:00 to 17:00 (9 hours total) - 60 min break = 8 hours (480 min)
        $res = $this->calcService->calculateNetWorkingMinutes('08:00', '17:00', 60, 'WORKING');

        $this->assertEquals(480, $res['working_minutes']);
        $this->assertEquals('8h 00m', $res['formatted_hours']);
        $this->assertEquals(8.0, $res['decimal_hours']);
        $this->assertFalse($res['is_overnight']);
    }

    public function test_overnight_shift_calculation(): void
    {
        // 22:00 to 06:00 (8 hours total) - 60 min break = 7 hours (420 min)
        $res = $this->calcService->calculateNetWorkingMinutes('22:00', '06:00', 60, 'WORKING');

        $this->assertEquals(420, $res['working_minutes']);
        $this->assertEquals('7h 00m', $res['formatted_hours']);
        $this->assertEquals(7.0, $res['decimal_hours']);
        $this->assertTrue($res['is_overnight']);
    }

    public function test_off_day_yields_zero_working_minutes(): void
    {
        $res = $this->calcService->calculateNetWorkingMinutes('09:00', '17:00', 60, 'OFF');

        $this->assertEquals(0, $res['working_minutes']);
        $this->assertEquals(0.0, $res['decimal_hours']);
    }

    public function test_break_duration_cannot_produce_negative_duration(): void
    {
        // 2 hours shift with 3 hours break
        $res = $this->calcService->calculateNetWorkingMinutes('09:00', '11:00', 180, 'WORKING');

        $this->assertEquals(0, $res['working_minutes']);
        $this->assertEquals('0h 00m', $res['formatted_hours']);
    }

    public function test_fractional_break_minutes_calculated_accurately(): void
    {
        // 09:00 to 17:30 (8.5 hrs = 510m) - 45 min break = 465 min (7h 45m)
        $res = $this->calcService->calculateNetWorkingMinutes('09:00', '17:30', 45, 'WORKING');

        $this->assertEquals(465, $res['working_minutes']);
        $this->assertEquals('7h 45m', $res['formatted_hours']);
        $this->assertEquals(7.75, $res['decimal_hours']);
    }
}
