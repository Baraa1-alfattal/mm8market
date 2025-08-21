<?php

namespace App\Http\Controllers\API\Front;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\OrderStatusResource;
use App\Http\Resources\PaymentStatusResource;
use App\Http\Resources\UserResource;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\OrderTrack;
use App\Models\PaymentStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Auth;

class OrderController extends Controller
{
    public function processing_order(Request $request)
    {
        //--- Validation Section
        $rules = [
            'order_id' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends


        $id = $request->order_id;
        $order = Order::where('id', '=', $id)->first();
        if (!empty($order)) {
            if ($order->status != 1) {
                return response()->json(array('success' => false, 'msg' => "You can't processing this order because the status is not pending!"), 422);
            } else {
                // $OrderTrack = OrderTrack::where('order_id', $id)->first();
                // $OrderTrack->delete();
                $order->status = 3;
                $order->order_status = 'processing';
                $order->text = 'Order processing';
                $order->color = '#232322';
                $order->save();
                return response()->json(array('success' => true, 'msg' => "Your order has been processing successfully!"));
            }
        }
    }

    public function delivery_order(Request $request)
    {
        //--- Validation Section
        $rules = [
            'order_id' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends


        $id = $request->order_id;
        $order = Order::where('id', '=', $id)->first();
        if (!empty($order)) {
            if ($order->status != 1) {
                return response()->json(array('success' => false, 'msg' => "You can't delivery this order because the status is not pending!"), 422);
            } else {
                // $OrderTrack = OrderTrack::where('order_id', $id)->first();
                // $OrderTrack->delete();
                $order->status = 4;
                $order->order_status = 'delivery';
                $order->text = 'Order On Delivery';
                $order->color = '#895665';
                $order->save();
                return response()->json(array('success' => true, 'msg' => "Your order has been on delivery successfully!"));
            }
        }
    }

    public function complated_order(Request $request)
    {
        //--- Validation Section
        $rules = [
            'order_id' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends


        $id = $request->order_id;
        $order = Order::where('id', '=', $id)->first();
        if (!empty($order)) {
            if ($order->status != 1) {
                return response()->json(array('success' => false, 'msg' => "You can't complated this order because the status is not pending!"), 422);
            } else {
                // $OrderTrack = OrderTrack::where('order_id', $id)->first();
                // $OrderTrack->delete();
                $order->status = 2;
                $order->order_status = 'complated';
                $order->text = 'Order complated';
                $order->color = '#748569';
                $order->save();
                return response()->json(array('success' => true, 'msg' => "Your order has been complated successfully!"));
            }
        }
    }

    public function pending_order(Request $request)
    {
        //--- Validation Section
        $rules = [
            'order_id' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends


        $id = $request->order_id;
        $order = Order::where('id', '=', $id)->first();
        if (!empty($order)) {

            // $OrderTrack = OrderTrack::where('order_id', $id)->first();
            // $OrderTrack->delete();
            $order->status = 1;
            $order->order_status = 'pending';
            $order->text = 'Order pending';
            $order->color = '#000000';
            $order->save();
            return response()->json(array('success' => true, 'msg' => "Your order has been pending successfully!"));
        }
    }
    public function OrderStatus(Request $request)
    {
        $data =  OrderStatus::orderBy('created_at', 'desc')->get();
        return OrderStatusResource::collection($data);
    }

    public function PaymentStatus(Request $request)
    {
        $data =  PaymentStatus::orderBy('created_at', 'desc')->get();
        return PaymentStatusResource::collection($data);
    }

    public function get_orders_by_user_id(Request $request)
    {
        //--- Validation Section
        $rules = [
            'user_id' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()), 422);
        }
        //--- Validation Section Ends
        
       $user_id = auth()->user()->id;
       
    // dd($request->bearerToken());
        // if (User::where('verification_link', '=', $request->bearerToken())->where('id', '=', $request->user_id)->count() > 0) {
                 


        if (User::where('id', '=', $user_id )->count() > 0) {
            $ck_user = User::where('id', '=', $request->user_id)->count();
            if ($ck_user > 0) {
                $data = User::with('orders')->where('id', '=', $request->user_id)->get();
                if ($data->isEmpty()) {
                    return response()->json(array('success' => false, 'data' => $data, 'message' => 'Empty record.', 'total_record' => $data->count()), 422);
                } else {
                    //  dd($data);
                    $orders = UserResource::collection($data);
                   
                    return response()->json(array('success' => true, 'data' => $orders, 'message' => 'Returned all data.', 'total_record' => $orders->count()));
                }
            } else {
                return response()->json(array('success' => false, 'msg' => 'User not found!'),422);
            }
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'),422);
        }
    }

    public function track_order(Request $request)
    {
        //--- Validation Section
        $rules = [
            'order_number' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()),422);
        }
        //--- Validation Section 
        
         $user_id = auth()->user()->id;

        // if (User::where('verification_link', '=', $request->bearerToken())->count() > 0) {
        if (User::where('id', '=', $user_id )->count() > 0) {
            $id = $request->order_number;
            // $user_id = User::where('verification_link', '=', $request->bearerToken())->first()->id;
            $order = Order::where('order_number', '=', $id)->where('user_id', '=', $user_id)->first();
            if (!empty($order)) {
                if ($order) {
                    // dd($order);
                    $data = new OrderResource($order);
                    // $data = $order;
                    return response()->json(array('success' => true, 'data' => $data));
                } else {
                    return response()->json(array('success' => false, 'msg' => 'Order number is not found!'),422);
                }
            } else {
                return response()->json(array('success' => false, 'msg' => "The mentioned order code doesn't belong to this user token!"),422);
            }
        } else {
            // user not found
            return response()->json(array('success' => false, 'msg' => 'No Account Found With This Token.'),422);
        }
    }

