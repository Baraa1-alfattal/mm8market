<?php

namespace App\Http\Controllers;


use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Childcategory;
use App\Models\Subcategory;
use App\Models\MyCart;
use App\Models\Order;
use App\Models\PaymentGateway;

use App\Models\ProductAttribute;
use App\Models\CartItemAttribute;
use App\Models\Attribute;
use App\Models\ProductMainAttribute;
use App\Models\User;
use App\Models\UserAddresses;
use App\Models\Currency;


use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;


class CartController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $wishes = "";
        if (Auth::guard('web')->check()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
        }

        $userId = Auth::guard('web')->user()->id;

        $cart = Cart::where('user_id', '=', $userId)->first();
        // dd($cart);
        // $cartItems = CartItem::
        $cartItems = $this->CartItems();

        // dd($cartItems);
        return  view('front.cart', ['wishes' => $wishes, 'cartItems' => $cartItems, 'cart' => $cart]);
    }

    public function CartItems()
    {

        $userId = Auth::guard('web')->user()->id;
        $cart = Cart::where('user_id', '=', $userId)->first();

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

            // dd($data);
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
        // dd($request);
        $userId = Auth::guard('web')->user()->id;
        $user =  Auth::guard('web')->user();

        $cart = Cart::where('user_id', '=', $userId)->first();
        $cart = MyCart::where("user_id", $user->id)->first();
                if (!$cart) {
                    $cart = new MyCart;
                    $cart->user_id = $user->id;
                    $cart->address_id = $request->has('address_id') ? $request->address_id : null; 
                    $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
                    $cart->total = 0;
                    $cart->save();
                }

        $productDetails = Product::where('id', $request->product_id)->first();

         if ($productDetails->childcategory_id) {

            $childCategory = Childcategory::where('id', $productDetails->childcategory_id)->first();
            if ($childCategory->is_commission = true) {
                $commission_value = $childCategory->commission_value;
            }
        } elseif ($productDetails->subcategory_id) {
            $subCategory = Subcategory::where('id', $productDetails->subcategory_id)->first();
            if ($subCategory->is_commission = true) {
                $commission_value = $subCategory->commission_value;
            }
        } else {
            $category = Category::where('id', $productDetails->category_id)->first();
            if ($productDetails->category_id) {
                $commission_value = $category->commission_value;
            } else {
                $commission_value = 0;
            }
        }

        $addcart['product_id'] = $request->product_id;
        $addcart['price'] = $request->price + $commission_value;
        $addcart['cart_id'] = $cart->id;
        $addcart['quantity'] = 1;
        $cartItems = CartItem::create($addcart);
        $newTotal = $request->price + $cart->total + $commission_value;;
        $cart->update([
            'total' => $newTotal,
        ]);


     

        if (!empty($request['attributes']))
        {
            // dd('1');
            $attributes = json_decode($request['attributes'], true);
            foreach ($attributes as $attribute)
            {
                $attribute = json_decode($attribute, true);
                
               
                
                DB::table('cart_item_attributes')->insert([
                    'cart_item_id' => $cartItems->id,
                    'attribute_id' => $attribute['attribute_id'],
                    'attribute_value' => $attribute['value'],
                ]);
            }
        }
         else {
            //   dd('12');
            $product = Product::where('id', $request->product_id)->first();
           
            $default_attributes = DB::table('products_options_attributes')
                ->where('product_id', $productDetails->id)
                ->where('is_default', 1)
                ->first();
                // dd($default_attributes );
            $attributes = json_decode($default_attributes->attribute, true);

            foreach ($attributes as $attribute) {
                // $attribute = json_decode($attribute, true);

                $attr = DB::table('cart_item_attributes')->insert([
                    'cart_item_id' => $cartItems->id,
                    'attribute_id' => $attribute['id'],
                    'attribute_value' => $attribute['name'],
                ]);
            }
        }
        
        
        if ($request->type == 'buy_now') {

            return redirect()->route('checkout.show');
            
        } else {
            $type = 'cart';
            $msg = trans('msg.M001');
            $msgRoute = trans('msg.M011');

            return redirect()->back()->with(['success'=> $msg , 'type' => $type ,'msgRoute' => $msgRoute ]);
        }
    }
    
    
//     public function store(Request $request)
//     {
//         // ... (existing code)
//         $user =  Auth::guard('web')->user();
//             DB::beginTransaction();
//             // try {
//                 $cart = MyCart::where("user_id", $user->id)->first();
//                 if (!$cart) {
//                     $cart = new MyCart;
//                     $cart->user_id = $user->id;
//                     $cart->address_id = $request->has('address_id') ? $request->address_id : null; 
//                     $cart->currency = Currency::where('is_default', '=', 1)->first()->id;
//                     $cart->total = 0;
//                     $cart->save();
//                 }

