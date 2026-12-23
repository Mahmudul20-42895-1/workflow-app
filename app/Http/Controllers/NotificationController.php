<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(): JsonResponse
    {
        $items = AppNotification::where('user_id', Auth::id())
            ->orderByDesc('id')
            ->limit(30)
            ->get();

        return response()->json([
            'notifications' => $items,
            'unread_count' => $items->whereNull('read_at')->count(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:1000'],
            'type' => ['nullable', 'string', 'max:32'],
        ]);

        $item = AppNotification::record(Auth::id(), $data['title'], $data['message'], $data['type'] ?? 'info');

        return response()->json(['notification' => $item], 201);
    }

    public function markRead(AppNotification $notification): JsonResponse
    {
        abort_if($notification->user_id !== Auth::id(), 403);
        if (!$notification->read_at) {
            $notification->update(['read_at' => now()]);
        }

        return response()->json(['ok' => true]);
    }

    public function markAllRead(): JsonResponse
    {
        AppNotification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    public function destroy(AppNotification $notification): JsonResponse
    {
        abort_if($notification->user_id !== Auth::id(), 403);
        $notification->delete();

        return response()->json(['ok' => true]);
    }

    public function clearAll(): JsonResponse
    {
        AppNotification::where('user_id', Auth::id())->delete();

        return response()->json(['ok' => true]);
    }
}
