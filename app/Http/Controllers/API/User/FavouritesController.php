<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductGalleriesResource;
use App\Models\AttributeOption;
use App\Models\CartItem;
use App\Models\Currency;
use App\Models\Favourites;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductMainAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FavouritesController extends Controller
{

    function index(Request $request)
    {
        $user = auth('user_api')->user();
        $favourites = Favourites::where('user_id', $user->id)->get();
        $dd[] = array();
        $curr = Currency::get_currency($request->currency_id);

        if ($request->lang) {
            $lang = $request->lang;
        } else {
            $lang = 'en';
        }

        
        foreach ($favourites as $key =>  $pro) {

            $product = Product::where('id', $pro['product_id'])->first();
            // dd($pro['product_id']);
            $temp = $this->fetchAttr($product->id, $request);
            $name = ($lang == 'en' ? $product->name : $product["name_$lang"]);
            $text = ($lang == 'en' ? $product->details : $product["details_$lang"]);
            $dd[$key]['product_id'] = $product->id;
            $dd[$key]['product_name'] = $name == null ? '' : $name;
            //  $dd[$key]['attributes'] => $this->fetchAttr($product->id) == null ? array() : $this->fetchAttr($product->id),
            $dd[$key]['text'] =  $text == null ? '' : $text;
            $dd[$key]['photo']  = asset('/assets/images/products/' . $product->photo);
            $dd[$key]['price']     = $product->price;
            $dd[$key]['curr'] = $curr;
            $dd[$key]['is_top'] = $product->top == 0 ? false : true;
            $dd[$key]['is_latest'] = $product->latest == 0 ? false : true;
            $dd[$key]['is_featured'] = true;
            $dd[$key]['has_attributes'] = count(optional($temp)["attributes"]) > 0;
            $dd[$key]['previous_price'] = $product->previous_price;
            $dd[$key]['weight'] = $product->weight ? $product->weight . ($product->measure ? " " . $product->measure : "") : '';
            $dd[$key]['is_discount']  = $product->price < $product->previous_price ? true : false;
            $dd[$key]['qty_in_cart']  = CartItem::where('product_id', $product->id)->count();
            $dd[$key]['percent_discount'] = round((float)$product->percent_discount);
        }

        return response()->json(['favourites' => $dd]);
    }

    public function store(Request $request)
    {
        $rules = [
            'product_id' => 'required|integer',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        if (Favourites::where("user_id", auth('user_api')->user()->id)->where("product_id", $request->product_id)->get()->count() == 0) {
            $fav = new Favourites;
            $fav->user_id = auth('user_api')->user()->id;
            $fav->product_id = $request->product_id;
            $fav->save();
        }
        // $product = Product::where('id', $request->product_id)->first();
        // $product->update(['featured' => 1]);
        return response()->json(['success' => 'تمت الاضافة الى المفضلة بنجاح']);
    }

    public function delete($id)
    {
        $item = Favourites::where('product_id', $id)->where('user_id', auth('user_api')->user()->id)->first();
        if($item)
            $item->delete();
        return response()->json(['success' => 'تمت الازالة من المفضلة بنجاح']);
    }

    function fetchAttr($product_id, $request)
    {
        $attributes = ProductMainAttribute::where("product_id", $product_id)->with("attribute")->get();
        $data = array();
        $priceOptions = [];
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
                    ];
                }
                if ($request->lang == "en") {
                    $attributeOptions = AttributeOption::where("attribute_id", $attribute->attribute->id)->whereIn("id", $optionsIds)->select([
                        "id", "name"
                    ])->get();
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
            }
        }
        return [
            "attributes" => $data,
            "price_options" => $priceOptions
        ];
    }
}
