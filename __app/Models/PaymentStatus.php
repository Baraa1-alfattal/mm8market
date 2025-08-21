<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentStatus extends Model
{
    protected $guarded = ['id'];
    protected $table = 'payment_status';
    public $timestamps = false;
}
