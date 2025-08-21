<?php

namespace App\Http\Controllers\Admin;

use App\Classes\GeniusMailer;
use App\Http\Controllers\Controller;
use App\Models\Custom_orders;
use App\Models\Generalsetting;
use App\Models\AttributeOption;
use App\Models\Order;
use App\Models\OrderTrack;
use App\Models\Product;
use App\Models\User;
use App\Models\VendorOrder;
use Datatables;
use Illuminate\Http\Request;
use App\ProductsOrdered;
use Illuminate\Support\Facades\DB;
use PDF;
use App\Models\OrderItem;
use App\Models\Attribute;
use App\Models\UserAddresses;
use App\Mail\WelcomeEmail;
use Illuminate\Support\Facades\Mail;
use App\Models\DeviceToken;
use App\Models\Notification;
use App\Models\Admin;
use App\Models\Currency;
use Illuminate\Support\Str;
use App\Http\Resources\ProductDetailsResource;
use App\Http\Resources\ProductDetailsNewResource;
use Google_Client;
use App\Services\FirebaseNotificationService;



class OrderController extends Controller
{
    public function __construct(FirebaseNotificationService $firebaseNotificationService)
    {
        $this->middleware('auth:admin');
        $this->firebaseNotificationService = $firebaseNotificationService;
    }

