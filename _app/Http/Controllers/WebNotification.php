<?php

namespace App\Http\Controllers;

use App\DeviceToken;
use Illuminate\Http\Request;
use App\AppNotifications;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\Product;
use App\Models\Cart;



class WebNotification extends Controller
{
    public function saveToken(Request $request)
    {
        if(Auth::guard('web')->user()){
            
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
        $cart = Cart::where('user_id', '=', $userId)->first();
        $wishes = Wishlist::where('user_id', '=', Auth::guard('web')->user()->id)->pluck('product_id');
        $cartItems = $this->CartItems();

        $notifications = AppNotifications::where('user_id', $userId)->with('product');

        if ($request->notification_type == 'offer') {
            $notifications = $notifications->where('type', 'Offer')->orderBy('created_at', 'desc')->get();
        } elseif ($request->notification_type == 'all' || !isset($request->notification_type)) {
            $notifications = $notifications->orderBy('created_at', 'desc')->get();
        } else {
            $notifications = $notifications->orderBy('created_at', 'desc')->get();
        }
        // dd($notifications);
        return view('front.notifications', [
            'wishes' =>   $wishes,
            'cartItems' => $cartItems,
            'cart' => $cart,
            'notifications' => $notifications

        ]);
    }

    public function CartItems()
    {
        $userId = Auth::guard('web')->user()->id;
        $cart = Cart::where('user_id', '=', $userId)->first();
        $cartItems = DB::table('cart_items')->where('cart_id', '=', $cart->id)->get();

        if (count($cartItems) != 0) {

            foreach ($cartItems as $key => $item) {
                $product = Product::where('id', $item->product_id)->first();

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
        return $data;
    }
    
    // public function send(){
    //     // $deviceToken = DeviceToken::where('user_id', Auth::guard('web')->user()->id)->first();
        
    //     $array = [
    //         'user' =>  User::find(Auth::guard('web')->user()->id),
    //         'title' => 'test Web',
    //         'type' => 'Web',
    //         'product_id' => $request->product_id ?? null,
    //         'message' => 'test web',
    //         'body' => 'test web',
    //     ];
    //     $this->notification($array);
        
    //     return redirect()->back()->with('success','Notification Sent Successfully!!');
        
    // }
    
    // public function notification($array)
    // {
    //      $deviceToken = DeviceToken::where('user_id', Auth::guard('web')->user()->id)->first();
         
    //     $device_tokens = [];
    //     // dd($array['user']->device_tokens);
    //     array_push($device_tokens, $deviceToken->web_token);

    //     // foreach ($array['user']->device_tokens as $token) {
    //     //     if (!empty($token->web_token)) array_push($device_tokens, $token->web_token);
    //     //     if (!empty($token->android_token)) array_push($device_tokens, $token->android_token);
    //     // }
    //     $notification = AppNotifications::create([
    //         'user_id' => $array['user']->id,
    //         'title' => $array['title'],
    //         'message' => $array['message'],
    //         'body' => $array['body'],
    //         'is_read' => 0,
    //         'type' => $array['type'],
    //         'product_id' => $array['product_id'] ?? null,
    //     ]);

    //     $message = array(
    //         'notification' => $notification,
    //         'time' => date('H:i:s'),
    //         'batch' => $array['batch'] ?? 0,
    //         'badge' => AppNotifications::where(['user_id' => $array['user']->id, 'is_read' => 0])->count() ?? 0,
    //         'sound' => 'default',
    //         'body' => $array['body'],
    //         'title' => $array['title']
    //     );

    //     $fields = array(
    //         'registration_ids' => $device_tokens,
    //         'data' => $message,
    //         'notification' => $message
    //     );
    //     // dd($device_tokens);

    //     $headers = array(
    //         'Authorization: key=AAAAZ8qWz9g:APA91bFbX_5I3vDO6Br6K3gtzLBV5a538pd1RbHdlMApYz-GBTKzPI2zYA0R5PQ7pqvqayU0_ZJhMCYsglmWCqDqOUXKWWOyKsmmCNg89k1aPuLTXIkiHMACCHPg_9xMWXTFthmEq0NW',
    //         'Content-Type: application/json',
    //     );
    //     $FIREBASE_URL = 'https://fcm.googleapis.com/fcm/send';
    //     try {
    //         $ch = curl_init();
    //         curl_setopt($ch, CURLOPT_URL, $FIREBASE_URL);
    //         curl_setopt($ch, CURLOPT_POST, true);
    //         curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //         curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
    //         // dd($ch);
    //         $result = curl_exec($ch);

    //         // dd($result);

    //         if ($result === false) return false;

    //         curl_close($ch);

    //         return true;
    //     } catch (\Throwable $th) {
    //         return false;
    //     }
    // }
}
