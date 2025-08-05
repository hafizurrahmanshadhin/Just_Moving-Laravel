<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\PropertyListResource;
use App\Http\Resources\PropertyListWithOffersResource;
use App\Models\Agency;
use App\Models\AgentInformation;
use App\Models\GardenType;
use App\Models\Property;
use App\Models\PropertyOffer;
use App\Models\PropertyType;
use App\Models\Valuation;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class FetchController extends Controller {
    /**
     * Fetch all active agencies.
     *
     * @return JsonResponse
     */
    public function FetchAgency(): JsonResponse {
        try {
            // $agencies = Agency::where('status', 'active')->pluck('name', 'id');
            $agencies = Agency::where('status', 'active')->get(['id', 'name']);

            if ($agencies->isEmpty()) {
                // return Helper::JsonResponse(false, 'No agencies found', 404);
                return Helper::JsonResponse(true, 'No agencies found', 200, []);
            }

            return Helper::JsonResponse(true, 'Agencies fetched successfully', 200, $agencies);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Something went wrong', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Fetch all active property types.
     *
     * @return JsonResponse
     */
    public function FetchPropertyType(): JsonResponse {
        try {
            $propertyTypes = PropertyType::where('status', 'active')->get();

            if ($propertyTypes->isEmpty()) {
                return Helper::JsonResponse(true, 'No property types found', 200, []);
            }

            return Helper::JsonResponse(true, 'Property types fetched successfully', 200, $propertyTypes);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Something went wrong', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Fetch all active garden types.
     *
     * @return JsonResponse
     */
    public function FetchGardenType(): JsonResponse {
        try {
            $gardenTypes = GardenType::where('status', 'active')->get();

            if ($gardenTypes->isEmpty()) {
                return Helper::JsonResponse(true, 'No Garden types found', 200, []);
            }

            return Helper::JsonResponse(true, 'Garden types fetched successfully', 200, $gardenTypes);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Something went wrong', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Fetch all active amenities.
     *
     * @return JsonResponse
     */
    public function FetchAmenities(): JsonResponse {
        try {
            $amenities = [
                ['slug' => 'cctv', 'amenity' => 'CCTV'],
                ['slug' => 'closed-garage-parking', 'amenity' => 'Closed Garage Parking'],
                ['slug' => 'fitness-club', 'amenity' => 'Fitness Club'],
                ['slug' => 'balcony-or-terrace', 'amenity' => 'Balcony or Terrace'],
                ['slug' => 'close-to-city-center', 'amenity' => 'Close to City Center'],
                ['slug' => 'near-school', 'amenity' => 'Near School'],
            ];
            return Helper::JsonResponse(true, 'Amenities fetched successfully', 200, $amenities);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Something went wrong', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Fetch properties with offers.
     *
     * @return JsonResponse
     */
    public function FetchPropertiesWithOffers(): JsonResponse {
        try {
            $agentId = Auth::id();

            $properties = Property::with(['amenities', 'propertyDocuments', 'photoGalleries', 'agency'])
                ->where('user_id', $agentId)
                ->whereHas('offers')
                ->withCount('offers')
                ->get();

            if ($properties->isEmpty()) {
                return Helper::jsonResponse(true, 'No properties with offers found.', 200);
            }

            return Helper::jsonResponse(true, 'Properties with Offers Retrieved Successfully', 200, PropertyListWithOffersResource::collection($properties));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Get dashboard statistics for the authenticated user.
     *
     * @return JsonResponse
     */
    public function GetStats(): JsonResponse {
        try {
            $userId = Auth::id();

            //* Count total properties created by the authenticated user
            $totalListings = Property::where('user_id', $userId)->count();

            //* Count total offers received for the user's properties
            // $totalOffers = PropertyOffer::whereHas('property', function ($query) use ($userId) {
            //     $query->where('user_id', $userId);
            // })->count();

            //* Count total unique offers received for the user's properties (counting each property only once)
            $totalOffers = PropertyOffer::whereHas('property', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->distinct('property_id')->count('property_id');

            //* Count total properties sold by the authenticated user
            $totalSoldProperties = Property::where('user_id', $userId)
                ->where('is_sold', true)
                ->count();

            //! Get the post_code from the agent_information table for the authenticated user
            $agentPostCode = AgentInformation::where('user_id', $userId)->value('post_code');

            //* Count total valuations where the post_code matches the agent's post_code
            $totalValuations = 0;
            if ($agentPostCode) {
                $totalValuations = Valuation::where('post_code', $agentPostCode)->count();
            }

            return Helper::jsonResponse(true, 'Dashboard statistics fetched successfully.', 200, [
                'total_listings'        => $totalListings,
                'total_offers'          => $totalOffers,
                'total_sold_properties' => $totalSoldProperties,
                'total_valuations'      => $totalValuations,
            ]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred while fetching dashboard statistics.', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Fetch all properties that are sold by the authenticated user.
     *
     * @return JsonResponse
     */
    public function SoldPropertyList(): JsonResponse {
        try {
            $user       = Auth::user();
            $properties = Property::with(['amenities', 'propertyDocuments', 'photoGalleries'])
                ->where('user_id', $user->id)
                ->where('is_sold', true)
                ->get();

            if ($properties->isEmpty()) {
                // return Helper::jsonResponse(false, 'No Sold Properties Found', 404);
                return Helper::jsonResponse(true, 'No Sold Properties Found', 200, []);
            }

            return Helper::jsonResponse(true, 'Sold Properties Retrieved Successfully', 200, PropertyListResource::collection($properties));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to Retrieve Sold Properties', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Fetch all properties of the authenticated user if their agent_information post_code
     * matches any post_code in the valuations table.
     *
     * @return JsonResponse
     */
    public function PropertiesWithValuations(): JsonResponse {
        try {
            $user   = Auth::user();
            $userId = Auth::id();

            $agentPostCode = AgentInformation::where('user_id', $userId)->value('post_code');

            $valuations = Valuation::where('post_code', $agentPostCode)->value('post_code');

            if ($valuations == $agentPostCode) {
                $properties = Property::where('user_id', $user->id)
                    ->with(['amenities', 'propertyDocuments', 'photoGalleries'])
                    ->get();
            }

            if ($properties->isEmpty()) {
                // return Helper::jsonResponse(false, 'No Sold Properties Found', 404);
                return Helper::jsonResponse(true, 'No Sold Properties Found', 200, []);
            }

            return Helper::jsonResponse(true, 'Sold Properties Retrieved Successfully', 200, PropertyListResource::collection($properties));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to Retrieve Sold Properties', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Fetch all active property listing.
     *
     * @return JsonResponse
     */
    public function ListProperty(): JsonResponse {
        try {
            $propertyList = Property::where('status', 'active')->get(['id', 'property_name']);

            if ($propertyList->isEmpty()) {
                // return Helper::JsonResponse(false, 'No property found', 404);
                return Helper::JsonResponse(true, 'No property found', 200, []);
            }

            return Helper::JsonResponse(true, 'property list fetched successfully', 200, $propertyList);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Something went wrong', 500, ['error' => $e->getMessage()]);
        }
    }
}
