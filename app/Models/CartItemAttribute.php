<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItemAttribute extends Model
{
    protected $table = 'cart_item_attributes';
    protected $fillable = [
        'cart_item_id',
        'attribute_id',
        'attribute_value',
        'products_options_attributes_id',
        'order_item_id'
    ];

    function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }
}
