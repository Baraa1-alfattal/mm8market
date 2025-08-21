<?php

namespace App\Http\Controllers;

use App\AppNotifications;
use App\Models\Product;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\Request;
use Validator;
use Auth;
use Carbon\Carbon;
use LaravelLocalization;



class RatingController extends Controller
{
    public function store(Request $request)
    {
        //--- Validation Section
        $rules = [
            'comment'      => 'required',
            'rating'      => 'required',

        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->with(array('errors' => $validator->getMessageBag()->toArray()));
        }

        $user = Auth::guard('web')->user();

        if ($user) {

            $checkRating = Rating::where('user_id', $user->id)->where('product_id', $request->product_id)->first();

            $currentDate = Carbon::now();
            if ($checkRating) {
                $checkRating->update([
                    'review' => $request->comment,
                    'rating' => $request->rating,
                    'review_date' => $currentDate
                ]);
            } else {
                $rating['review'] = $request->comment;
                $rating['rating'] = $request->rating;
                $rating['user_id'] = $user->id;
                $rating['product_id'] = $request->product_id;
                $rating['review_date'] = $currentDate;

                $newRating = Rating::create($rating);
            }
            
            $array = [
                'user' => User::find($user->id),
                'title' => 'Rating Product',
                'type' => 'Rating',
                'product_id' => $request->product_id,
                'message' => str_replace('{product_title}', LaravelLocalization::getCurrentLocaleName() == 'Arabic' ? Product::where('id', $request->product_id)->first()->name_ar : Product::where('id', $request->product_id)->first()->name, trans("notification.Your are add review to {product_title} product")),
                'body' => str_replace('{product_title}', LaravelLocalization::getCurrentLocaleName() == 'Arabic' ? Product::where('id', $request->product_id)->first()->name_ar : Product::where('id', $request->product_id)->first()->name, trans("notification.Your are add review to {product_title} product")),
            ];
            $this->notification($array);
            return redirect()->back()->with('success', 'You have successfully Add Your Review !');
        } else {
            return redirect()->back()->with('error', 'You Have To login First To Be Able Add a Review !');
        }
    }
    
    public function notification($array)
    {
        $device_tokens = [];
        // dd($array['user']->device_tokens);

        foreach ($array['user']->device_tokens as $token) {

            if (!empty($token->web_token)) array_push($device_tokens, $token->web_token);
        }
        $notification = AppNotifications::create([
            'user_id' => $array['user']->id,
            'title' => $array['title'],
            'message' => $array['message'],
            'body' => $array['body'],
            'is_read' => 0,
            'type' => $array['type'],
            'product_id' => $array['product_id'] ?? '',
        ]);

        $message = array(
            'notification' => $notification,
            'time' => date('H:i:s'),
            'batch' => $array['batch'] ?? 0,
            'badge' => AppNotifications::where(['user_id' => $array['user']->id, 'is_read' => 0])->count() ?? 0,
            'sound' => 'default',
            'body' => $array['body'],
            'title' => $array['title']
        );

        $fields = array(
            'registration_ids' => $device_tokens,
            'data' => $message,
            'notification' => $message
        );
        // dd($device_tokens);

        $headers = array(
            'Authorization: key=AAAAZ8qWz9g:APA91bFbX_5I3vDO6Br6K3gtzLBV5a538pd1RbHdlMApYz-GBTKzPI2zYA0R5PQ7pqvqayU0_ZJhMCYsglmWCqDqOUXKWWOyKsmmCNg89k1aPuLTXIkiHMACCHPg_9xMWXTFthmEq0NW',
            'Content-Type: application/json',
        );
        $FIREBASE_URL = 'https://fcm.googleapis.com/fcm/send';
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $FIREBASE_URL);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
            // dd($ch);
            $result = curl_exec($ch);

            // dd($result);

            if ($result === false) return false;

            curl_close($ch);

            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }
}
