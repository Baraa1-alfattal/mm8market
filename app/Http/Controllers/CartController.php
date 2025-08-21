<?php

namespace App\Http\Controllers;

use App\Models\AttributeOption;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\CartItemAttribute;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Childcategory;
use App\Models\Subcategory;
use App\Models\MyCart;
use App\Models\UserAddresses;
use App\Models\Currency;
use Illuminate\Support\Facades\Auth;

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
        if ($cart) {
            $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
        }
        return  view('front.cart', ['wishes' => $wishes, 'cartItems' => $cartItems, 'cart' => $cart]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $userId = Auth::guard('web')->user()->id;
        $user =  Auth::guard('web')->user();

        $cart = Cart::where('user_id', '=', $userId)->first();
        $cart = MyCart::where("user_id", $user->id)->first();
        if (!$cart) {
            $cart = new MyCart;
            $cart->user_id = $user->id;
            $cart->address_id = $request->has('address_id') ? $request->address_id : UserAddresses::first()->id;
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
        $cartItem = CartItem::create($addcart);
        $newTotal = $request->price + $cart->total + $commission_value;;
        $cart->update([
            'total' => $newTotal,
        ]);

        if ($request['attributes']) {
            if (AttributeOption::where('id', $request['attributes'])->exists()) {
                $attributeOption = AttributeOption::where('id', $request['attributes'])->first();
                if ($attributeOption) {
                    CartItemAttribute::updateOrCreate([
                        'cart_item_id' => $cartItem->id,
                    ], [
                        'attribute_id' => $attributeOption['attribute_id'],
                        'attribute_value' => $attributeOption['name'],
                    ]);
                }
            }
        } else {
            $default_attributes = DB::table('products_options_attributes')
                ->where('product_id', $productDetails->id)
                ->where('is_default', 1)
                ->first();

            if ($default_attributes) {
                $attributes = json_decode($default_attributes->attribute, true);
                $attribute = $attributes[0];

                CartItemAttribute::updateOrCreate([
                    'cart_item_id' => $cartItem->id,
                ], [
                    'attribute_id' => $attribute['id'],
                    'attribute_value' => $attribute['name'],
                ]);
            }
        }

        // if (!empty($request['attributes'])) {
        //     $attributes = json_decode($request['attributes'], true);
        //     foreach ($attributes as $attribute) {
        //         $attribute = json_decode($attribute, true);
        //         DB::table('cart_item_attributes')->insert([
        //             'cart_item_id' => $cartItems->id,
        //             'attribute_id' => $attribute['attribute_id'],
        //             'attribute_value' => $attribute['value'],
        //         ]);
        //     }
        // } else {
        //     //   dd('12');
        //     $product = Product::where('id', $request->product_id)->first();

        //     $default_attributes = DB::table('products_options_attributes')
        //         ->where('product_id', $productDetails->id)
        //         ->where('is_default', 1)
        //         ->first();
        //     // dd($default_attributes );
        //     $attributes = json_decode($default_attributes?->attribute, true);

        //     if ($attributes) {
        //         foreach ($attributes as $attribute) {
        //             // $attribute = json_decode($attribute, true);

        //             $attr = DB::table('cart_item_attributes')->insert([
        //                 'cart_item_id' => $cartItems->id,
        //                 'attribute_id' => $attribute['id'],
        //                 'attribute_value' => $attribute['name'],
        //             ]);
        //         }
        //     }
        // }

        if ($request->type == 'buy_now') {
            return redirect()->route('checkout.show', ['type' => 'buy_now']);
        } else {
            $type = 'cart';
            $msg = trans('msg.M001');
            $msgRoute = trans('msg.M011');
            return redirect()->back()->with(['success' => $msg, 'type' => $type, 'msgRoute' => $msgRoute]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $userId = Auth::guard('web')->user()->id;
        $cart = Cart::where('user_id', $userId)->first();
        $cartItem = CartItem::find($request->cartItemId);

        if ($request->type == 'plus') {
            $newQuantity = $request->quantity + 1;
            $newPrice = $cartItem->price + $request->price;
        } else {
            $newQuantity = $request->quantity - 1;
            $newPrice = $cartItem->price - $request->price;
        }

        if ($newQuantity == 0) {
            $newTotal = $cart->total - $request->price;
            $cart->update([
                'total' => $newTotal,
            ]);
            $cartItem->delete();
        } else {
            $cartItem->update([
                'quantity' => $newQuantity,
                'price' =>  $newPrice,
            ]);
            $cartItemAll = CartItem::where('cart_id', $cart->id)->sum('price');
            $cart->update([
                'total' => $cartItemAll,
            ]);
        }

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
        $cartItem = CartItem::find($id);
        if ($cartItem) {
            $cart = Cart::where('id', $cartItem->cart_id)->first();
            $newTotal = $cart->total - $cartItem->price;
            $cart->update([
                'total' => $newTotal,
            ]);
            $cartItem->delete();
            return redirect()->back()->with('success', trans('msg.M002'));
        } else {
            return redirect()->back()->with('success', trans('msg.Product Dose Not Exists'));
        }
    }
}
