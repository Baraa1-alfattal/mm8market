<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Custom_orders extends Model
{
    public $timestamps = false;
    protected $fillable = ['product', 'qty', 'name', 'mobile', 'email', 'address', 'message', 'status'];
    protected $dates = ['created_at'];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = $model->freshTimestamp();
        });
    }
}
