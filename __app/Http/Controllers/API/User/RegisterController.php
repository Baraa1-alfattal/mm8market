<?php

namespace App\Http\Controllers\API\User;

use App\Classes\GeniusMailer;
use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Generalsetting;
use App\Models\Notification;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use JWTAuthException;

class RegisterController extends Controller
{

    public function register(Request $request)
    {

        $gs = Generalsetting::findOrFail(1);
        //--- Validation Section
        $rules = [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required|unique:users',
            'password' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()),422);
        }
        //--- Validation Section Ends

        $user = new User;
        $input = $request->all();
        $input['password'] = bcrypt($request['password']);
        $token = md5(time() . $request->name . $request->email);
        $input['verification_link'] = $token;
        $input['affilate_code'] = md5($request->name . $request->email);

        if (!empty($request->vendor)) {
            //--- Validation Section
            $rules = [
                'shop_name' => 'required|unique:users',
                'shop_number' => 'required|max:10'
            ];
            $customs = [
                'shop_name.unique' => 'This Shop Name has already been taken.',
                'shop_number.max' => 'Shop Number Must Be Less Then 10 Digit.'
            ];

            $validator = Validator::make($request->all(), $rules, $customs);

            if ($validator->fails()) {
                return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()),422);
            }
            $input['is_vendor'] = 1;
        }

        $user->fill($input)->save();
        $currencies = Currency::all();
        $currency_default = Currency::where('is_default',1)->first();
        // if ($gs->is_verification_email == 1) {
        //     $to = $request->email;
        //     $subject = 'Verify your email address.';
        //     $msg = "Dear Customer,<br> We noticed that you need to verify your email address. <a href=" . url('user/register/verify/' . $token) . ">Simply click here to verify. </a>";
        //     //Sending Email To Customer
        //     if ($gs->is_smtp == 1) {
        //         $data = [
        //             'to' => $to,
        //             'subject' => $subject,
        //             'body' => $msg,
        //         ];

        //         $mailer = new GeniusMailer();
        //         $mailer->sendCustomMail($data);
        //     } else {
        //         $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";
        //         mail($to, $subject, $msg, $headers);
        //     }
        //     return response()->json(array('success' => true, 'msg' => 'We need to verify your email address. We have sent an email to ' . $to . ' to verify your email address. Please click link in that email to continue.'));
        // } else {
        //     $user->email_verified = 'Yes';
        //     $user->update();
        //     $notification = new Notification;
        //     $notification->user_id = $user->id;
        //     $notification->save();
        //     Auth::guard('web')->login($user);
        //     return response()->json(array('success' => true, 'msg' => 'User created successfully'));
        // }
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
        return response()->json(array('success' => true, 'token' => $token,'msg' => 'User created successfully','info'=>$user,'currencies'=>$currencies,'currency_default'=>$currency_default));

    }
}
