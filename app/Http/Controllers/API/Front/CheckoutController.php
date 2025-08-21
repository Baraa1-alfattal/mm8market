<?php

namespace App\Http\Controllers\API\Front;

use App\Classes\GeniusMailer;
use App\Helpers\AppHelper as Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\MyOrderResource;
use App\Http\Resources\OrderResource;
use App\Http\Resources\OrderResource1;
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
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Cart;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\MyCart;
use App\Models\DeviceToken;
use App\Models\Notification;
use App\ProductsOrdered;
// use App\Models\CartItem;
use Illuminate\Support\Facades\DB;
use Google_Client;
use App\Services\FirebaseNotificationService;


class CheckoutController extends Controller
{


    public function __construct(FirebaseNotificationService $firebaseNotificationService)
    {
        $this->firebaseNotificationService = $firebaseNotificationService;
    }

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
            'method_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        // $user = auth('user_api')->user();
        $user = auth()->user();
        $gs = Generalsetting::findOrFail(1);
        //---------------------------------------//
        $total = 0;

        $cart = MyCart::where("user_id", $user->id)->first();

        // return $cart;
        // var_dump($request->items);
        $items = CartItem::where('cart_id', $cart->id)->get();

        // print($items);
        foreach ($items as $item) {

            $item = (object) $item;
            $product = Product::where('id', $item->product_id)->first();
            $total += $product->price * $item->quantity;
            //--- Lama - Add Attributes Price
            if (optional($item)->attributes_price_id) {
                $productAttributePrice = ProductAttribute::where("id", $item->attributes_price_id)->first();
                $total += $productAttributePrice->price * $item->quantity;
            }


            $productAttributes = DB::table('products_options_attributes')
                ->where('product_id', $item->product_id)
                ->get();

            if ($productAttributes->isEmpty()) {
                // No attributes for this product, decrement stock_alert in the products table
                $product = DB::table('products')->where('id', $item->product_id)->first();
                if ($product) {
                    // Update stock_alert directly in the database
                    DB::table('products')->where('id', $item->product_id)->update([
                        'stock_alert' => max(0, $product->stock_alert - 1), // Ensure stock_alert doesn't go below 0
                    ]);
                }
            }


            $options = ProductAttribute::where("product_id", $item->product_id)->get();
            $options1 = DB::table('products_options_attributes')
                ->where("product_id", $item->product_id)
                ->get();

            // Attributes selected in the cart
            $productsOptionsAttributesIds = DB::table('cart_item_attributes')
                ->where('cart_item_id', $item->id)
                ->pluck('products_options_attributes_id')
                ->toArray();

            foreach ($options1 as $option) {
                // Decode the 'attribute' JSON column
                $attributes = json_decode($option->attribute, true);

                // Extract IDs from the JSON structure
                $attributeIds = array_column($attributes, 'id');

                // Check if all attribute IDs from the option match the cart's selected attributes
                if (!array_diff($attributeIds, $productsOptionsAttributesIds)) {
                    // Decrement the qty in products_options_attributes by the quantity of the item in the cart
                    DB::table('products_options_attributes')
                        ->where('id', $option->id)
                        ->decrement('qty', $item->quantity);
                }
            }

            $productsOptionsAttributesIds = DB::table('cart_item_attributes')
                ->where('cart_item_id', $item->id)
                ->pluck('products_options_attributes_id')
                ->toArray(); // Convert to array for easier comparison



            //  return $options;
            foreach ($options as $option) {
                $temp = json_decode($option->attribute);
                $tempOptions = [];

                foreach ($temp as $item1) {
                    $tempOptions[] = $item1->id;
                }
                //   return $tempOptions;
                foreach ($tempOptions as $tempOption) {

                    if (in_array($tempOption, $productsOptionsAttributesIds)) {
                        // var_dump($option->price);
                        $total += $option->price * $item->quantity;
                        break; // Exit loop after finding a match
                    }
                }
            }
        }
        //---------------------------------------//
        $items_count = count($items);
        // print($items_count);

