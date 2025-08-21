<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;

use Illuminate\Http\Request;
use Auth;

use Illuminate\Support\Facades\Hash;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {

        try {
            $user = Socialite::driver('google')->stateless()->user();
            // dd($user->getId());
            $is_user = User::where('email', $user->getEmail())->first();
            // dd($user, $is_user);


            if (!$is_user) {
                $saveUser = User::create(
                    [
                        'google_id' => $user->getId(),
                        'name' => $user->getName(),
                        'email' => $user->getEmail(),
                        'password' => Hash::make($user->getName() . '@' . $user->getId()),
                    ],
                );
                 $cart = Cart::where('user_id', $saveUser->id)->get();

            if (count($cart) == 0) {

                $addcart['currency'] = 4;
                $addcart['user_id'] = $saveUser->id;
                $addcart['address_id'] = 64;
                $addcart['total'] = 0;

                $cartItems = Cart::create($addcart);
            }
            } else {
                $saveUser = User::where('email', $user->getEmail())->first();

                $saveUser->update([
                    'google_id' => $user->getId(),

                ]);
                // $saveUser = User::where('email', $user->getEmail())->first();
            }

            // Auth::loginUsingId($saveUser->id);
            // dd($saveUser);
            $cart = Cart::where('user_id', $saveUser->id)->get();

            if (count($cart) == 0) {

                $addcart['currency'] = 4;
                $addcart['user_id'] = $saveUser->id;
                $addcart['address_id'] = 64;
                $addcart['total'] = 0;

                $cartItems = Cart::create($addcart);
            }
            Auth::guard('web')->login($saveUser);

            // dd($user);
            return redirect()->route('home');
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
