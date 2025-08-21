<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CartQust extends Model
{
    protected $fillable = ['product_id','quantity','price','user_number_id'];
}
