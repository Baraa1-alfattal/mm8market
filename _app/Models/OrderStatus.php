<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatus extends Model
{
    protected $guarded = ['id'];
    protected $table = 'order_status';
    public $timestamps = false;
}
