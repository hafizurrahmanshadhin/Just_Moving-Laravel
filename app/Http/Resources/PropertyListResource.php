<?php

namespace App\Http\Resources;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class PropertyListResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @param Request  $request
     * @return array
     */
    public function toArray($request) {
        $user = Auth::user();

        $propertyData = [
            'id'                 => $this->id,
            'user_id'            => $this->user_id,
            'property_type_name' => $this->propertyType->name,
            'property_name'      => $this->property_name,
            'property_location'  => $this->property_location,
            'price'              => $this->price,
            'bedroom'            => $this->bedroom,
            'bathroom'           => $this->bathroom,
            'car_space'          => $this->car_space,
            'property_size'      => $this->property_size,
            // 'is_wild_card_property' => (string) $this->is_wild_card_property,
            // 'is_sold'               => (string) $this->is_sold,
            // 'is_scheduled'          => (string) $this->is_scheduled,
            'status'             => $this->getStatus(),
            'bids'               => (string) $this->bids_count,
            'photo_galleries'    => $this->photoGalleries->map(function ($photoGallery) {
                return [
                    'image' => $photoGallery->image,
                ];
            }),
        ];

        if ($user->role === 'user') {
            $propertyData['user'] = [
                'id'              => $this->user->id,
                'name'            => $this->user->name,
                'profile_picture' => $this->user->avatar,
            ];

            //! Check if the property is in the user's wishlist (is_favourite)
            $isFavourite = Wishlist::where([
                'user_id'     => $user->id,
                'property_id' => $this->id,
            ])->exists();

            //* Add the 'is_favourite' field
            $propertyData['is_favourite'] = $isFavourite ? "1" : "0";
        }

        return $propertyData;
    }

    private function getStatus() {
        if ($this->is_sold) {
            return 'sold';
        } elseif ($this->is_wild_card_property && $this->is_scheduled) {
            return 'scheduled';
        } elseif ($this->is_wild_card_property) {
            return 'wild_card_property';
        } elseif ($this->is_scheduled) {
            return 'scheduled';
        } else {
            return null;
        }
    }
}
