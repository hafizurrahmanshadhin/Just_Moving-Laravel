<?php

namespace App\Http\Controllers\Auth;

use App\Events\UserStatusUpdated;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;

class LogoutController extends Controller {
    /**
     * Log out the authenticated user.
     *
     * @return JsonResponse
     */
    public function logout(): JsonResponse {
        try {
            $user = Auth::user();

            $user->update(['is_online' => false]);
            if ($user instanceof User) {
                broadcast(new UserStatusUpdated($user));
            }

            // Invalidate JWT token and clear authentication cookie
            JWTAuth::invalidate(JWTAuth::getToken());
            $cookie = cookie('token', '', -1);

            // Log the user out from the application
            Auth::logout();

            return Helper::jsonResponse(true, 'Logout successfully', 200)->withCookie($cookie);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Logout failed', 500, ['error' => $e->getMessage()]);
        }
    }
}
