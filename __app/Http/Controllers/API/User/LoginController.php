<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Wishlist;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use JWTAuthException;

class LoginController extends Controller
{
    public function __construct()
    {

        // $this->middleware('guest', ['except' => ['logout', 'userLogout']]);
    }

    public function login(Request $request)
    {
        $creds = $request->only(['phone', 'password']);
        try {
            if (!$token = Auth('user_api')->attempt($creds)) {
                return response()->json([
                    'response' => 'error',
                    'message' => 'invalid_mobile_or_password',
                ], 401);
            }
            $userData = auth('user_api')->user();
        } catch (JWTAuthException $e) {
            return response()->json([
                'response' => 'error',
                'message' => 'failed_to_create_token',
            ]);
        }
        return response()->json(array('success' => true, 'token' => $token,'info' => $userData));


        //--- Validation Section
        // $rules = [
        //     'email' => 'required|email',
        //     'password' => 'required',
        //     'currency_id' => 'required|integer'
        // ];

        // $validator = Validator::make($request->all(), $rules);

        // if ($validator->fails()) {
        //     return response()->json(array('success' => false , 'msg' => $validator->getMessageBag()->toArray()));
        // }
        // //--- Validation Section Ends

        // // Attempt to log the user in
        // if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        //     // if successful
        //     $curr = Currency::find($request->currency_id);
        //     if ($curr) {
        //         $this->set_currency($request->currency_id);
        //     } else {
        //         return response()->json(array('success' => false, 'msg' => 'Currency is not found!'));
        //     }

        //     $userData = Auth::guard('web')->user();

        //     $wishlists = Wishlist::where('user_id', '=', $userData->id)->with(['product'])->whereHas('product', function ($query) {
        //         $query->where('status', '=', 1);
        //     })->get();

        //     // Check If Email is verified or not
        //     if ($userData->email_verified == 'No') {
        //         Auth::guard('web')->logout();
        //         return response()->json(array('success' => false, 'msg' => 'Your Email is not Verified!'));
        //     }

        //     if ($userData->ban == 1) {
        //         Auth::guard('web')->logout();
        //         return response()->json(array('success' => false, 'msg' => 'Your Account Has Been Banned.'));
        //     }

        //     // Login as Vendor
        //     if ($userData->is_vendor == 1) {
        //         return response()->json(array('success' => true, 'info' => $userData, 'whishlist' => $wishlists));
        //     } elseif ($userData->is_vendor == 2) {
        //         return response()->json(array('success' => true, 'info' => $userData, 'whishlist' => $wishlists));
        //     } else {
        //         // Login as User
        //         return response()->json(array('success' => true, 'info' => $userData));
        //     }
        // }

        // // if unsuccessful
        // return response()->json(array('success' => false, 'msg' => 'Credentials Doesn\'t Match !'));
    }

    public function set_currency($id)
    {
        if (Session::has('coupon')) {
            Session::forget('coupon');
            Session::forget('coupon_code');
            Session::forget('coupon_id');
            Session::forget('coupon_total');
            Session::forget('coupon_total1');
            Session::forget('already');
            Session::forget('coupon_percentage');
        }
        Session::put('currency', $id);
        cache()->forget('session_currency');
    }
}