//         // Check if a similar cart item exists
//          $cart_total = 0;
//           $product = Product::where('id', $request->product_id)->first();
//             $existingCartItem = CartItem::where('cart_id', $cart->id)
//             ->where('product_id', $request->product_id)->first();
            
        
//             $requestAttributes = $request->get('attributes');
//             $uniqueAttributes = [];
            
//             // dd($request);
//             if (!empty($request['attributes']))
//         {
        
//             $requestAttributes = json_decode($request['attributes'], true);
//             foreach ($requestAttributes as $attribute) {
//                 $attribute = (object) $attribute;
            
             
            
//                 // Check if the ID is repeated or has a default status
//                 if (!$this->isIdRepeatedOrDefault($requestAttributes, $attribute->id, $attribute->is_default)) {
//                     $uniqueAttributes[$attribute->attribute_id] = $attribute;
//                 }
                
//             }
//         }
            
//             $uniqueAttributes = array_values($uniqueAttributes);
//             // var_dump($uniqueAttributes);

//         if ($existingCartItem) {
//             $existingCartItems = CartItem::where('cart_id', $cart->id)
//             ->where('product_id', $request->product_id)
//             ->get();

//         // Loop through each existing cart item
//         // Loop through each existing cart item
//     foreach ($existingCartItems as $existingCartItem) {
//         $existingAttributes = DB::table('cart_item_attributes')
//             ->where('cart_item_id', $existingCartItem->id)
//             ->get();
    
//         $attributesMatch = true;
    
//         // Check if the count of attributes matches
//         if (count($existingAttributes) !== count($uniqueAttributes)) {
//             $attributesMatch = false;
//         } else {
//             // Logic to compare each attribute of existing cart item with incoming attributes
//             foreach ($uniqueAttributes as $requestAttribute) {
//                 $matchFound = false;
    
//                 foreach ($existingAttributes as $existingAttribute) {
//                     if (
//                         $existingAttribute->attribute_id === $requestAttribute->id &&
//                         $existingAttribute->attribute_value === $requestAttribute->attribute_value &&
//                         $existingAttribute->products_options_attributes_id === $requestAttribute->attribute_id
//                     ) {
//                         $matchFound = true;
//                         break;
//                     }
//                 }
    
//                 if (!$matchFound) {
//                     $attributesMatch = false;
//                     break;
//                 }
//             }
//         }
    
//         // If attributes match, update quantity and exit the loop
//         if ($attributesMatch) {
//             $existingCartItem->quantity += $request->quantity;
//             $existingCartItem->save();
//             $cart_total += $existingCartItem->price * $request->quantity;
//             break; // Exit the loop since we found a matching item
//         }
//     }

//         if (!$attributesMatch) {
//             // Create a new CartItem with attributes for the same product
//             $newCartItem = new CartItem;
//             $newCartItem->cart_id = $cart->id;
//             $newCartItem->product_id = $product->id;
//             $newCartItem->quantity = 1;
//             $newCartItem->price = $product->price;
//             $newCartItem->save();
//             $cart_total += $newCartItem->price * $request->quantity;
            
//             foreach ($uniqueAttributes as $attribute) {
//             $attribute = (object)$attribute;

//             if (is_object($existingCartItem)) {
//                 DB::table('cart_item_attributes')->insert([
//                     'cart_item_id' => $newCartItem->id,
//                     'attribute_id' => $attribute->id,
//                     'attribute_value' => $attribute->attribute_value,
//                     'products_options_attributes_id' => $attribute->attribute_id, 
//                 ]);
//             }
//         }
//         }

//         }
//          else {
//             // Create a new CartItem with attributes for the same product
//             $existingCartItem = new CartItem;
//             $existingCartItem->cart_id = $cart->id;
//             $existingCartItem->product_id = $product->id;
//             $existingCartItem->quantity = 1;
//             $existingCartItem->price = $product->price;
//             // $newCartItem->attributes_hash = $this->getAttributesHash($request->attributes);
//             $existingCartItem->save();
//             $cart_total += $existingCartItem->price * $request->quantity;

// // Store attributes for the new cart item in cart_item_attributes
//         // if ($request->has('attributes')) {
//         //     foreach ($request->attributes as $attribute) {
//         //         $cartItemAttribute = new CartItemAttribute;
//         //         $cartItemAttribute->cart_item_id = $newCartItem->id;
//         //         $cartItemAttribute->attribute_id = $attribute['id'];
//         //         $cartItemAttribute->attribute_value = $attribute['attribute_value'];
//         //         $cartItemAttribute->products_options_attributes_id = $attribute['attribute_id'];
//         //         $cartItemAttribute->save();
//         //     }
//         // }
        
        
//             // if ($request->has('attributes')) {
//                 // $attributes = $request->get('attributes');
//              if (!empty($request['attributes']))
//         {    
//                 // dd($request['attributes']);
//                  $attributes = json_decode($request['attributes'], true);
                
