<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class HomeCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */

    public function toArray($request)
    {
        $lang = App::getLocale();
        return [
            'id' => $this->id,
            'name' => ($lang == 'en' ? $this->name : $this["name_$lang"]),
            'slug' => $this->slug,
            'status' => $this->status,
            'photo' => asset('/assets/images/categories/' . $this->photo),
            'is_featured' => $this->is_featured,
            'image' => asset('/assets/images/categories/' . $this->image),
            'subs' => HomeSubCategoryResource::collection($this->subs),
            'has_attributes' => count($this->attributes) ? true : false,
        ];
        return parent::toArray($request);
    }

}
