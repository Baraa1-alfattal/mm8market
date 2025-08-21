<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OfferNotification extends Model
{
    protected $fillable = [
        'title',
        'title_ar',
        'title_tr',
        'title_fr',
        'title_ch',
        'img',
        'description',
        'description_ar',
        'description_tr',
        'description_fr',
        'description_ch',
        'product_id',
        'percent',
        'end_at',
        'start_at',
        'new_price'
    ];
}
