<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppNotifications extends Model
{
    protected $fillable = ['user_id', 'type', 'title', 'message', 'body', 'is_read', 'product_id','order_id'];
     public function product()
    {
        return $this->belongsTo('App\Models\Product');
    }
    public function order()
    {
        return $this->belongsTo('App\Models\Order');
    }
    
}
