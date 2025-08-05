<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SearchPropertyResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @param Request  $request
     * @return array
     */
    public function toArray($request) {
        return [
            'id'                    => $this->id,
            'user_id'               => $this->user_id,
            'property_type_name'    => $this->propertyType->name,
            'property_name'         => $this->property_name,
            'property_location'     => $this->property_location,
            'price'                 => $this->price,
            'bedroom'               => $this->bedroom,
            'bathroom'              => $this->bathroom,
            'car_space'             => $this->car_space,
            'property_size'         => $this->property_size,
            'is_wild_card_property' => (string) $this->is_wild_card_property,
            'is_sold'               => (string) $this->is_sold,
            'is_scheduled'          => (string) $this->is_scheduled,
            'bids'                  => (string) $this->bids_count,
            'photo_galleries'       => $this->photoGalleries->map(function ($photoGallery) {
                return [
                    'image' => $photoGallery->image,
                ];
            }),
        ];
    }
}
