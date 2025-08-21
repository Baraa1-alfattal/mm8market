<?php

namespace App\Http\Controllers;

use App\Models\DeviceToken;
use Illuminate\Http\Request;
use App\AppNotifications;
use App\Models\Wishlist;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class WebNotification extends Controller
{
    public function saveToken(Request $request)
    {
        if (Auth::guard('web')->user()) {
            $deviceToken = DeviceToken::where('user_id', Auth::guard('web')->user()->id)->first();
            if ($deviceToken) {
                $deviceToken->update(['web_token' => $request->token]);
            } else {
                $deviceToken = new DeviceToken();
                $deviceToken->create([
                    'user_id' =>  Auth::guard('web')->user()->id,
                    'web_token' => $request->token,
                ]);
            }

            return response()->json(['token saved successfully.']);
        }
        return response()->json(['Unuthrize']);
    }

    public function notifcaions(Request $request)
    {
        $userId = Auth::guard('web')->user()->id;
        $cart = Cart::where('user_id', $userId)->first();
        if ($cart) {
            $cartItems = CartItem::with(['product'])->where('cart_id', $cart->id)->get();
        }
        $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');

        $notifications = AppNotifications::where('user_id', $userId)->with('product');

        if ($request->notification_type == 'offer') {
            $notifications = $notifications->where('type', 'Offer')->orderBy('created_at', 'desc')->get();
        } elseif ($request->notification_type == 'all' || !isset($request->notification_type)) {
            $notifications = $notifications->orderBy('created_at', 'desc')->get();
        } else {
            $notifications = $notifications->orderBy('created_at', 'desc')->get();
        }

        return view('front.notifications', [
            'wishes' =>   $wishes,
            'cartItems' => $cartItems,
            'cart' => $cart,
            'notifications' => $notifications

        ]);
    }
}
