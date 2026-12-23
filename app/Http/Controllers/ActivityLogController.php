<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    public function index(): JsonResponse
    {
        $uid = Auth::id();
        $logs = ActivityLog::where('user_id', $uid)
            ->orderByDesc('id')
            ->limit(60)
            ->get()
            ->map(function (ActivityLog $a) {
                $isActive = $a->started_at !== null && $a->ended_at === null && in_array($a->activity_type, ['work_session', 'break_session'], true);
                $secs = $isActive ? max(1, (int) $a->started_at->diffInSeconds(now())) : $a->duration_seconds;
                return [
                    'id' => $a->id,
                    'activity_type' => $a->activity_type,
                    'title' => $a->title,
                    'details' => $a->details,
                    'started_at' => $a->started_at?->toIso8601String(),
                    'ended_at' => $a->ended_at?->toIso8601String(),
                    'is_active' => $isActive,
                    'duration_seconds' => $secs,
                    'duration_label' => ActivityLog::formatDuration($secs),
                    'created_at' => $a->created_at?->toIso8601String(),
                ];
            });

        $totalWork = (int) $logs->where('activity_type', 'work_session')->sum('duration_seconds');
        $totalBreak = (int) $logs->where('activity_type', 'break_session')->sum('duration_seconds');

        return response()->json([
            'activities' => $logs,
            'totals' => [
                'work_seconds' => $totalWork,
                'work_label' => ActivityLog::formatDuration($totalWork) ?? '0 Seconds',
                'break_seconds' => $totalBreak,
                'break_label' => ActivityLog::formatDuration($totalBreak) ?? '0 Seconds',
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'activity_type' => ['required', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string', 'max:1000'],
            'started_at' => ['nullable', 'date'],
            'ended_at' => ['nullable', 'date'],
            'duration_seconds' => ['nullable', 'integer', 'min:0'],
        ]);

        $log = ActivityLog::create([
            'user_id' => Auth::id(),
            'activity_type' => $data['activity_type'],
            'title' => $data['title'],
            'details' => $data['details'] ?? null,
            'started_at' => $data['started_at'] ?? null,
            'ended_at' => $data['ended_at'] ?? null,
            'duration_seconds' => $data['duration_seconds'] ?? null,
        ]);

        return response()->json([
            'activity' => [
                'id' => $log->id,
                'activity_type' => $log->activity_type,
                'title' => $log->title,
                'details' => $log->details,
                'duration_seconds' => $log->duration_seconds,
                'duration_label' => ActivityLog::formatDuration($log->duration_seconds),
                'created_at' => $log->created_at?->toIso8601String(),
            ],
        ], 201);
    }

    public function timerState(): JsonResponse
    {
        $uid = Auth::id();
        $today = now()->startOfDay();

        $activeWork = ActivityLog::where('user_id', $uid)->where('activity_type', 'work_session')->whereNull('ended_at')->latest('id')->first();
        $activeBreak = ActivityLog::where('user_id', $uid)->where('activity_type', 'break_session')->whereNull('ended_at')->latest('id')->first();

        $doneWorkToday = (int) ActivityLog::where('user_id', $uid)->where('activity_type', 'work_session')->whereNotNull('ended_at')->where('started_at', '>=', $today)->sum('duration_seconds');
        $doneBreakToday = (int) ActivityLog::where('user_id', $uid)->where('activity_type', 'break_session')->whereNotNull('ended_at')->where('started_at', '>=', $today)->sum('duration_seconds');
        $breakCountToday = (int) ActivityLog::where('user_id', $uid)->where('activity_type', 'break_session')->where('started_at', '>=', $today)->count();

        $activeWorkSec = $activeWork && $activeWork->started_at ? max(0, (int) $activeWork->started_at->diffInSeconds(now())) : 0;
        $activeBreakSec = $activeBreak && $activeBreak->started_at ? max(0, (int) $activeBreak->started_at->diffInSeconds(now())) : 0;

        return response()->json([
            'work_running' => (bool) $activeWork,
            'work_started_at' => $activeWork?->started_at?->toIso8601String(),
            'work_done_seconds' => $doneWorkToday + $activeWorkSec,
            'break_running' => (bool) $activeBreak,
            'break_started_at' => $activeBreak?->started_at?->toIso8601String(),
            'break_used_seconds' => $doneBreakToday + $activeBreakSec,
            'break_count' => $breakCountToday,
            'server_now' => now()->toIso8601String(),
        ]);
    }

    public function timerStart(Request $request): JsonResponse
    {
        $data = $request->validate(['type' => ['required', 'in:work,break']]);
        $uid = Auth::id();
        $type = $data['type'] === 'work' ? 'work_session' : 'break_session';
        $other = $data['type'] === 'work' ? 'break_session' : 'work_session';

        // Stop opposite active timer if running
        $opp = ActivityLog::where('user_id', $uid)->where('activity_type', $other)->whereNull('ended_at')->latest('id')->first();
        if ($opp) {
            $opp->update([
                'ended_at' => now(),
                'duration_seconds' => max(1, (int) ($opp->started_at ? $opp->started_at->diffInSeconds(now()) : 1)),
            ]);
        }

        // Prevent duplicate active session
        $existing = ActivityLog::where('user_id', $uid)->where('activity_type', $type)->whereNull('ended_at')->latest('id')->first();
        if (!$existing) {
            ActivityLog::create([
                'user_id' => $uid,
                'activity_type' => $type,
                'title' => $data['type'] === 'work' ? 'Work Session' : 'Break Session',
                'started_at' => now(),
                'ended_at' => null,
                'duration_seconds' => 0,
            ]);
        }

        return $this->timerState();
    }

    public function timerStop(Request $request): JsonResponse
    {
        $data = $request->validate(['type' => ['required', 'in:work,break']]);
        $uid = Auth::id();
        $type = $data['type'] === 'work' ? 'work_session' : 'break_session';

        $active = ActivityLog::where('user_id', $uid)->where('activity_type', $type)->whereNull('ended_at')->latest('id')->first();
        if ($active) {
            $active->update([
                'ended_at' => now(),
                'duration_seconds' => max(1, (int) ($active->started_at ? $active->started_at->diffInSeconds(now()) : 1)),
            ]);
        }

        return $this->timerState();
    }
}
