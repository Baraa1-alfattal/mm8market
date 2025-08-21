<?php

namespace App\Http\Resources;

use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class MainCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */

    public function toArray($request)
    {
        $lang = $request->lang;
        $name =($lang == 'en' ? $this->name : $this["name_$lang"]);

        $product = Product::where('category_id',$this->id)->where('status',1)->count();
        $subs = Subcategory::where('category_id',$this->id)->where('status',1)->count();

        return [
            'id' => $this->id,
            'name' => $name == null ? '' : $name,
            'slug' => $this->slug,
            'photo' => asset('/assets/images/categories/' . $this->photo),
            'is_featured' => $this->is_featured,
            'product_count' => $product,
            'subs_count' => $subs,
            'has_attributes' => count($this->attributes) ? true : false,
        ];
        return parent::toArray($request);
    }

}
