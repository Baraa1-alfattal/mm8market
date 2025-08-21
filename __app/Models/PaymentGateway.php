<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGateway extends Model
{
    protected $fillable = [
        'title','title_ar','title_tr','title_fr','title_ch',
        'details','details_ar','details_tr','details_fr','details_ch',
        'subtitle','subtitle_ar','subtitle_tr','subtitle_fr','subtitle_ch'
    ];
    public $timestamps = false;
}
