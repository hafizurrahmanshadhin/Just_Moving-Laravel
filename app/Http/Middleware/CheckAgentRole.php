<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAgentRole {
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response {
        if (auth()->user()->role !== 'agent') {
            return Helper::jsonResponse(false, 'Unauthorized access.', 403);
        }

        return $next($request);
    }
}