    //*** JSON Request
    public function datatables($status)
    {
        if ($status == 'pending') {
            $datas = Order::where('status', 'LIKE', '%Pending%')
                ->orWhere('status', 1)
                ->orderBy('id', 'desc')->get();
        } elseif ($status == 'processing') {
            $datas = Order::where('status', '=', 'processing')->orderBy('id', 'desc')->get();
        } elseif ($status == 'completed') {
            $datas = Order::where('status', '=', 'completed')->orderBy('id', 'desc')->get();
        } elseif ($status == 'declined') {
            $datas = Order::where('status', '=', 'declined')->orderBy('id', 'desc')->get();
        } elseif ($status == 'custom') {
            $datas = Custom_orders::orderBy('id', 'desc')->get();
        } else {
            $datas = Order::orderBy('id', 'desc')->get();
        }

        if ($status == 'custom') {
            return Datatables::of($datas)
                ->editColumn('created_at', function (Custom_orders $data) {
                    $date_time = strtotime($data->created_at);
                    $date = date('Y-m-d H:i:s', $date_time);
                    return $date;
                })
                ->addColumn('action', function (Custom_orders $data) {
                    $orders = '<a href="javascript:;" data-href="' . route('admin-order-edit-custom', $data->id) . '" class="delivery" data-toggle="modal" data-target="#modal1"><i class="fas fa-dollar-sign"></i> Delivery Status</a>';
                    return '<div class="godropdown"><button class="go-dropdown-toggle"> Actions<i class="fas fa-chevron-down"></i></button><div class="action-list">' . $orders . '<a href="javascript:;" data-href="' . route('admin-custom-order-delete', $data->id) . '" href="' . route('admin-order-show', $data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"> <i class="fas fa-trash-alt"></i> Delete</a></div></div>';
                })
                ->rawColumns(['id', 'action'])
                ->toJson();
        } else {
            return Datatables::of($datas)
                ->editColumn('id', function (Order $data) {
                    $id = '<a href="' . route('admin-order-invoice', $data->id) . '">' . $data->order_number . '</a>';
                    return $id;
                })
                ->editColumn('pay_amount', function (Order $data) {
                    return $data->currency_sign . round($data->pay_amount * $data->currency_value, 2);
                })

                ->addColumn('customer_email', function ($data) {
                    $user = User::find($data->user_id);
                    return $user ? $user->email : $data->customer_email;
                })
                ->addColumn('customer_phone', function ($data) {
                    $user = User::find($data->user_id);
                    return $user ? $user->country_code . $user->phone : $data->customer_phone;
                })
                ->addColumn('action', function (Order $data) {
                    $orders = '<a href="javascript:;" data-href="' . route('admin-order-edit', $data->id) . '" class="delivery" data-toggle="modal" data-target="#modal1"><i class="fas fa-dollar-sign"></i> Delivery Status</a>';

                    return '<div class="godropdown"><button class="go-dropdown-toggle"> Actions<i class="fas fa-chevron-down"></i></button><div class="action-list"><a href="' . route('admin-order-show', $data->id) . '" > <i class="fas fa-eye"></i> Details</a><a href="javascript:;" class="send" data-email="' . $data->customer_email . '" data-toggle="modal" data-target="#vendorform"><i class="fas fa-envelope"></i> Send</a><a href="javascript:;" data-href="' . route('admin-order-track', $data->id) . '" class="track" data-toggle="modal" data-target="#modal1"><i class="fas fa-truck"></i> Track Order</a>' . $orders . '</div></div>';
                })
                ->rawColumns(['id', 'action'])
                ->toJson();
        }
    }

    public function index()
    {
        return view('admin.order.index');
    }
    public function Add()
    {
        $sign = Currency::where('is_default', '=', 1)->first();

        // Fetch all categories including their images
        $categories = \DB::table('categories')->select('id', 'name', 'photo')->get(); // Use 'photo' as your actual column name for the image


        $products = \DB::table('products')
            ->where('status', 1)
            ->get(['id', 'name', 'photo', 'category_id']);


        $productsByCategory = [];
        foreach ($products as $product) {
            $productsByCategory[$product->category_id][] = $product;
        }

        // Fetch users
        $users = User::select('id', 'name', 'phone', 'email')->get();

        return view('admin.order.add', compact('sign', 'productsByCategory', 'users', 'categories'));
    }

    public function GetProductDetails($id)
    {
        $lang = request()->input('lang', 'en');

        $data = Product::with(['galleries', 'user'])
            ->where('status', 1)
            ->where('id', $id)
            ->first();

        if (!$data) {
            return response()->json([
                'success' => false,
                'product_data' => [],
                'message' => 'Empty record.',
                'total_record' => 0
            ], 422);
        } else {
            $dataResource = new ProductDetailsNewResource($data);
            $productData = $dataResource->toArray(request());


            $productData['name'] = $lang === 'en' ? ($data->name_en ?? $data->name) : ($data->name_ar ?? $data->name);

            // Set default option for attributes
            if (isset($productData['attributes'])) {
                foreach ($productData['attributes'] as &$attribute) {
                    if (isset($attribute['options'])) {
                        foreach ($attribute['options'] as &$option) {
                            $option['is_default'] = $option['is_default'] ?? false; // Ensure is_default is set
                        }
                    }
                }
            }
            // dd($productData);
            return response()->json([
                'success' => true,
                'product_data' => $productData
            ]);
        }
    }




    public function edit($id)
    {
        $data = Order::find($id);
        return view('admin.order.delivery', compact('data'));
    }

    //*** POST Request
    public function update(Request $request, $id)
    {




        // dd($request->all());
        //--- Logic Section
        $data = Order::findOrFail($id);
        $user_email = User::find($data->user_id);

        $input = $request->all();
        if ($request->payment_status == 'Completed')
            $input['payment_status'] = 1;
        else
            $input['payment_status'] = 0;
        $lang = DB::table('lang_app')->first();
        if ($data->status == "completed") {
            $input['status'] = "completed";




            $title = 'Your Order';
            $message = 'your order was completed';
            if (!empty($title) && !empty($message)) {
                $notificationData = [
                    'title' => $title,
                    'body' => $message,
                ];

                $dataForNotification = [
                    'order_id' => $id,
                    'order_number' => $data->order_number,
                    'is_order' => '1'
                ];
                $this->sendNotifications($data->user_id, $notificationData, $dataForNotification);
            }

            $data->update($input);
            //--- Logic Section Ends


            //--- Redirect Section
            $msg = 'Status Updated Successfully.';
            return response()->json($msg);
            //--- Redirect Section Ends


        } else {
            // dd($input['status']);
            if ($input['status'] == "completed") {

                //   if($lang->code == 'ar'){
                //      $title='طلبية';
                //      $message='طلبيتك اصبحت مكتملة';
                //  }else{

                //       $title='Your Order';
                //      $message='your order was completed';
                //  }


                $title = 'Your Order';
                $message = 'your order was completed';

                if (!empty($title) && !empty($message)) {
                    $notificationData = [
                        'title' => $title,
                        'body' => $message,
                    ];
                    $dataForNotification = [
                        'order_id' => $id,
                        'order_number' => $data->order_number,
                        'is_order' => '1'
                    ];
                    $this->sendNotifications($data->user_id, $notificationData, $dataForNotification);
                }

                foreach ($data->vendororders as $vorder) {
                    $uprice = User::findOrFail($vorder->user_id);
                    $uprice->current_balance = $uprice->current_balance + $vorder->price;
                    $uprice->update();
                }

                if (User::where('id', $data->affilate_user)->exists()) {
                    $auser = User::where('id', $data->affilate_user)->first();
                    $auser->affilate_income += $data->affilate_charge;
                    $auser->update();
                }


                // Send the welcome email using the WelcomeEmail Mailable
                // $mailData = [
                //     'order_number' => $data->order_number,
                //     'customer_name' => $data->customer_name,
                // ];

                // Mail::to($user_email->email)->send(new WelcomeEmail($mailData));

                $gs = Generalsetting::findOrFail(1);
                try {
                    if (!$user_email)
                        $to = $data->customer_email;
                    else
                        $to = $user_email->email;
                    $subject = 'Your order ' . $data->order_number . ' is Confirmed!';
                    $msg = "Hello " . $data->customer_name . "," . "\n Thank you for shopping with us. We are looking forward to your next visit.";
                    $headers = 'From: ' . $gs->from_name . ' <' . $gs->from_email . ">\r\n";
                    $headers .= 'Reply-To: ' . $gs->from_email . "\r\n";
                    $headers .= 'X-Mailer: PHP/' . phpversion();
                    $additionalParams = '-f' . $gs->from_email;
                    mail($to, $subject, $msg, $headers, $additionalParams);
                } catch (\Throwable $th) {
                    //throw $th;
                }

                // }
            }
            if ($input['status'] == "declined") {
                $cart = json_decode($data->cart, true); // If cart is stored as JSON

                // if ($input['status'] == "declined" && is_array($cart)) {
                //     // First loop: Update stock quantities
                //     foreach ($cart['items'] as $prod) {
                //         $x = (string)$prod['stock'];
                //         if ($x != null) {
                //             $product = Product::findOrFail($prod['item']['id']);
                //             $product->stock += $prod['qty']; // Add the quantity back to the stock
                //             $product->update();
                //         }
                //     }

                //     // Second loop: Update size quantities
                //     foreach ($cart['items'] as $prod) {
                //         $x = (string)$prod['size_qty'];
                //         if (!empty($x)) {
                //             $product = Product::findOrFail($prod['item']['id']);
                //             $x = (int)$x;
                //             $temp = explode(',', $product->size_qty); // Assuming size_qty is stored as a comma-separated string
                //             $temp[$prod['size_key']] = $x;
                //             $product->size_qty = implode(',', $temp);
                //             $product->update();
                //         }
                //     }
                // }

                //   if($lang->code == 'ar'){
                //                  $title='طلبية';
                //                  $message='لقد تم رفض طلبيتك';
                //              }else{

                //                   $title='Your Order';
                //                  $message='your order was declined';
                //              }

                //   if (!empty($title) && !empty($message)) {
                //       $notificationData = [
                //          'title' => $title,
                //          'body' => $message,
                //         ];
                //       $dataForNotification = [
                //         'order_id' => $id,
                //          'order_number' => $data->order_number,
                //       'is_order'=>'1'
                //       ];
                //       $this->sendNotifications($data->user_id, $notificationData,$dataForNotification);
                //   }



                $gs = Generalsetting::findOrFail(1);
                try {



                    $to = $user_email->email;
                    $subject = 'Your order ' . $data->order_number . ' is Declined!';
                    $msg = "Hello " . $data->customer_name . "," . "\n We are sorry for the inconvenience caused. We are looking forward to your next visit.";
                    $headers = 'From: ' . $gs->from_name . ' <' . $gs->from_email . ">\r\n";
                    $headers .= 'Reply-To: ' . $gs->from_email . "\r\n";
                    $headers .= 'X-Mailer: PHP/' . phpversion();
                    $additionalParams = '-f' . $gs->from_email;
                    mail($to, $subject, $msg, $headers, $additionalParams);
                } catch (\Throwable $th) {
                    //throw $th;
                }
            }
            if ($input['status'] == "processing") {
                // if($lang->code == 'ar'){
                //          $title='طلبية';
                //          $message='طلبيتك قيد المعالجة';
                //      }else{

                //           $title='Your Order';
                //          $message='your order was processing';
                //      }

                $title = 'Your Order';
                $message = 'your order was processing';

                if (!empty($title) && !empty($message)) {
                    $notificationData = [
                        'title' => $title,
                        'body' => $message,
                    ];
                    //  dd($data->order_number);
                    $dataForNotification = [
                        'order_id' => $id,
                        'order_number' => $data->order_number,
                        'is_order' => '1'
                    ];

                    $this->sendNotifications($data->user_id, $notificationData, $dataForNotification);
                }
            }
            if ($input['status'] == "on delivery") {
                // if($lang->code == 'ar'){
                //          $title='طلبية';
                //          $message='طلبك عند التسليم';
                //      }else{

                //           $title='Your Order';
                //          $message='your order on delivery';
                //      }

                $title = 'Your Order';
                $message = 'your order on delivery';
                if (!empty($title) && !empty($message)) {
                    $notificationData = [
                        'title' => $title,
                        'body' => $message,
                    ];
                    //  dd($data->order_number);
                    $dataForNotification = [
                        'order_id' => $id,
                        'order_number' => $data->order_number,
                        'is_order' => '1'
                    ];

                    $this->sendNotifications($data->user_id, $notificationData, $dataForNotification);
                }
            }
            // if($input['status'] == "penfing"){
            // if($lang->code == 'ar'){
            //          $title='طلبيتك';
            //          $message='طلبيتك قيد المعالجة';
            //      }else{

            //           $title='Your Order';
            //          $message='your order was processing';
            //      }

            //       if (!empty($title) && !empty($message)) {
            //           $notificationData = [
            //              'title' => $title,
            //              'body' => $message,
            //             ];
            //           $this->sendNotifications($request->user_id, $notificationData);
            //       }

            // }
            $data->update($input);

            if ($request->track_text) {
                $title = ucwords($request->status);
                $ck = OrderTrack::where('order_id', '=', $id)->where('title', '=', $title)->first();
                if ($ck) {
                    $ck->order_id = $id;
                    $ck->title = $title;
                    $ck->text = $request->track_text;
                    $ck->update();
                } else {
                    $data = new OrderTrack;
                    $data->order_id = $id;
                    $data->title = $title;
                    $data->text = $request->track_text;
                    $data->save();
                }
            }

            // dd($request->user_id);

            //      $lang=DB::table('lang_app')->first();
            //      if ($input['status'] == "pending") {
            //          if($lang->code == 'ar'){

            //          }else{

            //          }
            //      }
            //      if ($input['status'] == "processing") {
            //           dd('completed');
            //      }
            //      if ($input['status'] == "on delivery") {
            //           dd('processing');
            //      }
            //     //  dd();
            //      if ($input['status'] == "completed") {
            //         dd('12');
            //         if($lang->code == 'ar'){
            //             $title='اكتمال الطلب';
            //              $message='طلبك اصبح مكتمل';
            //          }else{
            //               $title='completed';
            //              $message='your order become completed';
            //          }
            //      }
            //      if ($input['status'] == "declined") {
            //           dd('Declined');
            //      }

            //       if (!empty($title) && !empty($message)) {
            // $notificationData = [
            //     'title' => $title,
            //     'body' => $message,


            // ];
            // //  $dataForNotification = [
            // //     'company_id' => $user->id,

            // // ];

            // $this->sendNotifications($request->user_id, $notificationData);

            //       }


            $order = VendorOrder::where('order_id', '=', $id)->update(['status' => $input['status']]);

            //--- Redirect Section
            $msg = 'Status Updated Successfully.';
            return response()->json($msg);
            //--- Redirect Section Ends

        }

        //--- Redirect Section
        $msg = 'Status Updated Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends

    }

    public function sendNotifications($userId, $notificationData, $dataForNotification)
    {

        //dd('12');
        // Retrieve device tokens
        $androidTokens = Devicetoken::where('user_id', $userId)->pluck('android_token')->toArray();
        //dd($androidTokens);
        $iosTokens = Devicetoken::where('user_id', $userId)->pluck('ios_token')->toArray();
        // dd($iosTokens);
        // Combine tokens and remove NULL values
        $tokens = array_merge($androidTokens, $iosTokens);
        $tokens = array_filter($tokens, function ($token) {
            return !is_null($token) && $token !== '';
        });

        $orderId = $dataForNotification['order_id'];
        $orderNumber = $dataForNotification['order_number'];
        $isOrder = $dataForNotification['is_order'];

        $lang = DB::table('lang_app')->first();
        if ($lang->code == 'ar') {
            $notificationRecord = [
                'user_id' => $userId,
                'order_id' => $orderId,
                'order_number' => $orderNumber,
                'title_ar' => $notificationData['title'],
                'body_ar' => $notificationData['body'],
                'created_at' => now(),
                'updated_at' => now()
            ];
        } else {
            $notificationRecord = [
                'user_id' => $userId,
                'order_id' => $orderId,
                'order_number' => $orderNumber,
                'title' => $notificationData['title'],
                'body' => $notificationData['body'],
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        $notification = new Notification($notificationRecord);
        $notification->type_notification = 'order';
        $notification->order_number = $orderNumber;
        $notification->save();

        // Retrieve access token from FirebaseNotificationService
        $accessToken = $this->firebaseNotificationService->getGoogleAccessToken();
        $headers = [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
        ];
        //dd($tokens);
        foreach ($tokens as $token) {
            // Prepare the message payload for each token
            $data = [
                'message' => [
                    'notification' => [
                        'title' => $notificationData['title'],
                        'body' => $notificationData['body']
                    ],
                    'token' => $token,
                    'data' => [
                        'order_number' => $orderNumber,
                        'order_id' => (string) $orderId,
                        'is_order' => $isOrder
                    ]
                ],
            ];

            $dataString = json_encode($data);

            // Initialize cURL session
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/techno-notifications/messages:send');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            // Execute cURL session
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            //dd($response);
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
        }

        return response()->json(['message' => 'Notification sent successfully to all tokens']);
    }


    public function pending()
    {
        return view('admin.order.pending');
    }
    public function processing()
    {
        return view('admin.order.processing');
    }
    public function completed()
    {
        return view('admin.order.completed');
    }
    public function declined()
    {
        return view('admin.order.declined');
    }

    //  public function show($id)
    //     {
    //         if (!Order::where('id', $id)->exists()) {
    //             return redirect()->route('admin.dashboard')->with('unsuccess', __('Sorry the page does not exist.'));
    //         }

    //         $order = Order::findOrFail($id);
    //         $cartProdOrder = ProductsOrdered::where('order_number', $order->order_number)->get();
    //         $cart = [];
    //         $cartProd = [];
    //         $attribute_values = [];

    //         $attributes = DB::table('cart_items')->where('cart_id', $order->cart_id)->get();

    //         foreach ($cartProdOrder as $cart_value) {
    //             $product = DB::table('products')->where('name', $cart_value->product_title)->first();
    //             $attr = json_decode($cart_value->attribute, true);
    //             $attribute_values = [];

    //             foreach ($attr as $item) {
    //                 $attributeOption = DB::table('attribute_options')->where('id', $item['id'])->first();

    //                 if ($attributeOption) {
    //                     $attributes_name = DB::table('attributes')->where('id', $attributeOption->attribute_id)->first();

    //                     if ($attributes_name) {
    //                         array_push($attribute_values, [
    //                             'attribute_value' => $item['value'],
    //                             'attribute_id' => $item['id'],
    //                             'attribute_name' => $attributes_name->name,
    //                         ]);
    //                     }
    //                 }
    //             }

    //             array_push($cartProd, [
    //                 'product_title' => $cart_value->product_title,
    //                 'product_photot' => $cart_value->product_photot,
    //                 'total_price' => $cart_value->total_price,
    //                 'detais' => $cart_value->detais,
    //                 'attribute_values' => $attribute_values,
    //             ]);
    //         }

    //         return view('admin.order.details', compact('order', 'cart', 'cartProd', 'attribute_values'));
    //     }


    // public function show($id)
    // {
    //     $order = Order::findOrFail($id);

    //     $address = UserAddresses::findOrFail($order->address_id);
    //     $user_details = User::findOrFail($order->user_id);

    //     if (!$order ) {
    //         return redirect()->route('admin.dashboard')->with('unsuccess', __('Sorry the page does not exist.'));
    //     }

    //     $cartProd = [];
    //     $attribute_values = [];

    //     $orderItems = OrderItem::where('order_id', $id)->get();

    //     foreach ($orderItems as $orderItem) {
    //         $product = Product::find($orderItem->product_id);
    //         $attributes = DB::table('cart_item_attributes')
    //             ->where('order_item_id', $orderItem->id)
    //             ->get();

    //         foreach ($attributes as $attribute) {
    //             $attributeInfo = $this->getAttributeInfo($attribute);

    //             if ($attributeInfo) {
    //                 $attribute_values[] = $attributeInfo;
    //             }
    //         }
    //         //   $price = DB::table('products_options_attributes')
    //         //             ->where('id', $attribute->products_options_attributes_id)
    //         //             ->value('price');


    //         if ($product) {
    //             // dd($orderItem->pay_amount);
    //             $cartProd[] = [
    //                 'product_title' => $product->name,
    //                 'product_photot' => $product->photo,
    //                 'total_price' => $order->pay_amount ?: 0,
    //                 'detais' => $orderItem->details ?? 1,

    //                 'attribute_values' => $attribute_values,
    //             ];
    //         }
    //     }

    //     return view('admin.order.details', compact('order', 'cartProd', 'attribute_values' ,'address', 'user_details' ));
    // }

    public function show($id)
    {


        $order = Order::findOrFail($id);

        $cartProd = ProductsOrdered::where('order_number', $order->order_number)->get();
        $orderAttributes = DB::table('order_attributes')
            ->where('order_id', $id)
            ->get();

        $attributes = [];

        foreach ($orderAttributes as $option) {
            $attributeOption = DB::table('attribute_options')
                ->where('id', $option->attribute_id)
                ->first();

            if ($attributeOption) {
                $attribute_id = $attributeOption->attribute_id;
                $attribute_name = DB::table('attributes')->where('id', $attribute_id)->value('name');

                $attributes[] = [
                    'attribute_option' => $attributeOption,
                    'attribute_name' => $attribute_name,
                ];
            }
        }

        if ($cartProd->isEmpty() && $order->insert == 'Yes') {

            $user_details = User::findOrFail($order->user_id);
            $cartProd = [];
            $attribute_values = [];
            $attribute_ids = [];

            $orderItems = OrderItem::where('order_id', $id)->get();
            $creator_details = Admin::findOrFail($order->created_by);
            $cartProd = [];
            $attribute_values = [];

            foreach ($orderItems as $orderItem) {
                $product = Product::find($orderItem->product_id);

                if ($product) {
                 
                    $attribute_ids = explode('-', $orderItem->attribute_id);

                    $attribute_values = []; 

                    foreach ($attribute_ids as $attribute_id) {
                        $attributeOption = AttributeOption::where('id', $attribute_id)->first();

                        if ($attributeOption) {

                            $attributeName = DB::table('attributes')
                                ->where('id', $attributeOption->attribute_id)
                                ->value('name');

                            $attribute_values[] = [
                                'attribute_value' => $attributeOption->name,
                                'attribute_id' => $attributeOption->attribute_id,
                                'attribute_name' => $attributeName, 
                            ];
                        }
                    }

                    $cartProd[] = [
                        'product_title' => $product->name,
                        'product_photo' => $product->photo,
                        'total_price' => $product->price,
                        'details' => $orderItem->details ?? 1,
                        'quantity' => $orderItem->quantity,
                        'balance' => $orderItem->balance,
                        'attribute_values' => $attribute_values, 
                    ];
                }
            }

            $creator_name = $creator_details->name; 
            $creator_email = $creator_details->email;
            $address = null;
            return view('admin.order.detailsNew', compact('order', 'cartProd', 'attribute_values', 'address', 'user_details', 'attributes', 'creator_email', 'creator_name'));
        }


        else if ($cartProd->isEmpty() && $order->insert == 'No') {
       
            $address = UserAddresses::findOrFail($order->address_id);
            $user_details = User::findOrFail($order->user_id);
            $cartProd = [];
            $attribute_values = [];

            $orderItems = OrderItem::where('order_id', $id)->get();

            foreach ($orderItems as $orderItem) {
                $product = Product::find($orderItem->product_id);
                $itemAttributes = DB::table('cart_item_attributes')
                    ->where('order_item_id', $orderItem->id)
                    ->get();

                foreach ($itemAttributes as $attribute) {
                    $attributeInfo = $this->getAttributeInfo($attribute);

                    if ($attributeInfo) {
                        $attribute_values[] = $attributeInfo;
                    }
                }

                if ($product) {
                    $cartProd[] = [
                        'product_title' => $product->name,
                        'product_photo' => $product->photo,
                        'total_price' => $product->price,
                        'details' => $orderItem->details ?? 1,
                        'attribute_values' => $attribute_values,
                    ];
                }
            }

            return view('admin.order.details', compact('order', 'cartProd', 'attribute_values', 'address', 'user_details', 'attributes'));
        } elseif ($order->user_id == null && $order->insert == 'No') {
            
            $cart = [];

            $attribute_values = [];

            $attribute_ids = [];

            $attributes = DB::table('cart_items')->where('cart_id', $order->cart_id)->get();

            foreach ($attributes as $value) {
                $attribute = DB::table('cart_item_attributes')
                    ->where('cart_item_id', $value->id)
                    ->whereNull('deleted_at')
                    ->get();

                if ($attribute != '[]') {
                    foreach ($attribute as $attributer) {


                        array_push($attribute_values, [
                            'attribute_value' => $attributer->attribute_value,
                            'attribute_id' => $attributer->attribute_id
                        ]);

                        array_push($attribute_ids, $attributer->attribute_id);
                    }
                }
            }


            foreach ($cartProd as $cart_value) {
                $product = DB::table('products')->where('name', "$cart_value->product_title")->first();
            }
            $address = null;
            $user_details = null;
            return view('admin.order.details', compact('order', 'cart', 'cartProd', 'attribute_values', 'address', 'user_details'));
        } else {
          

            $cart = [];
            $attribute_values = [];
            $attribute_ids = [];
            $productAttributes = [];
            $cartItems = DB::table('cart_items')->where('cart_id', $order->cart_id)->get();
            $user_details = User::findOrFail($order->user_id);
            $address = UserAddresses::find($order->address_id);
            $attributescart = [];
            $orderItems = OrderItem::where('order_id', $order->id)->get();
            $productAttributesNew = []; 
            foreach ($orderItems as $orderItem) {
                $product = Product::find($orderItem->product_id);
                $orders = Order::where('id', $orderItem->order_id)->first();

                if ($product && $orders->product_id == null) {

                    $attributescartData = DB::table('cart_item_attributes')
                        ->where('order_item_id', $orderItem->id)
                        ->get();



                    if (!isset($productAttributes[$orderItem->id])) {
                        $productAttributes[$orderItem->id] = [
                            'product_id' => $product->id,
                            'attributes' => []
                        ];
                    }

                    foreach ($attributescartData as $attribute) {
                        $result = DB::table('cart_item_attributes')
                            ->where('cart_item_id', $attribute->cart_item_id)
                            ->first();
                      
                     // foreach ($cartProd as $cartProduct) {
                          if ($result && property_exists($result, 'attribute_id')) {
                            $id = $result->attribute_id;
                            $attribute_name = DB::table('attributes')->where('id', $id)->value('name');

                            $productAttributesNew[$orderItem->id]['attributes'][] = [
                                'attribute_value' => $result->attribute_value,
                                'attribute_name' => $attribute_name,
                                
                            ];
                        } else {
                            $productAttributesNew[$orderItem->id]['attributes'][] = [
                                'attribute_value' => $result->attribute_value ?? $attribute->attribute_value, 
                                'attribute_name' => null,
                            ];
                        }

                    }
                }
            }
            //dd($productAttributesNew);

            foreach ($cartItems as $cartItem) {
                $itemAttributes = DB::table('cart_item_attributes')
                    ->where('cart_item_id', $cartItem->id)
                    ->whereNull('deleted_at')
                    ->get();

                if ($itemAttributes->isNotEmpty()) {
                    foreach ($itemAttributes as $attributer) {
                        $attribute_values[] = [
                            'attribute_value' => $attributer->attribute_value,
                            'attribute_id' => $attributer->attribute_id
                        ];

                        $attribute_ids[] = $attributer->attribute_id;
                    }
                }
            }

            foreach ($cartProd as &$cart_value) {
                $product = DB::table('products')->where('name', $cart_value['product_title'])->first();

                if ($product) {
                    $default_attributes = DB::table('products_options_attributes')
                        ->where('product_id', $product->id)
                        ->where('is_default', 1)
                        ->get();

                    if ($default_attributes) {
                        foreach ($default_attributes as $default_attribute) {
                            $attributers = json_decode($default_attribute->attribute, true);

                            foreach ($attributers as $key => $attribute_value) {
                                $attributeOption = AttributeOption::where('id', $attribute_value['id'])->first();

                                if ($attributeOption && isset($attributeOption->attribute_id)) {
                                    if (!in_array($attributeOption->attribute_id, $attribute_ids)) {
                                        $attribute_values[] = [
                                            'attribute_value' => $attribute_value['name'],
                                            'attribute_id' => $attributeOption->attribute_id
                                        ];

                                        $attribute_ids[] = $attributeOption->attribute_id;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            $attributeIndex = [];

            foreach ($cartProd as $index => &$cart_value) {

                $product = DB::table('products')->where('name', $cart_value['product_title'])->first();

                if ($product) {

                    $cart_value['product_price'] = $product->deposit_price;
                    $cart_value['product_status'] = 1;
                    $cart_value['product_Id'] = $product->id;

                    if (!isset($attributeIndex[$cart_value['product_Id']])) {
                        $attributeIndex[$cart_value['product_Id']] = 0;
                    }

                    $currentIndex = $attributeIndex[$cart_value['product_Id']];

                    $attributesForProduct = array_filter($productAttributes, function ($attribute) use ($cart_value) {
                        return $attribute['product_id'] === $cart_value['product_Id'];
                    });

                    if (!empty($attributesForProduct)) {
                        $attributesForProduct = array_values($attributesForProduct);

                        if ($currentIndex < count($attributesForProduct)) {

                            $cart_value['attributes'] = $attributesForProduct[$currentIndex]['attributes'];

                            $attributeIndex[$cart_value['product_Id']]++;
                        } else {
                        
                            $cart_value['attributes'] = [];
                        }
                    } else {
                     
                        $cart_value['attributes'] = [];
                    }
                } else {

                    $cart_value['product_price'] = null;
                    $cart_value['product_status'] = 0;
                    $cart_value['attributes'] = [];
                }
            }
          

          
         // dd($cartProd);
            
            //$productAttributesNew = [];
            
            //dd($cartProd);
            return view('admin.order.details', compact(
                'order',
                'productAttributes',
                'productAttributesNew',
                'cart',
                'cartProd',
                'attribute_values',
                'address',
                'user_details',
                'attributes',
                'attributescart'
            ));
        }
    }





    // private function getAttributeInfo($attribute)
    // {
    //     $result = DB::table('products_attributes')
    //         ->select('attribute_id')
    //         ->where('id', $attribute->attribute_id)
    //         ->first();

    //     if ($result && property_exists($result, 'attribute_id')) {
    //         $id = $result->attribute_id;
    //         $attribute_name = Attribute::where('id', $id)->value('name');

    //         $price = DB::table('products_options_attributes')
    //             ->where('id', $attribute->products_options_attributes_id)
    //             ->value('price');

    //         return [
    //             'attribute_id' => $attribute->attribute_id,
    //             'attribute_value' => $attribute->attribute_value,
    //             'attribute_name' => $attribute_name ?: '',
    //             // 'price' => $price ?: 0,
    //         ];
    //     }

    //     return null;
    // }

    private function getAttributeInfo($attribute)
    {
        if (is_object($attribute) && property_exists($attribute, 'attribute_id')) {
            $result = DB::table('products_attributes')
                ->select('attribute_id')
                ->where('id', $attribute->attribute_id)
                ->first();

            if ($result && property_exists($result, 'attribute_id')) {
                $id = $result->attribute_id;
                $attribute_name = Attribute::where('id', $id)->value('name');

                $price = DB::table('products_options_attributes')
                    ->where('id', $attribute->products_options_attributes_id)
                    ->value('price');

                return [
                    'attribute_id' => $attribute->attribute_id,
                    'attribute_value' => $attribute->attribute_value,
                    'attribute_name' => $attribute_name ?: '',
                    // 'price' => $price ?: 0,
                ];
            }
        }

        return null;
    }


    public function invoice($id)
    {
        //  if (!Order::where('id', $id)->exists()) {
        //     return redirect()->route('admin.dashboard')->with('unsuccess', __('Sorry the page does not exist.'));
        // }
        // $order = Order::findOrFail($id);

        // $cartProd = ProductsOrdered::where('order_number', $order->order_number)->get();
        // $cart = ProductsOrdered::where('order_number', $order->order_number)->get();

        $order = Order::findOrFail($id);

        //dd( $order);
        $cartProd = ProductsOrdered::where('order_number', $order->order_number)->get();
        // dd($cartProd);
        $orderAttributes = DB::table('order_attributes')
            ->where('order_id', $id)
            ->get();

        $attributes = [];

        foreach ($orderAttributes as $option) {
            $attributeOption = DB::table('attribute_options')
                ->where('id', $option->attribute_id)
                ->first();

            if ($attributeOption) {
                $attribute_id = $attributeOption->attribute_id;
                $attribute_name = DB::table('attributes')->where('id', $attribute_id)->value('name');

                // Add both the attribute option and name to the attributes array
                $attributes[] = [
                    'attribute_option' => $attributeOption,
                    'attribute_name' => $attribute_name,
                ];
            }
        }

        if ($cartProd->isEmpty() && $order->insert == 'Yes') {

            $user_details = User::findOrFail($order->user_id);
            $cartProd = [];
            $attribute_values = [];
            $attribute_ids = [];

            $orderItems = OrderItem::where('order_id', $id)->get();
            $creator_details = Admin::findOrFail($order->created_by);

            $cartProd = [];
            $attribute_values = [];

            foreach ($orderItems as $orderItem) {
                $product = Product::find($orderItem->product_id);

                if ($product) {
                    // Fetch the attribute IDs from the order item
                    $attribute_ids = explode('-', $orderItem->attribute_id);

                    $attribute_values = []; // Reset for each product

                    foreach ($attribute_ids as $attribute_id) {
                        $attributeOption = AttributeOption::where('id', $attribute_id)->first();

                        if ($attributeOption) {
                            // Fetch the attribute name from the attribute table
                            $attributeName = DB::table('attributes')
                                ->where('id', $attributeOption->attribute_id)
                                ->value('name');

                            $attribute_values[] = [
                                'attribute_value' => $attributeOption->name,
                                'attribute_id' => $attributeOption->attribute_id,
                                'attribute_name' => $attributeName, // Add the attribute name
                            ];
                        }
                    }

                    $cartProd[] = [
                        'product_title' => $product->name,
                        'product_photo' => $product->photo,
                        'total_price' => $product->price,
                        'details' => $orderItem->details ?? 1,
                        'quantity' => $orderItem->quantity,
                        'attribute_values' => $attribute_values, // Include attributes here
                    ];
                }
            }

            // Now you can pass $cartProd and $attribute_values to the Blade view
            $creator_name = $creator_details->name; // Get the name
            $creator_email = $creator_details->email;

            $address = null;
            return view('admin.order.invoiceNew', compact(
                'order',
                'cartProd',
                'attribute_values',
                'address',
                'user_details',
                'attributes',
                'creator_name',
                'creator_email'
            ));
        } else if ($cartProd->isEmpty()  && $order->insert == 'No') {

            $order = Order::findOrFail($id);

            $address = UserAddresses::findOrFail($order->address_id);
            $user_details = User::findOrFail($order->user_id);


            // if (!$order ) {
            //     return redirect()->route('admin.dashboard')->with('unsuccess', __('Sorry the page does not exist.'));
            // }

            $cartProd = [];
            $attribute_values = [];

            $orderItems = OrderItem::where('order_id', $id)->get();

            foreach ($orderItems as $orderItem) {
                $product = Product::find($orderItem->product_id);
                $attributes = DB::table('cart_item_attributes')
                    ->where('order_item_id', $orderItem->id)
                    ->get();

                foreach ($attributes as $attribute) {
                    $attributeInfo = $this->getAttributeInfo($attribute);

                    if ($attributeInfo) {
                        $attribute_values[] = $attributeInfo;
                    }
                }
                //   $price = DB::table('products_options_attributes')
                //             ->where('id', $attribute->products_options_attributes_id)
                //             ->value('price');


                if ($product) {
                    // dd($orderItem->pay_amount);
                    $cartProd[] = [
                        'product_title' => $product->name,
                        'product_photot' => $product->photo,
                        'total_price' => $order->pay_amount ?: 0,
                        'detais' => $orderItem->details ?? 1,
                        'attribute_values' => $attribute_values,
                    ];
                }
            }

            $cart = [];

            // return view('admin.order.details', compact('order', 'cartProd', 'attribute_values' ,'address', 'user_details' ));
            return view('admin.order.invoice', compact('order', 'cart', 'cartProd', 'address', 'user_details'));
        } elseif ($order->user_id == null && $order->insert == 'No') {

            $cart = [];

            $attribute_values = [];

            $attribute_ids = [];

            $attributes = DB::table('cart_items')->where('cart_id', $order->cart_id)->get();

            foreach ($attributes as $value) {
                $attribute = DB::table('cart_item_attributes')
                    ->where('cart_item_id', $value->id)
                    ->whereNull('deleted_at')
                    ->get();

                if ($attribute != '[]') {
                    foreach ($attribute as $attributer) {


                        array_push($attribute_values, [
                            'attribute_value' => $attributer->attribute_value,
                            'attribute_id' => $attributer->attribute_id
                        ]);

                        array_push($attribute_ids, $attributer->attribute_id);
                    }
                }
            }


            foreach ($cartProd as $cart_value) {
                $product = DB::table('products')->where('name', "$cart_value->product_title")->first();
            }
            $address = null;
            $user_details = null;

            // dd($cartProd[0]);        

            return view('admin.order.invoice', compact('order', 'cart', 'cartProd', 'attribute_values', 'address', 'user_details'));
        } else {


            $cart = [];
            $attribute_values = [];
            $attribute_ids = [];
            $productAttributes = [];



            $cartItems = DB::table('cart_items')->where('cart_id', $order->cart_id)->get();



            $user_details = User::findOrFail($order->user_id);


            $address = UserAddresses::find($order->address_id);



            $attributescart = [];
            $orderItems = OrderItem::where('order_id', $order->id)->get();
            $productAttributesNew = []; 
            foreach ($orderItems as $orderItem) {
                $product = Product::find($orderItem->product_id);
                $orders = Order::where('id', $orderItem->order_id)->first();

                if ($product && $orders->product_id == null) {

                    $attributescartData = DB::table('cart_item_attributes')
                        ->where('order_item_id', $orderItem->id)
                        ->get();



                    if (!isset($productAttributes[$orderItem->id])) {
                        $productAttributes[$orderItem->id] = [
                            'product_id' => $product->id,
                            'attributes' => []
                        ];
                    }
                    //dd($attributescartData);
                    // Initialize if not already defined

                    foreach ($attributescartData as $attribute) {
                        $result = DB::table('cart_item_attributes')
                            ->where('cart_item_id', $attribute->cart_item_id)
                            ->first();

                        if ($result && property_exists($result, 'attribute_id')) {
                            $id = $result->attribute_id;
                            $attribute_name = DB::table('attributes')->where('id', $id)->value('name');

                            // Append the attribute name and value to productAttributes array
                            $productAttributesNew[$orderItem->id]['attributes'][] = [
                                'attribute_value' => $result->attribute_value, // Pass attribute_value from $result
                                'attribute_name' => $attribute_name,
                            ];
                        } else {
                            // Append only attribute_value if attribute_id or name is not found
                            $productAttributesNew[$orderItem->id]['attributes'][] = [
                                'attribute_value' => $result->attribute_value ?? $attribute->attribute_value, // Use attribute_value from $result or $attribute
                                'attribute_name' => null,
                            ];
                        }


                        
                    }
                }
            }



            foreach ($cartItems as $cartItem) {
                $itemAttributes = DB::table('cart_item_attributes')
                    ->where('cart_item_id', $cartItem->id)
                    ->whereNull('deleted_at')
                    ->get();

                if ($itemAttributes->isNotEmpty()) {
                    foreach ($itemAttributes as $attributer) {
                        $attribute_values[] = [
                            'attribute_value' => $attributer->attribute_value,
                            'attribute_id' => $attributer->attribute_id
                        ];

                        $attribute_ids[] = $attributer->attribute_id;
                    }
                }
            }

            foreach ($cartProd as &$cart_value) {
                $product = DB::table('products')->where('name', $cart_value['product_title'])->first();

                if ($product) {
                    $default_attributes = DB::table('products_options_attributes')
                        ->where('product_id', $product->id)
                        ->where('is_default', 1)
                        ->get();

                    if ($default_attributes) {
                        foreach ($default_attributes as $default_attribute) {
                            $attributers = json_decode($default_attribute->attribute, true);

                            foreach ($attributers as $key => $attribute_value) {
                                $attributeOption = AttributeOption::where('id', $attribute_value['id'])->first();

                                if ($attributeOption && isset($attributeOption->attribute_id)) {
                                    if (!in_array($attributeOption->attribute_id, $attribute_ids)) {
                                        $attribute_values[] = [
                                            'attribute_value' => $attribute_value['name'],
                                            'attribute_id' => $attributeOption->attribute_id
                                        ];

                                        $attribute_ids[] = $attributeOption->attribute_id;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            $attributeIndex = [];

            foreach ($cartProd as $index => &$cart_value) {

                $product = DB::table('products')->where('name', $cart_value['product_title'])->first();

                if ($product) {

                    $cart_value['product_price'] = $product->deposit_price;
                    $cart_value['product_status'] = 1;
                    $cart_value['product_Id'] = $product->id;

                    if (!isset($attributeIndex[$cart_value['product_Id']])) {
                        $attributeIndex[$cart_value['product_Id']] = 0;
                    }

                    $currentIndex = $attributeIndex[$cart_value['product_Id']];

                    $attributesForProduct = array_filter($productAttributes, function ($attribute) use ($cart_value) {
                        return $attribute['product_id'] === $cart_value['product_Id'];
                    });

                    if (!empty($attributesForProduct)) {
                        $attributesForProduct = array_values($attributesForProduct);

                        if ($currentIndex < count($attributesForProduct)) {

                            $cart_value['attributes'] = $attributesForProduct[$currentIndex]['attributes'];

                            $attributeIndex[$cart_value['product_Id']]++;
                        } else {
                            // No more attributes to assign
                            $cart_value['attributes'] = [];
                        }
                    } else {
                        // No attributes found for this product
                        $cart_value['attributes'] = [];
                    }
                } else {

                    $cart_value['product_price'] = null;
                    $cart_value['product_status'] = 0;
                    $cart_value['attributes'] = [];
                }
            }
            

            return view('admin.order.invoice', compact(
                'order',
                'productAttributes',
                'productAttributesNew',
                'cart',
                'cartProd',
                'attribute_values',
                'address',
                'user_details',
                'attributes',
                'attributescart'
            ));
        }
    }
    public function emailsub(Request $request)
    {
        $gs = Generalsetting::findOrFail(1);

        // dd($gs->from_email );

        try {
            $data = 0;
            $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";
            $mail = mail($request->to, $request->subject, $request->message, $headers);
            if ($mail) {
                $data = 1;
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        return response()->json($data);
    }

    public function printpage($id)
    {
        // if (!Order::where('id', $id)->exists()) {
        //     return redirect()->route('admin.dashboard')->with('unsuccess', __('Sorry the page does not exist.'));
        // }
        $order = Order::findOrFail($id);
        $cartProd = ProductsOrdered::where('order_number', $order->order_number)->get();
        $cart = ProductsOrdered::where('order_number', $order->order_number)->get();


        if ($cartProd->isEmpty()) {

            $order = Order::findOrFail($id);

            $address = UserAddresses::findOrFail($order->address_id);
            $user_details = User::findOrFail($order->user_id);

            // if (!$order ) {
            //     return redirect()->route('admin.dashboard')->with('unsuccess', __('Sorry the page does not exist.'));
            // }

            $cartProd = [];
            $attribute_values = [];

            $orderItems = OrderItem::where('order_id', $id)->get();

            foreach ($orderItems as $orderItem) {
                $product = Product::find($orderItem->product_id);
                $attributes = DB::table('cart_item_attributes')
                    ->where('order_item_id', $orderItem->id)
                    ->get();

                foreach ($attributes as $attribute) {
                    $attributeInfo = $this->getAttributeInfo($attribute);

                    if ($attributeInfo) {
                        $attribute_values[] = $attributeInfo;
                    }
                }
                //   $price = DB::table('products_options_attributes')
                //             ->where('id', $attribute->products_options_attributes_id)
                //             ->value('price');


                if ($product) {
                    // dd($orderItem->pay_amount);
                    $cartProd[] = [
                        'product_title' => $product->name,
                        'product_photot' => $product->photo,
                        'total_price' => $order->pay_amount ?: 0,
                        'detais' => $orderItem->details ?? 1,

                        'attribute_values' => $attribute_values,
                    ];
                }
            }

            $cart = [];

            // return view('admin.order.details', compact('order', 'cartProd', 'attribute_values' ,'address', 'user_details' ));
            return view('admin.order.print', compact('order', 'cart', 'cartProd', 'address', 'user_details'));
        } else {
            //$cart = unserialize(bzdecompress(utf8_decode($order->cart)));
            // $cart = [];

            $attribute_values = [];

            $attribute_ids = [];

            $attributes = DB::table('cart_items')->where('cart_id', $order->cart_id)->get();

            foreach ($attributes as $value) {
                $attribute = DB::table('cart_item_attributes')
                    ->where('cart_item_id', $value->id)
                    ->whereNull('deleted_at')
                    ->get();

                if ($attribute != '[]') {
                    foreach ($attribute as $attributer) {
                        array_push($attribute_values, [
                            'attribute_value' => $attributer->attribute_value,
                            'attribute_id' => $attributer->attribute_id
                        ]);

                        array_push($attribute_ids, $attributer->attribute_id);
                    }
                }
            }


            foreach ($cartProd as $cart_value) {
                $product = DB::table('products')->where('name', "$cart_value->product_title")->first();

                $default_attributes = DB::table('products_options_attributes')
                    ->where('product_id', $product->id)
                    ->where('is_default', 1)
                    ->get();

                if (isset($default_attributes)) {
                    foreach ($default_attributes as $default_attribute) {
                        $attributers = json_decode($default_attribute->attribute, true);

                        foreach ($attributers as $key => $attribute_value) {
                            $attributeOption = AttributeOption::where('id', $attribute_value['id'])->first();

                            if ($attributeOption && isset($attributeOption->attribute_id)) {
                                if (!in_array($attributeOption->attribute_id, $attribute_ids)) {
                                    array_push($attribute_values, [
                                        'attribute_value' => $attribute_value['name'],
                                        'attribute_id' => $attributeOption->attribute_id
                                    ]);

                                    array_push($attribute_ids, $attributeOption->attribute_id);
                                }
                            }
                        }
                    }
                }
            }
            $address = null;
            $user_details = null;

            // return view('admin.order.details', compact('order', 'cart','cartProd', 'attribute_values','address', 'user_details' ));
            return view('admin.order.print', compact('order', 'cart', 'cartProd', 'address', 'user_details'));
        }
    }

    public function license(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $cart = unserialize(bzdecompress(utf8_decode($order->cart)));
        $cart->items[$request->license_key]['license'] = $request->license;
        $order->cart = utf8_encode(bzcompress(serialize($cart), 9));
        $order->update();
        $msg = 'Successfully Changed The License Key.';
        return response()->json($msg);
    }

    public function custom()
    {
        return view('admin.order.custom');
    }

    public function edit_custom($id)
    {
        $data = Custom_orders::find($id);
        return view('admin.order.delivery_custom', compact('data'));
    }

    //*** POST Request
    public function update_custom(Request $request, $id)
    {
        //--- Logic Section
        $data = Custom_orders::findOrFail($id);
        $input = $request->all();
        $data->update($input);
        //--- Redirect Section
        $msg = 'Status Updated Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends
    }

    //*** GET Request Delete
    public function destroy_custom($id)
    {
        $data = Custom_orders::findOrFail($id);
        $data->delete();
        //--- Redirect Section
        $msg = 'Data Deleted Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends
    }


    public function store(Request $request)
    {

        //dd($request);
        // Extract the related_products string and user_id
        $relatedProductsString = $request->input('related_products');
        $userId = $request->input('user_id');

        // Initialize arrays to hold IDs, quantities, prices, and attributes
        $productIds = [];
        $quantities = [];
        $prices = [];
        $attributes = [];

        // Split the string by comma to handle each product entry
        $productsData = explode(',', $relatedProductsString);

        foreach ($productsData as $productData) {
            // Split each product data by colon (:)
            $parts = explode(':', $productData);

            // Check if the parts are sufficient (at least 3)
            if (count($parts) >= 3) {
                $productIds[] = $parts[0];  // Product ID
                $quantities[] = $parts[1];  // Quantity
                $prices[] = $parts[2];      // Price

                // Handle attributes, if any
                if (isset($parts[3])) {
                    $attributes[] = $parts[3]; // Store attributes as a string (e.g., "840-836")
                } else {
                    $attributes[] = null; // No attributes
                }
            }
        }

        // Check if the user exists
        $user = User::find($userId);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        // Calculate total quantities and total price
        $totalQty = array_sum($quantities);
        $payAmount = array_sum($prices);

        // Save the order to the database
        $order = new Order();
        $order->user_id = $userId;
        $order->totalQty = $totalQty;
        $order->pay_amount = $payAmount;
        $order->order_number = Str::random(10);
        $order->cart = Str::random(10);
        $order->payment_status = 1;
        $order->customer_email = $user->email;
        $order->customer_name = $user->name;
        $order->customer_country = $request->Country;
        $order->customer_phone = $user->phone;
        $order->customer_address = $request->address;
        $order->customer_city = $request->city;
        $order->shipping_email = $user->email;
        $order->shipping_phone = $user->phone;
        $order->shipping_address = $request->address;
        $order->shipping_city = $request->city;
        $order->shipping_country = $request->Country;
        $order->method = $request->payment_method;
        $order->status = 'completed';
        $order->currency_sign = 'AED';
        $order->currency_value = 1;
        $order->shipping_cost = 0;
        $order->insert = 'Yes';
        $order->created_by = auth()->id();

        // Save the order and get the order ID
        $order->save();
        $orderId = $order->id;

        // Initialize total balance
        $totalBalance = 0;

        // Save each product as an order item and calculate balance if necessary
        foreach ($productIds as $index => $productId) {

            $product = Product::find($productId);
            if (!$product) {
                continue;
            }

            $originalPrice = $product->price;
            $balance = 0;

            if ($prices[$index] < $originalPrice) {
                $balance = $originalPrice - $prices[$index];
            }

            // Save the order item
            $orderItem = new OrderItem();
            $orderItem->order_id = $orderId;
            $orderItem->product_id = $productId;
            $orderItem->quantity = $quantities[$index];
            $orderItem->attribute_id = $attributes[$index] ?? null; // Save attributes if available
            $orderItem->balance = $balance;
            $orderItem->save();

            if (empty($attributes[$index])) {
                // Decrease stock for the product without attributes
                DB::table('products')
                    ->where('id', $productId)
                    ->decrement('stock_alert', $quantities[$index]); // Decrease stock by the ordered quantity
            } else {

                $attributeId = $attributes[$index];
                //dd($quantities[$index]);
                DB::table('products_options_attributes')
                    ->where('product_id', $productId)
                    ->whereRaw("JSON_CONTAINS(attribute, '{\"id\":\"$attributeId\"}')")
                    ->decrement('qty', $quantities[$index]);

                //dd($check);

            }
        }

        // Save the calculated balance for the user or order
        $order->balance = $totalBalance;
        // dd($totalBalance);
        $order->save(); // Update the order with the balance

        // Retrieve user details
        $userDetails = [
            'email' => $user->email,
            'name' => $user->name,
            'phone' => $user->phone,
            'country' => $user->country,
            'city' => $user->city
        ];

        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Order saved successfully!',
            'user_details' => $userDetails,

        ]);
    }








    public function AddCustomer(Request $request)
    {

        //  dd($request);
        // Validate incoming data
        // $request->validate([
        //     'name' => 'required|string|max:255',
        //     'email' => 'required|email|max:255|unique:users,email',
        //     'city' => 'required|string|max:255',
        //     'country' => 'required|string|max:255',
        //     'address' => 'nullable|string|max:255',
        //     'phone' => 'nullable|string|max:20',
        // ]);
        //     dd($request);
        //     dd([
        //     'name' => $request->input('name'),
        //     'email' => $request->input('email'),
        //     'city' => $request->input('city'),
        //     'country' => $request->input('Country'),
        //     'address' => $request->input('address'),
        //     'phone' => $request->input('phone'),
        // ]);

        // Create a new user record
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'city' => $request->input('city'),
            'country' => $request->input('Country'),
            'address' => $request->input('address'),
            'phone' => $request->input('phone'),
        ]);

        // dd($user);

        // Return a JSON response
        return response()->json([
            'success' => true,
            'message' => 'Customer saved successfully!',
            'data' => $user,
        ]);
    }

    public function fetchUsers()
    {
        $users = User::select('id', 'name', 'phone', 'email')->get();
        return response()->json($users->toArray());
    }
}
