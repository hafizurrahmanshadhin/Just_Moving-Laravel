<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ValuationRequest;
use App\Http\Resources\ValuationResource;
use App\Models\User;
use App\Models\Valuation;
use App\Notifications\ValuationCreated;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ValuationController extends Controller {
    /**
     * Create a new Valuation
     *
     * @param ValuationRequest $request
     * @return JsonResponse
     */
    public function CreateValuation(ValuationRequest $request): JsonResponse {
        try {
            $userId    = Auth::id();
            $valuation = Valuation::create([
                'user_id'      => $userId,
                'name'         => $request->name,
                'email'        => $request->email,
                'phone_number' => $request->phone_number,
                'post_code'    => $request->post_code,
                'price_from'   => $request->price_from,
                'price_to'     => $request->price_to,
                'description'  => $request->description,
                'date'         => $request->date,
            ]);

            //! Fetch all agents whose post_code matches the valuation post_code
            $agents = User::whereHas('agentInformation', function ($query) use ($valuation) {
                $query->where('post_code', $valuation->post_code);
            })->get();

            //* Notify each matching agent about the new valuation
            foreach ($agents as $agent) {
                $agent->notify(new ValuationCreated(Auth::user(), $valuation));
            }

            return Helper::jsonResponse(true, 'Valuation created successfully', 200, $valuation);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * List valuations based on the authenticated user's post code.
     *
     * @return JsonResponse
     */
    public function listValuations(): JsonResponse {
        try {
            $user = Auth::user();

            if (!$user) {
                return Helper::jsonResponse(false, 'Unauthorized', 401);
            }

            //* Ensure agentInformation is not null
            $postCode = optional($user->agentInformation)->post_code;

            if (!$postCode) {
                return Helper::jsonResponse(false, 'Post code not found', 404);
            }

            $valuations = Valuation::where('post_code', $postCode)->get();

            if ($valuations->isEmpty()) {
                return Helper::jsonResponse(false, 'No valuations found', 404);
            }

            return Helper::jsonResponse(
                true,
                'Valuations retrieved successfully',
                200,
                ValuationResource::collection($valuations)
            );
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show details of a specific valuation based on the authenticated user's post code.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function GetValuationDetails(int $id): JsonResponse {
        try {
            $user = Auth::user();

            if (!$user) {
                return Helper::jsonResponse(false, 'Unauthorized', 401);
            }

            //* Ensure agentInformation is not null
            $postCode = optional($user->agentInformation)->post_code;

            if (!$postCode) {
                return Helper::jsonResponse(false, 'Post code not found', 404);
            }

            $valuation = Valuation::where('post_code', $postCode)
                ->where('id', $id)
                ->first();

            if (!$valuation) {
                return Helper::jsonResponse(false, 'Valuation not found', 404);
            }

            return Helper::jsonResponse(true, 'Valuation details retrieved successfully', 200, $valuation);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, ['error' => $e->getMessage()]);
        }
    }
}
