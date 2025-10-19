<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;

class CanEmptyAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @param null $guard
     * @return mixed
     * @throws Exception
     */
    public function handle(Request $request, Closure $next, $guard = null): mixed
    {
        if(!request()->header('Authorization')) {
            return $next($request);
        }

        return app(MultiAuthMiddleware::class)->handle($request,
            function ($request) use ($next, $guard) {
                //Then process the next request if every tests passed.
                return $next($request);
            },
            $guard);
    }
}
