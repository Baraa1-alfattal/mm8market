<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SliderResource extends JsonResource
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
            'subtitle_text' => $this->subtitle_text,
            'subtitle_size' => $this->subtitle_size,
            'subtitle_color' => $this->subtitle_color,
            'subtitle_anime' => $this->subtitle_anime,
            'title_text' => $this->title_text,
            'title_size' => $this->title_size,
            'title_color' => $this->title_color,
            'title_anime' => $this->title_anime,
            'details_text' => $this->details_text,
            'details_size' => $this->details_size,
            'details_color' => $this->details_color,
            'details_anime' => $this->details_anime,
            'photo' => asset('/assets/images/sliders/' . $this->photo),
            'position' => $this->position,
            'link' => $this->link,
            'link_type' => $this->link_type,
            'product_id' => $this->product_id,
            'category_id' => $this->category_id,
            'subcategory' => $this->subcategory,
            'childcategory' => $this->childcategory,
            'category_name' => $this->category_name,
            'subcategory_name' => $this->subcategory_name,
            'childcategory_name' => $this->childcategory_name,
        ];
        return parent::toArray($request);
    }

}
