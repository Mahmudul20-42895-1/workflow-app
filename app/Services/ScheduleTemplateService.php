<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\ScheduleDay;
use App\Models\ScheduleTemplate;
use App\Models\ScheduleTemplateItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ScheduleTemplateService
{
    protected WorkingHoursCalculationService $calcService;

    public function __construct(WorkingHoursCalculationService $calcService)
    {
        $this->calcService = $calcService;
    }

    /**
     * Snapshot an existing schedule into a reusable template.
     */
    public function createTemplateFromSchedule(Schedule $schedule, string $templateName, ?string $description = null): ScheduleTemplate
    {
        return DB::transaction(function () use ($schedule, $templateName, $description) {
            $days = $schedule->days()->orderBy('work_date', 'asc')->get();

            $template = ScheduleTemplate::create([
                'user_id' => $schedule->user_id,
                'template_name' => $templateName,
                'description' => $description,
                'total_days' => $days->count(),
            ]);

            $items = [];
            $offset = 0;
            $now = Carbon::now();

            foreach ($days as $day) {
                $items[] = [
                    'template_id' => $template->id,
                    'day_offset' => $offset++,
                    'day_of_week' => $day->day_of_week,
                    'shift_id' => $day->shift_id,
                    'status' => $day->status,
                    'time_in' => $day->time_in,
                    'time_out' => $day->time_out,
                    'is_overnight' => $day->is_overnight,
                    'break_minutes' => $day->break_minutes,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            ScheduleTemplateItem::insert($items);

            return $template;
        });
    }

    /**
     * Create a new schedule from a saved template mapped onto a new start date.
     */
    public function applyTemplate(ScheduleTemplate $template, User $user, string $startDate, string $title): Schedule
    {
        return DB::transaction(function () use ($template, $user, $startDate, $title) {
            $start = Carbon::parse($startDate)->startOfDay();
            $items = $template->items()->orderBy('day_offset', 'asc')->get();
            $totalDays = $items->count();
            $end = (clone $start)->addDays($totalDays - 1);

            $user->schedules()->update(['is_active' => false]);

            $schedule = Schedule::create([
                'user_id' => $user->id,
                'title' => $title,
                'schedule_type' => 'custom_range',
                'start_date' => $start->format('Y-m-d'),
                'end_date' => $end->format('Y-m-d'),
                'is_active' => true,
            ]);

            $now = Carbon::now();
            $records = [];

            foreach ($items as $item) {
                $curDate = (clone $start)->addDays($item->day_offset);
                $calc = $this->calcService->calculateNetWorkingMinutes($item->time_in, $item->time_out, $item->break_minutes, $item->status);

                $records[] = [
                    'schedule_id' => $schedule->id,
                    'user_id' => $user->id,
                    'shift_id' => $item->shift_id,
                    'work_date' => $curDate->format('Y-m-d'),
                    'day_of_week' => (int) $curDate->dayOfWeek,
                    'status' => $item->status,
                    'time_in' => $item->time_in,
                    'time_out' => $item->time_out,
                    'is_overnight' => $calc['is_overnight'],
                    'break_minutes' => $item->break_minutes,
                    'working_minutes' => $calc['working_minutes'],
                    'notes' => null,
                    'is_manually_edited' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            ScheduleDay::insert($records);

            return $schedule;
        });
    }

    /**
     * Duplicate an existing schedule into a new target month/range with selective copy parameters.
     */
    public function duplicateSchedule(Schedule $source, string $targetStartDate, string $newTitle, array $options = []): Schedule
    {
        return DB::transaction(function () use ($source, $targetStartDate, $newTitle, $options) {
            $targetStart = Carbon::parse($targetStartDate)->startOfDay();
            $sourceDays = $source->days()->orderBy('work_date', 'asc')->get();
            $totalDays = $sourceDays->count();
            $targetEnd = (clone $targetStart)->addDays($totalDays - 1);

            $source->user->schedules()->update(['is_active' => false]);

            $newSchedule = Schedule::create([
                'user_id' => $source->user_id,
                'title' => $newTitle,
                'schedule_type' => $source->schedule_type,
                'start_date' => $targetStart->format('Y-m-d'),
                'end_date' => $targetEnd->format('Y-m-d'),
                'is_active' => true,
            ]);

            $copyShifts = $options['copy_shifts'] ?? true;
            $copyTimes = $options['copy_times'] ?? true;
            $copyBreaks = $options['copy_breaks'] ?? true;
            $copyNotes = $options['copy_notes'] ?? false;

            $now = Carbon::now();
            $newDays = [];

            foreach ($sourceDays as $idx => $sourceDay) {
                $curDate = (clone $targetStart)->addDays($idx);
                $status = $sourceDay->status;
                $shiftId = $copyShifts ? $sourceDay->shift_id : null;
                $timeIn = $copyTimes ? $sourceDay->time_in : null;
                $timeOut = $copyTimes ? $sourceDay->time_out : null;
                $breakMins = $copyBreaks ? $sourceDay->break_minutes : 0;
                $notes = $copyNotes ? $sourceDay->notes : null;

                $calc = $this->calcService->calculateNetWorkingMinutes($timeIn, $timeOut, $breakMins, $status);

                $newDays[] = [
                    'schedule_id' => $newSchedule->id,
                    'user_id' => $source->user_id,
                    'shift_id' => $shiftId,
                    'work_date' => $curDate->format('Y-m-d'),
                    'day_of_week' => (int) $curDate->dayOfWeek,
                    'status' => $status,
                    'time_in' => $timeIn,
                    'time_out' => $timeOut,
                    'is_overnight' => $calc['is_overnight'],
                    'break_minutes' => $breakMins,
                    'working_minutes' => $calc['working_minutes'],
                    'notes' => $notes,
                    'is_manually_edited' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            ScheduleDay::insert($newDays);

            return $newSchedule;
        });
    }
}
