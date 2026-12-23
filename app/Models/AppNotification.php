<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppNotification extends Model
{
    protected $fillable = ['user_id', 'title', 'message', 'type', 'read_at'];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Create a notification for a user. An identical notification created within the last
     * 5 seconds is reused, so double submits / double events never create duplicates.
     */
    public static function record(int $userId, string $title, string $message, string $type = 'info'): self
    {
        $existing = static::where('user_id', $userId)
            ->where('title', $title)
            ->where('message', $message)
            ->where('created_at', '>=', now()->subSeconds(5))
            ->latest('id')
            ->first();

        return $existing ?? static::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
        ]);
    }
}
