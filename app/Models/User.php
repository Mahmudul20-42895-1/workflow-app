<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'avatar',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * User's employee profile
     */
    public function employeeProfile(): HasOne
    {
        return $this->hasOne(EmployeeProfile::class);
    }

    /**
     * Configured shifts for this user
     */
    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class);
    }

    /**
     * Configured weekly off days
     */
    public function weeklyOffDays(): HasMany
    {
        return $this->hasMany(WeeklyOffDay::class);
    }

    /**
     * Schedules owned by user
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Schedule day entries owned by user
     */
    public function scheduleDays(): HasMany
    {
        return $this->hasMany(ScheduleDay::class);
    }

    /**
     * Saved schedule templates
     */
    public function scheduleTemplates(): HasMany
    {
        return $this->hasMany(ScheduleTemplate::class);
    }

    /**
     * User's notes
     */
    public function userData(): HasMany
    {
        return $this->hasMany(UserData::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    /**
     * Returns true if user completed setup wizard
     */
    public function hasCompletedSetup(): bool
    {
        return (bool) ($this->employeeProfile?->setup_completed && $this->schedules()->exists());
    }

    /**
     * Returns the active or latest schedule
     */
    public function activeSchedule(): ?Schedule
    {
        return $this->schedules()->where('is_active', true)->latest('id')->first()
            ?? $this->schedules()->latest('id')->first();
    }
}
