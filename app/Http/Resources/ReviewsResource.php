<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewsResource extends JsonResource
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
            'name' => $this->user->name,
            'photo' => $this->user->photo ? asset('assets/images/users/' . $this->user->photo) : asset('assets/images/noimage.png'),
            'date' => Carbon::createFromFormat('Y-m-d H:i:s', $this->review_date)->diffForHumans(),
            'rate' => ($this->rating * 20) . '%',
            'review' => $this->review
        ];
        return parent::toArray($request);
    }

}
