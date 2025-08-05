<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthenticateMiddleware {
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response {
        try {
            //! Retrieve the token from the cookie
            $token = $request->cookie('token');

            if (!$token) {
                //? Token not found in cookies
                return $this->unauthorizedResponse($request);
            }

            //* Set the token for JWTAuth
            JWTAuth::setToken($token);

            //! Attempt to authenticate the user via the token
            if (!$user = JWTAuth::authenticate()) {
                return $this->unauthorizedResponse($request);
            }

            //* Optionally, set the authenticated user in the request or application context
            Auth::login($user);
        } catch (TokenExpiredException) {
            return $this->unauthorizedResponse($request, 'Token expired');
        } catch (TokenInvalidException) {
            return $this->unauthorizedResponse($request, 'Token invalid');
        } catch (JWTException) {
            return $this->unauthorizedResponse($request, 'Token absent');
        }

        return $next($request);
    }

    /**
     * Generate an unauthorized response.
     *
     * @param Request $request
     * @param string $message
     * @return Response
     */
    protected function unauthorizedResponse(Request $request, string $message = 'Unauthorized'): Response {
        if ($request->expectsJson()) {
            return Helper::jsonResponse(false, $message, 401);
        } else {
            return redirect()->route('home');
        }
    }
}
