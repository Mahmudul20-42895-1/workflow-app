<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShiftAttendance extends Model
{
    protected $fillable = [
        'user_id',
        'schedule_day_id',
        'work_date',
        'shift_start',
        'shift_end',
        'checked_in_at',
        'status',
    ];

    protected $casts = [
        'work_date' => 'date',
        'checked_in_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scheduleDay(): BelongsTo
    {
        return $this->belongsTo(ScheduleDay::class);
    }
}
