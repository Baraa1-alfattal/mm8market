<?php

namespace App\Http\Controllers\User;

use App\Models\Generalsetting;
use App\Models\User;
use Illuminate\Http\Request;
use App\Classes\GeniusMailer;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

use Validator;

class ForgotController extends Controller
{
    public function __construct()
    {
        // $this->middleware('guest');
    }

    public function showForgotForm()
    {
        return view('user.forgot');
    }

    public function forgot(Request $request)
    {
        $gs = Generalsetting::findOrFail(1);
        if (User::where('phone', $request->customer_phone)->exists()) {
            $user = User::where('phone', $request->customer_phone)->first();
            $subject = "Reset Password Request";

            return redirect()->back()->with('success', 'Check your mobile, we have sent an OTP code for reset password');
        } else {
            return redirect()->back()->with('errors', 'No Account Found!');
        }
    }

    public function old_forgot(Request $request)
    {
        $gs = Generalsetting::findOrFail(1);
        $input = $request->all();
        if (User::where('email', '=', $request->email)->count() > 0) {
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
                // dd($headers);
                mail($request->email, $subject, $msg, $headers);
            }
            return redirect()->back()->with('success', 'Your Password Reseted Successfully. Please Check your email for new Password.');
            //   return response()->json('Your Password Reseted Successfully. Please Check your email for new Password.');
        } else {
            return redirect()->back()->with('errors', 'No Account Found With This Email !');
        }
    }
}
