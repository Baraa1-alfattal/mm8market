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

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    //*** JSON Request
    public function datatables($status)
    {
        if ($status == 'pending') {
            $datas = Order::where('status', '=', 'pending')->get();
        } elseif ($status == 'processing') {
            $datas = Order::where('status', '=', 'processing')->get();
        } elseif ($status == 'completed') {
            $datas = Order::where('status', '=', 'completed')->get();
        } elseif ($status == 'declined') {
            $datas = Order::where('status', '=', 'declined')->get();
        } elseif ($status == 'custom') {
            $datas = Custom_orders::orderBy('id', 'desc')->get();
        } else {
            $datas = Order::orderBy('id', 'desc')->get();
        }

        //--- Integrating This Collection Into Datatables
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
                ->toJson(); //--- Returning Json Data To Client Side
        } else {
            return Datatables::of($datas)
                ->editColumn('id', function (Order $data) {
                    $id = '<a href="' . route('admin-order-invoice', $data->id) . '">' . $data->order_number . '</a>';
                    return $id;
                })
                ->editColumn('pay_amount', function (Order $data) {
                    return $data->currency_sign . round($data->pay_amount * $data->currency_value, 2);
                })
                ->addColumn('action', function (Order $data) {
                    $orders = '<a href="javascript:;" data-href="' . route('admin-order-edit', $data->id) . '" class="delivery" data-toggle="modal" data-target="#modal1"><i class="fas fa-dollar-sign"></i> Delivery Status</a>';
                    return '<div class="godropdown"><button class="go-dropdown-toggle"> Actions<i class="fas fa-chevron-down"></i></button><div class="action-list"><a href="' . route('admin-order-show', $data->id) . '" > <i class="fas fa-eye"></i> Details</a><a href="javascript:;" class="send" data-email="' . $data->customer_email . '" data-toggle="modal" data-target="#vendorform"><i class="fas fa-envelope"></i> Send</a><a href="javascript:;" data-href="' . route('admin-order-track', $data->id) . '" class="track" data-toggle="modal" data-target="#modal1"><i class="fas fa-truck"></i> Track Order</a>' . $orders . '</div></div>';
                })
                ->rawColumns(['id', 'action'])
                ->toJson(); //--- Returning Json Data To Client Side
        }
    }
    public function index()
    {
        return view('admin.order.index');
    }

    public function edit($id)
    {
        $data = Order::find($id);
        return view('admin.order.delivery', compact('data'));
    }

    //*** POST Request
    public function update(Request $request, $id)
    {

        //--- Logic Section
        $data = Order::findOrFail($id);

        $input = $request->all();
        if ($data->status == "completed") {

            // Then Save Without Changing it.
            $input['status'] = "completed";
            $data->update($input);
            //--- Logic Section Ends


            //--- Redirect Section
            $msg = 'Status Updated Successfully.';
            return response()->json($msg);
            //--- Redirect Section Ends

        } else {
            if ($input['status'] == "completed") {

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



                $gs = Generalsetting::findOrFail(1);
                if ($gs->is_smtp == 1) {
                    $maildata = [
                        'to' => $data->customer_email,
                        'subject' => 'Your order ' . $data->order_number . ' is Confirmed!',
                        'body' => "Hello " . $data->customer_name . "," . "\n Thank you for shopping with us. We are looking forward to your next visit.",
                    ];

                    $mailer = new GeniusMailer();
                    $mailer->sendCustomMail($maildata);
                } else {
                    $to = $data->customer_email;
                    $subject = 'Your order ' . $data->order_number . ' is Confirmed!';
                    $msg = "Hello " . $data->customer_name . "," . "\n Thank you for shopping with us. We are looking forward to your next visit.";
                    $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";
                    mail($to, $subject, $msg, $headers);
                }
            }
            if ($input['status'] == "declined") {

                $cart = unserialize(bzdecompress(utf8_decode($data->cart)));

                foreach ($cart->items as $prod) {
                    $x = (string)$prod['stock'];
                    if ($x != null) {

                        $product = Product::findOrFail($prod['item']['id']);
                        $product->stock = $product->stock + $prod['qty'];
                        $product->update();
                    }
                }


                foreach ($cart->items as $prod) {
                    $x = (string)$prod['size_qty'];
                    if (!empty($x)) {
                        $product = Product::findOrFail($prod['item']['id']);
                        $x = (int)$x;
                        $temp = $product->size_qty;
                        $temp[$prod['size_key']] = $x;
                        $temp1 = implode(',', $temp);
                        $product->size_qty = $temp1;
                        $product->update();
                    }
                }


                $gs = Generalsetting::findOrFail(1);
                if ($gs->is_smtp == 1) {
                    $maildata = [
                        'to' => $data->customer_email,
                        'subject' => 'Your order ' . $data->order_number . ' is Declined!',
                        'body' => "Hello " . $data->customer_name . "," . "\n We are sorry for the inconvenience caused. We are looking forward to your next visit.",
                    ];
                    $mailer = new GeniusMailer();
                    $mailer->sendCustomMail($maildata);
                } else {
                    $to = $data->customer_email;
                    $subject = 'Your order ' . $data->order_number . ' is Declined!';
                    $msg = "Hello " . $data->customer_name . "," . "\n We are sorry for the inconvenience caused. We are looking forward to your next visit.";
                    $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";
                    mail($to, $subject, $msg, $headers);
                }
            }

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
    public function show($id)
    {
        if (!Order::where('id', $id)->exists()) {
            return redirect()->route('admin.dashboard')->with('unsuccess', __('Sorry the page does not exist.'));
        }
        $order = Order::findOrFail($id);
        $cartProd = ProductsOrdered::where('order_number', $order->order_number)->get();

        //$cart = unserialize(bzdecompress(utf8_decode($order->cart)));
        $cart = [];
       
        $attribute_values = [];
                    
        $attribute_ids = [];
        
        $attributes = DB::table('cart_items')->where('cart_id', $order->cart_id)->get();

        foreach ($attributes as $value)
        {
            $attribute = DB::table('cart_item_attributes')
                        ->where('cart_item_id', $value->id)
                        ->whereNull('deleted_at')
                        ->get();

            if ($attribute != '[]')
            {
                foreach ($attribute as $attributer)
                {
                    array_push($attribute_values, [
                        'attribute_value' => $attributer->attribute_value,
                        'attribute_id' => $attributer->attribute_id
                    ]);

                    array_push($attribute_ids, $attributer->attribute_id);
                }
            }
        }
        
        
        foreach ($cartProd as $cart_value)
        {
            $product = DB::table('products')->where('name', "$cart_value->product_title")->first();
            
            $default_attributes = DB::table('products_options_attributes')
                            ->where('product_id', $product->id)
                            ->where('is_default', 1)
                            ->get();
        
            if (isset($default_attributes))
            {
                foreach ($default_attributes as $default_attribute)
                {
                    $attributers = json_decode($default_attribute->attribute, true);

                    foreach ($attributers as $key => $attribute_value)
                    {
                        $attributeOption = AttributeOption::find($attribute_value['id'])->first();
                        
                        if (!in_array($attributeOption->attribute_id, $attribute_ids))
                        {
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
        
        return view('admin.order.details', compact('order', 'cart','cartProd', 'attribute_values'));
    }
    public function invoice($id)
    {
        $order = Order::findOrFail($id);
        $cart = ProductsOrdered::where('order_number', $order->order_number)->get();
        $cartProd = ProductsOrdered::where('order_number', $order->order_number)->get();
        
        return view('admin.order.invoice', compact('order', 'cart','cartProd'));
    }
    public function emailsub(Request $request)
    {
        $gs = Generalsetting::findOrFail(1);
        if ($gs->is_smtp == 1) {
            $data = 0;
            $datas = [
                'to' => $request->to,
                'subject' => $request->subject,
                'body' => $request->message,
            ];

            $mailer = new GeniusMailer();
            $mail = $mailer->sendCustomMail($datas);
            if ($mail) {
                $data = 1;
            }
        } else {
            $data = 0;
            $headers = "From: " . $gs->from_name . "<" . $gs->from_email . ">";
            $mail = mail($request->to, $request->subject, $request->message, $headers);
            if ($mail) {
                $data = 1;
            }
        }

        return response()->json($data);
    }

    public function printpage($id)
    {
        $order = Order::findOrFail($id);
        $cart = unserialize(bzdecompress(utf8_decode($order->cart)));
           $cartProd = ProductsOrdered::where('order_number', $order->order_number)->get();
        return view('admin.order.print', compact('order', 'cart','cartProd'));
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
}
