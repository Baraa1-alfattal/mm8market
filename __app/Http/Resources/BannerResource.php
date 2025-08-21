<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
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
            'photo' => asset('/assets/images/banners/' . $this->photo),
            'link' => $this->link,
            'type' => $this->type,
        ];
        return parent::toArray($request);
    }

}
