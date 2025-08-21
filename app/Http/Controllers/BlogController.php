<?php

namespace App\Http\Controllers;


use App\Models\Blog;
use App\Models\Cart;
use App\Models\Wishlist;
use App\AppNotifications;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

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
        if (Auth::guard('web')->check()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
        }

        $cartItems = collect();
        $cart = [];
        $notifications = [];

        if (Auth::guard('web')->user()) {
            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', '=', $userId)->first();
            if ($cart) {
                $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
            }
            $notifications = $this->notification();
        }

        return  view('front.blog', [
            'wishes' => $wishes,
            'cartItems' => $cartItems,
            'cart' => $cart,
            'blog' => $blog,
            'notifications' => $notifications,
        ]);
    }

    public function notification()
    {
        $userId = Auth::guard('web')->user()->id;
        $notification = AppNotifications::where('user_id', $userId)->orderBy('created_at', 'desc')->limit(10)->get();
        return $notification;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Blog  $blog
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $blog = Blog::where("id", $id)->first();
        $wishes = "";
        if (Auth::guard('web')->check()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
        }

        $cartItems = collect();
        $cart = [];
        $notifications = [];
        if (Auth::guard('web')->user()) {
            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', '=', $userId)->first();
            if ($cart) {
                $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
            }
            $notifications = $this->notification();
        }

        return  view('front.blogshow', [
            'wishes' => $wishes,
            'cartItems' => $cartItems,
            'cart' => $cart,
            'blog' => $blog,
            'notifications' => $notifications,
        ]);
    }
}
