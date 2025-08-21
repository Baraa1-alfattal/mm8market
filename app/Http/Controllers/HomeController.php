<?php

namespace App\Http\Controllers;

use App\AppNotifications;
use App\CartQust;
use Illuminate\Http\Request;
use App\Http\Resources\ServiceResource;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\Generalsetting;
use App\Models\MiddleImage;
use App\Models\SiteFeature;
use App\Models\Pagesetting;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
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

        if (Pagesetting::where('slider', 1))
            $slides = $this->sliders();

        $banner = MiddleImage::where('status', 1)->first();

        $cart = [];
        $cartItems = collect();
        $notifications = [];

        if (Auth::guard('web')->user()) {
            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', $userId)->first();
            if ($cart) {
                $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
            }
            $notifications = $this->notification();
        } else {
            if (Session::get('user_number_id')) {
                $cart = CartQust::where('user_number_id', Session::get('user_number_id'))->get();
            }
        }

        $gs = Generalsetting::findOrFail(1);

        $featured_products = app('App\Http\Controllers\API\Front\ProductNewController')->productsViaStat('featured');
        $discount_products = app('App\Http\Controllers\API\Front\ProductNewController')->productsViaStat('is_discount');
        $best_products = app('App\Http\Controllers\API\Front\ProductNewController')->productsViaStat('best');
        $top_products = app('App\Http\Controllers\API\Front\ProductNewController')->productsViaStat('top');
        $top_products2 = Product::where('top', 1)->where('status', 1)->get();
        $big_products = app('App\Http\Controllers\API\Front\ProductNewController')->productsViaStat('big');
        $big_products2 = Product::where('big', 1)->where('status', 1)->get();
        $hot_products = app('App\Http\Controllers\API\Front\ProductNewController')->productsViaStat('hot');
        $latest_products = app('App\Http\Controllers\API\Front\ProductNewController')->productsViaStat('latest');
        $trending_products = app('App\Http\Controllers\API\Front\ProductNewController')->productsViaStat('trending');
        $sale_products = app('App\Http\Controllers\API\Front\ProductNewController')->productsViaStat('sale');
        $latestproducts = (object) $latest_products->original;
        $trendingproducts = (object) $trending_products->original;
        $featuredproducts = (object) $featured_products->original;
        $bestproducts = (object) $best_products->original;
        $discount_products = (object) $discount_products->original;
        $pagesetting = Pagesetting::findOrFail(1);

        // Fetch sliders based on the value in the Pagesetting table
        $slides = ($pagesetting->slider == 1) ? $this->sliders() : [];

        // Fetch banner based on the value in the Pagesetting table
        $banner = ($pagesetting->large_banner == 1) ? MiddleImage::where('status', 1)->first() : null;

        $SiteFeature = ($pagesetting->service == 1) ? SiteFeature::where('status', 1)->get() : [];

        $categories2 = ($pagesetting->featured_category == 1) ? $this->categories() : [];

        return view('front.index3', [
            'slides' => $slides,
            'banner' => $banner,
            'categories2' => $categories2,
            'bestproducts' => ($pagesetting->best == 1) ? $bestproducts->product_data : [],
            'featuredproducts' => ($pagesetting->featured == 1) ? $featuredproducts->product_data : [],
            'latest_products' => ($pagesetting->new == 1) ?  $latestproducts->product_data : [],
            'trendingproducts' => ($pagesetting->populer == 1) ? $trendingproducts->product_data : [],
            'top_products2' => ($pagesetting->top_rated == 1) ? $top_products2 : [],
            'big_products2' => ($pagesetting->big == 1) ? $big_products2 : [],
            'wishes' => $wishes,
            'cartItems' => $cartItems,
            'cart' => $cart,
            'discount_products' => ($pagesetting->flash_deal == 1) ?  $discount_products->product_data : [],
            'notifications' => $notifications,
            'gs' => $gs,
            'siteFeatures' => $SiteFeature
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
        $data = Category::with('products')->where('status', 1)->get();
        return $data;
    }

    public function notification()
    {
        $userId = Auth::guard('web')->user()->id;
        $notification = AppNotifications::where('user_id', $userId)->orderBy('created_at', 'desc')->limit(10)->get();
        return $notification;
    }

    public function services()
    {
        $data = DB::table('services')->where('user_id', '=', 0)->get();
        return ServiceResource::collection($data);
    }
}
