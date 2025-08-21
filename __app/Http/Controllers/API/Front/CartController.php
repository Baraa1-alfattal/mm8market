<?php

namespace App\Http\Controllers\API\Front;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemsCartResource;
use App\Http\Resources\ProductGalleriesResource;
use App\Models\AttributeOption;
use App\Models\CartItem;
use App\Models\Currency;
use App\Models\Favourites;
use App\Models\Generalsetting;
use App\Models\MyCart;
use App\Models\Order;
use App\Models\PaymentGateway;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductMainAttribute;
use App\Models\User;
use App\Models\UserAddresses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CartController extends Controller
{
    function store(Request $request)
    {
        /* @var User $user */
        $user = auth('user_api')->user();
        DB::beginTransaction();
        try {
            $cart = MyCart::where("user_id", $user->id)->first();
            if ($cart) {
                CartItem::where("cart_id", $cart->id)->delete();
                 $cart->delete();
            }
            $cart = new MyCart;
            $cart->user_id = $user->id;
            $cart->address_id = $request->address_id;
            $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
            $cart->total = 0;
            $cart->save();
            $cart_total = 0;
            foreach ($request->items as $item) {
                $item = (object)$item;
                $products_count = CartItem::where('cart_id', $cart->id)->where('product_id', $item->product_id)->count();
                $product = Product::where('id', $item->product_id)->first();
                if ($products_count > 0) {
                    $cart_item = CartItem::where('cart_id', $cart->id)->where('product_id', $item->product_id)->increment('quantity', $item->quantity);
                    $cart_total += $product->price * $item->quantity;
                    //--- Lama - Add Attributes Price
                    if (optional($item)->attributes_price_id) {
                        $cart_item->attributes_price_id = $item->attributes_price_id;
                        $productAttributePrice = ProductAttribute::where("id", $item->attributes_price_id)->first();
                        $cart_item->price += $productAttributePrice->price;
                        $cart_total += $productAttributePrice->price * $item->quantity;
                    }
                    //-----------------------------//
                } else {
                    $cart_item = new CartItem;
                    $cart_item->cart_id = $cart->id;
                    $cart_item->product_id = $product->id;
                    $cart_item->quantity = $item->quantity;
                    $cart_item->price = $product->price;
                    $cart_total += $product->price * $item->quantity;
                    //--- Lama - Add Attributes Price
                    if (optional($item)->attributes_price_id) {
                        $cart_item->attributes_price_id = $item->attributes_price_id;
                        $productAttributePrice = ProductAttribute::where("id", $item->attributes_price_id)->first();
                        $cart_item->price += $productAttributePrice->price;
                        $cart_total += $productAttributePrice->price * $item->quantity;
                    }
                    //-----------------------------//
                }
                MyCart::where('id', $cart->id)->update(['total' => $cart_total]);
                $cart_item->save();
            }
            $cart->total = $cart_total;
            $date = new \DateTime($cart->created_at);
            $cart->timestamp = $date->getTimestamp();
            $date = new \DateTime($cart->updated_at);
            $cart->timestamp_update = $date->getTimestamp();
            $cart->save();
            $items = CartItem::where('cart_id', $cart->id)->get();
            
            DB::commit();

            return response()->json(array('success' => true, "cart_id" => $cart->id, 'msg' => 'Your cart added successfully.'));
        } catch (\Exception $exception) {
            DB::rollBack();
            return response()->json(array($exception->getMessage()));
        }
        DB::commit();

        return response()->json(array('success' => true, "cart_id" => $cart->id, 'msg' => 'Your cart added successfully.'));
    }

    public function update(Request $request)
    {
        $user = auth('user_api')->user();
        $cart = MyCart::where('user_id', auth('user_api')->user()->id)->first();
        $cart_id = $cart->id;
        DB::beginTransaction();
        try {
            $cart->user_id = $user->id;
            $cart->address_id = $cart->address_id;
            $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
            $cart->total = 0;
            $cart->save();

            $cart_total = 0;
            $cart_items = CartItem::where('cart_id', $cart_id)->get();
            foreach ($cart_items as $items) {
                $items->delete();
            }
            foreach ($request->items as $item) {
                $item = (object)$item;
                $cart_item = new CartItem;
                $cart_item->cart_id = $cart_id;
                $product = Product::where('id', $item->product_id)->first();
                $cart_item->product_id = $product->id;
                $cart_item->quantity = $item->quantity;
                $cart_item->price = $product->price;
                $cart_total += $product->price * $item->quantity;
                //--- Lama - Add Attributes Price
                if (optional($item)->attributes_price_id) {
                    $cart_item->attributes_price_id = $item->attributes_price_id;
                    $productAttributePrice = ProductAttribute::where("id", $item->attributes_price_id)->first();
                    $cart_item->price += $productAttributePrice->price;
                    $cart_total += $productAttributePrice->price * $item->quantity;
                }
                //-----------------------------//
                MyCart::where('id', $cart_id)->update(['total' => $cart_total]);
                $cart_item->save();
            }

            $cart->total = $cart_total;
            $cart->save();

            $date = new \DateTime($cart->updated_at);
            $cart->timestamp_update = $date->getTimestamp();

            $cart->save();
        } catch (\Exception $exception) {
            DB::rollBack();
            return response()->json(array($exception->getMessage()));
        }
        DB::commit();
        $items = CartItem::where('cart_id', $cart_id)->get();

        return response()->json(array('success' => true, 'msg' => 'Your cart updated successfully.'));
    }

    public function delete($id)
    {

        $cart = MyCart::where('user_id', auth('user_api')->user()->id)->first();
        $cart_id = $cart->id;
        if (!$cart) {
            return response()->json(array('هذه السلة غير موجودة'));
        }
        // $cart->delete();
        CartItem::where('id', $id)->delete();
        // foreach ($cart_items as $items) {
        //     $items->delete();
        // }
        return response()->json(array("success" => true, "msg" => 'تم الحذف بنجاح'));
    }


    public function summaryCart()
    {
        $cart = MyCart::where('user_id', auth('user_api')->user()->id)->orderBy('id', 'desc')->take(1)->first();
        $items_count = CartItem::where('cart_id', $cart->id)->count();
        $address = UserAddresses::where('id', $cart->address_id)->first();
        $gs = Generalsetting::findOrFail(1);
        $tax =  $gs->tax;
        $subtotal = (float)$cart->total;
        $total = $cart->total + $tax;
        $curr = Currency::get_currency($cart->currency);
        if (!$address)
            return response()->json(array('items_count' => $items_count, 'address' => null, 'tax' => $tax, 'subtotal' => $subtotal, 'total' => $total, 'curr' => $curr));

        if ($address['isValidAddress'] == 0) {
            $address['isValidAddress'] = false;
        } else {
            $address['isValidAddress'] = true;
        }

        return response()->json(array('items_count' => $items_count, 'address' => $address, 'tax' => $tax, 'subtotal' => $subtotal, 'total' => $total, 'curr' => $curr));
    }
    public function getMyCart(Request $request)
    {
        $cart = MyCart::where('user_id', auth('user_api')->user()->id)->orderBy('id', 'desc')->take(1)->first();
        if (!$cart)
            return response()->json(["success" => true, 'items' => [], 'total' => 0]);

        $items = CartItem::where('cart_id', $cart->id)->get();
        $dd[] = array();
        $curr = Currency::get_currency($request->currency_id);

        if ($request->lang) {
            $lang = $request->lang;
        } else {
            $lang = 'en';
        }

        $sign = $request->currency_id ? Currency::where("id", $request->currency_id)->first() : Currency::where("is_default", 1)->first();
        foreach ($items as $key =>  $pro) {
            $product = Product::where('id', $pro['product_id'])->first();
            $userProduct = Favourites::where('product_id', $pro['product_id'])->where('user_id', auth('user_api')->user()->id)->get();

            $dd[$key]['cart_item_id'] = $pro->id;
            $dd[$key]['product_id'] = $product->id;
            $name = ($lang == 'en' ? $product->name : $product["name_$lang"]);
            $text = ($lang == 'en' ? $product->details : $product["details_$lang"]);
            $dd[$key]['product_name'] = $name == null ? '' : $name;
            $dd[$key]['text'] =  $text == null ? '' : $text;
            $dd[$key]['photo']  = asset('/assets/images/products/' . $product->photo);
            // $dd[$key]['price']     = $product->price;
            // $dd[$key]['previous_price'] = $product->previous_price;
            $dd[$key]['price']     = round($product->price * $sign->value, 2);
            $dd[$key]['previous_price'] = round($product->price * $sign->value, 2);
            $dd[$key]['curr'] = $curr;
            $dd[$key]['is_top'] = $product->top == 0 ? false : true;
            $dd[$key]['is_latest'] = $product->latest == 0 ? false : true;
            $dd[$key]['is_featured'] = $product->is_featured == 0 ? false : true;
            $dd[$key]['is_Fav'] = count($userProduct) > 0 ? true : false;
            $dd[$key]['weight'] = $product->weight ? $product->weight . ($product->measure ? " " . $product->measure : "") : '';
            $dd[$key]['is_discount']  = $product->price < $product->previous_price ? true : false;
            $dd[$key]['qty_in_cart']  = $pro['quantity'];
            $temp = [];
            if (optional($pro)['attributes_price_id']) {
                $dd[$key]['attributes_price_id']  = $pro['attributes_price_id'];
                $temp = $this->getProductAttributes($pro['product_id'], $request, $pro['attributes_price_id']);
                $dd[$key]['has_attributes'] = count($temp["attributes"]) > 0;
                $dd[$key]['attributes'] = $temp["attributes"];
                $dd[$key]['price_options'] = $temp["price_options"];
            }

            // $dd[$key]['has_attributes'] = count($temp["attributes"]) > 0;
            // $dd[$key]['attributes'] = $temp["attributes"];
            // $dd[$key]['price_options'] = $temp["price_options"];
            $dd[$key]['percent_discount'] = $product->percent_discount;
        }
        if (count($items) == 0)
            return response()->json(['items' => $dd, 'total' => 0, 'curr' => $curr, "id" => $cart->id]);
        return response()->json(['items' => $dd, 'total' => $cart->total, 'curr' => $curr, "id" => $cart->id]);
    }

    public function paymentMethod(Request $request)
    {
        if ($request->lang == "en")
            $payment_methods = PaymentGateway::select('id', 'subtitle', 'title')->get();
        else
            $payment_methods = PaymentGateway::select('id', 'subtitle_' . $request->lang, 'title_' . $request->lang)->get();
            
        return response()->json(array('payment_methods' => $payment_methods));
    }

    private function getProductAttributes($product_id, $request, $selectedPriceId = null)
    {
        //-------------------------//
        $attributes = ProductMainAttribute::where("product_id", $product_id)->with("attribute")->get();
        $data = array();
        $priceOptions = [];
        if (!empty($attributes)) {
            foreach ($attributes as $attribute) {
                $options = ProductAttribute::where("product_id", $product_id)->get();
                if ($selectedPriceId)
                    $options = ProductAttribute::where("id", $selectedPriceId)->get();
                $optionsIds = [];
                $defaultIds = [];
                $priceOptions = [];
                $selectedAttributes = [];
                foreach ($options as $item) {
                    $temp = json_decode($item->attribute);
                    $tempOptions = [];
                    foreach ($temp as $item1) {
                        if ($item->is_default)
                            $defaultIds[] = $item1->id;
                        $tempOptions[] = $item1->id;
                        $optionsIds[] = $item1->id;
                        if ($selectedPriceId == $item->id)
                            $selectedAttributes[] = $item1->id;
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
                    $attributeOptionsArr = [];
                    foreach ($attributeOptions as $item) {
                        $item->is_default = false;
                        if (in_array($item["id"], $defaultIds))
                            $item->is_default = true;
                        if (in_array($item["id"], $selectedAttributes))
                            $attributeOptionsArr[] = $item->toArray();
                    }
                    $data[] = [
                        "id" => $attribute->id,
                        "name" => $attribute->attribute["name_" . $request->lang],
                        "options" => $attributeOptionsArr,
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