    public function cancel_order_by_id(Request $request)
    {
        //--- Validation Section
        $rules = [
            'order_id' => 'required|integer'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('success' => false, 'msg' => $validator->getMessageBag()->toArray()),422);
        }
        //--- Validation Section Ends


        $id = $request->order_id;
        $order = Order::where('id', '=', $id)->first();
        if (!empty($order)) {
            if ($order->status != 1) {
                return response()->json(array('success' => false, 'msg' => "You can't cancel this order because the status is not pending!"),422);
            } else {
                // $OrderTrack = OrderTrack::where('order_id', $id)->first();
                // $OrderTrack->delete();
                $order->status = 5;
                $order->order_status = 'canceled';
                $order->text = 'Order canceled';
                $order->color = '#784562';
                $order->save();
                return response()->json(array('success' => true, 'msg' => "Your order has been cancelled successfully!"));
            }
        }
    }
    
    public function ngeniusHook(Request $request) {
        $data= $request->all();
        info($data);
        // info($request->fullUrl());
        info($data["eventName"]);
        // info($data["order"]["_embedded"]["payment"][0]["paymentMethod"]["name"]);

        if($data["eventName"] === 'PURCHASED'){
            $order = Order::where('order_reference', $data["order"]["reference"])->first();
            $order->payment_status = "completed";
            $order->method = $data["order"]["_embedded"]["payment"][0]["paymentMethod"]["name"];
            $order->text_payment ="the payment is completed";
            // info(is_null($order->event) ? true:false);
            $order->save();
        }
        
        if($data["eventName"] === 'POST_AUTH_FRAUD_CHECK_ACCEPTED'){
            $order = Order::where('order_reference', $data["order"]["reference"])->first();
            $order->payment_status = "completed";
            $order->method = $data["order"]["_embedded"]["payment"][0]["paymentMethod"]["name"];
            $order->text_payment ="the payment is completed";
            // info(is_null($order->event) ? true:false);
            $order->save();
        }
        
        if($data["eventName"] === 'PURCHASE_REVERSED'){
            $order = Order::where('order_reference',$data["order"]["reference"])->first();
            $order->payment_status = "pending";
            $order->text_payment ="the payment is pending";
            // info(is_null($order->event) ? true:false);
            $order->save();
        }
        
        if($data["eventName"] === 'POST_AUTH_FRAUD_CHECK_REJECTED'){
            $order = Order::where('order_reference',$data["order"]["reference"])->first();
            $order->payment_status = "pending";
            $order->text_payment ="the payment is pending";
            // info(is_null($order->event) ? true:false);
            $order->save();
        }
        
        if($data["eventName"] === 'POST_AUTH_FRAUD_CHECK_REVIEW'){
            $order = Order::where('order_reference',$data["order"]["reference"])->first();
            $order->payment_status = "pending";
            $order->text_payment ="the payment is pending";
            // info(is_null($order->event) ? true:false);
            $order->save();
        }
        

        // info($order ?? '');
        return response()->json(['msg' => 'success'], 200);
    }

}
