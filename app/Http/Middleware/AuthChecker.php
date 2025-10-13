<?php

namespace App\Http\Middleware;

use Closure;

class AuthChecker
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
            \Auth::logout();
            return \Redirect::route('login')->withInput(['error'=>'Successfully Logout']);
        }
        // $check = \DB::table('admin_access')->where('ip', \Request::ip())->first();
        // if(!$check)
        // {
        //     \DB::table('admin_access')->insert([
        //         'ip'=>\Request::ip(),
        //         'user_id'=>\Auth::user()->id,
        //         "created_at"=>date('Y-m-d H:i:s')
        //     ]);
        // }
        // \Auth::logout();
        return $next($request);
    }
}
