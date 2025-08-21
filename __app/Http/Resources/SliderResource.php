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
        ];
        return parent::toArray($request);
    }

}
