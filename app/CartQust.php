<?php

namespace App;

use App\Models\Attribute;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class CartQust extends Model
{
    protected $fillable = [
        'product_id',
        'attribute_id',
        'quantity',
        'price',
        'user_number_id'
    ];

    function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    function product()
    {
        return $this->belongsTo(Product::class);
    }
}
