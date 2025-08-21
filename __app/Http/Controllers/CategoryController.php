<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // dd('test');
        return view('front.category');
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
        // dd($id);
        // $category = Category::findOrFail($id);

        $wishes = "";
        if (Auth::guard('web')->check()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
        }


        if (Auth::guard('web')->user()) {

            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', '=', $userId)->first();
            // dd($cart);
            // $cartItems = CartItem::
            $cartItems = $this->CartItems();
        } else {
            $cartItems = [];
            $cart = [];
        }

        $category = Category::where('name', $id)->first();
        // dd($category);
        $products = Product::where('category_id', $category->id)->get();

        // dd($category);
        return view('front.category', ['products' => $products, 'wishes' =>   $wishes,
        'cartItems' => $cartItems,
        'cart' => $cart,]);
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
