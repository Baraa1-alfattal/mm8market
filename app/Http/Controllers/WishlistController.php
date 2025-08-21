<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use App\AppNotifications;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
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
    public function index(Request $request)
    {
        $wishes = "";
        $sort = '';
        $user = Auth::guard('web')->user();
        $cartItems = collect();
        $cart = [];
        $notifications = [];

        if (Auth::guard('web')->user()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');

            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', $userId)->first();
            if ($cart) {
                $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
            }
            $notifications = $this->notification();
        }

        if (!empty($request->sort)) {
            $sort = $request->sort;
            $wishes = Wishlist::where('user_id', '=', $user->id)->pluck('product_id');
            if ($sort == "date_desc") {
                $wishlists = Product::where('status', '=', 1)->whereIn('id', $wishes)->orderBy('id', 'desc')->paginate(8);
            } else if ($sort == "date_asc") {
                $wishlists = Product::where('status', '=', 1)->whereIn('id', $wishes)->paginate(8);
            } else if ($sort == "price_asc") {
                $wishlists = Product::where('status', '=', 1)->whereIn('id', $wishes)->orderBy('price', 'asc')->paginate(8);
            } else if ($sort == "price_desc") {
                $wishlists = Product::where('status', '=', 1)->whereIn('id', $wishes)->orderBy('price', 'desc')->paginate(8);
            }
            if ($request->ajax()) {
                return view('front.pagination.wishlist', compact('user', 'wishlists', 'sort'));
            }
            return view('user.wishlist', compact('user', 'wishlists', 'sort', 'cart', 'cartItems'));
        }

        $wishlists = Wishlist::where('user_id', '=', $user->id)->with(['product'])->whereHas('product', function ($query) {
            $query->where('status', '=', 1);
        })->paginate(8);

        return view('front.wishlist', [
            'wishes' =>   $wishes,
            'wishlists' =>   $wishlists,
            'cart' =>   $cart,
            'cartItems' =>   $cartItems,
            'notifications' => $notifications,
        ]);
    }
    public function notification()
    {
        $userId = Auth::guard('web')->user()->id;

        $notification = AppNotifications::where('user_id', $userId)->orderBy('created_at', 'desc')->limit(10)->get();

        return $notification;
    }

    public function removewish($id)
    {
        $user = Auth::guard('web')->user();
        $wish = Wishlist::findOrFail($id);
        $wish->delete();
        $data[0] = 1;
        $data[1] = count($user->wishlists);
        // return back()->withInput();
         return redirect()->back()->with('success', trans('msg.M008'));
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

        $addwishlist['product_id'] = $request->product_id;
        $addwishlist['user_id'] = $userId;

        $cartItems = Wishlist::create($addwishlist);
        return redirect()->back()->with('success', trans('msg.M009'));
    }
}
