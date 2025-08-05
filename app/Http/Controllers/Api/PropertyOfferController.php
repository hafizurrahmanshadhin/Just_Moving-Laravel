<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\OfferRequest;
use App\Models\Property;
use App\Models\PropertyOffer;
use App\Notifications\OfferSubmitted;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class PropertyOfferController extends Controller {
    /**
     * Submit an offer for a property
     *
     * @param OfferRequest $request
     * @param Property $property
     * @return JsonResponse
     */
    public function SubmitOffer(OfferRequest $request, Property $property): JsonResponse {
        try {
            $userId = Auth::id();

            //* Check if the user has already submitted an offer for this property
            $existingOffer = PropertyOffer::where('user_id', $userId)
                ->where('property_id', $property->id)
                ->first();

            if ($existingOffer) {
                return Helper::jsonResponse(false, 'You have already submitted an offer for this property', 409);
            }

            $offer = PropertyOffer::create([
                'user_id'      => $userId,
                'property_id'  => $property->id,
                'about_me'     => $request->about_me,
                'conditions'   => $request->conditions,
                'offer_amount' => $request->offer_amount,
            ]);

            $property->increment('bids_count');

            //! Fetch the agent (owner of the property)
            $agent = $property->user;

            //* Notify the agent about the new offer
            if ($agent) {
                $agent->notify(new OfferSubmitted(Auth::user(), $property, $offer));
            }

            return Helper::jsonResponse(true, 'Offer Submitted Successfully', 200, $offer);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Edit an offer for a property
     *
     * @param OfferRequest $request
     * @param Property $property
     * @return JsonResponse
     */
    public function EditOffer(OfferRequest $request, Property $property): JsonResponse {
        try {
            $userId = Auth::id();

            //* Check if the offer exists and belongs to the authenticated user
            $offer = PropertyOffer::where('user_id', $userId)
                ->where('property_id', $property->id)
                ->first();

            if (!$offer) {
                return Helper::jsonResponse(false, 'Offer not found', 404);
            }

            //! Update the offer with the new data
            $offer->update([
                'about_me'     => $request->about_me,
                'conditions'   => $request->conditions,
                'offer_amount' => $request->offer_amount,
            ]);

            return Helper::jsonResponse(true, 'Offer Updated Successfully', 200, $offer);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Retrieve all offers submitted by the authenticated user
     *
     * @return JsonResponse
     */
    public function MyOffers(): JsonResponse {
        try {
            $userId = Auth::id();

            //* Retrieve all properties where the user has submitted an offer
            $properties = Property::whereIn('id', function ($query) use ($userId) {
                $query->select('property_id')
                    ->from('property_offers')
                    ->where('user_id', $userId);
            })->with([
                'agentInformation.user',
                'offers' => function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                },
                'photoGalleries',
            ])->get();

            $formattedProperties = $properties->map(function ($property) use ($userId) {
                $offer = $property->offers->first();

                $imageCount    = $property->photoGalleries->count();
                $firstImage    = $property->photoGalleries->first();
                $propertyImage = $firstImage ? $firstImage->image : null;

                return [
                    'id'                => $property->id,
                    'user_id'           => $property->user_id,
                    'agency_id'         => $property->agency_id,
                    'property_type_id'  => $property->property_type_id,
                    'property_name'     => $property->property_name,
                    'property_number'   => $property->property_number,
                    'property_location' => $property->property_location,
                    'price'             => $property->price,
                    'bedroom'           => $property->bedroom,
                    'bathroom'          => $property->bathroom,
                    'car_space'         => $property->car_space,
                    'property_size'     => $property->property_size,
                    'total_image'       => (string) $imageCount,
                    'property_image'    => $propertyImage,
                    'agent'             => [
                        'id'             => $property->agentInformation->user->id,
                        'name'           => $property->agentInformation->user->name,
                        'avatar'         => $property->agentInformation->user->avatar,
                        'office_address' => $property->agentInformation->office_address,
                    ],
                    'offer_amount'      => $offer ? $offer->offer_amount : null,
                ];
            });

            return Helper::jsonResponse(true, 'Offers Retrieved Successfully', 200, $formattedProperties);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Retrieve all offers submitted for a property
     *
     * @param int $property_id
     * @return JsonResponse
     */
    public function ViewOffers(int $property_id): JsonResponse {
        try {
            if (!is_numeric($property_id) || $property_id <= 0) {
                return Helper::jsonResponse(false, 'Invalid property ID.', 400);
            }

            $property = Property::find($property_id);

            if (!$property) {
                return Helper::jsonResponse(false, 'Property not found.', 404);
            }

            $agentId = Auth::id();

            //? Check if the authenticated agent is the owner of the property
            if ($property->user_id != $agentId) {
                return Helper::jsonResponse(false, 'You do not have permission to view offers for this property.', 403);
            }

            //* Retrieve the offers related to this property
            $offers = PropertyOffer::where('property_id', $property_id)->get();

            if ($offers->isEmpty()) {
                return Helper::jsonResponse(true, 'No offers found for this property.', 200);
            }

            $formattedOffers = $offers->map(function ($offer) {
                return [
                    'id'           => $offer->id,
                    'user'         => $offer->user ? [
                        'id'              => $offer->user->id,
                        'name'            => $offer->user->name,
                        'profile_picture' => $offer->user->avatar,
                        'address'         => $offer->user->address,
                    ] : null,
                    'about_me'     => $offer->about_me,
                    'conditions'   => $offer->conditions,
                    'offer_amount' => $offer->offer_amount,
                ];
            });

            return Helper::jsonResponse(true, 'Offers Retrieved Successfully', 200, $formattedOffers);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, ['error' => $e->getMessage()]);
        }
    }
}
