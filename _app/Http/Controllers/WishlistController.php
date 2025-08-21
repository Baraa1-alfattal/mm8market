<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\DB;
use App\AppNotifications;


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
        if (Auth::guard('web')->check()) {
            $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
        }
        $sort = '';
        $user = Auth::guard('web')->user();

        // Search By Sort

        if (Auth::guard('web')->user()) {

            $userId = Auth::guard('web')->user()->id;
            $cart = Cart::where('user_id', '=', $userId)->first();
            // dd($cart);
            // $cartItems = CartItem::
            $cartItems = $this->CartItems();
            $notifications = $this->notification();

        } else {
            $cartItems = [];
            $cart = [];
            $notifications = [];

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

        // dd($wishlists);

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


        $addwishlist['product_id'] = $request->product_id;
        $addwishlist['user_id'] = $userId;

        $cartItems = Wishlist::create($addwishlist);
        // dd($addcart);
        // return back()->withInput();
        return redirect()->back()->with('success', trans('msg.M009'));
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
