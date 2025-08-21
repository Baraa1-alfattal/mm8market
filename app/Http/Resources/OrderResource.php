<?php

namespace App\Http\Resources;

use App\Models\MyCart;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\PaymentGateway;
use App\Models\PaymentStatus;
use App\Models\User;
use App\Models\Product;
use App\Models\OrderItem;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Attribute;
use App\Models\UserAddress; 


class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */

    public function toArray($request)
    {
        
    $method_name = PaymentGateway::where('id', (int)$this->method)->first();

    $cartItems = [];
    
    // var_dump($this->cart);
    
    if ($this->cart) {
            try {
                // Decompress and unserialize
                $uncompressedData = gzuncompress(utf8_decode($this->cart));
                $items = unserialize($uncompressedData);
                
                $uncompressedData = utf8_decode(gzuncompress($this->cart));
                $items = unserialize($uncompressedData);
        
                // Ensure $items is an array or an object before proceeding
                if (is_array($items) || is_object($items)) {
                    $cartItems = []; // Initialize cartItems array
                    $total = 0; // Initialize total
        
                    foreach ($items as $item) {
                        $item = (object)$item;
                        $total += $item->quantity;
        
                        // Fetch product details using product_id
                        $product = Product::where('id', $item->product_id)->first();
        
                        // Check if the product exists and add its details to the cartItems array
                        if ($product) {
                            $cartItems[] = [
                                'product_id' => $item->product_id,
                                'quantity' => $item->quantity,
                                'name' => $product->name,
                                'image' => asset('/assets/images/products/' . $product->photo),
                                // Change this to the actual image field in your Product model
                            ];
                        }
                    }
                } 
                else {
                    Log::error('Unserialized data is not an array or an object');
                    $cartItems = []; // Set a default value or handle the error as needed
                    $total = 0; // Set a default value for total
                }
            } catch (\Throwable $e) {
                // Log or handle the unserialize error here
                Log::error('Unserialize error: ' . $e->getMessage());
                $cartItems = []; // Set a default value or handle the error as needed
                $total = 0; // Set a default value for total
            }
        }




    
    
    $total = 0;
    $totals = 0 ;

    
        $lang = $request->lang;
        
        //   var_dump($this->payment_status);
        
        // $order_lang = OrderStatus::where('id', $this->status)->first();
        $payment_lang = PaymentStatus::where('id', $this->payment_status)->first();
        
        if($payment_lang == null)
          $payment_lang = PaymentStatus::where('code', $this->payment_status)->first();
        
        
        
        //$name1 = $order_lang->name;
        $name = $text = '';
        // if ($order_lang){
        //     $name = ($lang == 'en' ? $order_lang->name : $order_lang["name_$lang"]);
        //     $text = ($lang == 'en' ? $order_lang->text : $order_lang["text_$lang"]);    
        // }
        $name_payment = ($lang == 'en' ? $payment_lang->name : $payment_lang["name_$lang"]);
        
        $text1_payment = ($lang == 'en' ? $payment_lang->text : $payment_lang["text_$lang"]);
        
        
        $orderItems = OrderItem::where('order_id', $this->id)->get();
        $orderItems = OrderItem::where('order_id', $this->id)->get();

        $processedOrderItemIds = [];    
        // foreach ($orderItems as $orderItem) {
        //     $product = Product::find($orderItem->product_id);
        
        //     if ($product) {
        //         $totals += $orderItem->quantity;
        //         $cartItem = [
        //             'product_id' => $orderItem->product_id,
        //             'quantity' => $orderItem->quantity,
        //             'product_name' => $product->name,
        //             'photo' => asset('/assets/images/products/' . $product->photo),
        //             'weight' => $product->weight,
        //             'is_discount' => (bool)$product->is_discount,
        //             'text' => $product->details,
        //             'price' => $product->price,
        //             'previous_price' => $product->previous_price,
        //             'percent_discount' => $product->percent_discount,
        //             'attributes_info' => [], // Initialize the attributes_info array
        //         ];
        
        //         // Fetch attributes for the current order item
        //         $attributes = DB::table('cart_item_attributes')
        //             ->where('order_item_id', $orderItem->id)
        //             ->get();
        
        //         // Check if the current order_item_id has already been processed
        //         if (!in_array($orderItem->id, $processedOrderItemIds)) {
        //             $uniqueAttributes = [];
                    
        //             $attributesByProduct = [];
                    
                    
        //             // print($attributes);
        //         //     foreach ($attributes as $attribute) {
        //         //         $attribute_id = $attribute->attribute_id;
        //         //         $result = DB::table('products_attributes')
        //         //             ->select('attribute_id')
        //         //             ->where('id', $attribute_id)
        //         //             ->first();
        
        //         //         if ($result && property_exists($result, 'attribute_id')) {
        //         //                 $id = $result->attribute_id;
                                
                           
        //         //         $attribute_name = Attribute::where('id', $id)->value('name');
        
        //         //         $price = DB::table('products_options_attributes')
        //         //             ->where('id', $attribute->products_options_attributes_id)
        //         //             ->value('price');
        
        //         //         $attribute_info = [
        //         //             'attribute_id' => $attribute->attribute_id,
        //         //             'attribute_value' => $attribute->attribute_value,
        //         //             'attribute_name' => $attribute_name ?: '',
        //         //             'price' => $price ?: 0,
        //         //         ];
        
        //         //         $uniqueAttributes[$attribute->attribute_id] = $attribute_info;
        //         //         // print($attribute->attribute_id);
        //         //     }
                    
        
        //         //     // Add processed order_item_id to the tracking array
        //         //     $processedOrderItemIds[] = $orderItem->id;
        
        //         //     // Add the item with its attributes to $cartItems
        //         //     $cartItem['attributes_info'] = array_values($uniqueAttributes);
        //         //     $cartItems[] = $cartItem;
        //         // }
                
        //         foreach ($attributes as $attribute) {
        //             $attributeInfo = []; // Initialize attribute information array
                
        //             $result = DB::table('products_attributes')
        //                 ->select('attribute_id')
        //                 ->where('id', $attribute->attribute_id)
        //                 ->first();
                
        //             if ($result && property_exists($result, 'attribute_id')) {
        //                 $id = $result->attribute_id;
        //                 $attribute_name = Attribute::where('id', $id)->value('name');
                
        //                 $price = DB::table('products_options_attributes')
        //                     ->where('id', $attribute->products_options_attributes_id)
        //                     ->value('price');
                
        //                 $attributeInfo = [
        //                     'attribute_id' => $attribute->attribute_id,
        //                     'attribute_value' => $attribute->attribute_value,
        //                     'attribute_name' => $attribute_name ?: '',
        //                     'price' => $price ?: 0,
        //                 ];
                
        //                 // Group attributes by product ID
        //                 $productId = $orderItem->product_id;
        //                 if (!isset($attributesByProduct[$productId])) {
        //                     $attributesByProduct[$productId] = [];
        //                 }
                
        //                 $attributesByProduct[$productId][] = $attributeInfo;
        //             }
        //         }
                
        //         // Loop through products and attach their attributes
        //         foreach ($cartItems as &$cartItem) {
        //             $productId = $cartItem['product_id'];
        //             if (isset($attributesByProduct[$productId])) {
        //                 $cartItem['attributes_info'] = $attributesByProduct[$productId];
        //             }
        //         }
                
                
                
        //     }
        //     }
        // }
        
        $cartItems = [];
          $productItems = [];

// ... (existing code)


$cartItems = [];
$totals = 0; // Initialize totals if needed

foreach ($orderItems as $orderItem) {
    $product = Product::find($orderItem->product_id);
    $orders = Order::where('id', $orderItem->order_id)->first();

    if ($orders && $orders->product_id !== null) {
        if ($product) {
            $totals += $orderItem->quantity;

            $cartItem = [
                'product_id' => $orderItem->product_id,
                'quantity' => $orderItem->quantity,
                'product_name' => $product->name,
                'photo' => asset('/assets/images/products/' . $product->photo),
                'weight' => $product->weight,
                'is_discount' => (bool)$product->is_discount,
                'text' => $product->details,
                'price' => $product->price,
                'previous_price' => $product->previous_price,
                'percent_discount' => $product->percent_discount,
                'deposit_price' => $product->deposit_price,
                 'deposit_message' => $product->deposit_message,
                 'time_arrived' => $product->time_arrived,
                'attributes_info' => [],
            ];

            // Fetch order attributes
            $orderAttributes = DB::table('order_attributes')
                ->where('order_id', $orderItem->order_id)
                ->get();

            // Initialize an array to hold unique attributes and their options
            $uniqueAttributes = [];

            foreach ($orderAttributes as $option) {
                $attributeOption = DB::table('attribute_options')
                    ->where('id', $option->attribute_id)
                    ->first();

                if ($attributeOption) {
                    $attribute_id = $attributeOption->attribute_id;
                    $attribute_name = Attribute::where('id', $attribute_id)->value('name');

                    // Prepare attribute information
                    $attributeInfo = [
                        'attribute_id' => $attribute_id,
                        'attribute_value' => $attributeOption->name,
                        'attribute_name' => $attribute_name,
                        'price' => $attributeOption->price ?? 0,
                    ];

                    // Ensure only unique attributes are added
                    $uniqueAttributes[$attribute_id] = $attributeInfo;
                }
            }

            // Convert the uniqueAttributes associative array into an indexed array
            $cartItem['attributes_info'] = array_values($uniqueAttributes);
            $cartItems[] = $cartItem;
        }
    }
}

// Loop through order items to fetch products and their details
foreach ($orderItems as $orderItem) {
    $product = Product::find($orderItem->product_id);

    if ($product && $orders->product_id == null) {
        $totals += $orderItem->quantity;

        $cartItem = [
            'product_id' => $orderItem->product_id,
            'quantity' => $orderItem->quantity,
            'product_name' => $product->name,
            'photo' => asset('/assets/images/products/' . $product->photo),
            'weight' => $product->weight,
            'is_discount' => (bool)$product->is_discount,
            'text' => $product->details,
            'price' => $product->price,
            'previous_price' => $product->previous_price,
            'percent_discount' => $product->percent_discount,
            'deposit_price' => $product->deposit_price,
            'deposit_message' => $product->deposit_message,
            'time_arrived' => $product->time_arrived,
            'attributes_info' => [], // Initialize the attributes_info array
        ];

        // Fetch attributes for the current order item
        $attributes = DB::table('cart_item_attributes')
            ->where('order_item_id', $orderItem->id)
            ->get();

        // Process attributes for the current order item
        $uniqueAttributes = [];
        foreach ($attributes as $attribute) {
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

                $attributeInfo = [
                    'attribute_id' => $attribute->attribute_id,
                    'attribute_value' => $attribute->attribute_value,
                    'attribute_name' => $attribute_name ?: '',
                    'price' => $price ?: 0,
                ];

                $uniqueAttributes[$attribute->attribute_id] = $attributeInfo;
            }
        }

        // Add processed attributes to the cart item
        $cartItem['attributes_info'] = array_values($uniqueAttributes);
        $cartItems[] = $cartItem; // Add the item with its attributes to $cartItems
    }
}

        
        $userAddress =   DB::table('user_addresses')
                        ->where('id', $this->address_id)->first();



