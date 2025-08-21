<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductMainAttribute extends Model
{
    protected $table = "products_attributes";

    protected $fillable = [
        'product_id',
        'attribute_id',
    ];
    
    public function product()
    {
        $this->belongsTo(Product::class, 'product_id');
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class, 'attribute_id');
    }
}