        $curr_value = Currency::get_currency_for_checkout2($request->currency_id);
        $curr_sign = Currency::get_currency_sign_for_checkout2($request->currency_id);
        // $discount_price = 0 ;



        $discount_price = 0;

        if ($request->coupon_code != null) {
            $coupon = Coupon::where('code', $request->coupon_code)->where('status', 1)->first();

            if ($coupon) {
                if ($coupon->type === 0) {
                    // Percent-based discount
                    $discount_percent = $coupon->price; // Assuming 'price' field holds the percentage
                    $discount_price = ($total * $discount_percent) / 100;
                } elseif ($coupon->type === 1) {
                    // Fixed amount discount
                    $discount_price = $coupon->price; // Assuming 'price' field holds the fixed amount
                }

                $total -= $discount_price;
                if ($total < 0) {
                    $total = 0;
                }
            } else {
                // Return JSON response for a non-existent coupon
                $discount_price = 0;
                $request->coupon_code = null;
            }
        }

        $order = new Order;
        $order['user_id'] = $user->id;
        $order['address_id'] = $request->address_id;
        $order['cart'] = utf8_encode(gzcompress(serialize($request->items), 9));
        // var_dump($order['cart']);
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
        $order['coupon_code'] =  $request->coupon_code ? $request->coupon_code : '';
        $order['coupon_discount'] = $discount_price;
        $order['dp'] = $request->dp ? $request->dp : 0;
        if ($request->status == 'Paid')
            $order->payment_status = 1;
        else
            $order->payment_status = 0;
        $order->method = $request->payment_method;
        $order['currency_sign'] = $curr_sign;
        $order['currency_value'] = $curr_value;
        $order['vendor_shipping_id'] = $request->vendor_shipping_id ? $request->vendor_shipping_id : 0;
        $order['vendor_packing_id'] = $request->vendor_packing_id ? $request->vendor_packing_id : 0;
        $date = new \DateTime($order['created_at']);
        $order['timestamp'] = $date->getTimestamp();
        $date1 = new \DateTime($order['updated_at']);
        $order['timestamp_update'] = $date1->getTimestamp();


        $order['status'] = 'pending';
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
        // return $order;


        $order_id = $order->id;

        $title = 'Your Order';
        $message = 'your order was created';
        if (!empty($title) && !empty($message)) {
            //   return '12';
            $notificationData = [
                'title' => $title,
                'body' => $message,
            ];
            $dataForNotification = [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'is_order' => '1'
            ];


            $this->sendNotifications($user->id, $notificationData, $dataForNotification);
        }

        $track = new OrderTrack;
        $track->title = 'Pending';
        $track->text = 'You have successfully placed your order.';
        $track->order_id = $order->id;
        $track->save();

        foreach ($items as $item) {

            $prod = Product::where('id', $item->product_id)->first();

            $productOrder = ProductsOrdered::create([
                'product_photot' => $prod->photo,
                'vendor_status' => 'pending',
                'product_title' => $prod->name,
                'detais' => $item->quantity,
                'total_price' => $item->price,
                'order_number' => $order->order_number,
            ]);




            $orderItem = new OrderItem();
            $orderItem->order_id = $order->id;
            $orderItem->product_id = $item->product_id;
            $orderItem->quantity = $item->quantity;
            $orderItem->save();

            // DB::table('cart_item_attributes')
            //     ->where('cart_item_id', $item->id)
            //     ->update(['order_item_id' => $order_id]);


            $countBeforeUpdate = DB::table('cart_item_attributes')
                ->where('cart_item_id', $item->id)
                ->count();

            // Update cart_item_attributes with the respective cart_item_id to link them to the order_item
            DB::table('cart_item_attributes')
                ->where('cart_item_id', $item->id)
                ->update(['order_item_id' => $orderItem->id]);

            // Count the records with the specific cart_item_id after the update
            $countAfterUpdate = DB::table('cart_item_attributes')
                ->where('cart_item_id', $item->id)
                ->where('order_item_id', $orderItem->id) // Ensure order_item_id is updated
                ->count();

            // Compare counts before and after the update
            if ($countBeforeUpdate !== $countAfterUpdate) {
                print("not all");
            }
        }

