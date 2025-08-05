<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ValuationResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array {
        return [
            'id'              => $this->id,
            'user_id'         => (string) $this->user->id,
            'name'            => $this->user->name,
            'profile_picture' => $this->user->avatar,
            'address'         => $this->user->address,
            'offered'         => $this->price_to,
        ];
    }
}
