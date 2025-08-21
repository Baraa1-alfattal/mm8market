<?php

namespace App\Http\Controllers;


use App\CartQust;
use App\Classes\GeniusMailer;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\UserAddresses;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Str;
use App\Models\Coupon;
use App\Models\EmailTemplate;
use App\Models\Generalsetting;
use App\Models\Notification;
use Illuminate\Support\Facades\Mail;
use App\ProductsOrdered;
use App\Sale;
use Session;
use LaravelLocalization;
use App\Models\User;
use App\AppNotifications;
use DB;
use App\Models\AttributeOption;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Http;
use App\Models\OrderItem;
use App\Models\MyCart;
use App\Models\CartItemAttribute;
use App\Services\FatoorahServices;
use GuzzleHttp\Client;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function storePayment($email, $order_status, $amount)
    {
        // dd($order_status);
        $success_url = action('HomeController@index');

        if($order_status == 'Success')
        {
            $data = [
                        'email' => $email,
                        'amount' => $amount,
                        'coupon' => '',
                        'address' => '',
                        'phone' => '',
                        'name' => '',
                        'note' => '',
                        'street' => '',
                        'city' => ''
            ];

            if(Auth::guard('web')->user() != null) self::store($data);
            else self::gustStore($data);

        }
        else
        {
            return redirect($success_url)->with('success', "Payment  Failed");
        }

        return redirect($success_url)->with('success', trans('msg.M003'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
  public static function store( $request)
    {
        $user = Auth::guard('web')->user();
        // dd($request);
        $latitude = "ABC";
        $addAddress['name'] = $request['name'];
        $addAddress['phone'] = $request['phone'] ?: '';
        $addAddress['latitude'] = $latitude;
        $addAddress['longitude'] = $latitude;
        $addAddress['country'] = 'UAE';
        $addAddress['city'] = $request['address'] ?: '';
        $addAddress['street'] = $request['street'] ?: '';
        $addAddress['postal_code'] = '123';
        $addAddress['note'] = $request['note'];
        $addAddress['user_id'] = $user->id;
        $addAddress['isValidAddress'] = 1;

        $user_address = UserAddresses::create($addAddress);

        $address_id = $user_address['id'];

        $cart = Cart::where('user_id', $user->id)->get();
        $cartFirst = Cart::where('user_id', $user->id)->first();

        // $cart = CartQust::where('user_number_id' , '=' , Session::get('user_number_id'))->get();

        // $totalQty = CartItem::where('cart_id', $cart->id)->sum('quantity');
        $cartITem = CartItem::where('cart_id', $cartFirst->id)->get();
        // dd($cartITem);

        // dd($cartItem);

        $totalQty = $cartITem->sum('quantity');
        // dd($totalQty);
        $total = $cartITem->sum('price');
        if($cartITem){

            foreach ($cartITem as $key => $item) {
                $product = Sale::where('product_id' , $item->product_id)->first();
                $productStock = Product::where('id',$item->product_id)->first();
                $productStock->update([
                    'stock' => $productStock->stock - $item->quantity,
                ]);
                $addSalse['product_id'] = $item->product_id;
                $addSalse['quantity'] = $item->quantity;
                if(isset($product)){
                    $product->update([
                        'quantity' => $item->quantity + $product->quantity,
                    ]);
                }else{
                    $sales = Sale::create($addSalse);
                }
            }
        }
        // dd($total);

        if ($request['coupon']) {
            $coupons = Coupon::where('code', '=', $request['coupon'])->first();
            if ($coupons) {
                // dd($coupons);
                $totalTax = ($total * 0.05) + $total - $coupons->price;
                $coupon_code = $coupons->code;
                $coupon_discount = $coupons->price;
            } else {

                $totalTax = ($total * 0.05) + $total;
                $coupon_code = null;
                $coupon_discount = null;
            }
        } else {
            $totalTax = ($total * 0.05) + $total;
            $coupon_code = null;
            $coupon_discount = null;
        }
        $quantity = $cart->sum('quantity');

        $success_url = action('HomeController@index');
        $order_note = $request['note'] ?: '';


        $success_url = action('HomeController@index');

        $order = Order::create([
            'user_id' => $user->id,
            'address_id' => $address_id,
            'customer_email' => $user->email,
            'customer_name' => $user->name,
            'customer_country' => 'UAE',
            'customer_phone' => $user->phone,
            'customer_address' => $user->address,
            'customer_city' => $user->city,
            'customer_zip' => $request['postal_code'],
            'order_number' => Str::random(10),
            'pay_amount' => $totalTax,
            // 'totalQty' => $quantity,
            // 'cart' => Str::random(10),
            // 'cart' =>  mb_convert_encoding(bzcompress(serialize($cart), 9), 'UTF-8', 'ISO-8859-2'),
            'cart' => Str::random(10),
            'cart_id' => $cartFirst->id,

            'currency_sign' => 'AED',
            'currency_value' => '1',
            'payment_status' => "pending",
            'totalQty' => $totalQty,
            'status' => "pending",
            'shipping_cost' => 0.0,
            'shipping_name' => $request['name'],
            'shipping_country' => 'UAE',
            'shipping_email' => $request['email'],
            'shipping_phone' => $request['phone'],
            'shipping_address' => $request['street'],
            'shipping_city' => $request['address'],
            'shipping_zip' => $request['postal_code'],
            'tax' => '0.05',
        ]);



        foreach ($cartITem as $item) {
            $prod = Product::where('id', $item->product_id)->first();

            $productOrder = ProductsOrdered::create([
                'product_photot' => $prod->photo,
                'vendor_status' => 'pending',
                'product_title' => $prod->name,
                'detais' => $item->quantity,
                'total_price' => $item->price,
                'order_number' => $order->order_number,
            ]);

            $prod = Product::where('id', $item->product_id)->first();

            // dd($prod);

            $x = $prod['stock'];
            // dd($x);
            if (!empty($x)) {

                $x = (int)$x;
                $x = $x - $item['quantity'];
                $prod->update([
                    'stock' => $x,
                ]);
            }
            $y = $cartFirst->total;
            $y = $y - $item['price'];
            $cartFirst->update([
                'total' => $y,
            ]);
            $id = $item->id;
            // dd($id);
            
             $orderItem = new OrderItem();
                    $orderItem->order_id = $order->id;
                    $orderItem->product_id = $item->product_id;
                    $orderItem->quantity = $item->quantity;
                    $orderItem->save();
                
                 $countBeforeUpdate = DB::table('cart_item_attributes')
                    ->where('cart_item_id', $item->id)
                    ->count();
                
                        // Update cart_item_attributes with the respective cart_item_id to link them to the order_item
                        DB::table('cart_item_attributes')
                            ->where('cart_item_id', $item->id)
                            ->update(['order_item_id' => $orderItem->id]);
                
                $item->destroy($item->id);
            
            
            $item->destroy($id);
        }
        $cartFirst->update([
            'total' => 0,
        ]);
        // $gs = Generalsetting::findOrFail(1);

        //     if ($gs->is_smtp == 1) {
        //         $email = EmailTemplate::where('id', 1)->first();

        //         $data = [
        //             'to' => $request['email'],
        //             'subject' => $email->email_subject,
        //             'body' => "Hello ! " . $order->customer_name . "<br>Your order Number is " . $order->order_number . "<br> Your Order has been placed <br>Successfully <br>Thank you.",
        //         ];

        //         $mailer = new GeniusMailer();
        //         $mailer->sendCustomMail($data);
        //     } else {
        //         $email = EmailTemplate::where('id', 1)->first();

        //         $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";

        //         $email_body = "Hello  " . $order->customer_name . "," . "\n Your order Number is " . $order->order_number . "." . "\n Your Order has been placed Successfully" . "\n Thank you.";
        //         try {
        //             mail($request['email'], $email->email_subject, $email_body, $headers);
        //         } catch (\Throwable $th) {
        //             //throw $th;
        //         }

        //     }


        $cartItem = CartItem::where('cart_id', $cartFirst->id)->get();

        $array = [
                'user' => User::find($user->id),
                'title' => 'Place Order',
                'type' => 'Order',
                'product_id' => $request->product_id ?? Null,
                'message' => str_replace('{order_number}', $order->order_number, trans("notification.Your are place an order successfully with {order_number} number")),
                'body' => str_replace('{order_number}', $order->order_number, trans("notification.Your are place an order successfully with {order_number} number")),
            ];
            
        $this->notification($array);
        
        return redirect($success_url)->with('success', trans('msg.M003'));
    }

    public static function gustStore( $request)
    {
        if (Session::get('user_number_id')) {

            $cart = CartQust::where('user_number_id', '=', Session::get('user_number_id'))->get();

            if($cart){

                foreach ($cart as $key => $item) {
                    $product = Sale::where('product_id' , $item->product_id)->first();
                    $productStock = Product::where('id',$item->product_id)->first();
                    $productStock->update([
                        'stock' => $productStock->stock - $item->quantity,
                    ]);
                    $addSalse['product_id'] = $item->product_id;
                    $addSalse['quantity'] = $item->quantity;
                    if(isset($product)){
                        $product->update([
                            'quantity' => $item->quantity + $product->quantity,
                        ]);
                    }else{
                        $sales = Sale::create($addSalse);
                    }

                }
            }


            $totalQty = $cart->sum('quantity');
            foreach ($cart as $key => $item) {
                $product = Product::where('id', $item->product_id)->first();
                $data[$key] = $product;
            }
            $total = $cart->sum('price');

            if ($request['coupon']) {
                $coupons = Coupon::where('code', '=', $request['coupon'])->first();
                if ($coupons) {
                    // dd($coupons);
                    $totalTax = ($total * 0.05) + $total - $coupons->price;
                    $coupon_code = $coupons->code;
                    $coupon_discount = $coupons->price;
                } else {

                    $totalTax = ($total * 0.05) + $total;
                    $coupon_code = null;
                    $coupon_discount = null;
                }
            } else {
                $totalTax = ($total * 0.05) + $total;
                $coupon_code = null;
                $coupon_discount = null;
            }
            $quantity = $cart->sum('quantity');

            $success_url = action('HomeController@index');
            $order_note = $request['note'] ?: '';
            // $utf8 = mb_convert_encoding(bzcompress(serialize($cart), 9), 'UTF-8', 'ISO-8859-2');
            // $order['cart'] = utf8_encode(bzcompress(serialize($cart), 9));


            $order = Order::create([
                'customer_email' => $request['email'],
                'customer_name' => $request['name'],
                'customer_country' => 'UAE',
                'customer_phone' => $request['phone'],
                'customer_address' => $request['address'],
                'customer_city' => $request['city'],
                'order_note' => $order_note,
                'coupon_code' => $coupon_code,
                'coupon_discount' => $coupon_discount,
                'customer_zip' => 'ABC',
                'order_number' => Str::random(10),
                'pay_amount' => $totalTax,
                // 'totalQty' => $quantity,
                'cart' => Str::random(10),
                //'cart_id' => $cart->id,
                // 'cart' => Str::random(8),
                'currency_sign' => 'AED',
                'currency_value' => '1',
                'totalQty' => $totalQty,
                'payment_status' => "pending",
                'status' => "pending",
                'shipping_cost' => 0.0,
                'shipping_name' => $request['name'],
                'shipping_country' => 'UAE',
                'shipping_email' => $request['email'],
                'shipping_phone' => $request['phone'],
                'shipping_address' => $request['street'],
            'shipping_city' => $request['address'],

                'shipping_zip' => 'shipping_zip',
                'tax' => '0.05',
            ]);


            // dd($order);

            foreach ($cart as $key => $item) {
                $prod = Product::where('id', $item->product_id)->first();

                $productOrder = ProductsOrdered::create([
                    'product_photot' => $prod->photo,
                    'vendor_status' => 'pending',
                    'product_title' => $prod->name,
                    'detais' => $item->quantity,
                    'total_price' => $item->price,
                    'order_number' => $order->order_number,
                ]);
                $item->destroy($item->id);
            }

            Session::put('user_number_id', '');

            $gs = Generalsetting::findOrFail(1);

            if ($gs->is_smtp == 1) {
                $email = EmailTemplate::where('id', 1)->first();

                $data = [
                    'to' => $request['email'],
                    'subject' => $email->email_subject,
                    'body' => "Hello ! " . $order->customer_name . "<br>Your order Number is " . $order->order_number . "<br> Your Order has been placed <br>Successfully <br>Thank you.",
                ];

                $mailer = new GeniusMailer();
                $mailer->sendCustomMail($data);
            } else {
                $email = EmailTemplate::where('id', 1)->first();

                $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";

               $email_body = "Hello  " . $order->customer_name . "," . "\n Your order Number is " . $order->order_number . "." . "\n Your Order has been placed Successfully" . "\n Thank you.";
                mail($request['email'], $email->email_subject, $email_body, $headers);
            }

          
        
            return redirect($success_url)->with('success', trans('msg.M004'));
        }
        
        
        $msg = 'Please Try Again place order!';

        return redirect()->back()->with('error', $msg);


    }

    public function gustStoreCash(Request $request)
    {
        
    
        if (Session::get('user_number_id')) {
            
            

            $cart = CartQust::where('user_number_id', '=', Session::get('user_number_id'))->get();
            if($cart){

                foreach ($cart as $key => $item) {
                    $product = Sale::where('product_id' , $item->product_id)->first();
                    $productStock = Product::where('id',$item->product_id)->first();
                    $productStock->update([
                        'stock' => $productStock->stock - $item->quantity,
                    ]);
                    $id_product= Product::where('id','=',$item->product_id)
                    ->first();
                    // dd($id_product);
                    if($productStock->stock < $productStock->stock_alert ){
                        $notification = new Notification;
                        $notification->product_id = $productStock->id;
                        $notification->save();
                    }
                    $addSalse['product_id'] = $item->product_id;
                    $addSalse['quantity'] = $item->quantity;
                    if(isset($product)){
                        $product->update([
                            'quantity' => $item->quantity + $product->quantity,
                        ]);
                    }else{
                        $sales = Sale::create($addSalse);
                    }

                }
            }

            $totalQty = $cart->sum('quantity');
            foreach ($cart as $key => $item) {
                $product = Product::where('id', $item->product_id)->first();
                $data[$key] = $product;
            }
            $total = $cart->sum('price');

            if ($request['coupon']) {
                $coupons = Coupon::where('code', '=', $request['coupon'])->first();
                if ($coupons) {
                    // dd($coupons);
                    $totalTax = ($total * 0.05) + $total - $coupons->price;
                    $coupon_code = $coupons->code;
                    $coupon_discount = $coupons->price;
                } else {

                    $totalTax = ($total * 0.05) + $total;
                    $coupon_code = null;
                    $coupon_discount = null;
                }
            } else {
                $totalTax = ($total * 0.05) + $total;
                $coupon_code = null;
                $coupon_discount = null;
            }
            $quantity = $cart->sum('quantity');

            $success_url = action('HomeController@index');
            $order_note = $request['note'] ?: '';
            // $utf8 = mb_convert_encoding(bzcompress(serialize($cart), 9), 'UTF-8', 'ISO-8859-2');
            // $order['cart'] = utf8_encode(bzcompress(serialize($cart), 9));

            
            $order = Order::create([
                'customer_email' => $request['email'],
                'customer_name' => $request['name'],
                'customer_country' => 'UAE',
                'customer_phone' => $request['phone'],
                'customer_address' => $request['address'],
                'customer_city' => $request['city'],
                'order_note' => $order_note,
                'coupon_code' => $coupon_code,
                'coupon_discount' => $coupon_discount,
                'customer_zip' => 'ABC',
                'order_number' => Str::random(10),
                'pay_amount' => $totalTax,
                // 'totalQty' => $quantity,
                'cart' => Str::random(10),
                //'cart_id' => $cart->id,
                // 'cart' => Str::random(8),
                'currency_sign' => 'AED',
                'currency_value' => '1',
                'totalQty' => $totalQty,
                'payment_status' => "pending",
                'status' => "pending",
                'shipping_cost' => 0.0,
                'shipping_name' => $request['name'],
                'shipping_country' => 'UAE',
                'shipping_email' => $request['email'],
                'shipping_phone' => $request['phone'],
                'shipping_address' => $request['street'],
                'shipping_city' => $request['address'],

                'shipping_zip' => 'shipping_zip',
                'tax' => '0.05',
                'product_id' => $id_product,
            ]);
// dd($order);
            $notification = new Notification();
            $notification->order_id = $order->id;
            $notification->save();
            // dd($order);

            foreach ($cart as $key => $item) {
                $prod = Product::where('id', $item->product_id)->first();
                $cart_item_att = DB::table('cart_item_attributes')->where('cart_item_id', $item->id)->get();
                $attrArr = [];
    
                foreach ($cart_item_att as $key => $attr) {
                    $attrArr[$key]['id'] = $attr->attribute_id;
                    $attrArr[$key]['value'] = $attr->attribute_value;
                }
                $jsonAttr = json_encode($attrArr);
                
                $productOrder = ProductsOrdered::create([
                    'product_photot' => $prod->photo,
                    'vendor_status' => 'pending',
                    'product_title' => $prod->name,
                    'detais' => $item->quantity,
                    'total_price' => $item->price,
                    'order_number' => $order->order_number,
                    'attribute' => $jsonAttr,
                ]);
                
                 $orderItem = new OrderItem();
                    $orderItem->order_id = $order->id;
                    $orderItem->product_id = $item->product_id;
                    $orderItem->quantity = $item->quantity;
                    $orderItem->save();
                
                 $countBeforeUpdate = DB::table('cart_item_attributes')
                    ->where('cart_item_id', $item->id)
                    ->count();
                
                        // Update cart_item_attributes with the respective cart_item_id to link them to the order_item
                        DB::table('cart_item_attributes')
                            ->where('cart_item_id', $item->id)
                            ->update(['order_item_id' => $orderItem->id]);
                
                $item->destroy($item->id);
            }
            
           
            

            Session::put('user_number_id', '');
            
            
            $msg = "Hello " . $request['name'] . ", your order details are:\n";
            foreach ($cart as $key => $item) {
                // ... (existing code)
                $cart_item_att = DB::table('cart_item_attributes')->where('cart_item_id', $item->id)->get();
                $attrArr = [] ;
                
                foreach ($cart_item_att as $key => $attr) {
                    $attributeOption = AttributeOption::find($attr->attribute_id);
            
                    $attrArr[$key]['id'] = $attr->attribute_id;
                    $attrArr[$key]['name'] = $attributeOption ? $attributeOption->attribute->name : __('Deleted');
                    $attrArr[$key]['value'] = $attr->attribute_value;
                }
                
                
                // dd($attrArr);
                $msg .= "\n\nProduct: " . $prod->name .
                    "\nQuantity: " . $item->quantity .
                    "\nPrice: " . $item->price .
                    "\nAttributes:\n" ;
                    
                        foreach ($attrArr as $attr) {
                            $msg .= "- " . $attr['name'] . ": " . $attr['value'] . "\n";
                        }
                                
            }
            
            $msg .= "\n\nYour Order has been placed Successfully\nThank you.";
            
            

            
        
        
                $gs = Generalsetting::findOrFail(1);
        
                $to = $request['email'];

                $subject = 'Your order ' . $order->order_number . ' has been placed Successfully!';
                // $msg = "Hello " . $user_email->name . ", your order is : "  . $orderItem->quantity. " item of "  . $productOrder->product_title . "\n Thank you for shopping with us.";
                $headers = 'From: ' . $gs->from_name . ' <' . $gs->from_email . ">\r\n";
                $headers .= 'Reply-To: ' . $gs->from_email . "\r\n";
                $headers .= 'X-Mailer: PHP/' . phpversion();
                $additionalParams = '-f' . $gs->from_email;
                mail($to, $subject, $msg, $headers, $additionalParams);

            
            
            // CartItem::where('cart_id', $cartFirst->id)->delete();
    
            // // Delete the cart itself
            // Cart::where('id', $cartFirst->id)->delete();

            return redirect($success_url)->with('success', trans('msg.M004'));
        }
        $msg = 'Please Try Again place order!';
        
      

        return redirect()->back()->with('error', $msg);
    }
    
     public function callback(Request $request)
    {  
        
        dd($request);
        $apiKey = 'rLtt6JWvbUHDDhsZnfpAhpYk4dxYDQkbcPTyGaKp2TYqQgG7FGZ5Th_WD53Oq8Ebz6A53njUoo1w3pjU1D4vs_ZMqFiz_j0urb_BH9Oq9VZoKFoJEDAbRZepGcQanImyYrry7Kt6MnMdgfG5jn4HngWoRdKduNNyP4kzcp3mRv7x00ahkm9LAK7ZRieg7k1PDAnBIOG3EyVSJ5kK4WLMvYr7sCwHbHcu4A5WwelxYK0GMJy37bNAarSJDFQsJ2ZvJjvMDmfWwDVFEVe_5tOomfVNt6bOg9mexbGjMrnHBnKnZR1vQbBtQieDlQepzTZMuQrSuKn-t5XZM7V6fCW7oP-uXGX-sMOajeX65JOf6XVpk29DP6ro8WTAflCDANC193yof8-f5_EYY-3hXhJj7RBXmizDpneEQDSaSz5sFk0sV5qPcARJ9zGG73vuGFyenjPPmtDtXtpx35A-BVcOSBYVIWe9kndG3nclfefjKEuZ3m4jL9Gg1h2JBvmXSMYiZtp9MR5I6pvbvylU_PP5xJFSjVTIz7IQSjcVGO41npnwIxRXNRxFOdIUHn0tjQ-7LwvEcTXyPsHXcMD8WtgBh-wxR8aKX7WPSsT1O8d8reb2aR7K3rkV3K82K_0OgawImEpwSvp9MNKynEAJQS6ZHe_J_l77652xwPNxMRTMASk1ZsJL';
        $postFields = [
            'Key'     => $request->paymentId,
            'KeyType' => 'paymentId'
            ];
            $response = $fatoorahServices->callAPI("https://apitest.myfatoorah.com/v2/getPaymentStatus", $apiKey, $postFields);
            $response = json_decode($response);
            if(!isset($response->Data->InvoiceId))
                return response()->json(["error" => 'error','status' =>false],404);
                $InvoiceId =  $response->Data->InvoiceId  ;// get your order by payment_id
                if($response->IsSuccess==true){
                    if($response->Data->InvoiceStatus=="Paid")//||$response->Data->InvoiceStatus=='Pending'
                    if( $your_order_total_price==$response->Data->InvoiceValue){

                    /**
                     * 
                     * The payment has been completed successfully. You can change the status of the order
                     * 
                     */

                    }
                }

                return response()->json(["error" => 'error','status' =>false],404);
    }


    
     public function ngeniusPayment(Request $request){
        // dd($request); 
        $client = new Client();  // Create a new Guzzle HTTP client
        $fatoorahServices = new FatoorahServices($client);
        try {
            
            if (Session::get('user_number_id')) {
                
                $cart = CartQust::where('user_number_id', '=', Session::get('user_number_id'))->get();
                
                if($cart){
    
                    foreach ($cart as $key => $item) {
                        $product = Sale::where('product_id' , $item->product_id)->first();
                        $productStock = Product::where('id',$item->product_id)->first();
                        $updateStockData = [
                            'stock' => $productStock->stock - $item->quantity,
                        ];
                        $productStock->update($updateStockData);
                        $addSalse['product_id'] = $item->product_id;
                        $addSalse['quantity'] = $item->quantity;
                        if(isset($product)){
                            $quantityData = [
                                'quantity' => $item->quantity + $product->quantity,
                            ];
                            $product->update($quantityData);
                        }else{
                            $sales = Sale::create($addSalse);
                        }
    
                    }
                }

                $totalQty = $cart->sum('quantity');
                foreach ($cart as $key => $item) {
                    $product = Product::where('id', $item->product_id)->first();
                    $data[$key] = $product;
                }
                
                $total = $cart->sum('price');
    
                if ($request['coupon']) {
                    $coupons = Coupon::where('code', '=', $request['coupon'])->first();
                    if ($coupons) {
                        // dd($coupons);
                        $totalTax = ($total * 0.05) + $total - $coupons->price;
                        $coupon_code = $coupons->code;
                        $coupon_discount = $coupons->price;
                    } else {
    
                        $totalTax = ($total * 0.05) + $total;
                        $coupon_code = null;
                        $coupon_discount = null;
                    }
                } else {
                    $totalTax = ($total * 0.05) + $total;
                    $coupon_code = null;
                    $coupon_discount = null;
                }
                
                $quantity = $cart->sum('quantity');
                $success_url = action('HomeController@index');
                $order_note = $request['note'] ?: '';

                
                $orderData =[
                    'customer_email' => $request['email'],
                    'customer_name' => $request['name'],
                    'customer_country' => 'UAE',
                    'customer_phone' => $request['phone'],
                    'customer_address' => $request['address'],
                    'customer_city' => $request['city'],
                    'order_note' => $order_note,
                    'coupon_code' => $coupon_code,
                    'coupon_discount' => $coupon_discount,
                    'customer_zip' => 'ABC',
                    'order_number' => Str::random(10),
                    'pay_amount' => $totalTax,
                    // 'totalQty' => $quantity,
                    'cart' => Str::random(10),
                    //'cart_id' => $cart->id,
                    // 'cart' => Str::random(8),
                    'currency_sign' => 'AED',
                    'currency_value' => '1',
                    'totalQty' => $totalQty,
                    'payment_status' => "pending",
                    'status' => "pending",
                    'shipping_cost' => 0.0,
                    'shipping_name' => $request['name'],
                    'shipping_country' => 'UAE',
                    'shipping_email' => $request['email'],
                    'shipping_phone' => $request['phone'],
                    'shipping_address' => $request['street'],
                    'shipping_city' => $request['address'],
    
                    'shipping_zip' => 'shipping_zip',
                    'tax' => '0.05',
                ];
                
                
                
                $data = [
               "CustomerName" => 'raghad',
                "Notificationoption"=> "LNK",  
                "Invoicevalue" =>$totalTax,
                "CustomerEmail" => 'raghad@gmail.com',     
                "CalLBackUrl"=>'https://domain.com/callback',
                "Errorurl"=> 'https://domain.com/error',  
                "Languagn"=> 'en',
               "DisplayCurrencyIna"=>'AED'
              ];
                
               
               
               $response = $fatoorahServices->sendPayment($data);
        dd($response);
            if(isset($response['IsSuccess']))
            if($response['IsSuccess']==true){

            $InvoiceId  = $response['Data']['InvoiceId']  ; 
            $InvoiceURL = $response['Data']['InvoiceURL'] ;
              
        }
            return redirect($response['Data']['InvoiceURL']);

    
                $order = Order::create($orderData);
                
                $order->order_reference = $order_reference;
                $order->save();

                $notification = new Notification();
                $notification->order_id = $order->id;
                $notification->save();
    
                foreach ($cart as $key => $item) {
                    $prod = Product::where('id', $item->product_id)->first();
                    $cart_item_att = DB::table('cart_item_attributes')->where('cart_item_id', $item->id)->get();
                    $attrArr = [];
        
                    foreach ($cart_item_att as $key => $attr) {
                        $attrArr[$key]['id'] = $attr->attribute_id;
                        $attrArr[$key]['value'] = $attr->attribute_value;
                    }
                    $jsonAttr = json_encode($attrArr);
                    
                    $productOrderData =[
                        'product_photot' => $prod->photo,
                        'vendor_status' => 'pending',
                        'product_title' => $prod->name,
                        'detais' => $item->quantity,
                        'total_price' => $item->price,
                        'order_number' => $order->order_number,
                        'attribute' => $jsonAttr,
                    ];
                    $productOrder = ProductsOrdered::create($productOrderData);
                    $item->destroy($item->id);
                    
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
    
                Session::put('user_number_id', '');

                // dd($cart,$orderData,$totalQty,$quantity,$quantityData ?? '',$updateStockData);

                return redirect($order_paypage_url);
                // dd($firstStageResponseData, $order_reference,$order_paypage_url);
            
            }
            
             $msg = 'Please Try Again place order!';
            return redirect()->back()->with('error', $msg);
        }
        catch (\Exception $e){
            $msg = 'ERROR: Something went wrong!';
            info($e);
            return redirect()->back()->with('error', $msg);
        }
    }
    
    public function successfulPayment(Request $request){
        dd($request);
    }
    
    public function canceledPayment(Request $request){
        dd($request);
    }



 public function storeCash(Request $request)
    {
        // dd($request);
        $user = Auth::guard('web')->user();
        $user_email = null ;
        if($user)
        $user_email = User::findOrFail($user->id);
        
        // dd($request);
        $latitude = "ABC";
        $addAddress['name'] = $request['name'];
        $addAddress['phone'] = $request['phone'] ?: '';
        $addAddress['latitude'] = $latitude;
        $addAddress['longitude'] = $latitude;
        $addAddress['country'] = 'UAE';
        $addAddress['city'] = $request['address'] ?: '';
        $addAddress['street'] = $request['street'] ?: '';
        $addAddress['postal_code'] = '123';
        $addAddress['note'] = $request['note'];
        $addAddress['user_id'] = $user->id;
        $addAddress['isValidAddress'] = 1;

        $user_address = UserAddresses::create($addAddress);

        $address_id = $user_address['id'];

        $cart = MyCart::where('user_id', $user->id)->get();
        $cartFirst = MyCart::where('user_id', $user->id)->first();

        // $cart = CartQust::where('user_number_id' , '=' , Session::get('user_number_id'))->get();

        // $totalQty = CartItem::where('cart_id', $cart->id)->sum('quantity');
        $cartITem = CartItem::where('cart_id', $cartFirst->id)->get();
        // dd($cartITem);

        if($cartITem){

            foreach ($cartITem as $key => $item) {
                $product = Sale::where('product_id' , $item->product_id)->first();
                $productStock = Product::where('id',$item->product_id)->first();
                $productStock->update([
                    'stock' => $productStock->stock - $item->quantity,
                ]);
                $addSalse['product_id'] = $item->product_id;
                $addSalse['quantity'] = $item->quantity;
                if(isset($product)){
                    $product->update([
                        'quantity' => $item->quantity + $product->quantity,
                    ]);
                }else{
                    $sales = Sale::create($addSalse);
                }
            }
        }

        // dd($cartItem);

        $totalQty = $cartITem->sum('quantity');
        // dd($totalQty);
        $total = $cartITem->sum('price');

        // dd($total);

        if ($request['coupon']) {
            $coupons = Coupon::where('code', '=', $request['coupon'])->first();
            if ($coupons) {
                // dd($coupons);
                $totalTax = ($total * 0.05) + $total - $coupons->price;
                $coupon_code = $coupons->code;
                $coupon_discount = $coupons->price;
            } else {

                $totalTax = ($total * 0.05) + $total;
                $coupon_code = null;
                $coupon_discount = null;
            }
        } else {
            $totalTax = ($total * 0.05) + $total;
            $coupon_code = null;
            $coupon_discount = null;
        }
        $quantity = $cart->sum('quantity');

        $success_url = action('HomeController@index');
        $order_note = $request['note'] ?: '';


        $success_url = action('HomeController@index');

        $order = Order::create([
            'user_id' => $user->id,
            'address_id' => $address_id,
            'customer_email' => $user->email,
            'customer_name' => $user->name,
            'customer_country' => 'UAE',
            'customer_phone' => $user->phone ?? $request['phone'],
            'customer_address' => $user->address,
            'customer_city' => $user->city,
            'customer_zip' => $request['postal_code'],
            'order_number' => Str::random(10),
            'pay_amount' => $totalTax,
            // 'totalQty' => $quantity,
            // 'cart' => Str::random(10),
            // 'cart' =>  mb_convert_encoding(bzcompress(serialize($cart), 9), 'UTF-8', 'ISO-8859-2'),
            'cart' => Str::random(10),
            'cart_id' => $cartFirst->id,

            'currency_sign' => 'AED',
            'currency_value' => '1',
            'payment_status' => "pending",
            'totalQty' => $totalQty,
            'status' => "pending",
            'shipping_cost' => 0.0,
            'shipping_name' => $request['name'],
            'shipping_country' => 'UAE',
            'shipping_email' => $request['email'],
            'shipping_phone' => $request['phone'],
            'shipping_address' => $request['street'],
            'shipping_city' => $request['address'],
            'shipping_zip' => $request['postal_code'],
            'tax' => '0.05',
        ]);



        foreach ($cartITem as $item) {
            $prod = Product::where('id', $item->product_id)->first();
            $cart_item_att = DB::table('cart_item_attributes')->where('cart_item_id', $item->id)->get();
            $attrArr = [];

            foreach ($cart_item_att as $key => $attr) {
                $attrArr[$key]['id'] = $attr->attribute_id;
                $attrArr[$key]['value'] = $attr->attribute_value;
            }
            $jsonAttr = json_encode($attrArr);
            
            $productOrder = ProductsOrdered::create([
                'product_photot' => $prod->photo,
                'vendor_status' => 'pending',
                'product_title' => $prod->name,
                'detais' => $item->quantity,
                'total_price' => $item->price,
                'order_number' => $order->order_number,
                'attribute' => $jsonAttr,

            ]);

            $prod = Product::where('id', $item->product_id)->first();

            // dd($prod);

            $x = $prod['stock'];
            // dd($x);
            if (!empty($x)) {

                $x = (int)$x;
                $x = $x - $item['quantity'];
                $prod->update([
                    'stock' => $x,
                ]);
            }
            $y = $cartFirst->total;
            $y = $y - $item['price'];
            $cartFirst->update([
                'total' => $y,
            ]);
            $id = $item->id;
            // dd($id);
            $item->destroy($id);
        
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
        $cartFirst->update([
            'total' => 0,
        ]);
        $gs = Generalsetting::findOrFail(1);

            // try {
                
                 $msg = " ";
             
                
                 foreach ($cartITem as $item) {
                     
                    $cart_item_attributes = CartItemAttribute::where('cart_item_id', $item->id)->get();
                    
                     $attributesString = '';
                    foreach ($cart_item_attributes as $attribute) {
                        $attributeOption = AttributeOption::find($attribute->attribute_id);
                
                        // dd($attributeOption);
                
                        if ($attributeOption) {
                            $attributesString .= $attributeOption->attribute->name . ': ' . $attribute->attribute_value . "\n";
                        }
                    }
                
                
                $msg .= "\n\nProduct: " . $prod->name .
                        "\nQuantity: " . $item->quantity .
                        "\nPrice: " . $item->price .
                        "\nAttributes:\n" . $attributesString;
                        
                    }
                
                 $msg .= "\n\nYour Order has been placed Successfully\nThank you.";

                
                if ($request['email'])
                    $to = $request['email'];
                else
                    $to = $user_email->email;
                $subject = 'Your order ' . $order->order_number . ' has been placed Successfully!';
                // $msg = "Hello " . $user_email->name . ", your order is : "  . $orderItem->quantity. " item of "  . $productOrder->product_title . "\n Thank you for shopping with us.";
                $headers = 'From: ' . $gs->from_name . ' <' . $gs->from_email . ">\r\n";
                $headers .= 'Reply-To: ' . $gs->from_email . "\r\n";
                $headers .= 'X-Mailer: PHP/' . phpversion();
                $additionalParams = '-f' . $gs->from_email;
                mail($to, $subject, $msg, $headers, $additionalParams);
                
                
         
            // } catch (\Throwable $th) {
            //     //throw $th;
            // }
        


        $cartItem = CartItem::where('cart_id', $cartFirst->id)->get();

         $array = [
                'user' => User::find($user->id),
                'title' => 'Place Order',
                'type' => 'Order',
                'product_id' => $request->product_id ?? Null,
                'order_id' => $order->id ?? Null,
                'message' => str_replace('{order_number}', $order->order_number, trans("notification.Your are place an order successfully with {order_number} number")),
                'body' => str_replace('{order_number}', $order->order_number, trans("notification.Your are place an order successfully with {order_number} number")),
            ];
            
        $this->notification($array);
        
        // dd($cart);
        
        // $cart = MyCart::where("user_id", $user->id)->first();
        
        CartItem::where('cart_id', $cartFirst->id)->delete();

        // Delete the cart itself
        Cart::where('id', $cartFirst->id)->delete();
            
        return redirect($success_url)->with('success', trans('msg.M003'));
    }


    // public function storeCash(Request $request)
    // {
    //     // dd($request);
    //     $user = Auth::guard('web')->user();
    //     // dd($request);
    //     $latitude = "ABC";
    //     $addAddress['name'] = $request['name'];
    //     $addAddress['phone'] = $request['phone'] ?: '';
    //     $addAddress['latitude'] = $latitude;
    //     $addAddress['longitude'] = $latitude;
    //     $addAddress['country'] = 'UAE';
    //     $addAddress['city'] = $request['address'] ?: '';
    //     $addAddress['street'] = $request['street'] ?: '';
    //     $addAddress['postal_code'] = '123';
    //     $addAddress['note'] = $request['note'];
    //     $addAddress['user_id'] = $user->id;
    //     $addAddress['isValidAddress'] = 1;

    //     $user_address = UserAddresses::create($addAddress);

    //     $address_id = $user_address['id'];

    //     $cart = Cart::where('user_id', $user->id)->get();
    //     $cartFirst = Cart::where('user_id', $user->id)->first();

    //     // $cart = CartQust::where('user_number_id' , '=' , Session::get('user_number_id'))->get();

    //     // $totalQty = CartItem::where('cart_id', $cart->id)->sum('quantity');
    //     $cartITem = CartItem::where('cart_id', $cartFirst->id)->get();
    //     // dd($cartITem);

    //     if($cartITem){

    //         foreach ($cartITem as $key => $item) {
    //             $product = Sale::where('product_id' , $item->product_id)->first();
    //             $productStock = Product::where('id',$item->product_id)->first();
    //             $productStock->update([
    //                 'stock' => $productStock->stock - $item->quantity,
    //             ]);
    //             $addSalse['product_id'] = $item->product_id;
    //             $addSalse['quantity'] = $item->quantity;
    //             if(isset($product)){
    //                 $product->update([
    //                     'quantity' => $item->quantity + $product->quantity,
    //                 ]);
    //             }else{
    //                 $sales = Sale::create($addSalse);
    //             }
    //         }
    //     }

    //     // dd($cartItem);

    //     $totalQty = $cartITem->sum('quantity');
    //     // dd($totalQty);
    //     $total = $cartITem->sum('price');

    //     // dd($total);

    //     if ($request['coupon']) {
    //         $coupons = Coupon::where('code', '=', $request['coupon'])->first();
    //         if ($coupons) {
    //             // dd($coupons);
    //             $totalTax = ($total * 0.05) + $total - $coupons->price;
    //             $coupon_code = $coupons->code;
    //             $coupon_discount = $coupons->price;
    //         } else {

    //             $totalTax = ($total * 0.05) + $total;
    //             $coupon_code = null;
    //             $coupon_discount = null;
    //         }
    //     } else {
    //         $totalTax = ($total * 0.05) + $total;
    //         $coupon_code = null;
    //         $coupon_discount = null;
    //     }
    //     $quantity = $cart->sum('quantity');

    //     $success_url = action('HomeController@index');
    //     $order_note = $request['note'] ?: '';


    //     $success_url = action('HomeController@index');

    //     $order = Order::create([
    //         'user_id' => $user->id,
    //         'address_id' => $address_id,
    //         'customer_email' => $user->email,
    //         'customer_name' => $user->name,
    //         'customer_country' => 'UAE',
    //         'customer_phone' => $user->phone ?? $request['phone'],
    //         'customer_address' => $user->address,
    //         'customer_city' => $user->city,
    //         'customer_zip' => $request['postal_code'],
    //         'order_number' => Str::random(10),
    //         'pay_amount' => $totalTax,
    //         // 'totalQty' => $quantity,
    //         // 'cart' => Str::random(10),
    //         // 'cart' =>  mb_convert_encoding(bzcompress(serialize($cart), 9), 'UTF-8', 'ISO-8859-2'),
    //         'cart' => Str::random(10),
    //         'cart_id' => $cartFirst->id,

    //         'currency_sign' => 'AED',
    //         'currency_value' => '1',
    //         'payment_status' => "pending",
    //         'totalQty' => $totalQty,
    //         'status' => "pending",
    //         'shipping_cost' => 0.0,
    //         'shipping_name' => $request['name'],
    //         'shipping_country' => 'UAE',
    //         'shipping_email' => $request['email'],
    //         'shipping_phone' => $request['phone'],
    //         'shipping_address' => $request['street'],
    //         'shipping_city' => $request['address'],
    //         'shipping_zip' => $request['postal_code'],
    //         'tax' => '0.05',
    //     ]);



    //     foreach ($cartITem as $item) {
    //         $prod = Product::where('id', $item->product_id)->first();
    //         $cart_item_att = DB::table('cart_item_attributes')->where('cart_item_id', $item->id)->get();
    //         $attrArr = [];

    //         foreach ($cart_item_att as $key => $attr) {
    //             $attrArr[$key]['id'] = $attr->attribute_id;
    //             $attrArr[$key]['value'] = $attr->attribute_value;
    //         }
    //         $jsonAttr = json_encode($attrArr);
            
    //         $productOrder = ProductsOrdered::create([
    //             'product_photot' => $prod->photo,
    //             'vendor_status' => 'pending',
    //             'product_title' => $prod->name,
    //             'detais' => $item->quantity,
    //             'total_price' => $item->price,
    //             'order_number' => $order->order_number,
    //             'attribute' => $jsonAttr,

    //         ]);

    //         $prod = Product::where('id', $item->product_id)->first();

    //         // dd($prod);

    //         $x = $prod['stock'];
    //         // dd($x);
    //         if (!empty($x)) {

    //             $x = (int)$x;
    //             $x = $x - $item['quantity'];
    //             $prod->update([
    //                 'stock' => $x,
    //             ]);
    //         }
    //         $y = $cartFirst->total;
    //         $y = $y - $item['price'];
    //         $cartFirst->update([
    //             'total' => $y,
    //         ]);
    //         $id = $item->id;
    //         // dd($id);
    //         $item->destroy($id);
    //     }
    //     $cartFirst->update([
    //         'total' => 0,
    //     ]);
    //     $gs = Generalsetting::findOrFail(1);

    //     if ($gs->is_smtp == 1) {
    //         $email = EmailTemplate::where('id', 1)->first();

    //         $data = [
    //             'to' => $request['email'],
    //             'subject' => $email->email_subject,
    //             'body' => "Hello ! " . $order->customer_name . "<br>Your order Number is " . $order->order_number . "<br> Your Order has been placed <br>Successfully <br>Thank you.",
    //         ];

    //         $mailer = new GeniusMailer();
    //         $mailer->sendCustomMail($data);
    //     } else {
    //         $email = EmailTemplate::where('id', 1)->first();

    //         $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";

    //         $email_body = "Hello  " . $order->customer_name . "," . "\n Your order Number is " . $order->order_number . "." . "\n Your Order has been placed Successfully" . "\n Thank you.";
    //         try {
    //             // mail($request['email'], $email->email_subject, $email_body, $headers);
    //             mail($request['email'], $email->email_subject, $email_body, $headers);

    //         } catch (\Throwable $th) {
    //             //throw $th;
    //         }
    //     }


    //     $cartItem = CartItem::where('cart_id', $cartFirst->id)->get();

    //      $array = [
    //             'user' => User::find($user->id),
    //             'title' => 'Place Order',
    //             'type' => 'Order',
    //             'product_id' => $request->product_id ?? Null,
    //             'order_id' => $order->id ?? Null,
    //             'message' => str_replace('{order_number}', $order->order_number, trans("notification.Your are place an order successfully with {order_number} number")),
    //             'body' => str_replace('{order_number}', $order->order_number, trans("notification.Your are place an order successfully with {order_number} number")),
    //         ];
            
    //     $this->notification($array);
            
    //     return redirect($success_url)->with('success', trans('msg.M003'));
    // }

   

    public function check(Request $request){

        $validated = $request->validate([
            'coupon' => 'required',
        ]);

        $coupons = Coupon::where('code' , '=' , $request->coupon)->first();

        if($coupons){
            // dd($request);
            $total = $request->totaocoupon - $coupons->price;
            $msg = 'Your Coupon is valid and your order after apply coupon is : ' . $total;
            return redirect()->back()->with('success', $msg);


        }else{
            $msg = 'Your Coupon ' . $request->coupon . ' is invalid !';
            return redirect()->back()->with('error', $msg);

        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
     
     
    public function show($id)
    {
        if (!Order::where('id', $id)->exists()) {
            return redirect()->route('admin.dashboard')->with('unsuccess', __('Sorry the page does not exist.'));
        }
        $order = Order::findOrFail($id);
        $cartProdOrder = ProductsOrdered::where('order_number', $order->order_number)->get();

        //$cart = unserialize(bzdecompress(utf8_decode($order->cart)));
        $cart = [];

       

        $attribute_ids = [];
        $cartProd = [];

        $attributes = DB::table('cart_items')->where('cart_id', $order->cart_id)->get();
        
        
        foreach ($cartProdOrder as $cart_value) {
            $product = DB::table('products')->where('name', "$cart_value->product_title")->first();
            $attr = json_decode($cart_value->attribute, true);
             $attribute_values = [];
            foreach ($attr as $item) {
                $attributeOption = DB::table('attribute_options')->where('id', $item['id'])->first();

                $attributes_name = DB::table('attributes')->where('id', $attributeOption->attribute_id)->first();

                array_push($attribute_values, [
                    'attribute_value' => $item['value'],
                    'attribute_id' => $item['id'],
                    'attribute_name' => $attributes_name->name,

                ]);
            }
            array_push($cartProd, [
                'product_title' => $cart_value->product_title,
                'product_photot' => $cart_value->product_photot,
                'total_price' => $cart_value->total_price,
                'detais' => $cart_value->detais,
                // 'QTY' => $product->qty,
                'attribute_values' => $attribute_values,
            ]);
         
        }
        
        $wishes = "";
        if (Auth::guard('web')->check()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
        }

        $notifications = $this->notifications();
        $cartItems = $this->CartItems();
        $userId = Auth::guard('web')->user()->id;
        $cart = Cart::where('user_id', '=', $userId)->first();
        // dd($cartProd);
        return view('front.order-details', compact('order', 'cart', 'cartProd', 'attribute_values', 'notifications', 'cartItems', 'cart', 'wishes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
     public function notifications()
    {
        $userId = Auth::guard('web')->user()->id;

        $notification = AppNotifications::where('user_id', $userId)->get();

        return $notification;
    }
    
     public function CartItems()
    {

        $userId = Auth::guard('web')->user()->id;
        $cart = Cart::where('user_id', '=', $userId)->first();
        // dd($cart);
        $cartItems = DB::table('cart_items')->where('cart_id', '=', $cart->id)->get();

        // dd($data);
        // return CartItemResource::collection($data);
        if (count($cartItems) != 0) {

            foreach ($cartItems as $key => $item) {
                // dd($item);
                $product = Product::where('id', $item->product_id)->first();
                // dd($product);

                $data[$key]['name'] = $product->name;
                $data[$key]['name_ar'] = $product->name_ar;
                $data[$key]['productId'] = $product->id;
                $data[$key]['cartItemId'] = $item->id;
                $data[$key]['details'] = $product->details;
                $data[$key]['price'] = $product->price;
                $data[$key]['photo'] = $product->photo;
                $data[$key]['quantity'] = $item->quantity;
                $data[$key]['totalPrice'] = $item->price;
            }
        } else {
            $data = [];
        }

        // dd($data);
        return $data;
    }
    
    public function notification($array)
    {
        $device_tokens = [];

        foreach ($array['user']->device_tokens as $token) {

            if (!empty($token->web_token)) array_push($device_tokens, $token->web_token);
        }
        $notification = AppNotifications::create([
            'user_id' => $array['user']->id,
            'title' => $array['title'],
            'message' => $array['message'],
            'body' => $array['body'],
            'is_read' => 0,
            'type' => $array['type'],
            'product_id' => $array['product_id'] ?? Null,
            'order_id' => $array['order_id'] ?? Null,
        ]);

        $message = array(
            'notification' => $notification,
            'time' => date('H:i:s'),
            'batch' => $array['batch'] ?? 0,
            'badge' => AppNotifications::where(['user_id' => $array['user']->id, 'is_read' => 0])->count() ?? 0,
            'sound' => 'default',
            'body' => $array['body'],
            'title' => $array['title']
        );

        $fields = array(
            'registration_ids' => $device_tokens,
            'data' => $message,
            'notification' => $message
        );
        // dd($device_tokens);

        $headers = array(
            'Authorization: key=AAAAZ8qWz9g:APA91bFbX_5I3vDO6Br6K3gtzLBV5a538pd1RbHdlMApYz-GBTKzPI2zYA0R5PQ7pqvqayU0_ZJhMCYsglmWCqDqOUXKWWOyKsmmCNg89k1aPuLTXIkiHMACCHPg_9xMWXTFthmEq0NW',
            'Content-Type: application/json',
        );
        $FIREBASE_URL = 'https://fcm.googleapis.com/fcm/send';
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $FIREBASE_URL);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
            // dd($ch);
            $result = curl_exec($ch);

            // dd($result);

            if ($result === false) return false;

            curl_close($ch);

            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }
}
