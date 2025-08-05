<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FirebaseTokenResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request) {
        return [
            'id'        => $this->id,
            'user_id'   => $this->user_id,
            'token'     => $this->token,
            'device_id' => $this->device_id,
        ];
    }
}
