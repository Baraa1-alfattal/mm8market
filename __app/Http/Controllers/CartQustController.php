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


        if (Session::get('user_number_id')) {

            $cartQust = CartQust::create([
                'user_number_id' => Session::get('user_number_id'),
                'product_id' => $request->product_id,
                'quantity' => 1,
                'price' => $request->price,
            ]);
        } else {

            $user_number_id = Str::random(8);
            Session::put('user_number_id', $user_number_id);
            $cartQust = CartQust::create([
                'user_number_id' => $user_number_id,
                'product_id' => $request->product_id,
                'quantity' => 1,
                'price' => $request->price,
            ]);
        }



        if (!empty($request['attributes'])) {
            $attributes = json_decode($request['attributes'], true);
            // dd($attributes);
            foreach ($attributes as $attribute) {
                $attribute = json_decode($attribute, true);
                if (!empty($request['type'])) {
                    $AttributeOption = AttributeOption::where('id', '=', $attribute['attribute_id'])->first();
                    $attribute_id = $AttributeOption->attribute_id;
                } else {
                    $attribute_id = $attribute['attribute_id'];
                }
                DB::table('cart_item_attributes')->insert([
                    'cart_item_id' => $cartQust->id,
                    'attribute_id' => $attribute_id,
                    'attribute_value' => $attribute['value'],
                ]);
            }
        }


        $type = 'cart';
        $msg = trans('msg.M001');
        $msgRoute = trans('msg.M011');

        return redirect()->back()->with(['success' => $msg, 'type' => $type, 'msgRoute' => $msgRoute]);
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
        // dd($request);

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


            // $cartItem = CartItem::where('cart_id', $cart->id)->where('product_id', $request->productId)->first();
            $productPrice = Product::where('id', '=', $request->productId)->first();
            // dd($productPrice->price);

            $newPrice = $productPrice->price * $newQuantity;


            $cart->update([
                'quantity' => $newQuantity,
                'price' =>  $newPrice,
            ]);
            // $cartItemAll = CartItem::where('cart_id', $cart->id)->sum('price');

            // $newTotal = $cart->total +
            // $cart->update([
            //     'total' => $cartItemAll,
            // ]);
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
