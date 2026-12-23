<?php

namespace App\Http\Middleware;

use App\Models\AppNotification;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Turns every real server-side action result (the "success" flash message set by a
 * controller after create / edit / delete / generate / save ...) into ONE persistent
 * notification row for the logged-in user. Only the request that sets the flash
 * creates the record, so refreshing the page never recreates anything.
 */
class RecordFlashNotification
{
    private const TITLES = [
        'shifts' => 'Shift',
        'schedules' => 'Schedule',
        'schedule-days' => 'Schedule',
        'setup' => 'Schedule',
        'notes' => 'Notes',
        'settings' => 'Settings',
        'profile' => 'Profile',
        'register' => 'Account',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->hasSession() && Auth::check()) {
            $session = $request->session();
            $message = $session->get('success');
            $fresh = in_array('success', (array) $session->get('_flash.new', []), true);

            if ($fresh && is_string($message) && trim($message) !== '') {
                $prefix = explode('.', (string) optional($request->route())->getName())[0] ?: ($request->path() === 'register' ? 'register' : '');
                AppNotification::record(Auth::id(), self::TITLES[$prefix] ?? 'WorkFlow', $message, 'success');
            }
        }

        return $response;
    }
}
