<?php

namespace App\Http\Controllers;

use App\AppNotifications;
use App\CartQust;
use App\Models\AttributeOption;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\CartItemAttribute;
use App\Models\Attribute;
use App\Models\UserAddresses;
use App\ProductsOrdered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Contracts\View\View;
use MyFatoorah\Library\MyFatoorah;
use MyFatoorah\Library\API\Payment\MyFatoorahPayment;
use MyFatoorah\Library\API\Payment\MyFatoorahPaymentEmbedded;
use MyFatoorah\Library\API\Payment\MyFatoorahPaymentStatus;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class MyFatoorahController extends Controller
{
    /**
     * @var array
     */
    public $mfConfig = [];

    /**
     * Initiate MyFatoorah Configuration
     */
    public function __construct()
    {
        $this->mfConfig = [
            'apiKey'      => config('myfatoorah.api_key'),
            'isTest'      => config('myfatoorah.test_mode'),
            'countryCode' => config('myfatoorah.country_iso'),
        ];
    }

    /**
     * Redirect to MyFatoorah Invoice URL
     * Provide the index method with the order id and (payment method id or session id)
     *
     * @return Response
     */
    public function index(Request $request)
    {
        info('index');
        info('total: ' . $request->total);
        info($request->all());
        
        try {
            //For example: pmid=0 for MyFatoorah invoice or pmid=1 for Knet in test mode
            $paymentId = $request->pmid ?: 0;
            $sessionId = $request->sid ?: null;

            $address = explode(", ", $request->address);
            $city = $address[0];
            $street = $address[1];
            $building = $address[2];
            $area = $address[3];

            $address_id = UserAddresses::first()->id;
            if (UserAddresses::where('city', $city)->where('street', $street)->where('floor', $building)->where('building', $area)->exists()) {
                $address_id = UserAddresses::where('city', $city)->where('street', $street)->where('floor', $building)->where('building', $area)->first()->id;
            }

            $order = [
                'userId' => $request->userId,
                'address_id' => $address_id,
                'currency' => 'AED',
                'amount' => $request->total,
                'name' => $request->name,
                'email' => $request->email,
                'code' => $request->code,
                'phone' => $request->phone,
                'couponCode' => $request->couponCode,
                'addToCart' => $request->addToCart,
            ];
            $curlData = $this->getPayLoadData($order);

            $mfObj = new MyFatoorahPayment($this->mfConfig);
            $payment = $mfObj->getInvoiceURL($curlData, $paymentId, $order, $sessionId);

            return redirect($payment['invoiceURL']);
        } catch (Exception $ex) {
            $exMessage = __('myfatoorah.' . $ex->getMessage());
            return response()->json(['IsSuccess' => 'false', 'Message' => $exMessage]);
        }
    }

    /**
     * Example on how to map order data to MyFatoorah
     * You can get the data using the order object in your system
     *
     * @param int|string $orderId
     *
     * @return array
     */
    private function getPayLoadData($order)
    {
        $callbackURL = route('myfatoorah.callback');
        return [
            'CustomerName'       => $order['name'],
            'InvoiceValue'       => $order['amount'],
            'DisplayCurrencyIso' => $order['currency'],
            'CustomerEmail'      => $order['email'],
            'CallBackUrl'        => $callbackURL,
            'ErrorUrl'           => $callbackURL,
            // 'MobileCountryCode'  => $order['code'],
            'CustomerMobile'     => $order['phone'],
            'Language'           => 'en',
            'CustomerReference'  => $order['address_id'],
            'UserDefinedField'  => $order['userId'] . '-' . $order['couponCode'] . '-' . $order['addToCart'],
            'SourceInfo'        => 'Laravel ' . app()::VERSION . ' - MyFatoorah Package ' . MYFATOORAH_LARAVEL_PACKAGE_VERSION
        ];
    }

    /**
     * Get MyFatoorah Payment Information
     * Provide the callback method with the paymentId
     *
     * @return Response
     */
    public function callback()
    {
        try {
            $paymentId = request('paymentId');

            $mfObj = new MyFatoorahPaymentStatus($this->mfConfig);
            $data = $mfObj->getPaymentStatus($paymentId, 'PaymentId');

            $userDefinedField = explode("-", $data->UserDefinedField);
            $user_id = $userDefinedField[0];
            $coupon_code = $userDefinedField[1];
            $addToCart = $userDefinedField[2];

            info('callback');
            info(json_encode($data));
            if ($data->InvoiceStatus == 'Paid') {
                $newRequest = [
                    'user_id' => $user_id,
                    'coupon_code' => $coupon_code,
                    'address_id' => $data->CustomerReference,
                    'email' => $data->CustomerEmail,
                    'name' => $data->CustomerName,
                    'phone' => $data->CustomerMobile,
                    'InvoiceId' => $data->InvoiceId,
                    'total' => $data->InvoiceValue,
                    'method' => $data->InvoiceTransactions[0]->PaymentGateway
                ];
                if ($addToCart) {
                    $this->createOrderAddToCart($newRequest);
                } else {
                    $this->createOrder($newRequest);
                }

                // $message = $this->getTestMessage($data->InvoiceStatus, $data->InvoiceError);
                // $response = ['IsSuccess' => true, 'Message' => $message, 'Data' => $data];
                return redirect()->route('home')->with('success', __('Order Placed Successfully'));
            } else {
                $message = $this->getTestMessage($data->InvoiceStatus, $data->InvoiceError);
                // $response = ['IsSuccess' => 'false', 'Message' => $message];
                return redirect()->route('home')->with('error', $message);
            }
        } catch (Exception $ex) {
            $exMessage = __('myfatoorah.' . $ex->getMessage());
            // $response = ['IsSuccess' => 'false', 'Message' => $exMessage];
            return redirect()->route('home')->with('error', $exMessage);
        }
        return response()->json($response);
    }

    /**
     * Example on how to Display the enabled gateways at your MyFatoorah account to be displayed on the checkout page
     * Provide the checkout method with the order id to display its total amount and currency
     *
     * @return View
     */
    public function checkout(Request $request)
    {
        try {
            //You can get the data using the order object in your system
            $orderId = request('oid') ?: 147;
            $order   = $this->getTestOrderData($orderId);

            //You can replace this variable with customer Id in your system
            $customerId = request('customerId');

            //You can use the user defined field if you want to save card
            $userDefinedField = config('myfatoorah.save_card') && $customerId ? "CK-$customerId" : '';

            //Get the enabled gateways at your MyFatoorah acount to be displayed on checkout page
            $mfObj          = new MyFatoorahPaymentEmbedded($this->mfConfig);
            $paymentMethods = $mfObj->getCheckoutGateways($order['total'], $order['currency'], config('myfatoorah.register_apple_pay'));

            if (empty($paymentMethods['all'])) {
                throw new Exception('noPaymentGateways');
            }

            //Generate MyFatoorah session for embedded payment
            $mfSession = $mfObj->getEmbeddedSession($userDefinedField);

            //Get Environment url
            $isTest = $this->mfConfig['isTest'];
            $vcCode = $this->mfConfig['countryCode'];

            $countries = MyFatoorah::getMFCountries();
            $jsDomain  = ($isTest) ? $countries[$vcCode]['testPortal'] : $countries[$vcCode]['portal'];

            return view('myfatoorah.checkout', compact('mfSession', 'paymentMethods', 'jsDomain', 'userDefinedField'));
        } catch (Exception $ex) {
            $exMessage = __('myfatoorah.' . $ex->getMessage());
            return view('myfatoorah.error', compact('exMessage'));
        }
    }

    /**
     * Example on how the webhook is working when MyFatoorah try to notify your system about any transaction status update
     */
    public function webhook(Request $request)
    {
        try {
            //Validate webhook_secret_key
            $secretKey = config('myfatoorah.webhook_secret_key');
            if (empty($secretKey)) {
                return response(null, 404);
            }

            //Validate MyFatoorah-Signature
            $mfSignature = $request->header('MyFatoorah-Signature');
            if (empty($mfSignature)) {
                return response(null, 404);
            }

            //Validate input
            $body  = $request->getContent();
            $input = json_decode($body, true);
            if (empty($input['Data']) || empty($input['EventType']) || $input['EventType'] != 1) {
                return response(null, 404);
            }

            //Validate Signature
            if (!MyFatoorah::isSignatureValid($input['Data'], $secretKey, $mfSignature, $input['EventType'])) {
                return response(null, 404);
            }

            //Update Transaction status on your system
            $result = $this->changeTransactionStatus($input['Data']);

            return response()->json($result);
        } catch (Exception $ex) {
            $exMessage = __('myfatoorah.' . $ex->getMessage());
            return response()->json(['IsSuccess' => false, 'Message' => $exMessage]);
        }
    }

    private function changeTransactionStatus($inputData)
    {
        //1. Check if orderId is valid on your system.
        $orderId = $inputData['CustomerReference'];

        //2. Get MyFatoorah invoice id
        $invoiceId = $inputData['InvoiceId'];

        //3. Check order status at MyFatoorah side
        if ($inputData['TransactionStatus'] == 'SUCCESS') {
            $status = 'Paid';
            $error  = '';
        } else {
            $mfObj = new MyFatoorahPaymentStatus($this->mfConfig);
            $data  = $mfObj->getPaymentStatus($invoiceId, 'InvoiceId');

            $status = $data->InvoiceStatus;
            $error  = $data->InvoiceError;
        }

        $message = $this->getTestMessage($status, $error);

        //4. Update order transaction status on your system
        return ['IsSuccess' => true, 'Message' => $message, 'Data' => $inputData];
    }

    private function getTestOrderData($orderId)
    {
        return [
            'total'    => 2000,
            'currency' => 'AED'
        ];
    }

    private function getTestMessage($status, $error)
    {
        if ($status == 'Paid') {
            return 'Invoice is paid.';
        } else if ($status == 'Failed') {
            return 'Invoice is not paid due to ' . $error;
        } else if ($status == 'Expired') {
            return $error;
        }
    }

    public function createOrder($request)
    {
        DB::beginTransaction();
        $address = UserAddresses::find($request['address_id']);
        $user = User::find($request['user_id']);
        $user->update([
            'name' => $request['name'],
            'email' => $request['email'],
        ]);

        $totalQty = 1;
        $product_id = null;
        $attribute_id = null;
        $attribute_name = null;
        $attribute_value = null;

        if (Session::get('user_number_id')) {
            if (CartQust::where('user_number_id', Session::get('user_number_id'))->exists()) {
                $cartQust = CartQust::where('user_number_id', Session::get('user_number_id'))->first();

                if (CartItemAttribute::where('cart_item_id', $cartQust->id)->exists()) {
                    $cartItemAttribute = CartItemAttribute::where('cart_item_id', $cartQust->id)->first();
                    $attribute_id = $cartItemAttribute->attribute_id;
                    $attribute_value = $cartItemAttribute->attribute_value;

                    $attributeOption = AttributeOption::with(['attribute'])->find($cartItemAttribute->attribute_id);
                    if ($attributeOption) {
                        $attribute_name = $attributeOption?->attribute?->name;
                    } else {
                        $attribute = Attribute::find($cartItemAttribute->attribute_id);
                        if ($attribute) {
                            $attribute_name = $attribute->name;
                        }
                    }
                }

                $totalQty = $cartQust->quantity;
                $product_id = $cartQust->product_id;
                $attribute_id = $cartQust->attribute_id;
                $cartQust->delete();
            }
        }

        $coupon = Coupon::where('code', $request['coupon_code'])->first();
        if ($coupon) {
            $coupon->update([
                'times' => $coupon->times - 1
            ]);
        }

        $order = Order::create([
            'user_id' => $request['user_id'],
            'address_id' => $request['address_id'],
            'customer_email' => $request['email'],
            'customer_name' => $request['name'],
            'customer_country' => 'UAE',
            'customer_phone' => $request['phone'],
            'customer_address' => null,
            'customer_city' => $address->city,
            'customer_zip' => '123',
            'order_number' => Str::random(10),
            'pay_amount' => $request['total'],
            'cart' => Str::random(10),
            'cart_id' => null,
            'method' => $request['method'],
            'currency_sign' => 'AED',
            'currency_value' => '1',
            'payment_status' => '1',
            'totalQty' => $totalQty,
            'product_id' => $product_id,
            'status' => "pending",
            'shipping_cost' => 0.0,
            'shipping_name' => $request['name'],
            'shipping_country' => 'UAE',
            'shipping_email' => $request['email'],
            'shipping_phone' => $request['phone'],
            'shipping_address' => $address->street,
            'shipping_city' => $address->city,
            'shipping_zip' => '',
            'tax' => '0',
            'coupon_code' => $coupon->code ?? null,
            'coupon_discount' => $coupon->price ?? null,
        ]);

        $product = Product::find($product_id);
        ProductsOrdered::create([
            'order_number' => $order->order_number,
            'product_photot' => $product->photo,
            'product_title' => $product->name,
            'detais' => $totalQty,
            'total_price' => $request['total'],
            'vendor_status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product_id,
            'quantity' => $totalQty,
            'attribute_value' => $attribute_value,
            'attribute_name' => $attribute_name,
        ]);

        if ($attribute_id) {
            DB::table('order_attributes')->insert([
                'order_id' => $order->id,
                'attribute_id' => $attribute_id,
                'product_id' => $product_id,
            ]);
        }

        $array = [
            'user' => User::find($request['user_id']),
            'title' => 'Place Order',
            'type' => 'Order',
            'product_id' => Null,
            'message' => str_replace('{order_number}', $order->order_number, trans("notification.Your are place an order successfully with {order_number} number")),
            'body' => str_replace('{order_number}', $order->order_number, trans("notification.Your are place an order successfully with {order_number} number")),
        ];
        $this->notification($array);

        DB::commit();
        return $order;
    }

    public function createOrderAddToCart($request)
    {
        DB::beginTransaction();
        $address = UserAddresses::find($request['address_id']);
        $user = User::find($request['user_id']);
        $user->update([
            'name' => $request['name'],
            'email' => $request['email'],
        ]);

        $totalQty = 1;
        $cartItems = collect();

        $cart = Cart::where('user_id', $user->id)->first();
        if ($cart) {
            $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
            $totalQty = $cartItems->sum('quantity');

            foreach ($cartItems as $cartItem) {
                if (CartItemAttribute::where('cart_item_id', $cartItem->id)->exists()) {
                    $cartItemAttribute = CartItemAttribute::where('cart_item_id', $cartItem->id)->first();
                    $cartItem['attribute_id'] = $cartItemAttribute->attribute_id;
                    $cartItem['attribute_value'] = $cartItemAttribute->attribute_value;

                    $attributeOption = AttributeOption::with(['attribute'])->find($cartItemAttribute->attribute_id);
                    if ($attributeOption) {
                        $cartItem['attribute_name'] = $attributeOption?->attribute?->name;
                    } else {
                        $attribute = Attribute::find($cartItemAttribute->attribute_id);
                        if ($attribute) {
                            $cartItem['attribute_name'] = $attribute->name;
                        }
                    }
                }
            }
        }

        $coupon = Coupon::where('code', $request['coupon_code'])->first();
        if ($coupon) {
            $coupon->update([
                'times' => $coupon->times - 1
            ]);
        }

        $order = Order::create([
            'user_id' => $request['user_id'],
            'address_id' => $request['address_id'],
            'customer_email' => $request['email'],
            'customer_name' => $request['name'],
            'customer_country' => 'UAE',
            'customer_phone' => $request['phone'],
            'customer_address' => null,
            'customer_city' => $address->city,
            'customer_zip' => '123',
            'order_number' => Str::random(10),
            'pay_amount' => $request['total'],
            'cart' => Str::random(10),
            'cart_id' => null,
            'method' => $request['method'],
            'currency_sign' => 'AED',
            'currency_value' => '1',
            'payment_status' => '1',
            'totalQty' => $totalQty,
            'product_id' => null,
            'status' => "pending",
            'shipping_cost' => 0.0,
            'shipping_name' => $request['name'],
            'shipping_country' => 'UAE',
            'shipping_email' => $request['email'],
            'shipping_phone' => $request['phone'],
            'shipping_address' => $address->street,
            'shipping_city' => $address->city,
            'shipping_zip' => '',
            'tax' => '0',
            'coupon_code' => $coupon->code ?? null,
            'coupon_discount' => $coupon->price ?? null,
        ]);

        foreach ($cartItems as $cartItem) {
            ProductsOrdered::create([
                'order_number' => $order->order_number,
                'product_photot' => $cartItem->product->photo,
                'product_title' => $cartItem->product->name,
                'detais' => $cartItem->quantity,
                'total_price' => $cartItem->price,
                'vendor_status' => 'pending',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product->id,
                'quantity' => $cartItem->quantity,
                'attribute_value' => $cartItem->attribute_value,
                'attribute_name' => $cartItem->attribute_name,
            ]);

            if (isset($cartItem->attribute_id)) {
                DB::table('order_attributes')->insert([
                    'order_id' => $order->id,
                    'attribute_id' => $cartItem->attribute_id,
                    'product_id' => $cartItem->product->id,
                ]);
            }
        }

        $cart->delete();
        $cartItems->each->delete();

        $array = [
            'user' => User::find($request['user_id']),
            'title' => 'Place Order',
            'type' => 'Order',
            'product_id' => null,
            'message' => str_replace('{order_number}', $order->order_number, trans("notification.Your are place an order successfully with {order_number} number")),
            'body' => str_replace('{order_number}', $order->order_number, trans("notification.Your are place an order successfully with {order_number} number")),
        ];
        $this->notification($array);

        DB::commit();
        return $order;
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
            $result = curl_exec($ch);

            if ($result === false) return false;

            curl_close($ch);

            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }
}
