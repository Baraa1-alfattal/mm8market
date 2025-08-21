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

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */

    public function toArray($request)
    {

        $curr = Currency::get_currency(4);
        // $lang = $request->lang;
        $lang = $request->lang ? $request->lang  : 'en';
        $sign = $request->currency_id ? Currency::where("id", $request->currency_id)->first() : Currency::where("is_default", 1)->first();
        $temp = $this->fetchAttr($this->id, $request);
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
        
        return [
            'id' => $this->id,
            'stock_alert' => $this->stock_alert,
            'sku' => $this->sku == null ? '' : $this->sku,
            'name' => $lang == 'en' ? $this->name : $this["name_$lang"],
            'details' => $lang == 'en' ? $this->details : $this["details$lang"],
            'text' => $lang == 'en' ? $this->details : $this["details_$lang"],
            // 'weight' => $this->weight ? $this->weight . ($this->measure ? " " . $this->measure : "") : '',
            'categoryName' => $this->category->name,
            'subcategory_id' =>  $this->subcategory_id,
            'childcategory_id' =>   $this->childcategory_id,
            'coming_soon' => $this->stock == null ? true : false,
            'is_top' => $this->top == 0 ? false : true,
            'is_latest' => $this->latest == 0 ? false : true,
            'is_featured' => $this->featured == 0 ? false : true,
            'is_Fav' => count($userProduct) > 0 ? true : false,
            'is_discount' => $this->is_discount ?? 0,
            'discount_date' => $this->discount_date ?? '',
            'deposit_date' => $this->deposit_date ?? null,
            'deposit_price' => $this->deposit_price ?? null,
            'deposit_message' => $this->deposit_message ?? '',
            // 'product_with_check' => $this->product_with_check ?? null,
            'status_deposite' => $this->status_deposite ?? null,
            'qty_in_cart' => $userCartProduct,
             'attributes' => optional($temp)["attributes"],
             'attributes_price' => optional($temp)["price_options"],
            'photo' => asset('/assets/images/products/' . $this->photo),
            'price' => round($this->price * $sign->value, 2),
            'previous_price' => round($this->previous_price * $sign->value, 2),
            'percent_discount' => round((float)$this->percent_discount),
            "has_attributes" => count(optional($temp)["attributes"]) > 0,
            'curr' => $curr,
            'averageRating' => $averageRating,
            'ratings' => $ratings ? $ratings : [],
            
        ];
    }

function fetchAttr($product_id, $request)
{
    // Fetch the main attributes for the product
    $attributes = ProductMainAttribute::where("product_id", $product_id)->with("attribute")->get();
  
    $data = array();
    $priceOptions = [];

    if (!empty($attributes)) {
        foreach ($attributes as $attribute) {
            // Fetch all product attribute options
            $options = ProductAttribute::where("product_id", $product_id)->where('is_default', 1)->get();
            $optionsIds = [];
            $defaultIds = [];
            $priceOptions = [];

            foreach ($options as $item) {
                $temp = json_decode($item->attribute);
                $tempOptions = [];
                foreach ($temp as $item1) {
                    if ($item->is_default) {
                        $defaultIds[] = $item1->id;
                    }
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
           
            if ($attribute->attribute !== null) {
                if ($request->lang == "en") {
                    $attributeOptions = AttributeOption::where("attribute_id", $attribute->attribute->id)
                        ->whereIn("id", $optionsIds)
                        ->select(["id", "name"])
                        ->get();

                    // Filter options to include only default ones
                    $attributeOptions = $attributeOptions->filter(function ($item) use ($defaultIds) {
                        return in_array($item->id, $defaultIds);
                    });

                    $data[] = [
                        "id" => $attribute->id,
                        "name" => $attribute->attribute->name,
                        "options" => $attributeOptions->toArray(),
                    ];
                } else {
                    $attributeOptions = AttributeOption::where("attribute_id", $attribute->attribute->id)
                        ->whereIn("id", $optionsIds)
                        ->select(["id", "name_" . $request->lang . " as name"])
                        ->get();

                    // Filter options to include only default ones
                    $attributeOptions = $attributeOptions->filter(function ($item) use ($defaultIds) {
                        return in_array($item->id, $defaultIds);
                    });

                    $data[] = [
                        "id" => $attribute->id,
                        "name" => $attribute->attribute["name_" . $request->lang],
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
