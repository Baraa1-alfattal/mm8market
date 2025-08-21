<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\DeviceToken;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Validator;

class LoginController extends Controller
{
    public function __construct()
    {
        // $this->middleware('guest', ['except' => ['logout', 'userLogout']]);
    }

    public function showLoginForm()
    {
        return view('front.RegisterLogin');
    }
    public function showLoginVendorForm()
    {
        return view('front.LoginVendor');
    }

    public function login_new(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'password' => 'nullable|string',
            'country_code' => 'required|string|max:5',
        ]);

        $mobile = $request->input('phone');
        $countryCode = $request->input('country_code');

        $mobileWithoutZero = ltrim($mobile, '0');

        $existingUser = User::where('phone', $mobileWithoutZero)
            ->where('country_code', $countryCode)
            ->first();

        if (!$existingUser) {
            return response()->json([
                'response' => 'error',
                'message' => 'invalid_mobile_number',
            ], 401);
        }

        if (isset($request->password)) {
            $creds = [
                'phone' => $mobileWithoutZero,
                'password' => $request->input('password')
            ];

            if (Auth::guard('web')->attempt($creds)) {
                $userData = Auth::guard('web')->user();
                session(['user' => $userData]);

                $accountType = $request->input('account_type');
                if ($userData && $accountType) {
                    $userData->update(['account_type' => $accountType]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Login successful!',
                    'user' => $userData
                ]);
            } else {
                return response()->json([
                    'response' => 'error',
                    'message' => 'invalid_password',
                ], 401);
            }
        } else {
            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
            }
            Auth::guard('web')->login($existingUser);

            $userData = Auth::guard('web')->user();
            session(['user' => $userData]);

            $accountType = $request->input('account_type');
            if ($userData && $accountType) {
                $userData->update(['account_type' => $accountType]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Login successful!',
                'user' => $userData
            ]);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'customer_phone' => 'required|string',
            'password' => 'required|string',
            'country_code_full' => 'required|string|max:5',
        ]);

        $mobile = $request->input('customer_phone');
        $countryCode = $request->input('country_code_full');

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

        if (Auth::guard('web')->attempt($creds)) {
            $userData = Auth::guard('web')->user();

            session(['user' => $userData]);

            $accountType = $request->input('account_type');
            if ($userData && $accountType) {
                $userData->update(['account_type' => $accountType]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Login successful!',
                'user' => $userData
            ]);
        } else {
            return response()->json([
                'response' => 'error',
                'message' => 'invalid_password',
            ], 401);
        }
    }

    public function submitSignIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            // Handle JSON response for validation failure
            return response()->json(['success' => false, 'errors' => $validator->errors()->all()]);
        }

        // Retrieve user by email
        $user = \Illuminate\Support\Facades\DB::table('users')->where('email', $request->email)->first();

        if (!$user) {
            return back()->withInput()->withErrors(['email' => 'The provided email does not exist.']);
        }

        // Check if password matches
        if (!Hash::check($request->password, $user->password)) {
            return back()->withInput()->withErrors(['password' => 'The provided password is incorrect.']);
        }

        // Login the user
        if (Auth::loginUsingId($user->id)) {

            $authenticatedUser = Auth::user();
            session(['user_id' => $authenticatedUser->id]);

            // Redirect based on user type
            if ($authenticatedUser->is_vendor == 1 || $authenticatedUser->is_vendor == 2) {

                return redirect()->away("https://tas-jeel.com/vendor/dashboard?user_id={$authenticatedUser->id}");
            } else {

                return redirect()->away("https://tas-jeel.com/user-package");
            }
        } else {

            return back()->withInput()->withErrors(['email' => 'Authentication failed. Please try again.']);
        }
    }


    public function logout()
    {
        Auth::guard('web')->logout();
        return redirect(route('user.login'));
    }

    // Capcha Code Image
    private function  code_image()
    {
        $actual_path = str_replace('project', '', base_path());
        $image = imagecreatetruecolor(200, 50);
        $background_color = imagecolorallocate($image, 255, 255, 255);
        imagefilledrectangle($image, 0, 0, 200, 50, $background_color);

        $pixel = imagecolorallocate($image, 0, 0, 255);
        for ($i = 0; $i < 500; $i++) {
            imagesetpixel($image, rand() % 200, rand() % 50, $pixel);
        }

        $font = $actual_path . 'assets/front/fonts/NotoSans-Bold.ttf';
        $allowed_letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        $length = strlen($allowed_letters);
        $letter = $allowed_letters[rand(0, $length - 1)];
        $word = '';
        //$text_color = imagecolorallocate($image, 8, 186, 239);
        $text_color = imagecolorallocate($image, 0, 0, 0);
        $cap_length = 6; // No. of character in image
        for ($i = 0; $i < $cap_length; $i++) {
            $letter = $allowed_letters[rand(0, $length - 1)];
            imagettftext($image, 25, 1, 35 + ($i * 25), 35, $text_color, $font, $letter);
            $word .= $letter;
        }
        $pixels = imagecolorallocate($image, 8, 186, 239);
        for ($i = 0; $i < 500; $i++) {
            imagesetpixel($image, rand() % 200, rand() % 50, $pixels);
        }
        session(['captcha_string' => $word]);
        imagepng($image, $actual_path . "assets/images/capcha_code.png");
    }

    public function saveToken(Request $request)
    {
        $rules = [
            'token'   => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()->with('errors', $validator->errors()->first());
            //   return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        dd(isset(Auth::guard('web')->user()->id));
        $deviceToken = DeviceToken::where('user_id', Auth::guard('web')->user()->id)->first();
        dd($deviceToken);

        if ($deviceToken) {
            $deviceToken->update(['web_token' => $request->token]);
        } else {
            $deviceToken = new DeviceToken();
            $deviceToken->create([
                'user_id' =>  Auth::guard('web')->user()->id,
                'web_token' => $request->token,
            ]);
        }

        // auth()->user()->update(['device_token' => $request->token]);
        return response()->json(['token saved successfully.']);
    }
}
