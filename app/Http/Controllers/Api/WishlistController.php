<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Wishlist;
use App\Notifications\PropertyAddedToWishlist;
use App\Notifications\PropertyRemovedFromWishlist;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller {
    /**
     * Add or remove a property from the user's wishlist.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function AddToWishlist(Request $request): JsonResponse {
        try {
            $user = Auth::user();
            if (!$user) {
                return Helper::jsonResponse(false, 'Unauthorized', 401);
            }

            $property_id = $request->input('property_id');
            if (!$property_id) {
                return Helper::jsonResponse(false, 'Property ID is required', 400);
            }

            $property = Property::find($property_id);
            if (!$property) {
                return Helper::jsonResponse(false, 'Property Not Found', 404);
            }

            //? Check if the property is already in the wishlist
            $wishlist = Wishlist::where([
                'user_id'     => $user->id,
                'property_id' => $property_id,
            ])->first();

            $agent = $property->agent;

            if ($wishlist) {
                //* If it exists, remove it from the wishlist
                $wishlist->delete();

                //! Notify the agent that the property has been removed
                if ($agent) {
                    $agent->notify(new PropertyRemovedFromWishlist($user, $property));
                }
                return Helper::jsonResponse(true, 'Property removed from wishlist', 200);
            } else {
                //! If it does not exist, add it to the wishlist
                Wishlist::create([
                    'user_id'     => $user->id,
                    'property_id' => $property_id,
                ]);

                //* Notify the agent that the property has been added
                if ($agent) {
                    $agent->notify(new PropertyAddedToWishlist($user, $property));
                }

                return Helper::jsonResponse(true, 'Property added to wishlist', 200);
            }
        } catch (Exception) {
            return Helper::jsonResponse(false, 'An error occurred while processing your request', 500);
        }
    }

    /**
     * Retrieve the user's wishlist.
     *
     * @return JsonResponse
     */
    public function ViewWishlist(): JsonResponse {
        try {
            $user = Auth::user();
            if (!$user) {
                return Helper::jsonResponse(false, 'Unauthorized', 401);
            }

            //? Eager load 'property' with 'photoGalleries', 'agent', and 'agentInformation' relationships
            $wishlists = Wishlist::with([
                'property' => function ($query) {
                    $query->with(['photoGalleries', 'agent']);
                },
            ])->where('user_id', $user->id)->get();

            if ($wishlists->isEmpty()) {
                // return Helper::jsonResponse(false, 'No properties found in your wishlist', 404);
                return Helper::jsonResponse(true, 'No properties found in your wishlist', 200, []);
            }

            //! Modify the property data to exclude unwanted fields and include photo galleries and is_favourite
            $wishlists->transform(function ($wishlist) use ($user) {
                if ($wishlist->property) {
                    $wishlist->property->makeHidden([
                        'agency_id',
                        'property_type_id',
                        'property_number',
                        'construction_status',
                        'sale_method',
                        'keywords',
                        'overview',
                        'bids_count',
                    ]);

                    // Typecast specific fields to strings
                    $wishlist->property->is_wild_card_property = (string) $wishlist->property->is_wild_card_property;
                    $wishlist->property->is_sold               = (string) $wishlist->property->is_sold;
                    $wishlist->property->is_scheduled          = (string) $wishlist->property->is_scheduled;

                    //* Include only the image path from photo galleries
                    $wishlist->property->photoGalleries->transform(function ($photoGallery) {
                        return [
                            'image' => $photoGallery->image,
                        ];
                    });

                    //! Exclude unwanted fields from the agent
                    if ($wishlist->property->agent) {
                        $wishlist->property->agent->makeHidden([
                            'user_name',
                            'email',
                            'phone_number',
                            'address',
                            'role',
                        ]);
                    }

                    //* Check if the property is a favorite (exists in the wishlist)
                    $isFavourite = Wishlist::where([
                        'user_id'     => $user->id,
                        'property_id' => $wishlist->property_id,
                    ])->exists();

                    //! Add the 'is_favourite' field
                    $wishlist->property->is_favourite = $isFavourite ? "1" : "0";
                }
                return $wishlist;
            });

            return Helper::jsonResponse(true, 'Wishlist Retrieved Successfully', 200, $wishlists);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred while retrieving your wishlist', 500);
        }
    }
}
