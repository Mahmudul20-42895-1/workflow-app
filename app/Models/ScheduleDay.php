<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'user_id',
        'shift_id',
        'work_date',
        'day_of_week',
        'status',
        'time_in',
        'time_out',
        'is_overnight',
        'break_minutes',
        'working_minutes',
        'notes',
        'is_manually_edited',
    ];

    protected $casts = [
        'work_date' => 'date',
        'day_of_week' => 'integer',
        'is_overnight' => 'boolean',
        'break_minutes' => 'integer',
        'working_minutes' => 'integer',
        'is_manually_edited' => 'boolean',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function getDayNameAttribute(): string
    {
        return WeeklyOffDay::$daysMap[$this->day_of_week] ?? 'Unknown';
    }

    public function isOff(): bool
    {
        return in_array($this->status, ['OFF', 'LEAVE', 'HOLIDAY'], true);
    }

    public function getFormattedWorkingHoursAttribute(): string
    {
        if ($this->isOff() || $this->working_minutes === 0) {
            return '0h 0m';
        }

        $hours = floor($this->working_minutes / 60);
        $mins = $this->working_minutes % 60;
        return "{$hours}h {$mins}m";
    }

    public function getWorkingHoursDecimalAttribute(): float
    {
        return round($this->working_minutes / 60, 2);
    }

    /**
     * Compute working minutes based on current time_in, time_out, break_minutes and status.
     */
    public function computeWorkingMinutes(): int
    {
        if ($this->isOff() || empty($this->time_in) || empty($this->time_out)) {
            return 0;
        }

        $inStr = strlen($this->time_in) === 5 ? $this->time_in . ':00' : $this->time_in;
        $outStr = strlen($this->time_out) === 5 ? $this->time_out . ':00' : $this->time_out;

        $in = Carbon::createFromFormat('H:i:s', $inStr);
        $out = Carbon::createFromFormat('H:i:s', $outStr);

        if ($out->lessThan($in) || $this->is_overnight) {
            $out->addDay();
            $this->is_overnight = true;
        } else {
            $this->is_overnight = false;
        }

        $totalMinutes = (int) $in->diffInMinutes($out);
        return max(0, $totalMinutes - (int) $this->break_minutes);
    }
}
