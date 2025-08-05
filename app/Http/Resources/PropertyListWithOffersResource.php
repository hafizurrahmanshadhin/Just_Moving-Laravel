<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class PropertyListWithOffersResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @param Request  $request
     * @return array
     */
    public function toArray($request) {
        $user = Auth::user();

        //! Get the first image from photo galleries as a string
        $propertyImage = $this->photoGalleries->first()->image ?? null;

        $propertyData = [
            'id'                 => $this->id,
            'user_id'            => $this->user_id,
            'property_type_name' => $this->propertyType->name,
            'property_name'      => $this->property_name,
            'property_location'  => $this->property_location,
            'bedroom'            => $this->bedroom,
            'bathroom'           => $this->bathroom,
            'property_size'      => $this->property_size,
            'offers_count'       => (string) $this->offers_count,
            'total_images'       => (string) $this->photoGalleries->count(),
            'property_image'     => $propertyImage,
        ];

        //* Include agency information if available through agentInformation
        $agentInformation = $this->user->agentInformation;
        if ($agentInformation) {
            $agency = $agentInformation->agency;
            if ($agency) {
                $propertyData['agency'] = [
                    'id'    => $agency->id,
                    'name'  => $agency->name,
                    'image' => $agency->avatar,
                ];
            }
        }
        return $propertyData;
    }
}
