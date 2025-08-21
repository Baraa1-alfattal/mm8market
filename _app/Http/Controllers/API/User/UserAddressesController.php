<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\UserAddresses;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UserAddressesController extends Controller
{
    const STATUS_HOME = 1;

    const STATUS_WORK = 2;

    const STATUS_OTHER = 3;

    public function get_my_address(Request $request)
    {
        $user_id = auth('user_api')->user()->id;
        $addresses = UserAddresses::where('user_id', $user_id)->orderBy('created_at', 'desc')->get();


        if ($addresses->isEmpty()) {
            return response()->json(array('success' => true, 'data' => $addresses, 'msg' => 'Empty record.', 'total_record' => $addresses->count()));
        } else {
            foreach ($addresses as $key => $address) {
                if ($address->isValidAddress == 0) {
                    $address->isValidAddress = false;
                } else {
                    $address->isValidAddress = true;
                }
            }

            return response()->json(array('success' => true, 'data' => $addresses, 'msg' => 'Returned all data.', 'total_record' => $addresses->count()));
        }
    }

    public function get_kinds()
    {
        $kinds = array('Home' => self::STATUS_HOME, 'work' => self::STATUS_WORK, 'other' => self::STATUS_OTHER);
        return response()->json(array('success' => true, 'data' => $kinds, 'msg' => 'Returned all data.', 'total_record' => count($kinds)));
    }

    public function add_address(Request $request)
    {
        //--- Validation Section
        $rules = [
            'country' => 'required|integer',
            'city' => 'required|min:3',
            'street' => 'required|min:3',
            'latitude' => 'required',
            'longitude' => 'required',
            'postal_code' => 'required',
            'phone' => 'required',
            // 'building ' => 'required',
            'floor' => 'required',
        ];
        // dd($request->all());

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()),422);
        }
        $min_lat = 22.50;
        $max_lat = 26;
        $min_lon = 51;
        $max_lon = 56.25;

        //--- Validation Section Ends

        // if (User::where('verification_link', '=', $request->bearerToken())->count() > 0) {
        // $user_id = User::where('verification_link', '=', $request->bearerToken())->first()->id;
        $address = new UserAddresses;
        // $address->fill($request->all());

        $address['user_id'] = auth('user_api')->user()->id;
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

        return response()->json(array('success' => true, 'msg' => 'Your address added successfully.'));
        // } else {
        //     // user not found
        //     return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'));
        // }
    }

    public function edit_address(Request $request)
    {

        //--- Validation Section
        $rules = [
            'address_id' => 'required|integer',
            'kind' => 'required|min:4',
            'country' => 'required|integer',
            'city' => 'required|min:3',
            'building' => 'required',
            'floor' => 'required',
            'street' => 'required|min:3',
            'note' => 'required|min:5',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()),422);
        }
        //--- Validation Section Ends

        // if (User::where('verification_link', '=', $request->bearerToken())->count() > 0) {
            $user_id = auth()->user()->id;
            if (User::where('id', '=', $user_id )->count() > 0) {
            // $user_id = User::where('verification_link', '=', $request->bearerToken())->first()->id;
            $has_address = UserAddresses::where('id', '=', $request->address_id)->where('user_id', '=', $user_id)->get();
            if (count($has_address) > 0) {
                $address = UserAddresses::findOrFail($request->address_id);
                $address->kind = $request->kind;
                $address->country = $request->country;
                $address->city = $request->city;
                $address->building  = $request->building;
                $address->floor = $request->floor;
                $address->street = $request->street;
                $address->note = $request->note;
                $address->update();
                return response()->json(array('success' => true, 'msg' => 'Your address updated successfully.'));
            } else {
                return response()->json(array('success' => false, 'msg' => "This address doesn't belong to the current user!"),422);
            }
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'),422);
        }
    }

    public function remove_address(Request $request)
    {
        //--- Validation Section
        $rules = [
            'address_id' => 'required|integer',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()),422);
        }
        $orders = Order::where("address_id",$request->address_id)->where("order_status","pending")->get()->count();
        // if(count($orders) > 0)
        if($orders > 0)
            return response()->json(array('success' => true, 'msg' => 'Your address can\'t be deleted'));

        //--- Validation Section Ends
        $has_address = UserAddresses::where('id', '=', $request->address_id)->where('user_id', '=',  auth('user_api')->user()->id)->get();
        if (count($has_address) > 0) {
            $review = UserAddresses::where('id', '=', $request->address_id)->where('user_id', '=',  auth('user_api')->user()->id)->first();
            $review->delete();
            return response()->json(array('success' => true, 'msg' => 'Your address has been deleted Successfully!'));
        } else {
            return response()->json(array('success' => false, 'msg' => "This address doesn't belong to the current user!"),422);
        }
    }
}
