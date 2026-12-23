<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'employee_name',
        'job_title',
        'department',
        'phone',
        'work_location',
        'email',
        'salary_type',
        'basic_salary',
        'allowance',
        'overtime_rate',
        'deduction',
        'schedule_type',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function days(): HasMany
    {
        return $this->hasMany(ScheduleDay::class)->orderBy('work_date', 'asc');
    }

    public function totalDaysCount(): int
    {
        return (int) $this->days()->count();
    }

    public function workingDaysCount(): int
    {
        return (int) $this->days()->whereIn('status', ['WORKING', 'SPECIAL_WORK'])->count();
    }

    public function offDaysCount(): int
    {
        return (int) $this->days()->whereIn('status', ['OFF', 'LEAVE', 'HOLIDAY'])->count();
    }

    public function totalWorkingMinutes(): int
    {
        return (int) $this->days()->sum('working_minutes');
    }

    public function totalWorkingHours(): float
    {
        return round($this->totalWorkingMinutes() / 60, 2);
    }

    public function averageDailyWorkingHours(): float
    {
        $workingDays = $this->workingDaysCount();
        if ($workingDays === 0) {
            return 0.0;
        }
        return round($this->totalWorkingHours() / $workingDays, 2);
    }
}
