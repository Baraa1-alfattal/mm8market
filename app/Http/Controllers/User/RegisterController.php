<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Generalsetting;
use App\Models\User;
use App\Classes\GeniusMailer;
use App\Models\Cart;
use App\Models\Notification;
use App\Models\Currency;
use App\Models\UserAddresses;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function getAddress(Request $request)
    {
        $phone = $request->input('phone');
        $country_code = $request->input('country_code');

        $user = User::where('phone', $phone)->where('country_code', $country_code)->first();
        if ($user) {
            $addresses = UserAddresses::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
            if ($addresses->count() > 0) {
                return response()->json([
                    'success' => true,
                    'msg' => 'All User Addresses',
                    'data' => $addresses
                ], 200);
            }
        }
        return response()->json([
            'success' => false,
            'msg' => 'no data found',
            'data' => []
        ], 204);
    }

    public function addAddress(Request $request)
    {
        $rules = [
            'country' => 'required|integer',
            'city' => 'required|min:3',
            'street' => 'required|min:3',
            'latitude' => 'required',
            'longitude' => 'required',
            'postal_code' => 'required',
            'phone' => 'required',
            'floor' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        $min_lat = 22.50;
        $max_lat = 26;
        $min_lon = 51;
        $max_lon = 56.25;

        $user = User::where('phone', $request->phone)->where('country_code', $request->countryCode)->first();

        $address = new UserAddresses;
        $address['user_id'] = $user->id;
        $address['country'] = $request["country"];
        $address['city'] = $request["city"];
        $address['building'] = $request["building"];
        $address['floor'] = $request["floor"];
        $address['street'] = $request["street"];
        $address['latitude'] = (float)$request["latitude"];
        $address['longitude'] = (float)$request["longitude"];
        $address['postal_code'] = $request["postal_code"];
        $address['note'] = $request["note"];
        $address['name'] = $request["name"];
        $address['phone'] = $request["phone"];
        if ($request["latitude"] > $min_lat && $request["latitude"] < $max_lat) {
            if ($request["longitude"] >  $min_lon && $request["longitude"] < $max_lon) {
                $address['isValidAddress'] = true;
            }
        } else {
            $address['isValidAddress'] = false;
        }
        $date = new \DateTime($address->created_at);
        $address->timestamp = $date->getTimestamp();

        $address->save();
        $date = new \DateTime($address->updated_at);
        $address->timestamp_update = $date->getTimestamp();
        $address->save();

        return response()->json(array('success' => true, 'data' => $address->id, 'msg' => 'Your address added successfully.'));
    }

    public function register_new(Request $request)
    {
        $gs = Generalsetting::findOrFail(1);
        $rules = [
            'phone' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    $exists = User::where('phone', $value)
                        ->where('country_code', $request->input('country_code'))
                        ->exists();
                    if ($exists) {
                        $fail('The phone number with this country code is already taken.');
                    }
                },
            ],
        ];

        $mobile = $request->input('phone');
        $mobileWithoutZero = ltrim($mobile, '0');
        $request->merge(['phone' => $mobileWithoutZero]);

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }

        $user = new User;
        $input = $request->all();
        $input['password'] = bcrypt($request['password']);
        $input['affilate_code'] = md5($request->name . $request->email);
        $input['country_code'] = $request->input('country_code');

        if (!empty($request->vendor)) {
            $rules = [
                'shop_name' => 'required|unique:users',
                'shop_number' => 'required|max:10'
            ];
            $customs = [
                'shop_name.unique' => 'This Shop Name has already been taken.',
                'shop_number.max' => 'Shop Number Must Be Less Than 10 Digits.'
            ];

            $validator = Validator::make($request->all(), $rules, $customs);

            if ($validator->fails()) {
                return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
            }
            $input['is_vendor'] = 1;
        }
        $user->fill($input)->save();

        $creds = $request->only(['phone', 'password']);
        try {
            if (!$jwtToken = auth('user_api')->attempt($creds)) {
                return response()->json([
                    'response' => 'error',
                    'message' => 'invalid_mobile_or_password',
                ], 401);
            }
        } catch (Exception $e) {
            return response()->json([
                'response' => 'error',
                'message' => 'failed_to_create_token',
            ]);
        }

        $user->token = $jwtToken;
        $user->save();

        Auth::guard('web')->login($user, $remember = true);

        // Return response with the JWT token and other user information
        $currencies = Currency::all();
        $currency_default = Currency::where('is_default', 1)->first();

        return response()->json([
            'success' => true,
            'token' => $jwtToken,
            'msg' => 'User created successfully',
            'info' => $user,
            'currencies' => $currencies,
            'currency_default' => $currency_default,
        ]);
    }

    public function register(Request $request)
    {
        $phoneNumber = $request->input('phone');
        $cleanPhoneNumber = ltrim($phoneNumber, '0+');
        $request->merge(['phone' => $cleanPhoneNumber]);

        $existingUser = User::where('phone', $cleanPhoneNumber)->first();
        if ($existingUser) {
            return redirect()->back()->with('errors', 'Phone number already exists.');
        }

        $gs = Generalsetting::findOrFail(1);
        if ($gs->is_capcha == 1) {
            $value = session('captcha_string');
            if ($request->codes != $value) {
                return response()->json(array('errors' => [0 => 'Please enter Correct Capcha Code.']));
            }
        }

        // Validation Section
        $rules = [
            'email'   => 'required|email|unique:users',
            'password' => 'required|confirmed'
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->with('errors', $validator->errors()->first());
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
                'shop_name' => 'unique:users',
                'shop_number'  => 'max:10'
            ];
            $customs = [
                'shop_name.unique' => 'This Shop Name has already been taken.',
                'shop_number.max'  => 'Shop Number Must Be Less Then 10 Digit.'
            ];

            $validator = Validator::make($request->all(), $rules, $customs);
            if ($validator->fails()) {

                return redirect()->back()->with('errors', $validator->errors()->first());


                // return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            $input['is_vendor'] = 1;
        }

        $user->fill($input)->save();
        if ($gs->is_verification_email == 1) {
            $to = $request->email;
            $subject = 'Verify your email address.';
            $msg = "Dear Customer,<br> We noticed that you need to verify your email address. <a href=" . url('user/register/verify/' . $token) . ">Simply click here to verify. </a>";
            //Sending Email To Customer
            if ($gs->is_smtp == 1) {
                $data = [
                    'to' => $to,
                    'subject' => $subject,
                    'body' => $msg,
                ];

                $mailer = new GeniusMailer();
                $mailer->sendCustomMail($data);
            } else {
                $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";
                mail($to, $subject, $msg, $headers);
            }
            // return response()->json('We need to verify your email address. We have sent an email to ' . $to . ' to verify your email address. Please click link in that email to continue.');
            return redirect()->back()->with('errors', `We need to verify your email address. We have sent an email to ' . $to . ' to verify your email address. Please click link in that email to continue.`);
        } else {

            $user->email_verified = 'Yes';
            $user->update();
            $notification = new Notification;
            $notification->user_id = $user->id;
            $notification->save();

            $cart = Cart::where('user_id', $user->id)->get();

            if (count($cart) == 0) {

                $addcart['currency'] = 4;
                $addcart['user_id'] = $user->id;
                $addcart['address_id'] = 64;
                $addcart['total'] = 0;

                $cartItems = Cart::create($addcart);
            }

            Auth::guard('web')->login($user);

            return redirect()->back()->with('success', 'You are Registered Successfully');
        }
    }

    public function showRegisterVendorForm()
    {
        return view('front.Register');
    }

    public function vendorRegister(Request $request)
    {
        // dd($request);
        $validator = Validator::make($request->all(), [
            'company_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|unique:users,phone',
            'password' => 'required|confirmed',
        ], [
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        // If validation fails, return error messages
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()->all()]);
        }

        // Check if the email already exists in the users table
        $existingUser = User::where('email', $request->email)->first();
        if ($existingUser) {
            return redirect()->back()->withErrors([
                'email' =>
                __('front.The email address is already registered. Please use a different email address.')
            ]);
        }

        $existingPhone = User::where('phone', $request->phone)->first();
        if ($existingPhone) {
            return redirect()->back()->withErrors(['phone' => 'The phone address is already registered. Please use a different phone number.']);
        }

        // $insert = $request->get('insert');
        // $message_result = [];

        // $messages = array(
        //     'password.confirmed' => __('s.password_not_same')
        // );

        // $validator = Validator::make($request->all(), [
        //     'password' => 'required|confirmed',
        // ], $messages);

        // if ($validator->fails()) {
        //     $messages = $validator->messages();
        //     foreach ($messages->all('<p>:message</p>') as $index => $message) {
        //         array_push($message_result, $message);
        //     }
        //     return response()->json(['success' => false, 'errors' => $message_result]);
        // }

        // // Check if email or phone already exists
        // $response = Http::post(main_url() . 'check-phone', [
        //     'phone' => $request->get('phone'),
        //     'email' => $request->get('email')
        // ]);

        // if ($response->successful()) {
        //     // Handle successful response
        //     $check_email_phone = $response->json();
        //     if (isset($check_email_phone['success']) && !$check_email_phone['success'] && isset($check_email_phone['errors'])) {
        //         $errors = "";
        //         if (is_array($check_email_phone['errors'])) {
        //             foreach ($check_email_phone['errors'] as $error) {
        //                 $errors .= $error . "<br>";
        //             }
        //         }
        //         return response()->json(['success' => false, 'errors' => $errors]);
        //     }
        // } else {
        //     // Handle unsuccessful response
        //     return response()->json(['success' => false, 'errors' => 'Error checking email or phone existence']);
        // }

        // Generate OTP
        // $otp = rand(1000, 9999);

        // Store OTP in the database
        // \Illuminate\Support\Facades\DB::table('otps')->insert([
        //     'identifier' => "971" . $request->get('phone'),
        //     'token' => $otp,
        //     'created_at' => now()
        // ]);

        // Generate verification token

        // Insert user data into users table

        // Retrieve the newly created user
        // $user = User::find($userId);

        // // Log in the user
        // Auth::guard('web')->login($user);

        // // Send OTP to user
        \App\Http\Controllers\SmsController::send_otp("971" . $request->get('phone'));

        // Return response
        return response()->json([
            'is_check' => true,
            'success' => true,
            // 'data' => $user,
            'errors' => []
        ]);
    }

    public function vendorRegisterSubmit(Request $request)
    {
        $token = md5(time() . $request->name . $request->email);

        $userId = DB::table('users')->insertGetId([
            'email' => $request->get('email'),
            'name' => $request->get('company_name'),
            'verification_link' => $token,
            'is_vendor' => 2,
            'phone' => $request->get('phone'),
            'password' => bcrypt($request->get('password')),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return response()->json([
            'is_check' => true,
            'success' => true,
            // 'data' => $user,
            'errors' => []
        ]);
    }

    public function check_phone(Request $request)
    {
        $code = $request->get('code');

        // Retrieve the phone number from the request and add the country code "971"
        $phone = "971" . $request->get('phone');

        // Verify the OTP using the formatted phone number
        $info = \App\Http\Controllers\SmsController::verify_otp($phone, $code);

        // Debugging: Output the info for inspection
        // dd($info);

        if (isset($info['type']) && $info['type'] == "success") {
            return response()->json([
                'success' => true,
                'message' => ''
            ]);
        } else {
            // Error handling: Handle failed OTP verification
            return response()->json([
                'success' => false,
                'message' => __('front.The SMS verification code is invalid')
            ]);
        }
    }

    public function token($token)
    {
        $gs = Generalsetting::findOrFail(1);

        if ($gs->is_verification_email == 1) {
            $user = User::where('verification_link', '=', $token)->first();
            if (isset($user)) {
                $user->email_verified = 'Yes';
                $user->update();
                $notification = new Notification;
                $notification->user_id = $user->id;
                $notification->save();
                Auth::guard('web')->login($user);
                return redirect()->route('home')->with('success', 'Email Verified Successfully');
            }
        } else {
            return redirect()->back();
        }
    }
}
