<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSetupCompleted
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            if (!$user->hasCompletedSetup() && !$request->routeIs('setup.*') && !$request->routeIs('logout')) {
                return redirect()->route('setup.wizard');
            }
        }

        return $next($request);
    }
}
