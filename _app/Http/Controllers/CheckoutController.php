<?php

namespace App\Http\Controllers;


use App\CartQust;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\AttributeOption;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\DB;
use Session;
use App\AppNotifications;

class CheckoutController extends Controller
{

    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::guard('web')->check()) {
                    $wishes = "";
                    if (Auth::guard('web')->check()) {
                        $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
                    }

                    $userId = Auth::guard('web')->user()->id;

                    $cart = Cart::where('user_id', '=', $userId)->first();
                    
                    $total = $cart->total;
                
                    $cartItems = $this->CartItems();

                    $attribute_values = [];
                    $notifications = $this->notification();
                    
                    foreach ($cartItems as $cartItem)
                    {
                        $attribute_ids = [];

                        $attribute = DB::table('cart_item_attributes')
                                        ->where('cart_item_id', $cartItem['cartItemId'])
                                        ->whereNull('deleted_at')
                                        ->get();

                        if ($attribute != '[]')
                        {
                            foreach ($attribute as $attributer)
                            {
                                $attributeOption = DB::table('attribute_options')->where('id', $attributer->attribute_id)->first();

                                // $attributes_name = DB::table('attributes')->where(
                                //     'id',
                                //     $attributeOption->attribute_id
                                // )->first();
                                // array_push($attribute_values, [
                                //     'cart_item_id' => $cartItem['cartItemId'],
                                //     'attribute_value' => $attributer->attribute_value,
                                //     'attribute_id' => $attributer->attribute_id,
                                //     'attribute_name' => $attributes_name->name,

                                // ]);

                                // array_push($attribute_ids, $attributer->attribute_id);
                                
                                if ($attributeOption) {
                                    $attributes_name = DB::table('attributes')->where('id', $attributeOption->attribute_id)->first();
                                    
                                    if ($attributes_name) {
                                        array_push($attribute_values, [
                                            // 'cart_item_id' => $item->id,
                                            'cart_item_id' => $cartItem['cartItemId'],
                                            'attribute_value' => $attributer->attribute_value,
                                            'attribute_id' => $attributer->attribute_id,
                                            'attribute_name' => $attributes_name->name,
                                        ]);
                                
                                        array_push($attribute_ids, $attributer->attribute_id);
                                    }
                                }
                                
                                
                            }
                        }

                        $default_attributes = DB::table('products_options_attributes')
                                            ->where('product_id', $cartItem['productId'])
                                            ->where('is_default', 1)
                                            ->get();
                        
                        // if (isset($default_attributes))
                        // {
                        //     foreach ($default_attributes as $default_attribute)
                        //     {
                        //         $attributers = json_decode($default_attribute->attribute, true);

                        //         foreach ($attributers as $key => $attribute_value)
                        //         {
                        //             $attributeOption = AttributeOption::find($attribute_value['id'])->first();
                                    
                        //             if (!in_array($attributeOption->attribute_id, $attribute_ids))
                        //             {
                        //                 array_push($attribute_values, [
                        //                     'cart_item_id' => $cartItem['cartItemId'],
                        //                     'attribute_value' => $attribute_value['name'],
                        //                     'attribute_id' => $attributeOption->attribute_id
                        //                 ]);

                        //                 array_push($attribute_ids, $attributeOption->attribute_id);
                        //             }
                        //         }
                        //     }
                        // }
                    }

                    return  view('front.checkout', [
                        'wishes' => $wishes, 
                        'cartItems' => $cartItems, 
                        'total' => $total, 
                        'cart' => $cart, 
                        'attribute_values' => $attribute_values,
                        'notifications' => $notifications,

                    ]);
        }else
        {
                $notifications = [];
            if(Session::get('user_number_id'))
            {
                $cart = CartQust::where('user_number_id' , '=' , Session::get('user_number_id'))->get();
                
                if(count($cart) > 0)
                {
                    
                     $attribute_values = [];

                    foreach ($cart as $key => $item) 
                    {
                        $product = Product::where('id', $item->product_id)->first();
                        $data[$key] = $product;
                        
                        //
                        
                        $attribute_ids = [];
    
                        $attribute = DB::table('cart_item_attributes')
                                        ->where('cart_item_id', $item->id)
                                        ->whereNull('deleted_at')
                                        ->get();
    
                        if ($attribute != '[]')
                        {
                            foreach ($attribute as $attributer)
                            {
                                $attributeOption = DB::table('attribute_options')->where('id', $attributer->attribute_id)->first();
                                
                                if ($attributeOption) {
                                
                                $attributes_name = DB::table('attributes')->where(
                                    'id',
                                    $attributeOption->attribute_id
                                )->first();
                                
                                array_push($attribute_values, [
                                    'cart_item_id' => $item->id,
                                    'attribute_value' => $attributer->attribute_value,
                                    'attribute_id' => $attributer->attribute_id,
                                    'attribute_name' => $attributes_name->name,

                                ]);
    
                                array_push($attribute_ids, $attributer->attribute_id);
                            }
                        }
                        }
    
                        $default_attributes = DB::table('products_options_attributes')
                                            ->where('product_id', $item->product_id)
                                            ->where('is_default', 1)
                                            ->get();
                        
                        // if (isset($default_attributes))
                        // {
                        //     foreach ($default_attributes as $default_attribute)
                        //     {
                        //         $attributers = json_decode($default_attribute->attribute, true);
    
                        //         foreach ($attributers as $key => $attribute_value)
                        //         {
                        //             $attributeOption = AttributeOption::find($attribute_value['id'])->first();
                                    
                        //             if (!in_array($attributeOption->attribute_id, $attribute_ids))
                        //             {
                        //                 array_push($attribute_values, [
                        //                     'cart_item_id' => $item->id,
                        //                     'attribute_value' => $attribute_value['name'],
                        //                     'attribute_id' => $attributeOption->attribute_id
                        //                 ]);
    
                        //                 array_push($attribute_ids, $attributeOption->attribute_id);
                        //             }
                        //         }
                        //     }
                        // }
                        
                    
                        
                        //
                        
                    }
                    $total = $cart->sum('price');
                }
                else{
                    $cart = [];
                    $data = [];
                    $total = 0;
                    $attribute_values = [];
                }
            }else{
                $cart = [];
                $data = [];
                $total = 0;
                $attribute_values = [];
            }
            return  view('front.checkoutQuest', [
                'cart' => $cart,
                'data' => $data,
                'total' => $total, 
                'attribute_values' => $attribute_values ,
                'notifications' => $notifications,
            ]);
        }
}

    
    public function notification()
    {
        $userId = Auth::guard('web')->user()->id;

        $notification = AppNotifications::where('user_id', $userId)->orderBy('created_at', 'desc')->limit(10)->get();

        return $notification;
    }
    public function CartItems()
    {

        $userId = Auth::guard('web')->user()->id;
        $cart = Cart::where('user_id', '=', $userId)->first();

        $cartItems = DB::table('cart_items')->where('cart_id', '=', $cart->id)->get();

        if (count($cartItems) != 0) {

            foreach ($cartItems as $key => $item) {
                
                $product = Product::where('id', $item->product_id)->first();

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
        return $data;
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
