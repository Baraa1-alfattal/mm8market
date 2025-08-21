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

class ProductDetailsNewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */

     public function toArray($request)
    {
        $lang = $request->input('lang', 'en'); // Default to 'en' if not provided

        // Fetch currency details
        $curr = Currency::get_currency($request->currency_id);
        $sign = Currency::find($request->currency_id) ?: Currency::where('is_default', 1)->first();
        
        // Fetch product details
        $product = $this;
        $name = $lang === 'en' ? $product->name_en ?? $product->name : $product->name_ar ?? $product->name;
        $details = $lang === 'en' ? $product->details_en ?? $product->details : $product->details_ar ?? $product->details;
        
        // Fetch attributes
        $attributes = $this->fetchAttr($this->id, $request);

        // Fetch gallery images
        $galleries = $this->galleries->map(fn($item) => asset('/assets/images/galleries/' . $item->photo))->toArray();

        // Fetch user-related data
        $userProduct = auth('user_api')->user() ? Favourites::where('product_id', $this->id)->where('user_id', auth('user_api')->user()->id)->exists() : false;
        $userCartProduct = auth('user_api')->user() ? MyCart::where('user_id', auth('user_api')->user()->id)->first()->cartItems()->where('product_id', $this->id)->sum('quantity') : 0;

        // Fetch ratings
        $averageRating = Rating::where('product_id', $this->id)->avg('rating');
        $averageRating = intval($averageRating);
        $ratings = Rating::where('product_id', $this->id)->with('user:id,name,photo')->get(['id', 'user_id', 'product_id', 'review', 'rating', 'review_date'])->map(function ($rating) {
            $rating->user_name = $rating->user->name;
            $rating->user_photo = $rating->user->photo;
            unset($rating->user);
            return $rating;
        });

        // Fetch tax and earnings
        $taxs = DB::table('taxs')->first();
        $tax = $taxs ? ($lang === 'ar' && $taxs->taxs_ar ? $taxs->taxs_ar : ($lang === 'en' ? $taxs->taxs : null)) : null;
        $earn = $taxs ? ($lang === 'ar' && $taxs->earn_ar ? $taxs->earn_ar : ($lang === 'en' ? $taxs->earn : null)) : null;

        return [
            'id' => $this->id,
            'sku' => $this->sku ?? '',
            'name' => $name,
            'details' => $details,
            'slug' => $this->slug,
            'weight' => $this->weight ? $this->weight . ($this->measure ? " " . $this->measure : "") : 0,
            'category_id' => $this->category_id,
            'category_name' => $this->category->name ?? null,
            'subcategory_id' => $this->subcategory_id,
            'subcategory_name' => $this->subcategory->name ?? null,
            'childcategory_id' => $this->childcategory_id,
            'childcategory_name' => $this->childcategory->name ?? null,
            'deposit_price' => $this->deposit_price,
            'deposit_message' => $this->deposit_message,
            'deposit_date' => $this->deposit_date,
            'status_deposite' => $this->status_deposite == 1 ? 'not arrive' : ($this->status_deposite == 2 ? 'arrive' : 'normal'),
            'coming_soon' => $this->stock === null,
            'stock_alert' => $this->stock_alert,
            'qty_in_cart' => $userCartProduct,
            'galleries' => $galleries,
            'is_top' => (bool)$this->top,
            'is_latest' => (bool)$this->latest,
            'is_featured' => (bool)$this->featured,
            'is_Fav' => $userProduct,
            'is_discount' => $this->discount ?? 0,
            'attributes' => $attributes['attributes'],
            'attributes_price' => $attributes['price_options'],
            'photo' => asset('/assets/images/products/' . $this->photo),
            'price' => round($this->price * $sign->value, 2),
            'previous_price' => round($this->previous_price * $sign->value, 2),
            'percent_discount' => round((float)$this->percent_discount),
            'has_attributes' => !empty($attributes['attributes']),
            'curr' => $curr,
            'sign' => $sign,
            'averageRating' => $averageRating,
            'ratings' => $ratings,
            'shop_image' => $this->shop_image,
            'shopId' => $this->shopId,
            'tax' => $tax,
            'earn' => $earn,
        ];
    }
    


   function fetchAttr($product_id, $request)
{
    $attributes = ProductMainAttribute::where("product_id", $product_id)->with("attribute")->get();
    $data = [];
    $priceOptions = [];
    $request->lang = 'en';
    //  dd($attributes);
    if (!empty($attributes)) {
        foreach ($attributes as $attribute) {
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
                    "qty" => $item->qty,
                ];
            }
            $request->lang == 'en';
            if ($attribute->attribute !== null) {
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
    }

    return [
        "attributes" => $data,
        "price_options" => $priceOptions
    ];
}


    function _fetchAttr($product_id)
{
    $attributes = Product::findOrFail($product_id)->attributes;
    if (!empty($attributes)) {
        $attrArr = json_decode($attributes, true);
        if (!empty($attrArr)) {
            $data = [];
            foreach ($attrArr as $attrKey => $attrVal) {
                if (array_key_exists("details_status", $attrVal) && $attrVal['details_status'] == 1) {
                    $values = [];
                    foreach ($attrVal['values'] as $optionKey => $optionVal) {
                        array_push($values, [
                            'value' => $optionVal, 'price' => $attrVal['prices'][$optionKey]
                        ]);
                    }
                    array_push($data, [
                        'option' => ['name' => $attrKey],
                        'values' => $values,
                    ]);
                }
            }
            return $data;
        }
    }
}

}
