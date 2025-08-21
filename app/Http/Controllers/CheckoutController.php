<?php

namespace App\Http\Controllers;

use App\CartQust;
use App\Models\Cart;
use App\AppNotifications;
use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\CartItem;
use App\Models\CartItemAttribute;
use App\Models\UserAddresses;
use App\Models\Wishlist;
use Exception;
use Illuminate\Http\Request;
use MyFatoorah\Library\API\Payment\MyFatoorahPaymentEmbedded;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use MyFatoorah\Library\MyFatoorah;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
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
            'apiKey' => config('myfatoorah.api_key'),
            'isTest' => config('myfatoorah.test_mode'),
            'countryCode' => config('myfatoorah.country_iso'),
            'merchantId' => config('myfatoorah.merchant_id'),
        ];
    }

    public function registerDomain($domain)
    {
        $merchantId = $this->mfConfig['merchantId'];
        $apiKey = $this->mfConfig['apiKey'];

        // Prepare the API endpoint
        $url = 'https://api.myfatoorah.com/v2/RegisterApplePayDomain';

        // Prepare the request payload
        $payload = [
            'DomainName' => $domain,
            'MerchantId' => $merchantId,
        ];

        // Send the POST request to MyFatoorah API
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->post($url, $payload);

        // Check the response status
        if ($response->successful()) {
            return response()->json([
                'success' => true,
                'message' => 'Domain registered successfully.',
                'data' => $response->json(),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to register domain.',
                'error' => $response->json(),
            ], $response->status());
        }
    }

    public function indexNew(Request $request)
    {
        // dd($this->registerDomain("mm8market.com"));
        $notifications = [];
        $cartItems = collect();
        $wishes = [];
        $addresses = null;
        $total = 0;

        $addToCart = 1;
        if (Auth::guard('web')->check() && !isset($request->type)) {
            $addToCart = 1;
        }

        if (!Auth::guard('web')->check()) {
            $addToCart = 0;
        }

        if (isset($request->type)) {
            $addToCart = 0;
        }

        if (Auth::guard('web')->check()) {
            $addresses = UserAddresses::where('user_id', Auth::guard('web')->user()->id)->get();
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');

            if (!isset($request->type)) {
                $userId = Auth::guard('web')->user()->id;
                $cart = Cart::where('user_id', $userId)->first();
                if ($cart) {
                    $total = $cart->total;
                    $notifications = $this->notification();
                    $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();

                    foreach ($cartItems as $cartItem) {
                        $cartItemAttribute = CartItemAttribute::where('cart_item_id', $cartItem->id)->first();
                        if ($cartItemAttribute) {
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

                try {
                    //You can replace this variable with customer Id in your system
                    $customerId = request('customerId');

                    //You can use the user defined field if you want to save card
                    $userDefinedField = config('myfatoorah.save_card') && $customerId ? "CK-$customerId" : '';

                    //Get the enabled gateways at your MyFatoorah acount to be displayed on checkout page
                    $mfObj = new MyFatoorahPaymentEmbedded($this->mfConfig);
                    $paymentMethods = $mfObj->getCheckoutGateways($total, 'AED', config('myfatoorah.register_apple_pay'));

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
                } catch (Exception $ex) {
                    $exMessage = __('myfatoorah.' . $ex->getMessage());
                    return view('myfatoorah.error', compact('exMessage'));
                }

                return  view('front.checkoutQuest', [
                    'cartItems' => $cartItems,
                    'total' => $total,
                    'addToCart' => $addToCart,
                    'addresses' => $addresses,
                    'wishes' => $wishes,
                    'notifications' => $notifications,
                    'paymentMethods' => $paymentMethods,
                    'userDefinedField' => $userDefinedField,
                    'mfSession' => $mfSession,
                    'jsDomain' => $jsDomain,
                ]);
            }
        }

        if (Session::get('user_number_id')) {
            $cartItems = CartQust::with(['attribute', 'product'])->where('user_number_id', Session::get('user_number_id'))->get();
            $total = $cartItems->sum('price');

            foreach ($cartItems as $cartItem) {
                $cartItemAttribute = CartItemAttribute::where('cart_item_id', $cartItem->id)->first();
                if ($cartItemAttribute) {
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

        try {
            //You can replace this variable with customer Id in your system
            $customerId = request('customerId');

            //You can use the user defined field if you want to save card
            $userDefinedField = config('myfatoorah.save_card') && $customerId ? "CK-$customerId" : '';

            //Get the enabled gateways at your MyFatoorah acount to be displayed on checkout page
            $mfObj = new MyFatoorahPaymentEmbedded($this->mfConfig);
            $paymentMethods = $mfObj->getCheckoutGateways($total, 'AED', config('myfatoorah.register_apple_pay'));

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
        } catch (Exception $ex) {
            $exMessage = __('myfatoorah.' . $ex->getMessage());
            return view('myfatoorah.error', compact('exMessage'));
        }

        return  view('front.checkoutQuest', [
            'cartItems' => $cartItems,
            'total' => $total,
            'addToCart' => $addToCart,
            'addresses' => $addresses,
            'wishes' => $wishes,
            'notifications' => $notifications,
            'paymentMethods' => $paymentMethods,
            'userDefinedField' => $userDefinedField,
            'mfSession' => $mfSession,
            'jsDomain' => $jsDomain,
        ]);
    }

    public function notification()
    {
        $userId = Auth::guard('web')->user()->id;
        $notification = AppNotifications::where('user_id', $userId)->orderBy('created_at', 'desc')->limit(10)->get();
        return $notification;
    }
}
