<?php

namespace App\Http\Controllers\API\Front;

use App\Classes\GeniusMailer;
use App\Helpers\AppHelper as Helper;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Generalsetting;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderTrack;
use App\Models\Pagesetting;
use App\Models\Product;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\VendorOrder;
use Auth;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Session;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    public function checkoutOrder(Request $request)
    {.
        //--- Validation Section
        $rules = [
            'currency_id' => 'required|integer',
            'items' => 'required|array',
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
            'address' => 'required',
            'address_id' => 'integer',
            'customer_country' => 'required',
            'city' => 'required',
            'zip' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()),422);
        }
        //--- Validation Section Ends

        if (User::where('verification_link', '=', $request->bearerToken())->count() > 0) {
            $user = User::where('verification_link', '=', $request->bearerToken())->first();
            $curr_value = Helper::get_currency($request->currency_id);
            $curr_sign = Helper::get_currency_sign($request->currency_id);
            $totalQty = 0;
            $totalPrice = 0;
            dd($items);
            foreach ($request->items as $item) {
                //Add products to cart
                $this->addToCartSession($curr_value, $item);
                $product = Product::where('id', $item['id'])->first();
                //array_push($items, $product);
                $totalQty = $totalQty + $item['qty'];
                $totalPrice = $totalPrice + ($product->price * $item['qty']);
            }

            $gs = Generalsetting::findOrFail(1);

            $oldCart = Session::get('cart');
            $cart = new Cart($oldCart);
            foreach ($cart->items as $key => $prod) {
                if (!empty($prod['item']['license']) && !empty($prod['item']['license_qty'])) {
                    foreach ($prod['item']['license_qty'] as $ttl => $dtl) {
                        if ($dtl != 0) {
                            $dtl--;
                            $produc = Product::findOrFail($prod['item']['id']);
                            $temp = $produc->license_qty;
                            $temp[$ttl] = $dtl;
                            $final = implode(',', $temp);
                            $produc->license_qty = $final;
                            $produc->update();
                            $temp = $produc->license;
                            $license = $temp[$ttl];
                            $oldCart = Session::has('cart') ? Session::get('cart') : null;
                            $cart = new Cart($oldCart);
                            $cart->updateLicense($prod['item']['id'], $license);
                            Session::put('cart', $cart);
                            break;
                        }
                    }
                }
            }

            $order = new Order;
            //$success_url = action('Front\PaymentController@payreturn');
            $item_name = $gs->title . " Order";
            //$item_number = Str::random(10);
            $order['user_id'] = $user['id'];
            $order['address_id'] = $request->address_id;
            $order['cart'] = utf8_encode(bzcompress(serialize($cart), 9));
            $order['totalQty'] = $totalQty;
            $order['pay_amount'] = round($totalPrice / $curr_value, 2);
            $order['method'] = $request->method;
            $order['shipping'] = $request->shipping;
            $order['pickup_location'] = $request->pickup_location;
            $order['customer_email'] = $request->email;
            $order['customer_name'] = $request->name;
            $order['shipping_cost'] = $request->shipping_cost;
            $order['packing_cost'] = $request->packing_cost;
            $order['tax'] = $request->tax;
            $order['customer_phone'] = $request->phone;
            $order['order_number'] = Str::random(10);
            $order['customer_address'] = $request->address;
            $order['customer_country'] = $request->customer_country;
            $order['customer_city'] = $request->city;
            $order['customer_zip'] = $request->zip;
            $order['shipping_email'] = $request->shipping_email;
            $order['shipping_name'] = $request->shipping_name;
            $order['shipping_phone'] = $request->shipping_phone;
            $order['shipping_address'] = $request->shipping_address;
            $order['shipping_country'] = $request->shipping_country;
            $order['shipping_city'] = $request->shipping_city;
            $order['shipping_zip'] = $request->shipping_zip;
            $order['order_note'] = $request->order_notes;
            $order['coupon_code'] = $request->coupon_code;
            $order['coupon_discount'] = $request->coupon_discount;
            $order['dp'] = $request->dp;
            $order['payment_status'] = "Pending";
            $order['currency_sign'] = $curr_sign;
            $order['currency_value'] = $curr_value;
            $order['vendor_shipping_id'] = $request->vendor_shipping_id;
            $order['vendor_packing_id'] = $request->vendor_packing_id;

            /*if (Session::has('affilate')) {
                $val = $request->total / $curr->value;
                $val = $val / 100;
                $sub = $val * $gs->affilate_charge;
                $order['affilate_user'] = Session::get('affilate');
                $order['affilate_charge'] = $sub;
            }*/
            $order->save();

            $track = new OrderTrack;
            $track->title = 'Pending';
            $track->text = 'You have successfully placed your order.';
            $track->order_id = $order->id;
            $track->save();

            $notification = new Notification;
            $notification->order_id = $order->id;
            $notification->save();

            if ($request->coupon_id != "") {
                $coupon = Coupon::findOrFail($request->coupon_id);
                $coupon->used++;
                if ($coupon->times != null) {
                    $i = (int)$coupon->times;
                    $i--;
                    $coupon->times = (string)$i;
                }
                $coupon->update();
            }

            foreach ($cart->items as $prod) {
                $x = (string)$prod['size_qty'];
                if (!empty($x)) {
                    $product = Product::findOrFail($prod['item']['id']);
                    $x = (int)$x;
                    $x = $x - $prod['qty'];
                    $temp = $product->size_qty;
                    $temp[$prod['size_key']] = $x;
                    $temp1 = implode(',', $temp);
                    $product->size_qty = $temp1;
                    $product->update();
                }
            }

            foreach ($cart->items as $prod) {
                $x = (string)$prod['stock'];
                if ($x != null) {
                    $product = Product::findOrFail($prod['item']['id']);
                    $product->stock = $prod['stock'];
                    $product->update();
                    if ($product->stock <= 5) {
                        $notification = new Notification;
                        $notification->product_id = $product->id;
                        $notification->save();
                    }
                }
            }

            $notf = null;

            foreach ($cart->items as $prod) {
                if ($prod['item']['user_id'] != 0) {
                    $vorder = new VendorOrder;
                    $vorder->order_id = $order->id;
                    $vorder->user_id = $prod['item']['user_id'];
                    $notf[] = $prod['item']['user_id'];
                    $vorder->qty = $prod['qty'];
                    $vorder->price = $prod['price'];
                    $vorder->order_number = $order->order_number;
                    $vorder->save();
                }

            }

            if (!empty($notf)) {
                $users = array_unique($notf);
                foreach ($users as $user) {
                    $notification = new UserNotification;
                    $notification->user_id = $user;
                    $notification->order_number = $order->order_number;
                    $notification->save();
                }
            }

            //Session::put('temporder_id',$order->id);
            //Session::put('tempcart',$cart);

            Session::forget('cart');
//            Session::forget('already');
//            Session::forget('coupon');
//            Session::forget('coupon_total');
//            Session::forget('coupon_total1');
//            Session::forget('coupon_percentage');

            //Sending Email To Buyer

            if ($gs->is_smtp == 1) {
                $data = [
                    'to' => $request->email,
                    'type' => "new_order",
                    'cname' => $request->name,
                    'oamount' => "",
                    'aname' => "",
                    'aemail' => "",
                    'wtitle' => "",
                    'onumber' => $order->order_number,
                ];

                $mailer = new GeniusMailer();
                $mailer->sendAutoOrderMail($data, $order->id);
            } else {
                $to = $request->email;
                $subject = "Your Order Placed!!";
                $msg = "Hello " . $request->name . "!\nYou have placed a new order.\nYour order number is " . $order->order_number . ".Please wait for your delivery. \nThank you.";
                $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";
                mail($to, $subject, $msg, $headers);
            }
            //Sending Email To Admin
            if ($gs->is_smtp == 1) {
                $data = [
                    'to' => Pagesetting::find(1)->contact_email,
                    'subject' => "New Order Recieved!!",
                    'body' => "Hello Admin!<br>Your store has received a new order.<br>Order Number is " . $order->order_number . ".Please login to your panel to check. <br>Thank you.",
                ];

                $mailer = new GeniusMailer();
                $mailer->sendCustomMail($data);
            } else {
                $to = Pagesetting::find(1)->contact_email;
                $subject = "New Order Recieved!!";
                $msg = "Hello Admin!\nYour store has recieved a new order.\nOrder Number is " . $order->order_number . ".Please login to your panel to check. \nThank you.";
                $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";
                mail($to, $subject, $msg, $headers);
            }

            return response()->json(array('success' => true, 'order_number' => $order->order_number, 'msg' => 'Your order has been added successfully!'));
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'),422);
        }
    }

    public function addToCartSession($curr_value, $item)
    {
        $id = $item['id'];
        $qty = $item['qty'];
        $size = str_replace(' ', '-', $item['size']);
        $color = $item['color'];
        $size_qty = $item['size_qty'];
        $size_price = (double)$item['size_price'];
        $size_key = $item['size_key'];
        $keys = $item['keys'];
        $values = $item['values'];
        $prices = $item['prices'];
        $keys = $keys == "" ? '' : implode(',', $keys);
        $values = $values == "" ? '' : implode(',', $values);
//        if (Session::has('currency')) {
//            $curr = Currency::find(Session::get('currency'));
//        }
//        else {
//            $curr = Currency::where('is_default','=',1)->first();
//        }

        $size_price = ($size_price / $curr_value);
        $prod = Product::where('id', '=', $id)->first(['id', 'user_id', 'slug', 'name', 'photo', 'size', 'size_qty', 'size_price', 'color', 'price', 'stock', 'type', 'file', 'link', 'license', 'license_qty', 'measure', 'whole_sell_qty', 'whole_sell_discount', 'attributes']);


        if ($prod->user_id != 0) {
            $gs = Generalsetting::findOrFail(1);
            $prc = $prod->price + $gs->fixed_commission + ($prod->price / 100) * $gs->percentage_commission;
            $prod->price = round($prc, 2);
        }
        if (!empty($prices)) {
            foreach ($prices as $data) {
                $prod->price += ($data / $curr_value);
            }

        }

        if (!empty($prod->license_qty)) {
            $lcheck = 1;
            foreach ($prod->license_qty as $ttl => $dtl) {
                if ($dtl < 1) {
                    $lcheck = 0;
                } else {
                    $lcheck = 1;
                    break;
                }
            }
            if ($lcheck == 0) {
                return 0;
            }
        }
        if (empty($size)) {
            if (!empty($prod->size)) {
                $size = trim($prod->size[0]);
            }
            $size = str_replace(' ', '-', $size);
        }

        if (empty($color)) {
            if (!empty($prod->color)) {
                $color = $prod->color[0];

            }
        }
        $color = str_replace('#', '', $color);
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($oldCart);
        $cart->addnum($prod, $prod->id, $qty, $size, $color, $size_qty, $size_price, $size_key, $keys, $values,1);
        if ($cart->items[$id . $size . $color . str_replace(str_split(' ,'), '', $values)]['dp'] == 1) {
            return 'digital';
        }
        if ($cart->items[$id . $size . $color . str_replace(str_split(' ,'), '', $values)]['stock'] < 0) {
            return 0;
        }

        if ($cart->items[$id . $size . $color . str_replace(str_split(' ,'), '', $values)]['size_qty']) {
            if ($cart->items[$id . $size . $color . str_replace(str_split(' ,'), '', $values)]['qty'] > $cart->items[$id . $size . $color . str_replace(str_split(' ,'), '', $values)]['size_qty']) {
                return 0;
            }
        }

        $cart->totalPrice = 0;
        foreach ($cart->items as $data)
            $cart->totalPrice += $data['price'];
        Session::put('cart', $cart);
    }
}
