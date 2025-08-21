<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MyCart extends Model
{
    protected $guarded = ['id'];
    protected $table = 'carts';

    public function items()
    {
        return $this->hasMany(CartItem::class, 'cart_id', 'id');
    }
    public $timezone = 'Asia/Dubai';
}
