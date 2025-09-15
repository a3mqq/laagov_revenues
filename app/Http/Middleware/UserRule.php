<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;

class UserRule
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */


    public function handle(Request $request, Closure $next, $rule)
    {
        if (!Auth::check()) {
            Auth::logout();
            return redirect(url('/login'));
        }
        if (Auth::user()->$rule) {
            return $next($request);
        } elseif (($rule == 'airport_user' || $rule == 'airport_mng') && (!Auth::user()->mng || !Auth::user()->mng_user)) {
            return $next($request);
        } else {
            return redirect(url('sections'))->withErrors(['لا تمتلك صلاحية للدخول الي الصفحة']);
        }
    }
}
