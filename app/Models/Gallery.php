<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['product_id','photo'];
    public $timestamps = false;
    
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
