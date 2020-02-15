<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        switch ($guard){
            case 'client': {
                if(Auth::guard('client')->check())
                    return redirect('/');
            }
            default :{
                if(Auth::guard('web')->check()){
                    return redirect('/admin');
                }
            }
        }
        return $next($request);
    }
}
