<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\AgentInformation;
use App\Models\Speciality;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SpecialityController extends Controller {
    /**
     * Fetch all specialities
     *
     * @return JsonResponse
     */
    public function FetchSpecialities(): JsonResponse {
        try {
            $specialities = Speciality::where('status', 'active')->get();

            if ($specialities->isEmpty()) {
                // return Helper::JsonResponse(false, 'No specialities found', 404);
                return Helper::JsonResponse(true, 'No specialities found', 200, []);
            }

            return Helper::JsonResponse(true, 'Specialities fetched successfully', 200, $specialities);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Something went wrong', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Assign specialities to user
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function AssignSpecialities(Request $request): JsonResponse {
        $request->validate([
            'specialities'   => 'required|array',
            'specialities.*' => 'exists:specialities,id',
            'bio'            => 'nullable|string',
        ]);

        $user = Auth::user();
        if (!$user) {
            return Helper::JsonResponse(false, 'User not authenticated', 401);
        }

        $user->specialities()->sync($request->specialities);

        $agentInfo = AgentInformation::updateOrCreate(
            ['user_id' => $user->id],
            ['bio' => $request->input('bio')]
        );

        $specialities = $user->specialities->map(function ($speciality) {
            return [
                'id'           => (string) $speciality->id,
                'specialities' => $speciality->specialities,
                'pivot'        => [
                    'user_id'       => (string) $speciality->pivot->user_id,
                    'speciality_id' => (string) $speciality->pivot->speciality_id,
                ],
            ];
        });

        return Helper::JsonResponse(true, 'Specialities and bio updated successfully.', 200, [
            'bio'          => $agentInfo->bio,
            'specialities' => $specialities,
        ]);
    }
}
