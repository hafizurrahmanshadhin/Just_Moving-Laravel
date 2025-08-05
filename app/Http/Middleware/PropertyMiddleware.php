<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PropertyMiddleware {
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response {
        $user = Auth::user();

        if ($user && $user->role === 'agent') {
            if ($user->status === 'active') {
                return $next($request);
            } else {
                return Helper::jsonResponse(false, 'Forbidden. Only active agents can create properties.', 403);
            }
        }

        return Helper::jsonResponse(false, 'Forbidden. Only agents can create properties.', 403);
    }
}
