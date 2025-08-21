<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Childcategory;
use App\Models\Product;
use Illuminate\Support\Facades\App;

class ChildSubCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */

    public function toArray($request)
    {
        $lang = $request->lang ? $request->lang  : 'en';
        $name = ($lang == 'en' ? $this->name : $this["name_$lang"]);
        return [
            'id' => $this->id,
            'subcategory_id' => $this->subcategory_id,
            'name' => $name == null ? '' : $name,
            'slug' => $this->slug,
            'status' => $this->status,
            'products_count' => count($this->products),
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
