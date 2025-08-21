<?php

namespace App\Http\Controllers;


use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\DB;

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
        $userId = Auth::guard('web')->user()->id;

        $cart = Cart::where('user_id', '=', $userId)->first();

        $addcart['product_id'] = $request->product_id;
        $addcart['price'] = $request->price;
        $addcart['cart_id'] = $cart->id;
        $addcart['quantity'] = 1;
        $cartItems = CartItem::create($addcart);
        $newTotal = $request->price + $cart->total;
        $cart->update([
            'total' => $newTotal,
        ]);

        if (!empty($request['attributes']))
        {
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
        
        $type = 'cart';
        $msg = trans('msg.M001');
        $msgRoute = trans('msg.M011');

        return redirect()->back()->with(['success'=> $msg , 'type' => $type ,'msgRoute' => $msgRoute ]);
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
