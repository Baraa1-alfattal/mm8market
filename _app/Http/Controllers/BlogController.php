<?php

namespace App\Http\Controllers;


use App\Models\Blog;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\DB;
use App\AppNotifications;


class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $blog = Blog::all();

        $wishes = "";
        if(Auth::guard('web')->check()){
            $wishes = Wishlist::where('user_id','=',Auth::guard('web')->user()->id)->pluck('product_id');
        }

        if(Auth::guard('web')->user()){

            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id','=', $userId)->first();
            $cartItems = $this->CartItems();
            $notifications = $this->notification();

        }else{
            $cartItems = [];
            $cart = [];
            $notifications = [];

        }

        return  view('front.blog', ['wishes' => $wishes, 'cartItems' => $cartItems, 'cart' => $cart ,'blog' => $blog, 'notifications' => $notifications,
]);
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
    
    public function notification()
    {
        $userId = Auth::guard('web')->user()->id;

        $notification = AppNotifications::where('user_id', $userId)->orderBy('created_at', 'desc')->limit(10)->get();

        return $notification;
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
     * @param  \App\Blog  $blog
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
        $blog = Blog::where("id",$id)->first();
        
 

         $wishes = "";
        if(Auth::guard('web')->check()){
            $wishes = Wishlist::where('user_id','=',Auth::guard('web')->user()->id)->pluck('product_id');
        }

        if(Auth::guard('web')->user()){

            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id','=', $userId)->first();
            $cartItems = $this->CartItems();
            $notifications = $this->notification();

        }else{
            $cartItems = [];
            $cart = [];
            $notifications = [];

        }

        return  view('front.blogshow', ['wishes' => $wishes, 'cartItems' => $cartItems, 'cart' => $cart ,'blog' => $blog ,'notifications' => $notifications,
]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Blog  $blog
     * @return \Illuminate\Http\Response
     */
    public function edit(Blog $blog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Blog  $blog
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Blog $blog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Blog  $blog
     * @return \Illuminate\Http\Response
     */
    public function destroy(Blog $blog)
    {
        //
    }
}
