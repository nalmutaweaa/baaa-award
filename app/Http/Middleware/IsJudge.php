<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsJudge
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
    if (auth()->user()->role !== 'judge' || auth()->user()->panel === null) {
        abort(403); #only judges with a panel
    }
    return $next($request);
    }
}
