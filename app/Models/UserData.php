<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Per-user key/value store for client-side app state (calendar, to-dos,
 * timer, notifications, income...). Always accessed through $user->userData()
 * so rows are scoped to the authenticated session user.
 */
class UserData extends Model
{
    protected $table = 'user_data';

    protected $fillable = ['key', 'value'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
