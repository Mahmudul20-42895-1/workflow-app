<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ScheduleStatisticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected ScheduleStatisticsService $statsService;

    public function __construct(ScheduleStatisticsService $statsService)
    {
        $this->statsService = $statsService;
    }

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $schedule = $user->activeSchedule();
        $schedules = $user->schedules()->latest('start_date')->get();
        $profile = $user->employeeProfile;
        $primaryShift = $user->shifts()->first();
        $defaultBreakMinutes = $primaryShift ? $primaryShift->default_break_minutes : 60;
        $selectedOffDays = $user->weeklyOffDays()->pluck('day_of_week')->toArray();

        return view('dashboard', compact(
            'schedule',
            'schedules',
            'user',
            'profile',
            'primaryShift',
            'defaultBreakMinutes',
            'selectedOffDays'
        ));
    }
}
