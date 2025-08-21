<?php

namespace App\Http\Resources;

use App\Models\Product;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ProductGalleriesResource;
use App\Models\AttributeOption;
use App\Models\CartItem;
use App\Models\Currency;
use App\Models\Favourites;
use App\Models\MyCart;
use App\Models\ProductAttribute;
use App\Models\ProductMainAttribute;
use App\Models\User;
use Illuminate\Support\Facades\App;

class ProductsFilterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */

    public function toArray($request)
    {
        $curr = Currency::get_currency($request->currency_id);
        $lang = $request->lang;
        $name = ($lang == 'en' ? $this->name : $this["name_$lang"]);
        $text = ($lang == 'en' ? $this->details : $this["details_$lang"]);
        $sign = $request->currency_id ? Currency::where("id", $request->currency_id)->first() : Currency::where("is_default", 1)->first();
        $temp = $this->fetchAttr($this->id, $request);
        $userProduct = [];
        if (auth('user_api')->user())
            $userProduct = Favourites::where('product_id', $this->id)->where('user_id', auth('user_api')->user()->id)->get();
        $userCartProduct = 0;
        if (auth('user_api')->user()){
            $cart = MyCart::where("user_id",auth('user_api')->user()->id)->first();
            //$tempCartItems = CartItem::where('product_id', $this->id)->where('cart_id', $cart->id)->get();
             $tempCartItems = CartItem::where('product_id', $this->id)
                 ->when($cart, function ($query, $cart) {
                    $query->where('cart_id', $cart->id);
                })
             ->get();
            foreach($tempCartItems as $item){
                $userCartProduct += $item->quantity;
            }
        }
        
        return [
            'id' => $this->id,
            'stock_alert' => $this->stock_alert,
            'name' => $name == null ? '' : $name,
            'text' => $text == null ? '' : $text,
            'category_id' => $this->category_id,
            'subcategory_id' => $this->subcategory_id == null ? null : $this->subcategory_id,
            'childcategory_id' => $this->childcategory_id == null ? null : $this->childcategory_id,
            'photo' =>  $this->photo,
            'price' => round($this->price * $sign->value, 2),
            'previous_price' => round($this->previous_price * $sign->value, 2),
            'curr' => $curr,
            'weight' => $this->weight ? $this->weight . ($this->measure ? " " . $this->measure : "") : 0,
            'coming_soon' => $this->stock == null ? true : false,
            'is_top' => $this->top == 0 ? false : true,
            'is_latest' => $this->latest == 0 ? false : true,
            'is_featured' => $this->featured == 0 ? false : true,
            'is_Fav' => count($userProduct) > 0 ? true : false,
            'is_discount' => $this->discount,
            'qty_in_cart' => $userCartProduct,
            'attributes' => optional($temp)["attributes"],
             'attributes_price' => optional($temp)["price_options"],
            'percent_discount' => round((float)$this->percent_discount),
            'has_attributes' => count(optional($temp)["attributes"]) > 0
        ];
        //return parent::toArray($request);
    }

    // function fetchAttr($product_id, $request)
    // {
    //     $attributes = ProductMainAttribute::where("product_id", $product_id)->with("attribute")->get();
    //     $data = array();
    //     $priceOptions = [];
    //     if (!empty($attributes)) {
    //         foreach ($attributes as $attribute) {
    //             $options = ProductAttribute::where("product_id", $product_id)->get();
    //             $optionsIds = [];
    //             $defaultIds = [];
    //             $priceOptions = [];
    //             foreach ($options as $item) {
    //                 $temp = json_decode($item->attribute);
    //                 $tempOptions = [];
    //                 foreach ($temp as $item1) {
    //                     if ($item->is_default)
    //                         $defaultIds[] = $item1->id;
    //                     $tempOptions[] = $item1->id;
    //                     $optionsIds[] = $item1->id;
    //                 }
    //                 $priceOptions[] = [
    //                     "id" => $item->id,
    //                     "ids" => implode(",", $tempOptions),
    //                     "price" => $item->price,
    //                     "is_default" => $item->is_default ? true : false,
    //                 ];
    //             }
    //             if ($request->lang == "en") {
    //                 $attributeOptions = AttributeOption::where("attribute_id", $attribute->id)->whereIn("id", $optionsIds)->select([
    //                     "id", "name"
    //                 ])->get();
    //                 foreach ($attributeOptions as $item) {
    //                     $item->is_default = false;
    //                     if (in_array($item["id"], $defaultIds))
    //                         $item->is_default = true;
    //                 }
    //                 $data[] = [
    //                     "id" => $attribute->id,
    //                     "name" => $attribute->name,
    //                     "options" => $attributeOptions->toArray(),
    //                 ];
    //             } else {
    //                 $attributeOptions = AttributeOption::where("attribute_id", $attribute->attribute->id)->whereIn("id", $optionsIds)->select([
    //                     "id", "name_" . $request->lang . " as name"
    //                 ])->get();
    //                 foreach ($attributeOptions as $item) {
    //                     $item->is_default = false;
    //                     if (in_array($item["id"], $defaultIds))
    //                         $item->is_default = true;
    //                 }
    //                 $data[] = [
    //                     "id" => $attribute->id,
    //                     "name" => $attribute->attribute["name_" . $request->lang],
    //                     "options" => $attributeOptions->toArray(),
    //                 ];
    //             }
    //         }
    //     }
    //     return [
    //         "attributes" => $data,
    //         "price_options" => $priceOptions
    //     ];
    // }
    function fetchAttr($product_id, $request)
{
    $attributes = ProductMainAttribute::where("product_id", $product_id)->with("attribute")->get();
    $data = array();
    $priceOptions = [];

    if (!empty($attributes)) {
        foreach ($attributes as $attribute) {
            // Check if the attribute has a valid relationship with the "attribute" model
            if ($attribute->attribute) {
                $options = ProductAttribute::where("product_id", $product_id)->get();
                $optionsIds = [];
                $defaultIds = [];
                $priceOptions = [];

                foreach ($options as $item) {
                    $temp = json_decode($item->attribute);
                    $tempOptions = [];

                    foreach ($temp as $item1) {
                        if ($item->is_default)
                            $defaultIds[] = $item1->id;

                        $tempOptions[] = $item1->id;
                        $optionsIds[] = $item1->id;
                    }

                    $priceOptions[] = [
                        "id" => $item->id,
                        "ids" => implode(",", $tempOptions),
                        "price" => $item->price,
                        "is_default" => $item->is_default ? true : false,
                    ];
                }

                if ($request->lang == "en") {
                    $attributeOptions = AttributeOption::where("attribute_id", optional($attribute)->id)
                        ->whereIn("id", $optionsIds)
                        ->select(["id", "name"])
                        ->get();
                    
                    foreach ($attributeOptions as $item) {
                        $item->is_default = false;
                        if (in_array($item["id"], $defaultIds))
                            $item->is_default = true;
                    }

                    $data[] = [
                        "id" => $attribute->id,
                        "name" => optional($attribute)->name,
                        "options" => $attributeOptions->toArray(),
                    ];
                } else {
                    $attributeOptions = AttributeOption::where("attribute_id", optional($attribute->attribute)->id)
                        ->whereIn("id", $optionsIds)
                        ->select(["id", "name_" . $request->lang . " as name"])
                        ->get();
                    
                    foreach ($attributeOptions as $item) {
                        $item->is_default = false;
                        if (in_array($item["id"], $defaultIds))
                            $item->is_default = true;
                    }

                    $data[] = [
                        "id" => $attribute->id,
                        "name" => optional($attribute->attribute)->{"name_" . $request->lang},
                        "options" => $attributeOptions->toArray(),
                    ];
                }
            }
        }
    }

    return [
        "attributes" => $data,
        "price_options" => $priceOptions
    ];
}

}
