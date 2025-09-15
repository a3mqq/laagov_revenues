<?php

namespace App\Http\Middleware;

use App\Models\Log;
use App\Models\SystemLog;
use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $system_log = new Log();
                $system_log->user = Auth::id();
                $system_log->details = "تم تسجيل الدخول بنجاح";
                $system_log->log_type = 1;
                $system_log->time = now();
                $system_log->ip = $request->ip();
                $system_log->save();
                return redirect(RouteServiceProvider::HOME);
            }
        }

        return $next($request);
    }
}
