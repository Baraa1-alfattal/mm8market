<?php

namespace App\Http\Controllers\API\Front;

use App\Classes\GeniusMailer;
use App\Helpers\AppHelper as Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\MyOrderResource;
use App\Http\Resources\OrderResource;
use App\Models\Currency;
use App\Models\Generalsetting;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\OrderTrack;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\UserAddresses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{

    public function summaryBeforeOrder(Request $request)
    {
        $rules = [
            'method_id' => 'required|integer',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        $user = auth('user_api')->user();
        //---------------------------------------//
        $total = 0;
        foreach ($request->items as $item) {
            $item = (object) $item;
            $product = Product::where('id', $item->product_id)->first();
            $total += $product->price * $item->quantity;
            //--- Lama - Add Attributes Price
            if (optional($item)->attributes_price_id) {
                $productAttributePrice = ProductAttribute::where("id", $item->attributes_price_id)->first();
                $total += $productAttributePrice->price * $item->quantity;
            }
            //-----------------------------//

        }
        //---------------------------------------//
        $items_count = count($request->items);
        $address = UserAddresses::where('id', $request->address_id)->first();
        $curr = Currency::get_currency($request->currency_id);
        $gs = Generalsetting::findOrFail(1);
        $tax =  $gs->tax;

        $subtotal = (float) $total;
        $total = $total + $tax;

        return response()->json(array(
            'items_count' => $items_count,
            'address' => $address,
            'tax' => $tax,
            'subtotal' => $subtotal,
            'total' => $total,
            'curr' => $curr
        ));
    }

    public function checkoutOrder(Request $request)
    {

        $rules = [
            'method_id' => 'required|integer',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        $user = auth('user_api')->user();
        $gs = Generalsetting::findOrFail(1);
        //---------------------------------------//
        $total = 0;
        foreach ($request->items as $item) {
            $item = (object) $item;
            $product = Product::where('id', $item->product_id)->first();
            $total += $product->price * $item->quantity;
            //--- Lama - Add Attributes Price
            if (optional($item)->attributes_price_id) {
                $productAttributePrice = ProductAttribute::where("id", $item->attributes_price_id)->first();
                $total += $productAttributePrice->price * $item->quantity;
            }
            //-----------------------------//

        }
        //---------------------------------------//
        $items_count = count($request->items);

        $curr_value = Currency::get_currency_for_checkout($request->currency_id);
        $curr_sign = Currency::get_currency_sign_for_checkout($request->currency_id);

        $order = new Order;
        $order['user_id'] = $user->id;
        $order['address_id'] = $request->address_id;
        $order['cart'] = utf8_encode(bzcompress(serialize($request->items), 9));
        $order['totalQty'] = $items_count;
        $order['pay_amount'] = round($total * $curr_value, 2);
        $order['method'] = $request->method_id;
        $order['shipping'] = $request->shipping ? $request->shipping : 0;
        $order['pickup_location'] = $request->pickup_location ? $request->pickup_location : 0;
        $order['customer_email'] = $request->email ? $request->email : 0;
        $order['customer_name'] = $request->name ? $request->name : 0;
        $order['shipping_cost'] = $request->shipping_cost ? $request->shipping_cost : 0;
        $order['packing_cost'] = $request->packing_cost ? $request->packing_cost : 0;
        $order['tax'] = $gs->tax ? $gs->tax : 0;
        $order['customer_phone'] = $request->phone ? $request->phone : 0;
        $order['order_number'] = Str::random(10);
        $order['customer_address'] = '';
        $order['customer_country'] = '';
        $order['customer_city'] = '';
        $order['customer_zip'] = '';
        $order['shipping_email'] = $request->shipping_email ? $request->shipping_email : 0;
        $order['shipping_name'] = $request->shipping_name ? $request->shipping_name : 0;
        $order['shipping_phone'] = 0;
        $order['shipping_address'] = 0;
        $order['shipping_country'] = '';
        $order['shipping_city'] = '';
        $order['shipping_zip'] = '';
        $order['order_note'] = '';
        $order['coupon_code'] = '';
        $order['coupon_discount'] = '';
        $order['dp'] = $request->dp ? $request->dp : 0;
        $order['payment_status'] = 1;
        $order['currency_sign'] = $curr_sign;
        $order['currency_value'] = $curr_value;
        $order['vendor_shipping_id'] = $request->vendor_shipping_id ? $request->vendor_shipping_id : 0;
        $order['vendor_packing_id'] = $request->vendor_packing_id ? $request->vendor_packing_id : 0;
        $date = new \DateTime($order['created_at']);
        $order['timestamp'] = $date->getTimestamp();
        $date1 = new \DateTime($order['updated_at']);
        $order['timestamp_update'] = $date1->getTimestamp();


        $order['status'] = 1;
        if (!$request->lang) {
            $request->lang = 'en';
        }
        if ($request->lang == 'en') {
            $status_order = OrderStatus::where('id', 1)->first();
            if ($status_order) {
                $order['order_status'] = $status_order->code;
                $order['status_name'] = $status_order->code;
                $order['text'] = $status_order->text;
                $order['color'] = $status_order->color;   
            }
        } elseif ($request->lang == 'ar') {
            $status_order = OrderStatus::where('id', 1)->first();
            if ($status_order) {
                $order['order_status'] = $status_order->code;
                $order['status_name'] = $status_order->code;
                $order['text'] = $status_order->text_ar;
                $order['color'] = $status_order->color;
            }
        } elseif ($request->lang == 'fr') {
            $status_order = OrderStatus::where('id', 1)->first();
            if ($status_order) {
                $order['order_status'] = $status_order->code;
                $order['status_name'] = $status_order->code;
                $order['text'] = $status_order->text_fr;
                $order['color'] = $status_order->color;
            }
        } elseif ($request->lang == 'ch') {
            $status_order = OrderStatus::where('id', 1)->first();
            if ($status_order) {
                $order['order_status'] = $status_order->code;
                $order['status_name'] = $status_order->code;
                $order['text'] = $status_order->text_ch;
                $order['color'] = $status_order->color;
            }
        } elseif ($request->lang == 'tr') {
            $status_order = OrderStatus::where('id', 1)->first();
            if ($status_order) {
                $order['order_status'] = $status_order->code;
                $order['status_name'] = $status_order->code;
                $order['text'] = $status_order->text_tr;
                $order['color'] = $status_order->color;
            }
        }
        $order->save();

        $track = new OrderTrack;
        $track->title = 'Pending';
        $track->text = 'You have successfully placed your order.';
        $track->order_id = $order->id;
        $track->save();

        return response()->json(array('success' => true, 'order_id' => $order->id, 'order_number' => $order->order_number, 'msg' => 'Your order has been added successfully!'));
    }

    public function getMyOrders()
    {
        $data = Order::where('user_id', auth('user_api')->user()->id)->orderBy('created_at', 'desc')->get();
        return OrderResource::collection($data);
    }

    public function getOrderById($id)
    {
        $data = Order::where('id', $id)->get();
        return MyOrderResource::collection($data);
    }

    public function updateOrder(Request $request, $id)
    {

        $rules = [
            'method_id' => 'required|integer',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        $user = auth('user_api')->user();
        $gs = Generalsetting::findOrFail(1);
        //---------------------------------------//
        $total = 0;
        foreach ($request->items as $item) {
            $item = (object) $item;
            $product = Product::where('id', $item->product_id)->first();
            $total += $product->price * $item->quantity;
            //--- Lama - Add Attributes Price
            if (optional($item)->attributes_price_id) {
                $productAttributePrice = ProductAttribute::where("id", $item->attributes_price_id)->first();
                $total += $productAttributePrice->price * $item->quantity;
            }
            //-----------------------------//

        }
        //---------------------------------------//
        $items_count = count($request->items);

        $order = Order::where('id', $id)->first();
        if ($order['status'] != 1) {
            return response()->json(array('success' => false, 'msg' => "You can't edit this order because the status is not pending!"), 422);
        } else {
            $order['user_id'] = $user->id;
            $order['address_id'] = $request->address_id;
            $order['cart'] = utf8_encode(bzcompress(serialize($request->items), 9));
            $order['totalQty'] = $items_count;
            $order['pay_amount'] = round($total * $order->currency_value, 2);
            $order['method'] = $request->method_id;
            $order['shipping'] = $request->shipping ? $request->shipping : 0;
            $order['pickup_location'] = $request->pickup_location ? $request->pickup_location : 0;
            $order['customer_email'] = $request->email ? $request->email : 0;
            $order['customer_name'] = $request->name ? $request->name : 0;
            $order['shipping_cost'] = $request->shipping_cost ? $request->shipping_cost : 0;
            $order['packing_cost'] = $request->packing_cost ? $request->packing_cost : 0;
            $order['tax'] = $gs->tax ? $gs->tax : 0;
            $order['customer_phone'] = $request->phone ? $request->phone : 0;
            $order['order_number'] = Str::random(10);
            $order['customer_address'] = '';
            $order['customer_country'] = '';
            $order['customer_city'] = '';
            $order['customer_zip'] = '';
            $order['shipping_email'] = $request->shipping_email ? $request->shipping_email : 0;
            $order['shipping_name'] = $request->shipping_name ? $request->shipping_name : 0;
            $order['shipping_phone'] = 0;
            $order['shipping_address'] = 0;
            $order['shipping_country'] = '';
            $order['shipping_city'] = '';
            $order['shipping_zip'] = '';
            $order['order_note'] = '';
            $order['coupon_code'] = '';
            $order['coupon_discount'] = '';
            $order['dp'] = $request->dp ? $request->dp : 0;
            $order['payment_status'] = 1;
            $order['currency_sign'] = $order->currency_sign;
            $order['currency_value'] = $order->currency_value;
            $order['vendor_shipping_id'] = $request->vendor_shipping_id ? $request->vendor_shipping_id : 0;
            $order['vendor_packing_id'] = $request->vendor_packing_id ? $request->vendor_packing_id : 0;
            $date = new \DateTime($order['created_at']);
            $order['timestamp'] = $date->getTimestamp();
            $date1 = new \DateTime(date(now()));


            $order['status'] = 1;
            if (!$request->lang) {
                $request->lang = 'en';
            }
            if ($request->lang == 'en') {
                $status_order = OrderStatus::where('id', 1)->first();
                if ($status_order) {
                    $order['order_status'] = $status_order->code;
                    $order['status_name'] = $status_order->code;
                    $order['text'] = $status_order->text;
                    $order['color'] = $status_order->color;
                }
            } elseif ($request->lang == 'ar') {
                $status_order = OrderStatus::where('id', 1)->first();
                if ($status_order) {
                    $order['order_status'] = $status_order->code;
                    $order['status_name'] = $status_order->code;
                    $order['text'] = $status_order->text_ar;
                    $order['color'] = $status_order->color;
                }
            } elseif ($request->lang == 'fr') {
                $status_order = OrderStatus::where('id', 1)->first();
                if ($status_order) {
                    $order['order_status'] = $status_order->code;
                    $order['status_name'] = $status_order->code;
                    $order['text'] = $status_order->text_fr;
                    $order['color'] = $status_order->color;
                }
            } elseif ($request->lang == 'ch') {
                $status_order = OrderStatus::where('id', 1)->first();
                if ($status_order) {
                    $order['order_status'] = $status_order->code;
                    $order['status_name'] = $status_order->code;
                    $order['text'] = $status_order->text_ch;
                    $order['color'] = $status_order->color;
                }
            } elseif ($request->lang == 'tr') {
                $status_order = OrderStatus::where('id', 1)->first();
                if ($status_order) {
                    $order['order_status'] = $status_order->code;
                    $order['status_name'] = $status_order->code;
                    $order['text'] = $status_order->text_tr;
                    $order['color'] = $status_order->color;
                }
            }

            $order->save();
            $order['timestamp_update'] = $date1->getTimestamp();
            $order->save();
        }

        return response()->json(array('success' => true, 'order_id' => $order->id, 'order_number' => $order->order_number, 'msg' => 'Your order has been updated successfully!'));
    }
}
