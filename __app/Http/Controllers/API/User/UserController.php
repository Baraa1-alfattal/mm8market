<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function profileupdate(Request $request)
    {
        //--- Validation Section
        $rules = [
            'name' => 'required|min:4',
            'phone' => 'required',
            'address' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        if (User::where('verification_link', '=', $request->bearerToken())->count() > 0) {
            $user_id = User::where('verification_link', '=', $request->bearerToken())->first()->id;
            $input = $request->all();
            $user = User::findOrFail($user_id);
            $user->update($input);
            return response()->json(array('success' => true, 'msg' => 'Successfully updated your profile!'));
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'),422);
        }
    }
}
