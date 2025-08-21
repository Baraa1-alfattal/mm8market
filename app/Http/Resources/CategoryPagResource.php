<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\SubCategoryResource;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Support\Facades\App;

class CategoryPagResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */



    public function toArray($request)
    {
        $lang = $request->lang ? $request->lang  : 'en';
        $name = ($lang == 'en' ? $this->name : $this["name_$lang"]);
        $product_count = Product::where('category_id', $this->id)->count();
        if ($request->show_all_pro) {
            $products = Product::where('category_id', $this->id)->get();
        } else {
            $products = Product::where('category_id', $this->id)->paginate($request->limit);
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
        $subs = Subcategory::where('category_id', $this->id)->count();
        $paginatedProducts = $products->paginate(6); 
        return [
            'id' => $this->id,
            'name' => $name == null ? '' : $name,
            'slug' => $this->slug,
            'photo' => asset('/assets/images/categories/' . $this->photo),
            'is_featured' => $this->is_featured,
            'subs' => SubCategoryResource::collection($this->subs),
             'data' => ProductResource::collection($paginatedProducts)->response()->getData(true),
            'product_count' => $product_count,
            'subs_count' => $subs,
            'has_attributes' => count($this->attributes) ? true : false,
        ];
        return parent::toArray($request);
    }

    function fetchAttr($attributes)
    {
        $data = array();
        if (!empty($attributes)) {
            foreach ($attributes as $key => $attr) {
                if (!empty($attr->attribute_options)) {
                    $values = array();
                    foreach ($attr->attribute_options as $key => $option) {
                        array_push($values, array(
                            'id' => $option->id,
                            'attributable_id' => $option->attribute_id,
                            'name' => $option->name,
                        ));
                    }
                }
                array_push($data, array(
                    'option' =>
                    [
                        'id' => $attr->id,
                        'attributable_id' => $attr->attributable_id,
                        'name' => $attr->name,
                        'input_name' => $attr->input_name,
                    ],
                    'values' => $values,
                ));
            }
        }
        return $data;
    }
}
