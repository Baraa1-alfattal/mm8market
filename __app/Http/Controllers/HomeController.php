<?php

namespace App\Http\Controllers;

use App\CartQust;
use Illuminate\Http\Request;
use App\Helpers\AppHelper as Helper;
use App\Http\Resources\ServiceResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\SliderResource;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Wishlist;
use Auth;
use Session;

class HomeController extends Controller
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
    public function index(Request $request)
    {
       $wishes = "";
        if (Auth::guard('web')->check()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
        }
        $currency_id = 1;
        $lang_id = 1;
        $slides = $this->sliders();
        $banner = $this->banners()->first();

        // dd($banners);

        if (Auth::guard('web')->user()) {

            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', '=', $userId)->first();
            // dd($cart);
            // $cartItems = CartItem::
            $cartItems = $this->CartItems();
        } else {

            if(Session::get('user_number_id')){

                $cart = CartQust::where('user_number_id' , '=' , Session::get('user_number_id'))->get();
            }else{
                $cart = [];
            }
            $cartItems = [];
        }


        $categories = $this->categories();
        $featured_products = app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('featured');
        $discount_products = app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('is_discount');
        $best_products = app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('best');
        $top_products = app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('top');
        $big_products = app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('big');
        $hot_products = app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('hot');
        $latest_products = app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('latest');
        $trending_products = app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('trending');
        $sale_products = app('App\Http\Controllers\API\Front\ProductController')->productsViaStat('sale');
        $latestproducts = (object) $latest_products->original;
        $trendingproducts = (object) $trending_products->original;
        $featuredproducts = (object) $featured_products->original;
        $bestproducts = (object) $best_products->original;
        $discount_products = (object) $discount_products->original;
        return view('front.index3', [
            'slides' => $slides,
            'banner' => $banner,
            'categories' => $categories,
            'bestproducts' => $bestproducts->product_data,
            'featuredproducts' => $featuredproducts->product_data,
            'latest_products' => $latestproducts->product_data,
            'trendingproducts' => $trendingproducts->product_data,
            'wishes' =>   $wishes,
            'cartItems' => $cartItems,
            'cart' => $cart,
            'discount_products' => $discount_products->product_data,

        ]);
    }
    public function sliders()
    {
        $data = DB::table('sliders')->get();
        return $data;
    }

    public function banners()
    {
        $data = DB::table('banners')->get();
        return $data;
    }

    public function categories()
    {
        $data = DB::table('categories')->get();
        return $data;
    }
    public function services()
    {
        $data = DB::table('services')->where('user_id', '=', 0)->get();
        return ServiceResource::collection($data);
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
