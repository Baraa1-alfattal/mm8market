<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Models\Favourites;
use App\Models\MyCart;
use App\Models\CartItem;

class UserController extends Controller
{
    public function profileupdate(Request $request)
    {

        $rules = [
            'name' => 'nullable',
            'phone' => 'required',
            'email' => 'nullable|email',
            'country_code' => 'required|string'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()]);
        }

        $user = Auth::user();

        if ($user) {

            $input = $request->only(['name', 'phone', 'email', 'country_code']);
            $input['phone'] = $request->input('phone');
            $input['country_code'] = $request->input('country_code');
            $user->update($input);
            return response()->json([
                'success' => true,
                'msg' => 'Successfully updated your profile!',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'country_code' => $user->country_code,
                ]
            ]);
        } else {

            return response()->json(['success' => false, 'msg' => 'User not authenticated.'], 401);
        }
    }






    public function deleteUserAndRelatedData()
    {


        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['error' => 'User not found'], 200);
        }

        $user = User::find($userId);

        if (!$user) {
            return response()->json(['error' => 'User not found'], 200);
        }

        try {
            \DB::beginTransaction();


            Favourites::where('user_id', $userId)->delete();


            $cart = MyCart::where('user_id', $userId)->first();
            if ($cart) {
                CartItem::where('cart_id', $cart->id)->delete();
                $cart->delete();
            }


            $user->delete();

            \DB::commit();

            return response()->json(['message' => 'User and related data deleted successfully']);
        } catch (\Exception $e) {
            \DB::rollback();
            return response()->json(['error' => 'Failed to delete user and related data'], 200);
        }
    }


    public function profileupdateImage(Request $request)
    {
        $userId = auth()->guard('api')->id();

        if ($userId) {
            $user = User::where('id', '=', $userId)->first();

            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not found.'], 404);
            }

            $updatedFields = [];

            if ($request->hasFile('photo')) {
                $image = $request->file('photo');
                $image_name = $image->getClientOriginalName();


                $localDirectoryPath = '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/';

                $image->move($localDirectoryPath, $image_name);


                $image_url = asset('assets/images/products/' . $image_name);


                $user->photo = $image_url;
            }


            $user->save();



            return response()->json([
                'success' => true,
                'message' => 'image changed successfully',
                'photo' => $user->photo,

            ]);
        }
    }

    public function getByPhone(Request $request)
    {
        $request->validate([
            'phone' => 'required|string'
        ]);

        $user = User::select('id', 'name', 'phone', 'email', 'shop_image')->where('phone', $request->phone)->with(['device_tokens'])->first();
        if ($user) {
            return response()->json([
                'success' => true,
                'message' => 'profile',
                'user' => $user,
            ]);
        }
        return response()->json(['success' => false, 'message' => 'User not found.'], 404);
    }
}
