<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RestrictMenuOrderToFamily
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::user()?->family_id != $request->route('menu_order')?->family_id || !$request->route('menu_order')) 
        {
            return Abort(403, 'You are not authorised to do that');
        }
        
        return $next($request);
    }
}
