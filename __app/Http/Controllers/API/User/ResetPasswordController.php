<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ResetPasswordController extends Controller
{
    public function __construct()
    {
        // $this->middleware('guest');
    }

    public function update_password(Request $request)
    {
        //--- Validation Section
        $rules = [
            'old_pass' => 'required',
            'new_pass' => 'required',
            'repeat_pass' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()),422);
        }

        //--- Validation Section Ends

        $old_pass = $request->old_pass;
        $new_pass = $request->new_pass;
        $repeat_pass = $request->repeat_pass;

        if (User::where('verification_link', '=', $request->bearerToken())->count() > 0) {
            $user = User::where('verification_link', '=', $request->bearerToken())->first();
            if ($old_pass) {
                if (Hash::check($old_pass, $user->password)) {
                    if ($new_pass == $repeat_pass) {
                        $input['password'] = Hash::make($new_pass);
                        $user->update($input);
                        return response()->json(array('success' => true, 'msg' => 'Your Password Reseted Successfully.'));
                    } else {
                        return response()->json(array('success' => false, 'msg' => 'Confirm password does not match.'),422);
                    }
                } else {
                    return response()->json(array('success' => false, 'msg' => 'Current password Does not match.'),422);
                }
            }
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'),422);
        }
    }
}
