<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\FilterPropertyRequest;
use App\Http\Resources\SearchPropertyResource;
use App\Models\Filter;
use App\Models\Property;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class QueryController extends Controller {
    /**
     * Search properties based on user input.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function SearchProperty(Request $request): JsonResponse {
        try {
            $search = $request->input('search');

            $properties = Property::with(['amenities', 'propertyDocuments', 'photoGalleries', 'user']);

            if ($search) {
                $properties->where(function ($query) use ($search) {
                    $query->where('property_name', 'like', '%' . $search . '%')
                        ->orWhere('property_location', 'like', '%' . $search . '%');
                });
            }

            $searchedProperties = $properties->get();

            if ($searchedProperties->isEmpty()) {
                return Helper::jsonResponse(true, 'No Properties Found', 200, []);
            }

            return Helper::jsonResponse(true, 'Properties Retrieved Successfully', 200, SearchPropertyResource::collection($searchedProperties));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred while processing your request', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Filter properties based on user input.
     *
     * @param FilterPropertyRequest $request
     * @return JsonResponse
     */
    public function FilterProperties(FilterPropertyRequest $request): JsonResponse {
        try {
            $user = Auth::user();

            $filterParams = [
                'sale_method'        => $request->input('sale_method'),
                'location'           => $request->input('location'),
                'price_from'         => $request->input('price_from'),
                'price_to'           => $request->input('price_to'),
                'bedrooms'           => $request->input('bedrooms'),
                'bathrooms'          => $request->input('bathrooms'),
                'property_size_from' => $request->input('property_size_from'),
                'property_size_to'   => $request->input('property_size_to'),
                'garden_type_id'     => $request->input('garden_type_id', []),
                'garden_size_from' => $request->input('garden_size_from'),
                'garden_size_to'     => $request->input('garden_size_to'),
                'amenities'          => $request->input('amenities', []),
            ];

            //! Create or update the filter for the authenticated user
            Filter::updateOrCreate(
                ['user_id' => $user->id],
                $filterParams
            );

            //* Build the query for filtering properties
            $properties = Property::with(['propertyType', 'gardenType', 'amenities', 'propertyDocuments', 'photoGalleries', 'user']);

            if ($filterParams['sale_method']) {
                $properties->where('sale_method', $filterParams['sale_method']);
            }

            if ($filterParams['location']) {
                $properties->where('property_location', 'like', '%' . $filterParams['location'] . '%');
            }

            if ($filterParams['price_from'] && $filterParams['price_to']) {
                $properties->whereBetween('price', [$filterParams['price_from'], $filterParams['price_to']]);
            }

            if ($filterParams['bedrooms']) {
                $properties->where('bedroom', $filterParams['bedrooms']);
            }

            if ($filterParams['bathrooms']) {
                $properties->where('bathroom', $filterParams['bathrooms']);
            }

            if ($filterParams['property_size_from'] && $filterParams['property_size_to']) {
                $properties->whereBetween('property_size', [$filterParams['property_size_from'], $filterParams['property_size_to']]);
            }

            //? Check if multiple garden_type_ids are selected
            if (!empty($filterParams['garden_type_id'])) {
                $properties->whereIn('garden_type_id', $filterParams['garden_type_id']);
            }

            if ($filterParams['garden_size_from'] && $filterParams['garden_size_to']) {
                $properties->whereBetween('garden_size', [$filterParams['garden_size_from'], $filterParams['garden_size_to']]);
            }

            if (!empty($filterParams['amenities'])) {
                $properties->whereHas('amenities', function ($query) use ($filterParams) {
                    $query->whereIn('amenity', $filterParams['amenities']);
                });
            }

            $filteredProperties = $properties->get();

            if ($filteredProperties->isEmpty()) {
                return Helper::jsonResponse(true, 'No Properties Found', 200);
            }

            return Helper::jsonResponse(true, 'Properties Retrieved Successfully', 200, $filteredProperties);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred while processing your request', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Retrieve recommended properties based on a given property ID.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function RecommendedProperties(int $id): JsonResponse {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|integer|exists:properties,id',
        ]);

        if ($validator->fails()) {
            return Helper::jsonResponse(false, 'Invalid Property ID', 422, $validator->errors());
        }

        try {
            $user = Auth::user();
            if (!$user) {
                return Helper::jsonResponse(false, 'Unauthorized', 401);
            }

            $property = Property::find($id);
            if (!$property) {
                return Helper::jsonResponse(true, 'Property Not Found', 200, []);
            }

            //! Extract property_type_id and sale_method
            $propertyTypeId = $property->property_type_id;
            $saleMethod     = $property->sale_method;

            //* Query to find recommended properties based on property_type_id and sale_method
            $recommendedProperties = Property::with(['photoGalleries', 'user'])
                ->where(function ($query) use ($propertyTypeId, $saleMethod, $id) {
                    $query->where('property_type_id', $propertyTypeId)
                        ->orWhere('sale_method', $saleMethod);
                })
                ->where('id', '!=', $id)
                ->get();

            if ($recommendedProperties->isEmpty()) {
                return Helper::jsonResponse(true, 'No Recommended Properties Found', 200, []);
            }

            //? Format the properties as needed
            $formattedProperties = $recommendedProperties->map(function ($property) {
                $imageCount    = $property->photoGalleries->count();
                $firstImage    = $property->photoGalleries->first();
                $propertyImage = $firstImage ? $firstImage->image : null;

                return [
                    'id'                => $property->id,
                    'property_name'     => $property->property_name,
                    'property_location' => $property->property_location,
                    'bedroom'           => $property->bedroom,
                    'bathroom'          => $property->bathroom,
                    'car_space'         => $property->car_space,
                    'property_size'     => $property->property_size,
                    'total_image'       => (string) $imageCount,
                    'property_image'    => $propertyImage,
                    'agent'             => [
                        'id'     => $property->user->id,
                        'name'   => $property->user->name,
                        'avatar' => $property->user->avatar,
                    ],
                ];
            });

            return Helper::jsonResponse(true, 'Recommended Properties Retrieved Successfully', 200, $formattedProperties);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to Retrieve Recommended Properties', 500, ['error' => $e->getMessage()]);
        }
    }
}
