<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAttribute extends Model
{
    protected $table = "products_options_attributes";

    protected $fillable = [
        'name',
        'product_id',
        'attribute_option_id',
        'attribute',
        'price',
        'qty',
        'is_default'
    ];
    
    public function option()
    {
        return $this->belongsTo(AttributeOption::class, 'attribute_option_id');
    }

    public function product()
    {
        $this->belongsTo(Product::class, 'product_id');
    }
}
