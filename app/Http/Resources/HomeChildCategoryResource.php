<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class HomeChildCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */

    public function toArray($request)
    {
        $lang = App::getLocale();
        return [
            'id' => $this->id,
            'subcategory_id' => $this->subcategory_id,
            'name' => ($lang == 'en' ? $this->name : $this["name_$lang"]),
            'slug' => $this->slug,
            'status' => $this->status,
            'has_attributes' => count($this->attributes) ? true : false,
        ];
        return parent::toArray($request);
    }

}
