<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Childcategory;
use App\Models\Product;
use Illuminate\Support\Facades\App;

class ChildCategoryResource extends JsonResource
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

            $products = Product::where('childcategory_id', $this->id)->get();
        } else {
            $products = Product::where('childcategory_id', $this->id)->paginate($request->limit);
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
        $products_count = Product::where('childcategory_id', $this->id)->count();
        return [
            'id' => $this->id,
            'subcategory_id' => $this->subcategory_id,
            'name' =>  $name,
            'slug' => $this->slug,
            'photo' => asset('/assets/images/childcategories/' . $this->photo),
            'status' => $this->status,
            'products_count' => $products_count,
            'product' => ProductResource::collection($products)->response()->getData(true),
            'has_attributes' => count($this->attributes) ? true : false,
            // 'attributes' => $this->fetchAttr($this->attributes) == null ? array() : $this->fetchAttr($this->attributes),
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