//                 $uniqueAttributes = [];

//                     foreach ($attributes as $attribute) {
//                         $attribute = (object) $attribute;
        
//                         // Use the attribute_id as the key in the associative array
//                         // This will automatically remove duplicates
//                         $uniqueAttributes[$attribute->attribute_id] = $attribute;
//                     }
        
//                     // Convert the associative array back to a sequential array
//                     $uniqueAttributes = array_values($uniqueAttributes);

//                 // var_dump($uniqueAttributes);
                
//                 foreach ($uniqueAttributes  as $attribute) {
//                     $attribute = (object)$attribute;
//                     // var_dump($attribute);
                    
//                     print($this->isIdRepeated($uniqueAttributes, $attribute->attribute_id));
                   
//                         // Remove the default attribute if ID is repeated
//                       if ($this->isIdRepeated($uniqueAttributes, $attribute->id)) {
//                             if ($attribute->is_default) {
//                                 continue;
//                             }
//                         }
                     
                    
                    
                    
//                     if (is_object($existingCartItem)) {

//                     DB::table('cart_item_attributes')->insert([
//                         'cart_item_id' => $existingCartItem->id,
//                         'attribute_id' => $attribute->id,
//                         'attribute_value' => $attribute->attribute_value,
//                         'products_options_attributes_id'  =>  $attribute->attribute_id, 
//                     ]);
//                 }}
//             }
        
//         }
//         // Update cart total
//         MyCart::where('id', $cart->id)->update(['total' => $cart_total]);

//         $cart->total += $cart_total;
//         $date = new \DateTime($cart->created_at);
//         $cart->timestamp = $date->getTimestamp();
//         $date = new \DateTime($cart->updated_at);
//         $cart->timestamp_update = $date->getTimestamp();
//         $cart->save();
//         $items = CartItem::where('cart_id', $cart->id)->get();

//         DB::commit();

//          if ($request->type == 'buy_now') {

//             return redirect()->route('checkout.show');
            
//         } else {
//             $type = 'cart';
//             $msg = trans('msg.M001');
//             $msgRoute = trans('msg.M011');

//             return redirect()->back()->with(['success'=> $msg , 'type' => $type ,'msgRoute' => $msgRoute ]);
//         }
        
//     // } catch (\Exception $exception) {
//     //     DB::rollBack();
//     //     return response()->json(array($exception->getMessage()));
//     // }
// }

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

        // dd($request);
        if ($request->type == 'plus') {
            $newQuantity = $request->quantity + 1;
        } else {
            $newQuantity = $request->quantity - 1;
        }

        if ($newQuantity == 0) {

            $userId = Auth::guard('web')->user()->id;

            $cart = Cart::where('user_id', '=', $userId)->first();

            // dd($cart);
            $cartItem = CartItem::where('cart_id', $cart->id)->where('product_id', $request->productId)->first();

            $newTotal = $cart->total - $cartItem->price;

            $cart->update([
                'total' => $newTotal,
            ]);
            $cartItem->delete();
        } else {

            $userId = Auth::guard('web')->user()->id;

            $cart = Cart::where('user_id', '=', $userId)->first();

            $cartItem = CartItem::where('cart_id', $cart->id)->where('product_id', $request->productId)->first();
            $productPrice = Product::where('id', '=', $request->productId)->first();
            // dd($productPrice->price);

            if ($request->type == 'plus') {

            $newPrice = $cartItem->price + ($cartItem->price / $cartItem->quantity);
            }else{
            $newPrice = $cartItem->price - ($cartItem->price / $cartItem->quantity);

            }


            $cartItem->update([
                'quantity' => $newQuantity,
                'price' =>  $newPrice,
            ]);
            $cartItemAll = CartItem::where('cart_id', $cart->id)->sum('price');

            // $newTotal = $cart->total +
            $cart->update([
                'total' => $cartItemAll,
            ]);
        }


        // return back()->withInput();
        return redirect()->back()->with('success', trans('msg.M010'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       $user = Auth::guard('web')->user();
        $cartItem = CartItem::findOrFail($id);

        $cart = Cart::where('id', $cartItem->cart_id)->first();
        // dd($cart);

        $newTotal = $cart->total - $cartItem->price;

        $cart->update([
            'total' => $newTotal,
        ]);
        $cartItem->delete();

        return redirect()->back()->with('success', trans('msg.M002'));

    }
}
