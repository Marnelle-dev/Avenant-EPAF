<?php

namespace App\Http\Middleware;

use Closure;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class userActivityNow
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $userId = Auth::user()->id;
            $expiresAt = Carbon::now()->addMinutes(1);
            
            Cache::put('user-is-online-' . $userId, true, $expiresAt);

            // Incrémente le compteur global des utilisateurs connectés
            Cache::increment('total-users-online');
        }

        return $next($request);
    }
}
