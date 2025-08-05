<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Agency;
use App\Models\AgentInformation;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller {
    /**
     * Display the registration page.
     *
     * @return View
     */
    function RegistrationPage(): View {
        return view('auth.layouts.register');
    }

    /**
     * Register a new user.
     *
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function register(RegisterRequest $request): JsonResponse {
        DB::beginTransaction();

        try {
            $role = $request->input('role');

            if ($role === 'agency') {
                $user = $this->createUser($request);
                $this->createAgency($user, $request);
            } else {
                $user = $this->createUser($request);

                if ($request->hasFile('avatar')) {
                    $this->uploadUserAvatar($user, $request);
                }

                if ($role === 'agent') {
                    $this->createAgentInformation($user, $request);
                }
            }

            DB::commit();

            $credentials = ['email' => $user->email, 'password' => $request->input('password')];
            if (!$token = auth()->attempt($credentials)) {
                return Helper::jsonResponse(false, 'Authentication Failed', 401);
            }

            $data = $user->load(
                'agentInformation',
            );

            $cookie = cookie('token', $token, auth()->factory()->getTTL(), null, null, false);

            return response()->json([
                'status'     => true,
                'message'    => 'User Successfully Registered',
                'code'       => 200,
                'token_type' => 'bearer',
                'token'      => $token,
                'expires_in' => auth()->factory()->getTTL() * 60,
                'data'       => $data,
            ], 200)->cookie($cookie);
        } catch (Exception $e) {
            DB::rollBack();
            return Helper::jsonResponse(false, 'User Registration Failed', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Create a new user.
     *
     * @param RegisterRequest $request
     * @return User
     */
    private function createUser(RegisterRequest $request): User {
        return User::create([
            'name'         => $request->input('name'),
            'user_name'    => $request->input('user_name'),
            'email'        => $request->input('email'),
            'password'     => Hash::make($request->input('password')),
            'phone_number' => $request->input('phone_number'),
            'address'      => $request->input('address'),
            'role'         => $request->input('role'),
        ]);
    }

    /**
     * Create a new agency.
     *
     * @param User $user
     * @param RegisterRequest $request
     * @return void
     */
    private function createAgency(User $user, RegisterRequest $request): void {
        Agency::create([
            'name'      => $user->name,
            'user_name' => $user->user_name,
            'email'     => $user->email,
            'password'  => Hash::make($request->input('password')),
            'avatar'    => $user->avatar ?? null,
            'role'      => 'agency',
            'status'    => 'inactive',
        ]);
    }

    /**
     * Upload user avatar.
     *
     * @param User $user
     * @param RegisterRequest $request
     * @return void
     */
    private function uploadUserAvatar(User $user, RegisterRequest $request): void {
        $avatar     = $request->file('avatar');
        $avatarName = time() . '_' . $avatar->getClientOriginalName();
        $avatarPath = Helper::fileUpload($avatar, 'profile_picture', $avatarName);

        $user->update([
            'avatar' => $avatarPath,
        ]);
    }

    /**
     * Create agent information.
     *
     * @param User $user
     * @param RegisterRequest $request
     * @return void
     */
    private function createAgentInformation(User $user, RegisterRequest $request): void {
        AgentInformation::create([
            'user_id'             => $user->id,
            'agency_id'           => $request->input('agency_id'),
            'badge_number'        => $request->input('badge_number'),
            'years_of_experience' => $request->input('years_of_experience'),
            'office_address'      => $request->input('office_address'),
            'post_code'           => $request->input('post_code'),
        ]);
    }
}
