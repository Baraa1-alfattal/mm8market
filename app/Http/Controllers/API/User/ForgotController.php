<?php

namespace App\Http\Controllers\API\User;

use App\Classes\GeniusMailer;
use App\Http\Controllers\Controller;
use App\Models\Generalsetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class ForgotController extends Controller
{
    public function __construct()
    {
        // $this->middleware('guest');
    }

    public function forgot(Request $request)
    {
        //--- Validation Section
        $rules = [
            'email' => 'required|email',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends

        $gs = Generalsetting::findOrFail(1);
        $input = $request->all();
        if (User::where('email', '=', $request->email)->count() > 0) {
            // user found
            $admin = User::where('email', '=', $request->email)->firstOrFail();
            $autopass = Str::random(8);
            $input['password'] = bcrypt($autopass);
            $admin->update($input);
            $subject = "Reset Password Request";
            $msg = "Your New Password is : " . $autopass;
            if ($gs->is_smtp == 1) {
                $data = [
                    'to' => $request->email,
                    'subject' => $subject,
                    'body' => $msg,
                ];

                $mailer = new GeniusMailer();
                $mailer->sendCustomMail($data);
            } else {
                $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";
                mail($request->email, $subject, $msg, $headers);
            }
            return response()->json(array('success' => true, 'msg' => 'Your Password Reseted Successfully. Please Check your email for new Password.'));
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Email.'), 422);
        }
    }

    public function updatePassword(Request $request)
    {
        // $validator = Validator::make(
        //     request()->all(),
        //     [
        //         'email' => 'required_without:mobile|exists:users',
        //         'mobile' => 'required_without:email'
        //     ],
        //     [
        //         'email.required_without' => __("Email is required"),
        //         'email.exists' => __("Email is not exist"),
        //         'mobile.required_without' => __("Mobile is required"),

        //     ]
        // );

        // if ($validator->fails())
        // {
        //     ErrorLogs::addToLog('update password', $validator->errors()->first(), ['email' => $request['email'], 'mobile' => $request['mobile']]);
        //     return $this->errorResponse(422, $validator->errors()->first());
        // }

        $mobile = $request->input('phone');

        $mobileWithoutZero = ltrim($mobile, '0');

        $request->merge(['phone' => $mobileWithoutZero]);

        $user = User::where('phone', '=', $mobileWithoutZero)->first();
        //return $user;

        if (!isset($user)) {
            return response()->json([
                'error' => __('User Not Found')
            ], 401);
        }

        // $otp = OtpValidate::where('identifier', '=', $mobileWithoutZero)->where('valid', 0)->first();
        // if ($otp) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => __('Mobile Number Not Valid')
        //     ], 401);
        // }

        $user->update(['password' => bcrypt($request['password'])]);

        return response()->json([
            'status' => true,
            'message' => 'Password reset successfully'
        ], 200);
    }
}
