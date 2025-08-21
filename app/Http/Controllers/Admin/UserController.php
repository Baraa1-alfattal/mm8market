<?php

namespace App\Http\Controllers\Admin;

use Datatables;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DeviceToken;
use App\Models\Notification;
use App\Models\Withdraw;
use App\Models\Currency;
use Illuminate\Support\Facades\DB;
use Google_Client;
use App\Services\FirebaseNotificationService;
use Validator;

class UserController extends Controller
{
    public function __construct(FirebaseNotificationService $firebaseNotificationService)
    {
        $this->middleware('auth:admin');
        $this->firebaseNotificationService = $firebaseNotificationService;
    }

    //*** JSON Request
    public function datatables()
    {
        $datas = User::orderBy('id', 'desc')->get();

        return Datatables::of($datas)
            ->addColumn('contact', function (User $data) {
                // Combine countrycode and phone
                return $data->country_code . ' ' . $data->phone;
            })
            ->addColumn('action', function (User $data) {
                $isSupportClass = $data->is_support == 1 ? 'drop-success' : 'drop-danger';
                $yesSelected = $data->is_support == 1 ? 'selected' : '';
                $noSelected = $data->is_support == 0 ? 'selected' : '';

                $isSupportDropdown = '<select class="process select is-support-toggle ' . $isSupportClass . '" data-id="' . $data->id . '">' .
                    '<option data-val="1" value="' . route('admin-user-support', ['id' => $data->id, 'is_support' => 1]) . '" ' . $yesSelected . '>support</option>' .
                    '<option data-val="0" value="' . route('admin-user-support', ['id' => $data->id, 'is_support' => 0]) . '" ' . $noSelected . '>not support</option>' .
                    '</select>';
              
              

                return '<div class="action-list">' .
                    '<a href="' . route('admin-user-show', $data->id) . '" > <i class="fas fa-eye"></i> Details</a>' .
                    '<a data-href="' . route('admin-user-edit', $data->id) . '" class="edit" data-toggle="modal" data-target="#modal1"> <i class="fas fa-edit"></i>Edit</a>' .
                    '<a href="javascript:;" class="send" data-email="' . $data->email . '" data-toggle="modal" data-target="#vendorform"><i class="fas fa-envelope"></i> Send</a>' .
                    $isSupportDropdown .
                    '<a href="javascript:;" data-href="' . route('admin-user-delete', $data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i></a>' .
                    '</div>';
            })
            ->rawColumns(['action', 'contact']) // Include 'contact' in rawColumns if it contains HTML
            ->toJson();
    }

    public function toggleSupport($id, $is_support)
    {
        $user = User::findOrFail($id);
        $user->is_support = $is_support;
        $user->save();

        return response()->json(['success' => true, 'message' => 'Support status updated successfully.']);
    }

    public function storeCustomerOrder(Request $request)
    {
        dd($request);
    }

    public function getSupportImages($supportId)
    {
        $images = DB::table('support_images')
            ->where('support_id', $supportId)
            ->pluck('image_path');
        //  dd( $images);
        return response()->json($images);
    }
    public function updateStatus($id, $status)
    {
        // Retrieve reply reason and extra price from request
        $reply = request()->input('reply', '');
        $extraPrice = request()->input('extra_price', 0);

        // Validate extraPrice to ensure it's a numeric value
        if (!is_numeric($extraPrice)) {
            return response()->json(['success' => false, 'message' => 'Invalid extra price value.']);
        }

        // Update the support record
        $updated = DB::table('supports')
            ->where('id', $id)
            ->update([
                'status' => $status,
                'reason' => $reply,
                'extra_price' => (float) $extraPrice, // Ensure extra_price is stored as a float
            ]);

        if ($updated > 0) {
            // Fetch the support record to get additional information, if needed
            $support = DB::table('supports')->where('id', $id)->first();

            // Prepare notification data based on the status
            $title = 'Support Status Updated';
            $body = 'The status of your support request has been updated.';

            if ($status == 1) {
                $title = 'Support Request Accepted';
                $body = 'Your support request has been accepted.';
            } elseif ($status == 2) {
                $title = 'Support Request Rejected';
                $body = 'Your support request has been rejected.';
            }

            $notificationData = [
                'title' => $title,
                'body' => $body,
            ];

            $dataForNotification = [
                'support_id' => $id,
                'is_support' => '1'
            ];

            // Send notifications to users associated with this support record
            $this->sendNotifications($support->user_id, $notificationData, $dataForNotification);

            return response()->json(['success' => true, 'message' => 'Status updated and notification sent successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to update status.']);
        }
    }


    public function sendNotifications($userId, $notificationData, $dataForNotification)
    {
        // Retrieve device tokens
        $androidTokens = Devicetoken::where('user_id', $userId)->pluck('android_token')->toArray();
        $iosTokens = Devicetoken::where('user_id', $userId)->pluck('ios_token')->toArray();

        // Combine tokens and remove NULL values
        $tokens = array_merge($androidTokens, $iosTokens);
        $tokens = array_filter($tokens, function ($token) {
            return !is_null($token) && $token !== '';
        });

        $notificationRecord = [
            'user_id' => $userId,
            'support_id' => $dataForNotification['support_id'],
            'title' => $notificationData['title'],
            'body' => $notificationData['body'],
            'created_at' => now(),
            'updated_at' => now()
        ];

        // Save the notification record
        $notification = new Notification($notificationRecord);
        $notification->type_notification = 'support';
        $notification->save();

        // Prepare the FCM headers
        $accessToken = $this->firebaseNotificationService->getGoogleAccessToken();
        $headers = [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
        ];

        // Prepare the payload data for FCM
        $payloadData = [
            //'product_id' => (string) $productId,
            'support_id' => (string) $dataForNotification['support_id'],
        ];

        foreach ($tokens as $token) {
            // Prepare the message payload for each token
            $data = [
                'message' => [
                    'notification' => $notificationData,
                    'token' => $token,
                    'data' => $payloadData
                ],
            ];

            // Debugging - check the data payload
            // dd($data);

            $dataString = json_encode($data);

            // Initialize cURL session
            $ch = curl_init();
            //curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/techno-notifications/messages:send');
            curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/mm8market-36810/messages:send');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            // Execute cURL session
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            //dd( $response);
            // Check for cURL errors
            if (curl_errno($ch)) {
                $errorMessage = curl_error($ch);
                Log::error('cURL Error: ' . $errorMessage);
                curl_close($ch);
                return response()->json(['error' => 'Failed to send notification', 'message' => $errorMessage], $httpCode);
            }

            curl_close($ch);

            // Check HTTP response code
            if ($httpCode != 200) {
                return response()->json(['error' => 'Failed to send notification', 'response' => $response], $httpCode);
            }
        }

        return response()->json(['message' => 'Notification sent successfully']);
    }








    public function destroySupport($id)
    {
        $deleted = DB::table('supports')
            ->where('id', $id)
            ->delete();

        return response()->json(['success' => $deleted > 0]);
    }

    public function getReason($id, $status)
    {
        // Use the query builder to fetch the support record with both reason and extra_price
        $support = DB::table('supports')->select('reason', 'extra_price')->where('id', $id)->first();
        //  dd($support);
        if (!$support) {
            return response()->json(['success' => false, 'message' => 'Support not found']);
        }

        // Determine which reason to return based on the status (this logic could be more complex if needed)
        $reason = ($status == 1) ? $support->reason : $support->reason;

        // Return both reason and extra_price in the response
        return response()->json(['success' => true, 'reason' => $reason, 'extra_price' => $support->extra_price]);
    }




    public function datatables_request()
    {
        $datas = DB::table('supports')
            ->join('users', 'supports.user_id', '=', 'users.id') // Join with users table to get phone
            ->join('products', 'supports.product_id', '=', 'products.id') // Join with products table to get product name
            ->select('supports.id', 'supports.name', 'supports.description', 'users.phone', 'products.name as product_name', 'supports.created_at', 'supports.updated_at', 'supports.status', 'supports.reply_user', 'supports.order_code', 'supports.order_number')
            ->orderBy('supports.id', 'DESC')
            ->get();

        return Datatables::of($datas)
            ->addColumn('status_text', function ($data) {
                switch ($data->status) {
                    case 1:
                        return 'Accepted';
                    case 2:
                        return 'Rejected'; // or return '<span class="badge badge-danger">Rejected</span>';
                    case 0:
                    default:
                        return 'Pending'; // or return '<span class="badge badge-warning">Pending</span>';
                }
            })
            ->addColumn('action', function ($data) {
                $agreeButton = '<button class="btn btn-success btn-agree" data-id="' . $data->id . '">Accepted</button>';
                $declineButton = '<button class="btn btn-danger btn-decline" data-id="' . $data->id . '">Rejected</button>';
                $replyButton = '<button class="btn btn-info btn-reply" data-id="' . $data->id . '">Reply</button>';
                $viewImagesButton = '<a href="javascript:;" data-id="' . $data->id . '" class="view-images"><i class="fas fa-image"></i> View Images</a>';
                $deleteButton = '<a href="javascript:;" data-id="' . $data->id . '" data-href="/admin/support/delete/' . $data->id . '" class="btn btn-danger delete" data-toggle="modal" data-target="#confirm-delete"><i class="fas fa-trash-alt" style="padding: 10px;"></i></a>';





                return '<div class="action-list">' . $viewImagesButton . ' ' . $agreeButton . ' ' . $declineButton . ' ' . $replyButton . ' ' . $deleteButton . '</div>';
            })
            ->rawColumns(['status_text', 'action'])
            ->toJson();
    }
    public function storeNotification(Request $request)
    {
        $accessToken = $this->firebaseNotificationService->getGoogleAccessToken();
        $headers = [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
        ];

        // Prepare Notification Data
        $notificationData = [
            'title' => $request->title,
            'body' => $request->message,
        ];

        // Notification Record for Database
        $notificationRecord = [
            'title' => $request->title,
            'body' => $request->message,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Image Upload Handling
        if ($request->hasFile('photo')) {
            $imageFile = $request->file('photo');
            $localDirectoryPath = public_path('assets/images/products/');
            if (!file_exists($localDirectoryPath)) {
                mkdir($localDirectoryPath, 0755, true);
            }
            $imageName = time() . '_' . uniqid('', true) . '.' . $imageFile->getClientOriginalExtension();
            $imagePath = 'assets/images/products/' . $imageName;
            $imageFile->move($localDirectoryPath, $imageName);
            $notificationRecord['image'] = $imagePath; // Save image path in the notification record

            // Optionally include image in notification payload if needed
            $notificationData['image'] = url($imagePath);
        }

        // Determine the type of users and notification target
        switch ($request->user_type) {
            case 'registered':
                $users = DB::table('users')->get(); // Get all users

                foreach ($users as $user) {
                    $androidTokens = DB::table('device_tokens')
                        ->where('user_id', $user->id)
                        ->pluck('android_token')
                        ->toArray();

                    $iosTokens = DB::table('device_tokens')
                        ->where('user_id', $user->id)
                        ->pluck('ios_token')
                        ->toArray();

                    $tokens = array_merge($androidTokens, $iosTokens);
                    $tokens = array_filter($tokens, function ($token) {
                        return !is_null($token) && $token !== '';
                    });

                    if (!empty($tokens)) {
                        // Save notification for each user
                        $notificationRecord['user_id'] = $user->id;
                        $notification = new Notification($notificationRecord);
                        $notification->type_notification = 'general';
                        $notification->save();

                        foreach ($tokens as $token) {
                            $data = [
                                'message' => [
                                    'notification' => [
                                        'title' => $notificationData['title'],
                                        'body' => $notificationData['body']
                                    ],
                                    'token' => $token,
                                ]
                            ];

                            $dataString = json_encode($data);

                            // Initialize cURL session
                            $ch = curl_init();
                            curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/mm8market-36810/messages:send');
                            curl_setopt($ch, CURLOPT_POST, true);
                            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                            // Execute cURL session
                            $response = curl_exec($ch);
                            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                            //dd($response);
                            // Check for cURL errors
                            return response()->json(['message' => 'Notification sent successfully to all tokens', 'status' => 200]);
                        }
                    }
                }
                break;

            case 'all':
                $data = [
                    'message' => [
                        'topic' => 'all',
                        'notification' => $notificationData,
                    ],
                ];

                // Save notification for all users
                foreach (DB::table('users')->get() as $user) {
                    $notificationRecord['user_id'] = $user->id;
                    $notification = new Notification($notificationRecord);
                    $notification->type_notification = 'general';
                    $notification->save();
                }

                $dataString = json_encode($data);

                // Initialize cURL session
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/mm8market-36810/messages:send');
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                // Execute cURL session
                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

                // Check for cURL errors
                if (curl_errno($ch)) {
                    $errorMessage = curl_error($ch);
                    curl_close($ch);
                    return response()->json(['error' => 'Failed to send notification', 'response' => $errorMessage], $httpCode);
                }

                curl_close($ch);

                // Handle HTTP response code
                if ($httpCode != 200) {
                    return response()->json(['error' => 'Failed to send notification', 'response' => $response], $httpCode);
                }
                break;

            default:
                $data = [
                    'message' => [
                        'topic' => 'unregistered',
                        'notification' => $notificationData,
                    ],
                ];

                // Save notification for unregistered users
                foreach (DB::table('users')->get() as $user) {
                    $notificationRecord['user_id'] = $user->id;
                    $notification = new Notification($notificationRecord);
                    $notification->type_notification = 'general';
                    $notification->save();
                }
                $dataString = json_encode($data);

                // Initialize cURL session
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/mm8market-36810/messages:send');
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                // Execute cURL session
                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

                // Check for cURL errors
                if (curl_errno($ch)) {
                    $errorMessage = curl_error($ch);
                    curl_close($ch);
                    return response()->json(['error' => 'Failed to send notification', 'response' => $errorMessage], $httpCode);
                }

                curl_close($ch);

                // Handle HTTP response code
                if ($httpCode != 200) {
                    return response()->json(['error' => 'Failed to send notification', 'response' => $response], $httpCode);
                }
                break;
        }

        return response()->json(['message' => 'Notification sent successfully to all tokens', 'status' => 200]);
    }







    //*** GET Request
    public function index()
    {
        return view('admin.user.index');
    }

    public function request()
    {
        return view('admin.user.request');
    }
    public function indexNotification()
    {
        return view('admin.user.notification');
    }

    //*** GET Request
    public function image()
    {
        return view('admin.generalsetting.user_image');
    }


    public function storeNotificationTest() {}
    //*** GET Request
    public function show($id)
    {
        if (!User::where('id', $id)->exists()) {
            return redirect()->route('admin.dashboard')->with('unsuccess', __('Sorry the page does not exist.'));
        }
        $data = User::findOrFail($id);
        return view('admin.user.show', compact('data'));
    }

    //*** GET Request
    public function ban($id1, $id2)
    {
        $user = User::findOrFail($id1);
        $user->ban = $id2;
        $user->update();
    }

    //*** GET Request    
    public function edit($id)
    {
        $data = User::findOrFail($id);
        return view('admin.user.edit', compact('data'));
    }

    //*** POST Request
    public function update(Request $request, $id)
    {
        //--- Validation Section
        $rules = [
            'photo' => 'mimes:jpeg,jpg,png,svg',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        $user = User::findOrFail($id);
        $data = $request->all();
        if ($file = $request->file('photo')) {
            $name = time() . str_replace(' ', '', $file->getClientOriginalName());
            $file->move('assets/images/users', $name);
            if ($user->photo != null) {
                if (file_exists(public_path() . '/assets/images/users/' . $user->photo)) {
                    unlink(public_path() . '/assets/images/users/' . $user->photo);
                }
            }
            $data['photo'] = $name;
        }
        $user->update($data);
        $msg = 'Customer Information Updated Successfully.';
        return response()->json($msg);
    }

    //*** GET Request Delete
    public function destroy($id)
    {
        $user = User::findOrFail($id);


        if ($user->reports->count() > 0) {
            foreach ($user->reports as $gal) {
                $gal->delete();
            }
        }


        if ($user->shippings->count() > 0) {
            foreach ($user->shippings as $gal) {
                $gal->delete();
            }
        }


        if ($user->packages->count() > 0) {
            foreach ($user->packages as $gal) {
                $gal->delete();
            }
        }


        if ($user->ratings->count() > 0) {
            foreach ($user->ratings as $gal) {
                $gal->delete();
            }
        }

        if ($user->notifications->count() > 0) {
            foreach ($user->notifications as $gal) {
                $gal->delete();
            }
        }

        if ($user->wishlists->count() > 0) {
            foreach ($user->wishlists as $gal) {
                $gal->delete();
            }
        }

        if ($user->withdraws->count() > 0) {
            foreach ($user->withdraws as $gal) {
                $gal->delete();
            }
        }

        if ($user->socialProviders->count() > 0) {
            foreach ($user->socialProviders as $gal) {
                $gal->delete();
            }
        }

        if ($user->conversations->count() > 0) {
            foreach ($user->conversations as $gal) {
                if ($gal->messages->count() > 0) {
                    foreach ($gal->messages as $key) {
                        $key->delete();
                    }
                }
                $gal->delete();
            }
        }
        if ($user->comments->count() > 0) {
            foreach ($user->comments as $gal) {
                if ($gal->replies->count() > 0) {
                    foreach ($gal->replies as $key) {
                        $key->delete();
                    }
                }
                $gal->delete();
            }
        }

        if ($user->replies->count() > 0) {
            foreach ($user->replies as $gal) {
                if ($gal->subreplies->count() > 0) {
                    foreach ($gal->subreplies as $key) {
                        $key->delete();
                    }
                }
                $gal->delete();
            }
        }


        if ($user->favorites->count() > 0) {
            foreach ($user->favorites as $gal) {
                $gal->delete();
            }
        }


        if ($user->subscribes->count() > 0) {
            foreach ($user->subscribes as $gal) {
                $gal->delete();
            }
        }

        if ($user->services->count() > 0) {
            foreach ($user->services as $gal) {
                if (file_exists(public_path() . '/assets/images/services/' . $gal->photo)) {
                    unlink(public_path() . '/assets/images/services/' . $gal->photo);
                }
                $gal->delete();
            }
        }


        if ($user->withdraws->count() > 0) {
            foreach ($user->withdraws as $gal) {
                $gal->delete();
            }
        }


        if ($user->products->count() > 0) {

            // PRODUCT

            foreach ($user->products as $prod) {
                if ($prod->galleries->count() > 0) {
                    foreach ($prod->galleries as $gal) {
                        if (file_exists(public_path() . '/assets/images/galleries/' . $gal->photo)) {
                            unlink(public_path() . '/assets/images/galleries/' . $gal->photo);
                        }
                        $gal->delete();
                    }
                }
                if ($prod->ratings->count() > 0) {
                    foreach ($prod->ratings as $gal) {
                        $gal->delete();
                    }
                }
                if ($prod->wishlists->count() > 0) {
                    foreach ($prod->wishlists as $gal) {
                        $gal->delete();
                    }
                }

                if ($prod->clicks->count() > 0) {
                    foreach ($prod->clicks as $gal) {
                        $gal->delete();
                    }
                }

                if ($prod->comments->count() > 0) {
                    foreach ($prod->comments as $gal) {
                        if ($gal->replies->count() > 0) {
                            foreach ($gal->replies as $key) {
                                $key->delete();
                            }
                        }
                        $gal->delete();
                    }
                }

                if (file_exists(public_path() . '/assets/images/products/' . $prod->photo)) {
                    unlink(public_path() . '/assets/images/products/' . $prod->photo);
                }

                $prod->delete();
            }


            // PRODUCT ENDS

        }
        // OTHER SECTION 



        if ($user->senders->count() > 0) {
            foreach ($user->senders as $gal) {
                if ($gal->messages->count() > 0) {
                    foreach ($gal->messages as $key) {
                        $key->delete();
                    }
                }
                $gal->delete();
            }
        }


        if ($user->recievers->count() > 0) {
            foreach ($user->recievers as $gal) {
                if ($gal->messages->count() > 0) {
                    foreach ($gal->messages as $key) {
                        $key->delete();
                    }
                }
                $gal->delete();
            }
        }


        if ($user->conversations->count() > 0) {
            foreach ($user->conversations as $gal) {
                if ($gal->messages->count() > 0) {
                    foreach ($gal->messages as $key) {
                        $key->delete();
                    }
                }
                $gal->delete();
            }
        }


        if ($user->vendororders->count() > 0) {
            foreach ($user->vendororders as $gal) {
                $gal->delete();
            }
        }

        if ($user->notivications->count() > 0) {
            foreach ($user->notivications as $gal) {
                $gal->delete();
            }
        }


        // OTHER SECTION ENDS


        //If Photo Doesn't Exist
        if ($user->photo == null) {
            $user->delete();
            //--- Redirect Section     
            $msg = 'Data Deleted Successfully.';
            return response()->json($msg);
            //--- Redirect Section Ends 
        }
        //If Photo Exist
        if (file_exists(public_path() . '/assets/images/users/' . $user->photo)) {
            unlink(public_path() . '/assets/images/users/' . $user->photo);
        }
        $user->delete();
        //--- Redirect Section     
        $msg = 'Data Deleted Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends    
    }

    //*** JSON Request
    public function withdrawdatatables()
    {
        $datas = Withdraw::where('type', '=', 'user')->orderBy('id', 'desc')->get();
        //--- Integrating This Collection Into Datatables
        return Datatables::of($datas)
            ->addColumn('email', function (Withdraw $data) {
                $email = $data->user->email;
                return $email;
            })
            ->addColumn('phone', function (Withdraw $data) {
                $phone = $data->user->phone;
                return $phone;
            })
            ->editColumn('status', function (Withdraw $data) {
                $status = ucfirst($data->status);
                return $status;
            })
            ->editColumn('amount', function (Withdraw $data) {
                $sign = Currency::where('is_default', '=', 1)->first();
                $amount = $sign->sign . round($data->amount * $sign->value, 2);
                return $amount;
            })
            ->addColumn('action', function (Withdraw $data) {
                $action = '<div class="action-list"><a data-href="' . route('admin-withdraw-show', $data->id) . '" class="view details-width" data-toggle="modal" data-target="#modal1"> <i class="fas fa-eye"></i> Details</a>';
                if ($data->status == "pending") {
                    $action .= '<a data-href="' . route('admin-withdraw-accept', $data->id) . '" data-toggle="modal" data-target="#confirm-delete"> <i class="fas fa-check"></i> Accept</a><a data-href="' . route('admin-withdraw-reject', $data->id) . '" data-toggle="modal" data-target="#confirm-delete1"> <i class="fas fa-trash-alt"></i> Reject</a>';
                }
                $action .= '</div>';
                return $action;
            })
            ->rawColumns(['name', 'action'])
            ->toJson(); //--- Returning Json Data To Client Side
    }

    //*** GET Request
    public function withdraws()
    {
        return view('admin.user.withdraws');
    }

    //*** GET Request       
    public function withdrawdetails($id)
    {
        $sign = Currency::where('is_default', '=', 1)->first();
        $withdraw = Withdraw::findOrFail($id);
        return view('admin.user.withdraw-details', compact('withdraw', 'sign'));
    }

    //*** GET Request   
    public function accept($id)
    {
        $withdraw = Withdraw::findOrFail($id);
        $data['status'] = "completed";
        $withdraw->update($data);
        //--- Redirect Section     
        $msg = 'Withdraw Accepted Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends   
    }

    //*** GET Request   
    public function reject($id)
    {
        $withdraw = Withdraw::findOrFail($id);
        $account = User::findOrFail($withdraw->user->id);
        $account->affilate_income = $account->affilate_income + $withdraw->amount + $withdraw->fee;
        $account->update();
        $data['status'] = "rejected";
        $withdraw->update($data);
        //--- Redirect Section     
        $msg = 'Withdraw Rejected Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends   
    }
}
