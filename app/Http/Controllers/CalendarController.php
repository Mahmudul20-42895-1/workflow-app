<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $schedule = $user->activeSchedule();

        if (!$schedule) {
            return redirect()->route('setup.wizard');
        }

        $viewMode = $request->input('view', 'month'); // month, week, day
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $days = $schedule->days()->with('shift')->orderBy('work_date', 'asc')->get();
        $shifts = $user->shifts()->where('is_active', true)->orderBy('start_time')->get();

        $scheduleDaysData = $days->map(function ($d) {
            return [
                'id' => $d->id,
                'work_date' => $d->work_date->format('Y-m-d'),
                'date_formatted' => $d->work_date->format('M d, Y'),
                'day_number' => (int) $d->work_date->format('j'),
                'day_name' => $d->day_name,
                'month' => (int) $d->work_date->format('n'),
                'year' => (int) $d->work_date->format('Y'),
                'status' => $d->status,
                'shift_id' => $d->shift_id,
                'shift_name' => $d->shift ? $d->shift->shift_name : null,
                'shift_description' => $d->shift ? ($d->shift->description ?? 'Regular working schedule') : '',
                'time_in' => $d->time_in ? substr($d->time_in, 0, 5) : '',
                'time_out' => $d->time_out ? substr($d->time_out, 0, 5) : '',
                'break_minutes' => (int) $d->break_minutes,
                'working_minutes' => (int) $d->working_minutes,
                'formatted_hours' => $d->formatted_working_hours,
                'decimal_hours' => (float) $d->working_hours_decimal,
                'is_overnight' => (bool) $d->is_overnight,
                'notes' => $d->notes ?? '',
            ];
        });

        $shiftsData = $shifts->map(function ($s) {
            return [
                'id' => $s->id,
                'name' => $s->shift_name,
                'description' => $s->description ?? 'Regular working schedule',
                'start_time' => substr($s->start_time, 0, 5),
                'end_time' => substr($s->end_time, 0, 5),
                'break_minutes' => (int) $s->default_break_minutes,
                'is_overnight' => (bool) $s->is_overnight,
            ];
        });

        // Calculate calendar grid for month view
        $firstDayOfMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $startDayOfWeek = $firstDayOfMonth->dayOfWeek; // 0=Sun..6=Sat
        $daysInMonth = $firstDayOfMonth->daysInMonth;

        return view('calendar.index', compact(
            'schedule',
            'days',
            'scheduleDaysData',
            'shifts',
            'shiftsData',
            'viewMode',
            'month',
            'year',
            'firstDayOfMonth',
            'startDayOfWeek',
            'daysInMonth'
        ));
    }
}
