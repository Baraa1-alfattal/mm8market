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
            $item->destroy($id);
        }
        $cartFirst->update([
            'total' => 0,
        ]);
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
                try {
                    mail($request['email'], $email->email_subject, $email_body, $headers);
                } catch (\Throwable $th) {
                    //throw $th;
                }

            }


        $cartItem = CartItem::where('cart_id', $cartFirst->id)->get();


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
            ]);

            $notification = new Notification();
            $notification->order_id = $order->id;
            $notification->save();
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
                try {
                    mail($request['email'], $email->email_subject, $email_body, $headers);
                } catch (\Throwable $th) {
                    // throw $th;
                }
            }


            return redirect($success_url)->with('success', trans('msg.M004'));
        }
        $msg = 'Please Try Again place order!';

        return redirect()->back()->with('error', $msg);
    }

    public function storeCash(Request $request)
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
            $item->destroy($id);
        }
        $cartFirst->update([
            'total' => 0,
        ]);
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
            try {
                mail($request['email'], $email->email_subject, $email_body, $headers);
            } catch (\Throwable $th) {
                //throw $th;
            }
        }


        $cartItem = CartItem::where('cart_id', $cartFirst->id)->get();


        return redirect($success_url)->with('success', trans('msg.M003'));
    }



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
}
