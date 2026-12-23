<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shift_name',
        'start_time',
        'end_time',
        'default_break_minutes',
        'late_grace_minutes',
        'hourly_rate',
        'penalty_amount',
        'currency',
        'color_code',
        'description',
        'is_active',
    ];

    protected $casts = [
        'default_break_minutes' => 'integer',
        'hourly_rate' => 'decimal:2',
        'penalty_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scheduleDays(): HasMany
    {
        return $this->hasMany(ScheduleDay::class);
    }

    /**
     * Determine if shift crosses midnight (overnight)
     */
    public function isOvernight(): bool
    {
        return $this->end_time < $this->start_time;
    }

    /**
     * Calculate total shift duration in minutes before break
     */
    public function totalDurationMinutes(): int
    {
        $start = Carbon::createFromFormat('H:i:s', strlen($this->start_time) === 5 ? $this->start_time . ':00' : $this->start_time);
        $end = Carbon::createFromFormat('H:i:s', strlen($this->end_time) === 5 ? $this->end_time . ':00' : $this->end_time);

        if ($end->lessThan($start)) {
            $end->addDay();
        }

        return (int) $start->diffInMinutes($end);
    }

    /**
     * Calculate net working minutes after deducting default break
     */
    public function netWorkingMinutes(): int
    {
        $duration = $this->totalDurationMinutes();
        return max(0, $duration - $this->default_break_minutes);
    }

    /**
     * Human-friendly formatted working hours (e.g. "8 hrs" or "7h 30m")
     */
    public function formattedNetDuration(): string
    {
        $minutes = $this->netWorkingMinutes();
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;

        if ($mins === 0) {
            return "{$hours}h";
        }

        return "{$hours}h {$mins}m";
    }
}
