<?php

namespace App\Http\Middleware;

use Closure;

class AppUserCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(\Auth::user()->is_active == "0")
        {
            $user = \Auth::user();
            $user->api_token = null;
            $user->save();
        }
        return $next($request);
    }
}
