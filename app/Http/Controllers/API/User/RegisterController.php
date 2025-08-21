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
use App\Models\DeviceToken;
use Google_Client;
use App\Services\FirebaseNotificationService;

use Illuminate\Support\Facades\DB;
use Pusher\Pusher;

class RegisterController extends Controller
{

    public function __construct(FirebaseNotificationService $firebaseNotificationService)
    {
        $this->firebaseNotificationService = $firebaseNotificationService;
    }

    public function register(Request $request)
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

       
        $deviceToken = new DeviceToken();
        if ($request->device_type == 'android') {
            $deviceToken->android_token = $request->device_token;
        } else {
            $deviceToken->ios_token = $request->device_token;
        }
        $deviceToken->user_id = $user->id;
        $deviceToken->save();

  
        $creds = $request->only(['phone', 'password']);
        try {
            if (!$jwtToken = Auth('user_api')->attempt($creds)) {
                return response()->json([
                    'response' => 'error',
                    'message' => 'invalid_mobile_or_password',
                ], 401);
            }
        } catch (JWTAuthException $e) {
            return response()->json([
                'response' => 'error',
                'message' => 'failed_to_create_token',
            ]);
        }

   
        $user->token = $jwtToken;
        $user->save();

     
        $lang = DB::table('lang_app')->first();
        $title = $lang->code === 'ar' ? 'مرحباً' : 'Welcome';
        $message = $lang->code === 'ar' ? 'مرحباً بك عزيزي العميل' : 'Welcome our dear customer';

        $notificationData = [
            'title' => $title,
            'body' => $message,
        ];

     
        Notification::create([
            'user_id' => $user->id,
            'title' => $notificationData['title'],
            'body' => $notificationData['body'],
            'created_at' => now(),
            'updated_at' => now()
        ]);

       
        $accessToken = $this->firebaseNotificationService->getGoogleAccessToken();

       
        $data = [
            'message' => [
                'token' => $request->device_token,
                'notification' => $notificationData,
            ],
        ];

      
        $headers = [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/mm8market-36810/messages:send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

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


    public function sendNotifications($userId, $notificationData)
    {



        $androidTokens = Devicetoken::where('user_id', $userId)->pluck('android_token')->toArray();
        $iosTokens = Devicetoken::where('user_id', $userId)->pluck('ios_token')->toArray();


        $data = [
            'registration_ids' => [],
            'notification' => $notificationData,
        ];

      
        if (!empty($androidTokens)) {
            $data['registration_ids'] = array_merge($data['registration_ids'], $androidTokens);
        }

       
        if (!empty($iosTokens)) {
            $data['registration_ids'] = array_merge($data['registration_ids'], $iosTokens);
        }



        $dataString = json_encode($data);


        $notificationRecord = [
            'user_id' => $userId,
            'title' => $notificationData['title'],
            'body' => $notificationData['body'],
            'created_at' => now(),
            'updated_at' => now()
        ];



        Notification::create($notificationRecord);


        $SERVER_API_KEY = 'AAAAVq1p8EA:APA91bHcr0hXUDa2paYKCqoC6UvcKEyzjX3khEdoJ6HfeprH3EwSRHmc6iQAnqc6VrfjuxZFtfKcgmx7DKnqgQnvaym94OjBhi-2dLJAzJhbo1PxYTS3e65AflbNEqgmnlob0yXc45W7';

        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];

      
        $ch = curl_init();

       
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

     
        $response = curl_exec($ch);

      
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        
        curl_close($ch);

        if ($httpCode == 200) {
            return response()->json(['message' => 'Notification sent successfully']);
        } else {
            return response()->json(['error' => 'Failed to send notification'], $httpCode);
        }
    }

    public function signInComplete(Request $request)
    {
        $gs = Generalsetting::findOrFail(1);

        $rules = [
            'phone' => 'required',
            'account_type' => 'required' 
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }

        $mobile = $request->input('phone');
        $countryCode = $request->input('country_code');

        $mobileWithoutZero = ltrim($mobile, '0');

        $request->merge(['phone' => $mobileWithoutZero]);

        $user = User::where('phone', $mobileWithoutZero)
            ->where('country_code', $countryCode)
            ->select('phone', 'account_type',  'affilate_code', 'updated_at', 'created_at', 'id', 'token', 'name', 'email', 'photo', 'country_code', 'is_support')
            ->first();
    
        if (!$user) {
            return response()->json(array('success' => false, 'msg' => 'User not found'), 404);
        }

      
        $user->account_type = $request->input('account_type');
      
        $user->save();

        $deviceToken = new DeviceToken();

        if ($request->device_type == 'android') {
            $deviceToken->android_token = $request->device_token;
        } else {
            $deviceToken->ios_token = $request->device_token;
        }
        $deviceToken->user_id = $user->id;
        $deviceToken->save();

        $currencies = Currency::all();
        $currency_default = Currency::where('is_default', 1)->first();

        return response()->json(array(
            'success' => true,
            'token' => $user->token,
            'msg' => 'User signed in successfully',
            'info' => $user,
            'currencies' => $currencies,
            'currency_default' => $currency_default
        ));
    }
}
