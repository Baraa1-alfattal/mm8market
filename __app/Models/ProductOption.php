<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductOption extends Model
{
    protected $table = "product_options";

    protected $fillable = [
        'product_id',
        'option_id'
    ];
    public function option(){
        return $this->belongsTo(AttributeOption::class,'option_id');
    }
    public function product(){
        $this->belongsTo(Product::class,'product_id');
    }
}