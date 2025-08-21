<?php

namespace App\Http\Resources;

use App\Models\AttributeOption;
use App\Models\Currency;
use App\Models\MyCart;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\PaymentGateway;
use App\Models\PaymentStatus;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductMainAttribute;
use App\Models\User;
use App\Models\UserAddresses;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;


class MyOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */

    public function toArray($request)
    {
        $method_name = PaymentGateway::where('id', (int)$this->method)->first();
        $order = Order::where('id', $this->id)->first();
        $address = UserAddresses::where('id', $order['address_id'])->first();

        $curr = Currency::get_currency($request->currency_id);
        
       
            
        
            if ($this->cart) {
            try {
                $unserializedCart = unserialize(gzuncompress(utf8_decode($this->cart)));
                var_dump($unserializedCart);
                // Ensure $unserializedCart is an array before assigning it to $cart
                if (is_array($unserializedCart)) {
                    $cart = $unserializedCart;
                    
                } else {
                    // Handle the case where unserialization doesn't result in an array
                    Log::error('Unserialized data is not an array');
                    $cart = [];
                }
            } catch (\Throwable $e) {
                // Log or handle the unserialize error here
                Log::error('Unserialize error: ' . $e->getMessage());
                $cart = []; // Set a default value or handle the error as needed
            }
        }
    
        // ... (rest of your code remains unchanged)
    
        $total = 0;
        foreach ($cart as $item) {
            
            $item = (object)$item;
            $total += $item->quantity;
        }

        $lang = $request->lang;
        $order_lang = OrderStatus::where('id', $this->status)->first();
        $payment_lang = PaymentStatus::where('id', $this->payment_status)->first();
        $name = $text = '';
        if ($order_lang) {
            $name = ($lang == 'en' ? $order_lang->name : $order_lang["name_$lang"]);
            $text = ($lang == 'en' ? $order_lang->text : $order_lang["text_$lang"]);
        }
       
        $name_payment = ($lang == 'en' ? $payment_lang->name : $payment_lang["name_$lang"]);
        $text1_payment = ($lang == 'en' ? $payment_lang->text : $payment_lang["text_$lang"]);
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            // 'cart' =>  $this->fetchItem($this->cart, $request),
            // 'cart' =>  $this->fetchItem($cart,$request) ,
            'method' => $method_name ? $method_name->title : '',
            'totalQty' => (int)$this->totalQty,
            'Qty' =>  $total,
            'subamount' => $this->pay_amount,
            'total' => $this->pay_amount + $this->tax,
            'curr' => $curr,
            'payment_status' => $payment_lang->code,
            'payment_status_name' => $name_payment,
            'text_payment' => $text1_payment,
            'order_number' => $this->order_number,
            'status_name' => $name,
            'text' => $text,
            'color' => $this->color,
            'status' => $this->order_status,
            'canEdit' => $this->status == 1 ? true : false,
            'customer_city' => optional($address)->city,
            'customer_street' => optional($address)->street,
            'customer_zip' => optional($address)->postal_code,
            'customer_phone' => optional($address)->phone,
            'created_at' => date('Y-m-d H:i:s', strtotime($this->created_at)),
            'updated_at' => date('Y-m-d H:i:s', strtotime($this->updated_at)),
            'timestamp' => $this->timestamp,
            'timestamp_update' => $this->timestamp_update,
            'tax' => $this->tax,
        ];
    }

    function fetchItem($cart, $request)
    {
        if ($request->lang) {
            $lang = $request->lang;
        } else {
            $lang = 'en';
        }
        $cart = unserialize(gzuncompress(utf8_decode($cart)));
        $dd[] = array();

        foreach ($cart as $key => $pro) {
            $product = Product::where('id', $pro['product_id'])->first();
            $tempAttr = $this->fetchAttr($product->id, $request,$pro['attributes_price_id']);
            $selected_price_options = array_values(array_filter($tempAttr["price_options"], function ($value) use ($pro) {
                return $value["id"] == optional($pro)["attributes_price_id"];
            }))[0]["ids"];
            $attributes = [];
            foreach ($tempAttr["attributes"] as $item) {
                $item = (object) $item;
                $tempArr = explode(",", $selected_price_options);
                $tempOptions = [];
                foreach ($item->options as $item1) {
                    $item1 = (object) $item1;
                    $item1->selected = false;
                    if (in_array($item1->id, $tempArr))
                        $item1->selected = true;
                    $tempOptions[] = (array) $item1;
                }
                $item->options = $tempOptions;
                $attributes[] = (array) $item;
            }
            $dd[$key]['product_id'] = $pro['product_id'];
            $dd[$key]['quantity'] = $pro['quantity'];
            $name = ($lang == 'en' ? $product->name : $product["name_$lang"]);
            $text = ($lang == 'en' ? $product->details : $product["details_$lang"]);
            $dd[$key]['product_name'] = $name == null ? '' : $name;
            $dd[$key]['attributes'] = $attributes;
            $dd[$key]['price_options'] = $tempAttr["price_options"];
            $dd[$key]['selected_price_options'] = optional($pro)["attributes_price_id"];
            $dd[$key]['text'] =  $text == null ? '' : $text;
            $dd[$key]['photo']  = asset('/assets/images/products/' . $product->photo);
            $dd[$key]['price']     = $product->price;
            $dd[$key]['previous_price'] = $product->previous_price;
            $dd[$key]['weight'] = $product->weight ? $product->weight . ($product->measure ? " " . $product->measure : "") : '';
            $dd[$key]['is_discount']  = $product->price < $product->previous_price ? true : false;
            $dd[$key]['percent_discount'] = round((float)$product->percent_discount);
        }

        return $dd;
    }
    function fetchAttr($product_id, $request,$selectedPriceId)
    {
        $tempAttr = ProductMainAttribute::where("product_id", $product_id)->with("attribute")->get();
        $data = array();
        $priceOptions = [];
        if (!empty($tempAttr)) {
            foreach ($tempAttr as $attribute) {
                $options = ProductAttribute::where("product_id", $product_id)->get();
                if($selectedPriceId)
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
                        "is_default" => $item->is_default,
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
