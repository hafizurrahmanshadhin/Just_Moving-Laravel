<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PropertyRequest;
use App\Http\Requests\Api\UpdatePropertyRequest;
use App\Http\Resources\PropertyListResource;
use App\Models\Amenity;
use App\Models\Property;
use App\Models\Wishlist;
use App\Notifications\PropertyUpdated;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PropertyController extends Controller {
    /**
     * Display a listing of all properties.
     *
     * @return JsonResponse
     */
    public function PropertyList(): JsonResponse {
        try {
            $user = Auth::user();

            if ($user->role === 'agent') {
                //! Retrieve properties created by the authenticated agent
                $properties = Property::with(['amenities', 'propertyDocuments', 'photoGalleries'])
                    ->where('user_id', $user->id)
                    ->get();
            } else if ($user->role === 'user') {
                //! Retrieve all properties for user roles
                $properties = Property::with(['amenities', 'propertyDocuments', 'photoGalleries', 'user'])->get();
            } else {
                return Helper::jsonResponse(false, 'Unauthorized', 403);
            }

            if ($properties->isEmpty()) {
                // return Helper::jsonResponse(false, 'No Properties Found', 404);
                return Helper::jsonResponse(true, 'No Properties Found', 200, []);
            }

            return Helper::jsonResponse(true, 'Properties Retrieved Successfully', 200, PropertyListResource::collection($properties));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to Retrieve Properties', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created property in storage.
     *
     * @param PropertyRequest $request
     * @return JsonResponse
     */
    public function store(PropertyRequest $request): JsonResponse {
        DB::beginTransaction();

        try {
            //! Retrieve the authenticated user's ID from the token
            $userId = auth()->user()->id;

            //! Create property with the authenticated user's ID
            $property = $this->createProperty($request, $userId);

            //! Handle document uploads for property
            if ($request->hasFile('documents')) {
                $this->uploadDocuments($property, $request);
            }

            //! Handle image uploads for property
            if ($request->hasFile('images')) {
                $this->uploadImages($property, $request);
            }

            //! Handle amenities for property
            if ($request->has('amenities')) {
                $this->createAmenities($property, $request);
            }

            DB::commit();

            //! Load property details with related documents and images
            $propertyData = $property->load(
                'amenities',
                'propertyDocuments',
                'photoGalleries',
            );

            //! Return Status, Message, Code, Data
            return Helper::jsonResponse(true, 'Property Successfully Created', 200, $propertyData);
        } catch (Exception $e) {
            DB::rollBack();
            //! Return Status, Message, Code, Data
            return Helper::jsonResponse(false, 'Property Creation Failed', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Create a new property.
     *
     * @param PropertyRequest $request, int $userId
     * @return Property
     */
    private function createProperty(PropertyRequest $request, int $userId): Property {
        return Property::create([
            'agency_id'             => $request->input('agency_id'),
            'property_type_id'      => $request->input('property_type_id'),
            'garden_type_id'        => $request->input('garden_type_id'),
            'property_name'         => $request->input('property_name'),
            'property_number'       => $request->input('property_number'),
            'property_location'     => $request->input('property_location'),
            'price'                 => $request->input('price'),
            'bedroom'               => $request->input('bedroom'),
            'bathroom'              => $request->input('bathroom'),
            'car_space'             => $request->input('car_space'),
            'property_size'         => $request->input('property_size'),
            'construction_status'   => $request->input('construction_status'),
            'sale_method'           => $request->input('sale_method'),
            'keywords'              => $request->input('keywords'),
            'overview'              => $request->input('overview'),
            'is_wild_card_property' => $request->input('is_wild_card_property'),
            'garden_size'           => $request->input('garden_size'),
            'status'                => $request->input('status', 'active'),
            'user_id'               => $userId,
        ]);
    }

    /**
     * Upload documents for property.
     *
     * @param Property $property, PropertyRequest $request
     * @return void
     */
    private function uploadDocuments(Property $property, PropertyRequest $request): void {
        foreach ($request->file('documents') as $key => $document) {
            $documentName = ($key + 1) . '_' . time() . '_' . $document->getClientOriginalName();
            $documentPath = Helper::fileUpload($document, 'property_documents', $documentName);

            $property->propertyDocuments()->create([
                'property_id' => $property->id,
                'document'    => $documentPath,
            ]);
        }
    }

    /**
     * Upload images for property.
     *
     * @param Property $property, PropertyRequest $request
     * @return void
     */
    private function uploadImages(Property $property, PropertyRequest $request): void {
        foreach ($request->file('images') as $key => $image) {
            $imageName = ($key + 1) . '_' . time() . '_' . $image->getClientOriginalName();
            $imagePath = Helper::fileUpload($image, 'photo_galleries', $imageName);

            $property->photoGalleries()->create([
                'user_id'     => $property->user_id,
                'property_id' => $property->id,
                'image'       => $imagePath,
            ]);
        }
    }

    /**
     * Create amenities for property.
     *
     * @param Property $property, PropertyRequest $request
     * @return void
     */
    private function createAmenities(Property $property, PropertyRequest $request): array {
        $amenitiesData = [];
        $amenities     = $request->input('amenities', []);

        //! Convert arrays to comma-separated strings
        $formattedAmenities = str_replace(['[', ']'], '', implode(',', $amenities));

        //! Split the formatted amenities back into an array for individual processing
        $amenitiesArray = explode(',', $formattedAmenities);

        foreach ($amenitiesArray as $amenity) {
            $amenity = trim($amenity, "' ");

            $slug = Helper::makeSlug(Amenity::class, $amenity);

            $property->amenities()->create([
                'slug'    => $slug,
                'amenity' => $amenity,
            ]);

            $amenitiesData[] = [
                'slug'    => $slug,
                'amenity' => $amenity,
            ];
        }
        return $amenitiesData;
    }

    /**
     * Update an existing property in storage.
     *
     * @param PropertyRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePropertyRequest $request, int $id): JsonResponse {
        DB::beginTransaction();

        try {
            $userId = auth()->user()->id;

            $property = Property::where('id', $id)->where('user_id', $userId)->first();

            if (!$property) {
                return Helper::jsonResponse(false, 'Property not found or unauthorized', 404);
            }

            if ($request->hasFile('documents')) {
                foreach ($property->propertyDocuments as $doc) {
                    Helper::fileDelete(public_path($doc->document));
                    $doc->delete();
                }

                foreach ($request->file('documents') as $key => $document) {
                    $documentName = ($key + 1) . '_' . time() . '_' . $document->getClientOriginalName();
                    $documentPath = Helper::fileUpload($document, 'property_documents', $documentName);

                    $property->propertyDocuments()->create([
                        'property_id' => $property->id,
                        'document'    => $documentPath,
                    ]);
                }
            }

            if ($request->hasFile('images')) {
                foreach ($property->photoGalleries as $img) {
                    Helper::fileDelete(public_path($img->image));
                    $img->delete();
                }

                foreach ($request->file('images') as $key => $image) {
                    $imageName = ($key + 1) . '_' . time() . '_' . $image->getClientOriginalName();
                    $imagePath = Helper::fileUpload($image, 'photo_galleries', $imageName);

                    $property->photoGalleries()->create([
                        'user_id'     => $property->user_id,
                        'property_id' => $property->id,
                        'image'       => $imagePath,
                    ]);
                }
            }

            $property->update([
                'agency_id'             => $request->input('agency_id', $property->agency_id),
                'property_type_id'      => $request->input('property_type_id', $property->property_type_id),
                'garden_type_id'        => $request->input('garden_type_id', $property->garden_type_id),
                'property_name'         => $request->input('property_name', $property->property_name),
                'property_number'       => $request->input('property_number', $property->property_number),
                'property_location'     => $request->input('property_location', $property->property_location),
                'price'                 => $request->input('price', $property->price),
                'bedroom'               => $request->input('bedroom', $property->bedroom),
                'bathroom'              => $request->input('bathroom', $property->bathroom),
                'car_space'             => $request->input('car_space', $property->car_space),
                'property_size'         => $request->input('property_size', $property->property_size),
                'construction_status'   => $request->input('construction_status', $property->construction_status),
                'sale_method'           => $request->input('sale_method', $property->sale_method),
                'keywords'              => $request->input('keywords', $property->keywords),
                'overview'              => $request->input('overview', $property->overview),
                'is_wild_card_property' => $request->input('is_wild_card_property', $property->is_wild_card_property),
                'garden_size'           => $request->input('garden_size', $property->garden_size),
                'status'                => $request->input('status', $property->status),
            ]);

            if ($request->has('amenities')) {
                $property->amenities()->delete();

                $amenitiesData = $this->updateAmenities($property, $request);

                $propertyData['amenities'] = $amenitiesData;
            }

            //! Notify users who have this property in their wishlist
            $wishlistedUsers = $property->wishlists()->with('user')->get()->pluck('user');

            foreach ($wishlistedUsers as $user) {
                $user->notify(new PropertyUpdated($property, Auth::user()));
            }

            DB::commit();

            $propertyData = $property->load(
                'amenities',
                'propertyDocuments',
                'photoGalleries',
            );

            return Helper::jsonResponse(true, 'Property Successfully Updated', 200, $propertyData);
        } catch (Exception $e) {
            DB::rollBack();
            return Helper::jsonResponse(false, 'Property Update Failed', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update amenities for property.
     *
     * @param Property $property, UpdatePropertyRequest $request
     * @return array
     */
    private function updateAmenities(Property $property, UpdatePropertyRequest $request): array {
        $amenitiesData = [];
        $amenities     = $request->input('amenities', []);

        //! Convert arrays to comma-separated strings
        $formattedAmenities = str_replace(['[', ']'], '', implode(',', $amenities));

        //! Split the formatted amenities back into an array for individual processing
        $amenitiesArray = explode(',', $formattedAmenities);

        foreach ($amenitiesArray as $amenity) {
            $amenity = trim($amenity, "' ");

            $slug = Helper::makeSlug(Amenity::class, $amenity);

            $property->amenities()->create([
                'slug'    => $slug,
                'amenity' => $amenity,
            ]);

            $amenitiesData[] = [
                'slug'    => $slug,
                'amenity' => $amenity,
            ];
        }
        return $amenitiesData;
    }

    /**
     * Display the specified property.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function ShowSpecficProperty(int $id): JsonResponse {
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

            //! Temporarily unhide the 'created_at' field
            $property = Property::with(['propertyType', 'gardenType', 'amenities', 'propertyDocuments', 'photoGalleries'])
                ->find($id)
                ->makeVisible('created_at');

            if (!$property) {
                return Helper::jsonResponse(false, 'Property Not Found', 404);
            }

            //* Convert specific fields to string
            $property->is_wild_card_property = (string) $property->is_wild_card_property;
            $property->is_sold               = (string) $property->is_sold;
            $property->is_scheduled          = (string) $property->is_scheduled;
            $property->bids_count            = (string) $property->bids_count;

            //* Add 'day_of_listing' as the formatted 'created_at'
            $property->day_of_listing = $property->created_at->format('Y-m-d');

            //* Add 'property_type_name' after 'property_type_id'
            $property->property_type_name = $property->propertyType->name ?? null;

            //* Check if the property is in the user's wishlist
            $isFavourite = Wishlist::where([
                'user_id'     => $user->id,
                'property_id' => $property->id,
            ])->exists();

            //* Add the 'is_favourite' field
            $property->is_favourite = $isFavourite ? "1" : "0";

            //! Hide 'created_at' again
            $property->makeHidden('created_at');
            //! Hide 'created_at' and 'property_type' again
            // $property->makeHidden(['created_at', 'propertyType']);

            return Helper::jsonResponse(true, 'Property Retrieved Successfully', 200, $property);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to Retrieve Property', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Toggle the is_wild_card_property field for a specified property.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function MarkAsWildcard(Request $request): JsonResponse {
        $validator = Validator::make($request->all(), [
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

            //* Retrieve the property ID from the request
            $id = $request->input('id');

            //! Retrieve the property
            $property = Property::find($id);

            if (!$property) {
                return Helper::jsonResponse(false, 'Property Not Found', 404);
            }

            //? Toggle the is_wild_card_property value
            $property->is_wild_card_property = !$property->is_wild_card_property;
            $property->save();

            return Helper::jsonResponse(true, 'Property wild card status updated successfully', 200, $property);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to update property wild card status', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Mark a property as sold.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function MarkAsSold(Request $request): JsonResponse {
        $validator = Validator::make($request->all(), [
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

            //* Retrieve the property ID from the request
            $id = $request->input('id');

            //! Retrieve the property
            $property = Property::find($id);

            if (!$property) {
                return Helper::jsonResponse(false, 'Property Not Found', 404);
            }

            //? Toggle the property as sold
            $property->is_sold = !$property->is_sold;
            $property->save();

            return Helper::jsonResponse(true, 'Property marked as sold successfully', 200, $property);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to mark property as sold', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Mark a property as scheduled.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function MarkAsSchedule(Request $request): JsonResponse {
        $validator = Validator::make($request->all(), [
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

            //* Retrieve the property ID from the request
            $id = $request->input('id');

            //! Retrieve the property
            $property = Property::find($id);

            if (!$property) {
                return Helper::jsonResponse(false, 'Property Not Found', 404);
            }

            //? Toggle the property as scheduled
            $property->is_scheduled = !$property->is_scheduled;
            $property->save();

            return Helper::jsonResponse(true, 'Property marked as scheduled successfully', 200, $property);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to mark property as scheduled', 500, ['error' => $e->getMessage()]);
        }
    }
}
