<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class VendorCollection extends ResourceCollection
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
           'vendors' => VendorResource::collection($this->collection),
           'total' => $this->collection->count(), // Count the items in the collection
           'count' => $this->collection->count(), // Same as 'total' since there's no pagination
           'per_page' => null, // No pagination, so per_page is not applicable
           'currentPage' => null, // No pagination, so current page is not applicable
           'lastPage' => null, // No pagination, so last page is not applicable
       ];
    }

}
