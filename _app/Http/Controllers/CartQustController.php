<?php

namespace App\Http\Controllers;

use App\CartQust;
use App\Models\AttributeOption;
use App\Models\Product;
// use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Support\Str;
use App\Models\Subcategory;
use App\Models\Category;
use App\Models\Childcategory;



class CartQustController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Session::get('user_number_id')) {

            $cart = CartQust::where('user_number_id', '=', Session::get('user_number_id'))->get();
            if (count($cart) > 0) {

                foreach ($cart as $key => $item) {
                    $product = Product::where('id', $item->product_id)->first();
                    $data[$key] = $product;
                    $total = $cart->sum('price');
                }
            } else {

                $total = 0;
                $cart = [];
                $data = [];
            }
        } else {
            $total = 0;
            $cart = [];
            $data = [];
        }
        // dd($total);
        return view('front.cartQuest', [
            'cart' => $cart,
            'data' => $data,
            'total' => $total,
        ]);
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
        $productDetails = Product::where('id', $request->product_id)->first();

        if ($productDetails->childcategory_id) {

            $childCategory = Childcategory::where('id', $productDetails->childcategory_id)->first();
            if ($childCategory->is_commission == '1') {
                $commission_value = $childCategory->commission_value;
            }
            else {
                $commission_value = 0.0;
            }
        } elseif ($productDetails->subcategory_id) {
            $subCategory = Subcategory::where('id', $productDetails->subcategory_id)->first();
            if ($subCategory->is_commission == '1') {
                $commission_value = $subCategory->commission_value;
            }
            else {
                $commission_value = 0.0;
            }
        } else {
            $category = Category::where('id', $productDetails->category_id)->first();
            if ($productDetails->category_id) {
                $commission_value = $category->commission_value;
            } else {
                $commission_value = 0.0;
            }
        }
        
        // dd($request->price);
        
        if (Session::get('user_number_id')) {

            $cartQust = CartQust::create([
                'user_number_id' => Session::get('user_number_id'),
                'product_id' => $request->product_id,
                'quantity' => 1,
                'price' => $commission_value == null ?  $request->price : $request->price + $commission_value,
            ]);
        } else {

            $user_number_id = Str::random(8);
            Session::put('user_number_id', $user_number_id);
            $cartQust = CartQust::create([
                'user_number_id' => $user_number_id,
                'product_id' => $request->product_id,
                'quantity' => 1,
                'price' => $commission_value == null ?  $request->price : $request->price + $commission_value,
            ]);
        }



        if (!empty($request['attributes'])) {
            $attributes = json_decode($request['attributes'], true);
            foreach ($attributes as $attribute) {
                $attribute = json_decode($attribute, true);
            // dd($attribute);
                if (!empty($request['type'])) {
                    $AttributeOption = AttributeOption::where('id', '=', $attribute['attribute_id'])->first();
                    // $attribute_id = $AttributeOption->attribute_id;
                } else {
                    $attribute_id = $attribute['attribute_id'];
                }
                DB::table('cart_item_attributes')->insert([
                    'cart_item_id' => $cartQust->id,
                    'attribute_id' => $attribute['attribute_id'],
                    'attribute_value' => $attribute['value'],
                ]);
            }
        }
         else {
            $product = Product::where('id', $request->product_id)->first();

            $default_attributes = DB::table('products_options_attributes')
                ->where('product_id', $productDetails->id)
                ->where('is_default', 1)
                ->first();
                
            if ($default_attributes) {
                    $attributes = json_decode($default_attributes->attribute, true);
                
                    foreach ($attributes as $attribute) {
                        $attr = DB::table('cart_item_attributes')->insert([
                            'cart_item_id' => $cartQust->id,
                            'attribute_id' => $attribute['id'],
                            'attribute_value' => $attribute['name'],
                        ]);
                    }
                }    
                                
           
        }

        
        if ($request->type == 'buy_now') {
            return redirect()->route('checkout.show');
        } else {
            $type = 'cart';
            $msg = trans('msg.M001');
            $msgRoute = trans('msg.M011');

            return redirect()->back()->with(['success' => $msg, 'type' => $type, 'msgRoute' => $msgRoute]);
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\CartQust  $cartQust
     * @return \Illuminate\Http\Response
     */
    public function show(CartQust $cartQust)
    {
        $cart = CartQust::where('product_id', '=', $cartQust->id)->first();

        $cartItems = $this->CartItems();

        // dd($cartItems);
        // return  view('front.cart', ['wishes' => $wishes, 'cartItems' => $cartItems, 'cart' => $cart]);

        return view('front.cartQuest');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\CartQust  $cartQust
     * @return \Illuminate\Http\Response
     */
    public function edit(CartQust $cartQust)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\CartQust  $cartQust
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CartQust $cartQust)
    {
         $productDetails = Product::where('id', $request->productId)->first();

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

        if ($request->type == 'plus') {
            $newQuantity = $request->quantity + 1;
        } else {
            $newQuantity = $request->quantity - 1;
        }

        if ($newQuantity == 0) {

            $cart = CartQust::where('id', '=', $request->cartItemId)->first();



            // $cart = CartQust::where('id', '=', $cartItem->id)->first();



            $cart->delete();
        } else {

            // $userId = Auth::guard('web')->user()->id;

            $cart = CartQust::where('id', '=', $request->cartItemId)->first();

            $productPrice = Product::where('id', '=', $request->productId)->first();
          
            $productPrice->price = $productPrice->price + $commission_value ;
            $newPrice = $productPrice->price * $newQuantity;


            $cart->update([
                'quantity' => $newQuantity,
                'price' =>  $newPrice ,
            ]);
        }
        return redirect()->back()->with('success', trans('msg.M010'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\CartQust  $cartQust
     * @return \Illuminate\Http\Response
     */
    public function destroy($product_id)
    {

        $cartItem = CartQust::where('id', '=', $product_id);
        $cartItem->delete();

        return redirect()->back()->with('success', trans('msg.M002'));
    }
}
