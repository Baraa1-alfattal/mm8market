<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Str;
use Session;
use App\CartQust;
use App\Sale;
use App\Models\Product;

use MyFatoorah\Library\PaymentMyfatoorahApiV2;

class MyFatoorahController extends Controller {

    public $mfObj;

//-----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * create MyFatoorah object
     */
    public function __construct() {
        $this->mfObj = new PaymentMyfatoorahApiV2(config('myfatoorah.api_key'), config('myfatoorah.country_iso'), config('myfatoorah.test_mode'));
    }

//-----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * Create MyFatoorah invoice
     *
     * @return \Illuminate\Http\Response
     */


public function index(Request $request) {
    try {
        
        //  dd($request);
        // Store the order data in the database
         $total = $request->input('total_amount');
         $order_note = $request->input('order_note', '');
        
           if ($request['coupon']) {
                    $coupons = Coupon::where('code', '=', $request['coupon'])->first();
                    if ($coupons) {
                        // dd($coupons);
                        $totalTax = ($total * 0.05) + $total - $coupons->price;
                        $coupon_code = $coupons->code;
                        $coupon_discount = $coupons->price;
                    } else {
    
                        $totalTax = ($total * 0.05) + $total;
                        $coupon_code = null;
                        $coupon_discount = null;
                    }
                } else {
                    $totalTax = ($total * 0.05) + $total;
                    $coupon_code = null;
                    $coupon_discount = null;
                }
                
                if (Session::get('user_number_id')){
                     $cart = CartQust::where('user_number_id', '=', Session::get('user_number_id'))->get();
                
                if($cart){
    
                    foreach ($cart as $key => $item) {
                        $product = Sale::where('product_id' , $item->product_id)->first();
                        $productStock = Product::where('id',$item->product_id)->first();
                        $updateStockData = [
                            'stock' => $productStock->stock - $item->quantity,
                        ];
                        $productStock->update($updateStockData);
                        $addSalse['product_id'] = $item->product_id;
                        $addSalse['quantity'] = $item->quantity;
                        if(isset($product)){
                            $quantityData = [
                                'quantity' => $item->quantity + $product->quantity,
                            ];
                            $product->update($quantityData);
                        }else{
                            $sales = Sale::create($addSalse);
                        }
    
                    }
                }

                $totalQty = $cart->sum('quantity');
                foreach ($cart as $key => $item) {
                    $product = Product::where('id', $item->product_id)->first();
                    $data[$key] = $product;
                }
                
                $total = $cart->sum('price');
    
               
        $order = Order::create([
            'customer_name'   => $request->input('name'),
            'customer_email'  => $request->input('email'),
            'customer_mobile' => $request->input('customer_phone'),
          
            'invoice_value'   => $request->input('total_amount'),
            'currency'        => $request->input('currency'),
            // 'order_id'        => $request->input('order_id'),
            'order_id'        => '123456789',
            'customer_phone'        => $request->input('name'),
            'currency_sign'        => $request->input('currency'),
            'status'          => 'pending',
            'order_note' => $order_note,
            'coupon_code' => $coupon_code,
            'coupon_discount' => $coupon_discount,
            'order_number' => Str::random(10),
             'currency_value' => '1',
             'shipping_cost' => 0.0,
             'cart' => Str::random(10),
             'totalQty' => $totalQty,
              'shipping_name' => $request->input('name'),
             'shipping_country' => 'UAE',
                    'shipping_email' => $request->input('email'),
                    'shipping_phone' => $request->input('customer_phone'),
                    'shipping_address' => $request->input('street'),
                    'shipping_city' => $request->input('address'),
                    'pay_amount' => $request->input('total_amount'),
                    'payment_status' => 'pending',
                    'shipping_zip' => 'shipping_zip',
                    // 'tax' => '0.05',
        ]);

                }
                
                // dd($order);
          
        $paymentMethodId = 0;
        $curlData = $this->getPayLoadData($order->id, $request); // Pass $order->id as CustomerReference
        $data = $this->mfObj->getInvoiceURL($curlData, $paymentMethodId);

        // Redirect to the MyFatoorah payment page
        return redirect()->to($data['invoiceURL']);

        $response = ['IsSuccess' => 'true', 'Message' => 'Invoice created successfully.', 'Data' => $data];
    } catch (\Exception $e) {
        $response = ['IsSuccess' => 'false', 'Message' => $e->getMessage()];
    }
    return response()->json($response);
}


//-----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * 
     * @param int|string $orderId
     * @return array
     */

    private function getPayLoadData($orderId = null, Request $request) {
    $callbackURL = route('myfatoorah.callback');
  
    return [
        'CustomerName'       => $request->input('name'),
        'InvoiceValue'       => $request->input('total_amount'),
        'DisplayCurrencyIso' => $request->input('currency'),
        'CustomerEmail'      => $request->input('email'),
        'CallBackUrl'        => $callbackURL,
        'ErrorUrl'           => $callbackURL,
        // 'MobileCountryCode'  => '+971',
        'CustomerMobile'     => $request->input('customer_phone'),
        'Language'           => $request->input('language'),
        'CustomerReference'  => $request->input('order_id'),
        'SourceInfo'         => 'Laravel ' . app()::VERSION . ' - MyFatoorah Package ' . MYFATOORAH_LARAVEL_PACKAGE_VERSION
    ];
    
}


//-----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * Get MyFatoorah payment information
     * 
     * @return \Illuminate\Http\Response
     */
public function callback() {
    try {
        // Get the payment ID from the request
        $paymentId = request('paymentId');

        // Retrieve payment status from the payment gateway
        $data = $this->mfObj->getPaymentStatus($paymentId, 'PaymentId');
         dd($data);
        // Retrieve the order using the stored order ID
        //   $order = Order::findOrFail($data->CustomerReference); 
        //   dd($order);
        if ($data->InvoiceStatus == 'Paid') {
            $msg = 'Invoice is paid.';
            //  $order->status = 'paid';
        } elseif ($data->InvoiceStatus == 'Failed') {
            $msg = 'Invoice is not paid due to ' . $data->InvoiceError;
            //  $order->status = 'failed';
        } elseif ($data->InvoiceStatus == 'Expired') {
            $msg = 'Invoice is expired.';
            //  $order->status = 'expired';
        }

      
        // $order->invoice_id = $data->InvoiceId;
        // $order->invoice_reference = $data->InvoiceReference;

    
        // $order->save();

        $response = [
            'IsSuccess' => 'true',
            'Message'   => $msg,
            'Data'      => $data,
        ];
    } catch (\Exception $e) {
        $response = [
            'IsSuccess' => 'false',
            'Message'   => $e->getMessage(),
        ];
    }

    return response()->json($response);
}



//-----------------------------------------------------------------------------------------------------------------------------------------
}
