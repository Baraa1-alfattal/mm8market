<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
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
            'category_id' => $this->category_id,
            'title' => $request->lang_id == 2 ? ($this->title_ar == null ? $this->title : $this->title_ar) : $this->title,
            'details' => $request->lang_id == 2 ? ($this->details_ar == null ? $this->details : $this->details_ar) : $this->details,
            'photo' => asset('/assets/images/blogs/' . $this->photo),
            'source' => $this->source,
            'views' => $this->views,
            'status' => $this->status,
            'meta_tag' => $this->meta_tag,
            'meta_description' => $this->meta_description,
            'tags' => $this->tags,
            'created_at' => $this->created_at,
            'category' => $this->category,
        ];
        return parent::toArray($request);
    }

}
