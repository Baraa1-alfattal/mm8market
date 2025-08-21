<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Childcategory;
use App\Http\Resources\ChildCategoryResource;
use Illuminate\Support\Facades\App;

class SubCategoryResource extends JsonResource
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
        $childCategories = $this->childs->map(function ($child) use ($request) {
                return (new CustomChildCategoryResource($child))->toArray($request); // Pass $request
            });
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'name' => $name == null ? '' : $name,
            'slug' => $this->slug,
            // 'photo' => $this->photo ?? '',
            'photo' => asset('/assets/images/subcategories/' . $this->photo),
            'products_count' => count($this->products),
            'child_count' => count($this->childs),
            // 'child' => $this->childs,
             'child' => $childCategories ,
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
