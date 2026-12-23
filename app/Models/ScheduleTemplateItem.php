<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleTemplateItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_id',
        'day_offset',
        'day_of_week',
        'shift_id',
        'status',
        'time_in',
        'time_out',
        'is_overnight',
        'break_minutes',
    ];

    protected $casts = [
        'day_offset' => 'integer',
        'day_of_week' => 'integer',
        'is_overnight' => 'boolean',
        'break_minutes' => 'integer',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(ScheduleTemplate::class, 'template_id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }
}
