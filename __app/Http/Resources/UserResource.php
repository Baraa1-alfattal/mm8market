<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'photo' => $this->photo == null ? '' : asset('/assets/images/users/' . $this->photo),
            'city' => $this->city == null ? '' : $this->city,
            'country' => $this->country == null ? '' : $this->country,
            'address' => $this->address == null ? '' : $this->address,
            'phone' => $this->phone == null ? '' : $this->phone,
            'fax' => $this->fax == null ? '' : $this->fax,
            'email' => $this->email == null ? '' : $this->email,
            'orders' => OrderResource::collection($this->orders),
        ];
        return parent::toArray($request);
    }

}
