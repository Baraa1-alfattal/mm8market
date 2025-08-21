<?php

namespace App\Http\Resources;

use App\Models\MyCart;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\PaymentGateway;
use App\Models\PaymentStatus;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
        $cart = [];
        if ($this->cart)
            $cart = unserialize(bzdecompress(utf8_decode($this->cart)));
        $total = 0;
        foreach($cart as $item){
            $item = (object) $item;
            $total += $item->quantity;
        }
        $lang = $request->lang;
        $order_lang = OrderStatus::where('id', $this->status)->first();
        $payment_lang = PaymentStatus::where('id', $this->payment_status)->first();

        //$name1 = $order_lang->name;
        $name = $text = '';
        if ($order_lang){
            $name = ($lang == 'en' ? $order_lang->name : $order_lang["name_$lang"]);
            $text = ($lang == 'en' ? $order_lang->text : $order_lang["text_$lang"]);    
        }
        $name_payment = ($lang == 'en' ? $payment_lang->name : $payment_lang["name_$lang"]);
        $text1_payment = ($lang == 'en' ? $payment_lang->text : $payment_lang["text_$lang"]);
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'method' => $method_name ? $method_name->title : '',
            'totalQty' => (int)$this->totalQty,
            'Qty' =>  $total,
            'pay_amount' => $this->pay_amount,
            'payment_status' => $payment_lang->code,
            'payment_status_name' => $name_payment,
            'text_payment' => $text1_payment,
            'order_number' => $this->order_number,
            'status_name' => $name,
            'text' => $text,
            'status' => $this->order_status,
            'color' => $this->color,
            'canEdit' => $this->status == 1 ? true : false,
            'created_at' => date('Y-m-d H:i:s', strtotime($this->created_at)),
            'updated_at' => date('Y-m-d H:i:s', strtotime($this->updated_at)),
            'timestamp' => $this->timestamp,
            'timestamp_update' => $this->timestamp_update,
        ];
        return parent::toArray($request);
    }

    function fetchItem($order_id, $cart, $db, $payment_status, $currency_sign, $currency_value)
    {
        if (!$cart)
            return [];
        $cart = unserialize(bzdecompress(utf8_decode($cart)));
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
