<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Exceptions\UnauthorizedException;

class AuthorizeRoute
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $currentRouteName = Route::currentRouteName();
        if(!is_null($currentRouteName)){
            $user = $request->user();
            if(!is_null($user) && $user->cannot($currentRouteName) && app()->environment('production')){
                throw UnauthorizedException::forPermissions([$currentRouteName]);
            }
        }
        return $next($request);
    }
}
