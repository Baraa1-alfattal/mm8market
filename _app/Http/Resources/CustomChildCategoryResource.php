<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Childcategory;
use App\Http\Resources\ChildCategoryResource;
use Illuminate\Support\Facades\App;



class CustomChildCategoryResource extends ChildCategoryResource
{
    public function toArray($request)
    {  
        // print($request->lang);
        $lang = $request->lang ? $request->lang : 'en';
        
        $name = ($lang == 'en' ? $this->name : $this["name_$lang"]);

        return [
            'id' => $this->id,
            'subcategory_id' => $this->subcategory_id,
            'name' => $name ?? '',
            'slug' => $this->slug,
            'photo' => asset('/assets/images/childcategories/' . $this->photo),
            'status' => $this->status,
            'products_count' => count($this->products),
            'has_attributes' => count($this->attributes) > 0,
        ];
    }
}