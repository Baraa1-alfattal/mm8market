<?php

namespace App\Http\Resources;

use App\Models\Childcategory;
use App\Models\Product;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class HomeSubCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */

    public function toArray($request)
    {
        $lang = $request->lang;
        $name = ($lang == 'en' ? $this->name : $this["name_$lang"]);
        if ($request->show_all_pro) {
            $products = Product::where('subcategory_id', $this->id)->get();
        } else {
            $products = Product::where('subcategory_id', $this->id)->paginate($request->limit);
        }
        foreach ($products as $key => $pro) {


            if ($pro->previous_price > $pro->price) {
                $discount = true;
                $products[$key]['discount'] = $discount;
            } else {
                $discount = false;
                $products[$key]['discount'] = $discount;
            }
        }
        $childs = Childcategory::where('subcategory_id', $this->id)->get();
        $products_count = Product::where('subcategory_id', $this->id)->count();
        $childs_count = Childcategory::where('subcategory_id', $this->id)->count();
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'name' => $name == null ? '' : $name,
            'slug' => $this->slug,
            'status' => $this->status,
            'childs' => ChildSubCategoryResource::collection($childs),
            'product' => ProductResource::collection($products)->response()->getData(true),
            'products_count' => $products_count,
            'childs_count' => $childs_count,
            'has_attributes' => count($this->attributes) ? true : false,
        ];
        return parent::toArray($request);
    }
}
