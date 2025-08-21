<?php

namespace App\Models;

use App\ProductsOrdered;
use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Order extends Model
{


    /**
     * Prepare a date for array / JSON serialization.
     *
     * @param  \DateTimeInterface  $date
     * @return string
     */
    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
    protected $fillable = [
        'user_id',
        'address_id',
        'shipping_country',
        'shipping_cost',
        'tax',
        'cart',
        'method',
        'shipping',
        'pickup_location',
        'totalQty',
        'pay_amount',
        'txnid',
        'charge_id',
        'order_number',
        'payment_status',
        'customer_email',
        'customer_name',
        'customer_phone',
        'customer_address',
        'customer_city',
        'customer_country',
        'currency_sign',
        'currency_value',
        'customer_zip',
        'shipping_name',
        'shipping_email',
        'shipping_phone',
        'shipping_address',
        'shipping_city',
        'shipping_zip',
        'order_note',
        'status',
        'created_at',
        'updated_at',
        'product_id',
        'attributes_id',
        'order_number',
        'insert',
        'created_by',
        'invoice_id',
        'invoice_reference',
        'coupon_code',
        'coupon_discount',
    ];

    public function vendororders()
    {
        return $this->hasMany('App\Models\VendorOrder');
    }

    public function tracks()
    {
        return $this->hasMany('App\Models\OrderTrack', 'order_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function address()
    {
        return $this->belongsTo(UserAddresses::class);
    }

    // public function productsOrdereds()
    // {
    //     return $this->hasMany(ProductsOrdered::class);
    // }
}
