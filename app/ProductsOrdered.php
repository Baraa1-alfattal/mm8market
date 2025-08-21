<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductsOrdered extends Model
{
    protected $fillable = ['product_photot', 'order_number', 'vendor_status', 'product_title', 'detais', 'total_price','attribute'];
}
