<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $guarded = ['id'];
    protected $table = 'cart_items';

    protected $hidden = ['created_at', 'updated_at'];
    function cart()
    {
        return $this->belongsTo(MyCart::class, 'cart_id', 'id');
    }

    function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
    
     public function attributes()
    {
        return $this->hasMany(CartItemAttribute::class, 'cart_item_id');
    }
}
