<?php

namespace App\Http\Controllers\Auth;

use App\Events\UserStatusUpdated;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class LoginController extends Controller {
    /**
     * Display the registration page.
     *
     * @return View
     */
    public function LoginPage(): View {
        return view('auth.layouts.login');
    }

    /**
     * Log in the user.
     *
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse {
        try {
            //! Determine if the login is via email or username
            $loginField  = filter_var($request->input('email') ?? $request->input('user_name'), FILTER_VALIDATE_EMAIL) ? 'email' : 'user_name';
            $credentials = [
                $loginField => $request->input($loginField),
                'password'  => $request->input('password'),
            ];

            $token = auth()->attempt($credentials);

            if (!$token) {
                return Helper::jsonResponse(false, 'Unauthorized', 401);
            }

            $user = auth()->user();

            //* Check if the user's status is active
            if ($user->status !== 'active') {
                auth()->logout();
                return Helper::jsonResponse(false, 'Your account is inactive. Please contact the administrator.', 403);
            }

            //! Update user's online status to active
            $user->update(['is_online' => true]);
            if ($user instanceof User) {
                broadcast(new UserStatusUpdated($user));
            }

            $data = $user->load(
                'agentInformation',
                'specialities'
            );

            $specialities = $user->specialities->map(function ($speciality) {
                return [
                    'id'           => $speciality->id,
                    'specialities' => $speciality->specialities,
                    'pivot'        => [
                        'user_id'       => (string) $speciality->pivot->user_id,
                        'speciality_id' => (string) $speciality->pivot->speciality_id,
                    ],
                ];
            });

            $data                 = $user->toArray();
            $data['specialities'] = $specialities;

            $cookie = cookie('token', $token, auth()->factory()->getTTL(), null, null, false);

            return response()->json([
                'status'     => true,
                'message'    => 'User logged in successfully.',
                'code'       => 200,
                'token_type' => 'bearer',
                'token'      => $token,
                'expires_in' => auth()->factory()->getTTL() * 60,
                'data'       => $data,
            ])->cookie($cookie);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'User Login Failed', 500, ['error' => $e->getMessage()]);
        }
    }
}
