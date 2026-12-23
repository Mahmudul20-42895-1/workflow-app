<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Server-side storage for per-user client state.
 * The owner is ALWAYS the session user (Auth::user()); the client never sends a user id.
 */
class UserDataController extends Controller
{
    public const KEY_PATTERN = '/^[A-Za-z0-9:_.-]{1,64}$/';
    public const MAX_BYTES = 262144; // 256 KB per key
    public const MAX_KEYS = 100;

    public function index(): JsonResponse
    {
        return response()->json(
            Auth::user()->userData()->pluck('value', 'key')
        );
    }

    public function show(string $key): JsonResponse
    {
        abort_unless(preg_match(self::KEY_PATTERN, $key), 422);
        $row = Auth::user()->userData()->where('key', $key)->first();

        return response()->json(['key' => $key, 'value' => $row?->value]);
    }

    public function update(Request $request, string $key): JsonResponse
    {
        abort_unless(preg_match(self::KEY_PATTERN, $key), 422);
        $value = $request->input('value');
        abort_if(!is_null($value) && !is_string($value), 422);
        abort_if(is_string($value) && strlen($value) > self::MAX_BYTES, 413);

        $user = Auth::user();

        if ($value === null) {
            $user->userData()->where('key', $key)->delete();
            return response()->json(['ok' => true]);
        }

        $exists = $user->userData()->where('key', $key)->exists();
        abort_if(!$exists && $user->userData()->count() >= self::MAX_KEYS, 422, 'Too many keys');

        $user->userData()->updateOrCreate(['key' => $key], ['value' => $value]);

        return response()->json(['ok' => true]);
    }
}
