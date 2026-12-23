<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_name',
        'job_title',
        'department',
        'company_name',
        'phone',
        'work_location',
        'office_ip',
        'email',
        'salary_type',
        'basic_salary',
        'allowance',
        'overtime_rate',
        'deduction',
        'setup_completed',
    ];

    protected $casts = [
        'setup_completed' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
