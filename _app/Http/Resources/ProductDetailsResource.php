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
use Attribute;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB; 

class ProductDetailsResource extends JsonResource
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
        $curr = Currency::get_currency($request->currency_id);
        $name = ($lang == 'en' ? $this->name : $this["name_$lang"]);
        $temp = $this->fetchAttr($this->id, $request);
        $sign = $request->currency_id ? Currency::where("id", $request->currency_id)->first() : Currency::where("is_default", 1)->first();
        $galleries = $this->galleries;
        $tempArr = [];
        foreach ($galleries as $item) {
            $tempArr[] = asset('/assets/images/galleries/' . $item->photo);
        }
        $userProduct = [];
        if (auth('user_api')->user())
            $userProduct = Favourites::where('product_id', $this->id)->where('user_id', auth('user_api')->user()->id)->get();
        $userCartProduct = 0;
        if (auth('user_api')->user()){
            $cart = MyCart::where("user_id",auth('user_api')->user()->id)->first();
           $tempCartItems = CartItem::where('product_id', $this->id)
                ->when($cart, function ($query, $cart) {
                    $query->where('cart_id', $cart->id);
                })
                ->get();
            foreach($tempCartItems as $item){
                $userCartProduct += $item->quantity;
            }
        }
                $product = Product::where('id', $this->id)->first();
                $averageRating = Rating::where('product_id', $this->id)->avg('rating');
                $averageRating = intval($averageRating);
                $ratings = Rating::where('product_id', $this->id)
                    ->with(['user' => function ($query) {
                        $query->select('id', 'name', 'photo');
                    }])
                    ->get(['id', 'user_id', 'product_id', 'review', 'rating', 'review_date']);
        
                $ratings = $ratings->map(function ($rating) {
                    $rating->user_name = $rating->user->name;
                    $rating->user_photo = $rating->user->photo;
                    unset($rating->user);
                    return $rating;
                });


