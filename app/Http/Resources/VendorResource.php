<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VendorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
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
            'shop_name' => $this->shop_name == null ? '' : $this->shop_name,
            'shop_number' => $this->shop_number == null ? '' : $this->shop_number,
            'shop_address' => $this->shop_address == null ? '' : $this->shop_address,
            'reg_number' => $this->reg_number == null ? '' : $this->reg_number,
            'shop_message' => $this->shop_message == null ? '' : $this->shop_message,
            'shop_details' => $this->shop_details == null ? '' : $this->shop_details,
            'shipping_title' => $this->shipping->title ?? '',
            'shop_image' => $this->shop_image == null ? '' : asset('/assets/images/vendorbanner/' . $this->shop_image),
            
            //'products' => ProductResource::collection($this->products()),
             'products' => ProductResource::collection($this->products()->where('status',1)->paginate(6)),
        ];
        return parent::toArray($request);
    }

}
