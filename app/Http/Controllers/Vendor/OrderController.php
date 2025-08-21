<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\VendorOrder;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Custom_orders;
use App\Models\Generalsetting;
use App\Models\AttributeOption;
use App\ProductsOrdered;
use App\Models\OrderTrack;
use App\Models\ProductOrdered;

use App\Models\User;
use App\Models\OrderItem;
use App\Models\Attribute;
use App\Models\UserAddresses;
use Datatables;
class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

 public function datatables($status)
{  
    // Fetch data using raw SQL query
    $user = Auth::user();
             $datas = Order::leftjoin('products_ordereds','products_ordereds.order_number','=','orders.order_number')->leftjoin(
        'products','products.name','=','products_ordereds.product_title')
        ->where('products.user_id','=',$user->id)
    ->select('orders.*','products_ordereds.detais AS totalQty',
    'products_ordereds.total_price AS pay_amount')
    ->get();

    // Return JSON data for Datatables
    return Datatables::of($datas)
        ->editColumn('id', function (Order $data) {
            $id = '<a href="' . route('vendor-order-invoice', $data->id) . '">' . $data->order_number . '</a>';
            return $id;
        })
      
        ->editColumn('totalQty', function ($data) {
            return $data->totalQty;
        })
          ->editColumn('pay_amount', function (Order $data) {
            return $data->currency_sign . round($data->pay_amount / $data->totalQty, 2);
            
              
        })
        
      ->addColumn('customer_email', function (Order $data) {
    if ($data->customer_email) {
        return $data->customer_email;
    } else {
        $user = User::find($data->user_id);
        return $user ? $user->email : '';
    }
})
->addColumn('action', function ($data) {
    $orders = '<a href="javascript:;" data-href="' . route('vendor-order-edit', $data->id) . '" class="delivery" data-toggle="modal" data-target="#modal1"><i class="fas fa-dollar-sign"></i> Delivery Status</a>';
    $details = '<a href="' . route('vendor-order-show', $data->id) . '" style="
    color: white"><i class="fas fa-eye" style="
    color: white"></i> Details</a>';
    $send = '<a href="javascript:;" class="send" data-email="' . $data->customer_email . '" data-toggle="modal" data-target="#vendorform"><i class="fas fa-envelope"></i> Send</a>';
    $track = '<a href="javascript:;" data-href="' . route('vendor-order-track', $data->id) . '" class="track" data-toggle="modal" data-target="#modal1"><i class="fas fa-truck"></i> Track Order</a>';

    return '<div class="godropdown">
                <button class="go-dropdown-toggle">' . $details . '</button>
                <div class="action-list">' . 
                    $send . $track . $orders . '
                </div>
            </div>';
})
        ->rawColumns(['id', 'action'])
        ->toJson(); 
}

    public function index()
    {
        

//  $user = Auth::user();
//       $datas = Order::leftjoin('products_ordereds','products_ordereds.order_number','=','orders.order_number')->leftjoin(
//         'products','products.name','=','products_ordereds.product_title')
//         ->where('products.user_id','=',$user->id)
//     ->select('orders.*','products_ordereds.detais AS totalQty')
//     ->get();

    
//     dd($datas);
        return view('vendor.order.index');
    }
    
      public function edit($id)
    {
        $data = Order::find($id);
        return view('vendor.order.delivery', compact('data'));
    }
    
    
     public function edit_custom($id)
    {
        $data = Custom_orders::find($id);
        return view('vendor.order.delivery_custom', compact('data'));
    }

   public function show($id)
    {
        
     $user = Auth::user();
    
        if (!Order::where('id', $id)->exists()) {
            return redirect()->route('admin.dashboard')->with('unsuccess', __('Sorry the page does not exist.'));
        }
        $order = Order::findOrFail($id);
        
        // $cartProd = ProductsOrdered::where('order_number', $order->order_number)->get();
        $cartProd = ProductsOrdered::
            where('order_number', $order->order_number)
            ->leftjoin('products','products.name','=','product_title')
            ->where('products.user_id','=',$user->id)
            ->get();
        
        
      if ($cartProd->isEmpty())
        { 
            // dd($cartProd); 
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
            
            
           
            return view('vendor.order.details', compact('order', 'cartProd', 'attribute_values' ,'address', 'user_details' ));
        }
        
        else 
        {
        //$cart = unserialize(bzdecompress(utf8_decode($order->cart)));
        
        $cart = [];
       
        $attribute_values = [];
                    
        $attribute_ids = [];
        
        $attributes = DB::table('cart_items')->where('cart_id', $order->cart_id)->get();
        // $attributes = DB::table('cart_items')
        // ->where('cart_id', $order->cart_id)
        // ->leftjoin('products','products.id','=','cart_items.product_id')
        // ->where('products.user_id','=',$user->id)
        // ->get();
        
        // dd($attributes);
        
        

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
            $product = DB::table('products')
           
            ->where('name', "$cart_value->product_title")->first();
            
            
           
            $default_attributes = DB::table('products_options_attributes')
                            ->where('product_id', $product->id)
                            ->where('is_default', 1)
                            ->get();
        
            if (isset($default_attributes))
            {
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
            $user_details =null ;
             
        




return view('vendor.order.details', compact( 'order', 'cart', 'cartProd', 'attribute_values', 'address', 'user_details'));

    }
    }

    public function license(Request $request, $slug)
    {
        $order = Order::where('order_number','=',$slug)->first();
        $cart = unserialize(bzdecompress(utf8_decode($order->cart)));
        $cart->items[$request->license_key]['license'] = $request->license;
        $order->cart = utf8_encode(bzcompress(serialize($cart), 9));
        $order->update();
        $msg = 'Successfully Changed The License Key.';
        return response()->json($msg);
    }
    
      public function destroy_custom($id)
    {
        $data = Custom_orders::findOrFail($id);
        $data->delete();
        //--- Redirect Section
        $msg = 'Data Deleted Successfully.';
        return response()->json($msg);
        //--- Redirect Section Ends
    }



    public function invoice($slug)
    {
        $user = Auth::user();
        $order = Order::where('order_number','=',$slug)->first();
        $cart = unserialize(bzdecompress(utf8_decode($order->cart)));
        return view('vendor.order.invoice',compact('user','order','cart'));
    }

    public function printpage($slug)
    {
        $user = Auth::user();
        $order = Order::where('order_number','=',$slug)->first();
        $cart = unserialize(bzdecompress(utf8_decode($order->cart)));
        return view('vendor.order.print',compact('user','order','cart'));
    }

    public function status($slug,$status)
    {
        $mainorder = VendorOrder::where('order_number','=',$slug)->first();
        if ($mainorder->status == "completed"){
            return redirect()->back()->with('success','This Order is Already Completed');
        }else{

        $user = Auth::user();
        $order = VendorOrder::where('order_number','=',$slug)->where('user_id','=',$user->id)->update(['status' => $status]);
        return redirect()->route('vendor-order-index')->with('success','Order Status Updated Successfully');
    }
    }
    
     public function update(Request $request, $id)
    {

        //--- Logic Section
        $data = Order::findOrFail($id);
         $user_email = User::find($data->user_id);
        //  dd($user_email);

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


                      // Send the welcome email using the WelcomeEmail Mailable
                    // $mailData = [
                    //     'order_number' => $data->order_number,
                    //     'customer_name' => $data->customer_name,
                    // ];
            
                    // Mail::to($user_email->email)->send(new WelcomeEmail($mailData));

                $gs = Generalsetting::findOrFail(1);
            try {
                if (!$user_email)
                    $to =$data->customer_email ; 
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

                $cart = unserialize(gzuncompress(utf8_decode($data->cart)));
                
            if($cart)
               { foreach ($cart->items as $prod) {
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
                }}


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

}