// $user = $this->user;
// return $user;
        // dd(optional($temp)["attributes"]);
        
         $taxs = DB::table('taxs')->first();
     $tax = $taxs ? ($lang == 'ar' && $taxs->taxs_ar ? $taxs->taxs_ar : ($lang == 'en' ? $taxs->taxs : null)) : null;
    $earn = $taxs ? ($lang == 'ar' && $taxs->earn_ar ? $taxs->earn_ar : ($lang == 'en' ? $taxs->earn : null)) : null;
        
        return [
            'id' => $this->id,
            'stock_alert' => $this->stock_alert,
            'sku' => $this->sku == null ? '' : $this->sku,
            'name' => ($lang == 'en' ? $this->name : $this["name_$lang"]),
            'details' => $request->lang == 'en' ? $this->details : $this["details_$lang"],
            // 'details' => $request->lang == 'en' ? $this->details : str_replace('<br>', '', $this["details_$lang"]),
            'slug' => $this->slug,
            'weight' => $this->weight ? $this->weight . ($this->measure ? " " . $this->measure : "") : 0,
             'category_id' => $this->category_id,
            'category_name' => $product->category->name,
            'subcategory_id' => $this->subcategory_id == null ? null : $this->subcategory_id,
            'subcategory_name' => $this->subcategory_id == null ? null : $product->subcategory->name,
            'childcategory_id' => $this->childcategory_id == null ? null : $this->childcategory_id,
            'childcategory_name' => $this->childcategory_id == null ? null : $product->childcategory->name,
               'deposit_price' =>$this->deposit_price ,
            'deposit_message' => $this->deposit_message,
            'deposit_date' => $this->deposit_date,
             'status_deposite' => $this->status_deposite == 1 
              ? 'not arrive' 
              : ($this->status_deposite == 2 
              ? 'arrive' 
              : 'normal'),
            'coming_soon' => $this->stock == null ? true : false,
            'qty_in_cart' => $userCartProduct,
            'galleries' => $tempArr,
            'is_top' => $this->top == 0 ? false : true,
            'is_latest' => $this->latest == 0 ? false : true,
            'is_featured' => $this->featured == 0 ? false : true,
            'is_Fav' => count($userProduct) > 0 ? true : false,
            'is_discount' => $this->discount ?? 0,
            'attributes' => optional($temp)["attributes"],
            'attributes_price' => optional($temp)["attributes"] ? optional($temp)["price_options"] : [],
            'photo' => asset('/assets/images/products/' . $this->photo),
            'price' => round($this->price * $sign->value, 2),
            'previous_price' => round($this->previous_price * $sign->value, 2),
            'percent_discount' => round((float)$this->percent_discount),
            "has_attributes" => count(optional($temp)["attributes"]) > 0,
            "curr" => $curr,
            "sign" => $sign,
            'averageRating' => $averageRating,
            'ratings' => $ratings ? $ratings : [],
            'shop_image' => $this->shop_image,
            'shopId' => $this->shopId,
             'tax' => $tax,
           'earn' => $earn,
        ];
        return parent::toArray($request);
    }

    function fetchAttr($product_id, $request)
    {
       

        $attributes = ProductMainAttribute::where("product_id", $product_id)->with("attribute")->get();
        $data = array();
        $priceOptions = [];
        // print($attributes);
        if (!empty($attributes)) {
            foreach ($attributes as $attribute) {
                $options = ProductAttribute::where("product_id", $product_id)->get();
                $optionsIds = [];
                $defaultIds = [];
                $priceOptions = [];
                // print($options);
                // print('////');
                
                foreach ($options as $item) {
                    $temp = json_decode($item->attribute);
                    
                    $tempOptions = [];
                    foreach ($temp as $item1) {
                        if ($item->is_default)
                            $defaultIds[] = $item1->id;
                        $tempOptions[] = $item1->id;
                        $optionsIds[] = $item1->id;
                    }
                    // print($item);
                    $priceOptions[] = [
                        "id" => $item->id,
                        "ids" => implode(",", $tempOptions),
                        "price" => $item->price,
                        "is_default" => $item->is_default ? true : false,
                        "qty" => $item->qty,

                    ];
                }
                
                // dd($attribute->attribute);
                
                if ($attribute->attribute !== null) 
                {if ($request->lang == "en") {
                    $attributeOptions = AttributeOption::where("attribute_id", $attribute->attribute->id)->whereIn("id", $optionsIds)->select([
                        "id", "name"
                    ])->get();
                    // print($optionsIds);
                    // print('//');
                    foreach ($attributeOptions as $item) {
                        $item->is_default = false;
                        if (in_array($item["id"], $defaultIds))
                            $item->is_default = true;
                    }
                    $data[] = [
                        "id" => $attribute->id,
                        "name" => $attribute->attribute->name,
                        "options" => $attributeOptions->toArray(),
                    ];
                } else {
                    $attributeOptions = AttributeOption::where("attribute_id", $attribute->attribute->id)->whereIn("id", $optionsIds)->select([
                        "id", "name_" . $request->lang . " as name"
                    ])->get();
                    foreach ($attributeOptions as $item) {
                        $item->is_default = false;
                        if (in_array($item["id"], $defaultIds))
                            $item->is_default = true;
                    }
                    $data[] = [
                        "id" => $attribute->id,
                        "name" => $attribute->attribute["name_" . $request->lang],
                        "options" => $attributeOptions->toArray(),
                    ];
                }
                    // print($attribute->attribute->id);
                }
                
            }
        }
        return [
            "attributes" => $data,
            "price_options" => $priceOptions
        ];
    }

    function _fetchAttr($product_id)
    {
        // dd('tas');

        $attributes = Product::findOrFail($product_id)->attributes;
        if (!empty($attributes)) {
            $attrArr = json_decode($attributes, true);
            if (!empty($attrArr)) {
                $data = array();
                foreach ($attrArr as $attrKey => $attrVal) {
                    if (array_key_exists("details_status", $attrVal) && $attrVal['details_status'] == 1) {
                        $values = array();
                        foreach ($attrVal['values'] as $optionKey => $optionVal) {
                            array_push($values, [
                                'value' => $optionVal, 'price' => $attrVal['prices'][$optionKey]
                            ]);
                        }
                        array_push($data, array(
                            'option' => ['name' => $attrKey],
                            'values' => $values,
                        ));
                    }
                }
                return $data;
            }
        }
    }
}
