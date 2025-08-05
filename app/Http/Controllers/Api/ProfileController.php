<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateProfileRequest;
use App\Models\AgentInformation;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller {
    /**
     * Show the user's profile.
     *
     * @return JsonResponse
     */
    public function ShowProfile(): JsonResponse {
        try {
            $user = Auth::user();
            if (!$user) {
                return Helper::jsonResponse(false, 'Unauthorized', 401);
            }

            $user->load(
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

            //* Add agency name to agent_information
            if (isset($data['agent_information'])) {
                $data['agent_information']['agency_name'] = $user->agentInformation->agency->name ?? null;
            }

            if (!$data) {
                return Helper::jsonResponse(false, 'Profile Not Found', 404);
            }

            return Helper::jsonResponse(true, 'Profile Retrieved Successfully', 200, $data);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to Retrieve Profile', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the user's profile.
     *
     * @param UpdateProfileRequest $request
     * @return JsonResponse
     */
    public function UpdateProfile(UpdateProfileRequest $request): JsonResponse {
        DB::beginTransaction();

        try {
            $user = auth()->user();

            if (!$user) {
                return Helper::jsonResponse(false, 'User not authenticated', 401);
            }

            //! Update user information
            $user->update([
                'name'         => $request->get('name', $user->name),
                'user_name'    => $request->get('user_name', $user->user_name),
                'email'        => $request->get('email', $user->email),
                'phone_number' => $request->get('phone_number', $user->phone_number),
            ]);

            //* Update agent information if applicable
            if ($user->role === 'agent') {
                $agentInfo = AgentInformation::where('user_id', $user->id)->first();

                if ($agentInfo) {
                    $agentInfo->update([
                        'agency_id'           => $request->get('agency_id', $agentInfo->agency_id),
                        'badge_number'        => $request->get('badge_number', $agentInfo->badge_number),
                        'years_of_experience' => $request->get('years_of_experience', $agentInfo->years_of_experience),
                        'office_address'      => $request->get('office_address', $agentInfo->office_address),
                        'bio'                 => $request->get('bio', $agentInfo->bio),
                    ]);
                }
            }

            //! Update avatar if uploaded
            if ($request->hasFile('avatar')) {
                //? Remove previous avatar if exists
                if ($user->avatar) {
                    Helper::fileDelete(public_path($user->avatar));
                }

                $avatarPath = Helper::fileUpload($request->file('avatar'), 'profile_picture', time() . '_' . $user->id);

                if ($avatarPath) {
                    $user->update([
                        'avatar' => $avatarPath,
                    ]);
                }
            }

            DB::commit();

            //! Load updated user details
            $data = $user->load(
                'agentInformation',
                'specialities'
            );

            return Helper::jsonResponse(true, 'Profile Successfully Updated', 200, $data);
        } catch (Exception $e) {
            DB::rollBack();
            return Helper::jsonResponse(false, 'Profile Update Failed', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Delete the user's account.
     *
     * @return JsonResponse
     */
    public function DeleteAccount(): JsonResponse {
        DB::beginTransaction();

        try {
            $user = auth()->user();

            if (!$user) {
                return Helper::jsonResponse(false, 'User not authenticated', 401);
            }

            //* Delete related data
            $user->agentInformation()->delete();
            $user->specialities()->delete();
            $user->photoGalleries()->delete();
            $user->properties()->delete();

            //! Delete user avatar if exists
            if ($user->avatar) {
                Helper::fileDelete(public_path($user->avatar));
            }

            //? Soft delete the user
            $user->delete();

            DB::commit();

            return Helper::jsonResponse(true, 'Account Successfully Deleted', 200);
        } catch (Exception $e) {
            DB::rollBack();
            return Helper::jsonResponse(false, 'Account Deletion Failed', 500, ['error' => $e->getMessage()]);
        }
    }
}
