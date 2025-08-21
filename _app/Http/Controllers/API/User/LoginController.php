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
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Classes\Otp;
use Illuminate\Http\Response;
use App\Helpers\AppHelper;
use App\Models\DeviceToken;



class LoginController extends Controller
{
    public function __construct()
    {

        // $this->middleware('guest', ['except' => ['logout', 'userLogout']]);
    }



    public function login(Request $request)
    {

        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string',
            'country_code' => 'required|string|max:5',
            'device_type' => 'required|string',
            'device_token' => 'required|string',
        ]);


        $mobile = $request->input('phone');
        $countryCode = $request->input('country_code');

        $mobileWithoutZero = ltrim($mobile, '0');


        $creds = [
            'phone' => $mobileWithoutZero,
            'password' => $request->input('password')
        ];

        $existingUser = User::where('phone', $mobileWithoutZero)
            ->where('country_code', $countryCode)
            ->first();


        if (!$existingUser) {
            return response()->json([
                'response' => 'error',
                'message' => 'invalid_mobile_number',
            ], 401);
        }

        try {
            $token = Auth('user_api')->attempt($creds);

            if (!$token) {
                $existingUser = User::where('phone', $mobileWithoutZero)
                    ->where('country_code', $countryCode)
                    ->first();

                if (!$existingUser) {
                    return response()->json([
                        'response' => 'error',
                        'message' => 'invalid_mobile_number',
                    ], 401);
                } else {
                    return response()->json([
                        'response' => 'error',
                        'message' => 'invalid_password',
                    ], 401);
                }
            }


            $userData = User::where('id', auth('user_api')->id())->first();


            $existingToken = DeviceToken::where('user_id', $userData->id)
                ->where(function ($query) use ($request) {
                    if ($request->device_type === 'android') {
                        $query->where('android_token', $request->device_token);
                    } else {
                        $query->where('ios_token', $request->device_token);
                    }
                })
                ->first();


            if (!$existingToken) {
                $deviceToken = new DeviceToken();
                $deviceToken->user_id = $userData->id;

                if ($request->device_type === 'android') {
                    $deviceToken->android_token = $request->device_token;
                } else {
                    $deviceToken->ios_token = $request->device_token;
                }

                $deviceToken->save();
            }



            $accountType = $request->input('account_type');
            if ($userData && $accountType) {
                $userData->update(['account_type' => $accountType]);
            }
        } catch (JWTAuthException $e) {
            return response()->json([
                'response' => 'error',
                'message' => 'failed_to_create_token',
            ]);
        }

        return response()->json([
            'success' => true,
            'token' => $token,
            'info' => $userData
        ]);
    }



    public function logout(Request $request)
    {


        $user = Auth::guard('api')->user();

        $deviceType = $request->device_type;


        if ($request->device_type == 'android') {
            DeviceToken::where('user_id', $user->id)
                ->where('android_token', $request->device_token)

                ->delete();
        } else {
            DeviceToken::where('user_id', $user->id)
                ->where('ios_token', $request->device_token)

                ->delete();
        }



        return response()->json([
            'status' => true,
            'message' => __('Successfully logged out')
        ], 200);
    }

    public function responseWithJson($success, $message, $data = [], $statusCode = Response::HTTP_OK)
    {
        return response()->json([
            'success' => $success,
            'message' => __($message),
            'data' => $data
        ])->status($statusCode);
    }


    public static function SendSMS($mobile, $otp)
    {


        try {
            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => Config::get('constants.msg91')['url'] . Config::get('constants.msg91')['template_id'] . '&mobile=' . $mobile . '&authkey=' . Config::get('constants.msg91')['authkey'],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_POSTFIELDS => json_encode(["OTP" => $otp]),
                CURLOPT_HTTPHEADER => [
                    "Content-Type: application/JSON"
                ],
            ]);




            $response = json_decode(curl_exec($curl), true);

            return $response['type'] == 'success' ? true : false;
        } catch (\Throwable $th) {

            return false;
        }
    }

    public function sendVerificationCode(Request $request)
    {

        $validator = Validator::make(request()->all(), [
            'country_code' => 'required|numeric',
            'mobile' => 'required|regex:/[0-9]/'
        ]);

        if ($validator->fails()) {
            ErrorLogs::addToLog('Send Verification Code', $validator->messages()->first());
            return $this->errorResponse(Response::HTTP_CONFLICT, $validator->messages()->first());
        }


        $mobile = $request->mobile;
        $mobileWithoutZero = $mobile;

        if (substr($mobile, 0, 1) === '0') {

            $mobileWithoutZero = ltrim($mobile, '0');
        }
        $mobileWithCountryCode = $request->country_code . $mobileWithoutZero;

        $user = User::where('phone', '=', $mobileWithCountryCode)->first();

        $full_mobile_number = $request->country_code . $mobileWithoutZero;


        $otp = Otp::generate($full_mobile_number, 4, 180);


        $response = AppHelper::SendSMS($full_mobile_number, $otp->token);

        if (!$response) {
        }

        return response()->json([
            'success' => true,
            'message' => __("Check your mobile, we have sent an OTP code for sign in."),

        ]);
    }




    public function validateMobileNumber(Request $request)
    {
        $request->validate([
            'mobile' => 'required|regex:/[0-9]/',
            'otp_code' => 'required|regex:/[0-9]{4}/',
        ]);

        $mobile = $request->mobile;
        $mobileWithoutZero = $mobile;

        if (substr($mobileWithoutZero, 0, 3) === '971') {
            $mobileWithoutZero = '971' . ltrim(substr($mobileWithoutZero, 3), '0');
        }

        $otp = Otp::validate($mobileWithoutZero, $request->otp_code);

        if (!$otp->status) {
            return response()->json([
                'success' => false,
                'message' => __($otp->message),

            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => __("Virified Successfully"),

        ]);
    }

    public function existMobile(Request $request)
    {

        $request->validate([
            'mobile' => 'required|numeric',
            'country_code' => 'required|string|max:5',
        ]);


        $mobile = $request->input('mobile');
        $countryCode = $request->input('country_code');


        $user = User::where('phone', $mobile)->where('country_code', $countryCode)->first();

        if (!$user) {
            return response()->json(['status' => true, 'message' => 'رقم الهاتف غير موجود'], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'رقم الهاتف موجود'], 200);
        }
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