        $gs = Generalsetting::findOrFail(1);
        try {
            $to = $user->email;
            $subject = 'Your order ' . $order->order_number . ' has been placed Successfully!';
            $msg = "Hello " . $user->name . ", your order is : "  . $order->totalQty . " item of "  . $product->name . "\n Thank you for shopping with us.";
            $headers = 'From: ' . $gs->from_name . ' <' . $gs->from_email . ">\r\n";
            $headers .= 'Reply-To: ' . $gs->from_email . "\r\n";
            $headers .= 'X-Mailer: PHP/' . phpversion();
            $additionalParams = '-f' . $gs->from_email;
            mail($to, $subject, $msg, $headers, $additionalParams);
        } catch (\Throwable $th) {
            //throw $th;
        }

        CartItem::where('cart_id', $cart->id)->delete();

        // Delete the cart itself
        Cart::where('id', $cart->id)->delete();





        return response()->json(array('success' => true, 'order_id' => $order->id, 'order_number' => $order->order_number, 'msg' => 'Your order has been added successfully!'));
    }
    public function buyNow(Request $request)
    {




        $user = User::findOrFail($request->user_id);

        $gs = Generalsetting::findOrFail(1);

        $total = 0;

        // Initialize items from request
        $productId = $request->product_id;
        $prices = $request->price;
        $quantities = $request->quantity;

        //   return $productIds;
        $attributes = ProductAttribute::where('product_id', $productId)->get();




        // return $attributes;
        $productsOptionsAttributesIds = DB::table('cart_item_attributes')
            ->where('cart_item_id', $productId)
            ->pluck('products_options_attributes_id')
            ->toArray();

        $vat = $request->input('vat', 0);
        $total += ($total * $vat) / 100;

        // Apply coupon code if present
        $couponCode = $request->input('coupon_code');
        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->where('status', 1)->first();
            if ($coupon) {
                if ($coupon->type === 0) {
                    // Percent-based discount
                    $discountPercent = $coupon->price;
                    $discountPrice = ($total * $discountPercent) / 100;
                } elseif ($coupon->type === 1) {
                    // Fixed amount discount
                    $discountPrice = $coupon->price;
                }
                $total -= $discountPrice;
                if ($total < 0) {
                    $total = 0;
                }
            }
        }

        // Create Order
        $order = new Order;
        $order->user_id = $user->id;
        $order->product_id = $request->product_id;
        $order->address_id = $request->address_id;
        $order->cart =
            $order->totalQty = $request->quantity;
        $order->pay_amount = $request->total_amount;
        // $order->method = $request->method_id;
        $order->shipping_cost = $request->shipping_cost ?? 0;
        // $order->pickup_location = $request->pickup_location ?? 0;
        // $order->customer_email = $request->email ?? '';
        // $order->customer_name = $request->name ?? '';
        // $order->shipping_cost = $request->shipping_cost ?? 0;
        $order->packing_cost = $request->packing_cost ?? 0;
        // $order->tax = $gs->tax ?? 0;
        $order->customer_phone = $request->mobile_number ?? '';
        $order->order_number = Str::random(10);
        $order->coupon_code = $request->coupon_code ?? '';
        $order->coupon_discount = $discountPrice ?? 0;
        // $order->dp = $request->dp ?? 0;
        if ($request->status == 'Paid')
            $order->payment_status = 1;
        else
            $order->payment_status = 0;
        $order->method = $request->payment_method;
        $order->currency_sign = Currency::get_currency_sign_for_checkout2($request->currency_id);
        $order->currency_value = Currency::get_currency_for_checkout2($request->currency_id);
        // return '12';
        $order->vendor_shipping_id = $request->vendor_shipping_id ?? 0;
        $order->vendor_packing_id = $request->vendor_packing_id ?? 0;
        $order->invoice_id = $request->invoice_id;
        $order->invoice_reference = $request->invoice_reference;
        $order->currency_sign = $request->currency;
        $order->timestamp = now()->timestamp;
        $order->timestamp_update = now()->timestamp;



        // $order['payment_status'] = $request->payment_status;
        $order['status'] = 'pending';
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



        $orderId = $order->id;

        // Track Order
        $track = new OrderTrack;
        $track->title = 'Pending';
        $track->text = 'You have successfully placed your order.';
        $track->order_id = $orderId;
        $track->save();



        $prod = Product::findOrFail($productId);

        $productOrder = ProductsOrdered::create([
            'product_photot' => $prod->photo,
            'vendor_status' => 'pending',
            'product_title' => $prod->name,
            'detais' => $request->quantity,
            'total_price' => $request->price * $request->quantity,
            'order_number' => $order->order_number,
        ]);



        $orderItem = new OrderItem();
        $orderItem->order_id = $order->id;
        $orderItem->product_id = $productId;
        $orderItem->quantity = $request->quantity;
        $orderItem->save();

        $attributes_now = $request->input('attributes', []);

        // Convert JSON string to array if necessary
        if (is_string($attributes_now)) {
            $attributes_now = json_decode($attributes_now, true);
        }


        if (is_array($attributes_now)) {

            foreach ($attributes_now as $attributeId) {
                //  return $attributeId;
                DB::table('order_attributes')->insert([
                    'order_id' => $orderId,
                    'attribute_id' => $attributeId,
                    'product_id' => $request->product_id,
                ]);
            }
        } else {
            return 'Attributes is not an array';
        }


        // DB::table('products_options_attributes')
        //     ->where('product_id', $productId)
        //     ->where('is_default', 1)
        //     ->decrement('qty', 1);

        $productAttributes = DB::table('products_options_attributes')->where('product_id', $productId)->get();

        if ($productAttributes->isEmpty()) {
            // No attributes for this product, decrement stock_alert in the products table
            $product = DB::table('products')->where('id', $productId)->first();
            if ($product) {
                // Update stock_alert directly in the database
                DB::table('products')->where('id', $productId)->update([
                    'stock_alert' => max(0, $product->stock_alert - 1), // Ensure stock_alert doesn't go below 0
                ]);
            }
        } else {
            // Step 2: Product has attributes, decrement quantity in products_options_attributes table
            $productsOptionsAttributes = DB::table('products_options_attributes')->where('product_id', $productId)
                ->where('is_default', 1)
                ->first();

            if ($productsOptionsAttributes) {
                // Decrement quantity by 1 directly in the database
                DB::table('products_options_attributes')->where('id', $productsOptionsAttributes->id)->update([
                    'qty' => max(0, $productsOptionsAttributes->qty - 1), // Ensure qty doesn't go below 0
                ]);
            }
        }



        // return '12';
        // Update cart_item_attributes
        $productsOptionsAttributesIds = DB::table('cart_item_attributes')
            ->where('cart_item_id', $productId)
            ->pluck('products_options_attributes_id')
            ->toArray();


        foreach ($attributes as $attribute) {
            $temp = json_decode($attribute->attribute);
            $tempOptions = array_column($temp, 'id');
            if (array_intersect($tempOptions, $productsOptionsAttributesIds)) {
                DB::table('cart_item_attributes')
                    ->where('cart_item_id', $productId)
                    ->update(['order_item_id' => $orderItem->id]);
                break; // Exit after updating
            }
        }



        $gs = Generalsetting::findOrFail(1);

        // Send Order Confirmation Email
        try {
            $to = $user->email;
            $subject = 'Your order ' . $order->order_number . ' has been placed Successfully!';
            $msg = "Hello " . $user->name . ", your order is : " . $order->totalQty . " item(s). Thank you for shopping with us.";
            $headers = 'From: ' . $gs->from_name . ' <' . $gs->from_email . ">\r\n";
            $headers .= 'Reply-To: ' . $gs->from_email . "\r\n";
            $headers .= 'X-Mailer: PHP/' . phpversion();
            $additionalParams = '-f' . $gs->from_email;
            mail($to, $subject, $msg, $headers, $additionalParams);
        } catch (\Throwable $th) {
            // Log or handle email sending error
        }
        // return $order->id;
        $lang = DB::table('lang_app')->first();
        // if($lang->code == 'ar'){
        //                  $title='طلبيتك';
        //                  $message='لقد تم انشاء طلبيتك ';
        //     }else{

        //                   $title='Your Order';
        //                  $message='your order was created';
        //              }

        $title = 'Your Order';
        $message = 'your order was created';

        if (!empty($title) && !empty($message)) {
            $notificationData = [
                'title' => $title,
                'body' => $message,
            ];
            $dataForNotification = [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'is_order' => '1'
            ];

            // return $dataForNotification;
            $this->sendNotifications($request->user_id, $notificationData, $dataForNotification);
        }

        return response()->json([
            'success' => true,
            'order_id' => $orderId,
            'order_number' => $order->order_number,
            'msg' => 'Your order has been placed successfully!'
        ]);
    }

    public function sendNotifications($userId, $notificationData, $dataForNotification)
    {
        // Retrieve device tokens
        $androidTokens = Devicetoken::where('user_id', $userId)->pluck('android_token')->toArray();
        $iosTokens = Devicetoken::where('user_id', $userId)->pluck('ios_token')->toArray();

        // Combine tokens and remove NULL values
        $tokens = array_merge($androidTokens, $iosTokens);
        $tokens = array_filter($tokens, function ($token) {
            return !is_null($token) && $token !== '';
        });

        $orderId = $dataForNotification['order_id'];
        $orderNumber = $dataForNotification['order_number'];
        $isOrder = $dataForNotification['is_order'];

        $lang = DB::table('lang_app')->first();
        if ($lang->code == 'ar') {
            $notificationRecord = [
                'user_id' => $userId,
                'order_id' => $orderId,
                'order_number' => $orderNumber,
                'title_ar' => $notificationData['title'],
                'body_ar' => $notificationData['body'],
                'created_at' => now(),
                'updated_at' => now()
            ];
        } else {
            $notificationRecord = [
                'user_id' => $userId,
                'order_id' => $orderId,
                'order_number' => $orderNumber,
                'title' => $notificationData['title'],
                'body' => $notificationData['body'],
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        $notification = new Notification($notificationRecord);
        $notification->type_notification = 'order';
        $notification->order_number = $orderNumber;
        $notification->save();

        // Retrieve access token from FirebaseNotificationService
        $accessToken = $this->firebaseNotificationService->getGoogleAccessToken();
        $headers = [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
        ];

        foreach ($tokens as $token) {
            // Prepare the message payload for each token
            $data = [
                'message' => [
                    'notification' => [
                        'title' => $notificationData['title'],
                        'body' => $notificationData['body']
                    ],
                    'token' => $token,
                    'data' => [
                        'order_number' => $orderNumber,
                        'order_id' => (string) $orderId,
                        'is_order' => $isOrder
                    ]
                ],
            ];

            $dataString = json_encode($data);

            // Initialize cURL session
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/mm8market-36810/messages:send');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            // Execute cURL session
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            // Check for cURL errors
            if (curl_errno($ch)) {
                $errorMessage = curl_error($ch);
                curl_close($ch);
                return response()->json(['error' => 'Failed to send notification', 'response' => $errorMessage], $httpCode);
            }

            curl_close($ch);

            // Handle HTTP response code
            if ($httpCode != 200) {
                return response()->json(['error' => 'Failed to send notification', 'response' => $response], $httpCode);
            }
        }

        return response()->json(['message' => 'Notification sent successfully to all tokens']);
    }





    //  public function get_coupone_information(Request $request)
    // {
    //      $coupon = null ;
    //      $coupon = Coupon::where('code', $request->coupon_code)->where('status',1)->first();
    //      if ($coupon )
    //       return response()->json(array('success' => true, 'data' =>$coupon ));

    //      else
    //      return response()->json(array('success' => false, 'data' =>$coupon ));

    // }



    public function get_coupone_information(Request $request)
    {
        $currentDate = now()->format('Y-m-d'); // Get current date

        $coupon = Coupon::where('code', $request->coupon_code)->first();

        if ($coupon) {
            if ($coupon->status == 1 && $coupon->start_date <= $currentDate && $coupon->end_date >= $currentDate) {
                return response()->json(array('success' => true, 'data' => $coupon));
            } elseif ($coupon->status == 0) {
                return response()->json(array('success' => false, 'data' => ['message' => 'Coupon is inactive']));
            } else {
                return response()->json(array('success' => false, 'data' => ['message' => 'Coupon is expired']));
            }
        } else {
            return response()->json(array('success' => false, 'data' => ['message' => 'Coupon not found']));
        }
    }



    function removeCouponFromOrder(Request $request)
    {
        $orderId = $request->order_id;
        $order = Order::where('coupon_code', $request->coupon_code)->where('id', $orderId)->first();

        if ($order) {
            // Reset coupon-related fields to default values
            $order->pay_amount += $order->coupon_discount; // Revert discount from total pay amount
            $order->coupon_code = null;
            $order->coupon_discount = 0;
            $order->save();

            return [
                'success' => true,
                'msg' => 'Coupon removed successfully!',
                'order_id' => $orderId,
            ];
        }

        return [
            'success' => false,
            'msg' => 'Order not found.',
        ];
    }



    public function removeCoupon(Request $request)
    {
        $couponId = $request->coupon_id;

        try {
            $coupon = Coupon::find($couponId);

            if ($coupon) {
                $coupon->delete();
                return response()->json(['success' => true, 'message' => 'Coupon removed successfully']);
            } else {
                return response()->json(['success' => false, 'message' => 'Coupon not found']);
            }
        } catch (\Exception $exception) {
            return response()->json(['success' => false, 'message' => $exception->getMessage()]);
        }
    }

    public function checkoutOrder2(Request $request)
    {

        $rules = [
            'method_id' => 'required|integer',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        // $user = auth('user_api')->user();
        $user = auth()->user();
        $gs = Generalsetting::findOrFail(1);
        //---------------------------------------//
        $total = 0;
        // var_dump($request->items);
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

        $curr_value = Currency::get_currency_for_checkout2($request->currency_id);
        $curr_sign = Currency::get_currency_sign_for_checkout2($request->currency_id);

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
        $order['coupon_code'] =  $request->coupon_code ? $request->coupon_code : '';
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


        $order['status'] = 'pending';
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
        $userId = auth('user_api')->user()->id;

        // Define the number of items per page
        $perPage = 6;

        // Retrieve paginated orders
        $data = Order::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        // Define a response structure with message, status, and pagination data
        $response = [
            'status' => 'success', // or 'error' based on your logic
            'message' => 'Orders retrieved successfully', // Customize the message as needed
            'data' => OrderResource::collection($data->items()), // Items for the current page
            'pagination' => [
                'current_page' => $data->currentPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'last_page' => $data->lastPage(),
            ],
        ];

        return response()->json($response);
    }

    public function getMyOrders1()
    {
        $userId = auth('user_api')->user()->id;
        $data = Order::where('user_id', $userId)->orderBy('created_at', 'desc')->get();

        // Define a response structure with message and status
        $response = [
            'status' => 'success', // or 'error' based on your logic
            'message' => 'Orders retrieved successfully', // Customize the message as needed
            'data' => OrderResource1::collection($data)
        ];

        return response()->json($response);
    }


    public function getOrderById($id)
    {


        $data = Order::where('id', $id)->get();
        // return $data;

        return OrderResource::collection($data);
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
        if ($order['status'] != 'pending') {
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


            $order['status'] = 'pending';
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
