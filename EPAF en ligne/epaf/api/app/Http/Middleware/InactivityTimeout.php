<?php

namespace App\Http\Middleware;

use auth;
use Closure;
use Illuminate\Http\Request;

class InactivityTimeout
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $guard = null)
    {
         $maxIdleTime = 5 * 60; // 5 minutes

        if ($this->auth->guard($guard)->check()) {
            $lastActivityTime = session('last_activity_time');

            if ($lastActivityTime && time() - $lastActivityTime > $maxIdleTime) {
                $this->auth->logout();
                session()->flush();
                session()->regenerateToken();

                return response()->json(['message' => 'Inactivity timeout.'], 401);
            }

            session(['last_activity_time' => time()]);
        }


        return $next($request);
    }
}