// Return the final cart items
// return response()->json(['cart' => $cartItems]);


// return $cartItems;
  $combinedItems = array_merge($cartItems, $productItems);
  
  $paymentStatus = $payment_lang->code; 
switch ($paymentStatus) {
    case 'pending':
        $paymentStatusNumber = 0;
        break;
    case 'completed':
        $paymentStatusNumber = 1;
    case 'processing':
        $paymentStatusNumber = 2;
        break;
    case 'declined':
        $paymentStatusNumber = 3;
        break;
    default:
        $paymentStatusNumber = null;
}
       
        // $text1_payment = null ;
        // $name_payment  = null ;
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'method' => (String)$this->method ?? "" ,
            'cart' => $combinedItems,
            'totalQty' => (int)$totals   ,
            'Qty' =>  (int)$this->totalQty,
            'total' => $this->pay_amount,
            'Address' => $userAddress,
            'payment_status' => $paymentStatus,
            'payment_status_name' => $name_payment,
            'text_payment' => $text1_payment,
            'order_number' => $this->order_number,
            'status_name' => $this->order_status,
            'text' => $text,
            'status' =>  $this->status == 1 ? 'pending' : $this->status,
            'color' => $this->color,
            // 'customer_city' => $this->customer_city ?? "" ,
            // 'customer_street' => $this->customer_street ?? "" ,
            'customer_city' => $userAddress ? $userAddress->city : '',
            'customer_street' => $userAddress ? $userAddress->street : '',

            
             'customer_zip' => $this->customer_zip ?? "" ,
            'customer_phone' => $this->customer_phone ?? "" ,
            
            'canEdit' => $this->status == 1 ? true : false,
            'created_at' => date('Y-m-d H:i:s', strtotime($this->created_at)),
            'updated_at' => date('Y-m-d H:i:s', strtotime($this->updated_at)),
            'timestamp' => $this->timestamp,
            'timestamp_update' => $this->timestamp_update,
            'payment_status_number' => $paymentStatusNumber,
        ];
        return parent::toArray($request);
    }

    function fetchItem($order_id, $cart, $db, $payment_status, $currency_sign, $currency_value)
    {
        if (!$cart)
            return [];
        $cart = unserialize(gzuncompress(utf8_decode($cart)));
        $arr = array();
        foreach ($cart->items as $key => $product) {
            $id = '';
            $product_link = '';
            $product_name = '';
            $qty = '';
            $size = '';
            $color = '';
            $details = array();
            $price = '';
            $TotalPrice = '';

            if ($product['item']['user_id'] != 0) {
                $user = User::find($product['item']['user_id']);
                if (isset($user)) {
                    $product_name = $product['item']['name'];
                    $slug = $product['item']['slug'];
                }
            } else {
                $product_name = $product['item']['name'];
                $slug = $product['item']['slug'];
            }

            $qty = $product['qty'];

            if (!empty($product['size'])) {
                $size = $product['item']['measure'] . ' ' . str_replace('-', ' ', $product['size']);
            }

            if ($product['color']) {
                $color = $product['color'];
            }

            if (!empty($product['keys'])) {
                foreach (array_combine(explode(',', $product['keys']), explode(',', $product['values'])) as $key => $value) {
                    $details = ucwords(str_replace('_', ' ', $key)) . ' ' . $value;
                }
            }

            $price = $currency_sign . round($product['item_price'] * $currency_value, 2);

            $TotalPrice = $currency_sign . round($product['price'] * $currency_value, 2);

            array_push($arr, array(
                'product_id' => isset($id) ? $id : '',
                'slug' => $slug,
                'product_name' => $product_name,
                'qty' => isset($qty) ? $qty : '',
                'size' => isset($size) ? $size : '',
                'color' => isset($color) ? $color : '',
                'details' => isset($details) ? $details : array(),
                'price' => isset($price) ? $price : '',
                'TotalPrice' => isset($TotalPrice) ? $TotalPrice : ''
            ));
        }

        return $arr;
    }
}
